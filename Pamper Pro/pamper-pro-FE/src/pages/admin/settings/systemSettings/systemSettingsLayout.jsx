import { Outlet } from 'react-router-dom';
import SecondarySidebarLayout from '../../../../layout/secondarySidebarLayout';
import { Version } from '../../../../components/svgIcons/version';
import { Maintance } from '../../../../components/svgIcons/maintance';

export default function SystemSettingsLayout() {
  const MENU_ITEMS = [
    {
      id: 'platform-version',
      label: 'Platform Version & Updates',
      path: '/admin/settings/system-settings/platform-version',
      icon: Version,
    },
    {
      id: 'maintenance-mode',
      label: 'Maintenance Mode',
      path: '/admin/settings/system-settings/maintenance-mode',
      icon: Maintance,
    },
  ];

  return (
    <SecondarySidebarLayout menuItems={MENU_ITEMS} title="System Settings" cl>
      <Outlet />
    </SecondarySidebarLayout>
  );
}
