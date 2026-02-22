<template>
    <div class="flex items-start py-3" :key="item.id">
        <div class="flex-auto space-y-1 text-sm font-medium px-3" :class="[isChild ? 'ml-8' : '']">
            <div class="flex items-start">
                <div v-if="!['service'].includes(item.category) && !['service'].includes(item.type)" class="">
                    <img :src="item?.inventory_item?.image?.content ?? item?.inventory?.image?.content ?? placeholderInventoryLogo"
                        alt="Image"
                        class="h-16 w-16 min-h-16 min-w-16  flex-none rounded ring-1 p-0  shadow ring-gray-50  object-contain"
                        :class="[item.inventory?.image?.content ? 'p-0 object-cover' : '']" />
                </div>
                <div v-else>
                    <WrenchIcon class="mr- h-12 w-12 text-gray-400 mr-2" aria-hidden="true" />
                </div>
                <div class="text-gray-900 flex-auto ml-2">
                    <div class="flex items-start gap-2 justify-start">
                        <span>{{ item.name }}</span>
                        <span class="flex items-center gap-1 flex-nowrap">
                            <span
                                v-if="!['service', 'miscellaneous'].includes(item.category) && item?.inventory?.serialized"
                                class="inline-flex items-center rounded-md bg-gray-50 px-2 text-xs font-medium text-gray-900 ring-1 ring-inset ring-gray-500/10">SN</span>
                            <ShieldCheckIcon v-if="item?.is_warranty_enabled || item.warranty_expiry"
                                v-tooltip="calculateWarranty(item)" class="h-5 w-5"
                                :class="getWarrantyTextClass(item)" />
                            <span v-if="item?.category === 'miscellaneous' && !item?.add_to_inventory"
                                class="inline-flex whitespace-nowrap items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-red-600/10 ring-inset">Miscellaneous</span>
                        </span>
                    </div>
                    <span v-if="item?.refund_item"
                        class="inline-flex  items-center rounded-md bg-red-50 px-2 py-1  text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10">
                        Refunded Qty - {{ item?.refund_item?.quantity }}
                    </span>
                    <div class="flex flex-wrap gap-2 items-center mt-1">
                        <span v-if="item?.refurbish"
                            class="inline-flex whitespace-nowrap items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-red-600/10 ring-inset">{{
                            'Buy Back'}}</span>
                        <span v-if="item?.refurbish && item?.refurbish?.status"
                            :class="[item.refurbish.status === 'pending' ? 'text-yellow-700 bg-yellow-50 ring-yellow-600/20' : 'bg-gray-50 text-gray-700 ring-inset  ring-gray-600/20 ']"
                            class="inline-block ring-1  whitespace-nowrap items-center rounded-md px-2 py-1 text-xs font-medium ">
                            <span class="font-semibold cursor-pointer" v-if="item.refurbish?.uid">#{{
                                item.refurbish?.uid }} - </span>{{ $titleCase(item?.refurbish?.status) }}</span>
                    </div>
                    <template v-if="!['service', 'miscellaneous'].includes(item.category)">
                        <div class="flex text-sm">
                            <template v-for="(attr, key) in item?.inventory_item?.attributes">
                                <p v-if="key === 0" class="mt-1 text-gray-500">{{ attr.value }}</p>
                                <p v-else class="mt-1 ml-4 border-l border-gray-200 pl-4 text-gray-500"> {{ attr.value
                                    }}</p>
                            </template>
                        </div>
                        <div v-if="item?.inventory?.serialized">
                            <span v-for="serial in item.serial_numbers"
                                class="my-1 inline-flex items-center rounded-md bg-gray-100 px-2 mr-1 py-1 text-xs font-medium text-gray-600">{{
                                serial.serial_number }}</span>
                        </div>
                    </template>
                    <p v-if="item.tax_data?.taxable" class="text-xs leading-5 text-gray-500">
                    <p v-for="tax in item.tax_data.taxes">{{ tax.name }}</p>
                    </p>
                    <p v-if="item.note && item.note !== ''" class="flex text-xs leading-5 text-gray-500">Note: {{
                        item.note }}</p>
                    <p v-if="item.employee" class="flex items-center gap-x-1 mt-1">
                        <span v-if="!item.employee?.image"
                            class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-gray-500">
                            <span class="text-xxs font-medium leading-none text-white">{{ item.employee?.name_prefix ??
                                'WC'}}</span>
                        </span>
                        <img v-else :src="item.employee?.image?.content"
                            class="h-5 text-gray-300 rounded-full object-cover w-5 flex-shrink-0 sm:-ml-1"
                            aria-hidden="true" />
                        <span class="font-medium text-xs text-gray-500">{{ item.employee?.full_name }}</span>
                    </p>
                    <template v-if="!['service', 'miscellaneous'].includes(item.category)">
                        <p v-if="item.special_order" class="flex flex-wrap gap-2 items-center">
                            <span
                                class="inline-flex mt-1 items-center rounded-md bg-red-50 px-2 py-1  text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10">
                                Special Order
                            </span>
                            <span v-if="item.special_order?.id"
                                :class="[statusClass(item.special_order.status), 'rounded-md inline-block mt-1  px-2 py-1 text-xs font-medium ring-1 ring-inset']">
                                <span class="font-semibold cursor-pointer" v-if="item.special_order.purchase_order">#{{
                                    item.special_order.purchase_order.uid }} - </span>
                                {{ item.special_order.status }}
                            </span>
                            <span v-if="!item.special_order?.id"
                                class=" mt-1 items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-700 ring-1 ring-inset  ring-gray-600/20">{{
                                'Not Ordered' }}</span>
                        </p>
                        <p v-if="!item.special_order && item?.reserved_quantity > 0 && item?.needed_quantity > 0"
                            class="flex items-center">
                            <span
                                class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium mt-1 text-red-700 ring-1 ring-inset ring-red-600/10">
                                <svg class="h-1.5 w-1.5 fill-red-600 mr-1" viewBox="0 0 6 6" aria-hidden="true">
                                    <circle cx="3" cy="3" r="3" />
                                </svg>
                                {{ item.needed_quantity }}/{{ item.quantity }} Out of Stock
                            </span>
                        </p>
                        <p v-else-if="!item.special_order && item?.branch_inventory?.in_stock_quantity <= 0 && item?.reserved_quantity !== item?.quantity && !item.refurbish?.id && item.type !== 'service'"
                            class="flex items-center">
                            <span
                                class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium mt-1 text-red-700 ring-1 ring-inset ring-red-600/10">
                                Out of Stock
                            </span>
                        </p>
                    </template>
                </div>
            </div>
        </div>
        <div class="text-center min-w-20 max-w-20">
            <p class="text-gray-900 whitespace-nowrap"> {{ item.quantity }}</p>
        </div>
        <div class=" text-center min-w-20 max-w-20 whitespace-nowrap">
            <p class="text-gray-900 whitespace-nowrap">{{ $formatAmount(item.subtotal) }}</p>
            <s v-if="item?.discount_data" class="text-gray-900">{{ $formatAmount(item.quantity * item.price) }}</s>
        </div>
        <div class="px-1 flow-root flex-shrink-0">
            <PencilSquareIcon class="h-5 w-5 min-h-5 min-w-5 text-gray-400 hover:text-gray-600 cursor-pointer"
                aria-hidden="true" @click="openSaleItemDrawer()" />
            <!--            <ChevronDownIcon class="h-5 w-5 min-h-5 min-w-5 text-gray-400 cursor-pointer" aria-hidden="true" @click="toggleDetail(index)"  />-->
        </div>
        <div class="">
            <Menu as="div" class="relative ml-2 inline-block flex-shrink-0 text-left">
                <MenuButton
                    class="flex items-center rounded-full bg-gray-100 text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-100">
                    <span class="sr-only">Open options</span>
                    <EllipsisVerticalIcon class="h-5 w-5" aria-hidden="true" />
                </MenuButton>
                <transition enter-active-class="transition ease-out duration-100"
                    enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100"
                    leave-active-class="transition ease-in duration-75"
                    leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                    <MenuItems
                        class="absolute right-0 mt-2 z-10 w-48 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                        <div class="py-1">
                            <MenuItem v-if="item.category !== 'miscellaneous'" v-slot="{ active }"
                                @click="openAddItemInSaleItemDrawer(item)">
                            <a
                                :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">
                                Add Sub-Item
                            </a>
                            </MenuItem>
                            <MenuItem v-if="item?.refurbish?.id" v-slot="{ active }" @click="refurbishDrawerOpen(item)">
                            <a
                                :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">
                                Refurbish
                            </a>
                            </MenuItem>
                            <MenuItem v-if="item?.category === 'miscellaneous' && !item?.add_to_inventory"
                                v-slot="{ active }" @click="openMiscDrawer(item)">
                            <a
                                :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">
                                Edit Miscellaneous
                            </a>
                            </MenuItem>
                            <MenuItem :key="item.id" v-slot="{ active }" @click="deleteItem(item)">
                            <a
                                :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">
                                Delete
                            </a>
                            </MenuItem>
                        </div>
                    </MenuItems>
                </transition>
            </Menu>
        </div>
    </div>
    <AddItemsInSaleItemDrawer :open="addItemsInSaleItemDrawer" @close="closeAddItemInSaleItemDrawer"
        :saleItem="JSON.parse(JSON.stringify(item))" />
    <AddInventoryDrawer :open="miscDrawerOpen" :selectedItem="miscellaneousItem" @close="closeAddInventoryDrawer" />
    <RefurbishDrawer :open="openRefurbishDrawer" @close="refurbishDrawerClose" :refurbishItem="refurbishItem" />
    <SaleItemDrawer :open="saleItemDrawer" @close="closeSaleItemDrawer"
        :selectedItem="JSON.parse(JSON.stringify(item))" />
    <DeleteSaleItemModalComponent :open="deleteModalOpen" @close="closeDeleteModal" :inventory="selectedItem"
        @removeItem="removeItem" />
</template>

<script setup>
import { ref, computed, isRef, nextTick } from 'vue';
import { WrenchIcon, ShieldCheckIcon } from "@heroicons/vue/24/outline/index.js";
import { PencilSquareIcon, ChevronDownIcon, EllipsisVerticalIcon } from '@heroicons/vue/20/solid'
import RefurbishDrawer from "../../../inventory/components/Refurbish/RefurbishDrawer.vue";
import AddInventoryDrawer from "../../../reuseable/AddInventoryDrawer.vue";
import SaleItemDrawer from '../../../sale/SaleItemDrawer.vue';
import AddItemsInSaleItemDrawer from '../../../reuseable/AddItemsInSaleItemDrawer.vue';
import DeleteSaleItemModalComponent from "../../../reuseable/DeleteSaleItemModalComponent.vue";
import {
    Menu,
    MenuButton,
    MenuItem,
    MenuItems,
} from '@headlessui/vue'
const placeholderInventoryLogo = new URL('../../../../assets/businessLogo.jpg', import.meta.url).href;
import { getTimeLine } from '../../../../composables/WorkOrder/useFetchTimeLine';
import store from "../../../../store";
const openRefurbishDrawer = ref(false);
const refurbishItem = ref(null);
const saleItemDrawer = ref(false);
const selectedItem = ref(null);
const deleteModalOpen = ref(false);
const addItemsInSaleItemDrawer = ref(false);
const refurbishDrawerClose = () => {
    openRefurbishDrawer.value = false;
    refurbishItem.value = null;
}
const props = defineProps(['item', 'faultItem', 'isChild']);
const openDeleteModal = (item, key) => {
    deleteModalOpen.value = true;
    selectedItem.value = item;
}

const closeDeleteModal = () => {
    deleteModalOpen.value = false;
    selectedItem.value = null;
}
const removeItem = (payload) => {
    store.dispatch('quote/deleteItem', payload).then((res) => {
        closeDeleteModal();
        getTimeLine(); getSummary();
    }).catch(error => {
        console.error(error);
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
}

function deleteItem(item) {
    if (item.category === 'miscellaneous' || item.type === 'service') {
        removeItem(item);
    } else if (item.category !== 'miscellaneous') {
        openDeleteModal(item);
    }
}

function calculateWarranty(item) {
    const warranty = item.inventory?.warranty;

    if (!warranty || !warranty.value || !warranty.type) {
        return 'No Warranty';
    }

    const typeTitleCase = warranty.type.charAt(0).toUpperCase() + warranty.type.slice(1);

    if (item.warranty_expiry && typeof item.id === 'string') {
        const expiryDate = new Date(item.warranty_expiry);
        const today = new Date();
        const formattedDate = expiryDate.toISOString().split('T')[0];

        return expiryDate < today
            ? `Warranty expired on ${formattedDate}`
            : `Warranty valid until ${formattedDate}`;
    } else {
        return `${warranty.value} ${typeTitleCase}`;
    }
}
function getSummary() {
    if (!store.state.workOrderDetail?.data?.id) return;
    return store.dispatch('workOrderDetail/getSummary', { url: `/workorder-summary/${store.state.workOrderDetail?.data?.id}` }).then((res) => {
        return res;
    }).catch((error) => {
        console.log(error)
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    })
}


function getWarrantyTextClass(item) {
    if (typeof item.id !== 'string') {
        return 'text-gray-500';
    }

    if (!item.warranty_expiry) {
        return 'text-gray-400';
    }

    const expiry = new Date(item.warranty_expiry);
    const today = new Date();

    if (expiry > today) {
        return 'text-green-600';
    } else if (expiry < today) {
        return 'text-red-600';
    }
    return 'text-gray-500';
}

const statusClass = (status) => {
    if (status === 'in stock' || status === 'ordered' || status === 'received') {
        return "bg-green-50 text-green-700 ring-green-600/20";
    } else if (status === 'out of stock' || status === 'closed' || status === 'cancelled') {
        return "bg-red-50 text-red-700 ring-red-600/20";
    } else if (status === 'low stock') {
        return "bg-yellow-50 text-yellow-700 ring-yellow-600/20";
    } else if (status === 'paid') {
        return "text-green-700 bg-green-50 ring-green-600/20";
    } else if (status === 'unpaid') {
        return "text-gray-700 bg-gray-50 ring-gray-600/20";
    } else if (status === 'completed') {
        return 'text-green-700 bg-green-50 ring-green-600/20';
    } else if (status === 'overdue') {
        return 'text-red-700 bg-red-50 ring-red-600/20';
    } else if (status === 'pending') {
        return 'text-yellow-700 bg-yellow-50 ring-yellow-600/20';
    } else if (status === 'Closed') {
        return "text-white bg-[#6B7280] ring-[#6B7280]/20";
    } else if (status === 'Draft') {
        return "text-white bg-[#6B7280] ring-[#6B7280]/20"
    } else if (status === 'Ordered') {
        return "text-white bg-[#3B82F6] ring-[#3B82F6]/20";
    } else if (status === 'Partially Received') {
        return "text-white bg-[#10B981] ring-[#10B981]/20";
    } else if (status === 'Received') {
        return "text-white bg-[#10B981] ring-[#10B981]/20";
    } else if (status === 'Pending') {
        return "text-white bg-[#F97316] ring-[#F97316]/20";
    } else if (status === 'Cancelled') {
        return "text-white bg-[#EF4444] ring-[#EF4444]/20";
    } else if (status === 'In RMA') {
        return "text-white bg-[#F97316] ring-[#F97316]/20";
    } else if (status === 'not_paid') {
        return 'text-white bg-[#EF4444] ring-[#EF4444]/20'
    } else if (status === 'paid') {
        return 'text-white bg-[#10B981] ring-[#10B981]/20'
    }
    else {
        return "bg-gray-50 text-gray-700 ring-gray-600/20";
    }
};




function refurbishDrawerOpen(item) {
    openRefurbishDrawer.value = true;
    refurbishItem.value = item;
}
const miscDrawerOpen = ref(false);
const miscellaneousItem = ref(null);
function openMiscDrawer(item) {
    miscDrawerOpen.value = true;
    miscellaneousItem.value = JSON.parse(JSON.stringify(item));
}

function closeAddInventoryDrawer() {
    miscDrawerOpen.value = false;
    miscellaneousItem.value = null;
}
const openSaleItemDrawer = () => {
    saleItemDrawer.value = true;
}
const closeSaleItemDrawer = () => {
    saleItemDrawer.value = false;
}
function openAddItemInSaleItemDrawer() {
    addItemsInSaleItemDrawer.value = true;
}
function closeAddItemInSaleItemDrawer() {
    addItemsInSaleItemDrawer.value = false;
}
</script>
