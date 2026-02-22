<template>
    <div class=" ">
        <div class="flow-root ">
            <div class=" ">
                <div class="inline-block min-w-full  align-middle ">
                    <div class="py-2 flex items-center justify-end gap-x-3">
                        <router-link type="button" v-has-permission="'create-sales'" :to="{name: 'CreateSale'}" class="block flex rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                            <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white text-sm font-semibold" aria-hidden="true" />
                            New Sale
                        </router-link>
                    </div>
                </div>
                <TableComponent :data="sales"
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

</template>

<script setup>


import { PlusIcon } from '@heroicons/vue/24/outline'
import store from "../../store/index.js";
const isLoading = ref(false);
import {capitalize, computed, inject, onMounted, reactive, ref, watch} from "vue";
import router from "../../router/router.js";
import TableComponent from "../reuseable/TableComponent.vue";
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
import { useBusinessFeature } from '../../composables/useBusinessFeature.js';
useBusinessFeature('repair_only_mode');
onMounted(() => {
    setBreadcrumbs([
        { name: 'Sale', to: {name: 'Sale'}, current: true },
    ]);
});
const current_branch = computed( () => store.state.app.current_branch)
const filters = reactive([
    {
        id: 'branches',
        name: 'Locations',
        options: store.state.app.business_branches.map(status => ({
            value: status.id,
            label: capitalize(status.branch_name),
            checked: status.id === current_branch.value.id
        })),
    }, {
        id: 'payment_method',
        name: 'Payment Method',
        options: [
            {
                value: 'cash',
                label: 'Cash',
                checked: false
            },
            {
                value: 'card',
                label: 'Card',
                checked: false
            },
            {
                value: 'account',
                label: 'On Account',
                checked: false
            },
            {
                value: 'other',
                label: 'Other',
                checked: false
            }
        ]
    },
]);

watch(() => store.state.app.business_branches, (newVal) => {
    filters[0].options = newVal.map(status => ({
        value: status.id,
        label: capitalize(status.branch_name),
        checked: status.id === current_branch.value.id
    }));
})
const searchText = ref('');
const dateRange = ref([]);
const perPage = ref(10);
const sales = ref([]);
watch(()=>store.state.sale.sales,(newVal, oldVal) => {
    sales.value=newVal
})

const meta = computed((() => store.state.sale.meta))
const defaultColumns = ref([
    { id: 1, label: 'ID', key: 'uid', sort_on: 'uid', visible: true, sorted: 'not', value: 'uid' },
    { id: 2, label: 'Client', key: 'lead.client', value: 'lead.client', sort_on: 'lead.client.clientable.full_name', visible: true, sorted: 'not' },
    { id: 3, label: 'Status', key: 'sale_badge_status', value: 'status', sort_on: 'status.name', visible: true, sorted: 'not' },
    { id: 4, label: 'Amount', key: 'payments[0].payment_amount|balances[0].amount', sort_on: 'payments[0].payment_amount|balances[0].amount', visible: true, sorted: 'not', value: 'payments[0].payment_amount|balances[0].amount' },
    { id: 5, label: 'Payment Method', key: 'sale_payment_method', sort_on: 'payments[0].payment_method', visible: true, sorted: 'not', value: 'payments[0].payment_method' },
    { id: 6, label: 'Register', key: 'payments[0].transaction_register.name', sort_on: 'payments[0].transaction_register.name', visible: true, sorted: 'not', value: 'payments[0].transaction_register.name' },
    { id: 7, label: 'Created', key: 'created_at', sort_on: 'created_at', visible: true, sorted: 'not', value: 'created_at' },
]);

const favouritesFilters = computed(() => store.state.sale.preferences?.favourite_filters || []);
const columns = computed(() => {
    const storedColumns = store.state.sale.preferences?.columns || [];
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
const handleNavigate = (sale) => {
    router.push({name: 'EditSale', params: {id: sale.id}});
}
const handleColumnsChange = (newColumns) => {
    const payload = {
        id: null,
        table_name : 'sales',
        columns: newColumns,
        favourite_filters: favouritesFilters.value
    }
    store.dispatch('table/store', payload).then((res)=>{
        store.dispatch('notification/showSuccessNotification', { message: 'Updated successfully' }, { root: true });
        if(store.state.sale.preferences){
            store.state.sale.preferences.favourite_filters = res.data.data?.favourite_filters
            store.state.sale.preferences.columns = res.data.data?.columns
        }
    }).catch(() => {
        if(![401, 419].includes(error.response.status))
        {
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        }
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
    store.dispatch('sale/getSales', { url: `/sale?&query=${query}&count=${obj.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        if(![401, 419].includes(error.response.status))
        {
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        }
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
    store.dispatch('sale/getSales', { url: link.url+ `&query=${query}&count=${link.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        if(![401, 419].includes(error.response.status))
        {
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        }
    }).finally(() => {
        isLoading.value = false
    });
}
</script>

