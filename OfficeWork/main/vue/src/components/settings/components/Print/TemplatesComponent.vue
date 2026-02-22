<template>
    <div class="pb-6 border-b border-gray-300">
        <h2 class="text-base font-semibold leading-7 text-gray-900">Print</h2>
        <p class="mt-1 text-sm leading-6 text-gray-500">Create and manage dynamic templates to print your documents.</p>
    </div>
    <div class="sm:hidden">
        <label for="tabs" class="sr-only">Select a tab</label>
        <select @change="switchTab($event)" id="tabs" name="tabs"
                class="block w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-base focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
            <option v-for="tab in tabs" :key="tab.name" :value="tab.name" :selected="tab.current">{{tab.name}}
            </option>
        </select>
    </div>
    <div class="hidden sm:block">
        <div class=" ">
            <nav class="border-b border-gray-300 -mb-px flex space-x-8" aria-label="Tabs">
                <a v-for="tab in tabs" :key="tab.name" @click.prevent="selectTab(tab)"
                   :class="[tab.current ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700', 'whitespace-nowrap border-b-2 px-1 cursor-pointer py-4 text-sm font-medium']"
                   :aria-current="tab.current ? 'page' : undefined">{{ tab.name }}</a>
            </nav>
        </div>
    </div>
    <div v-if="$equal(selectedTab.value, 'templates')">
        <PrintTemplatesComponent/>
    </div>
<!--    <div v-if="$equal(selectedTab.value, 'notification')">-->
<!--        <NotificationTemplatesComponent/>-->
<!--    </div>-->
</template>

<script setup>
import PrintTemplatesComponent from './PrintTemplatesComponent.vue'
import {computed, inject, onMounted, ref} from 'vue';
const tabs = ref([
    { name: 'Templates', value: 'templates',  current: true },
    // { name: 'Notification', value: 'notification',  current: false },
]);
const setBreadcrumbs = inject('setBreadcrumbs');
onMounted(() => {
    setBreadcrumbs([
        { name: 'Settings', to: { name: 'Settings' }, current: false },
        { name: 'Prints', to: { name: 'PrintsSetting' }, current: true },
    ]);
});
const selectedTab = computed(() => {
    return tabs.value.find(tab => tab.current);
});
function switchTab(event) {
    const selectedTabName = event.target.value;
    tabs.value.forEach(tab => {
        tab.current = tab.name === selectedTabName;
    });
}
function selectTab(selectedTab) {
    tabs.value.forEach(tab => {
        tab.current = tab.name === selectedTab.name;
    })
}




</script>

