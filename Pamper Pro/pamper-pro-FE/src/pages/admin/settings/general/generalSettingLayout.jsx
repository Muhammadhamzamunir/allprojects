import { Outlet } from 'react-router-dom';
import SecondarySidebarLayout from '../../../../layout/secondarySidebarLayout';
import ContactInfoIcon from '../../../../components/svgIcons/contactInfo';
import TimezoneIcon from '../../../../components/svgIcons/timezone';

export default function GeneralSettingLayout() {
  const GENERAL_SETTINGS_MENU_ITEMS = [
    {
      id: 'contact-info',
      label: 'Contact Info',
      path: '/admin/settings/general/contact-info',
      icon: ContactInfoIcon,
    },
    {
      id: 'timezone',
      label: 'Timezone',
      path: '/admin/settings/general/timezone',
      icon: TimezoneIcon,
    },
  ];
  return (
    <SecondarySidebarLayout menuItems={GENERAL_SETTINGS_MENU_ITEMS} title="General Settings">
      <Outlet />
    </SecondarySidebarLayout>
  );
}
