<template>
    <div class="pb-6 ">
        <h2 class="text-base font-semibold leading-7 text-gray-900">Leads</h2>
        <p class="mt-1 text-sm leading-6 text-gray-500">View client leads</p>
    </div>
    <div class="pb-6 overflow-x-auto">
        <table class="w-full table-auto">
            <thead class="bg-gray-100">
            <tr class="text-sm leading-6 text-gray-900 border-b border-gray-900/5">
                <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold text-gray-900">
                    <span>ID#</span>
                </th>
                <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                    Status
                </th>
                <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                    Type
                </th>
                <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                    Employee
                </th>
                <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                    Note(s)
                </th>
            </tr>
            </thead>
            <tbody>
            <tr v-if="customer?.leads?.length > 0" v-for="lead in customer.leads"  :key ="lead.id"   class="border-b py-3.5 border-gray-900/10">

                <td class="px-3 py-5 text-sm text-gray-900 ">
                    <span class=" text-sm font-medium text-gray-900">{{ lead.uid }}</span>
                </td>
                <td class="">
                    <div class="px-3 text-sm text-gray-500">
                        <div class="inline-flex items-center gap-x-1.5 rounded-md bg-indigo-600 px-3 py-1 text-white shadow-sm" :style="{ backgroundColor: lead.status.status_group.color }">
                        <p class="text-xs font-semibold">{{  (lead.status.name) }} </p>
                    </div>
                    </div>
                </td>
                <td class="">
                    <div class="px-3 text-sm text-gray-500">{{ (lead?.source) }}</div>
                </td>
                <td class="">
                    <div class="px-3 text-sm text-gray-500">{{ (lead?.employee?.full_name) }}</div>
                </td>
                <td class="px-4 py-5 text-sm text-gray-500 ">{{lead.lead_comment}}</td>
            </tr>
            </tbody>
        </table>
        <div v-if="customer?.leads?.length === 0" class="border-b border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
            <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
            <p class="mt-4 font-semibold text-gray-900">No results found</p>
            <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
        </div>

    </div>
</template>
<script setup>
import { computed, onMounted, inject } from 'vue'
import { useRouter, useRoute } from 'vue-router'

import store from "../../store/index.js";
import {NoSymbolIcon} from "@heroicons/vue/24/outline/index.js";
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
                { name:  'Leads', to: '', current: true },
            ]);
        });
    }else{
        setBreadcrumbs([
            { name: 'Clients', to: { name: 'Customers' }, current: false },
            { name:  customer.value?.clientable?.full_name, to: {name: 'CustomerGeneral', params: {id: customer.value.id}}, current: false },
            { name:  'Leads' , to: '', current: true },
        ]);
    }
})



</script>
