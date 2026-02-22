<template>
    <div>
        <h2 class="text-base font-semibold leading-7 text-gray-900"> Roles & Permissions</h2>
        <p class="mt-1 text-sm leading-6 text-gray-500">Manage user roles and control access levels.</p>

        <ul role="list" class="mt-6 divide-y divide-gray-100  text-sm leading-6 grid ">
            <li  class="grid grid-cols-12 items-center align-middle gap-x-6  bg-gray-100">
                <div class="px-3  col-span-4 py-3.5 text-left text-sm font-semibold text-gray-900">Name</div>
                <div class="px-3  col-span-4 py-3.5 text-left text-sm font-semibold text-gray-900">Access</div>
                <div class="px-3  col-span-4 py-3.5 text-left text-sm font-semibold text-gray-900">
                </div>
            </li>
            <li v-if="roles.length > 0" v-for="role in roles" :key="role.id" class="grid grid-cols-12 items-center gap-x-6 py-6 align-middle">
                <div class="px-3 col-span-4 font-medium text-gray-900" >{{(role.name)}}</div>
                <div class="px-3 col-span-4">
                    <span v-for="(permission,key) in role.permissions.slice(0,7)" :key="permission.id" class="text-gray-600 font-md">
                       <span v-if="key > 0 && key !== 6 ">,</span> {{$titleCase(permission.name.replace(/-/g, ' '))}}
                    </span>
                    <span v-if="role.permissions.length > 7" class="text-gray-600 ">...{{role.permissions.length - 7}} more</span>

                </div>

               <div class="col-span-4 flex justify-end px-3">
                   <button @click="openDrawer(role)" type="button"  class="font-semibold text-indigo-600 hover:text-indigo-500 justify-self-end pr-4 ">View</button>
               </div>
            </li>

            <div v-else class="py-6 w-full grid place-items-center bg-gray-5 ">

                <div class="text-center">
                    <NoSymbolIcon class="h-6 w-6 text-gray-400 m-auto" aria-hidden="true"/>
                    <p class="mt-4 font-semibold text-gray-900">No results found</p>
                    <p class="text-gray-500">We couldn't find anything. Please try again.</p>
                </div>
            </div>
        </ul>

        <RolesAndPermissionsDrawer :open="drawerOpen" :selectedRole="selectedRole" @close="closeDrawer"/>

        <div class="flex border-t border-gray-100 pt-6">
            <button @click="openDrawer(null)" v-has-permission="'create-roles'" type="button" class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500">
                <span aria-hidden="true">+</span> Add Role
            </button>
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted, ref, inject } from 'vue';
import store from '../../../../store/index.js';
import { NoSymbolIcon } from "@heroicons/vue/24/outline/index.js";
import RolesAndPermissionsDrawer from "./RolesAndPermissionsDrawer.vue";

onMounted(() => {
    setBreadcrumbs([
        { name: 'Settings', to: { name: 'Settings' }, current: false },
        { name: ' Roles & Permissions', to: { name: 'RolesAndPermissionsSetting' }, current: true },
    ]);
});

const roles = computed(() => store.state.app.roles.filter((role)=>role.guard_name!=='admin'));
const setBreadcrumbs = inject('setBreadcrumbs');

const drawerOpen = ref(false);
const selectedRole = ref(null);

const openDrawer = (role) => {
    selectedRole.value = role;
    drawerOpen.value = true;
};

const closeDrawer = (val) => {
    drawerOpen.value = val;
    selectedRole.value = null;
};
function deleteRole(role) {
    store.dispatch('role/deleteRole', role).then((res) => {
        store.dispatch('notification/showSuccessNotification', { message: res.data.message }, { root: true });
    });
}
</script>
