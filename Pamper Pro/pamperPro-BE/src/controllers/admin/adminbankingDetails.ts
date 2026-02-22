import { Request, Response } from 'express';
import { stripe } from '../../config/stripe';
import { AdminPaymentConfigModel } from '../../models/adminPaymentConfig';

// ============ ADMIN PAYMENT CONFIGURATION ============

// Create Stripe Connect account for admin to receive payments
// NOTE: Only ONE payment config exists for the entire platform
export const createStripeConnectAccount = async (req: Request, res: Response) => {
    try {
      const adminUserId = (req as any).user?.userId;
      // Check if platform payment config already exists (only ONE allowed)
      let config = await AdminPaymentConfigModel.findOne();
      
      if (config?.stripeAccountId) {
        return res.status(400).json({
          success: false,
          message: 'Stripe account already exists for the platform. Only one payment configuration is allowed.'
        });
      }
  
      // Create Stripe Connect Express account
      const account = await stripe.accounts.create({
        type: 'express',
        capabilities: {
          card_payments: { requested: true },
          transfers: { requested: true }
        },
        metadata: {
          platform: 'pamperpro',
          createdBy: adminUserId.toString()
        }
      });
  
      // Save or update config (only ONE config for entire platform)
      config = await AdminPaymentConfigModel.findOneAndUpdate(
        {},
        {
          createdBy: adminUserId,
          stripeAccountId: account.id,
          stripeAccountStatus: 'pending'
        },
        { upsert: true, new: true }
      );
  
      // Create account link for onboarding
      const accountLink = await stripe.accountLinks.create({
        account: account.id,
        refresh_url: `${process.env.FRONTEND_URL}/admin/payment-config?refresh=true`,
        return_url: `${process.env.FRONTEND_URL}/admin/payment-config?success=true`,
        type: 'account_onboarding'
      });
  
      res.status(200).json({
        success: true,
        message: 'Stripe Connect account created',
        data: {
          stripeAccountId: account.id,
          onboardingUrl: accountLink.url
        }
      });
    } catch (error: any) {
      console.error('Error creating Stripe Connect account:', error);
      res.status(500).json({
        success: false,
        message: 'Failed to create Stripe Connect account',
        error: error.message
      });
    }
  };
  
  // Get admin payment configuration (ONE config for entire platform)
export const getAdminPaymentConfig = async (req: Request, res: Response) => {
    try {
      const adminUserId = (req as any).user?.userId;
      // Get the single platform payment config (only ONE exists)
      let config = await AdminPaymentConfigModel.findOne();
  
      if (!config) {
        return res.status(200).json({
          success: true,
          data: null,
          message: 'No payment configuration found'
        });
      }
  
      let onboardingUrl: string | null = null;
      let bankAccountUpdated = false;
      
      // If there's a Stripe account, check its status and retrieve bank account info
      if (config.stripeAccountId) {
        const account = await stripe.accounts.retrieve(config.stripeAccountId);
        
        // Update status based on Stripe account
        let status: 'pending' | 'active' | 'restricted' | 'disabled' = 'pending';
        if (account.charges_enabled && account.payouts_enabled) {
          status = 'active';
        } else if (account.requirements?.disabled_reason) {
          status = 'disabled';
        } else if (account.requirements?.currently_due?.length) {
          status = 'restricted';
        }
  
        // Retrieve bank account information from Stripe
        if (account.payouts_enabled) {
          try {
            // List external accounts (bank accounts) for this connected account
            const externalAccounts = await stripe.accounts.listExternalAccounts(
              config.stripeAccountId,
              {
                object: 'bank_account',
                limit: 1 // Get the first/default bank account
              }
            );

            // If bank account exists in Stripe but not in our DB, or if it's different
            if (externalAccounts.data.length > 0) {
              const bankAccount = externalAccounts.data[0] as any;
              const bankAccountId = bankAccount.id;
              
              // Check if we need to update bank account info
              if (!config.bankAccountId || config.bankAccountId !== bankAccountId) {
                const updateData: any = {
                  bankAccountId: bankAccountId,
                  bankAccountLast4: bankAccount.last4,
                  payoutEnabled: account.payouts_enabled,
                  isConfigured: true
                };

                // Extract bank name (may be in different fields depending on country)
                if (bankAccount.bank_name) {
                  updateData.bankName = bankAccount.bank_name;
                } else if (bankAccount.fingerprint) {
                  // Some countries don't provide bank_name, use a generic identifier
                  updateData.bankName = 'Bank Account';
                }

                // Extract account holder name
                if (bankAccount.account_holder_name) {
                  updateData.accountHolderName = bankAccount.account_holder_name;
                } else if (account.business_profile?.name) {
                  updateData.accountHolderName = account.business_profile.name;
                } else if (account.individual?.first_name || account.individual?.last_name) {
                  const firstName = account.individual.first_name || '';
                  const lastName = account.individual.last_name || '';
                  updateData.accountHolderName = `${firstName} ${lastName}`.trim();
                }

                config = await AdminPaymentConfigModel.findOneAndUpdate(
                  {},
                  { ...updateData },
                  { new: true }
                );
                bankAccountUpdated = true;
              } else if (config.bankAccountId === bankAccountId) {
                // Bank account exists, just update status if needed
                const updateData: any = {
                  payoutEnabled: account.payouts_enabled,
                  isConfigured: true
                };
                
                if (status !== config.stripeAccountStatus) {
                  updateData.stripeAccountStatus = status;
                }

                if (Object.keys(updateData).length > 0) {
                  config = await AdminPaymentConfigModel.findOneAndUpdate(
                    {},
                    { ...updateData},
                    { new: true }
                  );
                }
              }
            } else if (config.bankAccountId) {
              // Bank account was removed from Stripe, clear it from DB
               config = await AdminPaymentConfigModel.findOneAndUpdate(
                {},
                {
                  $unset: {
                    bankAccountId: 1,
                    bankName: 1,
                    accountHolderName: 1,
                    bankAccountLast4: 1
                  },
                  payoutEnabled: false,
                  isConfigured: false
                },
                { new: true }
              );
              bankAccountUpdated = true;
            }
          } catch (error: any) {
            console.error('Error retrieving bank account from Stripe:', error);
            // Don't fail the request if bank account retrieval fails
          }
        }

        // Update account status if changed
        if (config && status !== config.stripeAccountStatus && !bankAccountUpdated) {
          config = await AdminPaymentConfigModel.findOneAndUpdate(
            {},
            { 
              stripeAccountStatus: status,
              payoutEnabled: account.payouts_enabled
            },
            { new: true }
          );
        }

        // If account is not fully onboarded, generate onboarding URL
        if (config?.stripeAccountId && (!account.charges_enabled || !account.payouts_enabled)) {
          try {
            const accountLink = await stripe.accountLinks.create({
              account: config.stripeAccountId,
              refresh_url: `${process.env.FRONTEND_URL}/admin/payment-config?refresh=true`,
              return_url: `${process.env.FRONTEND_URL}/admin/payment-config?success=true`,
              type: 'account_onboarding'
            });
            onboardingUrl = accountLink.url;
          } catch (error) {
            console.error('Error generating onboarding URL:', error);
            // Don't fail the request if onboarding URL generation fails
          }
        }
      }
  
      res.status(200).json({
        success: true,
        data: {
          stripeAccountId: config?.stripeAccountId,
          stripeAccountStatus: config?.stripeAccountStatus,
          bankName: config?.bankName,
          accountHolderName: config?.accountHolderName,
          bankAccountLast4: config?.bankAccountLast4,
          payoutEnabled: config?.payoutEnabled,
          isConfigured: config?.isConfigured,
          onboardingUrl: onboardingUrl // Include onboarding URL if account needs onboarding
        }
      });
    } catch (error: any) {
      res.status(500).json({
        success: false,
        message: 'Failed to get payment configuration',
        error: error.message
      });
    }
  };
  

  export const removeAdminBankAccount = async (req: Request, res: Response) => {
    try {
      const adminUserId = (req as any).user?.userId;
      const config = await AdminPaymentConfigModel.findOne();
  
      if (!config?.stripeAccountId) {
        return res.status(404).json({
          success: false,
          message: "No connected Stripe account found",
        });
      }
  
      const stripeAccountId = config.stripeAccountId;
      try {
        const deleted = await stripe.accounts.del(stripeAccountId);
  
        if (!deleted?.deleted) {
          return res.status(400).json({
            success: false,
            message: "Stripe did not delete the connected account.",
          });
        }
      } catch (err: any) {
        return res.status(400).json({
          success: false,
          message:
            "Failed to delete Stripe connected account. This may happen if it is a Standard account or has pending balances.",
          error: err.message,
        });
      }
      await AdminPaymentConfigModel.findOneAndDelete(
        {stripeAccountId: stripeAccountId},
      );
      return res.status(200).json({
        success: true,
        message: "Stripe connected account deleted successfully and database reset.",
      });
    } catch (error: any) {
      return res.status(500).json({
        success: false,
        message: "Failed to remove Stripe account",
        error: error.message,
      });
    }
  };
  