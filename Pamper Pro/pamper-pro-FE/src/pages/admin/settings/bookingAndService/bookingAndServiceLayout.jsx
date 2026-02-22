import { Outlet } from 'react-router-dom';
import SecondarySidebarLayout from '../../../../layout/secondarySidebarLayout';
import { RoundBook } from '../../../../components/svgIcons/roundBook';
import { Cancellation } from '../../../../components/svgIcons/cancalation';
import { Reschedule } from '../../../../components/svgIcons/reschedule';
export default function BookingAndServiceLayout() {
  const MENU_ITEMS = [
    // {
    //   id: 'default-booking-duration',
    //   label: 'Default Booking Duration',
    //   path: '/admin/settings/booking-and-service/default-booking-duration',
    //   icon: RoundBook,
    // },
    {
      id: 'cancellation-rules',
      label: 'Cancellation Rules',
      path: '/admin/settings/booking-and-service/cancellation-rules',
      icon: Cancellation,
    },
    {
      id: 'reschedule-policy',
      label: 'Reschedule Policy',
      path: '/admin/settings/booking-and-service/reschedule-policy',
      icon: Reschedule,
    },
  ];

  return (
    <SecondarySidebarLayout menuItems={MENU_ITEMS} title="Booking & Service">
      <Outlet />
    </SecondarySidebarLayout>
  );
}
