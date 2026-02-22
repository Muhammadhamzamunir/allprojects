<template>
    <div class=" ">
        <div class="flow-root ">
<!--            <div class=" ">-->
<!--                <div class="inline-block min-w-full  align-middle ">-->
<!--&lt;!&ndash;                    <div class="pb-2 flex items-center justify-end gap-x-3">&ndash;&gt;-->
<!--&lt;!&ndash;                        <a @click="openExpenseDrawer"  type="button"  class="flex cursor-pointer rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">&ndash;&gt;-->
<!--&lt;!&ndash;                            <CheckIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white text-sm font-semibold" aria-hidden="true" />&ndash;&gt;-->
<!--&lt;!&ndash;                            Accrue Selected&ndash;&gt;-->
<!--&lt;!&ndash;                        </a>&ndash;&gt;-->
<!--&lt;!&ndash;                        <a @click="openExpenseDrawer"  type="button"  class="flex cursor-pointer rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">&ndash;&gt;-->
<!--&lt;!&ndash;                            <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white text-sm font-semibold" aria-hidden="true" />&ndash;&gt;-->
<!--&lt;!&ndash;                            New Expense&ndash;&gt;-->
<!--&lt;!&ndash;                        </a>&ndash;&gt;-->
<!--&lt;!&ndash;                    </div>&ndash;&gt;-->
<!--                </div>-->
<!--            </div>-->
            <TableComponent :data="payments"
                            :columns="columns"
                            :perPage="perPage"
                            :is_side_checkbox="true"
                            :is_month_picker_visible="true"
                            :is_date_range_visible="false"
                            :default_date_preset="default_date_preset"
                            :bulk_action_menus="['Accrue', 'Pay']"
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
    <ExpenseDrawer :open="showExpenseDrawer" :referenceType="'pay'" :referenceData="referenceData" @close="closeExpenseDrawer" @expenseCreated="expenseCreated"></ExpenseDrawer>
</template>

<script setup>
import store from "../../../store/index.js";
import {capitalize, computed, inject, onMounted, reactive, ref, watch} from "vue";
import TableComponent from "../../reuseable/TableComponent.vue";
import ExpenseDrawer from "../../inventory/components/expenses/ExpenseDrawer.vue";
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const isLoading = ref(false);
const current_branch = computed( () => store.state.app.current_branch)
const meta = computed((() => store.state.payroll.meta))
const searchText = ref('');
const dateRange = ref([]);
const perPage = ref(10);
const payments = ref([]);
const referenceData = ref(null)
const now = new Date();
const default_date_preset = ref(null);
onMounted(()=>{
    default_date_preset.value = !default_date_preset.value ? {
        month: now.getMonth(),
        year: now.getFullYear()
    } : default_date_preset.value
})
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
            id: 'employees',
            name: 'Employees',
            options: store.state.users.data.map(user => ({
                value: user.id,
                label: capitalize(user.full_name),
                checked: false
            })),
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
    store.dispatch('payroll/getAll', {url:'/all/payrolls?query='+query+'&count='+perPage.value+'&date_range='+dateRangeString+'&filters='+filterString}).finally(()=> isLoading.value = false)

}

function onSelectAll(item){
    if(item.action === 'Accrue'){
        isLoading.value = true
        const payload = item.data.flatMap(item => item.payrolls);
        store.dispatch('payroll/accrues', {payrolls: payload}).then(()=>{
            const selectedOptions = filters.map(section => ({
                id: section.id,
                selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
            }));

            const query = encodeURIComponent(searchText.value);
            const dateRangeString = encodeURIComponent(JSON.stringify(dateRange.value));
            const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
            store.dispatch('payroll/getAll', {url:'/all/payrolls?query='+query+'&count='+perPage.value+'&date_range='+dateRangeString+'&filters='+filterString}).then(()=>{
                isLoading.value = false
            })
        }).catch(() => {
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
            isLoading.value = false
        });

    }else if(item.action === 'Pay'){
        referenceData.value  = item.data
        openExpenseDrawer()

    }
}

watch(()=>store.state.payroll.data,(newVal) => {
    payments.value=newVal
});

const defaultColumns = ref([
    { id: 1, label: 'Employee', key: 'employee',  value:'employee', sort_on: 'employee.full_name', visible: true, sorted: 'not' },
    { id: 2, label: 'Position', key: 'employee.role.name',  value:'employee.role.name', sort_on: 'employee.role.name', visible: true, sorted: 'not' },
    { id: 3, label: 'Salary', key: 'salary', value:'salary', sort_on: 'salary', visible: true, sorted: 'not' },
    { id: 4, label: 'Commission', key: 'commission', value:'commission', sort_on: 'commission', visible: true, sorted: 'not' },
    { id: 5, label: 'Calculated', key: 'calculated', value:'calculated', sort_on: 'calculated', visible: true, sorted: 'not' },
    { id: 6, label: 'Accrued', key: 'accrued', value:'accrued', sort_on: 'accrued', visible: true, sorted: 'not' },
    { id: 7, label: 'Paid', key: 'paid', value: 'paid', sort_on: 'paid', visible: true, sorted: 'not' },
    { id: 8, label: 'Unpaid Balance', key: 'unpaid_balance', value: 'unpaid_balance', sort_on: 'unpaid_balance', visible: true, sorted: 'not' },
]);
const favouritesFilters = computed(() => store.state.payroll.preferences?.favourite_filters || []);
const columns = computed(() => {
    const storedColumns = store.state.payroll.preferences?.columns || [];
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
        table_name : 'payrolls',
        columns: newColumns,
        favourite_filters: favouritesFilters.value
    }
    store.dispatch('table/store', payload).then((res)=>{
        store.dispatch('notification/showSuccessNotification', { message: 'Updated successfully' }, { root: true });
        if(store.state.payroll.preferences){
            store.state.payroll.preferences.favourite_filters = res.data.data?.favourite_filters
            store.state.payroll.preferences.columns = res.data.data?.columns
        }
    }).catch(() => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
};
function handleUpdateDateAndSearchTextAndPerPage(data){
    searchText.value = data.searchText
    dateRange.value = data.dateRange
    default_date_preset.value = data.dateRange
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
    store.dispatch('payroll/getAll', { url: `/all/payrolls?&query=${query}&count=${obj.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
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
    store.dispatch('payroll/get', { url: link.url+ `&query=${query}&count=${link.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        isLoading.value = false
    });
}
</script>
