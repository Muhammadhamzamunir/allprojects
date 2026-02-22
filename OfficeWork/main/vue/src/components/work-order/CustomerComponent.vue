<template>
    <div class="rounded-lg  shadow-sm ring-1 ring-gray-900/5 w-full">
        <!-- Header Section -->
        <div class="w-full bg-gray-50 sm:rounded-lg px-3 py-2 sm:px-6 sm:py-4 md:flex md:items-center md:justify-between"
            :class="clientData?.client ? 'border-b border-gray-200' : ''">
            <dl class="flex w-full items-center text-sm gap-1 text-gray-600">
                <div class="flex items-center gap-x-2">
                    <button class="text-gray-400 flex items-center gap-1 hover:text-gray-500" @click="openClientDrawer">
                        <span class="sr-only">Search</span>
                        <MagnifyingGlassIcon class="h-6 w-5" aria-hidden="true" />
                        <h3 class="text-base mt-1 font-semibold leading-6 text-gray-900">
                            Client <span class="ml-1 text-red-600">*</span>
                        </h3>
                    </button>
                    <!-- <button v-if="clientData?.client" @click="removeClient" type="button"
                        class="flex items-center justify-center text-gray-400 hover:text-gray-500">
                        <span class="sr-only">Remove</span>
                        <TrashIcon class="h-5 w-5" aria-hidden="true" />
                    </button> -->
                </div>
                
                
            </dl>
        </div>

        <!-- Client Details Section -->
        <dl v-if="clientData?.client" class="py-4 px-6 text-sm">
            <div class=" text-gray-500 flex items-start lg:flex-row flex-col gap-x-6 gap-y-3">
                <!-- Left Info -->
                <div class="flex-1 space-y-1 text-sm font-normal text-gray-500">
                    <div class="flex items-center gap-2">
                        <span class="font-medium text-gray-900">
                            {{ clientData.client.clientable?.full_name || clientData?.client?.clientable?.first_name + ' ' + clientData?.client?.clientable?.last_name || 'Walk-In Customer' }}
                        </span>
                        <span v-if="clientData.client.business?.name"
                            class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">
                            {{ clientData.client.business?.name }}
                        </span>
                        <TruckIcon v-if="clientData.client.type === 'supplier'"
                            class=" size-5 inline-flex items-center" v-tooltip:top="'Supplier'" />
                    </div>

                    <p>
                        <span class="text-gray-800 ">Email:</span>
                        {{ clientData.client.clientable?.email || 'Not Provided' }}
                    </p>
                    <p>
                        <span class="text-gray-800">Phone:</span>
                        {{ clientData.client.clientable?.phone || 'Not Provided' }}
                    </p>
                    <p>
                        <span class="text-gray-800">Address:</span>
                        {{ formattedAddress || 'Not Provided' }}
                    </p>
                    <p class=" text-gray-800">
                        Total Balance:
                        <span
                            :class="clientData.client.clientable?.balance === 0 ? 'text-gray-500 font-normal' : 'text-red-500 font-semibold'">
                            {{ $formatAmount(clientData.client.clientable?.balance || 0) }}
                        </span>
                    </p>
                </div>

                <!-- Right Info -->
                <div class="flex-1 w-full">
                    <div v-if="clientData?.client"
                        class="ring-1 w-full ring-gray-100 py-2 px-3 rounded-md mb-1 bg-gray-100">
                        <div class="flex justify-between items-center text-sm">
                            <div>
                                <div v-if="clientData.id" class="text-gray-800 text-sm">
                                    Lead #{{ clientData.uid }}
                                    <p class="text-gray-500 text-sm font-normal">
                                        {{ formattedCreatedAt }} , {{ clientData.source }}
                                    </p>
                                </div>
                                <span v-else class="text-gray-800 text-sm">Lead</span>
                            </div>

                            <!-- Status & Source Select -->
                            <div class="flex gap-1">
                                <div v-if="!clientData.id && clientData.source" class="w-24">
                                    <select v-model="clientData.source" name="source"
                                        class="block w-full rounded-md border-0 px-2 py-1 text-xs text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600">
                                        <option v-for="source in sources" :key="source" :value="source">{{ source }}
                                        </option>
                                    </select>
                                </div>

                                <Listbox v-if="clientData.status" class="ml-2 inline-flex items-center" as="div"
                                    :model-value="clientData.status"
                                    @update:model-value="(value) => (clientData.status = value)">
                                    <ListboxLabel class="sr-only">Change Status</ListboxLabel>
                                    <div class="relative">
                                        <div class="inline-flex divide-x divide-white rounded-md shadow-sm">
                                            <div class="inline-flex items-center gap-x-1.5 rounded-l-md px-3 py-1 text-white shadow-sm"
                                                :style="{ backgroundColor: clientData.status.status_group.color }">
                                                <p class="text-xs font-semibold">{{ clientData.status.name }}</p>
                                            </div>
                                            <ListboxButton
                                                class="inline-flex items-center rounded-l-none rounded-r-md p-1 hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 focus:ring-offset-gray-50"
                                                :style="{ backgroundColor: clientData.status.status_group.color }">
                                                <ChevronDownIcon class="h-3 w-3 text-white" aria-hidden="true" />
                                            </ListboxButton>
                                        </div>

                                        <transition leave-active-class="transition ease-in duration-100"
                                            leave-from-class="opacity-100" leave-to-class="opacity-0">
                                            <ListboxOptions
                                                class="absolute right-0 z-10 mt-2 w-48 origin-top-right divide-y divide-gray-200 rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none max-h-64 overflow-y-auto">
                                                <li v-for="group in statusGroups" :key="group.name">
                                                    <h2
                                                        class="bg-gray-50 px-4 py-2 text-xs font-medium text-gray-900 border-b border-gray-200">
                                                        {{ group.name }}
                                                    </h2>
                                                    <ul class="text-sm text-gray-800">
                                                        <ListboxOption v-for="status in group.statuses"
                                                            :key="status.name" :value="status"
                                                            v-slot="{ active, selected }" as="template">
                                                            <li
                                                                :class="[active ? 'bg-gray-200 cursor-pointer' : '', 'select-none py-2 px-3 text-xs']">
                                                                <div class="flex justify-between">
                                                                    <span
                                                                        class="inline-flex items-center text-white justify-center rounded-md px-2 py-0.5 text-xs font-normal ring-1 ring-inset ring-gray-400/20"
                                                                        :style="{ backgroundColor: group.color }">
                                                                        {{ status.name }}
                                                                    </span>
                                                                    <CheckIcon v-if="selected"
                                                                        class="h-4 w-4 text-indigo-600"
                                                                        aria-hidden="true" />
                                                                </div>
                                                            </li>
                                                        </ListboxOption>
                                                    </ul>
                                                </li>
                                            </ListboxOptions>
                                        </transition>
                                    </div>
                                </Listbox>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </dl>
    </div>

    <!-- Attach Client Drawer -->
    <AttachClientDrawer apply="work_order" :open="customerDrawerOpen" :statusGroups="statusGroups" @reOpen="customerDrawerOpen = true"
        :leadData="JSON.parse(JSON.stringify(clientData || {}))" @close="closeClientDrawer" @customerCreated="applyClientFromDrawer" />
</template>

<script setup>
import {
    MagnifyingGlassIcon,
    TrashIcon
} from "@heroicons/vue/20/solid";
import { computed, defineAsyncComponent, ref } from "vue";
import store from "../../store";
import { Listbox, ListboxButton, ListboxLabel, ListboxOption, ListboxOptions } from "@headlessui/vue";
import {  ChevronDownIcon, CheckIcon, TruckIcon, } from "@heroicons/vue/24/outline/index.js";
const AttachClientDrawer = defineAsyncComponent(() =>
    import("../customers/AttachClientDrawer.vue")
);
const props = defineProps({
        statusGroups: {
            type: Array,
            required: true
        },
    })

const emit = defineEmits(['update:model']);

const customerDrawerOpen = ref(false);
const clientData = computed(() => store.state.workOrderDetail?.data?.lead);

const sources = ["phone", "email", "social media", "website", "carry-in", "referral", "other"];

/** Computed formatted address */
const formattedAddress = computed(() => {
    const addr = clientData.value?.client?.clientable || {};
    return [addr.address, addr.city, addr.state, addr.country, addr.post_code]
        .filter(Boolean)
        .join(", ");
});

/** Computed formatted creation date */
const formattedCreatedAt = computed(() =>
    clientData.value?.created_at
        ? new Date(clientData.value.created_at).toLocaleDateString("en-US", {
            year: "numeric",
            month: "short",
            day: "numeric",
            hour: "numeric",
            minute: "numeric"
        })
        : ""
);

function openClientDrawer(event) {
    event?.stopPropagation();
    customerDrawerOpen.value = true;
}

function closeClientDrawer() {
    customerDrawerOpen.value = false;
}

function applyClientFromDrawer(lead) {
    store.dispatch("workOrderDetail/updateWorkOrderValues", {lead});
    customerDrawerOpen.value = false;
}

function removeClient() {
    store.dispatch("workOrderDetail/updateWorkOrderValues", {lead: null});
}
</script>
