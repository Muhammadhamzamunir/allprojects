<template>
    <div v-has-permission="'create-sales'" class="lg:grid lg:grid-cols-12 bg-white lg:items-start divide-x divide-gray-200 lg:gap-x-3 xl:gap-x-3">
        <section aria-labelledby="cart-heading" class="lg:col-span-7">
           <div class="mb-5">
            <CustomerComponent :statusGroups="leadsStatusGroups"></CustomerComponent>
           </div>
            <inventory-component :add_miscellaneous="true" @selectItem="selectItem"></inventory-component>
            <div class="">
                <div class="flow-root">
                    <ul role="list" class="mb-2  flex overflow-x-scroll gap-5 py-3 px-1">
                        <li @click="handleNavigation( { id:null,name: 'Quick Items',current: true, category_id:null, value:categories.value
                                    });handleFilterChange()"
                            :class="[directories.length === 1 ? 'ring-2 ring-indigo-500':'']"
                            class="col-span-1 min-w-32 max-w-full  border border-gray-200   cursor-pointer divide-y divide-gray-200 rounded-lg bg-white text-center shadow-lg hover:ring-2 hover:ring-indigo-500">
                            <div class="text-center p-2 min-h-full px-5">
                                <h3 class="my-2 text-sm font-medium">Quick Items</h3>
                            </div>
                        </li>
                        <li v-if="!categoriesLoader && filteredCategories.length > 0"
                            v-for="category in filteredCategories"
                            :key="category.id"
                            @click="handleCategoryClick(category)"
                            :class="[selectedCategory?.name === category.name ? 'ring-2 ring-indigo-500':'']"
                            class="col-span-1  max-w-full  border border-gray-200   cursor-pointer divide-y divide-gray-200 rounded-lg bg-white text-center shadow-lg hover:ring-2 hover:ring-indigo-500"
                        >
                            <div class="text-center min-h-full p-2 px-5">
                                <h3 class="my-2 text-sm font-medium whitespace-nowrap ">{{ category.name }}</h3>
                            </div>
                        </li>
                        <li v-if="categoriesLoader" class="py-3 w-full flex justify-center items-center flex-col ">
                            <Loader :isLoading="categoriesLoader" />
                        </li>
                    </ul>
                </div>
                <div  class="flow-root border-t border-gray-200 px-1">
                    <nav class="flex py-2 w-full " aria-label="Breadcrumb">
                        <ol role="list" class="flex items-center space-x-2 justify-between w-full">
                            <div class="flex space-x-4 flex-wrap max-w-[75%]">
                                <li v-for="(page, key) in directories" :key="key" >
                                    <div class="flex items-center cursor-pointer" @click="handleNavigation(page)">
                                        <ChevronRightIcon v-if="key > 0" class="h-4 w-4 flex-shrink-0 text-gray-400" aria-hidden="true" />
                                        <a :class="[' text-xs font-medium hover:text-gray-700', page.current ? 'text-gray-900' : 'text-gray-500', key>0 ?'ml-2':'']" :aria-current="page.current ? 'page' : undefined">{{ page.name }}</a>
                                    </div>
                                </li>
                            </div>
                            <!--                         <input type="search" placeholder="Search..." v-model="query"     @input="searchInventoryCategory"   class="w-36 rounded-md border-0 py-1.5 pl-3 text-sm leading-6 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:block">-->
                        </ol>
                    </nav>
                    <ul role="list" ref="dropdownRef" @scroll="handlePaginatedScroll" class="flex flex-wrap gap-5 py-3 max-h-96 overflow-y-auto px-1">
                        <li v-if="!isLoading && filteredInventories.length > 0"
                            v-for="inventory in filteredInventories"
                            :key="inventory.id"
                            @click="handleInventoryClick(inventory)"
                            class="col-span-1 w-36 relative flex border border-gray-200 flex-col cursor-pointer divide-y divide-gray-200 rounded-lg bg-white text-center shadow-lg hover:ring-2 hover:ring-indigo-500"
                        >
                            <div class="flex flex-1 flex-col p-2 relative">
                                <span v-if="inventory.type !== 'service' && inventory.inventory_type !== 'matrix'" :class="['absolute left-2 h-2 w-2 flex-shrink-0 rounded-full', getStatusClass(inventory)]" aria-hidden="true"></span>
                                <WrenchIcon v-if="inventory.type === 'service'" class="mx-auto h-12 w-12 text-gray-400" aria-hidden="true" />
                                <img data-no-preview v-else class="mx-auto h-16 w-16 flex-shrink-0 rounded" :class="[inventory.image?.content ? 'object-cover' : 'object-contain']" :src="inventory.image?.content ?? placeholderImage" alt="" />
                                <h3 class="mt-2 text-xs font-medium overflow-hidden whitespace-nowrap text-ellipsis max-w-30">{{ inventory.name }}</h3>
                            </div>
                        </li>
                    </ul>
                    <div v-if="filteredInventories.length === 0 && !isLoading" class="py-6 w-full flex justify-center items-center flex-col bg-gray-5 ">
                        <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true"/>
                        <p class="mt-4 font-semibold text-gray-900">No results found</p>
                        <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
                    </div>
                    <div v-if="isLoading" class="py-6 w-full flex justify-center items-center flex-col min-h-64">
                        <Loader :isLoading="isLoading" />
                    </div>
                    <div v-if="isAPIInProgress" class="py-6 w-full flex justify-center items-center flex-col " :class="[isAPIInProgress ? '' : 'min-h-48']">
                        <Loader  :isLoading="true" />
                    </div>
                </div>
            </div>
        </section>
        <section aria-labelledby="summary-heading" class="mt-10 pl-3 lg:col-span-5 flex flex-col lg:mt-0  min-h-[87vh] max-h-[87vh]">
            <div class="mb-5 h-full w-full flex-auto scroll-py-4 overflow-y-auto md:mt-6  lg:mt-0 ">
                <sale-item-component :saleItems="saleItems" :type="TYPE" :from="'sale'" @handleInputChange="handleInputChange" @removeItem="removeItem"></sale-item-component>
            </div>

            <section aria-labelledby="summary-heading" class=" rounded-lg bg-gray-50  py-4  lg:col-span-5  ">
                <dl class="mt-4 space-y-4 px-6">
                    <div class="flex items-center justify-between">
                        <dt class="text-sm text-gray-600">Subtotal</dt>
                        <dd class="text-sm font-medium text-gray-900"> {{ $formatAmount(sale.subtotal) }}</dd>
                    </div>
                    <div class="flex items-center justify-between ">
                        <dt class="flex items-center text-sm text-gray-600"><span>Discount</span></dt>
                        <dd class="text-sm font-medium text-gray-900">{{ $formatAmount(sale.discount) }}</dd>
                    </div>
                    <div class="flex items-center justify-between ">
                        <dt class="flex text-sm text-gray-600">
                            <span class="text-sm font-normal text-gray-500">Tax <span class="ml-1" v-if="tax_setting?.tax_in_price === 'inclusive'">(Included)</span></span>
                        </dt>
                        <dd class="text-sm font-medium text-gray-900">{{ $formatAmount(sale.tax) }}</dd>
                    </div>
                    <div class="flex items-center justify-between ">
                        <dt class="text-base font-medium text-gray-900">Order total</dt>
                        <dd class="text-base font-medium text-gray-900">  <span class="text-xs text-gray-400 font-normal mr-2"> Estimated Profit ({{$formatAmount(estimatedProfit || 0)}}) </span> {{ $formatAmount(sale.total_amount) }}</dd>
                    </div>
                </dl>
                <div class="mt-4 mx-6 flex items-center justify-between">
                    <button type="button" @click="collectPayment" :class="[ sale.total < 0 ? 'bg-red-600 focus:ring-red-500  hover:bg-red-700' : 'bg-indigo-600 focus:ring-indigo-500  hover:bg-indigo-700', sale.total === 0 ? 'cursor-not-allowed opacity-50' : 'cursor-pointer ']" class="w-full flex-1 rounded-md border border-transparent  px-4 py-3 text-base font-medium text-white shadow-sm focus:outline-none focus:ring-2  focus:ring-offset-2 focus:ring-offset-gray-50">
                        <h4> {{TYPE==='refund' &&  sale.total >= 0 ? 'Exchange' : TYPE==='refund' &&  sale.total < 0 ? 'Refund Amount' : 'Collect Payment'}} {{ $formatAmount(sale.total) }}</h4>
                    </button>
                    <Menu as="div" class="relative ml-2">
                        <MenuButton
                            class="inline-flex items-center rounded-md bg-white px-3 py-3 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 hover:ring-gray-400">
                            <EllipsisVerticalIcon class="h-6 w-6" aria-hidden="true" />
                        </MenuButton>

                        <transition enter-active-class="transition ease-out duration-200"
                                    enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100"
                                    leave-active-class="transition ease-in duration-75"
                                    leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                            <MenuItems
                                class="absolute right-0 z-10 -mr-1 mb-2 w-48 origin-top-right bottom-full rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                                <!-- <MenuItem v-slot="{ active }" :disabled="!store.state.sale.data?.id" :class="[!store.state.sale.data?.id ? 'cursor-not-allowed opacity-50' : '', ]">
                                    <a @click="handleChangeType()"
                                       :class="[active ? 'bg-gray-100 cursor-pointer' : '', 'block px-4 py-2 text-sm text-gray-700 ']"> {{(TYPE === 'purchase' ? 'Refund' : 'Cancel Refund')}}</a>
                                </MenuItem> -->
                                <MenuItem v-slot="{ active }">
                                    <a @click="handleSaveSale()"
                                       :class="[active ? 'bg-gray-100 cursor-pointer' : '', 'block px-4 py-2 text-sm text-gray-700 cursor-pointer']">Save</a>
                                </MenuItem>
                            </MenuItems>
                        </transition>
                    </Menu>
                </div>
            </section>
        </section>
    </div>
    <payment-component
        :sale="sale"
        :from="from"
        :show="showPaymentModal"
        :customer="customer"
        :payments="payments"
        :payment_method="paymentMethod"
        @close="closePaymentModal"
        @processPayment="processPayment"
    ></payment-component>
    <inventory-quickview :open="showQuickview" :inventory="selectedQuickviewInventory" @applyInventoryItem="applyInventoryItem" @close="closeQuickView"></inventory-quickview>
    <after-payment-component :show="showAfterPaymentModal" :from="from"   @close="closeAfterPaymentModal" @continueSale="continueSale"></after-payment-component>
</template>

<script setup>
import {computed, inject, nextTick, onMounted,onUnmounted, reactive, ref, watch} from 'vue'
import store from "../../store/index.js";
import {
    ChevronRightIcon,
    EllipsisVerticalIcon
} from "@heroicons/vue/20/solid/index.js";
import SaleItemComponent from "./SaleItemComponent.vue";
import InventoryComponent from "../reuseable/InventoryComponent.vue";
import CustomerComponent from "./CustomerComponent.vue";
import PaymentComponent from "../payment/PaymentComponent.vue";
import AfterPaymentComponent from "../payment/AfterPaymentComponent.vue";
import {NoSymbolIcon, WrenchIcon} from "@heroicons/vue/24/outline/index.js";
import Loader from "../reuseable/Loader.vue";
import InventoryQuickview from "../reuseable/InventoryQuickview.vue";
import {Menu, MenuButton, MenuItem, MenuItems} from "@headlessui/vue";
import {useRoute, useRouter} from "vue-router";
import { useBusinessFeature } from '../../composables/useBusinessFeature.js';
useBusinessFeature('repair_only_mode');
const placeholderImage = new URL('../../assets/businessLogo.jpg', import.meta.url).href;
const inventories = computed(() => store.state.sale.inventories);
const inventoriesByCategory = computed(() => store.state.inventory.inventoriesByCategory);
const categories = computed(() => store.state.inventory.categories);
const filteredCategories = ref([])
const breadcrumbs = inject('breadcrumbs');
const fullScreenContainer = inject('fullScreenContainer');
const setBreadcrumbs = inject('setBreadcrumbs');
let tax_setting = computed(() => store.state.app.business_setting);
const sale = computed(() =>  store.state.sale.data.quote);
const showPaymentModal = computed(() => store.state.sale.showPaymentModal);
const showAfterPaymentModal = computed(() => store.state.sale.showAfterPaymentModal);
const register = computed(() => store.state.app.register)
const customer = computed(() => store.state.sale.data.lead);
const saleItems = computed(() =>  store.state.sale.data.quote.items );
const itemsInSale = computed(() => store.state.sale.data.quote.items);
const current_branch = computed(() => store.state.app.current_branch);
const leadsStatusGroups = ref([]);
const cost_of_goods = computed(() => {
  const dont_consider_cost =  saleItems.value?.some(item => item.refurbish && !item.is_deleted) && saleItems.value?.some(item => !item.refurbish && !item.is_deleted);
    function sumItemCost(item) {
        if(item.is_deleted ) return 0
        let total = (item.cost || 0) * (item.quantity || 1);
        if (Array.isArray(item.children)) {
            for (const child of item.children) {
                total += sumItemCost(child);
            }
        }
        return total;
    }
    if(dont_consider_cost){
     saleItems.value.filter(item => !item.is_deleted && !item.refurbish).reduce((acc, item) => acc + sumItemCost(item), 0)
    }
    return saleItems.value?.reduce((acc, item) => acc + sumItemCost(item), 0) || 0;
});
const estimatedProfit = computed(()=> {
    return sale.value.subtotal - cost_of_goods.value
})
watch(estimatedProfit, (newVal) => {
    const roundedVal = parseFloat(newVal).toFixed(2);
    store.dispatch('sale/setEstimatedProfit', parseFloat(roundedVal));
});


const payments = computed(()=> store.state.sale.data.payments);
const paymentMethod = computed(()=>{
    if(TYPE.value === 'purchase'){
        return 'charge'
    }else if(TYPE.value === 'refund' && sale.value.total < 0){
        return 'refund'
    }else if(TYPE.value === 'refund' && sale.value.total >= 0){
        return 'exchange'
    }
})
const currentFilter = ref('all');
const TYPE = computed({
    get() {
        return store.state.sale.TYPE;
    },
    set(value) {
        store.state.sale.TYPE = value;
    }
});
const filteredInventories = ref([])
const selectedCategory = ref(null);
const from = ref(null);
const query = ref('');
const payed_amount = ref(0);
const showQuickview = ref(false)
const selectedQuickviewInventory = ref(null);
const route = useRoute();
const router = useRouter();
const closeQuickView = () => {
    showQuickview.value = false;
}
watch(() => route.params.id, (newId, oldId) => {
    if (newId) {
        store.dispatch('sale/getSale', newId).then((res) => {
            let breadcrumps = [
                { name: 'Sale', to: { name: 'Sale' }, current: false },
                { name: res.data.data.uid || 'SALEXX', to: '', current: true },
            ];
            setBreadcrumbs(breadcrumps);
        })
    }
}, { immediate: true });
const applyInventoryItem = (item) => {
    selectedQuickviewInventory.value = null;
    showQuickview.value = false;
    selectItem([item])
    handleNavigation(directories[0])
    selectedCategory.value = null
}
const directories = reactive([
    {
        id:null,
        name: 'Quick Items',
        current: true,
        category_id:null,
        value:categories.value
    },

]);

watch(inventoriesByCategory, (newVal) => {
    filteredInventories.value = newVal
})
watch(categories, (newVal, oldVal) => {
    filteredCategories.value = newVal
    directories[0].value = newVal

})
watch(tax_setting, (newValue, oldValue) => {
    tax_setting.value = newValue;
});
watch(inventories, (newVal, oldVal) => {
    filteredInventories.value = newVal
});
watch(currentFilter, (newVal, oldVal) => {
    handleFilterChange()
})
const isLoading = ref(false);
function handleFilterChange(){
    const inventorySource = directories.length === 1 ? inventories.value : inventoriesByCategory.value;
    filteredInventories.value = currentFilter.value === 'all'
        ? inventorySource
        : inventorySource.filter(item => item.type === currentFilter.value);
}
onMounted(async () => {
    setBreadcrumbs([
        { name: 'Sale', to: {name: 'Sale'}, current: false },
        { name: 'Create', to: {name: 'CreateSale'}, current: true }
    ]);
    await  Promise.all([
        getInventoryCategories(),
        getAllInventories(),
        getStatusGroups()
    ]);
});

function getAllInventories() {
    isLoading.value = true
    store.dispatch('sale/searchInventoryPage', {url :`/search/inventory?paginate_type=cursor&count=25`}).finally(() => isLoading.value = false);
}
const collectPayment = () => {
    if(TYPE.value !== 'refund' && sale.value.total <= 0 ) return
    if(isRegisterClosed()){
        return;
    }

const anyHaveSpecialOrderOROutOfStock = store.state.sale.data.quote.items?.some((item) => {
    if (item.category === 'service') return false;

    // Check the main item
    const itemHasIssue =
        item?.special_order ||
        item.branch_inventory?.status === 'out of stock' ||
        item.needed_quantity > 0;

    // Check children if present
    const childrenHaveIssue = item.children?.some((child) => {
        if (child.category === 'service') return false;
        return (
            child?.special_order ||
            child.branch_inventory?.status === 'out of stock' ||
            child.needed_quantity > 0
        );
    });

    return itemHasIssue || childrenHaveIssue;
});

    if(TYPE.value !== 'refund' && anyHaveSpecialOrderOROutOfStock && !store.state.sale.data.lead){
        store.dispatch('notification/showErrorNotification', { message: 'For special order items and out of Stock items, please select the customer' }, { root: true });
        return;
    }
    store.state.sale.showPaymentModal  = true
    from.value = 'sale'
}
const processPayment = (payload) => {
    store.state.sale.data['inputValues'] = payload.inputValues;
    store.state.sale.data['till'] = payload.till;
    store.state.sale.data['changeDue'] = payload.changeDue;
    store.state.sale.data['status'] = 'closed';
    store.state.sale.data['payment'] = payload.payment;
    store.state.sale.data['transaction_register_id'] = store.state.app.register.id;
    store.state.sale.data['user'] = store.state.user.data.id;
    store.state.sale.data['pay_later'] = payload.pay_later;
    store.state.sale.data['balance'] = payload.balance;
    store.state.sale.data['billing_type'] =  payload.billing_type;
    store.state.sale.data.estimated_profit = estimatedProfit.value
    store.state.sale.data.cost_of_goods = cost_of_goods.value

    store.dispatch('sale/processPayment', store.state.sale.data).then((res)=>{
        store.dispatch('notification/showSuccessNotification', { message: 'Payment Successful!' }, { root: true });
        store.state.print.data = res.data.data;
        TYPE.value = 'purchase'
        store.state.sale.showPaymentModal = false
        store.state.sale.showAfterPaymentModal = true

    }).catch((error)=>{
        store.dispatch('notification/showErrorNotification', { message: 'Error Processing Payment' }, { root: true });
        store.state.sale.showPaymentModal  = true
    })
    from.value = 'sale'
}
const closePaymentModal = () => {
    store.state.sale.showPaymentModal = false
    from.value = null
}
const closeAfterPaymentModal = () => {
    store.state.sale.showAfterPaymentModal = false
    from.value = null
    resetSale()
}

onUnmounted(()=>{
    resetSale()
})
function resetSale(){
    Object.keys(store.state.sale.data).forEach(key => {
        delete store.state.sale.data[key];
    });
    store.state.sale.data.lead = null
    store.state.sale.data.quote ={
        items : [],
        subtotal : 0.00,
        total : 0.00,
        tax : 0.00,
        total_amount: 0.00,
        discount : 0.00,
    }
    store.state.print.data = null
    store.state.sale.data.payments = []
    TYPE.value = 'purchase'
}
const continueSale = () => {
    store.state.sale.showAfterPaymentModal = false
    from.value = null
    store.dispatch('sale/updateDataAfterPayment', store.state.print.data)
    let r = redirect(store.state.sale.data);
    router.push({ name: r.route, params: { id: store.state.sale.data.id } });
    setBreadcrumbs(r.breadcrumps);

}
const route_name = ref('EditSale');
function redirect(data){
    let breadcrumps = [];
    let route = '';

    if(route_name.value === 'EditSale'){
        route = 'EditSale';
        breadcrumps = [
            { name: 'Sale', to: { name: 'Sale' }, current: false },
            { name: data?.uid || 'SALEXX', to: '', current: true },
        ];
    }

    return {
        route: route,
        breadcrumps: breadcrumps,
    }
}
const handleInputChange = (payload) => {
    store.dispatch('sale/updateItem', payload);
}
const selectItem = (payload) => {
    store.dispatch('sale/selectItem', [payload]);
}
const removeItem = (payload) => {
    store.dispatch('sale/removeItem', payload);
}
const filterClass = (filter) => {
    return [
        currentFilter.value === filter ? 'bg-indigo-600 text-white' : 'bg-gray-50 text-gray-900',
        'inline-flex cursor-pointer items-center mx-1 rounded-md px-4 py-1 text-xs font-medium ring-1 ring-inset ring-gray-500/10'
    ].join(' ');
};
function handleNavigation(page){
    const index = directories.findIndex((dir) => dir.name === page.name);
    if(directories.length>1 && index !== directories.length - 1 ){
        if (index !== -1  ) {
            const newDirectories = directories.slice(0, index===0 ? 1 : index+1) ;
            directories.splice(0, directories.length, ...newDirectories);
        }
        if(page.name==='Quick Items'){
            filteredCategories.value = categories.value
            filteredInventories.value = inventories.value
        }else{
            filteredCategories.value = page.value
            isLoading.value = true
            store.dispatch('inventory/getInventoryCategories',page.category_id).finally(()=> isLoading.value = false);
        }
        query.value=''
        selectedCategory.value = null
    }
}
const updateFilter = (newFilter) => {
    currentFilter.value = newFilter;
};
async function handleCategoryClick(category){
    if(category.children?.length > 0){
        selectedCategory.value = null
        filteredCategories.value = category.children
    }else{
        if(selectedCategory.value){
            directories.pop();
            await nextTick();
        }
        selectedCategory.value = category
    }
    handleFilterChange()
    isLoading.value = true
    store.dispatch('inventory/getInventoryCategories',category.id).finally(()=> isLoading.value = false);
    Object.assign(directories,[...directories.map((dir)=>({...dir,current:false})), {
        id:category?.id || null,
        name: category?.name || 'Quick Items',
        current: true,
        type:category?.type,
        value:category.children,
        category_id:category?.id
    }])
}
function handleInventoryClick(inventory){
    if (inventory.inventory_type === 'matrix') {
        selectedQuickviewInventory.value = TYPE.value !== 'refund'  ?  inventory : {...inventory[0], exchange: TYPE.value === 'refund'};
        showQuickview.value = true;

    } else {
        selectItem(inventory)
        handleNavigation(directories[0])
        selectedCategory.value = null
    }
}
function searchInventoryCategory(){
    if(query.value === ''){
        filteredCategories.value = directories[directories.length - 1].value;
        return;
    }
    filteredCategories.value = filteredCategories.value.filter((cat) => cat.name.toLowerCase().includes(query.value.toLowerCase()));
}
const categoriesLoader = ref(false)
function getInventoryCategories(){
    categoriesLoader.value = true
    store.dispatch('inventory/getInventoryCategories').finally(()=>{
        categoriesLoader.value = false
    });
}
onUnmounted(() => {
    closeAfterPaymentModal()
})
function isRegisterClosed(){
    if(register.value.status === 'closed'){
        store.dispatch('notification/showErrorNotification', { message: 'Register is Closed' }, { root: true });
        return true;
    }
    return false;
}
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
function handleChangeType(){
    if(TYPE.value === 'purchase'){
        TYPE.value = 'refund'
    }else{
        TYPE.value = 'purchase'
    }
}
watch(payments, (newVal) => {
    payed_amount.value = newVal.reduce((acc, curr) => {
        return acc + (Number(curr.payment_amount) || 0)
    }, 0)
    sale.value.total_amount = sale.value.total
    if(payed_amount.value > 0){
        sale.value.total = sale.value.total - payed_amount.value
    }else{
        sale.value.total = 0
    }
})
const dropdownRef = ref()
const isAPIInProgress = ref(false);
const meta = computed(() => store.state.sale.inventoryMeta)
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
                store.dispatch('sale/searchInventoryWithCursor' ,{url :`/search/inventory?paginate_type=cursor&cursor=${pagination.next_cursor}`}).finally(() => {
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
function handleSaveSale(){

    const anyHaveSpecialOrderOROutOfStock = store.state.sale.data.quote.items?.some((item) => { if(item.category === 'service') return false
        return item?.special_order || item.branch_inventory?.status === 'out of stock' || item.needed_quantity > 0
    })
    if(TYPE.value !== 'refund' && anyHaveSpecialOrderOROutOfStock && !store.state.sale.data.lead){
        store.dispatch('notification/showErrorNotification', { message: 'For special order items and out of Stock items, please select the customer' }, { root: true });
        return;
    }
    store.state.sale.data.status = 'saved'
    store.dispatch('sale/processPayment', store.state.sale.data).then((res)=>{
        store.state.sale.data = res.data.data;
        store.state.print.data = res.data.data;
        continueSale()
    })
}
function getStatusGroups() {
    const type = encodeURIComponent(JSON.stringify(['leads']));
    return store.dispatch('statusGroup/get', { url: `/status-groups?groupable_type=${type}&is_visible=true` }).then(async res => {
        let data = res.data.data;
        leadsStatusGroups.value = data.filter(item => item.groupable_type === 'leads');
        return res;
    }).catch(error => {
        throw new Error('Error fetching Status Groups');
    });
}

</script>
