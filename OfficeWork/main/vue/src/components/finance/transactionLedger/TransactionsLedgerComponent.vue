<template>
    <div >
        <div class="px-8">
            <dl class="-mx-8 grid grid-cols-1 divide-y divide-gray-200 overflow-hidden rounded-lg bg-white shadow md:grid-cols-4 md:divide-x md:divide-y-0">
                <div v-for="(amount, payment_method) in transaction_stats" :key="payment_method" class="py-5 sm:p-6">
                    <dt class="text-base font-normal text-gray-900">{{ $titleCase(payment_method) }}</dt>
                    <dd class="mt-1 flex items-baseline justify-between md:block lg:flex">
                        <div class="flex items-baseline text-2xl font-semibold text-indigo-600">
                            {{ $formatAmount(amount) }}
                        </div>
                    </dd>
                </div>
            </dl>
        </div>
        <br>
        <div class="flow-root ">
            <TableComponent :data="payments"
                            :columns="columns"
                            :perPage="perPage"
                            :isLoading="isLoading"
                            :meta="meta"
                            :filters="filters"
                            :default_date_preset="'today'"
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

</template>

<script setup>


import store from "../../../store/index.js";
import {capitalize, computed, inject, reactive, ref, watch} from "vue";
import TableComponent from "../../reuseable/TableComponent.vue";
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const isLoading = ref(false);
const searchText = ref('');
const dateRange = ref([]);
const payment_methods = computed(()=> store.state.app.paymentMethods)
const payments = ref([]);
const transaction_stats = computed((() => store.state.transactionsledger.stats))
const meta = computed((() => store.state.transactionsledger.meta))
const favouritesFilters = computed(() => store.state.transactionsledger.preferences?.favourite_filters || []);
const perPage = ref(10);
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
            id: 'payment_method',
            name: 'Payment Method',
            options:[
                {
                    value: 'on account',
                    label: 'On Account',
                    checked: false
                },
                {
                    value: "mix",
                    label: 'Mix',
                    checked: false
                },
            ]
        }
    ]
);
watch(() => store.state.app.business_branches, (newVal) => {
    filters[0].options = newVal.map(status => ({
        value: status.id,
        label: capitalize(status.branch_name),
        checked: status.id === current_branch.value.id
    }));
})

watch(payment_methods, (newVal) => {
    Object.assign(filters, filters.map((filter) => {
        if (filter.id === 'payment_method') {
            return {
                ...filter,
                options: [
                    ...filter.options,
                    ...newVal.filter((m) => m.active).map(method => ({
                        value: method?.name,
                        label: method?.name,
                        checked: false
                    }))
                ]
            };
        } else {
            return filter;
        }
    }))
}, { immediate: true });

watch(()=>store.state.transactionsledger.data,(newVal, oldVal) => {
    payments.value=newVal
})

const columns = computed(() => {
    const storedColumns = store.state.transactionsledger.preferences?.columns || [];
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

const defaultColumns = ref([
    { id: 1, label: 'Created', key: 'created_at', value:'created_at', sort_on: 'created_at', visible: true, sorted: 'not' },
    { id: 2, label: 'Description', key: 'metadata.description', value:'metadata.description', sort_on: 'metadata.description', visible: true, sorted: 'not' },
    { id: 3, label: 'Reference', key: 'reference_no', value:'metadata.action', sort_on: 'metadata.action', visible: true, sorted: 'not' },
    { id: 4, label: 'Payment Method', key: 'metadata.payment_method', value:'metadata.payment_method', sort_on: 'metadata.payment_method', visible: true, sorted: 'not' },
    { id: 5, label: 'Income', key: 'income', value: "income", sort_on: 'income', visible: true, sorted: 'not' },
    { id: 6, label: 'Expense', key: 'expense', sort_on: 'expense',value:'expense', visible: true, sorted: 'not' },
    { id: 7, label: 'Balance (Outstanding)', key: 'balance', value:'balance', sort_on: 'balance', visible: true, sorted: 'not' },

]);
const handleColumnsChange = (newColumns) => {

    const payload = {
        id: null,
        table_name : 'transactions',
        columns: newColumns,
        favourite_filters: favouritesFilters.value
    }
    store.dispatch('table/store', payload).then((res)=>{
        store.dispatch('notification/showSuccessNotification', { message: 'Updated successfully' }, { root: true });
        if(store.state.transactionsledger.preferences){
            store.state.transactionsledger.preferences.favourite_filters = res.data.data?.favourite_filters
            store.state.transactionsledger.preferences.columns = res.data.data?.columns
        }
    }).catch(() => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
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

    store.dispatch('transactionsledger/get', { url: `/transactions?&query=${query}&count=${obj.perPage}&date_range=${dateRangeString}&filters=${filterString}&stats=1` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        isLoading.value = false
    });
}
const handleNavigate = (lead) => {
    return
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
    store.dispatch('transactionsledger/get', { url: link.url+ `&query=${query}&count=${link.perPage}&date_range=${dateRangeString}&filters=${filterString}&stats=1` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        isLoading.value = false
    });
}
function handleUpdateDateAndSearchTextAndPerPage(data){
    searchText.value = data.searchText
    dateRange.value = data.dateRange
    perPage.value = data.perPage
}
const handleUpdateStatus = (lead) => {
    return
};
</script>
