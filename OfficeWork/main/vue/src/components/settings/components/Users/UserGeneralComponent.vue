<template>
    <div>
        <div class="px-4 sm:px-0 flex justify-between items-center pr-10">
            <div>
                <h3 class="text-base/7 font-semibold text-gray-900">Employee Information</h3>
                <p class="mt-1 max-w-2xl text-sm/6 text-gray-500">View and update your employee information.</p>
            </div>
            <div>
                <p v-has-permission="'edit-employees'" class="font-semibold text-indigo-600 hover:text-indigo-500  text-sm cursor-pointer" @click="openDrawer(user)">Update</p>
            </div>
        </div>
        <div class="mt-6 border-t border-gray-100">
            <dl class="divide-y divide-gray-100 border-b  border-gray-100">
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 align-items-center sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900 mt-1">Full Name</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0 flex gap-2 items-center">
                        <div>
                            <img v-if="user?.image?.content " :src="user?.image?.content " alt="" class="inline-flex object-cover h-8 w-8 items-center justify-center rounded-full bg-gray-500">
                            <span v-if="!user?.image?.content " class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gray-500">
                                    <span class="text-sm font-medium leading-none text-white">{{user?.name_prefix ?? 'WC' }}</span>
                                 </span>
                        </div>

                        {{ user.full_name}}
                    </dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Email Address</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0">{{ user.email || 'Not Set'}}</dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Phone</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0">{{ user.phone || 'Not Set'}}</dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Role</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0">  <span class=" ">{{(user?.role?.name)}}</span></dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Joining Date</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0">{{$timeFormat(user?.joining_date) }}</dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Active</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0">
                        <span v-if="user?.is_active" class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Yes</span>
                        <span v-else class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10">No</span>
                    </dd>
                </div>

            </dl>
        </div>
    </div>
    <UsersDrawer :open="drawerOpen" :user="selectedUser" @close="closeDrawer"/>
</template>

<script setup>
import store from "../../../../store/index.js";
import {computed, inject, onMounted, ref, watch} from "vue";
import UsersDrawer from "./UsersDrawer.vue";
import {useRoute} from "vue-router";
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const user = computed(() => store.state.users.user)
const route = useRoute();
onMounted(() => {
    if(route.params.id && user.value?.id !== route.params.id){
        store.dispatch('users/getUser', route.params.id).then((res) => {
            setBreadcrumbs([
                { name: 'Settings', to: { name: 'Settings' }, current: false },
                { name: 'Employees', to: { name: 'UsersSetting' }, current: false },
                { name: res.data.data.full_name, to: {name: 'UserGeneral', params: {id: res.data.data.id}}, current: false },
                { name: 'General', to: '', current: true },

            ]);
        });
    }else{
        setBreadcrumbs([
            { name: 'Settings', to: { name: 'Settings' }, current: false },
            { name: 'Employees', to: { name: 'UsersSetting' }, current: false },
            { name: user.value?.full_name, to: {name: 'UserGeneral', params: {id: user.value?.id}}, current: false },
            { name: 'General', to: '', current: true },
        ]);
    }
})
watch(user, (newVal, oldVal) => {
    if (newVal) {
        setBreadcrumbs([
            { name: 'Settings', to: { name: 'Settings' }, current: false },
            { name: 'Employees', to: { name: 'UsersSetting' }, current: false },
            { name: newVal.full_name, to: '', current: false },
            { name: 'General', to: '', current: true },

        ]);
    }
})


const drawerOpen = ref(false);
const selectedUser = ref(null);

const openDrawer = (lead) => {
    selectedUser.value = lead
    drawerOpen.value = true;
};
const closeDrawer = () => {
    drawerOpen.value = false;
    selectedUser.value =null
};
</script>


