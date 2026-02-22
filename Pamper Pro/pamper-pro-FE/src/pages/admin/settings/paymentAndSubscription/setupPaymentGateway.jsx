import React, { useState } from 'react';
import { toast } from 'sonner';
import Button from '../../../../modules/atoms/button';
import IconButton from '../../../../modules/molecules/iconButton';
import Stripe from '../../../../components/svgIcons/stripe';
import Danger from '../../../../components/svgIcons/danger';
import Loader from '../../../../modules/atoms/loader';
import {
  useGetSetupPaymentGatewayQuery,
  useUpdateOnBoardingURLMutation,
  useRemoveSetupPaymentGatewayMutation,
} from '../../../../store/api/admin/settingApi';
import BankAccountCard from '../../../../components/admin/setting/paymentAndSubscription/bankAccountCard';

export default function SetupPaymentGateway() {
  const [showRemoveModal, setShowRemoveModal] = useState(false);
  const { data: gatewayData, isLoading: isLoadingOnBoardingVerification } =
    useGetSetupPaymentGatewayQuery();
  const [updateOnBoardingURL, { isLoading: isLoadingUpdateOnBoardingURL }] =
    useUpdateOnBoardingURLMutation();
  const [removeSetupPaymentGateway, { isLoading: isLoadingRemoveSetupPaymentGateway }] =
    useRemoveSetupPaymentGatewayMutation();
  const handleButtonClick = () => {
    if (gatewayData?.data) {
      window.open(gatewayData?.data?.onboardingUrl, '_blank');
      return;
    }
    updateOnBoardingURL()
      .unwrap()
      .then(({ data }) => {
        window.open(data?.onboardingUrl, '_blank');
        return;
      })
      .catch(error => {
        toast.error(error.data.message);
      });
  };

  const handleRemove = () => {
    removeSetupPaymentGateway()
      .unwrap()
      .then(({ data }) => {})
      .catch(error => {
        toast.error(error.data.message);
      });
  };

  if (isLoadingOnBoardingVerification) {
    return (
      <div className="flex items-center justify-center ">
        <Loader fullPage size={48} color="#004C4C" />
      </div>
    );
  }

  const accountData = gatewayData?.data || {};

  return (
    <>
      {/* Onboarding URL available but not active */}
      {!gatewayData?.data && (
        <div className="bg-[#E6EDED] rounded-2xl p-6 lg:max-w-xl max-w-full">
          <h1 className="text-2xl font-medium text-black mb-6 font-outfit">
            Setup Payment Gateway
          </h1>
          <div>
            <IconButton
              disabled={isLoadingUpdateOnBoardingURL}
              loading={isLoadingUpdateOnBoardingURL}
              icon={<Stripe />}
              className="bg-[#635BFF]! hover:bg-[#5049C6]! w-full! text-base! font-medium! text-white! border-none!"
              text="Continue to Verification"
              variant="primary"
              size="xxl"
              onClick={handleButtonClick}
            />
          </div>
        </div>
      )}

      {/* Setup Incomplete */}
      {gatewayData?.data && gatewayData?.data?.stripeAccountStatus !== 'active' && (
        <div className="bg-[#E6EDED] text-center rounded-2xl p-6 lg:max-w-xl max-w-full">
          <Danger className="w-24 h-24 mx-auto mb-4" />
          <h1 className="text-3xl font-medium text-black mb-6 font-outfit">Setup Incomplete</h1>
          <p className="text-[18px] text-[#101010] mb-6 font-outfit">
            Your Stripe verification is pending. Please complete the setup to receive payments.
          </p>
          <div>
            <IconButton
              disabled={isLoadingUpdateOnBoardingURL}
              icon={<Stripe />}
              className="bg-[#635BFF] hover:bg-[#5049C6] text-white! text-base! font-medium! w-full"
              text="Continue to Verification"
              variant="secondary"
              size="lg"
              onClick={handleButtonClick}
            />
          </div>
        </div>
      )}

      {/* Active Configuration */}
      {gatewayData?.data?.stripeAccountStatus === 'active' && accountData.isConfigured && (
        <div className="bg-[#E6EDED] rounded-2xl p-6 lg:max-w-3xl max-w-full">
          <h1 className="text-2xl font-medium text-black mb-6 font-outfit">
            Payment Gateway Configuration
          </h1>

          {/* Personal Bank Account Section */}
          <div className="mb-6">
            <div className="flex items-center justify-between mb-4">
              <h2 className="text-base font-normal leading-[121%] text-[#001B1B] font-outfit">
                Personal Bank Account
              </h2>
              <span className="inline-flex items-center gap-2 font-normal bg-[#2CA860] text-white px-2 py-1 rounded-full text-[12px]  font-outfit">
                <svg
                  width="16"
                  height="16"
                  viewBox="0 0 16 16"
                  fill="none"
                  xmlns="http://www.w3.org/2000/svg"
                >
                  <path
                    d="M13.3333 4L6 11.3333L2.66667 8"
                    stroke="currentColor"
                    strokeWidth="2"
                    strokeLinecap="round"
                    strokeLinejoin="round"
                  />
                </svg>
                Configured
              </span>
            </div>

            <BankAccountCard accountData={accountData} />
          </div>

          {/* Payouts Status */}
          {accountData.payoutEnabled && (
            <div className="mb-6">
              <p className="text-base font-normal leading-[121%] text-[#001B1B] font-outfit">
                Payouts: Enabled
              </p>
            </div>
          )}

          <div className="flex gap-4">
            <Button
              disabled={isLoadingRemoveSetupPaymentGateway}
              variant="outline"
              size="lg"
              className="flex-1 bg-[#FCE5E5]! hover:bg-[#FCE5E5]/80 text-[#EB0004]! border-none! font-outfit"
              onClick={() => handleRemove()}
            >
              {isLoadingRemoveSetupPaymentGateway ? <Loader size="sm" color="#004D4D" /> : 'Remove'}
            </Button>
          </div>
        </div>
      )}
    </>
  );
}
