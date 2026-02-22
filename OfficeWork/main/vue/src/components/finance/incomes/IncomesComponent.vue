<template>
    <div class="max-w-8xl">
        <div>
            <dl class="grid grid-cols-1 divide-y divide-gray-200 overflow-hidden rounded-lg bg-white shadow md:grid-cols-4 md:divide-x md:divide-y-0">
                <div v-for="(amount, payment_method) in payments_stats" :key="payment_method" class="py-5 sm:p-6">
                    <dt class="text-base font-normal text-gray-900">{{ $titleCase(payment_method) }}</dt>
                    <dd class="mt-1 flex items-baseline justify-between md:block lg:flex">
                        <div class="flex items-baseline text-2xl font-semibold text-indigo-600">
                            {{ $formatAmount(amount) }}
                        </div>
                    </dd>
                </div>
            </dl>
        </div>
        <div class="flow-root">
            <div class="">
                <div class="inline-block min-w-full  align-middle ">
                    <div class="py-2 flex items-center justify-end gap-x-3 mt-2">
                        <a @click="openIncomeDrawer"  type="button"  class="flex cursor-pointer rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                            <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white text-sm font-semibold" aria-hidden="true" />
                            New Income
                        </a>
                    </div>
                    <TableComponent :data="payments"
                                    :columns="columns"
                                    :perPage="perPage"
                                    :isLoading="isLoading"
                                    :default_date_preset="'today'"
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
    <IncomeDrawer :open="showIncomeDrawer" @close="closeIncomeDrawer" @incomeCreated="incomeCreated"></IncomeDrawer>
</template>

<script setup>


import { PlusIcon } from '@heroicons/vue/24/outline'
import store from "../../../store/index.js";
import {capitalize, computed, inject, reactive, ref, watch} from "vue";
import TableComponent from "../../reuseable/TableComponent.vue";
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
import IncomeDrawer from "./IncomeDrawer.vue";
const isLoading = ref(false);
const meta = computed((() => store.state.payment.meta))
const payments_stats = computed((() => store.state.payment.stats))
const payment_methods = computed(()=> store.state.app.paymentMethods)
const searchText = ref('');
const dateRange = ref([]);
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
        },{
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

const showIncomeDrawer = ref(false);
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
function openIncomeDrawer(){
    showIncomeDrawer.value = true
}
function incomeCreated(){
    getPayments()
}
function closeIncomeDrawer(){
    showIncomeDrawer.value = false
}

const payments = ref([]);
function getPayments(){
    isLoading.value = true
    const selectedOptions = filters.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));

    const query = encodeURIComponent(searchText.value);
    const dateRangeString = encodeURIComponent(JSON.stringify(dateRange.value));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
    store.dispatch('payment/getPayments', {url:'/payment?query='+query+'&count='+perPage.value+'&stats=1&date_range='+dateRangeString+'&filters='+filterString}).finally(() => {
        isLoading.value = false
    })

}
watch(()=>store.state.payment.data,(newVal, oldVal) => {
    payments.value=newVal
})

const defaultColumns = ref([
    { id: 1, label: 'Created', key: 'created_at', value:'created_at', sort_on: 'created_at', visible: true, sorted: 'not' },
    { id: 2, label: 'Client', key: 'customer', value:'client', sort_on: 'client.clientable.full_name', visible: true, sorted: 'not' },
    { id: 3, label: 'Description', key: 'transaction.metadata.description', sort_on: 'transaction.metadata.description', visible: true, sorted: 'not' },
    { id: 4, label: 'Reference', key: 'reference_no', value:'transaction.metadata.action', sort_on: 'transaction.metadata.action', visible: true, sorted: 'not' },
    { id: 5, label: 'Amount', key: 'payment_amount', value:'payment_amount', sort_on: 'payment_amount', visible: true, sorted: 'not' },
    { id: 6, label: 'Status', key: 'badge_status', value:'status', sort_on: 'status', visible: true, sorted: 'not' },
    { id: 7, label: 'Payment Method', key: 'payment_method',  value:'payment_method', sort_on: 'payment_method', visible: true, sorted: 'not' },
    { id: 8, label: 'Last Updated', key: 'updated_at', value:'updated_at', sort_on: 'updated_at', visible: false, sorted: 'not' },
]);
const favouritesFilters = computed(() => store.state.payment.preferences?.favourite_filters || []);
const columns = computed(() => {
    const storedColumns = store.state.payment.preferences?.columns || [];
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
        table_name : 'payments',
        columns: newColumns,
        favourite_filters: favouritesFilters.value
    }
    store.dispatch('table/store', payload).then((res)=>{
        store.dispatch('notification/showSuccessNotification', { message: 'Updated successfully' }, { root: true });
        if(store.state.payment.preferences){
            store.state.payment.preferences.favourite_filters = res.data.data?.favourite_filters
            store.state.payment.preferences.columns = res.data.data?.columns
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
    store.dispatch('payment/getPayments', { url: `/payment?&query=${query}&count=${obj.perPage}&stats=1&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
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
    store.dispatch('payment/getPayments', { url: link.url+ `&query=${query}&count=${link.perPage}&stats=1&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        isLoading.value = false
    });
}
</script>
