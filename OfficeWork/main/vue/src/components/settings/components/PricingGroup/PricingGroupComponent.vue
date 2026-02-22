<template>
    <div>
        <h2 class="text-base font-semibold leading-7 text-gray-900">Pricing Group</h2>
        <p class="mt-1 text-sm leading-6 text-gray-500">Manage and update pricingGroups for your business.</p>

        <ul role="list" class="mt-6 divide-y divide-gray-100  text-sm leading-6">
            <li  class="grid grid-cols-3  gap-x-6  bg-gray-100">
                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Name</div>
                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Amount</div>
                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                </div>
            </li>
            <li v-if="pricingGroups.length>0 && !isLoading" v-for="group in pricingGroups" :key="group.id" class="grid grid-cols-3  gap-x-6 py-6">
                <div class="px-3 font-medium text-gray-900">{{group.name}} <span v-if="group.default" class="text-[11px] text-gray-400">(Default)</span></div>

                <div v-if="$equal(group.type, '%')" class="px-3 font-normal text-gray-500">{{group.amount}}{{group.type}}</div>
                <div v-else class="px-3 font-normal text-gray-500">{{group.type}}{{group.amount}}</div>
              <div class="flex items-center justify-end">
                  <button @click="openDrawer(group)" type="button" class="font-semibold text-indigo-600 hover:text-indigo-500 flex justify-end px-3 ">View</button>
              </div>
            </li>

            <div v-if="pricingGroups.length === 0 && !isLoading"  class=" w-full flex justify-center items-center flex-col bg-gray-5 py-6 ">
                <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                <p class="mt-2 font-semibold text-gray-900">No results found</p>
                <p class="mt-1 text-gray-500">We couldn't find anything. Please try again.</p>
            </div>
            <div v-if="isLoading" class="py-6 w-full flex justify-center items-center flex-col min-h-64">
                <Loader :isLoading="isLoading" />
            </div>
        </ul>
        <PricingGroupDrawer :open="drawerOpen" :pricingGroupData="selectedPricingGroup" @close="closeDrawer" @updateOrCreated="updateOrCreated" />


        <div class="flex border-t border-gray-100 pt-6">
            <button @click="openDrawer({})" type="button" class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500"><span aria-hidden="true">+</span> Add Pricing Group</button>
        </div>
    </div>
</template>

<script setup>
import {computed, onMounted, ref, inject} from 'vue';
import store from '../../../../store/index.js';
import PricingGroupDrawer from "./PricingGroupDrawer.vue";
import {NoSymbolIcon} from "@heroicons/vue/24/outline/index.js";
import Loader from "../../../reuseable/Loader.vue";
const pricingGroups = computed((() => store.state.pricingGroup.data))
const isLoading = ref(false);
const setBreadcrumbs = inject('setBreadcrumbs');
onMounted(() => {
    setBreadcrumbs([
        { name: 'Settings', to: { name: 'Settings' }, current: false },
        { name: 'Pricing Groups', to: { name: 'PricingGroupSetting' }, current: true },
    ]);
    getPricingGroups()
});
const drawerOpen = ref(false);
const selectedPricingGroup = ref(null);
const openDrawer = (user) => {
    selectedPricingGroup.value = user;
    drawerOpen.value = true;
};
const closeDrawer = () => {
    drawerOpen.value = false;
    selectedPricingGroup.value=null
};
function updateOrCreated(data){
    getPricingGroups();
}
function getPricingGroups(){
    isLoading.value = true;
    store.dispatch('pricingGroup/getPricingGroups', { url: `/pricing-groups` }).then(() => {}).catch(()=>{
        store.dispatch('notification/showErrorNotification', {message: 'Error fetching pricing groups'}, { root: true })
    }).finally(()=>{
        isLoading.value = false;
    })
}

</script>




