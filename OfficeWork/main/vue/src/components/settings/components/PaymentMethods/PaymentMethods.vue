<template>
    <div>
        <h2 class="text-base font-semibold leading-7 text-gray-900">Payment Methods</h2>
        <p class="mt-1 text-sm leading-6 text-gray-500">Manage and configure tax Payment Methods for transactions.</p>
        <ul role="list" class="mt-6 divide-y divide-gray-100  text-sm leading-6">
            <li  class="grid grid-cols-5  gap-x-6  bg-gray-100">
                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Name</div>
                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</div>
                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Short Name</div>
                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Code</div>
                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                </div>
            </li>

            <li v-if="paymentMethods.length>0" v-for="paymentMethod in paymentMethods" :key="paymentMethod.id" class="grid grid-cols-5  gap-x-6 py-6">
                <div class="px-3 font-medium text-gray-900">{{(paymentMethod.name)}}</div>
                <div class="">
                    <span :class="[paymentMethod.active?'inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20':'inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10','']">{{paymentMethod.active?'Active':'Not Active'}}
                    </span>
                </div>
                <div class="px-3 font-medium text-gray-900">{{paymentMethod.short_name}}</div>
                <div class="px-3 font-medium text-gray-900">{{paymentMethod.code}}</div>
                <button @click="openDrawer(paymentMethod)" type="button" class="px-3 font-semibold text-indigo-600 hover:text-indigo-500 flex justify-end  ">View</button>
            </li>

            <div v-else  class=" w-full flex justify-center items-center flex-col bg-gray-5 py-6 ">
                <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                <p class="mt-2 font-semibold text-gray-900">No results found</p>
                <p class="mt-1 text-gray-500">We couldn't find anything. Please try again.</p>
            </div>
        </ul>

        <PaymentMethodDrawer :open="drawerOpen" :data="selectedPaymentMethod" @close="closeDrawer" />

        <div class="flex border-t border-gray-100 pt-6">
            <button @click="openDrawer({})" type="button" class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500"><span aria-hidden="true">+</span> Add Payment Method</button>
        </div>
    </div>
</template>

<script setup>
import {computed, onMounted, ref, inject} from 'vue';
import store from '../../../../store/index.js';
import {NoSymbolIcon} from "@heroicons/vue/24/outline/index.js";
import PaymentMethodDrawer from "./PaymentMethodDrawer.vue";

const paymentMethods = computed((() => store.state.paymentMethods.data))
const setBreadcrumbs = inject('setBreadcrumbs');

onMounted(() => {
    setBreadcrumbs([
        { name: 'Settings', to: { name: 'Settings' }, current: false },
        { name: 'Payment Methods', to: { name: 'TaxSetting' }, current: true },
    ]);
    getPaymentMethods()
});
const drawerOpen = ref(false);
const  selectedPaymentMethod = ref(null);
const openDrawer = (tax) => {
    selectedPaymentMethod.value = tax;
    drawerOpen.value = true;
};
const closeDrawer = () => {
    drawerOpen.value = false;
    selectedPaymentMethod.value=null
};

function getPaymentMethods(){
    store.dispatch('paymentMethods/getAll')
}
</script>




