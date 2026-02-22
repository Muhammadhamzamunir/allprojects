<template>
    <div class="">
        <div class="flow-root flex-grow-1">
            <div class="">
                <!-- <div class="inline-block min-w-full align-middle sm:px-6 lg:px-2">
                    <div class="py-2 flex items-center justify-end gap-x-3">
                        <div @click="openAssetDrawer"  class="flex cursor-pointer rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                            <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white text-sm font-semibold" aria-hidden="true" />
                            New Asset
                        </div>
                    </div>
                </div> -->
                <TableComponent :data="assetsData"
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
     <AssetDrawer :open="assetDrawerOpen" @close="closeAssetDrawer" :selected_asset="asset" />
</template>

<script setup>



import { PlusIcon } from '@heroicons/vue/24/outline'
import {capitalize, computed, inject, onMounted, ref, watch, reactive} from "vue";
import store from "../../../../store/index.js";
const placeholderInventoryLogo = new URL('../../../../assets/businessLogo.jpg', import.meta.url).href;
import AssetDrawer from "./AssetDrawer.vue";
import TableComponent from "../../../reuseable/TableComponent.vue";
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const current_branch = computed( () => store.state.app.current_branch)
const searchText = ref('')
onMounted(() => {
    if (setBreadcrumbs) {
        setBreadcrumbs([
            { name: 'Inventory', to: {name: 'Inventory'}, current: false },
            { name: 'Assets', to: {name: 'Assets'}, current: true },
        ]);
    }
    // getAssets()
});
const dateRange = ref([]);
const assetsData = ref([]);
const assets = computed(() => store.state.assets.data);
const isLoading = ref(false)
store.dispatch('inventory/getInventoryFilters');
watch(assets, (newVal) => {
    assetsData.value = JSON.parse(JSON.stringify(newVal));
})
const filters = ref([
    {
        id: 'branches',
        name: 'Locations',
        options: store.state.app.business_branches.map(status => ({
            value: status.id,
            label: capitalize(status.branch_name),
            checked: status.id === current_branch.value.id
        })),
    },
]);
watch(() => store.state.app.business_branches, (newVal) => {
    filters.value[0].options = newVal.map(status => ({
        value: status.id,
        label: capitalize(status.branch_name),
        checked: status.id === current_branch.value.id
    }));
})


const meta = computed((() => store.state.assets.meta))
const open = ref(true)

const perPage = ref(10);

// watch([searchText, perPage, filters], () => {
//     getAssets()
// }, { deep: true });

function getAssets(){
    isLoading.value = true
    const selectedOptions = filters.value.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));
    const search = encodeURIComponent(searchText.value);
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));

    store.dispatch('assets/getAssets', { url: `assets?query=${search}&count=${perPage.value}&filters=${filterString}` }).finally(()=>isLoading.value = false)
}

// const selectedInventory = ref([])
const assetDrawerOpen = ref(false);
const asset = ref(null);
// const selectedPeople = ref([])
// const indeterminate = computed(() => selectedInventory.value.length > 0 && selectedInventory.value.length < assets.value.length)

function openAssetDrawer(selected_asset = null) {
    asset.value = selected_asset
    assetDrawerOpen.value = true
}
function closeAssetDrawer() {
    assetDrawerOpen.value = false
    asset.value = null
}
// function getPage(link){
//     if (!link.url || link.active){
//         return;
//     }
//     const selectedOptions = filters.value.map(section => ({
//         id: section.id,
//         selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
//     }));
//     const searchText = encodeURIComponent(searchText.value);
//     const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
//
//     store.dispatch('inventory/getAssets', { url: link.url+`&query=${searchText}&count=${perPage.value}&filters=${filterString}` })
// }
//
// function getCurrentBranchInventory(item){
//     if(item && current_branch.value){
//         return item.branch_inventory.find(branch => branch.business_branch_id === current_branch.value.id);
//     }
//     return null;
// }
//
// function navigate(id){
//     // router.push({ name: 'EditInventory', params: { id: id } });
// }
// function clearAll(){
//     searchText.value = ''
//     store.dispatch('inventory/getInventoryFilters');
// }


const defaultColumns = ref([
    { id: 1, label: 'Owner', key: 'customer', value: 'client', sort_on: 'client.clientable.full_name', visible: true, sorted: 'not' },
    { id: 2, label: 'Image', key: 'image', value: 'registry', sort_on: 'registry.size', visible: true, sorted: 'not' },
    { id: 3, label: 'Name', key: 'directories', value: 'directories', sort_on: 'directories[1].name', visible: true, sorted: 'not' },
    { id: 4, label: 'Serial Number', key: 'serial_number', value: 'serial_number', sort_on: 'serial_number', visible: true, sorted: 'not' },
    { id: 5, label: 'Location', key: 'asset_location', value: 'location.name', sort_on: 'location.name', visible: true, sorted: 'not' },
    { id: 9, label: 'Last Updated', key: 'updated_at', value:'updated_at', sort_on: 'updated_at', visible: false, sorted: 'not' },
    { id: 10, label: 'Created', key: 'created_at', value:'created_at', sort_on: 'created_at', visible: false, sorted: 'not' },

]);


const favouritesFilters = computed(() => store.state.assets.preferences?.favourite_filters || []);
const columns = computed(() => {
    const storedColumns = store.state.assets.preferences?.columns || [];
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
const handleNavigate = (asset) => {
    // openAssetDrawer(asset)
}
const handleColumnsChange = (newColumns) => {
    const payload = {
        id: null,
        table_name : 'assets',
        columns: newColumns,
        favourite_filters: favouritesFilters.value
    }
    store.dispatch('table/store', payload).then((res)=>{
        store.dispatch('notification/showSuccessNotification', { message: 'Updated successfully' }, { root: true });
        if(store.state.assets.preferences){
            store.state.assets.preferences.favourite_filters = res.data.data?.favourite_filters
            store.state.assets.preferences.columns = res.data.data?.columns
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
    store.dispatch('assets/getAssets', { url: `assets?&query=${query}&count=${obj.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        console.log(error)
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
    store.dispatch('assets/getAssets', { url: link.url+ `&query=${query}&count=${link.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        isLoading.value = false
    });
}

</script>
