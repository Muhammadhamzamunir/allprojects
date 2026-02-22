import { Outlet } from 'react-router-dom';
import SecondarySidebarLayout from '../../../../layout/secondarySidebarLayout';
import { User } from '../../../../components/svgIcons/user';
export default function RoleAndPermissionLayout() {
  const USER_ROLE_AND_PERMISSIONS_MENU_ITEMS = [
    {
      id: 'user-role-and-permissions',
      label: 'User Role and Permissions',
      path: '/admin/settings/user-role-and-permissions',
      icon: User,
    },
  ];
  return (
    <SecondarySidebarLayout
      menuItems={USER_ROLE_AND_PERMISSIONS_MENU_ITEMS}
      title="User Role and Permissions"
    >
      <Outlet />
    </SecondarySidebarLayout>
  );
}
