<template>
    <div class="">
        <div class="flow-root">
            <div>
                <div class="inline-block min-w-full align-middle ">
                    <div  class="py-2 flex items-center justify-end gap-x-3">
                        <button type="button" v-has-permission="'create-leads'" @click="openDrawer({})" class="block flex rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                            <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white text-sm font-semibold" aria-hidden="true" />
                            New Lead</button>
                    </div>
                </div>
            </div>
            <TableComponent :data="leads"
                            :columns="columns"
                            :perPage="perPage"
                            :isLoading="isLoading"
                            :meta="meta"
                            :filters="filters"
                            :statusGroups="statusGroups"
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

<NewLeadDrawer :open="drawerOpen" :leadData="selectedLead" :statusGroups="statusGroups" @close="closeDrawer" @leadCreated="leadCreated"/>
</template>

<script setup>




import { PlusIcon } from '@heroicons/vue/24/outline'
import store from "../../store/index.js";
import {capitalize, computed, inject, onMounted, reactive, ref, watch} from "vue";
import { useRoute } from 'vue-router';
import TableComponent from "../reuseable/TableComponent.vue";
import NewLeadDrawer from './NewLeadDrawer.vue';
const drawerOpen = ref(false);
const selectedLead = ref(null);
const isLoading = ref(false);
const route = useRoute();
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
watch(() => route.query.action, () => {
    if(route.query.action) openDrawer(null)
})
onMounted(async() => {
    if(route.query.action) openDrawer(null)
    setBreadcrumbs([
        { name: 'Leads', to: {name: 'Leads'}, current: true }
    ]);
    await Promise.all([ getStatusGroups('leads') ]);
});
const isLeadsFetched = ref(false)
function getStatusGroups(type) {
    isLoading.value = true;
    store.dispatch('statusGroup/get', {url: `/status-groups?groupable_type=${type}&is_visible=true`}).catch(error => {
        if(![401, 419].includes(error.response.status))  store.dispatch('notification/showErrorNotification', {message: 'Something went wrong'}, {root: true});
    }).finally(() => {
        if(isLeadsFetched.value) {
            isLoading.value = false
        }
    });
}

const statusGroups = ref([]);

watch(() => store.state.statusGroup.data, (newVal) => {
    statusGroups.value = [...newVal];
    updateStatusOptions();
}, {deep: true});
const favouritesFilters = computed(() => store.state.lead.preferences?.favourite_filters || []);
function updateStatusOptions() {
    const statusOptions = statusGroups.value.reduce((acc, statusGroup) => {
        const nestedStatuses = statusGroup.statuses.map(status => ({
            value: status.name,
            label: capitalize(status.name),
            checked: false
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
}
const total = computed(() => stats.value.reduce((sum, stat) => sum + stat.value, 0));
const leads = computed((() => store.state.lead.data))
const meta = computed((() => store.state.lead.meta))
const stats = computed((() => store.state.lead.stats))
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
        },
        {
            id: 'status',
            name: 'Status',
            options: statusGroups.value.map(status => ({
                value: status.name,
                label: capitalize(status.name),
                checked: false
            })),
        },
        {
            id: 'source',
            name: 'Source',
            options: [
                {
                    value: 'phone',
                    label: capitalize('phone'),
                    checked: false
                },
                {
                    value: 'email',
                    label: capitalize('email'),
                    checked: false
                },
                {
                    value: 'social media',
                    label: capitalize('social media'),
                    checked: false
                },
                {
                    value: 'website',
                    label: capitalize('website'),
                    checked: false
                },
                {
                    value: 'carry-in',
                    label: capitalize('carry-in'),
                    checked: false
                },
                {
                    value: 'referral',
                    label: capitalize('referral'),
                    checked: false
                },
                {
                    value: 'other',
                    label: capitalize('other'),
                    checked: false
                }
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


const columns = computed(() => {
    const storedColumns = store.state.lead.preferences?.columns || [];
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

function getLeads(){
    isLoading.value = true
    isLeadsFetched.value = false
    const selectedOptions = filters.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));

    const query = encodeURIComponent(searchText.value);
    const dateRangeString = encodeURIComponent(JSON.stringify(dateRange.value));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));

    store.dispatch('lead/getLeads', { url: `/leads?&query=${query}&count=${perPage.value}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
       if(![401, 419].includes(error.response.status))
       {
           store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
       }
    }).finally(() => {
        isLoading.value = false
        isLeadsFetched.value = true
    });
}

function leadCreated(){
    // getLeads();
    store.dispatch('lead/getStats', {url: '/leads/stats'})
}

const defaultColumns = ref([
    { id: 1, label: 'ID', key: 'uid', value:'uid', sort_on: 'uid', visible: true, sorted: 'not' },
    { id: 2, label: 'Name', key: 'customer', value:'client', sort_on: 'client.clientable.full_name', visible: true, sorted: 'not' },
    { id: 3, label: 'Status', key: 'status', value:'status', sort_on: 'status.name', visible: true, sorted: 'not' },
    { id: 4, label: 'Phone', key: 'client.clientable.phone', value: 'client.clientable.phone', sort_on: 'client.clientable.phone', visible: true, sorted: 'not' },
    { id: 5, label: 'Source', key: 'source', sort_on: 'source',value:'source', visible: true, sorted: 'not' },
    { id: 6, label: 'Employee', key: 'employee.full_name', value:'employee.full_name', sort_on: 'employee.full_name', visible: true, sorted: 'not' },
    { id: 7, label: 'Note(s)', key: 'lead_comment', value:'lead_comment', sort_on: 'lead_comment', visible: true, sorted: 'not' },
    { id: 8, label: 'Last Updated', key: 'updated_at', value:'updated_at', sort_on: 'updated_at', visible: true, sorted: 'not' },
    { id: 9, label: 'Created', key: 'created_at', value:'created_at', sort_on: 'created_at', visible: false, sorted: 'not' },
]);

const handleNavigate = (lead) => {
    openDrawer(lead)
}
const openDrawer = (lead) => {
    selectedLead.value = JSON.parse(JSON.stringify(lead));
    drawerOpen.value = true;
};
const closeDrawer = () => {
    drawerOpen.value = false;
    selectedLead.value =null
};


const handleColumnsChange = (newColumns) => {

    const payload = {
        id: null,
        table_name : 'leads',
        columns: newColumns,
        favourite_filters: favouritesFilters.value
    }
    store.dispatch('table/store', payload).then((res)=>{
     store.dispatch('notification/showSuccessNotification', { message: 'Updated successfully' }, { root: true });
     if(store.state.lead.preferences){
         store.state.lead.preferences.favourite_filters = res.data.data?.favourite_filters
         store.state.lead.preferences.columns = res.data.data?.columns
     }
    }).catch(() => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
};
const handleUpdateFiltersORDateRangeOrPerPageOrSearchText = (obj) => {
    isLoading.value = true
    isLeadsFetched.value = false
    const selectedOptions = obj.filters.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));

    const query = encodeURIComponent(obj.searchText);
    const dateRangeString = encodeURIComponent(JSON.stringify(obj.dateRange));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));

    store.dispatch('lead/getLeads', { url: `/leads?&query=${query}&count=${obj.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        isLoading.value = false
        isLeadsFetched.value = true
    });
}
function handleUpdatePage(link){
    isLoading.value = true
    isLeadsFetched.value = false
    const selectedOptions = link.filters.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));
    const query = encodeURIComponent(link.searchText);
    const dateRangeString = encodeURIComponent(JSON.stringify(link.dateRange));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
    store.dispatch('lead/getLeads', { url: link.url+ `&query=${query}&count=${link.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        isLoading.value = false
        isLeadsFetched.value = true
    });
}
function handleUpdateDateAndSearchTextAndPerPage(data){
    searchText.value = data.searchText
    dateRange.value = data.dateRange
    perPage.value = data.perPage
}
const handleUpdateStatus = (data) => {
    const payload = {...data.data, status: data.status}
    store.dispatch('lead/createLead', payload).then(() => {
        store.dispatch('notification/showSuccessNotification', { message: `Status change Successfully` }, { root: true });
        store.dispatch('lead/getStats', {url: '/leads/stats'})
    }).catch(error => {
        if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
            let errorMsg = error.response.data.message.replace('customer.', '');
            store.dispatch('notification/showErrorNotification', { message: errorMsg }, { root: true });
        }
        else{
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        }

    });
};
</script>
