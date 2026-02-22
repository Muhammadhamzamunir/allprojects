<template>
    <div class="">
        <div class="flow-root flex-grow-1">
            <div class="">
                <div class="inline-block min-w-full align-middle sm:px-6 lg:px-2">
                    <div class="py-2 flex items-center justify-end gap-x-3">
                        <router-link v-has-permission="'create-purchase-orders'" :to="{name:'CreatePurchaseOrder'}"  type="button"  class="flex cursor-pointer rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                            <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white text-sm font-semibold" aria-hidden="true" />
                            New Purchase Order
                        </router-link>
                    </div>

                </div>
                <TableComponent :data="purchaseOrders"
                                :columns="columns"
                                :perPage="perPage"
                                :isLoading="isLoading"
                                :meta="meta"
                                :filters="filters"
                                :statusGroups="[]"
                                :favouritesFilters="favouritesFilters"
                                @updateColumns="handleColumnsChange"
                                @updateDateAndSearchTextAndPerPage="handleUpdateDateAndSearchTextAndPerPage"
                                @updateFiltersORDateRangeOrPerPageOrSearchText="handleUpdateFiltersORDateRangeOrPerPageOrSearchText"
                                @updatePage="handleUpdatePage"
                                @navigate="handleNavigate"
                                @updateStatus="handleUpdateStatus"
                />
            </div>
        </div>
    </div>
</template>

<script setup>

import {capitalize, computed, inject, onMounted, ref, watch} from "vue";
import store from "../../../../store/index.js";
import { PlusIcon} from "@heroicons/vue/24/outline/index.js";



import router from "../../../../router/router.js";
import TableComponent from "../../../reuseable/TableComponent.vue";

const isLoading = ref(false);
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const query = ref('');

onMounted(()=>{
    setBreadcrumbsMethod()
    getPurchaseOrders()
    store.dispatch('vendor/getVendors')
})
function setBreadcrumbsMethod(){
    if (setBreadcrumbs) {
        setBreadcrumbs([
            { name: 'Inventory', to: {name: 'Inventory'}, current: false },
            { name: 'Purchase Orders', to: '', current: true },
        ]);
    }
}
const dateRange = ref([]);
const meta = computed((() => store.state.purchaseOrder.meta))
const purchaseOrders = computed(()=>store.state.purchaseOrder.data);
const vendors = computed(() => store.state.vendor.data);
const filters= ref([
    {
        id: 'status',
        name: 'Status',
        options: [
            { value: 'Draft', label: 'Draft', checked: false },
            { value: 'Ordered', label: 'Ordered', checked: false },
            { value: 'Partially Received', label: 'Partially Received', checked: false },
            { value: 'Received', label: 'Received', checked: false },
            { value: 'pending', label: 'Pending', checked: false },
            { value: 'In RMA', label: 'In RMA', checked: false },
            { value: 'Cancelled', label: 'Cancelled', checked: false },
            { value: 'Closed', label: 'Closed', checked: false },
        ],
    },
    {
        id: 'payment_status',
        name: 'Payment Status',
        options: [
            { value: 'paid', label: 'Paid', checked: false },
            { value: 'not_paid', label: 'Not Paid', checked: false },
        ],
    },
    {
        id: 'vendor',
        name: 'Vendor',
        options: vendors.value.length > 0 ? vendors.value?.map(vendor => ({
            value: vendor?.id,
            label: vendor?.business_name ? capitalize(vendor.business_name || '') :
                vendor?.full_name ? capitalize(vendor.full_name || '') : '',
            checked: false
        })) : [],
    },
]);
watch(vendors, (newVal) => {
    filters.value = filters.value.map((filter) => {
        if (filter.id === 'vendor') {
            return {
                ...filter,
                options: newVal.length > 0 ? newVal?.map(vendor => ({
                    value: vendor?.id,
                    label: vendor?.business_name ? capitalize(vendor.business_name || '') :
                        vendor?.full_name ? capitalize(vendor.full_name || '') : '',
                    checked: false
                })) : [],
            };
        } else {
            return filter;
        }
    });
}, { immediate: true });
const perPage = ref(10);

function getPurchaseOrders(){
    isLoading.value = true
    const selectedOptions = filters.value?.map(section => ({
        id: section.id,
        selected: section.options?.filter(opt => opt.checked).map(opt => opt.value)
    }));
    const searchText = encodeURIComponent(query.value);
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
    const dateRangeString = encodeURIComponent(JSON.stringify(dateRange.value));
    store.dispatch('purchaseOrder/get', { url: `/purchase-orders?query=${searchText}&count=${perPage.value}&filters=${filterString}&date_range=${dateRangeString}` }).finally(() => isLoading.value = false)
}
function navigate(order){
    router.push({name:'EditPurchaseOrder', params:{id: order.id}})
}
const statusGroups = [
    {
        name: 'Draft',
        color: '#6B7280', // Light Gray
        value: 'draft'
    },
    {
        name: 'Ordered',
        color: '#3B82F6', // Amber
        value: 'ordered'
    },
    {
        name: 'Partially Received',
        color: '#10B981',
        value: 'received'
    },
    {
        name: 'Received',
        color: '#10B981',
        value: 'posted'
    },
    {
        name: 'Pending',
        color: '#F97316',
        value: 'pending'
    },
    {
        name: 'In RMA',
        color: '#F97316',
        value: 'pending'
    },
    // {
    //     name: 'Fulfilled',
    //     color: '#16A34A', // Green
    //     value: 'fulfilled'
    // },

    {
        name: 'Cancelled',
        color: '#EF4444', // Red
        value: 'cancelled'
    },
    {
        name: 'Closed',
        color: '#6B7280', // Gray
        value: 'closed'
    },
]
const defaultColumns = ref([
    { id: 1, label: 'ID', key: 'uid', value: 'uid', sort_on: 'uid', visible: true, sorted: 'not' },
    { id: 2, label: 'Vendor', key: 'customer_without_clientable', value: 'vendor', sort_on: 'vendor.client.business.name', visible: true, sorted: 'not' },
    { id: 3, label: 'No. of items', key: 'length', value: 'purchase_order_item', sort_on: 'purchase_order_item.uid', visible: true, sorted: 'not' },
    { id: 4, label: 'Status', key: 'badge_status', value: 'status', sort_on: 'status', visible: true, sorted: 'not' },
    { id: 5, label: 'Ordered', key: 'ordered_date', value: 'ordered_date', sort_on: 'ordered_date', visible: true, sorted: 'not' },
    { id: 6, label: 'Expected', key: 'expected_date', value: 'due_date', sort_on: 'due_date', visible: true, sorted: 'not' },
    { id: 7, label: 'Received', key: 'receive_date', value: 'receive_date', sort_on: 'receive_date', visible: true, sorted: 'not' },
    { id: 8, label: 'Payment Status', key: 'badge_status', value: 'payment_status', sort_on: 'payment_status', visible: true, sorted: 'not' },
    { id: 9, label: 'Order Qty', key: 'ordered_qty', value: 'ordered_qty', sort_on: 'purchase_order_item[0].order_qty', visible: true, sorted: 'not' },
    { id: 10, label: 'Received Qty', key: 'received_qty', value: 'received_qty', sort_on: 'purchase_order_item[0].order_qty', visible: true, sorted: 'not' },
    { id: 11, label: 'Last Updated', key: 'updated_at', sort_on: 'updated_at', value: 'updated_at', visible: false, sorted: 'not' },
    { id: 12, label: 'Created', key: 'created_at', value: 'created_at', sort_on: 'created_at', visible: false, sorted: 'not' },

]);
const favouritesFilters = computed(() => store.state.purchaseOrder.preferences?.favourite_filters || []);
const columns = computed(() => {
    const storedColumns = store.state.purchaseOrder.preferences?.columns || [];
    return defaultColumns.value.map(defaultColumn => {
        const storedColumn = storedColumns.find(stored => stored.id === defaultColumn.id);
        if (storedColumn) {
            return {
                ...storedColumn,
                key: defaultColumn.key,
                label: defaultColumn.label,
                value: defaultColumn?.value || null,
                sort_on: defaultColumn.sort_on,
                sorted: defaultColumn.sorted,

            };
        } else {
            return defaultColumn;
        }
    });
});
const handleNavigate = (order) => {
    router.push({name:'EditPurchaseOrder', params:{id: order.id}})
}
const handleColumnsChange = (newColumns) => {
    const payload = {
        id: null,
        table_name : 'purchase_orders',
        columns: newColumns,
        favourite_filters: favouritesFilters.value
    }
    store.dispatch('table/store', payload).then((res)=>{
        store.dispatch('notification/showSuccessNotification', { message: 'Updated successfully' }, { root: true });
        if(store.state.purchaseOrder.preferences){
            store.state.purchaseOrder.preferences.favourite_filters = res.data.data?.favourite_filters
             store.state.purchaseOrder.preferences.columns = res.data.data?.columns
        }
    }).catch(() => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
};
function handleUpdateDateAndSearchTextAndPerPage(data){
    searchText.value = data.searchText
    dateRange.value = data.dateRange
    perPage.value = data.perPage
}
const handleUpdateStatus = (lead) => {
    return
};
const handleUpdateFiltersORDateRangeOrPerPageOrSearchText = (obj) => {
    isLoading.value = true
    const selectedOptions = obj.filters.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));
    const query = encodeURIComponent(obj.searchText);
    const dateRangeString = encodeURIComponent(JSON.stringify(obj.dateRange));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
    store.dispatch('purchaseOrder/get', { url: `/purchase-orders?&query=${query}&count=${obj.perPage}&date_range=${dateRangeString}&filters=${filterString}&table=special_orders` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        isLoading.value = false

    });
}
function handleUpdatePage(link){
    isLoading.value = true
    const selectedOptions = link.filters.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));
    const query = encodeURIComponent(link.searchText);
    const dateRangeString = encodeURIComponent(JSON.stringify(link.dateRange));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
    store.dispatch('purchaseOrder/get', { url: link.url+ `&query=${query}&count=${link.perPage}&date_range=${dateRangeString}&filters=${filterString}&table=special_orders` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        isLoading.value = false
    });
}
</script>



