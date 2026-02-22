import {
    CalendarDaysIcon,
    HomeIcon,
    WrenchScrewdriverIcon,
    RectangleGroupIcon,
    UserCircleIcon,
    ClockIcon,
    LockClosedIcon,
    ArrowRightStartOnRectangleIcon,
    UserGroupIcon,
    ShoppingBagIcon,
    UserPlusIcon,ListBulletIcon,
    DocumentChartBarIcon
} from "@heroicons/vue/24/outline/index.js";
import {BuildingLibraryIcon} from "@heroicons/vue/16/solid/index.js";
import { group } from "@formkit/icons";


const state = {
    primarySideNavigation: [
        { name: 'Dashboard', is_feature_check: false, feature_name:'dashboard', to: { name: 'Dashboard', path: '/dashboard' }, icon: HomeIcon },
        { name: 'Bookings',is_feature_check: false,  feature_name:'bookings',  to: { name: 'Booking', path: '/bookings' }, icon: CalendarDaysIcon },
        { name: 'Tasks', is_feature_check: true,  feature_name:'tasks', group_permission: 'tasks',  to: { name: 'Tasks', path: '/tasks' }, icon: ListBulletIcon },
        { name: 'Leads', is_feature_check: false,  feature_name:'leads', group_permission: 'leads',  to: { name: 'Leads', path: '/leads' }, icon: UserPlusIcon },
        { name: 'Clients',is_feature_check: false,  feature_name:'clients', group_permission: '', to: { name: 'Customers', path: '/clients' }, icon: UserGroupIcon },
        { name: 'Sales', is_feature_check: false, business_feature: 'repair_only_mode', group_permission: 'sales',   feature_name:'sales', to: { name: 'Sale', path: '/sale' }, icon: ShoppingBagIcon },
        { name: 'Work Orders', is_feature_check: false,  feature_name:'workorders', group_permission: 'work-orders', to: { name: 'WorkOrders', path: '/work-orders' }, icon: WrenchScrewdriverIcon },
    ],
    secondarySideNavigation: [
        { name: 'Inventory', is_feature_check: false,  feature_name:'inventory', to: { name: 'Inventory', path: '/inventory' }, icon: RectangleGroupIcon },
        { name: 'Finance', is_feature_check: false,  feature_name:'finance', to: { name: 'finance', path: '/finance' }, icon: BuildingLibraryIcon },
        { name: 'Reports', is_feature_check: false,  feature_name:'reports', group_permission: 'reports', to: { name: 'Reports', path: '/reports' }, icon: DocumentChartBarIcon },

    ],
    userNavigation: [
        { name: 'Profile', to: {name: 'Sale'} , icon: UserCircleIcon },
        { name: 'Clock In', to: {name: 'Sale'}, icon: ClockIcon },
        { name: 'Lock', to: {name: 'Sale'}, icon: LockClosedIcon },
        { name: 'Sign out', to: {name: 'Lo'}, icon: ArrowRightStartOnRectangleIcon },
    ],
};

const mutations = {
};

const actions = {
};

const getters = {};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
    getters
};
