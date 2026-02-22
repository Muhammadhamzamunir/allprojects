<template>

    <div>
        <h2 class="text-base font-semibold leading-7 text-gray-900">Checklists</h2>
        <p class="mt-1 text-sm leading-6 text-gray-500">Manage and update checklists for work orders.</p>

        <ul role="list" class=" mt-6   text-sm leading-6">
            <li  class="grid grid-cols-2  gap-x-6  bg-gray-100">
                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Type</div>
                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                </div>
            </li>
            <li v-if="checkLists.length>0" v-for="type in checkLists" :key="type.id"
                class="grid grid-cols-2  gap-x-6 py-6 border-b border-gray-100">
                <div class="px-3  font-medium text-gray-900">{{ type.type }}</div>
                <div class="flex justify-end">
                    <button @click="openDrawer(type)" type="button"
                            class=" font-semibold text-indigo-600 hover:text-indigo-500 px-3">View
                    </button>
                </div>
            </li>
            <div v-if="checkLists.length <= 0" class="py-6 w-full flex justify-center items-center flex-col bg-gray-5 ">
                <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true"/>
                <p class="mt-4 font-semibold text-gray-900">No results found</p>
                <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
            </div>
        </ul>
        <button @click="openDrawer({})" v-has-permission="'create-checklists'"
                class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500 mt-4 mb-10"> + Add
            Checklist Group
        </button>

        <CheckListDrawer :open="drawerOpen" @close="closeDrawer"/>

    </div>
</template>

<script setup>
import {ref, computed, onMounted, watch, inject} from 'vue';
import CheckListDrawer from "../CheckLists/CheckListDawer.vue";
import {NoSymbolIcon} from "@heroicons/vue/24/outline/index.js";
import store from "../../../../store/index.js";
const setBreadcrumbs = inject('setBreadcrumbs');

onMounted(() => {
    setBreadcrumbs([
        { name: 'Settings', to: { name: 'Settings' }, current: false },
        { name: 'Checklists', to: { name: 'ChecklistsSetting' }, current: true },
    ]);
    store.dispatch('checklists/get').catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Error fetching Checklists' }, { root: true });
    });
});

const checkLists = computed(() => store.state.checklists.data)

watch(() => store.state.checklists.data, (newVal, oldVal) => {
    checkLists.value = newVal
})
const drawerOpen = ref(false);

const openDrawer = (selectedChecklistType) => {
    store.state.checklists.checklist = selectedChecklistType;
    drawerOpen.value = true;
};
const closeDrawer = () => {
    drawerOpen.value = false;
    store.state.checklists.checklist = {};
};

</script>
