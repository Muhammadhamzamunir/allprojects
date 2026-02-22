<template>
    <div class="grid grid-cols-4 min-h-full place-items-center bg-white ">

        <!-- First Row -->
        <div class="w-full h-[calc(50vh-1.5rem)] overflow-y-auto">
            <div class="inline-block min-w-full p-2">
                <div class="bg-gray-100 px-3 py-3 flex justify-between">
                    <h2 class="font-semibold text-sm text-gray-900">Employee</h2>
                </div>
                <div class="px-2 flex flex-col space-y-2">
                    <router-link :to="{ name: 'ClockedEntriesReport' }"  class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500">Clock Entries</router-link>
                    <router-link :to="{ name: 'EmployeeHoursReport' }" class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500">Employee Hours</router-link>
                </div>
            </div>
        </div>

        <!-- First Row -->
        <div class="w-full h-[calc(50vh-1.5rem)] overflow-y-auto">
            <div class="inline-block min-w-full p-2">
                <div class="bg-gray-100 px-3 py-3 flex justify-between">
                    <h2 class="font-semibold text-sm text-gray-900">Inventory</h2>
                </div>
                <div class="px-2 flex flex-col space-y-2">
                    <router-link :to="{ name: 'LowStockReport' }"  class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500">Low Stock & Orders</router-link>
                </div>
            </div>
        </div>
    </div>
</template>
<script setup>
import {inject, onMounted} from "vue";

const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
onMounted(() => {
    if (setBreadcrumbs) {
        setBreadcrumbs([
            { name: 'Reports', to: {name: 'Reports'}, current: true },
        ]);
    }
});

</script>
