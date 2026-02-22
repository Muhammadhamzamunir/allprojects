import { Outlet } from 'react-router-dom';
import SecondarySidebarLayout from '../../../../layout/secondarySidebarLayout';
import SecurePayments from '../../../../components/svgIcons/securePayments';
import { Subscription } from '../../../../components/svgIcons/subscription';
import { CommissionPlatformFee } from '../../../../components/svgIcons/commissionPlatFormFee';
export default function PaymentAndSubscriptionLayout() {
  const MENU_ITEMS = [
    {
      id: 'setup-payment-gateway',
      label: 'Setup Payment Gateway',
      path: '/admin/settings/payment-and-subscription/setup-payment-gateway',
      icon: SecurePayments,
    },
    {
      id: 'subscription-plan',
      label: 'Subscription Plan Prices',
      path: '/admin/settings/payment-and-subscription/subscription-plan',
      icon: Subscription,
    },
    {
      id: 'commission-platform-fee',
      label: 'Commission / Platform Fee',
      path: '/admin/settings/payment-and-subscription/commission-platform-fee',
      icon: CommissionPlatformFee,
    },
  ];

  return (
    <SecondarySidebarLayout menuItems={MENU_ITEMS} title="Payment & Subscription">
      <Outlet />
    </SecondarySidebarLayout>
  );
}
