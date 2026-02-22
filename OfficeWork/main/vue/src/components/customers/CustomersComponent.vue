<template>
    <div class="">
        <div class="">
            <div class="flow-root flex-grow-1">
                <div class="inline-block min-w-full align-middle ">
                    <div class="py-2 flex items-center justify-end gap-x-3">
                        <button type="button" v-has-permission="'create-customers'"  @click="openDrawer(null)" class="block flex rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                            <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white text-sm font-semibold" aria-hidden="true" />
                            New Client
                        </button>
                    </div>
                </div>
            </div>
            <TableComponent :data="customers"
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

    <NewCustomerDrawer :open="drawerOpen" :leadData="selectedCustomer" @clientCreated="customerCreated" @close="closeDrawer"/>
</template>

<script setup>


import { PlusIcon } from '@heroicons/vue/24/outline'
import store from "../../store/index.js";
import {capitalize, computed, inject, onMounted, reactive, ref, watch} from "vue";
import router from "../../router/router.js";
import NewCustomerDrawer from "./NewCustomerDrawer.vue";
import { useRoute } from 'vue-router';
import TableComponent from "../reuseable/TableComponent.vue";
const route = useRoute();
const isLoading = ref(false);
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
onMounted( () => {
    if(route.query.action) openDrawer(null)
    setBreadcrumbs([
        { name: 'Clients', to: {name: 'Customers'}, current: true }
    ]);
    getCustomers()
})
const current_branch = computed( () => store.state.app.current_branch)
function customerCreated(){
    getCustomers()
}
watch(() => route.query.action, () => {
    if(route.query.action) openDrawer(null)
})
function navigate(customer) {
        router.push({name: 'CustomerGeneral', params: {id: customer.id}});
}

const drawerOpen = ref(false);
const selectedCustomer = ref(null);

const openDrawer = (lead) => {
    selectedCustomer.value = lead
    drawerOpen.value = true;
};
const closeDrawer = () => {
    drawerOpen.value = false;
    selectedCustomer.value =null
};

const searchText = ref('');
const dateRange = ref([]);
const perPage = ref(10);

const filters = reactive(
    [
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
                }
            ]
        }
    ]
);
function getCustomers(){
    isLoading.value = true
    const selectedOptions = filters.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));
    const type = encodeURIComponent(JSON.stringify(['supplier', 'customer']))
    const query = encodeURIComponent(searchText.value);
    const dateRangeString = encodeURIComponent(JSON.stringify(dateRange.value));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));

    store.dispatch('customer/getCustomers', { url: `/clients?query=${query}&count=${perPage.value}&date_range=${dateRangeString}&filters=${filterString}&type=${type}` })
        .finally(() => isLoading.value = false);
}
const customers = computed((() => store.state.customer.customers))
const meta = computed((() => store.state.customer.meta))
const favouritesFilters = computed(() => store.state.customer.preferences?.favourite_filters || []);
const columns = computed(() => {
    const storedColumns = store.state.customer.preferences?.columns || [];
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
    { id: 1, label: 'Name', key: 'customer', sort_on: 'clientable.full_name', visible: true, sorted: 'not' },
    { id: 2, label: 'Type', key: 'type', sort_on: 'type', visible: true, sorted: 'not' },
    { id: 3, label: 'Company Name', key: 'business_name', value: 'business_name', sort_on: 'business_name', visible: false, sorted: 'not' },
    { id: 4, label: 'Phone', key: 'clientable.phone', value: 'clientable.phone', sort_on: 'clientable.phone', visible: true, sorted: 'not' },
    { id: 5, label: 'SecondaryPhone', key: 'clientable.secondary_phone', value: 'clientable.secondary_phone', sort_on: 'clientable.secondary_phone', visible: false, sorted: 'not' },
    { id: 6, label: 'Street Address', key: 'clientable.address', value: 'clientable.address', sort_on: 'clientable.address', visible: true, sorted: 'not' },
    { id: 7, label: 'Email', key: 'clientable.email', value: 'clientable.email', sort_on: 'clientable.email', capitalize:false, visible: true, sorted: 'not' },
    { id: 8, label: 'Country', key: 'clientable.country', value: 'clientable.country', sort_on: 'clientable.country', visible: false, sorted: 'not' },
    { id: 9, label: 'City', key: 'clientable.city', value: 'clientable.city', sort_on: 'clientable.city', visible: false, sorted: 'not' },
    { id: 10, label: 'State', key: 'clientable.state', value: 'clientable.state', sort_on: 'clientable.state', visible: false, sorted: 'not' },
    { id: 11, label: 'Postal Code', key: 'clientable.post_code', value: 'clientable.post_code', sort_on: 'clientable.post_code', visible: false, sorted: 'not' },
    { id: 12, label: 'Last Updated', key: 'updated_at', value: 'clientable.updated_at', sort_on: 'clientable.updated_at', visible: true, sorted: 'not' },
    { id: 13, label: 'Created', key: 'created_at', sort_on: 'created_at', visible: false, sorted: 'not' },
]);

const handleUpdateStatus = (lead) => {
    return
};
function handleUpdateDateAndSearchTextAndPerPage(data){
    searchText.value = data.searchText
    dateRange.value = data.dateRange
    perPage.value = data.perPage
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
    store.dispatch('customer/getCustomers', { url: link.url+ `&query=${query}&count=${link.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        if(![401, 419].includes(error.response.status))
        {
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        }
    }).finally(() => {
        isLoading.value = false
    });
}
const handleUpdateFiltersORDateRangeOrPerPageOrSearchText = (obj) => {
    isLoading.value = true
    const selectedOptions = obj.filters.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));

    const query = encodeURIComponent(obj.searchText);
    const dateRangeString = encodeURIComponent(JSON.stringify(obj.dateRange));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
    store.dispatch('customer/getCustomers', { url: `/clients?&query=${query}&count=${obj.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        if(![401, 419].includes(error.response.status))
        {
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        }
    }).finally(() => {
        isLoading.value = false
    });
}
const handleColumnsChange = (newColumns) => {
    const payload = {
        id: null,
        table_name : 'customers',
        columns: newColumns,
        favourite_filters: favouritesFilters.value
    }
    store.dispatch('table/store', payload).then((res)=>{
        store.dispatch('notification/showSuccessNotification', { message: 'Updated successfully' }, { root: true });
        if(store.state.customer.preferences){
            store.state.customer.preferences.favourite_filters = res.data.data?.favourite_filters
            store.state.customer.preferences.columns = res.data.data?.columns
        }
    }).catch(() => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
};
const handleNavigate = (customer) => {
    router.push({ name: 'CustomerGeneral', params: { id: customer.id } });
}
</script>
