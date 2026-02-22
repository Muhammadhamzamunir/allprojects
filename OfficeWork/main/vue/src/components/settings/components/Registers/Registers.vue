<template>
    <div>
        <h2 class="text-base font-semibold leading-7 text-gray-900">Registers</h2>
        <p class="mt-1 text-sm leading-6 text-gray-500">Manage user transaction registers and their statuses.</p>

        <ul role="list" class="mt-6 divide-y divide-gray-100  text-sm leading-6">
            <li class="grid grid-cols-12  gap-x-6  bg-gray-100">
                <div class="sm:col-span-3 px-3 py-3.5 text-left text-sm font-semibold text-gray-900">ID</div>
                <div class="sm:col-span-3 px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Name</div>
                <div class="sm:col-span-3 px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                    Status
                </div>
                <div class="sm:col-span-3 px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                </div>
            </li>

            <li v-if="registers.length>0" v-for="register in registers" :key="register?.id" class="grid grid-cols-12  gap-x-6 py-6">
                <div class="sm:col-span-3 px-3 font-medium text-gray-900">{{register?.uid}} </div>
                <div class="sm:col-span-3 px-3 font-medium text-gray-900">{{register?.name}} </div>
                <div class="sm:col-span-3 px-3">
                    <span :class="[register?.status === 'open' ?'inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20':'inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10','']">{{(register?.status)}}</span>
                </div>
                <div class="sm:col-span-3 px-3 flex justify-end">
                    <button @click="openDrawer(register)" type="button" class="font-semibold flex justify-end text-indigo-600 hover:text-indigo-500 ">View</button>

                </div>
            </li>

            <div v-else class="py-6 w-full flex justify-center items-center flex-col bg-gray-5 ">
                <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true"/>
                <p class="mt-4 font-semibold text-gray-900">No results found</p>
                <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
            </div>
        </ul>

        <div class="flex border-t border-gray-100 gap-4 pt-6">
            <button @click="openDrawer({})" type="button" class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500"><span aria-hidden="true">+</span> Add Register</button>
        </div>

    </div>
    <RegisterDrawer :open="drawerOpen" :register="selectedRegister" :branch="null" @close="closeDrawer" />
</template>

<script setup>
import {computed, onMounted, ref, inject} from 'vue';
import store from '../../../../store/index.js';

import {NoSymbolIcon} from "@heroicons/vue/24/outline/index.js";
import RegisterDrawer from "./RegisterDrawer.vue";
const setBreadcrumbs = inject('setBreadcrumbs');
onMounted(() => {
    setBreadcrumbs([
        { name: 'Settings', to: { name: 'Settings' }, current: false },
        { name: 'Registers', to: { name: 'RegistersSetting' }, current: true },
    ]);
    getRegisters();
});

function getRegisters(){
    store.dispatch('transactionRegister/get')
        .catch(error => {
            if(![401, 419].includes(error.response.status))
            {
                store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
            }
    })
}

const registers = computed(()=> store.state.transactionRegister.data)

const drawerOpen = ref(false);
const selectedRegister = ref(null);
const openDrawer = (user) => {
    selectedRegister.value = user;
    drawerOpen.value = true;
};
const closeDrawer = () => {
    drawerOpen.value = false;
    selectedRegister.value=null
};

</script>




