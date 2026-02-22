
<template>
    <div id="inventoryView" ref="componentRef">
        <div class="pb-5 sm:flex sm:items-center sm:justify-between">
            <div class="mt-3 sm:mt-0 w-full">
                <label for="desktop-search" class="sr-only">Search</label>
                <div class="relative">
                    <div class="flex rounded-md shadow-sm">
                        <div class="relative flex-grow">
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <MagnifyingGlassIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                </div>
                                <input
                                    v-model="query"
                                    @click="showDropdown = true"
                                    class=" w-full rounded-none rounded-l-md border-0 py-1.5 pl-10 text-sm leading-6 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:block"
                                    placeholder="Scan or Search Items..."
                                    autocomplete="off"
                                />
                                <button
                                    type="button"
                                    @click="toggleDropdown"
                                    class="absolute inset-y-0 right-0 flex items-center rounded-r-md px-2 focus:outline-none"
                                >
                                    <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                </button>

                                <div v-if="showDropdown" ref="dropdownRef" @scroll="handlePaginatedScroll" class="absolute z-10 mt-1 max-h-72 min-h-44 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                    <div v-if="!show_only_products && !show_only_services"  class="px-4 py-2.5 text-xs flex items-center justify-between border-b border-gray-300 sticky -mt-1 -top-1 bg-white z-10">
                                        <div class="flex items-center justify-left">
                                            <span @click="updateFilter('all', $event)" :class="filterClass('all')">All</span>
                                            <span @click="updateFilter('product', $event)" :class="filterClass('product')">Products</span>
                                            <span @click="updateFilter('service', $event)" :class="filterClass('service')">Services</span>
                                        </div>
                                        <div v-if="add_miscellaneous" class="flex items-center justify-end  text-sm divide-x gap-x-3 divide-gray-300">
                                            <a @click="openAddInventoryDrawer" class="text-sm cursor-pointer font-semibold leading-6 text-indigo-600 hover:text-indigo-500" >+ Miscellaneous Add-ons</a>
<!--                                            <a href="#" class="pl-2 text-sm cursor-pointer font-semibold leading-6 text-indigo-600 hover:text-indigo-500" >+ Add Service</a>-->
                                        </div>
                                    </div>

                                    <ul v-if="filteredInventory.length > 0 && !isLoading" class="divide-y divide-gray-300">
                                        <li>
                                            <ul class="mt-2 text-sm text-gray-800">
                                                <li v-for="(item,key) in filteredInventory" :key="item.id"
                                                    @click="selectItem(item)"
                                                    :class="['relative cursor-pointer select-none py-2 pl-3 pr-9', { 'bg-indigo-600 text-white': isHovered(item) }]"
                                                    @mouseover="hoveredItem = item"
                                                    @mouseleave="hoveredItem = null"
                                                >
                                                    <div class="flex items-center" v-if="item.type === 'service'">
                                                        <div class="p-2">
                                                            <WrenchIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" aria-hidden="true" />
                                                        </div>
                                                        <div>
                                                            <div class="flex items-center gap-2">
                                                                <span class="truncate">
                                                                    {{ item.name }}
                                                                </span>
                                                                <ShieldCheckIcon v-if="item.is_warranty_enabled && item.warranty" v-tooltip="item.warranty.value + ' ' +(item.warranty.type)" class="h-5 w-5"/>
                                                            </div>
                                                            <span :class="['truncate text-xs']">
                                                            </span>
                                                            <span class="truncate absolute inset-y-0 right-0 flex items-center pr-10">
                                                                {{ $formatAmount(getCurrentBranchInventory(item.inventory_item[0])?.pricing_groups?.find((i)=>i.default)?.price || 0) }}
                                                            </span>
                                                            <span class="absolute inset-y-0 right-0 flex items-center pr-4">
                                                                <CheckIcon class="h-5 w-5 text-white" aria-hidden="true" />
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center" v-else>
                                                        <div class="">
                                                            <img :src="item.image?.content ?? placeholderInventoryLogo" alt="Image" class="h-10 w-10 flex-none rounded ring-1 p-0.5 mr-2 shadow ring-gray-50 object-contain" :class="[item.image?.content?'p-0 object-cover':'']" />
                                                        </div>
                                                        <div>
                                                            <div class="flex items-center">
                                                                <span class="flex  items-start gap-2 justify-start">
                                                                    <span class="">
                                                                    {{ item.name }}
                                                                    </span>
                                                                    <span class="flex items-center gap-1 flex-nowrap">
                                                                         <span v-if="item.serialized" class="inline-flex items-center rounded-md bg-gray-50 px-2 text-xs font-medium text-gray-900 ring-1 ring-inset ring-gray-500/10">SN</span>
                                                                        <ShieldCheckIcon v-if="item.is_warranty_enabled && item.warranty" v-tooltip="item.warranty.value + ' ' +(item.warranty.type)" class="h-5 w-5"/>
                                                                    </span>
                                                                </span>
                                                                <span v-if="!$equal(item.inventory_type, 'matrix')" :class="['ml-2 inline-block h-2 w-2 flex-shrink-0 rounded-full', getStatusClass(item)]" aria-hidden="true"></span>
                                                                <span class="ml-1 text-xs " v-if="!$equal(item.inventory_type, 'matrix')">{{getCurrentBranchInventory(item.inventory_item[0])?.in_stock_quantity ?? 0}} {{ item?.inventory_unit?.name }}</span>
                                                            </div>
                                                            <span :class="['truncate text-xs']">
                                                                {{ item.inventory_type === 'matrix' ? '' : item.inventory_item[0].sku ? 'SKU: ' + item.inventory_item[0].sku : '' }}
                                                            </span>
                                                            <span class="truncate absolute inset-y-0 right-0 flex items-center pr-10">
                                                                {{ item.inventory_type === 'matrix' ? 'Variants' : $formatAmount(getCurrentBranchInventory(item.inventory_item[0])?.pricing_groups?.find((i)=>i.default)?.price || 0) }}
                                                            </span>
                                                            <span class="absolute inset-y-0 right-0 flex items-center pr-4">
                                                                <CheckIcon class="h-5 w-5 text-white" aria-hidden="true" />
                                                            </span>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                    <div v-if="isLoading || isAPIInProgress" class="py-6 w-full flex justify-center items-center flex-col " :class="[isAPIInProgress ? '' : 'min-h-48']">
                                        <Loader  :isLoading="true" />
                                    </div>
                                    <div v-if="filteredInventory.length === 0 && !isLoading && !isAPIInProgress" class="py-6 w-full flex justify-center items-center flex-col">
                                        <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                                        <p class="mt-4 font-semibold text-gray-900">No results found</p>
                                        <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button
                            type="button"
                            @click="showAdvance = !showAdvance"
                            class="relative -ml-px inline-flex items-center gap-x-1.5 rounded-r-md px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                            data-collapse-target="collapse-1"
                        >
                            <BarsArrowUpIcon v-if="showAdvance" class="-ml-0.5 h-5 w-5 text-gray-400" aria-hidden="true" />
                            <BarsArrowDownIcon v-if="!showAdvance" class="-ml-0.5 h-5 w-5 text-gray-400" aria-hidden="true" />
                            Advance
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <AddInventoryDrawer :open="addInventoryDrawerOpen" @close="closeAddInventoryDrawer" @createdInventory="createdInventory"/>
        <advance-search-component  :show-advance="showAdvance" @update:showAdvance="showAdvance = $event" @selectInventory="selectInventory"></advance-search-component>
        <inventory-quickview :open="showQuickview" :inventory="selectedQuickviewInventory" @applyInventoryItem="applyInventoryItem" @close="closeQuickView"></inventory-quickview>
    </div>
</template>

<script setup>
import {ref, computed, watch, onMounted, onBeforeUnmount, onUnmounted, toRaw} from 'vue'
import { useStore } from 'vuex';
import AddInventoryDrawer from './AddInventoryDrawer.vue'
import {
    BarsArrowUpIcon,
    BarsArrowDownIcon,
    MagnifyingGlassIcon,
    CheckIcon,
    ChevronUpDownIcon,
    NoSymbolIcon,
    WrenchIcon,ShieldCheckIcon
} from '@heroicons/vue/24/outline/index.js'

import AdvanceSearchComponent from "../inventory/AdvanceSearch/AdvanceSearchComponent.vue";
import InventoryQuickview from "./InventoryQuickview.vue";
const placeholderInventoryLogo = new URL('../../assets/businessLogo.jpg', import.meta.url).href;
const store = useStore();
const inventories = computed(() => store.state.inventory.data);
const props = defineProps(['show_only_products', 'add_miscellaneous', 'show_only_services'])
const emit = defineEmits(['selectItem'])
const showAdvance = ref(false)
const showQuickview = ref(false)
const addInventoryDrawerOpen = ref(false);
const query = ref('')
const selectedInventory = ref(null)
const selectedQuickviewInventory = ref(null)
import Loader from "./Loader.vue";
const current_branch = computed(() => store.state.app.current_branch)
const showDropdown = ref(false);
const hoveredItem = ref(null);
const currentFilter = ref('all');
const dropdownRef = ref(null);
const scrollRef = ref(null);
const isAPIInProgress = ref(false);
const selectItem = (item) => {
    selectedInventory.value = item;
    if (item.inventory_type === 'matrix') {
        selectedQuickviewInventory.value = item;
        showQuickview.value = true;

    } else {
        emit('selectItem', item);
        showDropdown.value = false;
        selectedInventory.value = null;
    }
    query.value = '';
};
const dontCallAPIOnMount = ref(false);
onMounted(()=>{
    if(props.show_only_products){
        currentFilter.value = 'product'
        dontCallAPIOnMount.value = true
    }else if(props.show_only_services){
        currentFilter.value = 'service'
        dontCallAPIOnMount.value = true
    }
})
onUnmounted(()=>{
    dontCallAPIOnMount.value = false
})
const closeQuickView = () => {
    showQuickview.value = false;
}
const closeAddInventoryDrawer = () => {
    addInventoryDrawerOpen.value = false;
}
const openAddInventoryDrawer = () => {
    showDropdown.value = false
    addInventoryDrawerOpen.value = true;
}

const applyInventoryItem = (item) => {
    showDropdown.value = false;
    emit('selectItem', [item])
    showQuickview.value = false;
    selectedInventory.value = null;
}

const filteredInventory = computed(() => {
    return inventories.value.filter(inventory => {
        const inventoryItemMatches = inventory.inventory_item?.some(item =>
            (item.sku && typeof item.sku === 'string' && item.sku.toLowerCase().includes(query.value.toLowerCase())) ||
            (item.upc && typeof item.upc === 'string' && item.upc.toLowerCase().includes(query.value.toLowerCase()))
        );

        return (
            inventory.name.toLowerCase().includes(query.value.toLowerCase()) ||
            inventoryItemMatches
        ) && (currentFilter.value === props.show_only_products ? 'product' : props.show_only_services ? 'service' : 'all' || inventory.type === currentFilter.value);
    });
});



const updateFilter = (newFilter, event) => {
    event.stopPropagation();
    currentFilter.value = newFilter;
};

const toggleDropdown = () => {
    showDropdown.value = !showDropdown.value;
};

const isLoading = ref(false);
watch([showDropdown, currentFilter], ([newDropdown, newFilter]) => {
    if(dontCallAPIOnMount.value){
      dontCallAPIOnMount.value = false;
    }else if (newDropdown && (newFilter === 'product' || newFilter === 'service' || newFilter === 'all')) {
        getInventory();
    }
}, { immediate: false });
const buildFilterString = () => {
    const filters = [{
        id: "types",
        name: "Types",
        options: [
            {
                value: "product",
                label: "Product",
                checked: currentFilter.value === 'product'
            },
            {
                value: "service",
                label: "Service",
                checked: currentFilter.value === 'service'
            }
        ]
    }];

    const selectedOptions = filters.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));

    return encodeURIComponent(JSON.stringify(selectedOptions));
};
watch(query, (newVal, oldVal) => {
    const trimmed = newVal.trim();
    if (trimmed !== '') {
        getInventory()
    } else if (oldVal.trim() !== '') {
        getInventory()
    }

})
function getInventory(){
    isLoading.value = true
    const filterString = buildFilterString();
     store.dispatch('inventory/searchInventoryPage' ,{url :`/search/inventory?paginate_type=cursor&filters=${filterString}&query=${query.value}`}).finally(() => {
         isLoading.value = false
     });
}
const meta = computed(() => store.state.inventory.meta)
function handlePaginatedScroll(){
    const el = dropdownRef.value
    let pagination =  meta.value
    if (el) {
        const scrollBottom = el.scrollTop + el.clientHeight
        const scrollHeight = el.scrollHeight

        const buffer = 20

        if (scrollHeight - scrollBottom <= buffer) {
            if(pagination.next_cursor && !isAPIInProgress.value){
                isAPIInProgress.value = true
                const filterString = buildFilterString();
                store.dispatch('inventory/searchInventoryWithCursor' ,{url :`/search/inventory?paginate_type=cursor&filters=${filterString}&cursor=${pagination.next_cursor}&query=${query.value}`}).finally(() => {
                    isAPIInProgress.value = false;
                    scrollUpSlightly(dropdownRef.value)
                });
            }

        }
    }
}
function scrollUpSlightly(el, offset = 55) {
    if (el && el.scrollTop > offset) {
        el.scrollTop -= offset;
    }
}
const filterClass = (filter) => {
    return [
        currentFilter.value === filter ? 'bg-indigo-600 text-white' : 'bg-gray-50 text-gray-900',
        'inline-flex cursor-pointer items-center mx-1 rounded-md px-4 py-1 text-xs font-medium ring-1 ring-inset ring-gray-500/10'
    ].join(' ');
};

const isHovered = (item) => {
    return hoveredItem.value && hoveredItem.value.id === item.id;
};

const getStatusClass = (inventory) => {
    const status = getCurrentBranchInventory(inventory.inventory_item[0])?.status;
    return [
        'inline-block h-2 w-2 flex-shrink-0 rounded-full',
        status === 'in stock' ? 'bg-green-600' : (status === 'out of stock' ? 'bg-red-600' : 'bg-yellow-600')
    ].join(' ');
};

function getCurrentBranchInventory(item) {
    return item.branch_inventory;
}

const componentRef = ref(null);

const handleClickOutside = (event) => {
    const componentEl = componentRef.value;
    const dropdownEl = dropdownRef.value;

    if (
        componentEl &&
        !componentEl.contains(event.target) &&
        dropdownEl &&
        !dropdownEl.contains(event.target)
    ) {
        showDropdown.value = false;
        currentFilter.value = props.show_only_products ? 'product' : props.show_only_services ? 'service' : 'all';
        query.value = '';
    }
};

const selectInventory = (payload) => {
    payload.forEach(item => {
            emit('selectItem', toRaw(item));
        });
}

onMounted(() => {
    document.addEventListener('mousedown', handleClickOutside);
});
onBeforeUnmount(() => {
    document.removeEventListener('mousedown', handleClickOutside);
});

function createdInventory(item){
    emit('selectItem', item)
}
</script>
