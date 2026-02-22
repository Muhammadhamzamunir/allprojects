<template>
    <div class="">
        <div class="flow-root flex-grow-1">
            <div class="">
                <div class="inline-block min-w-full  align-middle ">
                    <div class="py-2 flex items-center justify-end gap-x-3">
                        <div @click="openDrawer(null)" v-has-permission="'create-inventory-brands'" type="button"  class="flex cursor-pointer rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                            <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white text-sm font-semibold" aria-hidden="true" />
                            New Brand
                        </div>
                    </div>
<!--                    <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg" >-->
<!--                        <div class="border-gray-200 bg-white py-4">-->
<!--                            <div class="mx-auto flex max-w-8xl items-center justify-between px-4 sm:px-6 lg:px-6">-->
<!--                                <div class="flex gap-x-2">-->
<!--                                    <div class="relative w-80" >-->
<!--                                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">-->
<!--                                            <MagnifyingGlassIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />-->
<!--                                        </div>-->
<!--                                        <input id="search" name="search" v-model="query" class=" w-full rounded-md border-0 bg-white py-1.5 pl-10  text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="Search by Name" type="search" />-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                                <div class="hidden sm:block">-->
<!--                                    <div class="flow-root">-->
<!--                                        <PopoverGroup class="-mx-4 flex items-center divide-x divide-gray-200">-->
<!--                                            <Popover v-for="(section, sectionIdx) in filters" :key="section.name" class="relative inline-block px-4 text-left">-->
<!--                                                <PopoverButton class="group inline-flex justify-center text-sm font-medium text-gray-700 hover:text-gray-900">-->
<!--                                                    <FunnelIconSolid v-if="section.options.filter(option => option.checked).length > 0" class="mr-2 h-5 w-5 flex-none text-gray-400 group-hover:text-gray-500" aria-hidden="true" />-->
<!--                                                    <FunnelIconOutline v-else class="mr-2 h-5 w-5 flex-none text-gray-400 group-hover:text-gray-500" aria-hidden="true" />-->
<!--                                                    <span>{{ section.name }}</span>-->
<!--                                                    <span v-if="section.options.filter(option => option.checked).length > 0" class="ml-1.5 rounded bg-gray-200 px-1.5 py-0.5 text-xs font-semibold tabular-nums text-gray-700">{{ section.options.filter(option => option.checked).length }}</span>-->
<!--                                                    <ChevronDownIcon class="-mr-1 ml-1 h-5 w-5 flex-shrink-0 text-gray-400 group-hover:text-gray-500" aria-hidden="true" />-->
<!--                                                </PopoverButton>-->

<!--                                                <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">-->
<!--                                                    <PopoverPanel class="absolute right-0 z-10 mt-2 origin-top-right rounded-md bg-white p-4 shadow-2xl ring-1 ring-black ring-opacity-5 focus:outline-none">-->
<!--                                                        <form class="space-y-4">-->
<!--                                                            <div v-for="(option, optionIdx) in section.options" :key="option.value" class="flex items-center">-->
<!--                                                                <input :id="`filter-${section.id}-${optionIdx}`"-->
<!--                                                                       :name="`${section.id}[]`"-->
<!--                                                                       v-model="option.checked" type="checkbox"-->
<!--                                                                       class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"/>-->
<!--                                                                <label :for="`filter-${section.id}-${optionIdx}`" class="ml-3 whitespace-nowrap pr-6 text-sm font-medium text-gray-900">{{ option.label }}</label>-->
<!--                                                            </div>-->
<!--                                                        </form>-->
<!--                                                    </PopoverPanel>-->
<!--                                                </transition>-->
<!--                                            </Popover>-->
<!--                                            <Menu as="div" class="px-2 relative inline-block text-left">-->
<!--                                                <div>-->
<!--                                                    <MenuButton class="inline-flex w-full justify-center gap-x-1.5 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-gray-200 shadow-sm hover:bg-gray-50">-->
<!--                                                        <Cog8ToothIcon class="-mr-1 h-5 w-5 text-gray-400" aria-hidden="true" />-->
<!--                                                        <ChevronDownIcon class="-mr-1 h-5 w-5 text-gray-400" aria-hidden="true" />-->
<!--                                                    </MenuButton>-->
<!--                                                </div>-->

<!--                                                <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">-->
<!--                                                    <MenuItems class="absolute right-0 z-10 mt-2 w-56 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">-->
<!--                                                        <div class="py-1">-->
<!--                                                            <MenuItem v-slot="{ active }">-->
<!--                                                                <a @click="clearAll" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 cursor-pointer text-sm']">Clear all filters</a>-->
<!--                                                            </MenuItem>-->

<!--                                                        </div>-->
<!--                                                    </MenuItems>-->
<!--                                                </transition>-->
<!--                                            </Menu>-->
<!--                                        </PopoverGroup>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                        <table class="min-w-full divide-y divide-gray-300">-->
<!--                            <thead class="bg-gray-50">-->
<!--                            <tr>-->
<!--                                <th scope="col" class="min-w-[12rem] py-3.5 px-3 text-left text-sm font-semibold text-gray-900">Name</th>-->
<!--                            </tr>-->
<!--                            </thead>-->
<!--                            <tbody v-if="brands.length > 0 && !isLoading" class="divide-y divide-gray-200 bg-white">-->
<!--                            <tr v-for="item in brands" :key="item.id"  @click="openDrawer(item) " >-->
<!--                                    <td   :class="['whitespace-nowrap py-5 px-3 text-sm font-medium cursor-pointer text-gray-900']">-->
<!--                                        {{ (item.name) }}-->
<!--                                    </td>-->
<!--                            </tr>-->

<!--                            </tbody>-->
<!--                            <tfoot class="text-center">-->
<!--                            <tr v-if="brands.length > 0 && !isLoading">-->
<!--                                <th scope="row" colspan="9">-->
<!--                                    <div class="flex items-center justify-between bg-white px-4 py-3 sm:px-6">-->
<!--                                        <div class="flex flex-1 justify-between sm:hidden">-->
<!--                                            <a href="#" class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Previous</a>-->
<!--                                            <a href="#" class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Next</a>-->
<!--                                        </div>-->
<!--                                        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">-->
<!--                                            <div>-->
<!--                                                <p class="text-sm text-gray-700">-->
<!--                                                    Showing-->
<!--                                                    {{ ' ' }}-->
<!--                                                    <span class="font-medium">{{ meta?.from }}</span>-->
<!--                                                    {{ ' ' }}-->
<!--                                                    to-->
<!--                                                    {{ ' ' }}-->
<!--                                                    <span class="font-medium">{{ meta?.to }}</span>-->
<!--                                                    {{ ' ' }}-->
<!--                                                    of-->
<!--                                                    {{ ' ' }}-->
<!--                                                    <span class="font-medium">{{ meta?.total }}</span>-->
<!--                                                    {{ ' ' }}-->
<!--                                                    results-->
<!--                                                </p>-->
<!--                                            </div>-->
<!--                                            <div class="flex items-center gap-x-4">-->
<!--                                                <div class="flex items-center">-->
<!--                                                    <label class="whitespace-nowrap pr-2 text-sm font-medium text-gray-700">Per Page</label>-->
<!--                                                    <select name="perPage" v-model="perPage" class="block  rounded-md border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6" style="padding-right: 2.0rem">-->
<!--                                                        <option value="10">10</option>-->
<!--                                                        <option value="25">25</option>-->
<!--                                                        <option value="50">50</option>-->
<!--                                                        <option value="100">100</option>-->
<!--                                                    </select>-->
<!--                                                </div>-->
<!--                                                <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">-->
<!--                                                    <template v-for="(link, index) of meta?.links">-->
<!--                                                        <a v-if="link.label.toLowerCase().includes('previous')" @click="getPage(link)" class="cursor-pointer relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">-->
<!--                                                            <span class="sr-only">Previous</span>-->
<!--                                                            <ChevronLeftIcon class="h-5 w-5" aria-hidden="true" />-->
<!--                                                        </a>-->
<!--                                                        <a v-else-if="link.label.toLowerCase().includes('next')" @click="getPage(link)" class="cursor-pointer relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">-->
<!--                                                            <span class="sr-only">Next</span>-->
<!--                                                            <ChevronRightIcon class="h-5 w-5" aria-hidden="true" />-->
<!--                                                        </a>-->
<!--                                                        <a v-else-->
<!--                                                           :disabled="!link.url"-->
<!--                                                           v-html="link.label"-->
<!--                                                           href="#"-->
<!--                                                           @click="getPage(link)"-->
<!--                                                           :class="[ link.active ? 'relative cursor-pointer z-10 inline-flex items-center bg-indigo-600 px-4 py-2 text-sm font-semibold text-white focus:z-20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600'-->
<!--                                                        : 'relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0']">-->
<!--                                                        </a>-->
<!--                                                    </template>-->
<!--                                                </nav>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                </th>-->
<!--                            </tr>-->
<!--                            </tfoot>-->
<!--                        </table>-->
<!--                        <div v-if="brands.length === 0 && !isLoading" class="text-center py-14">-->
<!--                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">-->
<!--                                <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />-->
<!--                            </svg>-->
<!--                            <h3 class="mt-2 text-sm font-semibold text-gray-900">No results found</h3>-->
<!--                            <p class="mt-1 text-sm text-gray-500">We couldn't find anything. Please try again.</p>-->
<!--                            <div class="mt-6">-->
<!--                                <div type="button" @click="openDrawer(null)" class="inline-flex cursor-pointer items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">-->
<!--                                    <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5" aria-hidden="true" />-->
<!--                                    New Brand-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                        <div v-if="isLoading" class="py-6 w-full flex justify-center items-center flex-col min-h-64">-->
<!--                            <Loader :isLoading="isLoading" />-->
<!--                        </div>-->
<!--                    </div>-->
                    <TableComponent :data="brands"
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
    </div>
<BrandDrawer :open="brandDrawerOpen" @close="closeDrawer" @brandCreated="brandCreated"  :brandData="selectedBrand"/>
</template>

<script setup>
import BrandDrawer from "./BrandDrawer.vue";


import { PlusIcon } from '@heroicons/vue/24/outline'
import { computed, inject, onMounted, ref, watch,reactive} from "vue";
import store from "../../../../store/index.js";
import TableComponent from "../../../reuseable/TableComponent.vue";
const checkPermission = inject('checkPermission')
const isLoading  = ref(false);
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const brandDrawerOpen = ref(false);
const selectedBrand = ref(null);
const openDrawer = (brand) => {
    brandDrawerOpen.value = true
    selectedBrand.value = brand
};
const closeDrawer = () => {
    brandDrawerOpen.value = false
    selectedBrand.value = null
};

onMounted(() => {
    if (setBreadcrumbs) {
        setBreadcrumbs([
            { name: 'Inventory', to: {name: 'Inventory'}, current: false },
            { name: 'Brands', to: {name: 'Brands'}, current: true },
        ]);
    }
    getBrands()
});
function brandCreated(){
    getBrands()
}
const brands = computed(() => store.state.brand.data);
const filters = ref([]);
const meta = computed((() => store.state.brand.meta))
const open = ref(true)
const query = ref('')
const perPage = ref(10);
let typingTimer;
const typingDelay = 500;
watch([query, perPage, filters], () => {
    clearTimeout(typingTimer);
    typingTimer = setTimeout(() => {
        getBrands()
    }, typingDelay);
}, { deep: true });

watch([perPage, filters], () => {
    getBrands()
}, { deep: true });

function getBrands(){
    isLoading.value = true
    const selectedOptions = filters.value?.map(section => ({
        id: section.id,
        selected: section.options?.filter(opt => opt.checked).map(opt => opt.value)
    }));
    const searchText = encodeURIComponent(query.value);
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));

    store.dispatch('brand/getBrands', { url: `/brands?query=${searchText}&count=${perPage.value}&filters=${filterString}` }).finally(() => isLoading.value = false)
}

function getPage(link){
    isLoading.value = true
    if (!link.url || link.active){
        return;
    }
    const selectedOptions = filters.value?.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));
    const searchText = encodeURIComponent(query.value);
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
    store.dispatch('brand/getBrands', { url: link.url + `query=${searchText}&count=${perPage.value}&filters=${filterString}` }).finally(() => isLoading.value = false)
}

function clearAll(){
    query.value = ''
    store.dispatch('brand/getBrands');
}

const defaultColumns = ref([
    { id: 1, label: 'Name', key: 'name', sort_on: 'name', visible: true, sorted: 'not' },
    { id: 2, label: 'Last Updated', key: 'updated_at', sort_on: 'updated_at', visible: false, sorted: 'not' },
    { id: 3, label: 'Created', key: 'created_at', sort_on: 'created_at', visible: false, sorted: 'not' },
]);
const favouritesFilters = computed(() => store.state.brand.preferences?.favourite_filters || []);
const columns = computed(() => {
    const storedColumns = store.state.brand.preferences?.columns || [];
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
const handleNavigate = (brand) => {
    openDrawer(brand)
}
const handleColumnsChange = (newColumns) => {
    const payload = {
        id: null,
        table_name : 'brands',
        columns: newColumns,
        favourite_filters: favouritesFilters.value
    }
    store.dispatch('table/store', payload).then((res)=>{
        store.dispatch('notification/showSuccessNotification', { message: 'Updated successfully' }, { root: true });
        if(store.state.brand.preferences){
            store.state.brand.preferences.favourite_filters = res.data.data?.favourite_filters
            store.state.brand.preferences.columns = res.data.data?.columns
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
    store.dispatch('brand/getBrands', { url: `/brands?&query=${query}&count=${obj.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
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
    store.dispatch('brand/getBrands', { url: link.url+ `&query=${query}&count=${link.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        isLoading.value = false
    });
}
</script>
