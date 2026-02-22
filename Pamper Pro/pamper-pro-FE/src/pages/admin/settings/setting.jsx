import { Outlet, useNavigate, useLocation } from 'react-router-dom';
import SettingCard from '../../../modules/molecules/settingCard';
import GeneralSetting from '../../../components/svgIcons/generalSetting';
import { User } from '../../../components/svgIcons/user';
import { BookingAndService } from '../../../components/svgIcons/bookingAndService';
import SystemSetting from '../../../components/svgIcons/systemSetting';
import { Subscription } from '../../../components/svgIcons/subscription';

export default function Setting() {
  const navigate = useNavigate();
  const location = useLocation();

  const settingCards = [
    {
      id: '1',
      title: 'General Settings',
      description: 'Manage contact information, timezone, and general preferences.',
      icon: GeneralSetting,
      path: '/admin/settings/general',
    },
    {
      id: '2',
      title: 'User Role and Permissions',
      description: 'Manage user roles and permissions.',
      icon: User,
      path: '/admin/settings/user-role-and-permissions',
    },
    {
      id: '3',
      title: 'Booking & Service',
      description: 'Manage booking and service settings.',
      icon: BookingAndService,
      path: '/admin/settings/booking-and-service',
    },

    {
      id: '4',
      title: 'Payment & Subscription',
      description: 'Manage payment and subscription settings.',
      icon: Subscription,
      path: '/admin/settings/payment-and-subscription',
    },
    {
      id: '5',
      title: 'System Settings',
      description: 'Manage system settings.',
      icon: SystemSetting,
      path: '/admin/settings/system-settings',
    },
  ];

  // Check if we're on a nested route (not the index route)
  const isNestedRoute = location.pathname !== '/admin/settings';

  // If on a nested route, render the outlet (child routes)
  if (isNestedRoute) {
    return <Outlet />;
  }

  // Otherwise, render the settings cards
  return (
    <div className="grid lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-4">
      {settingCards.map(card => (
        <SettingCard
          key={card.id}
          title={card.title}
          description={card.description}
          icon={card.icon}
          onClick={() => navigate(card.path)}
        />
      ))}
    </div>
  );
}
