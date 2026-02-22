<template>
    <div class="">
        <div class="flow-root flex-grow-1">
            <div class="">
                <div class="inline-block min-w-full align-middle sm:px-6 lg:px-2">
                    <div class="py-2 flex items-center justify-end gap-x-3">
                        <router-link v-has-permission="'import-inventory'" :to="{ name: 'ImportInventory' }" class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:ring-gray-400">
                            Import
                        </router-link>
                        <button class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:ring-gray-400">
                            Export
                        </button>
                        <router-link v-has-permission="'create-inventory'" type="button" :to="{name: 'AddInventory'}" class="flex rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                            <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white text-sm font-semibold" aria-hidden="true" />
                            New Inventory
                        </router-link>
                    </div>
                </div>
            </div>
            <TableComponent :data="inventories"
                            :is_side_checkbox="true"
                            :bulk_action_menus="['Print Label']"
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
                            @selectedItems="onSelectAll"
            />
        </div>
    </div>
    <InventoryLabelPrintComponent  v-if="showPrintComponent" :inventoryItems="selectedInventoryItems" @close="showPrintComponent = false; selectedInventoryItems = []" />
</template>

<script setup>


import { PlusIcon } from '@heroicons/vue/24/outline'
import { computed, inject, onMounted, ref, reactive} from "vue";
import store from "../../../store/index.js";
import router from "../../../router/router.js";
import TableComponent from "../../reuseable/TableComponent.vue";
const placeholderInventoryLogo = new URL('../../../assets/businessLogo.jpg', import.meta.url).href;
const isLoading = ref(false);
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
import InventoryLabelPrintComponent from "../../reuseable/InventoryLabelPrintComponent.vue";
onMounted(async () => {
    if (setBreadcrumbs) {
        setBreadcrumbs([
            { name: 'Inventory', to: {name: 'Inventory'}, current: false },
            { name: 'Search', to: {name: 'SearchInventory'}, current: true },
        ]);
    }
    await Promise.all([getInventoryFilters(), searchInventoryPage()])
});
const selectedInventoryItems = ref([]);
const inventories = computed(() => store.state.inventory.data);
function getInventoryFilters(){
    isLoading.value = true
    store.dispatch('inventory/getInventoryFilters').finally(()=>{
        isLoading.value = false
    });
}

const filters = computed(() =>  store.state.inventory.filters );
const current_branch = computed( () => store.state.app.current_branch)

const meta = computed((() => store.state.inventory.meta))
const showPrintComponent = ref(false)
const query = ref('')
const perPage = ref(10);

function searchInventoryPage(){
    isLoading.value = true
    const selectedOptions = filters.value.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));
    const searchText = encodeURIComponent(query.value);
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));

    store.dispatch('inventory/searchInventoryPage', { url: `/search/inventory?query=${searchText}&count=${perPage.value}&filters=${filterString}` }).finally(()=>{
        isLoading.value = false
    })
}

function onSelectAll(items) {
    selectedInventoryItems.value = items
    showPrintComponent.value = true
}

function getPage(link){
    isLoading.value = true
    if (!link.url || link.active){
        return;
    }
    const selectedOptions = filters.value.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));
    const searchText = encodeURIComponent(query.value);
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));

    store.dispatch('inventory/searchInventoryPage', { url: link.url+`&query=${searchText}&count=${perPage.value}&filters=${filterString}` }).finally(()=>{
        isLoading.value = false
    })
}

function getCurrentBranchInventory(item){
    if(item && current_branch.value){
        return item.branch_inventory.find(branch => branch.business_branch_id === current_branch.value.id);
    }
    return null;
}

function navigate(id){
    router.push({ name: 'EditInventory', params: { id: id } });
}
function clearAll(){
    isLoading.value = true
    query.value = ''
    store.dispatch('inventory/getInventoryFilters').finally(()=>{
        isLoading.value = false
    });
}

const defaultColumns = ref([
    { id: 1, label: 'Image', key: 'image', value: 'image', sort_on: 'image.size', visible: true, sorted: 'not' },
    { id: 2, label: 'Name', key: 'inventory_name', value: 'inventory_item[0]', sort_on: 'name', visible: true, sorted: 'not' },
    { id: 3, label: 'Category', key: 'category_text', value: 'category_text', sort_on: 'category_text', visible: true, sorted: 'not' },
    { id: 4, label: 'Type', key: 'type', value: 'type', sort_on: 'type', visible: true, sorted: 'not' },
    // { id: 5, label: 'Status', key: 'inventory_badge_status', value: 'inventory_badge_status', sort_on: 'status', visible: true, sorted: 'not' },
    { id: 6, label: 'In Stock', key: 'inventory_in_stock', value: 'inventory_in_stock', sort_on: 'in_stock_quantity', visible: true, sorted: 'not' },
    { id: 7, label: 'In Order', key: 'inventory_in_order', value: 'inventory_in_order', sort_on: 'in_order_quantity', visible: true, sorted: 'not' },
    { id: 8, label: 'Price', key: 'inventory_price', value: 'inventory_price', sort_on: 'inventory_item[0].price', visible: true, sorted: 'not' },
    { id: 9, label: 'Condition', key: 'condition', value: 'condition', sort_on: 'condition', visible: false, sorted: 'not' },
    { id: 10, label: 'Last Updated', key: 'updated_at', value:'updated_at', sort_on: 'updated_at', visible: false, sorted: 'not' },
    { id: 11, label: 'Created', key: 'created_at', value:'created_at', sort_on: 'created_at', visible: false, sorted: 'not' },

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
    router.push({ name: 'EditInventory', params: { id: inventory.id } });
}
const handleColumnsChange = (newColumns) => {
    const payload = {
        id: null,
        table_name : 'inventory',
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
    store.dispatch('inventory/searchInventoryPage', { url: `/search/inventory?&query=${query}&count=${obj.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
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
    store.dispatch('inventory/searchInventoryPage', { url: link.url+ `&query=${query}&count=${link.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        isLoading.value = false
    });
}
</script>
