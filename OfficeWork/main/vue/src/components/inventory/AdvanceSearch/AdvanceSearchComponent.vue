<template>
    <TransitionRoot :show="showAdvance" as="template"appear>
        <Dialog class="relative z-50" @close="closeDialog" >
            <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0" enter-to="opacity-100" leave="ease-in duration-200" leave-from="opacity-100" leave-to="opacity-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-25 transition-opacity" />
            </TransitionChild>

            <div class="fixed inset-0 z-50 w-screen overflow-y-auto p-4 sm:p-6 md:p-12">
                <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0 scale-95" enter-to="opacity-100 scale-100" leave="ease-in duration-200" leave-from="opacity-100 scale-100" leave-to="opacity-0 scale-95">
                    <DialogPanel class="mx-auto max-w-max  w-full min-h-[700px] transform overflow-hidden rounded-2xl bg-white shadow-2xl ring-1 ring-black ring-opacity-5 transition-all">
                       <div class="flex justify-end py-3 px-6">
                        <button
                                    type="button"
                                    class=" rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                    @click="closeDialog"
                                >
                                    <span class="sr-only">Close</span>
                                    <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                </button>   
                       </div>
                        <Combobox  v-model="selectedInventory" @update:modelValue="onSelect">
                                <div class="flex items-start  flex-nowrap min-h-[650px] justify-between mb-6 px-6">
                                    <div v-if="categories.length > 0" class="min-w-64 pt-10  overflow-y-scroll overflow-x-hidden   h-[650px] w-full flex-1 ">
                                        <div class="px-3 py-3.5 text-left text-sm font-semibold  text-gray-900 mb-2" >Categories</div>
                                        <div v-for="category in categories" :key="category.id" class="flex gap-3 min-w-full px-2 ">
                                            <CategoryChild :category="category"  :selectedIds="selectedCategories" @updateSelected="updateselectedCategories" />
                                        </div>
                                    </div>
                                    <div class="overflow-visible pt-3 py-10 z-0 relative md:min-w-[1000px] md:max-w-[1000px] xl:min-w-[1200px] xl:max-w-[1200px] min-h-[90vh]">
                                        <TableComponent :data="inventories"
                                                        :is_side_checkbox="true"
                                                        :bulk_action_menus="['Select All']"
                                                        :is_advance_search="true"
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
                                                        @selectedItems="onSelectAll"
                                        />
                                    </div>
                                </div>
                            </Combobox>

                    </DialogPanel>
                </TransitionChild>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

<script setup>
import {computed, ref, watch, reactive} from 'vue'
import store from "../../../store/index.js";
import CategoryChild from "./CategoryChild.vue";
import {XMarkIcon} from '@heroicons/vue/24/outline';
import {
    Combobox,
    Dialog,
    DialogPanel,
    TransitionChild,
    TransitionRoot,
} from '@headlessui/vue'
import TableComponent from "../../reuseable/TableComponent.vue";
const selectedCategories = ref([]);
const updateselectedCategories = (ids) => {
    selectedCategories.value = ids;
};
const inventories = computed(() => store.state.inventory.data);
const meta = computed((() => store.state.inventory.meta))
const categories = computed(() => store.state.inventory.categories);
const filters = computed(() =>  store.state.inventory.filters );
const currentBranch = computed(() =>  store.state.branch );

const props = defineProps({
    showAdvance: Boolean
})
const isLoading = ref(false)
const open = ref(true)
const query = ref('')
const searchText = ref('')
const dateRange = ref([])
const groups = computed(() =>
    inventories.value.reduce((groups, item) => {
        return { ...groups, [item.category]: [...(groups[item.category] || []), item] }
    }, {})
)

watch(selectedCategories, () => {
    searchInventoryPage()
})

const emit = defineEmits(['update:showAdvance', 'selectInventory'])
watch(()=>props.showAdvance, async(newVal,oldVal) => {
    if(newVal){
        store.dispatch('inventory/getInventoryFilters');
        getInventoryCategories();
        searchInventoryPage()
    }

});
const closeDialog = () => {
    emit('update:showAdvance', false)
    selectedCategories.value = [];
    selectedPeople.value = [];
}
let typingTimer;
const typingDelay = 500;

const perPage = ref(10)
function searchInventoryPage(){
    isLoading.value = true
    const selectedOptions = filters.value.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));
    const searchText = encodeURIComponent(query.value);
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
    const selectedCategoriesString = encodeURIComponent(JSON.stringify(selectedCategories.value));

    store.dispatch('inventory/searchInventoryPage', { url: `/search/inventory?categories=${selectedCategoriesString}&count=${perPage.value}&query=${searchText}&filters=${filterString}` }).finally(()=>isLoading.value = false)
}

const selectedInventory = ref([])

function onSelect(item) {
    selectedInventory.value.push(item);
    emit('selectInventory', selectedInventory.value)
    closeDialog();
    selectedInventory.value = [];
}

const statusClass = (status)  => {
    if (status === 'in stock') {
        return "bg-green-50 text-green-700 ring-green-600/20";
    } else if (status === 'out of stock') {
        return "bg-red-50 text-red-700 ring-red-600/20";
    } else if (status === 'low stock') {
        return "bg-yellow-50 text-yellow-700 ring-yellow-600/20";
    } else {
        return "bg-gray-50 text-gray-700 ring-gray-600/20";
    }
}

const selectedPeople = ref([])
const indeterminate = computed(() => selectedInventory.value.length > 0 && selectedInventory.value.length < inventories.value.length)
function getInventoryCategories(){
    store.dispatch('inventory/getInventoryCategories');
}
function onSelectAll(items) {

    // inventories.value.forEach(item => {
    //     if (selectedPeople.value.includes(item.id) && !selectedInventory.value.some(i => i.id === item.id)) {
    //         selectedInventory.value.push(item);
    //     }
    // });

    emit('selectInventory', items)
    closeDialog();
    // selectedInventory.value = [];

}

const current_branch = computed( () => store.state.app.current_branch)

const defaultColumns = ref([
    { id: 1, label: 'Image', key: 'image', value: 'image', sort_on: 'image.size', visible: true, sorted: 'not' },
    { id: 2, label: 'Name', key: 'inventory_name', value: ' ', sort_on: 'name', visible: true, sorted: 'not' },
    { id: 3, label: 'Category', key: 'category_text', value: 'category_text', sort_on: 'category_text', visible: true, sorted: 'not' },
    { id: 4, label: 'Type', key: 'type', value: 'type', sort_on: 'type', visible: true, sorted: 'not' },
    // { id: 5, label: 'Status', key: 'inventory_badge_status', value: 'inventory_badge_status', sort_on: 'status', visible: true, sorted: 'not' },
    { id: 6, label: 'In Stock', key: 'inventory_in_stock', value: 'inventory_in_stock', sort_on: 'in_stock_quantity', visible: true, sorted: 'not' },
    { id: 7, label: 'In Order', key: 'inventory_in_order', value: 'inventory_in_order', sort_on: 'in_order_quantity', visible: true, sorted: 'not' },
    { id: 8, label: 'Price', key: 'inventory_price', value: 'inventory_price', sort_on: 'inventory_item[0].price', visible: true, sorted: 'not' },
    { id: 9, label: 'Condition', key: 'condition', value: 'condition', sort_on: 'condition', visible: false, sorted: 'not' },
    { id: 10, label: 'Last Updated', key: 'updated_at', value:'updated_at', sort_on: 'updated_at', visible: false, sorted: 'not' },
    { id: 11, label: 'Created', key: 'created_at', value:'created_at', sort_on: 'created_at', visible: true, sorted: 'not' },

]);


const favouritesFilters = computed(() => store.state.inventory.preferences?.favourite_filters || []);
const columns = computed(() => {
    const storedColumns = store.state.inventory.preferences?.columns || [];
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
const handleNavigate = (inventory) => {
    emit('selectInventory', [inventory])
    closeDialog();
}
const handleColumnsChange = (newColumns) => {
    const payload = {
        id: null,
        table_name : 'inventory',
        columns: newColumns,
        favourite_filters: favouritesFilters.value
    }
    store.dispatch('table/store', payload).then((res)=>{
        store.dispatch('notification/showSuccessNotification', { message: 'Updated successfully' }, { root: true });
        if(store.state.inventory.preferences){
            store.state.inventory.preferences.favourite_filters = res.data.data?.favourite_filters
            store.state.inventory.preferences.columns = res.data.data?.columns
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
    store.dispatch('inventory/searchInventoryPage', { url: `/search/inventory?&query=${query}&count=${obj.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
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
    store.dispatch('inventory/searchInventoryPage', { url: link.url+ `&query=${query}&count=${link.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        isLoading.value = false
    });
}
</script>
