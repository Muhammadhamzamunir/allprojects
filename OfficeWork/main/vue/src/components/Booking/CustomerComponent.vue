<template>
    <div class="">
        <dt class="flex align-center">
            <ClientSearchDropDown @onSelect="selectCustomer" :filters="['customer', 'supplier']" />
        </dt>
        <dl v-if="clientData?.client?.id" class="text-sm">
            <div class=" text-gray-500 flex items-start flex-col gap-x-6 gap-y-3">
                <!-- Left Info -->
                <div class="rounded-lg border border-gray-200 bg-white mt-2 px-6 py-5 shadow-sm text-sm w-full">
                    <dt class="text-gray-900 flex items-center align-center flex-1">
                        <div class="flex items-center gap-2 mb-1 flex-1">
                            <span class="font-medium text-gray-900">
                                {{ clientData?.client?.clientable?.full_name || 'Walk-In Customer' }}
                            </span>
                            <span v-if="clientData.client.business?.name"
                                class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">
                                {{ clientData.client.business?.name }}
                            </span>
                            <TruckIcon v-if="clientData.client.type === 'supplier'"
                                class="size-5 inline-flex items-center" v-tooltip:top="'Supplier'" />
                        </div>
                        <div class="sm:ml-6 sm:mt-0 flex items-center gap-1" v-if="clientData.client.id">
                            <button type="button" @click="openCustomerDrawer()"
                                class=" flex items-center justify-center bg-white  text-gray-400 hover:text-gray-500">
                                <span class="sr-only">Edit</span>
                                <PencilSquareIcon class="h-5 w-5" aria-hidden="true" />
                            </button>
                            <button type="button" @click="removeCustomer"
                                class=" flex items-center justify-center bg-white  text-gray-400 hover:text-gray-500">
                                <span class="sr-only">Remove</span>
                                <TrashIcon class="h-5 w-5" aria-hidden="true" />
                            </button>
                        </div>
                    </dt>
                    <div class=" text-gray-500">
                        <span class="text-gray-800">Email: </span> {{ clientData.client.clientable.email ?? 'Not set' }}
                        <br /> <span class="text-gray-800">Phone: </span> {{clientData.client.clientable.phone ?? 'Not set' }}
                        <br /><span class="text-gray-800">Address: </span> {{clientData.client.clientable.address ?? 'Not set' }}
                        <br />
                        <span class="text-gray-800">Balance:
                            <span v-if="clientData.client.clientable.balance === 0"
                                class="text-sm font-normal text-gray-500">{{
                                    $formatAmount(clientData.client.clientable.balance ?? 0)
                                }}
                                </span>
                            <span v-else class="text-sm font-semibold text-red-500">{{
                                $formatAmount(clientData.client.clientable.balance ?? 0)
                            }}</span>
                        </span>
                    </div>
                </div>

                <!-- Right Info -->
                <div class="flex-1 w-full">
                    <div v-if="clientData?.client?.id"
                        class="ring-1 w-full ring-gray-100 py-2 px-3 rounded-md mb-1 bg-gray-100">
                        <div class="flex justify-between items-center text-sm">
                            <div>
                                <div v-if="clientData.id" class="text-gray-800 text-sm">
                                    Lead #{{ clientData.uid }}
                                    <p class="text-gray-500 text-sm font-normal whitespace-nowrap">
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
        <NewCustomerDrawer apply="booking" :open="customerDrawerOpen" :statusGroups="statusGroups"
            :leadData="JSON.parse(JSON.stringify(clientData.client || {}))" @close="closeCustomerDrawer"
            @clientCreated="selectCustomer" />
    </div>
</template>

<script setup>
import {
    MagnifyingGlassIcon, PencilSquareIcon,
    TrashIcon
} from "@heroicons/vue/20/solid/index.js";
import { computed, defineAsyncComponent, ref, watch } from "vue";
import store from "../../store/index.js";
import ClientSearchDropDown from '../reuseable/ClientSearchDropDown.vue'
import {
    Listbox, ListboxButton, ListboxLabel, ListboxOption, ListboxOptions
} from "@headlessui/vue";
import {
    UserCircleIcon,
    ChevronDownIcon,
    CheckIcon,TruckIcon
} from "@heroicons/vue/24/outline/index.js";
import NewCustomerDrawer from "../customers/NewCustomerDrawer.vue";
const props = defineProps(['statusGroups', 'defaultStatus'])
const customerDrawerOpen = ref(false);
const selectedLead = ref(null);
const customers = computed(() => store.state.customer.customers);
const clientData = computed(() => store.state.booking?.values?.lead);
const openCustomerDrawer = (lead = null, event) => {
    event?.stopPropagation();
    open.value = false;
    customerDrawerOpen.value = true;
};
const closeCustomerDrawer = () => {
    customerDrawerOpen.value = false;
};

let sources = ['phone', 'email', 'social media', 'website', 'carry-in', 'referral', 'other']
function applyClientFromDrawer(lead) {

}
const lead = computed(() => {
    let data_lead = store.state.booking.values.lead;
    return data_lead ?? null
});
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
const open = ref(false)
const customerDetails = ref(null)
const query = ref('')

function showCustomers() {
    open.value = true
}

function closeDialog() {
    open.value = false
}

function applyCustomerfromDrawer(customer) {
    console.log(customer, 'yu');
    if (selectedLead.value) {
        store.state.booking.values.customer = customer;
    } else {
        store.state.booking.values.customer = customer;
    }
    console.log(customer, 'yu');
    closeDialog();
}

function applyCustomer(customer) {
    const { leads, ...customerWithoutLeads } = customer;
    selected.value.customer = customerWithoutLeads;
    store.dispatch('workorder/applyCustomer', selected.value);
    closeDialog();
}

const showAddModal = ref(false)

function initialStates() {
    return {
        id: null,
        uid: 'New Lead',
        source: "lead",
        status: props.defaultStatus || { name: 'Loading...', status_group: { color: '#cccccc' } },
        employee: null,
        business_branch_id: null,
        lead_comment: '',
        customer: {
            id: null,
            customer_type: 'individual',
            first_name: "",
            last_name: null,
            store_credits: false,
            business_name: null,
            email: null,
            phone: null,
            secondary_phone: null,
            address: '',
            city: '',
            state: '',
            country: '',
            post_code: null,
        }

    }
}

let newLeadModel = ref(initialStates());

const selected = ref(newLeadModel.value)

watch(() => props.defaultStatus, (newVal, oldVal) => {
    newLeadModel.value.status = newVal;
}, { immediate: true });

function removeCustomer() {
    store.dispatch('booking/removeCustomer')
    // selected.value=initialStates()
    // console.log(newLeadModel)
}

function selectCustomer(customer) {
    const payload = {
        id: null,
        uid: 'New Lead',
        source: "phone",
        status: props.defaultStatus || { name: 'Loading...', status_group: { color: '#cccccc' } },
        employee: null,
        business_branch_id: null,
        lead_comment: '',
        client: customer
    }
    store.dispatch('booking/applyCustomerInBooking', payload)
}

</script>
