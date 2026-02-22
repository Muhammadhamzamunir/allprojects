<template>
    <div class="flow-root">
            <TableComponent :data="history"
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
</template>

<script setup>





import store from "../../store/index.js";
import {capitalize, computed, inject, onMounted, reactive, ref, watch} from "vue";
import {useRoute} from "vue-router";
import TableComponent from "../reuseable/TableComponent.vue";
const id = useRoute().params.id;

const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const isLoading = ref(false);
onMounted(() => {
    setBreadcrumbs([
        {name: 'Register', to: {name: 'RegisterHistory', params: {id: id} }, current: false},
        {name: 'History', to: {name: 'RegisterHistory', params: {id: id} }, current: true}
    ]);
});
const register = computed(() => store.state.app.register)


const searchText = ref('');
const dateRange = ref([]);
const perPage = ref(10);
const statuses = {
    Paid: 'text-green-700 bg-green-50 ring-green-600/20',
    Withdraw: 'text-gray-600 bg-gray-50 ring-gray-500/10',
    Overdue: 'text-red-700 bg-red-50 ring-red-600/10',
}
const users = computed(() => store.state.users.data);
watch(users, (newVal, oldVal) => {
    filters[0].options = newVal.map(user => ({
        value: user.id,
        label: capitalize(user.full_name),
        checked: false
    }));
})
const filters = reactive(
    [
        {
            id: 'user',
            name: 'Employee',
            options: users.value.map(user => ({
                value: user.id,
                label: capitalize(user.full_name),
                checked: false
            })),
        },

        {
            id: 'type',
            name: 'Action',
            options:[
                {
                    value: 'charge',
                    label: 'Charge',
                    checked: false
                },
                {
                    value: 'payin',
                    label: 'Pay In',
                    checked: false
                },
                {
                    value: "payout",
                    label: 'Payout',
                    checked: false
                },
                {
                    value: "open",
                    label: 'Open',
                    checked: false
                },
                {
                    value: "closed",
                    label: 'Closed',
                    checked: false
                }
            ]
        }
    ]
);
const statusGroups = ref([]);
// watch([searchText, dateRange, perPage, filters], () => {
//     getRegisterHistory()
// }, { deep: true });
const history = ref([]);
onMounted(() => {
        getRegisterHistory(id)
})
watch(register, (newVal) => {
    getRegisterHistory(newVal.id ? newVal.id  : newVal)
})
function getRegisterHistory(id){
    isLoading.value = true
    const selectedOptions = filters.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));

    const query = encodeURIComponent(searchText.value);
    const dateRangeString = encodeURIComponent(JSON.stringify(dateRange.value));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
    store.dispatch('transactionRegister/getHistory', {url:'/history/registers/'+id+'?query='+query+'&count='+perPage.value+'&date_range='+dateRangeString+'&filters='+filterString, id:id}).finally(()=> isLoading.value = false)

}

watch(()=>store.state.transactionRegister.history,(newVal, oldVal) => {
    history.value=newVal
})

const history_links = computed((() => store.state.transactionRegister.history_links))
const meta = computed((() => store.state.transactionRegister.history_meta))

function getPage(link){
    console.log(link)
    if (!link.url || link.active){
        return;
    }
    const selectedOptions = filters.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));

    const query = encodeURIComponent(searchText.value);
    const dateRangeString = encodeURIComponent(JSON.stringify(dateRange.value));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));

    store.dispatch('transactionRegister/getHistory', {url:link.url+'?query='+query+'&count='+perPage.value+'&date_range='+dateRangeString+'&filters='+filterString, id:id})

}

const defaultColumns = ref([
    { id: 1, label: 'Created', key: 'created_at', value: 'created_at', sort_on: 'created_at', visible: true, sorted: 'not' },
    { id: 2, label: 'Employee', key: 'employee', value: 'employee', sort_on: 'employee.full_name', visible: true, sorted: 'not' },
    { id: 3, label: 'Reference', key: 'reference_no', value: 'note.reference', sort_on: 'note.reference', visible: true, sorted: 'not' },
    { id: 4, label: 'Description', key: 'note.description', value: 'note.description', sort_on: 'note.description', visible: true, sorted: 'not' },
    { id: 5, label: 'Action', key: 'register_action', value: 'action', sort_on: 'action', visible: true, sorted: 'not' },
    { id: 6, label: 'Amount', key: 'total_amount', value: 'total_amount', sort_on: 'total_amount', visible: true, sorted: 'not' },
]);


const favouritesFilters = computed(() => store.state.transactionRegister.preferences?.favourite_filters || []);
const columns = computed(() => {
    const storedColumns = store.state.transactionRegister.preferences?.columns || [];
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
        table_name : 'register_history',
        columns: newColumns,
        favourite_filters: favouritesFilters.value
    }
    store.dispatch('table/store', payload).then((res)=>{
        store.dispatch('notification/showSuccessNotification', { message: 'Updated successfully' }, { root: true });
        if(store.state.transactionRegister.preferences){
            store.state.transactionRegister.preferences.favourite_filters = res.data.data?.favourite_filters
            store.state.transactionRegister.preferences.columns = res.data.data?.columns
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
    store.dispatch('transactionRegister/getHistory', { url: `/history/registers/${id}?&query=${query}&count=${obj.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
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
    store.dispatch('transactionRegister/getHistory', { url: link.url+ `&query=${query}&count=${link.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        isLoading.value = false
    });
}
</script>
