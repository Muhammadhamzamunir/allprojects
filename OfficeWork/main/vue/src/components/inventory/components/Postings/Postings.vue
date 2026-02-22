<template>
    <div class="">
        <div class="flow-root">
            <div class="">
                <div class="inline-block min-w-full align-middle sm:px-6 lg:px-2">
                    <div class="py-2 flex items-center justify-end gap-x-3">
                        <div type="button"  @click="openPostingDrawer" class=" cursor-pointer flex rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                            <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white text-sm font-semibold" aria-hidden="true" />
                            New Posting
                        </div>
                    </div>
                </div>
            </div>
            <TableComponent :data="postings"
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
<PostingDrawer :open="postDrawerOpen" @close="closePostingDrawer" @postingCreated="postingCreated" :posting="null" />
</template>

<script setup>



import { PlusIcon } from '@heroicons/vue/24/outline'
import {capitalize, computed, inject, onMounted, reactive, ref} from "vue";
import store from "../../../../store/index.js";
import PostingDrawer from "./PostingDrawer.vue";
import TableComponent from "../../../reuseable/TableComponent.vue";
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
onMounted(() => {
    if (setBreadcrumbs) {
        setBreadcrumbs([
            { name: 'Inventory', to: {name: 'Inventory'}, current: false },
            { name: 'Postings', to: {name: 'Postings'}, current: true },
        ]);
    }
    getPostings()
});
function postingCreated(){
    getPostings()
}
const statuses = computed(() => store.state.workorder.status)
const postDrawerOpen = ref(false)
const searchText = ref('');
const dateRange = ref([]);
const perPage = ref(10);
function openPostingDrawer (){
    postDrawerOpen.value = true
}
function closePostingDrawer (){
    postDrawerOpen.value = false
}

const filters = reactive(
    [
        {
            id: 'discount_type',
            name: 'Type',
            options: [
                {
                    value: 'fixed',
                    label: capitalize('fixed'),
                    checked: false
                },
                {
                    value: 'time based',
                    label: capitalize('time based'),
                    checked: false
                }
            ]
        }
    ]
);

// watch([searchText, dateRange, perPage, filters], () => {
//     getPostings()
// }, { deep: true });


function getPostings(){
    isLoading.value = true
    const selectedOptions = filters.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));

    const query = encodeURIComponent(searchText.value);
    const dateRangeString = encodeURIComponent(JSON.stringify(dateRange.value));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));

    store.dispatch('posting/get', { url: `/postings?&query=${query}&count=${perPage.value}&date_range=${dateRangeString}&filters=${filterString}` }).finally(()=> isLoading.value = false)
}


const postings = computed((() => store.state.posting.data))
const meta = computed((() => store.state.posting.meta))
function getPage(link){
    if (!link.url || link.active){
        return;
    }
    const selectedOptions = filters.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));
    const query = encodeURIComponent(searchText.value);
    const dateRangeString = encodeURIComponent(JSON.stringify(dateRange.value));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
    store.dispatch('posting/get', { url: link.url + `&query=${query}&count=${perPage.value}&date_range=${dateRangeString}&filters=${filterString}` })
}

function navigate(id){
    // router.push({ name: 'EditDiscount', params: { id: id } });
}
const isLoading = ref(false);

const defaultColumns = ref([
    { id: 1, label: 'ID', key: 'uid', value:'uid', sort_on: 'uid', visible: true, sorted: 'not' },
    { id: 2, label: 'Reference', key: 'reference_no', value:'reference_no' , sort_on: 'reference_no', visible: true, sorted: 'not' },
    { id: 3, label: 'Amount', key: 'total', value: 'total', sort_on: 'total', visible: true, sorted: 'not' },
    { id: 4, label: 'Reference Date', key: 'expected_date', value: 'date', sort_on: 'date', visible: false, sorted: 'not' },
    { id: 5, label: 'Created', key: 'created_at',value: 'created_at' , sort_on: 'created_at', visible: true, sorted: 'not' },
]);
const favouritesFilters = computed(() => store.state.posting.preferences?.favourite_filters || []);
const columns = computed(() => {
    const storedColumns = store.state.posting.preferences?.columns || [];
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
        table_name : 'postings',
        columns: newColumns,
        favourite_filters: favouritesFilters.value
    }
    store.dispatch('table/store', payload).then((res)=>{
        store.dispatch('notification/showSuccessNotification', { message: 'Updated successfully' }, { root: true });
        if(store.state.posting.preferences){
            store.state.posting.preferences.favourite_filters = res.data.data?.favourite_filters
            store.state.posting.preferences.columns = res.data.data?.columns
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
    store.dispatch('posting/get', { url: `/postings?&query=${query}&count=${obj.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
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
    store.dispatch('posting/get', { url: link.url+ `&query=${query}&count=${link.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        isLoading.value = false
    });
}
</script>
