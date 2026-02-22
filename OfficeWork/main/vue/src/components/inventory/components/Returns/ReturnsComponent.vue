,<template>
    <div class=" ">
        <div class="flow-root ">
            <div class=" ">
                <div class="inline-block min-w-full  align-middle ">
                    <TableComponent :data="refunds"
                                    :columns="columns"
                                    :perPage="perPage"
                                    :is_side_checkbox="true"
                                    :bulk_action_menus="['Create RMA', 'In Stock']"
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
const current_branch = computed( () => store.state.app.current_branch)
const meta = computed((() => store.state.refund.meta))
const searchText = ref('');
const dateRange = ref([]);
const perPage = ref(10);
const refunds = ref([]);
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
            { name: 'Returns', to: {name: 'Returns'}, current: true },
        ]);
    }
    getRefunds()
})

function getRefunds(){
    isLoading.value = true
    const selectedOptions = filters.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));

    const query = encodeURIComponent(searchText.value);
    const dateRangeString = encodeURIComponent(JSON.stringify(dateRange.value));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
    store.dispatch('refund/getRefunds', {url:'/refunds?query='+query+'&count='+perPage.value+'&date_range='+dateRangeString+'&filters='+filterString}).finally(()=> isLoading.value = false)

}

watch(() => store.state.refund.data, (newVal) => {
    if (!Array.isArray(newVal)) {
        refunds.value = [];
        return;
    }
    refunds.value = newVal.flatMap(refundObj => {
        const baseData = { ...refundObj };
        delete baseData.refund_items;
        return refundObj.refund_items.map((item, index) => ({
            ...baseData,
            original_id: baseData.id,
            id: `${baseData.id}-item-${index}`,
            refund_item: item,
        }));
    });
});


const defaultColumns = ref([
    { id: 1, label: 'Image', key: 'image', value:'refund_item.inventory_item', sort_on: 'refund_item.inventory_item', visible: true, sorted: 'not' },
    { id: 2, label: 'Name', key: 'refund_item.inventory_item.name', value: 'refund_item.inventory_item.name', sort_on: 'refund_item.inventory_item.name', visible: true, sorted: 'not' },
    { id: 3, label: 'Reference', key: 'reference_no',  value:'refundable.uid', sort_on: 'refundable.uid', visible: true, sorted: 'not' },
    { id: 4, label: 'Quantity', key: 'qty', value:'refund_item.quantity', sort_on: 'refund_item.quantity', visible: true, sorted: 'not' },
    { id: 5, label: 'Reason', key: 'description', value:'refund_item.reason', sort_on: 'refund_item.reason', visible: true, sorted: 'not' },
]);
const favouritesFilters = computed(() => store.state.refund.preferences?.favourite_filters || []);
const columns = computed(() => {
    const storedColumns = store.state.refund.preferences?.columns || [];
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
    if(item.action === 'Create RMA'){
      return store.dispatch('rma/createRMA', item.data).then(()=>{
           store.dispatch('notification/showSuccessNotification', { message: 'RMA created successfully' }, { root: true });
       }).catch(() => {
           store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
       });
    }else if(item.action === 'In Stock'){
        return
    }else if(item.action === 'Refurbish'){
        return
    }

}
const handleColumnsChange = (newColumns) => {
    const payload = {
        id: null,
        table_name : 'refunds',
        columns: newColumns,
        favourite_filters: favouritesFilters.value
    }
    store.dispatch('table/store', payload).then((res)=>{
        store.dispatch('notification/showSuccessNotification', { message: 'Updated successfully' }, { root: true });
        if(store.state.refund.preferences){
            store.state.refund.preferences.favourite_filters = res.data.data?.favourite_filters
            store.state.refund.preferences.columns = res.data.data?.columns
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
    store.dispatch('refund/getRefunds', { url: `/refunds?&query=${query}&count=${obj.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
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
    store.dispatch('refund/getRefunds', { url: link.url+ `&query=${query}&count=${link.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        isLoading.value = false
    });
}
</script>
