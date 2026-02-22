,<template>
    <div class=" ">
        <div class="flow-root ">
            <div class=" ">
                <div class="inline-block min-w-full  align-middle ">
                    <TableComponent :data="buybacks"
                                    :columns="columns"
                                    :perPage="perPage"
                                    :is_side_checkbox="false"
                                    :bulk_action_menus="[]"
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


import store from "../../../../store/index.js";
import { computed, inject, onMounted, reactive, ref, watch} from "vue";
import TableComponent from "../../../reuseable/TableComponent.vue";
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const isLoading = ref(false);
const current_branch = computed( () => store.state.app.current_branch);
const meta = computed((() => store.state.buyback.meta))
const searchText = ref('');
const dateRange = ref([]);
const perPage = ref(10);
const buybacks = computed((() => store.state.buyback.data));
const filters = reactive(
    [
        // {
        //     id: 'branches',
        //     name: 'Locations',
        //     options: store.state.app.business_branches.map(status => ({
        //         value: status.id,
        //         label: capitalize(status.branch_name),
        //         checked: status.id === current_branch.value.id
        //     })),
        // },
    ]
);
// watch(() => store.state.app.business_branches, (newVal) => {
//     filters[0].options = newVal.map(status => ({
//         value: status.id,
//         label: capitalize(status.branch_name),
//         checked: status.id === current_branch.value.id
//     }));
// })

onMounted(()=>{
    if (setBreadcrumbs) {
        setBreadcrumbs([
            { name: 'Inventory', to: {name: 'Inventory'}, current: false },
            { name: 'Buy Back', to: {name: 'BuyBack'}, current: true },
        ]);
    }
    getBuyBacks()
})

function getBuyBacks(){
    isLoading.value = true
    const selectedOptions = filters.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));

    const query = encodeURIComponent(searchText.value);
    const dateRangeString = encodeURIComponent(JSON.stringify(dateRange.value));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
    store.dispatch('buyback/getBuyBacks', {url:'/refurbishes?query='+query+'&count='+perPage.value+'&date_range='+dateRangeString+'&filters='+filterString}).finally(()=> isLoading.value = false)

}




const defaultColumns = ref([
    { id: 1, label: 'ID', key: 'uid', value:'uid', sort_on: 'uid', visible: true, sorted: 'not' },
    { id: 2, label: 'Image', key: 'image', value:'quote_item.inventory_item.image', sort_on: 'quote_item.inventory_item.image', visible: true, sorted: 'not' },
    { id: 3, label: 'Name', key: 'quote_item.name', value: 'quote_item.name', sort_on: 'quote_item.name', visible: true, sorted: 'not' },
    { id: 4, label: 'Status', key: 'badge_status',  value:'status', sort_on: 'status', visible: true, sorted: 'not' },
    { id: 5, label: 'BuyBack Cost', key: 'prev_cost', value:'prev_cost', sort_on: 'prev_cost', visible: true, sorted: 'not' },
    { id: 6, label: 'Refurbished Cost', key: 'cost', value:'cost', sort_on: 'cost', visible: true, sorted: 'not' },
    { id: 7, label: 'Reference', key: 'reference_no', value:'reference', sort_on: 'reference', visible: true, sorted: 'not' },
    { id: 8, label: 'Last Updated', key: 'updated_at', sort_on: 'updated_at', visible: true, sorted: 'not' },
    { id: 9, label: 'Created', key: 'created_at', sort_on: 'created_at', visible: false, sorted: 'not' },
]);
const favouritesFilters = computed(() => store.state.buyback.preferences?.favourite_filters || []);
const columns = computed(() => {
    const storedColumns = store.state.buyback.preferences?.columns || [];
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
const onSelectAll = (item) => {
   return

}
const handleColumnsChange = (newColumns) => {
    const payload = {
        id: null,
        table_name : 'refurbishes',
        columns: newColumns,
        favourite_filters: favouritesFilters.value
    }
    store.dispatch('table/store', payload).then((res)=>{
        store.dispatch('notification/showSuccessNotification', { message: 'Updated successfully' }, { root: true });
        if(store.state.buyback.preferences){
            store.state.buyback.preferences.favourite_filters = res.data.data?.favourite_filters
            store.state.buyback.preferences.columns = res.data.data?.columns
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
    store.dispatch('buyback/getBuyBacks', { url: `/refurbishes?&query=${query}&count=${obj.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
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
    store.dispatch('buyback/getBuyBacks', { url: link.url+ `&query=${query}&count=${link.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        isLoading.value = false
    });
}
</script>
