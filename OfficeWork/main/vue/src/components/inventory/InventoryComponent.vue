<template class="p-6 flex flex-col gap-6">
       <div>
           <div class="relative">
               <div class="absolute inset-0 flex items-center" aria-hidden="true">
                   <div class="w-full border-t border-gray-300" />
               </div>
               <div class="relative flex justify-start">
                   <span class="bg-white pr-3 text-base font-semibold leading-6 text-gray-900">Inventory</span>
               </div>
           </div>
           <ul role="list" class="grid grid-cols-1 gap-x-6 gap-y-8 lg:grid-cols-5 xl:gap-x-8 mt-5">
               <li v-for="client in inventory" v-has-permission="client.permission" v-has-group-permission="client.groupPermission" :key="client.id" @click="navigate(client.to)" class="overflow-hidden rounded-xl border border-gray-200 cursor-pointer hover:border-gray-300">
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
                    <span class="bg-white pr-3 text-base font-semibold leading-6 text-gray-900">Orders</span>
                </div>
            </div>
            <ul role="list" class="grid grid-cols-1 gap-x-6 gap-y-8 lg:grid-cols-5 xl:gap-x-8 mt-5">
                <li v-for="order in orders" :key="order.id" v-has-group-permission="order.groupPermission" @click="navigate(!order.beta ? order.to : '')" :class="[]"  class=" relative rounded-xl border border-gray-200  hover:border-gray-300">
                    <div class="flex rounded-xl  items-center gap-x-4 border-b border-gray-900/5 bg-gray-50 p-2 relative" :class="[order.beta ? 'opacity-50 cursor-not-allowed': 'cursor-pointer' ]">
                    <span :class="[order.iconBackground, order.iconForeground, 'inline-flex rounded-lg p-3 ring-4 ring-white' ]">
                      <component :is="order.icon" class="h-6 w-6" aria-hidden="true" />
                    </span>
                        <div class="text-sm font-medium leading-6 text-gray-900" >{{ order.name }}</div>
                        <span v-if="order.beta" class="pointer-events-none absolute right-2 -top-3 inline-flex items-center rounded-full bg-blue-100 px-1.5 py-0.5 text-xs font-medium text-blue-700">Coming Soon</span>
                        <span  class="pointer-events-none absolute right-3 top-6 text-gray-300 group-hover:text-gray-400" aria-hidden="true">
                        <svg class="h-5 w-5"  fill="currentColor" viewBox="0 0 24 24">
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
                        <span class="bg-white pr-3 text-base font-semibold leading-6 text-gray-900">Settings</span>
                    </div>
                </div>
                <ul role="list" class="grid grid-cols-1 gap-x-6 gap-y-8 lg:grid-cols-5 xl:gap-x-8 mt-5">
                    <li v-for="setting in settings" :key="setting.id" v-has-group-permission="setting.groupPermission" @click=" navigate(!setting.beta ? setting.to : '')"  class="relative rounded-xl border border-gray-200  hover:border-gray-300">
                        <div class="flex items-center rounded-xl  gap-x-4 border-b border-gray-900/5 bg-gray-50 p-2 relative " :class="[setting.beta ? 'opacity-50 cursor-not-allowed': 'cursor-pointer' ]">
                        <span :class="[setting.iconBackground, setting.iconForeground, 'inline-flex rounded-lg p-3 ring-4 ring-white'  ]">
                          <component :is="setting.icon" class="h-6 w-6" aria-hidden="true" />
                        </span>
                            <div class="text-sm font-medium leading-6 text-gray-900 " >{{ setting.name }}</div>
                            <span v-if="setting.beta" class="pointer-events-none absolute right-2 -top-3 inline-flex items-center rounded-full bg-blue-100 px-1.5 py-0.5 text-xs font-medium text-blue-700">Coming Soon</span>
                            <span  class="pointer-events-none absolute right-6 top-6 text-gray-300 group-hover:text-gray-400" aria-hidden="true">
                            <svg   class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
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
    ArrowsRightLeftIcon,
    ArrowUpOnSquareIcon, ArchiveBoxArrowDownIcon, ClipboardDocumentCheckIcon, BuildingStorefrontIcon,ClipboardDocumentListIcon, PlusIcon, ShieldCheckIcon, ShoppingCartIcon,BookmarkSquareIcon
} from "@heroicons/vue/24/outline/index.js";
import router from "../../router/router.js";
import {inject, onMounted} from "vue";
import { MagnifyingGlassIcon, TagIcon} from "@heroicons/vue/20/solid/index.js";
import { ArrowLeftIcon } from "@heroicons/vue/16/solid";

const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
onMounted(() => {
    if (setBreadcrumbs) {
        setBreadcrumbs([
            { name: 'Inventory', to: {name: 'Inventory'}, current: true },
        ]);
    }
});

const statuses = {
    Paid: 'text-green-700 bg-green-50 ring-green-600/20',
    Withdraw: 'text-gray-600 bg-gray-50 ring-gray-500/10',
    Overdue: 'text-red-700 bg-red-50 ring-red-600/10',
}
const inventory = [
    {
        id: 1,
        name: 'Search Inventory',
        icon: MagnifyingGlassIcon,
        to: 'SearchInventory',
        iconForeground: 'text-teal-700',
        iconBackground: 'bg-teal-50',
        beta: false,
        groupPermission: 'inventory',
    },
    {
        id: 2,
        name: 'Add Inventory',
        icon: PlusIcon,
        to: 'AddInventory',
        iconForeground: 'text-purple-700',
        iconBackground: 'bg-purple-50',
        beta: false,
        permission: 'create-inventory',
        groupPermission: 'inventory',
    },
    {
        id: 3,
        name: 'Import Inventory',
        icon: ArrowUpOnSquareIcon,
        to: 'ImportInventory',
        iconForeground: 'text-sky-700',
        iconBackground: 'bg-sky-50',
        beta: false,
        permission: 'import-inventory',
        groupPermission: 'inventory',
    },
    {
        id: 13,
        name: 'Assets',
        icon: ClipboardDocumentListIcon,
        to: 'Assets',
        iconForeground: 'text-purple-700',
        iconBackground: 'bg-purple-50',
        beta: false
    },
]

const orders =[
    {
        id: 5,
        name: 'Transfer Inventory',
        icon: ArrowsRightLeftIcon,
        to: 'ImportInventory',
        iconForeground: 'text-rose-700',
        iconBackground: 'bg-rose-50',
        beta: true
    },
    {
        id: 7,
        name: 'Purchase Orders',
        icon: ShoppingCartIcon,
        to: 'PurchaseOrders',
        iconForeground: 'text-sky-700',
        iconBackground: 'bg-sky-50',
        beta: false,
        groupPermission: 'purchase-orders',
    },
    {
        id: 8,
        name: 'Postings',
        icon: ArchiveBoxArrowDownIcon,
        to: 'Postings',
        iconForeground: 'text-sky-700',
        iconBackground: 'bg-sky-50',
        beta: false
    },
    {
        id: 9,
        name: 'Special Orders',
        icon: BookmarkSquareIcon,
        to: 'SpecialOrders',
        iconForeground: 'text-teal-700',
        iconBackground: 'bg-teal-50',
        beta: false,
        groupPermission: 'special-orders',
    },
    {
        id: 10,
        name: 'RMAs',
        icon: ShoppingCartIcon,
        to: 'RMAs',
        iconForeground: 'text-sky-700',
        iconBackground: 'bg-sky-50',
        beta: false
    },
    {
        id: 11,
        name: 'Returns',
        icon: ArrowsRightLeftIcon,
        to: 'Returns',
        iconForeground: 'text-rose-700',
        iconBackground: 'bg-rose-50',
        beta: false
    },
    {
        id: 11,
        name: 'Buy Back',
        icon: ArrowLeftIcon,
        to: 'BuyBack',
        iconForeground: 'text-sky-700',
        iconBackground: 'bg-sky-50',
        beta: false
    },
]
const settings = [
    {
        id: 9,
        name: 'Brands',
        icon: ShieldCheckIcon,
        to: 'Brands',
        iconForeground: 'text-rose-700',
        iconBackground: 'bg-rose-50',
        beta: false,
        groupPermission: 'inventory-brands',
    },
    {
        id: 10,
        name: 'Vendors',
        icon: BuildingStorefrontIcon,
        to: 'Vendors',
        iconForeground: 'text-sky-700',
        iconBackground: 'bg-sky-50',
        beta: false,
        groupPermission: 'vendors',
    },
    // {
    //     id: 11,
    //     name: 'Services',
    //     icon: BriefcaseIcon,
    //     to: 'ImportInventory',
    //     iconForeground: 'text-purple-700',
    //     iconBackground: 'bg-purple-50',
    // },
    {
        id: 4,
        name: 'Categories',
        icon: TagIcon,
        to: 'InventoryCategories',
        iconForeground: 'text-yellow-700',
        iconBackground: 'bg-yellow-50',
        beta: false,
        groupPermission: 'inventory-categories',
    },
    {
        id: 12,
        name: 'Post Sales Actions',
        icon: ClipboardDocumentCheckIcon,
        to: 'ImportInventory',
        iconForeground: 'text-yellow-700',
        iconBackground: 'bg-yellow-50',
        beta: true
    },



]

function navigate(to){
    router.push({ name: to });
}
</script>
