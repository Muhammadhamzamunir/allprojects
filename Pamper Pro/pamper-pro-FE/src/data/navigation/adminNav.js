import { Home } from '../../components/svgIcons/home';
import { User } from '../../components/svgIcons/user';
import { Booking } from '../../components/svgIcons/booking';
import { Content } from '../../components/svgIcons/content';
import { Reviews } from '../../components/svgIcons/reviews';
import { Subscription } from '../../components/svgIcons/subscription';
import { Setting } from '../../components/svgIcons/setting';
import { Analytics } from '../../components/svgIcons/analytics';

export const adminNavItems = [
  {
    icon: Home,
    name: 'Dashboard',
    link: '/admin',
    permission: 'home',
  },
  {
    icon: User,
    name: 'User Management',
    link: '/admin/user-management',
    permission: 'users',
  },
  {
    icon: Booking,
    name: 'Booking Overview',
    link: '/admin/booking-overview',
    permission: 'booking',
  },
  {
    icon: Content,
    name: 'Content Management',
    link: '/admin/content-management',
    permission: 'contentManagement',
  },
  {
    icon: Reviews,
    name: 'Reviews',
    link: '/admin/reviews',
    permission: 'reviews',
  },
  {
    icon: Analytics,
    name: 'Analytics',
    link: '/admin/analytics',
    permission: 'analytics',
  },
  {
    icon: Subscription,
    name: 'Subscriptions & Payments',
    link: '/admin/subscriptions-payments',
    permission: 'subscriptionPlan',
  },
  {
    icon: Setting,
    name: 'Settings',
    link: '/admin/settings',
    permission: 'settings',
  },
];
