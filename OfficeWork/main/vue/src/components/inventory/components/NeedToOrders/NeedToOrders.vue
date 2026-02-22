<template>
    <div class="">
        <div class="flow-root flex-grow-1">
            <div class="">
                <div class="inline-block min-w-full align-middle ">
<!--                    <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg" >-->
<!--                        <div class="border-gray-200 bg-white py-4">-->
<!--                            <div class="mx-auto flex max-w-8xl items-center justify-between px-4 sm:px-6 lg:px-6">-->
<!--                                <div class="flex gap-x-2">-->
<!--                                    <div class="relative" style="width: 200%">-->
<!--                                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">-->
<!--                                            <MagnifyingGlassIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />-->
<!--                                        </div>-->
<!--                                        <input id="search" name="search" v-model="query" class="block w-full rounded-md border-0 bg-white py-1.5 pl-10 pr-3 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="Search by Name, Category" type="search" />-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                                <div class="hidden sm:block">-->
<!--                                    <div class="flow-root">-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                       <div class="relative">-->
<!--                           <div v-if="selectedPeople.length > 0" class="absolute left-10 top-2.5 flex h-6 items-start space-x-3 bg-white sm:left-10">-->
<!--                               <button @click="onSelectAll" type="button" class="rounded-md bg-indigo-600 px-2 cursor-pointer py-1 flex items-center text-sm font-semibold text-white shadow-sm ring-1 hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">-->
<!--                                   <PlusIcon class="-ml-0.5 mr-1.5 h-4 w-4 text-sm font-semibold" aria-hidden="true" />-->
<!--                                   Purchase Order-->
<!--                               </button>-->
<!--                           </div>-->
<!--                           <table v-if="inventories.length > 0" class="min-w-full divide-y divide-gray-300">-->
<!--                               <thead class="bg-gray-50">-->
<!--                               <tr>-->
<!--                                   <th scope="col" class="relative px-7 sm:w-12 sm:px-6">-->
<!--                                       <input type="checkbox" class="absolute left-4 top-1/2 -mt-2 h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" :checked="indeterminate || selectedPeople.length === inventories?.length" :indeterminate="indeterminate" @change="selectedPeople = $event.target.checked ? inventories?.filter(p => p.vendor?.id).map((p) =>  p.id) : []"-->
<!--                                       />-->
<!--                                   </th>-->
<!--                                   <th scope="col" class="relative px-7 sm:w-12 sm:px-6"></th>-->
<!--                                   <th scope="col" class="max-w-20 py-3.5 pr-3 text-left text-sm font-semibold text-gray-900"></th>-->
<!--                                   <th scope="col" class="min-w-[12rem] py-3.5 pr-3 text-left text-sm font-semibold text-gray-900">Name</th>-->
<!--                                   <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>-->
<!--                                   <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">In Stock</th>-->
<!--                                   <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Needed</th>-->
<!--                                   <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Special Order</th>-->
<!--                                   <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">To Order</th>-->
<!--                                   <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Vendor</th>-->
<!--                               </tr>-->
<!--                               </thead>-->
<!--                               <tbody class="divide-y divide-gray-200 bg-white">-->
<!--                               <tr v-for="item in inventories" :key="item.id" :class="[selectedPeople.includes(item.id) && 'bg-gray-50']">-->
<!--                                   <td class="relative px-7 sm:w-12 sm:px-6">-->
<!--                                       <div v-if="selectedPeople.includes(item.id)" class="absolute inset-y-0 left-0 w-0.5 bg-indigo-600"></div>-->
<!--                                       <input type="checkbox" :disabled="!item.vendor" :class="[!item.vendor && 'cursor-not-allowed opacity-50']" class="absolute left-4 top-1/2 -mt-2 h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" :value="item.id" v-model="selectedPeople" />-->
<!--                                   </td>-->
<!--                                   <td class="relative px-7 sm:w-20 sm:px-6">-->
<!--                                       <ChevronRightIcon v-if="item.inventory_type === 'matrix'" class="absolute left-4 top-1/2 -mt-2 h-4 w-4 text-gray-500  "  />-->
<!--                                   </td>-->

<!--                                   <td :class="[' max-w-20 whitespace-nowrap py-2 pr-3 text-sm font-medium cursor-pointer', selectedPeople.includes(item.id) ? 'text-indigo-600' : 'text-gray-900']">-->
<!--                                       <img :src="item?.image?.content ?? placeholderInventoryLogo" alt="Image" class="h-12 w-12 flex-none rounded-lg ring-1 p-1 shadow ring-gray-50  object-contain"-->
<!--                                            :class="[item?.image? 'p-0 object-cover':'']"-->
<!--                                       />-->
<!--                                   </td>-->
<!--                                   <td :class="['whitespace-nowrap py-2 pr-3 text-sm font-medium cursor-pointer', selectedPeople.includes(item.id) ? 'text-indigo-600' : 'text-gray-900']">-->
<!--                                       <span v-if="item.serialized" class="inline-flex items-center rounded-md bg-gray-50 px-2 mr-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">SN</span>-->
<!--                                       {{ (item.name) }}-->
<!--                                   </td>-->
<!--                                   <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-500 cursor-pointer">-->
<!--                                       <span :class="['inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset', statusClass(getCurrentBranchInventory(item.inventory_item[0])?.status)]">{{ (getCurrentBranchInventory(item.inventory_item[0])?.status) }}</span>-->
<!--                                   </td>-->
<!--                                   <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-500 cursor-pointer">-->
<!--                                       {{ calculateTotalToOrder(item.inventory_item[0])?.in_stock_quantity ?? 0 }}-->
<!--                                   </td>-->
<!--                                   <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-500 cursor-pointer">-->
<!--                                       {{ calculateTotalToOrder(item.inventory_item[0])?.needed ?? 0 }}-->
<!--                                   </td>-->
<!--                                   <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-500 cursor-pointer">-->
<!--                                       {{ calculateTotalToOrder(item.inventory_item[0])?.specialOrderQty ?? 0 }}-->
<!--                                   </td>-->
<!--                                   <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-500 cursor-pointer">-->
<!--                                       {{ calculateTotalToOrder(item.inventory_item[0])?.toOrder ?? 0 }}-->
<!--                                   </td>-->
<!--                                   <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-500 cursor-pointer">-->
<!--                                       <select :value="item.vendor ? item.vendor.id : null" @change="updateVendorId($event, item)" name="vendor" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">-->
<!--                                           <option :value="null">None</option>-->
<!--                                           <option v-for="(vendor, key) in vendors" :key="key" :value="vendor.id">{{ (vendor.business_name) }}</option>-->
<!--                                       </select>-->
<!--                                   </td>-->
<!--                               </tr>-->
<!--                               </tbody>-->
<!--                               <tfoot class="text-center">-->
<!--                               <tr v-if="inventories.length > 0">-->
<!--                                   <th scope="row" colspan="11">-->
<!--                                       <div class="flex items-center justify-between bg-white px-4 py-3 sm:px-6">-->
<!--                                           <div class="flex flex-1 justify-between sm:hidden">-->
<!--                                               <a href="#" class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Previous</a>-->
<!--                                               <a href="#" class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Next</a>-->
<!--                                           </div>-->
<!--                                           <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">-->
<!--                                               <div>-->
<!--                                                   <p class="text-sm text-gray-700">-->
<!--                                                       Showing-->
<!--                                                       {{ ' ' }}-->
<!--                                                       <span class="font-medium">{{ meta?.from }}</span>-->
<!--                                                       {{ ' ' }}-->
<!--                                                       to-->
<!--                                                       {{ ' ' }}-->
<!--                                                       <span class="font-medium">{{ meta?.to }}</span>-->
<!--                                                       {{ ' ' }}-->
<!--                                                       of-->
<!--                                                       {{ ' ' }}-->
<!--                                                       <span class="font-medium">{{ meta?.total }}</span>-->
<!--                                                       {{ ' ' }}-->
<!--                                                       results-->
<!--                                                   </p>-->
<!--                                               </div>-->
<!--                                               <div class="flex items-center gap-x-4">-->
<!--                                                   <div class="flex items-center">-->
<!--                                                       <label class="whitespace-nowrap pr-2 text-sm font-medium text-gray-700">Per Page</label>-->
<!--                                                       <select name="perPage" v-model="perPage" class="block  rounded-md border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6" style="padding-right: 2.0rem">-->
<!--                                                           <option value="10">10</option>-->
<!--                                                           <option value="25">25</option>-->
<!--                                                           <option value="50">50</option>-->
<!--                                                           <option value="100">100</option>-->
<!--                                                       </select>-->
<!--                                                   </div>-->
<!--                                                   <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">-->
<!--                                                       <template v-for="(link, index) of meta?.links">-->
<!--                                                           <a v-if="link.label.toLowerCase().includes('previous')" @click="getPage(link)" class="cursor-pointer relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">-->
<!--                                                               <span class="sr-only">Previous</span>-->
<!--                                                               <ChevronLeftIcon class="h-5 w-5" aria-hidden="true" />-->
<!--                                                           </a>-->
<!--                                                           <a v-else-if="link.label.toLowerCase().includes('next')" @click="getPage(link)" class="cursor-pointer relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">-->
<!--                                                               <span class="sr-only">Next</span>-->
<!--                                                               <ChevronRightIcon class="h-5 w-5" aria-hidden="true" />-->
<!--                                                           </a>-->
<!--                                                           <a v-else-->
<!--                                                              :disabled="!link.url"-->
<!--                                                              v-html="link.label"-->
<!--                                                              href="#"-->
<!--                                                              @click="getPage(link)"-->
<!--                                                              :class="[ link.active ? 'relative cursor-pointer z-10 inline-flex items-center bg-indigo-600 px-4 py-2 text-sm font-semibold text-white focus:z-20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600'-->
<!--                                                        : 'relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0']">-->
<!--                                                           </a>-->
<!--                                                       </template>-->
<!--                                                   </nav>-->
<!--                                               </div>-->
<!--                                           </div>-->
<!--                                       </div>-->
<!--                                   </th>-->
<!--                               </tr>-->
<!--                               </tfoot>-->
<!--                           </table>-->
<!--                           <div v-if="inventories.length === 0" class="text-center py-14">-->
<!--                               <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">-->
<!--                                   <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />-->
<!--                               </svg>-->
<!--                               <h3 class="mt-2 text-sm font-semibold text-gray-900">No Inventory</h3>-->
<!--                               <p class="mt-1 text-sm text-gray-500">Get started by creating a new Inventory.</p>-->
<!--                               <div class="mt-6">-->
<!--                                   <router-link type="button" :to="{name: 'AddInventory'}" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">-->
<!--                                       <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5" aria-hidden="true" />-->
<!--                                       New Inventory-->
<!--                                   </router-link>-->
<!--                               </div>-->
<!--                           </div>-->
<!--                       </div>-->
<!--                    </div>-->
                    <TableComponent :data="inventories"
                                    :is_side_checkbox="true"
                                    :is_need_to_order="true"
                                    :bulk_action_menus="['Purchase Order']"
                                    :columns="columns"
                                    :perPage="perPage"
                                    :vendors="vendors"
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
                                    @selectedItems="onSelectAll"
                    />
                </div>
            </div>
        </div>
    </div>

</template>

<script setup>



import {capitalize, computed, inject, onMounted, ref, watch} from "vue";
import store from "../../../../store/index.js";
import TableComponent from "../../../reuseable/TableComponent.vue";
const placeholderInventoryLogo = new URL('../../../../assets/businessLogo.jpg', import.meta.url).href;

const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');

onMounted(() => {
    if (setBreadcrumbs) {
        setBreadcrumbs([
            { name: 'Inventory', to: {name: 'Inventory'}, current: false },
            { name: 'Need To Orders', to: {name: 'NeedToOrders'}, current: true },
        ]);
    }
    getNeedToOrders()
    store.dispatch('vendor/getVendors')
});
const vendors = computed( () => store.state.vendor.data)
const filters = ref([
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
    {
        id:'status',
        name:"Status",
        options: [
            {
                value: 'in stock',
                label: 'In Stock',
                checked: false
            },
            {
                value: 'low stock',
                label: 'Low Stock',
                checked: false
            },
            {
                value: 'out of stock',
                label: 'Out Of Stock',
                checked: false
            }
        ]

    }
]);
const inventories = computed(() => store.state.inventory.data);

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
store.dispatch('inventory/getInventoryFilters');

const current_branch = computed( () => store.state.app.current_branch)
const meta = computed((() => store.state.inventory.meta))
const open = ref(true)
const query = ref('')
const perPage = ref(10);
const dateRange = ref([]);


// watch([query, perPage, filters, reports], () => {
//     getNeedToOrders()
// }, { deep: true });
const isLoading = ref(false);
function getNeedToOrders(){
    isLoading.value = true
    const selectedOptions = filters.value.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));
    const dateRangeString = encodeURIComponent(JSON.stringify(dateRange.value));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
    const searchText = encodeURIComponent(query.value);
    store.dispatch('inventory/getNeedToOrders', { url: `/need-to-orders/inventory?query=${searchText}&count=${perPage.value}&date_range=${dateRangeString}&filters=${filterString}` })
        .catch( error => {
            console.error(error);
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        }).finally(()=>isLoading.value = false);
}

// function updateVendorId(event, item) {
//     const selectedId = event.target.value;
//     if (selectedId === 'None') item.vendor = null;
//    else   item.vendor = {id: selectedId};
// }
//
// const selectedInventory = ref([])
//
// const statusClass = (status)  => {
//     if (status === 'in stock') {
//         return "bg-green-50 text-green-700 ring-green-600/20";
//     } else if (status === 'out of stock') {
//         return "bg-red-50 text-red-700 ring-red-600/20";
//     } else if (status === 'low stock') {
//         return "bg-yellow-50 text-yellow-700 ring-yellow-600/20";
//     } else {
//         return "bg-gray-50 text-gray-700 ring-gray-600/20";
//     }
// }

const selectedPeople = ref([])
// const indeterminate = computed(() => selectedInventory.value.length > 0 && selectedInventory.value.length < inventories.value.length)
//
// const selectedInventories = computed(() => {
//     return inventories.value
//         .filter(item => selectedPeople.value.includes(item.id))
//         .map(item => {
//             let inventory_item = item.inventory_item[0];
//             return {
//                 order_qty: calculateTotalToOrder(inventory_item).toOrder ?? 0,
//                 inventory_item_id: inventory_item.id,
//                 vendor_id: item.vendor?.id ?? null,
//                 special_orders: inventory_item.special_orders.map(order => order.id),
//             };
//         });
// });

// function onSelectAll() {
//     placePurchaseOrder()
// }

// function getVendorId(item) {
//     return item.vendor ? item.vendor.id : null;
// }
// function getPage(link){
//     if (!link.url || link.active){
//         return;
//     }
//     const selectedOptions = filters.value.map(section => ({
//         id: section.id,
//         selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
//     }));
//     const searchText = encodeURIComponent(query.value);
//     const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
//
//     store.dispatch('inventory/getNeedToOrders', { url: link.url+`&query=${searchText}&count=${perPage.value}&filters=${filterString}&date_range=${dateRangeString}&filters=${filterString}` })
// }


// function getCurrentBranchInventory(item){
//     if(item && current_branch.value){
//         return item.branch_inventory.find(branch => branch.business_branch_id === current_branch.value.id);
//     }
//     return null;
// }
// function navigate(id){
//     router.push({ name: 'EditInventory', params: { id: id } });
// }
// function clearAll(){
//     query.value = ''
//     store.dispatch('inventory/getInventoryFilters');
// }

function onSelectAll(data){
    const newData = inventories.value
        .filter(item => data.includes(item.id))
        .map(item => {
            let inventory_item = item.inventory_item[0];
            return {
                order_qty: calculateTotalToOrder(inventory_item).toOrder ?? 0,
                inventory_item_id: inventory_item.id,
                vendor_id: item.vendor?.id ?? null,
                special_orders: inventory_item.special_orders.map(order => order.id),
            };
        });
    const payload = JSON.stringify(newData);
    store.dispatch('purchaseOrder/createGroupOrder', payload).then((res)=>{
        getNeedToOrders();
        store.dispatch('notification/showSuccessNotification', { message: 'Order placed successfully' }, { root: true });
    }).catch( error => {
        console.error(error);
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
}


const defaultColumns = ref([
    { id: 1, label: 'Image', key: 'image', value: 'image', sort_on: 'image.size', visible: true, sorted: 'not' },
    { id: 2, label: 'Name', key: 'inventory_name', value: ' ', sort_on: 'name', visible: true, sorted: 'not' },
    // { id: 3, label: 'Status', key: 'inventory_badge_status', value: 'inventory_badge_status', sort_on: 'status', visible: true, sorted: 'not' },
    { id: 4, label: 'In Stock', key: 'inventory_in_stock_need_to_order', value: 'inventory_in_stock_need_to_order', sort_on: 'in_stock_quantity', visible: true, sorted: 'not' },
    { id: 5, label: 'Needed', key: 'inventory_needed', value: 'inventory_needed', sort_on: 'needed', visible: true, sorted: 'not' },
    { id: 6, label: 'Special Order', key: 'inventory_special_order', value: 'inventory_special_order', sort_on: 'specialOrderQty', visible: true, sorted: 'not' },
    { id: 7, label: 'To Order', key: 'inventory_to_order', value: 'inventory_to_order', sort_on: 'toOrder', visible: true, sorted: 'not' },
    { id: 8, label: 'Vendor', key: 'need_to_order_vendor', value: 'need_to_order_vendor', sort_on: 'vendor.business_name', visible: true, sorted: 'not' },
    { id: 9, label: 'Last Updated', key: 'updated_at', value:'updated_at', sort_on: 'updated_at', visible: false, sorted: 'not' },
    { id: 10, label: 'Created', key: 'created_at', value:'created_at', sort_on: 'created_at', visible: false, sorted: 'not' },
]);


const favouritesFilters = computed(() => store.state.inventory.preferences?.favourite_filters || []);
const columns = computed(() => {
    const storedColumns = store.state.inventory.preferences?.columns || [];
    const defaultCols = defaultColumns.value;
    const defaultMap = new Map(defaultCols.map(col => [col.id, col]));
    const orderedFromStored = storedColumns
        .map(stored => {
        const defaultColumn = defaultMap.get(stored.id);
        if (!defaultColumn) return null; 

        return reactive({
        ...stored,
        key: defaultColumn.key,
        label: defaultColumn.label,
        value: defaultColumn?.value || null,
        sort_on: defaultColumn.sort_on,
        sorted: defaultColumn.sorted,
      });
        })
        .filter(Boolean);

    const storedIds = new Set(storedColumns.map(col => col.id));
    const newColumns = defaultCols
        .filter(defaultCol => !storedIds.has(defaultCol.id));

    return [...orderedFromStored, ...newColumns];
});
const handleNavigate = (inventory) => {
    return
}
const handleColumnsChange = (newColumns) => {
    const payload = {
        id: null,
        table_name : 'need_to_orders',
        columns: newColumns,
        favourite_filters: favouritesFilters.value
    }
    store.dispatch('table/store', payload).then((res)=>{
        store.dispatch('notification/showSuccessNotification', { message: 'Updated successfully' }, { root: true });
        if(store.state.inventory.preferences){
            store.state.inventory.preferences.favourite_filters = res.data.data?.favourite_filters
            store.state.inventory.preferences.columns = res.data.data?.columns
        }
    }).catch(() => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
};
function handleUpdateDateAndSearchTextAndPerPage(data){
    query.value = data.searchText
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
    store.dispatch('inventory/getNeedToOrders', { url: `/need-to-orders/inventory?&query=${query}&count=${obj.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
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
    store.dispatch('inventory/getNeedToOrders', { url: link.url+ `&query=${query}&count=${link.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        isLoading.value = false
    });
}
function calculateTotalToOrder(item) {
    if (!item || !current_branch.value) return { in_stock_quantity: 0, needed: 0, specialOrderQty: 0, toOrder: 0 };
    const branchInventory = item.branch_inventory.find(branch => branch.business_branch_id === current_branch.value.id) || {};
    const { in_stock_quantity = 0, level = 0 } = branchInventory;
    const needed = in_stock_quantity < level ? level - in_stock_quantity : 0;
    const specialOrderQty = item.special_orders ? item.special_orders.reduce((total, order) => total + order.qty, 0) : 0;

    const toOrder =  needed + specialOrderQty;
    return {
        in_stock_quantity,
        needed,
        specialOrderQty,
        toOrder,
    };
}
</script>
