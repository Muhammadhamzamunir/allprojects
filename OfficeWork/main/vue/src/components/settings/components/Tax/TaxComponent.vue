<template>
    <div>
        <h2 class="text-base font-semibold leading-7 text-gray-900">Taxes</h2>
        <p class="mt-1 text-sm leading-6 text-gray-500">Manage and configure tax rates for transactions.</p>
        <ul role="list" class="mt-6 divide-y divide-gray-100  text-sm leading-6">
            <li  class="grid grid-cols-5  gap-x-6  bg-gray-100">
                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Name</div>
                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Amount & Type</div>
                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                    Tax Class & Rate
                </div>
                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</div>
                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                </div>
            </li>

            <li v-if="taxes.length>0" v-for="tax in taxes" :key="tax.id" class="grid grid-cols-5  gap-x-6 py-6">
                <div class="px-3 font-medium text-gray-900">{{tax.name}}</div>

                <div class="px-3 font-normal text-gray-500">{{tax.amount}}{{tax.type}}</div>
                <div class=" px-3whitespace-nowrap  text-sm text-gray-500 gap-y-2 gap-x-3 flex flex-wrap">
                                    <span v-for="tax_class in tax.tax_class"
                                          class="ml-2  items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">
                                         {{ tax_class.name }} {{ tax_class.rate }}%</span>
                </div>
                <div class="">
                    <span :class="[tax.active?'inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20':'inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10','']">{{tax.active?'Active':'Not Active'}}
                    </span>
                </div>
                <button @click="openDrawer(tax)" type="button" class="px-3 font-semibold text-indigo-600 hover:text-indigo-500 flex justify-end  ">View</button>
            </li>

            <div v-else  class=" w-full flex justify-center items-center flex-col bg-gray-5 py-6 ">
                <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                <p class="mt-2 font-semibold text-gray-900">No results found</p>
                <p class="mt-1 text-gray-500">We couldn't find anything. Please try again.</p>
            </div>
        </ul>

       <TaxDrawer :open="drawerOpen" :taxData="selectedTax" @close="closeDrawer" />

        <div  class="flex border-t border-gray-100 pt-6">
            <button v-if="taxes.length < 1" @click="openDrawer({})" v-has-permission="'create-taxes'" type="button" class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500"><span aria-hidden="true">+</span> Add Tax</button>
        </div>
    </div>
</template>

<script setup>
import {computed, onMounted, ref, inject} from 'vue';
import store from '../../../../store/index.js';
import {NoSymbolIcon} from "@heroicons/vue/24/outline/index.js";
import TaxDrawer from "./TaxDrawer.vue";
const taxes = computed((() => store.state.tax.data))
const setBreadcrumbs = inject('setBreadcrumbs');

onMounted(() => {
    setBreadcrumbs([
        { name: 'Settings', to: { name: 'Settings' }, current: false },
        { name: 'Taxes', to: { name: 'TaxSetting' }, current: true },
    ]);
    getTaxes()
});
const drawerOpen = ref(false);
const  selectedTax = ref(null);
const openDrawer = (tax) => {
     selectedTax.value = {...tax};
    drawerOpen.value = true;
};
const closeDrawer = () => {
    drawerOpen.value = false;
     selectedTax.value=null
};

function getTaxes(){
    store.dispatch('tax/getTaxes', { url: `/taxes` })
}
</script>




