<template>
    <div class=" ">
        <div class="flow-root ">
            <div class=" ">
                <div class="inline-block min-w-full  align-middle ">
                    <div class="pb-2 flex items-center justify-end gap-x-3">
                        <a @click="openExpenseDrawer"  type="button"  class="flex cursor-pointer rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                            <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white text-sm font-semibold" aria-hidden="true" />
                            New Expense
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <TableComponent :data="payments"
                        :columns="columns"
                        :perPage="perPage"
                        :isLoading="isLoading"
                        :meta="meta"
                        :default_date_preset="'today'"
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
    <ExpenseDrawer :open="showExpenseDrawer" :type="'expense'" @close="closeExpenseDrawer" @expenseCreated="expenseCreated"></ExpenseDrawer>
</template>

<script setup>


import { PlusIcon } from '@heroicons/vue/24/outline'
import store from "../../../store/index.js";
import {capitalize, computed, inject, reactive, ref, watch} from "vue";
import TableComponent from "../../reuseable/TableComponent.vue";
import ExpenseDrawer from "../../inventory/components/expenses/ExpenseDrawer.vue";
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const isLoading = ref(false);
const current_branch = computed( () => store.state.app.current_branch)
const meta = computed((() => store.state.expense.meta))
const searchText = ref('');
const dateRange = ref([]);
const perPage = ref(10);
const payments = ref([]);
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
            options: [
                {
                    value: 'cash',
                    label: 'Cash',
                    checked: false
                },
                {
                    value: 'bank',
                    label: 'Bank',
                    checked: false
                },
                {
                    value: 'due_to_balance',
                    label: 'Due to Balance',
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

const showExpenseDrawer = ref(false);

function openExpenseDrawer(){
    showExpenseDrawer.value = true
}
function expenseCreated(){
    getExpenses()
}
function closeExpenseDrawer(){
    showExpenseDrawer.value = false
}
function getExpenses(){
    isLoading.value = true
    const selectedOptions = filters.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));

    const query = encodeURIComponent(searchText.value);
    const dateRangeString = encodeURIComponent(JSON.stringify(dateRange.value));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
    store.dispatch('expense/getExpenses', {url:'/expenses?query='+query+'&count='+perPage.value+'&date_range='+dateRangeString+'&filters='+filterString}).finally(()=> isLoading.value = false)

}

watch(()=>store.state.expense.data,(newVal, oldVal) => {
    payments.value=newVal
})

const defaultColumns = ref([
    { id: 1, label: 'Created', key: 'created_at', value:'created_at', sort_on: 'created_at', visible: true, sorted: 'not' },
    { id: 2, label: 'Expense Against', key: 'customer', value:'client', sort_on: 'client.clientable.full_name', visible: true, sorted: 'not' },
    { id: 3, label: 'Description', key: 'items', sort_on: 'items', visible: true, sorted: 'not' },
    { id: 4, label: 'Reference', key: 'reference_no', value:'reference_no', sort_on: 'reference_no', visible: true, sorted: 'not' },
    { id: 5, label: 'Amount', key: 'total', sort_on: 'total', visible: true, sorted: 'not' },
    { id: 6, label: 'Payment Method', key: 'payment_method', sort_on: 'payment_method', visible: true, sorted: 'not' },
]);
const favouritesFilters = computed(() => store.state.expense.preferences?.favourite_filters || []);
const columns = computed(() => {
    const storedColumns = store.state.expense.preferences?.columns || [];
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
        table_name : 'expenses',
        columns: newColumns,
        favourite_filters: favouritesFilters.value
    }
    store.dispatch('table/store', payload).then((res)=>{
        store.dispatch('notification/showSuccessNotification', { message: 'Updated successfully' }, { root: true });
        if(store.state.expense.preferences){
            store.state.expense.preferences.favourite_filters = res.data.data?.favourite_filters
            store.state.expense.preferences.columns = res.data.data?.columns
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
    store.dispatch('expense/getExpenses', { url: `/expenses?&query=${query}&count=${obj.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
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
    store.dispatch('expense/getExpenses', { url: link.url+ `&query=${query}&count=${link.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        isLoading.value = false
    });
}
</script>
