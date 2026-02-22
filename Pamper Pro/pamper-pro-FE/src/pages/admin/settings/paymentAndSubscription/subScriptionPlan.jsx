import React, { useMemo } from 'react';
import { useNavigate } from 'react-router-dom';
import { useGetSubscriptionPlanPricesQuery } from '../../../../store/api/admin/settingApi';
import Loader from '../../../../modules/atoms/loader';
import PlanCard from '../../../../modules/molecules/planCard';

export default function SubScriptionPlan() {
  const navigate = useNavigate();
  const { data: subscriptionPlanPricesData, isLoading } = useGetSubscriptionPlanPricesQuery();

  const { professionalPlans, clientPlans } = useMemo(() => {
    if (!subscriptionPlanPricesData?.data) {
      return { professionalPlans: [], clientPlans: [] };
    }

    const plans = subscriptionPlanPricesData.data;
    const professional = plans.filter(plan => plan.userType === 'professional');
    const client = plans.filter(plan => plan.userType === 'client');

    // Sort professional plans: free_trial, standard, premium
    const professionalSorted = professional.sort((a, b) => {
      const order = { free_trial: 0, standard: 1, premium: 2 };
      return (order[a.planType] || 99) - (order[b.planType] || 99);
    });

    // Sort client plans: free_basic, premium
    const clientSorted = client.sort((a, b) => {
      const order = { free_basic: 0, premium: 1 };
      return (order[a.planType] || 99) - (order[b.planType] || 99);
    });

    return {
      professionalPlans: professionalSorted,
      clientPlans: clientSorted,
    };
  }, [subscriptionPlanPricesData]);

  const handleEditPlan = plan => {
    navigate(`/admin/settings/payment-and-subscription/subscription-plan/edit/${plan._id}`);
  };

  if (isLoading) {
    return (
      <div className="bg-[#E6EDED] rounded-2xl p-6 lg:max-w-6xl max-w-full flex items-center justify-center min-h-[400px]">
        <Loader size={48} color="#004C4C" />
      </div>
    );
  }

  return (
    <div className="flex flex-col gap-6">
      <div className="bg-[#E6EDED] rounded-2xl p-6 lg:max-w-6xl max-w-full">
        <h1 className="text-2xl font-medium text-black mb-8 font-outfit">
          Professional Subscription Plan Prices
        </h1>
        <div className="mb-12">
          <div className="grid gap-6 [grid-template-columns:repeat(auto-fit,minmax(260px,1fr))]">
            {professionalPlans.map(plan => (
              <PlanCard key={plan._id} plan={plan} onEdit={handleEditPlan} />
            ))}
          </div>
        </div>
      </div>

      <div className="bg-[#E6EDED] rounded-2xl p-6 lg:max-w-6xl max-w-full">
        <h1 className="text-2xl font-medium text-black mb-8 font-outfit">
          Client Subscription Plan Prices
        </h1>
        <div className="grid gap-6 [grid-template-columns:repeat(auto-fit,minmax(260px,1fr))]">
          {clientPlans.map(plan => (
            <PlanCard key={plan._id} plan={plan} onEdit={handleEditPlan} />
          ))}
        </div>
      </div>
    </div>
  );
}
