<template>
    <div class="pb-6 ">
                <h2 class="text-base font-semibold leading-7 text-gray-900">History</h2>
                <p class="mt-1 text-sm leading-6 text-gray-500">View client history</p>
    </div>
  </template>
<script setup>
import { computed, onMounted, inject } from 'vue'
import { useRouter, useRoute } from 'vue-router'

import store from "../../store/index.js";
const setBreadcrumbs = inject('setBreadcrumbs')
const router = useRouter()
const route = useRoute()
const customer = computed(() => store.state.customer.customer)
onMounted(() => {
    if(route.params.id && customer.value?.id !== route.params.id){
        store.dispatch('customer/getCustomer', route.params.id).then((res) => {
            setBreadcrumbs([
                { name: 'Clients', to: { name: 'Customers' }, current: false },
                { name:  res.data.data?.clientable?.full_name, to: {name: 'CustomerGeneral', params: {id: res.data.data.id}}, current: false },
                { name:  'History', to: '', current: true },
            ]);
        });
    }else{
        setBreadcrumbs([
            { name: 'Clients', to: { name: 'Customers' }, current: false },
            { name:  customer.value?.clientable?.full_name, to: {name: 'CustomerGeneral', params: {id: customer.value.id}}, current: false },
            { name:  'History' , to: '', current: true },
        ]);
    }
})



</script>
