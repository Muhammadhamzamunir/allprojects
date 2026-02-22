<template>
    <div class="">
        <div class="flow-root flex-grow-1">
            <div class="">
                <TableComponent :data="special_orders"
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



import { computed, inject, onMounted, ref, reactive} from "vue";
import store from "../../../../store/index.js";
import TableComponent from "../../../reuseable/TableComponent.vue";
const placeholderInventoryLogo = new URL('../../../../assets/businessLogo.jpg', import.meta.url).href;

const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const isLoading = ref(false)
onMounted(() => {
    if (setBreadcrumbs) {
        setBreadcrumbs([
            { name: 'Inventory', to: {name: 'Inventory'}, current: false },
            { name: 'Special Orders', to: {name: 'SpecialOrders'}, current: true },
        ]);
    }
    searchInventoryPage()
    store.dispatch('vendor/getVendors')
});

const special_orders = computed(() => store.state.inventory.data);

store.dispatch('inventory/getInventoryFilters');

const filters = ref([
    {
        id: 'status',
        name: 'Status',
        options: [
            { value: 'not ordered', label: 'Not ordered', checked: false },
            { value: 'ordered', label: 'Ordered', checked: false },
            { value: 'received', label: 'Received', checked: false },
            { value: 'pending', label: 'Pending', checked: false },
            { value: 'cancelled', label: 'Cancelled', checked: false },
            { value: 'closed', label: 'Closed', checked: false },
        ],
    },
] );
const current_branch = computed( () => store.state.app.current_branch)
const vendors = computed( () => store.state.vendor.data)

const meta = computed((() => store.state.inventory.meta))
const open = ref(true)
const query = ref('')
const perPage = ref(10);

// watch([query, perPage, filters], () => {
//     searchInventoryPage()
// }, { deep: true });

function searchInventoryPage(){
    isLoading.value = true
    const selectedOptions = filters.value.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));
    const searchText = encodeURIComponent(query.value);
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));

    store.dispatch('inventory/getSpecialOrders', { url: `/special-orders/inventory?query=${searchText}&count=${perPage.value}&filters=${filterString}&table=special_orders` }).finally(()=>{
        isLoading.value = false
    })
}

function updateVendorId(event, item) {
    const selectedId = event.target.value;
    if (selectedId === 'None') item.vendor = null;
    else   item.vendor = {id: selectedId};
}

const selectedInventory = ref([])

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
//
// const selectedPeople = ref([])
// const indeterminate = computed(() => selectedInventory.value.length > 0 && selectedInventory.value.length < special_orders.value.length)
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
//     store.dispatch('inventory/searchInventoryPage', { url: link.url+`&query=${searchText}&count=${perPage.value}&filters=${filterString}&table=special_orders` })
// }
//
// function navigate(id){
//     router.push({ name: 'EditInventory', params: { id: id } });
// }
// function clearAll(){
//     query.value = ''
//     store.dispatch('inventory/getInventoryFilters');
// }
//
// function getCurrentBranchInventoryQtyNeeded(item){
//     if(item && current_branch.value){
//         let branch_inventory = item.branch_inventory.find(branch => branch.business_branch_id === current_branch.value.id);
//         return branch_inventory.level - branch_inventory.in_stock_quantity;
//     }
//     return 0;
// }
//

const defaultColumns = ref([
    { id: 1, label: 'ID', key: 'uid', sort_on: 'uid', visible: true, sorted: 'not' },
    { id: 2, label: 'Image', key: 'image', value: 'inventory', sort_on: 'inventory.name', visible: true, sorted: 'not' },
    { id: 3, label: 'Name', key: 'inventory_name', value: 'inventory', sort_on: 'inventory.name', visible: true, sorted: 'not' },
    { id: 4, label: 'Client', key: 'customer', value: 'client', sort_on: 'client.clientable?.full_name', visible: true, sorted: 'not' },
    { id: 5, label: 'Reference', key: 'reference_no', value: 'reference.uid', sort_on: 'reference.uid', visible: true, sorted: 'not' },
    { id: 6, label: 'Status', key: 'purchase_order_badge_status', value:'status', sort_on: 'status', visible: true, sorted: 'not' },
    { id: 7, label: 'Order Qty', key: 'qty', value: 'qty', sort_on: 'qty', visible: true, sorted: 'not' },
    { id: 8, label: 'Last Updated', key: 'updated_at', sort_on: 'updated_at', visible: true, sorted: 'not' },
    { id: 9, label: 'Created', key: 'created_at', sort_on: 'created_at', visible: false, sorted: 'not' },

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
const handleNavigate = (lead) => {
    return
}
const handleColumnsChange = (newColumns) => {
    const payload = {
        id: null,
        table_name : 'special_orders',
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
    store.dispatch('inventory/getSpecialOrders', { url: `/special-orders/inventory?&query=${query}&count=${obj.perPage}&date_range=${dateRangeString}&filters=${filterString}&table=special_orders` }).catch(error => {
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
    store.dispatch('inventory/getSpecialOrders', { url: link.url+ `&query=${query}&count=${link.perPage}&date_range=${dateRangeString}&filters=${filterString}&table=special_orders` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        isLoading.value = false
    });
}
</script>
