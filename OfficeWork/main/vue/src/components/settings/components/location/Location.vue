<template>
    <div>
        <h2 class="text-base font-semibold leading-7 text-gray-900">Locations</h2>
        <p class="mt-1 text-sm leading-6 text-gray-500">Manage and update your business locations easily.</p>
        <div class="flex pt-3">
            <button @click="openDrawer({})" type="button" class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500"><span aria-hidden="true">+</span> Add Location</button>
        </div>
        <ul role="list" class="mt-3 divide-y divide-gray-100  text-sm leading-6">
<!--            <li  class="grid md:grid-cols-6 lg:grid-cols-5  gap-x-6 border-b border-gray-300  bg-gray-50">-->
<!--                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Name</div>-->
<!--                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 md:col-span-2 lg:col-span-1">Email</div>-->
<!--                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">-->
<!--                    Phone-->
<!--                </div>-->
<!--                <div class="px-3 py-3.5 text-left text-sm font-semibold  text-gray-900">Address-->
<!--                </div>-->
<!--                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">-->
<!--                </div>-->
<!--            </li>-->
           <template  v-if="branches.length>0" v-for="branch in branches">
               <li  class=" grid md:grid-cols-2 lg:grid-cols-2 gap-x-6 py-3 bg-gray-100">
                   <div class="px-3 font-medium text-gray-900 ">{{branch.branch_name}}<span v-if="branch.main" class="lg:ml-2 inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10">Primary</span></div>
<!--                   <div class="px-3 font-normal text-gray-500 md:col-span-2 lg:col-span-1">{{branch.branch_email}}</div>-->
<!--                   <div class="px-3 font-normal text-gray-500">{{branch.branch_phone}}</div>-->
<!--                   <div class="px-3 font-normal text-gray-500   overflow-hidden text-ellipsis max-w-full">{{branch.address}}</div>-->
<!--                   <button @click="openDrawer(branch)" type="button" class="px-3 flex justify-end font-semibold text-indigo-600 hover:text-indigo-500">View</button>-->
                   <Menu  as="div" class="relative   flex justify-end px-3">
                       <div>
                           <MenuButton class="flex items-center rounded-full bg-gray-100 text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-100">
                               <span class="sr-only">Open options</span>
                               <EllipsisVerticalIcon class="h-5 w-5" aria-hidden="true" />
                           </MenuButton>
                       </div>
                       <transition enter-active-class="transition ease-out duration-100"
                                   enter-from-class="transform opacity-0 scale-95"
                                   enter-to-class="transform opacity-100 scale-100"
                                   leave-active-class="transition ease-in duration-75"
                                   leave-from-class="transform opacity-100 scale-100"
                                   leave-to-class="transform opacity-0 scale-95">
                           <MenuItems
                               class="absolute right-0 z-10 mt-2 w-56 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                               <div class="py-1">
                                   <MenuItem v-slot="{ active }">
                                       <a href="#"
                                          :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm']"
                                          @click="openDrawer(branch)">Edit</a>
                                   </MenuItem>

                               </div>
                           </MenuItems>
                       </transition>
                   </Menu>
               </li>
               <div class="px-4 ">
               <li v-if="branch.transaction_registers?.length" v-for="register in branch?.transaction_registers"  class=" border-b border-gray-100   grid md:grid-cols-2 lg:grid-cols-2 gap-x-6 py-3 ">
                   <div class="px-2  text-gray-600 ">{{register.name}} <span class="text-[11px] text-gray-400">(Default)</span>
                       <span v-if="register.status === 'closed'" class="lg:ml-2 inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10">{{(register.status)}}</span>
                       <span v-if="register.status === 'open'" class="lg:ml-2 inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">{{(register.status)}}</span>
                   </div>
<!--                   <div class="px-3 font-normal text-gray-500 md:col-span-2 lg:col-span-1"></div>-->
<!--                   <div class="px-3 font-normal text-gray-500"></div>-->
<!--                   <div class="px-3 font-normal text-gray-500   overflow-hidden text-ellipsis max-w-full"></div>-->
                   <button @click="openRegisterDrawer(branch, register)" type="button" class="px-3 flex justify-end font-semibold text-indigo-600 hover:text-indigo-500">View</button>
               </li>
               <div class="flex pt-1 ">
                   <button @click="openRegisterDrawer(branch, null)" type="button" class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500"><span aria-hidden="true">+</span> Add Register</button>
               </div>
            </div>
           </template>
            <div v-else class="py-6 w-full flex justify-center items-center flex-col bg-gray-5 ">
                <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true"/>
                <p class="mt-4 font-semibold text-gray-900">No results found</p>
                <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
            </div>
        </ul>
        <LocationDrawer :open="drawerOpen" :branchData="selectedBranchToView" @createOrUpdate="createOrUpdate" @close="closeDrawer" />
        <RegisterDrawer :open="registerDrawerOpen" :register="selectedRegister" :branch="selectedBranch" @createOrUpdate="createOrUpdate" @close="closeRegisterDrawer" />
    </div>
</template>

<script setup>
import {computed, onMounted, ref, inject} from 'vue';
import store from '../../../../store/index.js';

const branches = computed(() => store.state.locations.data);
import LocationDrawer from "./LocationDrawer.vue";
import {NoSymbolIcon} from "@heroicons/vue/24/outline/index.js";
import RegisterDrawer from "../Registers/RegisterDrawer.vue";
import {EllipsisVerticalIcon} from "@heroicons/vue/20/solid/index.js";
import { Menu, MenuButton, MenuItem, MenuItems } from '@headlessui/vue'
const setBreadcrumbs = inject('setBreadcrumbs');

onMounted(() => {
    setBreadcrumbs([
        { name: 'Settings', to: { name: 'Settings' }, current: false },
        { name: 'Location', to: { name: 'LocationSetting' }, current: true },
    ]);
    getLocations();
});

function getLocations(){
    store.dispatch('locations/get')
        .catch(error => {
            if(![401, 419].includes(error.response.status))
            {
                store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
            }
        })
}

const drawerOpen = ref(false);
const registerDrawerOpen = ref(false);
const selectedBranch = ref(null);
const selectedBranchToView = ref(null);
const selectedRegister = ref(null);
const openDrawer = (branch) => {
    selectedBranchToView.value = branch;
    drawerOpen.value = true;
}
const openRegisterDrawer = (branch, register) => {
    selectedBranch.value = branch;
    selectedRegister.value = register;
    registerDrawerOpen.value = true;
};
const closeDrawer = () => {
    drawerOpen.value = false;
    selectedBranchToView.value = null
};

const closeRegisterDrawer = () => {
    registerDrawerOpen.value = false;
    selectedRegister.value=null
};
const createOrUpdate = () => {
    getLocations();
}

</script>



