<template class="p-6 flex flex-col gap-6">
    <div>
        <div class="grid grid-cols-1 sm:hidden mb-4">
            <select
                v-model="selectedTab"
                @change="setActiveTab(selectedTab)"
                aria-label="Select a tab"
                class="col-start-1 row-start-1 w-full appearance-none rounded-md bg-white py-2 pr-8 pl-3 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600">
                <option v-for="tab in tabs" :key="tab.name" :value="tab.name">{{ tab.name }}</option>
            </select>
            <ChevronDownIcon class="pointer-events-none col-start-1 row-start-1 mr-2 size-5 self-center justify-self-end fill-gray-500" aria-hidden="true" />
        </div>

        <div class="hidden sm:block mb-4">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                    <Menu as="div" class="relative" v-for="tab in tabs" :key="tab.name">
                        <div>
                            <MenuButton :class="[selectedTab === tab.name ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700',
                                        'group inline-flex items-center border-b-2 px-1 pb-4 text-sm font-medium']">
                                <component
                                    :is="tab.icon"
                                    :class="[selectedTab === tab.name ? 'text-indigo-500' : 'text-gray-400 group-hover:text-gray-500', 'mr-2 -ml-0.5 size-5']"
                                    aria-hidden="true"
                                />
                                <span>{{ tab.name }}</span>
                                <ChevronDownIcon class="size-6" aria-hidden="true" />
                            </MenuButton>
                        </div>

                        <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                            <MenuItems class="absolute left-0 z-10 mt-2 w-36 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black/5 focus:outline-hidden">
                                <div class="py-1">
                                    <MenuItem v-slot="{ active }"  v-for="menuOption in tab.menuOptions" :key="menuOption.name" @click.prevent="setActiveTab(tab.name, menuOption.name)">
                                        <a href="#" :class="[active ? 'bg-gray-100 text-gray-900 outline-hidden' : 'text-gray-700', 'block px-4 py-2 text-sm']">{{  menuOption.name }}</a>
                                    </MenuItem>
                                </div>
                            </MenuItems>
                        </transition>
                    </Menu>
                </nav>
            </div>
        </div>
        <div v-if="selectedMenuOption === 'Totals'">
            <TotalsReportComponent/>
        </div>
        <div v-else-if="selectedMenuOption === 'Profit'">
            <ProfitReportComponent/>
        </div>
        <div v-else-if="selectedMenuOption === 'LineItems'">
            <LineItemsReportComponent/>
        </div>
        <div v-else-if="selectedMenuOption === 'Taxes'">
            <TaxesReportComponent/>
        </div>
        <div v-else-if="selectedMenuOption === 'Discounts'">
            <DiscountsReportComponent/>
        </div>
        <div v-else-if="selectedMenuOption === 'Low Stock'">
            <LowStockReportComponent/>
        </div>
        <div v-else-if="selectedMenuOption === 'Employee Hours'">
            <EmployeeHoursReportComponent/>
        </div>
        <div v-else-if="selectedMenuOption === 'Clocked Entries'">
            <TimesheetReportComponent/>
        </div>
    </div>


</template>

<script setup>
import { Menu, MenuButton, MenuItem, MenuItems } from '@headlessui/vue'
import {
    ShoppingBagIcon,
    RectangleGroupIcon, UsersIcon
} from "@heroicons/vue/24/outline/index.js";
import { ChevronDownIcon } from '@heroicons/vue/20/solid'
import TotalsReportComponent from "../report/sales/TotalsReportComponent.vue";
import LineItemsReportComponent from "../report/sales/LineItemsReportComponent.vue";
import TaxesReportComponent from "../report/sales/TaxesReportComponent.vue";
import ProfitReportComponent from "../report/sales/ProfitReportComponent.vue";
import TimesheetReportComponent from "../report/employees/TimesheetReportComponent.vue";
import EmployeeHoursReportComponent from "../report/employees/EmployeeHoursReportComponent.vue";
import LowStockReportComponent from "../report/inventory/LowStockReportComponent.vue";
import DiscountsReportComponent from "../report/sales/DiscountsReportComponent.vue";
import router from "../../router/router.js";
import {inject, nextTick, onMounted, ref, watch} from "vue";

const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');


// Track selected tab
const selectedTab = ref("Sales");
const selectedMenuOption = ref("Totals");

const tabs = [
    {
        id: 2,
        name: 'Sales',
        icon: ShoppingBagIcon,
        iconForeground: 'text-teal-700',
        iconBackground: 'bg-teal-50',
        current: true,
        menuOptions: [
            { name: 'Totals', component: 'TotalsReportComponent'},
            { name: 'Profit', component: 'ProfitReportComponent'},
            { name: 'LineItems', component: 'LineItemsReportComponent'},
            { name: 'Taxes', component: 'TaxesReportComponent'},
            { name: 'Discounts', component: 'DiscountsReportComponent'},
        ]
    },
    {
        id: 3,
        name: 'Inventory',
        icon: RectangleGroupIcon,
        iconForeground: 'text-purple-700',
        iconBackground: 'bg-purple-50',
        current: false,
        menuOptions: [
            { name: 'Low Stock', component: 'LowStockReportComponent'}
        ]
    },
    {
        id: 4,
        name: 'Employees',
        icon: UsersIcon ,
        iconForeground: 'text-sky-700',
        iconBackground: 'bg-sky-50',
        current: false,
        menuOptions: [
            { name: 'Employee Hours', component: 'EmployeeHoursReportComponent'},
            { name: 'Clocked Entries', component: 'TimesheetReportComponent'}
        ]
    }
]

function setActiveTab(tab, menuOption) {
    selectedTab.value = tab;
    selectedMenuOption.value = menuOption;
    router.push({ path: '/reports', hash: `#${menuOption}` });
}

function setActiveTabFromHash() {
    const hash = router.currentRoute.value.hash.replace('#', '');
    const activeTab = tabs.find((tab) => tab.menuOptions.some((option) => option.name === hash));
    if (activeTab) {
        selectedTab.value = activeTab.name;
        selectedMenuOption.value = hash;
    } else {
        selectedTab.value = 'Sales';
        selectedMenuOption.value = 'Totals';
    }
    updateBreadcrumbs(selectedTab.value, selectedMenuOption.value);
}
function updateBreadcrumbs(groupName, optionName) {
    const items = [
        { name: 'Reports', to: { name: 'Reports' }, current: false },
        { name: groupName, to: { name: 'Reports'}, current: false },
        { name: optionName, to: { name: 'Reports' }, current: true },
    ];

    // Prefer the provided setter; fall back to writing the injected ref directly.
    if (typeof setBreadcrumbs === 'function') {
        setBreadcrumbs(items);
    } else if (breadcrumbs && 'value' in breadcrumbs) {
        breadcrumbs.value = items;
    }
}

watch(
    () => router.currentRoute.value.hash,
    (newHash) => { setActiveTabFromHash()
}, { immediate: true });

onMounted(async () => {
    setActiveTabFromHash();
    // In case the provider sets up after this component, ensure one tick later too
    await nextTick();
    updateBreadcrumbs(selectedTab.value, selectedMenuOption.value);
});
</script>
