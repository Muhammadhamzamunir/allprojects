import mongoose from 'mongoose';
import { ProfessionalSubscriptionModel } from '../models/subscription';
import { UserModel } from '../models/userModel';
import { connectDB } from '../config/database';
import { ProfessionalPlanType, SubscriptionStatus, userRole } from '../utils/enums';

async function seedProfessionalSubscriptions() {
  try {
    await connectDB();
    console.log('Connected to database');

    // Get all professional users
    const professionals = await UserModel.find({
      role: userRole.PROFESSIONAL,
      isDeleted: false,
      signupOtpVerified: true
    }).limit(10); // Limit to 10 professionals for seeding

    if (professionals.length === 0) {
      console.log('⚠️  No professional users found. Please create professional users first.');
      process.exit(0);
    }

    console.log(`📋 Found ${professionals.length} professional users\n`);

    // Check if subscriptions already exist for these professionals
    const existingSubscriptions = await ProfessionalSubscriptionModel.find({
      userId: { 
        $in: professionals.map(prof => prof._id)
      }
    });

    if (existingSubscriptions.length > 0) {
      console.log(`⚠️  Found ${existingSubscriptions.length} existing subscriptions for these professionals`);
      console.log('Skipping seed to avoid duplicates...');
      process.exit(0);
    }

    // Calculate dates for subscriptions
    const now = new Date();
    const thirtyDaysFromNow = new Date();
    thirtyDaysFromNow.setDate(thirtyDaysFromNow.getDate() + 30);
    
    const sevenDaysAgo = new Date();
    sevenDaysAgo.setDate(sevenDaysAgo.getDate() - 7);
    
    const fifteenDaysAgo = new Date();
    fifteenDaysAgo.setDate(fifteenDaysAgo.getDate() - 15);

    // Create subscription data for each professional
    const subscriptions = professionals.map((professional, index) => {
      // Distribute different plan types and statuses
      const planTypeIndex = index % 3; // Cycle through plan types
      const statusIndex = index % 6; // Cycle through statuses
      
      let planType: ProfessionalPlanType;
      let status: SubscriptionStatus;
      let trialStartDate: Date | undefined;
      let trialEndDate: Date | undefined;
      let currentPeriodStart: Date | undefined;
      let currentPeriodEnd: Date | undefined;
      let bookingCutPercentage: number;
      let monthlyBookingLimit: number | undefined;
      let servicesLimit: number | undefined;

      // Assign plan type
      switch (planTypeIndex) {
        case 0:
          planType = ProfessionalPlanType.FREE_TRIAL;
          bookingCutPercentage = 20;
          monthlyBookingLimit = 10;
          servicesLimit = 5;
          break;
        case 1:
          planType = ProfessionalPlanType.STANDARD;
          bookingCutPercentage = 10;
          monthlyBookingLimit = undefined;
          servicesLimit = undefined;
          break;
        case 2:
          planType = ProfessionalPlanType.PREMIUM;
          bookingCutPercentage = 5;
          monthlyBookingLimit = undefined;
          servicesLimit = undefined;
          break;
        default:
          planType = ProfessionalPlanType.FREE_TRIAL;
          bookingCutPercentage = 20;
          monthlyBookingLimit = 10;
          servicesLimit = 5;
      }

      // Assign status and dates
      switch (statusIndex) {
        case 0:
          status = SubscriptionStatus.ACTIVE;
          currentPeriodStart = sevenDaysAgo;
          currentPeriodEnd = thirtyDaysFromNow;
          break;
        case 1:
          status = SubscriptionStatus.TRIALING;
          trialStartDate = sevenDaysAgo;
          trialEndDate = thirtyDaysFromNow;
          currentPeriodStart = sevenDaysAgo;
          currentPeriodEnd = thirtyDaysFromNow;
          break;
        case 2:
          status = SubscriptionStatus.ACTIVE;
          currentPeriodStart = fifteenDaysAgo;
          currentPeriodEnd = new Date(now.getTime() + 15 * 24 * 60 * 60 * 1000);
          break;
        case 3:
          status = SubscriptionStatus.CANCELLED;
          currentPeriodStart = fifteenDaysAgo;
          currentPeriodEnd = new Date(now.getTime() + 15 * 24 * 60 * 60 * 1000);
          break;
        case 4:
          status = SubscriptionStatus.EXPIRED;
          currentPeriodStart = new Date(now.getTime() - 60 * 24 * 60 * 60 * 1000);
          currentPeriodEnd = new Date(now.getTime() - 30 * 24 * 60 * 60 * 1000);
          break;
        case 5:
          status = SubscriptionStatus.PAST_DUE;
          currentPeriodStart = new Date(now.getTime() - 45 * 24 * 60 * 60 * 1000);
          currentPeriodEnd = new Date(now.getTime() - 15 * 24 * 60 * 60 * 1000);
          break;
        default:
          status = SubscriptionStatus.ACTIVE;
          currentPeriodStart = sevenDaysAgo;
          currentPeriodEnd = thirtyDaysFromNow;
      }

      const professionalId = professional._id as mongoose.Types.ObjectId;
      return {
        userId: professionalId,
        planType,
        status,
        trialStartDate,
        trialEndDate,
        currentPeriodStart,
        currentPeriodEnd,
        cancelAtPeriodEnd: status === SubscriptionStatus.CANCELLED,
        bookingCutPercentage,
        monthlyBookingLimit,
        servicesLimit,
        // Optional: Add some Stripe IDs for testing (you can remove these if not needed)
        stripeCustomerId: `cus_test_${professionalId.toString().substring(0, 8)}`,
        stripeSubscriptionId: status !== SubscriptionStatus.EXPIRED ? `sub_test_${professionalId.toString().substring(0, 8)}` : undefined,
        stripePriceId: `price_test_${planType}_${professionalId.toString().substring(0, 8)}`
      };
    });

    // Insert subscriptions
    const insertedSubscriptions = await ProfessionalSubscriptionModel.insertMany(subscriptions);
    console.log(`✅ Successfully seeded ${insertedSubscriptions.length} professional subscriptions:\n`);

    // Group by plan type and status
    const subscriptionsByPlan: { [key: string]: any[] } = {};
    const subscriptionsByStatus: { [key: string]: any[] } = {};

    insertedSubscriptions.forEach(sub => {
      // Group by plan type
      if (!subscriptionsByPlan[sub.planType]) {
        subscriptionsByPlan[sub.planType] = [];
      }
      subscriptionsByPlan[sub.planType].push(sub);

      // Group by status
      if (!subscriptionsByStatus[sub.status]) {
        subscriptionsByStatus[sub.status] = [];
      }
      subscriptionsByStatus[sub.status].push(sub);
    });

    console.log('📊 Subscriptions by Plan Type:');
    Object.entries(subscriptionsByPlan).forEach(([planType, subs]) => {
      console.log(`   ${planType}: ${subs.length}`);
    });

    console.log('\n📊 Subscriptions by Status:');
    Object.entries(subscriptionsByStatus).forEach(([status, subs]) => {
      console.log(`   ${status}: ${subs.length}`);
    });

    console.log('\n📝 Sample subscriptions:');
    insertedSubscriptions.slice(0, 5).forEach((sub, index) => {
      const userId = sub.userId as mongoose.Types.ObjectId;
      const professional = professionals.find(p => (p._id as mongoose.Types.ObjectId).toString() === userId.toString());
      console.log(`\n   ${index + 1}. ${professional?.name || 'Unknown'} (${professional?.email || 'N/A'})`);
      console.log(`      Plan: ${sub.planType}`);
      console.log(`      Status: ${sub.status}`);
      if (sub.currentPeriodStart && sub.currentPeriodEnd) {
        console.log(`      Period: ${sub.currentPeriodStart.toLocaleDateString()} - ${sub.currentPeriodEnd.toLocaleDateString()}`);
      }
      if (sub.trialStartDate && sub.trialEndDate) {
        console.log(`      Trial: ${sub.trialStartDate.toLocaleDateString()} - ${sub.trialEndDate.toLocaleDateString()}`);
      }
      console.log(`      Booking Cut: ${sub.bookingCutPercentage}%`);
    });

    process.exit(0);
  } catch (error: any) {
    console.error('❌ Error seeding professional subscriptions:', error.message);
    if (error.code === 11000) {
      console.error('Duplicate key error - some subscriptions may already exist');
    }
    console.error(error.stack);
    process.exit(1);
  }
}

// Run seed if called directly
if (require.main === module) {
  seedProfessionalSubscriptions();
}

export default seedProfessionalSubscriptions;

