<template class="p-6 flex flex-col gap-6">
       <div>
           <div class="relative">
               <div class="absolute inset-0 flex items-center" aria-hidden="true">
                   <div class="w-full border-t border-gray-300" />
               </div>
               <div class="relative flex justify-start">
                   <span class="bg-white pr-3 text-base font-semibold leading-6 text-gray-900">General</span>
               </div>
           </div>
           <ul role="list" class="grid grid-cols-1 gap-x-6 gap-y-8 lg:grid-cols-5 xl:gap-x-8 mt-5">
               <li v-for="client in general" v-has-group-permission="client.groupPermission" :key="client.id" @click="navigate(client.to)" class="overflow-hidden rounded-xl border border-gray-200 cursor-pointer hover:border-gray-300">
                   <div class="flex items-center gap-x-4 border-b border-gray-900/5 bg-gray-50 p-2 relative">
                    <span :class="[client.iconBackground, client.iconForeground, 'inline-flex rounded-lg p-3 ring-4 ring-white']">
                      <component :is="client.icon" class="h-6 w-6" aria-hidden="true" />
                    </span>
                       <div class="text-sm font-medium leading-6 text-gray-900">{{ client.name }}</div>
                       <span class="pointer-events-none absolute right-6 top-6 text-gray-300 group-hover:text-gray-400" aria-hidden="true">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                          <path d="M20 4h1a1 1 0 00-1-1v1zm-1 12a1 1 0 102 0h-2zM8 3a1 1 0 000 2V3zM3.293 19.293a1 1 0 101.414 1.414l-1.414-1.414zM19 4v12h2V4h-2zm1-1H8v2h12V3zm-.707.293l-16 16 1.414 1.414 16-16-1.414-1.414z" />
                        </svg>
                    </span>
                   </div>
               </li>
           </ul>
       </div>
        <div class="mt-12">
            <div class="relative">
                <div class="absolute inset-0 flex items-center" aria-hidden="true">
                    <div class="w-full border-t border-gray-300" />
                </div>
                <div class="relative flex justify-start">
                    <span class="bg-white pr-3 text-base font-semibold leading-6 text-gray-900">Employees</span>
                </div>
            </div>
            <ul role="list" class="grid grid-cols-1 gap-x-6 gap-y-8 lg:grid-cols-5 xl:gap-x-8 mt-5">
                <li v-for="client in employees" v-has-permission="client.permission" v-has-group-permission="client.groupPermission"  :key="client.id" @click="navigate(client.to)" class="overflow-hidden rounded-xl border border-gray-200 cursor-pointer hover:border-gray-300">
                    <div class="flex items-center gap-x-4 border-b border-gray-900/5 bg-gray-50 p-2 relative">
                        <span :class="[client.iconBackground, client.iconForeground, 'inline-flex rounded-lg p-3 ring-4 ring-white']">
                          <component :is="client.icon" class="h-6 w-6" aria-hidden="true" />
                        </span>
                        <div class="text-sm font-medium leading-6 text-gray-900">{{ client.name }}</div>
                        <span class="pointer-events-none absolute right-6 top-6 text-gray-300 group-hover:text-gray-400" aria-hidden="true">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                              <path d="M20 4h1a1 1 0 00-1-1v1zm-1 12a1 1 0 102 0h-2zM8 3a1 1 0 000 2V3zM3.293 19.293a1 1 0 101.414 1.414l-1.414-1.414zM19 4v12h2V4h-2zm1-1H8v2h12V3zm-.707.293l-16 16 1.414 1.414 16-16-1.414-1.414z" />
                            </svg>
                        </span>
                    </div>
                </li>
            </ul>
        </div>
        <div class="mt-12">
            <div class="relative">
                <div class="absolute inset-0 flex items-center" aria-hidden="true">
                    <div class="w-full border-t border-gray-300" />
                </div>
                <div class="relative flex justify-start">
                    <span class="bg-white pr-3 text-base font-semibold leading-6 text-gray-900">Prices, Sales & Discounts</span>
                </div>
            </div>
            <ul role="list" class="grid grid-cols-1 gap-x-6 gap-y-8 lg:grid-cols-5 xl:gap-x-8 mt-5">
                <li v-for="client in pricingSalesAndDiscounts" v-has-group-permission="client.groupPermission" :key="client.id" @click="navigate(client.to)" class="overflow-hidden rounded-xl border border-gray-200 cursor-pointer hover:border-gray-300">
                    <div class="flex items-center gap-x-4 border-b border-gray-900/5 bg-gray-50 p-2 relative">
                    <span :class="[client.iconBackground, client.iconForeground, 'inline-flex rounded-lg p-3 ring-4 ring-white']">
                      <component :is="client.icon" class="h-6 w-6" aria-hidden="true" />
                    </span>
                        <div class="text-sm font-medium leading-6 text-gray-900">{{ client.name }}</div>
                        <span class="pointer-events-none absolute right-6 top-6 text-gray-300 group-hover:text-gray-400" aria-hidden="true">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                          <path d="M20 4h1a1 1 0 00-1-1v1zm-1 12a1 1 0 102 0h-2zM8 3a1 1 0 000 2V3zM3.293 19.293a1 1 0 101.414 1.414l-1.414-1.414zM19 4v12h2V4h-2zm1-1H8v2h12V3zm-.707.293l-16 16 1.414 1.414 16-16-1.414-1.414z" />
                        </svg>
                    </span>
                    </div>
                </li>
            </ul>
        </div>

            <div class="mt-12">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center" aria-hidden="true">
                        <div class="w-full border-t border-gray-300" />
                    </div>
                    <div class="relative flex justify-start">
                        <span class="bg-white pr-3 text-base font-semibold leading-6 text-gray-900">Advanced Setup</span>
                    </div>
                </div>
                <ul role="list" class="grid grid-cols-1 gap-x-6 gap-y-8 lg:grid-cols-5 xl:gap-x-8 mt-5">
                    <li v-for="client in advancedSetup" :key="client.id" v-has-group-permission="client.groupPermission" @click="navigate(client.to)" v-has-package-feature="{feature: client.feature_name, is_feature_check: client.is_feature_check}" class="overflow-hidden rounded-xl border border-gray-200 cursor-pointer hover:border-gray-300">
                        <div class="flex items-center gap-x-4 border-b border-gray-900/5 bg-gray-50 p-2 relative">
                                <span :class="[client.iconBackground, client.iconForeground, 'inline-flex rounded-lg p-3 ring-4 ring-white']">
                                  <component :is="client.icon" class="h-6 w-6" aria-hidden="true" />
                                </span>
                            <div class="text-sm font-medium leading-6 text-gray-900">{{ client.name }}</div>
                            <span class="pointer-events-none absolute right-6 top-6 text-gray-300 group-hover:text-gray-400" aria-hidden="true">
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                      <path d="M20 4h1a1 1 0 00-1-1v1zm-1 12a1 1 0 102 0h-2zM8 3a1 1 0 000 2V3zM3.293 19.293a1 1 0 101.414 1.414l-1.414-1.414zM19 4v12h2V4h-2zm1-1H8v2h12V3zm-.707.293l-16 16 1.414 1.414 16-16-1.414-1.414z" />
                                    </svg>
                                </span>
                        </div>
                    </li>
                </ul>
            </div>


</template>

<script setup>
import {
    CalendarDaysIcon,
    CurrencyDollarIcon
} from "@heroicons/vue/24/outline/index.js";
import router from "../../router/router.js";
import {computed, inject, onMounted} from "vue";
import {
    UsersIcon,
    MapIcon,
    WindowIcon,
    ReceiptPercentIcon,
    Cog8ToothIcon,
    CurrencyBangladeshiIcon,
    BriefcaseIcon,
    ListBulletIcon,
    BoltIcon,
    ShieldCheckIcon,
    CircleStackIcon,
    ServerIcon,
    BanknotesIcon,
    PuzzlePieceIcon,
    AdjustmentsHorizontalIcon, VariableIcon,BellAlertIcon
} from '@heroicons/vue/24/outline'
import store from "../../store/index.js";

const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
onMounted(() => {
    if (setBreadcrumbs) {
        setBreadcrumbs([
            { name: 'Settings', to: {name: 'Settings'}, current: true },
        ]);
    }
});

const permissionsLoaded = computed(() => store.state.app.permissions.length > 0);

// `can` function with fallback for unloaded permissions
const can = (permission) => {
    if (!permissionsLoaded.value) {
        console.log('Permissions not loaded yet.');
        return false;
    }
    console.log('Permissions loaded.');
    return store.getters['hasPermission'](permission);
};

const statuses = {
    Paid: 'text-green-700 bg-green-50 ring-green-600/20',
    Withdraw: 'text-gray-600 bg-gray-50 ring-gray-500/10',
    Overdue: 'text-red-700 bg-red-50 ring-red-600/10',
}
const general = [
    {
        id: 1,
        name: 'General',
        icon: Cog8ToothIcon,
        to: 'GeneralSetting',
        iconForeground: 'text-teal-700',
        iconBackground: 'bg-teal-50',
        groupPermission: 'general'
    },
    {
        id: 2,
        name: 'Business',
        icon: BriefcaseIcon,
        to: 'BusinessSetting',
        iconForeground: 'text-purple-700',
        iconBackground: 'bg-purple-50',
    },
    {
        id: 3,
        name: 'Profile',
        icon: UsersIcon,
        to: 'Profile',
        iconForeground: 'text-sky-700',
        iconBackground: 'bg-sky-50',
    },
    {
        id: 4,
        name: 'Locations',
        icon: MapIcon,
        to: 'LocationSetting',
        iconForeground: 'text-purple-700',
        iconBackground: 'bg-purple-50',
    },


]
const employees = [
    {
        id: 1,
        name: 'Employees',
        icon: UsersIcon ,
        to: 'UsersSetting',
        iconForeground: 'text-purple-700',
        iconBackground: 'bg-purple-50',
        groupPermission: 'employees'
    },
    {
        id: 2,
        name: 'Employee Schedule',
        icon: CalendarDaysIcon,
        to: 'UserScheduleSetting',
        iconForeground: 'text-sky-700',
        iconBackground: 'bg-sky-50',
        groupPermission: 'employee-schedules'
    },
    {
        id: 3,
        name: 'Roles & Permissions',
        icon: ShieldCheckIcon,
        to: 'RolesAndPermissionsSetting',
        iconForeground: 'text-rose-700',
        iconBackground: 'bg-rose-50',
        groupPermission: 'roles-permissions'
    },
    {
        id: 4,
        name: 'Payroll & Commission Rules',
        icon: CurrencyDollarIcon,
        to: { name: 'PayrollAndCommissionsSetting', hash: '#payroll' },
        iconForeground: 'text-teal-700',
        iconBackground: 'bg-teal-50',
        groupPermission: 'payroll-and-commissions'
        // permission: 'create-payroll-and-commissions'
    },
]
const pricingSalesAndDiscounts =[
    {
        id: 7,
        name: 'Discounts',
        icon: ReceiptPercentIcon,
        to: 'DiscountsSetting',
        iconForeground: 'text-sky-700',
        iconBackground: 'bg-sky-50',
        groupPermission: 'discounts'
    },
    {
        id: 8,
        name: 'Taxes',
        icon: CurrencyBangladeshiIcon,
        to: 'TaxSetting',
        iconForeground: 'text-teal-700',
        iconBackground: 'bg-teal-50',
        groupPermission: 'taxes'
    },
    {
        id: 17,
        name: 'Pricing Groups',
        icon: CurrencyDollarIcon,
        to: 'PricingGroupSetting',
        iconForeground: 'text-yellow-700',
        iconBackground: 'bg-yellow-50',
    },

]
const advancedSetup = [
    {
        id: 9,
        name: 'Checklists',
        feature_name:'checklists',
        is_feature_check:false,
        icon: ListBulletIcon,
        to: 'ChecklistsSetting',
        iconForeground: 'text-rose-700',
        iconBackground: 'bg-rose-50',
        groupPermission: 'checklists'
    },
    {
        id: 11,
        name: 'Statuses',
        icon: BoltIcon,
        feature_name:'statuses',
        is_feature_check:false,
        to: 'StatusesSetting',
        iconForeground: 'text-sky-700',
        iconBackground: 'bg-sky-50',
        groupPermission: 'statuses'
    },
    {
        id: 12,
        name: 'Resource Catalog',
        icon: CircleStackIcon,
        feature_name:'catalog',
        is_feature_check:false,
        to: 'ResourceCatalog',
        iconForeground: 'text-yellow-700',
        iconBackground: 'bg-yellow-50',
        groupPermission: 'resource-catalog'
    },
    {
        id: 13,
        name: 'Registers',
        icon: ServerIcon,
        to: 'RegistersSetting',
        feature_name:'registers',
        is_feature_check:false,
        iconForeground: 'text-purple-700',
        iconBackground: 'bg-purple-50',
        groupPermission: 'registers'
    },
    {
        id: 14,
        name: 'Widgets',
        icon: WindowIcon,
        feature_name:'widgets',
        is_feature_check: true,
        to: 'WidgetsSetting',
        iconForeground: 'text-teal-700',
        iconBackground: 'bg-teal-50',
    },
    {
        id: 15,
        name: 'Form Customization',
        icon: AdjustmentsHorizontalIcon,
        feature_name:'formcustomization',
        is_feature_check:false,
        to: 'FormCustomizationSetting',
        iconForeground: 'text-sky-700',
        iconBackground: 'bg-sky-50',
    },
    {
        id: 17,
        name: 'Payment Methods',
        icon: BanknotesIcon,
        feature_name:'paymentmethods',
        is_feature_check:false,
        to: 'PaymentMethods',
        iconForeground: 'text-sky-700',
        iconBackground: 'bg-sky-50',
    },
    {
        id: 16,
        name: 'Integrations',
        icon: PuzzlePieceIcon,
        feature_name:'integrations',
        is_feature_check:false,
        to: 'IntegrationsSetting',
        iconForeground: 'text-sky-700',
        iconBackground: 'bg-sky-50',
    },
    {
        id: 17,
        name: 'Prints',
        icon: VariableIcon,
        feature_name:'print',
        is_feature_check:false,
        to: 'PrintsSetting',
        iconForeground: 'text-yellow-700',
        iconBackground: 'bg-yellow-50',
    },
    {
        id: 17,
        name: 'Notifications',
        icon: BellAlertIcon,
        feature_name:'notification',
        is_feature_check:false,
        to: 'NotificationsSetting',
        iconForeground: 'text-sky-700',
        iconBackground: 'bg-sky-50',
    },

]
function navigate(to){
    if (typeof to === 'string') {
        router.push({ name: to });
    } else if (to && typeof to === 'object') {
        router.push(to);
    }
}


</script>
