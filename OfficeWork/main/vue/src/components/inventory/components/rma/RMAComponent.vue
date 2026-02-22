<template>
    <div class="">
        <div class="flow-root flex-grow-1">
            <div class="">
                <div class="inline-block min-w-full  align-middle ">
<!--                    <div class="py-2 flex items-center justify-end gap-x-3">-->
<!--                        <div @click="openDrawer(null)" v-has-permission="'create-inventory-brands'" type="button"  class="flex cursor-pointer rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">-->
<!--                            <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white text-sm font-semibold" aria-hidden="true" />-->
<!--                            New Brand-->
<!--                        </div>-->
<!--                    </div>-->
                    <TableComponent :data="rmas"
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
    </div>
</template>

<script setup>


import {capitalize, computed, inject, onMounted, ref, reactive} from "vue";
import store from "../../../../store/index.js";
import TableComponent from "../../../reuseable/TableComponent.vue";
const checkPermission = inject('checkPermission')
const isLoading  = ref(false);
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');

onMounted(() => {
    if (setBreadcrumbs) {
        setBreadcrumbs([
            { name: 'Inventory', to: {name: 'Inventory'}, current: false },
            { name: 'RMAs', to: {name: 'RMAs'}, current: true },
        ]);
    }
    getRMAs()
});

const rmas = computed(() => store.state.rma.data);
const filters = ref([
    {
        id: 'status',
        name: 'status',
        options: [
            {
                value: 'not ordered',
                label: capitalize('Not Ordered'),
                checked: false
            },
            {
                value: 'ordered',
                label: capitalize('Ordered'),
                checked: false
            },
        ]
    }
]);
const meta = computed((() => store.state.rma.meta))
const open = ref(true)
const query = ref('')
const perPage = ref(10);
const dateRange = ref([]);
const searchText = ref('');

function getRMAs(){
    isLoading.value = true
    const selectedOptions = filters.value?.map(section => ({
        id: section.id,
        selected: section.options?.filter(opt => opt.checked).map(opt => opt.value)
    }));
    const searchText = encodeURIComponent(query.value);
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));

    store.dispatch('rma/getRMAs', { url: `/rmas?query=${searchText}&count=${perPage.value}&filters=${filterString}` }).finally(() => isLoading.value = false)
}

function getPage(link){
    isLoading.value = true
    if (!link.url || link.active){
        return;
    }
    const selectedOptions = filters.value?.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));
    const searchText = encodeURIComponent(query.value);
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
    store.dispatch('rma/getRMAs', { url: link.url + `query=${searchText}&count=${perPage.value}&filters=${filterString}` }).finally(() => isLoading.value = false)
}

const defaultColumns = ref([
    { id: 1, label: 'ID', key: 'uid', value:'uid', sort_on: 'uid', visible: true, sorted: 'not' },
    { id: 2, label: 'Image', key: 'image', value:'inventory_item.image',  sort_on: 'inventory_item.image', visible: true, sorted: 'not' },
    { id: 3, label: 'Name', key: 'inventory_item.name', value:'inventory_item.name',  sort_on: 'inventory_item.name', visible: true, sorted: 'not' },
    { id: 4, label: 'Status', key: 'badge_status', value:'status',  sort_on: 'status', visible: true, sorted: 'not' },
    { id: 5, label: 'Quantity', key: 'qty', value:'qty',  sort_on: 'qty', visible: true, sorted: 'not' },
    { id: 6, label: 'Reason', key: 'reason', value:'reason',  sort_on: 'reason', visible: true, sorted: 'not' },
    { id: 7, label: 'Last Updated', key: 'updated_at', sort_on: 'updated_at', visible: true, sorted: 'not' },
    { id: 8, label: 'Created', key: 'created_at', sort_on: 'created_at', visible: false, sorted: 'not' },
]);
const favouritesFilters = computed(() => store.state.rma.preferences?.favourite_filters || []);
const columns = computed(() => {
    const storedColumns = store.state.rma.preferences?.columns || [];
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
const handleNavigate = (rma) => {
  return null
}
const handleColumnsChange = (newColumns) => {
    const payload = {
        id: null,
        table_name : 'rmas',
        columns: newColumns,
        favourite_filters: favouritesFilters.value
    }
    store.dispatch('table/store', payload).then((res)=>{
        store.dispatch('notification/showSuccessNotification', { message: 'Updated successfully' }, { root: true });
        if(store.state.rma.preferences){
            store.state.rma.preferences.favourite_filters = res.data.data?.favourite_filters
            store.state.rma.preferences.columns = res.data.data?.columns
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
    store.dispatch('rma/getRMAs', { url: `/rmas?&query=${query}&count=${obj.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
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
    store.dispatch('rma/getRMAs', { url: link.url+ `&query=${query}&count=${link.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        isLoading.value = false
    });
}
</script>
