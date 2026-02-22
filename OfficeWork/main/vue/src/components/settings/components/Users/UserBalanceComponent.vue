<template>
    <div class="pb-6 ">
        <h2 class="text-base font-semibold leading-7 text-gray-900">Balances</h2>
        <p class="mt-1 text-sm leading-6 text-gray-500">View Employee balances</p>
    </div>
    <div class="pb-6 ">
                <h2 class="text-base font-semibold leading-7 text-gray-900">Balance</h2>
                <p class="mt-1 text-sm leading-6 text-gray-500">Manage employee balances</p>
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
                { name: 'Balance', to: '', current: true },

            ]);
        });
    }else{
        setBreadcrumbs([
            { name: 'Settings', to: { name: 'Settings' }, current: false },
            { name: 'Employees', to: { name: 'UsersSetting' }, current: false },
            { name: user.value?.full_name, to: {name: 'UserGeneral', params: {id: user.value?.id}}, current: false },
            { name: 'Balance', to: '', current: true },
        ]);
    }
})



</script>
