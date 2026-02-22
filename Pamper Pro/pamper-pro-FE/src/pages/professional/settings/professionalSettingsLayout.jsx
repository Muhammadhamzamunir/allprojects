import { Outlet } from 'react-router-dom';
import SecondarySidebarLayout from '../../../layout/secondarySidebarLayout';
import { User } from '../../../components/svgIcons/user';
import { Bell } from '../../../components/svgIcons/bell';
import { ShieldCheck } from '../../../components/svgIcons/shieldCheck';
import { Trash } from '../../../components/svgIcons/trash';
import Income from '../../../components/svgIcons/income';
export default function ProfessionalSettingsLayout() {
  const MENU_ITEMS = [
    {
      id: 'personal-info',
      label: 'Personal Info',
      path: '/professional/settings/personal-info',
      icon: User,
    },
    {
      id: 'portfolio-upload',
      label: 'Portfolio Upload',
      path: '/professional/settings/portfolio-upload',
      icon: Income,
    },
    {
      id: 'business-info',
      label: 'Notification Preferences',
      path: '/professional/settings/notification-preferences',
      icon: Bell,
    },
    {
      id: 'security',
      label: 'Security Settings',
      path: '/professional/settings/security-settings',
      icon: ShieldCheck,
    },
    {
      id: 'privacy-policy',
      label: 'Deactivate / Delete Account',
      path: '/professional/settings/deactivate-delete-account',
      icon: Trash,
    },
  ];

  return (
    <SecondarySidebarLayout menuItems={MENU_ITEMS} title="Settings" isBackButton={false}>
      <Outlet />
    </SecondarySidebarLayout>
  );
}
