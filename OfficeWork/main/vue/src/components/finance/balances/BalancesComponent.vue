    <template>
    <div class=" ">
        <div class="">
            <div class="">
                <div class="inline-block min-w-full  align-middle ">
                    <TableComponent :data="payments"
                                    :columns="columns"
                                    :perPage="perPage"
                                    :isLoading="isLoading"
                                    :is_date_range_visible="false"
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


import store from "../../../store/index.js";
import {capitalize, computed, inject, reactive, ref, watch} from "vue";
import TableComponent from "../../reuseable/TableComponent.vue";
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const isLoading = ref(false);
const meta = computed((() => store.state.balance.meta))
const searchText = ref('');
const dateRange = ref([]);
const perPage = ref(10);
const payments = ref([]);
const current_branch = computed( () => store.state.app.current_branch)
const filters = reactive(
    [
        {
            id: 'branches',
            name: 'Locations',
            options: store.state.app.business_branches.map(status => ({
                value: status.id,
                label: capitalize(status.branch_name),
                checked: status.id === current_branch.value.id
            })),
        },
        {
            id: 'type',
            name: 'Type',
            options: [
                {
                    value: 'customer',
                    label: 'Customer',
                    checked: false
                },
                {
                    value: 'supplier',
                    label: 'Supplier',
                    checked: false
                },
            ]
        },
    ]
);
watch(() => store.state.app.business_branches, (newVal) => {
    filters[0].options = newVal.map(status => ({
        value: status.id,
        label: capitalize(status.branch_name),
        checked: status.id === current_branch.value.id
    }));
})

watch(()=>store.state.balance.data,(newVal, oldVal) => {
    payments.value = Object.values(newVal);
})

const defaultColumns = ref([
    { id: 1, label: 'Name', key: 'customer', value:'client', sort_on: 'client.full_name', visible: true, sorted: 'not' },
    { id: 2, label: 'Payable', key: 'payable', sort_on: 'payable', visible: true, sorted: 'not' },
    { id: 3, label: 'Receivable',key: 'red_text', value: 'receivable', sort_on: 'receivable', visible: true, sorted: 'not' },
    { id: 4, label: 'Balance', key: 'total_balance', sort_on: 'total_balance', visible: true, sorted: 'not' },
]);
const favouritesFilters = computed(() => store.state.balance.preferences?.favourite_filters || []);
const columns = computed(() => {
    const storedColumns = store.state.balance.preferences?.columns || [];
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
        table_name : 'balances',
        columns: newColumns,
        favourite_filters: favouritesFilters.value
    }
    store.dispatch('table/store', payload).then((res)=>{
        store.dispatch('notification/showSuccessNotification', { message: 'Updated successfully' }, { root: true });
        if(store.state.balance.preferences){
            store.state.balance.preferences.favourite_filters = res.data.data?.favourite_filters
            store.state.balance.preferences.columns = res.data.data?.columns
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
    store.dispatch('balance/getBalances', { url: `/balances?&query=${query}&count=${obj.perPage}&date_range=${dateRangeString}&filters=${filterString}&stats=true` }).catch(error => {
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
    store.dispatch('balance/getBalances', { url: link.url+ `&query=${query}&count=${link.perPage}&date_range=${dateRangeString}&filters=${filterString}&stats=true` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        isLoading.value = false
    });
}
</script>


