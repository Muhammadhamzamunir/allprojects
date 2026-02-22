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
       <div >
           <TableComponent
                           :key="key"
                           :data="payments"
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
    <ExpenseDrawer :open="showExpenseDrawer" :type="'expense'" @close="closeExpenseDrawer" @expenseCreated="expenseCreated"></ExpenseDrawer>
</template>

<script setup>


import { PlusIcon } from '@heroicons/vue/24/outline'
import store from "../../../store/index.js";
import {capitalize, computed, inject, onMounted, reactive, ref, watch} from "vue";
import TableComponent from "../../reuseable/TableComponent.vue";
import ExpenseDrawer from "../../inventory/components/expenses/ExpenseDrawer.vue";
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const isLoading = ref(false);
const current_branch = computed( () => store.state.app.current_branch)
const meta = computed((() => store.state.invoice.meta))
const searchText = ref('');
const dateRange = ref([]);
const perPage = ref(10);
const payments = ref([]);
const statusGroups = ref([]);
const showExpenseDrawer = ref(false);
const key = ref(false)
const filters = reactive(
    [
        {
            id: 'status',
            name: 'Status',
            options: statusGroups.value.map(status => ({
                value: status.name,
                label: capitalize(status.name),
                checked: status.name.toLowerCase() === 'paid'
            })),
        },
    ]
);
const branches = computed(()=> store.state.app.business_branches);
watch(branches, (newVal) => {
        const branchFilterIndex = filters.findIndex(filter => filter.id === 'branches');
        const newOptions = newVal.map(branch => ({
            value: branch.id,
            label: capitalize(branch.branch_name),
            checked: branch.id === current_branch.value.id,
        }));

        if (branchFilterIndex === -1) {
            filters.push({
                id: 'branches',
                name: 'Locations',
                options: newOptions,
            });
        }
        else
        {
            const existingOptions = filters[branchFilterIndex].options;
            const hasChanged = JSON.stringify(existingOptions) !== JSON.stringify(newOptions);

            if (hasChanged) {
                filters[branchFilterIndex].options = newOptions;
            }
        }
    }, );

function getStatusGroups(){
    store.dispatch('statusGroup/get', { url: `/status-groups?groupable_type=invoice&is_visible=true` }).then(()=>{
        updateStatusOptions();
    }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
}

onMounted(() => {
    getStatusGroups()
})
function openExpenseDrawer(){
    showExpenseDrawer.value = true
}
function expenseCreated(){
    getInvoices()
}
function closeExpenseDrawer(){
    showExpenseDrawer.value = false
}
function getInvoices(){
    isLoading.value = true
    const selectedOptions = filters.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));

    const query = encodeURIComponent(searchText.value);
    const dateRangeString = encodeURIComponent(JSON.stringify(dateRange.value));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
    store.dispatch('invoice/getInvoices', {url:'/invoices?query='+query+'&count='+perPage.value+'&date_range='+dateRangeString+'&filters='+filterString}).finally(()=> isLoading.value = false)

}


watch(()=>store.state.invoice.data,(newVal) => {
    payments.value=newVal
})

watch(() => store.state.statusGroup.data, (newVal) => {
    statusGroups.value = [...newVal];
    // updateStatusOptions();
}, {deep: true});
function updateStatusOptions() {
    const statusOptions = statusGroups.value.reduce((acc, statusGroup) => {
        const nestedStatuses = statusGroup.statuses
            .map(status => ({
                value: status.name,
                label: capitalize(status.name),
                checked: status.name.toLowerCase() === 'paid'
            }));

        return acc.concat(nestedStatuses);
    }, []);
    const index = filters.findIndex(option => option.id === 'status');
    if (index !== -1) {
        filters[index].options = statusOptions;
    } else {
        filters.push({
            id: 'status',
            name: 'Status',
            options: statusOptions
        });
    }
    filters.unshift( {
        id: 'branches',
        name: 'Locations',
        options: store.state.app.business_branches.map(status => ({
            value: status.id,
            label: capitalize(status.branch_name),
            checked: status.id === current_branch.value.id
        })),
    },)
    key.value = 'table-2'
}


const defaultColumns = ref([
    { id: 1, label: 'ID', key: 'uid', value:'uid', sort_on: 'uid', visible: true, sorted: 'not' },
    { id: 2, label: 'Reference', key: 'reference_no', value:'reference_no', sort_on: 'reference_no', visible: true, sorted: 'not' },
    { id: 3, label: 'Amount', key: 'invoice_amount', value:'invoice_amount', sort_on: 'invoice_amount', visible: true, sorted: 'not' },
    { id: 4, label: 'Status', key: 'invoice_status', value: 'status', sort_on: 'status.name', visible: true, sorted: 'not' },
    { id: 5, label: 'Last Updated', key: 'updated_at', sort_on: 'updated_at', visible: false, sorted: 'not' },
    { id: 6, label: 'Created', key: 'created_at', sort_on: 'created_at', visible: true, sorted: 'not' },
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
        table_name : 'invoices',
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
    store.dispatch('invoice/getInvoices', { url: `/invoices?&query=${query}&count=${obj.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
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
    store.dispatch('invoice/getInvoices', { url: link.url+ `&query=${query}&count=${link.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        isLoading.value = false
    });
}
</script>
