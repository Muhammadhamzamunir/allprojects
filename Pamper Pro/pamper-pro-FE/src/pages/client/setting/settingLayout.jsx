import { Outlet } from 'react-router-dom';
import ClientSecondaryLayout from '../../../layout/clientSecondaryLayout';
import Settings from './setting';
export default function SettingLayout() {
  return (
    <ClientSecondaryLayout>
      <Settings />
    </ClientSecondaryLayout>
  );
}

