<template>
    <div class="pb-6 ">
                <h2 class="text-base font-semibold leading-7 text-gray-900">Permissions</h2>
                <p class="mt-1 text-sm leading-6 text-gray-500">Manage employee permissions</p>
        {{ user.role?.permissions}}
<!--        <span v-for="(permission,key) in user.permissions" :key="permission.id" class="text-gray-600 font-md">-->
<!--                       <span v-if="key > 0">,</span> {{(permission.name)}}-->
<!--                    </span>-->
    </div>
  </template>
<script setup>
import { computed, onMounted, inject } from 'vue'
import { useRouter, useRoute } from 'vue-router'



import store from "../../../../store/index.js";
const setBreadcrumbs = inject('setBreadcrumbs')
const router = useRouter()
const route = useRoute()
const user = computed(() => store.state.users.user);
onMounted(() => {
    if(route.params.id && !Object.keys(user.value).length){
        store.dispatch('users/getUser', route.params.id).then((res) => {
            setBreadcrumbs([
                { name: 'Settings', to: { name: 'Settings' }, current: false },
                { name: 'Employees', to: { name: 'UsersSetting' }, current: false },
                { name: res.data.data.full_name, to: {name: 'UserGeneral', params: {id: res.data.data.id}}, current: false },
                { name: 'Permissions', to: '', current: true },

            ]);
        });
    }else{
        setBreadcrumbs([
            { name: 'Settings', to: { name: 'Settings' }, current: false },
            { name: 'Employees', to: { name: 'UsersSetting' }, current: false },
            { name: user.value?.full_name, to: {name: 'UserGeneral', params: {id: user.value?.id}}, current: false },
            { name: 'Permissions', to: '', current: true },
        ]);
    }
})


// const groupedPermissions = computed(() => {
//     const groups = user.role?.permissions.reduce((acc, permission) => {
//         if (!acc[permission.group_name]) {
//             acc[permission.group_name] = {
//                 group_name: permission.group_name,
//                 permissions: [],
//                 isChecked: false,
//             };
//         }
//         acc[permission.group_name].permissions.push(permission);
//         return acc;
//     }, {});
//
//     console.log(groups);
//     return Object.values(groups);
// });

</script>
