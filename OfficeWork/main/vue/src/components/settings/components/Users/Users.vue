<template>
    <div>
        <h2 class="text-base font-semibold leading-7 text-gray-900">Employees</h2>
        <p class="mt-1 text-sm leading-6 text-gray-500">Manage employee accounts, roles, and contact details.</p>

        <ul role="list" class="mt-6 divide-y divide-gray-100  text-sm leading-6">
            <li class="grid grid-cols-12  gap-x-6  bg-gray-100" >
                <div class="sm:col-span-3 px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Name</div>
<!--                <div class="sm:col-span-2 px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Role</div>-->
                <div class="sm:col-span-3 lg:px-3 md:px-1  py-3.5 text-left text-sm font-semibold text-gray-900">Login Email</div>
                <div class="sm:col-span-2 px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Phone</div>
                <div class="sm:col-span-2 px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Active</div>

            </li>
            <li v-if="users.length>0" v-for="user in users" :key="user.id" class="grid grid-cols-12  gap-x-6 py-6 cursor-pointer" @click="navigate(user.id)">
                <div class="sm:col-span-3 px-3 font-medium text-gray-900 max-w-full flex items-center gap-2">
                    <div class="flex items-center">
                        <img v-if="user?.image?.content " :src="user?.image?.content " alt="" class="inline-flex  object-cover h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                        <span v-if="!user?.image?.content " class="inline-flex h-7 w-7 items-center justify-center  rounded-full bg-gray-500">
                                                   <span class="text-sm font-medium leading-none text-white">{{user?.name_prefix ?? 'WC' }}</span>
                                                </span>
                        <span class="ml-2 mr-2 font-medium text-gray-900">{{ user.full_name }}
                                                 <p class=" text-xs font-normal text-gray-600" aria-hidden="true">{{ (user?.role?.name)}}</p>
                                                </span>
                    </div> </div>

                <div class="sm:col-span-3  lg:px-3 md:px-1 font-normal text-gray-500 md:mr-3 my-auto">{{ user.email }}</div>
                <div class="sm:col-span-2 px-3 font-normal text-gray-500 my-auto">{{ user.phone }}</div>
                <div class="sm:col-span-2 px-3 font-normal text-gray-500 my-auto ">
                    <span v-if="user?.is_active" class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Yes</span>
                    <span v-else class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10">No</span>
                </div>
            </li>

            <div v-else class="py-6 w-full flex justify-center items-center flex-col bg-gray-5 ">
                <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true"/>
                <p class="mt-4 font-semibold text-gray-900">No results found</p>
                <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
            </div>
        </ul>
        <UsersDrawer :open="drawerOpen" :user="selectedUser" @close="closeDrawer" />

        <div class="flex border-t border-gray-100 gap-4 pt-6">
            <span v-if="users.length < business_setting?.allowed_employees">
                <button @click="openDrawer({})" v-has-permission="'create-employees'" type="button" class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500"><span aria-hidden="true">+</span> Add Employee</button>
            </span>
        </div>

    </div>
</template>

<script setup>
import {computed, onMounted, ref, inject} from 'vue';
import store from '../../../../store/index.js';
import UsersDrawer from "./UsersDrawer.vue";
import {NoSymbolIcon} from "@heroicons/vue/24/outline/index.js";
import router from "../../../../router/router.js";
const setBreadcrumbs = inject('setBreadcrumbs');
onMounted(() => {
    setBreadcrumbs([
        { name: 'Settings', to: { name: 'Settings' }, current: false },
        { name: 'Employees', to: { name: 'UsersSetting' }, current: true },
    ]);
    getRoles();
    getUsers()
});
const  users = computed(()=> store.state.users.data);
const business_setting = computed(() => store.state.app.business_setting);
const drawerOpen = ref(false);
const selectedUser = ref(null);
const openDrawer = (user) => {
    selectedUser.value = user;
    drawerOpen.value = true;
};
const closeDrawer = () => {
    drawerOpen.value = false;
    selectedUser.value=null
};
function getRoles(){
    store.dispatch('role/getRoles')
}
function getUsers(){
    store.dispatch('users/getUsers')
}
function deleteUser(user){
    store.dispatch('users/deleteUser',user.id).then((res) => {
        console.log(res)
        store.dispatch('notification/showSuccessNotification', { message: res.message }, { root: true });
    });
}
function navigate(id) {
    router.push({ name: 'UserGeneral', params: { id: id } });
}

</script>




