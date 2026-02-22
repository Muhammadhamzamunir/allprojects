<template>
    <div>
        <h2 class="text-base font-semibold leading-7 text-gray-900">Discounts</h2>
        <p class="mt-1 text-sm leading-6 text-gray-500">Manage and update discounts for your business.</p>

        <ul role="list" class="mt-6 divide-y divide-gray-100  text-sm leading-6">
            <li  class="grid grid-cols-5  gap-x-6  bg-gray-100">
                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Name</div>
                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Amount</div>
                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Type</div>
                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</div>
                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                </div>
            </li>
            <li v-if="discounts.length>0" v-for="discount in discounts" :key="discount.id" class="grid grid-cols-5  gap-x-6 py-6">
                <div class="px-3 font-medium text-gray-900">{{discount.name}}</div>

                <div v-if="$equal(discount.type, '%')" class="px-3 font-normal text-gray-500">{{discount.amount}}{{discount.type}}</div>
                <div v-else class="px-3 font-normal text-gray-500">{{discount.type}}{{discount.amount}}</div>
                <div class="px-3 font-normal text-gray-500">{{(discount.discount_type)}}
                <div v-if="$equal(discount.discount_type, 'time based')" class="text-xs text-gray-400">({{ new Date(discount.start_date).toLocaleString('en-US', {month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit', hour12: true}) }}, {{ new Date(discount.end_date).toLocaleString('en-US', { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit', hour12: true}) }} )</div></div>
                <div class="">
                    <span :class="[discount.active?'inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20':'inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10','']">{{discount.active?'Active':'Not Active'}}
                    </span>
                </div>
                <button @click="openDrawer(discount)" type="button" class="font-semibold text-indigo-600 hover:text-indigo-500 flex justify-end px-3 ">View</button>
            </li>

            <div v-else  class=" w-full flex justify-center items-center flex-col bg-gray-5 py-6 ">
                <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                <p class="mt-2 font-semibold text-gray-900">No results found</p>
                <p class="mt-1 text-gray-500">We couldn't find anything. Please try again.</p>
            </div>
        </ul>
        <DiscountDrawer :open="drawerOpen" :discountData="selectedDiscount" @close="closeDrawer" />


        <div class="flex border-t border-gray-100 pt-6">
            <button @click="openDrawer({})" type="button" v-has-permission="'create-discounts'" class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500"><span aria-hidden="true">+</span> Add Discount</button>
        </div>
    </div>
</template>

<script setup>
import {computed, onMounted, watch, ref, inject} from 'vue';
import store from '../../../../store/index.js';
import DiscountDrawer from "./DiscountDrawer.vue";
import {NoSymbolIcon} from "@heroicons/vue/24/outline/index.js";
let discountArray = computed((() => store.state.discount.data))
watch(() => store.state.discount.data, (newValue) => {
    discounts.value = newValue
})
const setBreadcrumbs = inject('setBreadcrumbs');
const discounts = ref([]);
onMounted(() => {
    setBreadcrumbs([
        { name: 'Settings', to: { name: 'Settings' }, current: false },
        { name: 'Discounts', to: { name: 'DiscountsSetting' }, current: true },
    ]);
    getDiscounts()
});
const drawerOpen = ref(false);
const selectedDiscount = ref(null);
const openDrawer = (user) => {
    selectedDiscount.value = user;
    drawerOpen.value = true;
};
const closeDrawer = () => {
    drawerOpen.value = false;
    selectedDiscount.value=null
};

function getDiscounts(){
    store.dispatch('discount/getDiscounts', { url: `/discounts` })
}

</script>




