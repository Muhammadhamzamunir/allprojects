import { Home } from '../../components/svgIcons/home';
import { Scissors } from '../../components/svgIcons/scissors';
import { Booking } from '../../components/svgIcons/booking';
import Book from '../../components/svgIcons/book';
import { Calender } from '../../components/svgIcons/calender';
import { Subscription } from '../../components/svgIcons/subscription';
import { Reviews } from '../../components/svgIcons/reviews';
import { Setting } from '../../components/svgIcons/setting';
import Income from '../../components/svgIcons/income';

export const professionalNavItems = [
  {
    icon: Home,
    name: 'Dashboard',
    link: '/professional',
  },
  {
    icon: Scissors,
    name: 'Service Management ',
    link: '/professional/service-management',
  },
  {
    icon: Calender,
    name: 'Availability Calendar',
    link: '/professional/availability-calendar',
  },
  {
    icon: Booking,
    name: 'Booking Management',
    link: '/professional/booking-management',
  },
  {
    icon: Income,
    name: 'Income & Analytics',
    link: '/professional/income-analytics',
  },
  {
    icon: Subscription,
    name: 'Subscriptions',
    link: '/professional/subscriptions',
  },
  {
    icon: Reviews,
    name: 'Reviews & Ratings',
    link: '/professional/reviews',
  },
  {
    icon: Setting,
    name: 'Settings',
    link: '/professional/settings',
  },
];
