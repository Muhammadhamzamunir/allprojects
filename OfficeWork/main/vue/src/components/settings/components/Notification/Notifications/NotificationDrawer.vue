<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30" @close="closeDrawer">
            <div class="fixed inset-0" />
            <div class="fixed inset-0 overflow-hidden">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                        <TransitionChild as="template"
                                         enter="transform transition ease-in-out duration-500 sm:duration-700"
                                         enter-from="translate-x-full" enter-to="translate-x-0"
                                         leave="transform transition ease-in-out duration-500 sm:duration-700"
                                         leave-from="translate-x-0" leave-to="translate-x-full">
                            <DialogPanel class="pointer-events-auto w-screen max-w-2xl">
                                <form @submit.prevent="handleSubmit"
                                      class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl">
                                    <div class="flex-1">
                                        <!-- Header -->
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle class="text-base font-semibold leading-6 text-gray-900">
                                                       Notification
                                                    </DialogTitle>
                                                    <p class="text-sm text-gray-500">Edit and update notification.</p>
                                                </div>
                                                <div class="flex h-7 items-center">
                                                    <button type="button"
                                                            class="relative text-gray-400 hover:text-gray-500"
                                                            @click="closeDrawer">
                                                        <span class="absolute -inset-2.5" />
                                                        <span class="sr-only">Close panel</span>
                                                        <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="space-y-8 px-6 py-8">
                                            <!-- Name & Template at top -->
                                            <div class="space-y-4">
                                                <ValidatedInput type="text" name="name" label="Name"
                                                                placeholder="" v-model="model.name"
                                                                :isRequired="true" :client-validation-errors="v$.name.$errors"
                                                                :validation-errors="validation_errors?.name" />
                                                
                                                <div>
                                                    <Listbox as="div" v-model="model.template_id">
                                                        <ListboxLabel class="block text-sm font-medium leading-6 text-gray-900">Template <span class="text-red-500">*</span></ListboxLabel>
                                                        <div class="relative mt-2">
                                                            <ListboxButton  @click="handleClickTemplateInput" class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                <span class="block truncate">{{ model?.template?.name || 'Select template...' }}</span>
                                                                <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                                  <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                                </span>
                                                            </ListboxButton>
                                                            <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                                <ListboxOptions class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                    <ListboxOption  as="template" v-for="(event, key) in templates" :key="key" :value="event.id" v-slot="{ active, selected }">
                                                                        <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                            <span :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{ event?.name }}</span>
                                                                            <span v-if="selected" :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                                                <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                            </span>
                                                                        </li>
                                                                    </ListboxOption>
                                                                </ListboxOptions>
                                                            </transition>
                                                        </div>
                                                    </Listbox>
                                                    <p v-for="error in validation_errors.template_id" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                    <p v-for="(error, index) in v$.template_id.$errors" :key="index" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                                </div>
                                            </div>

                                            <!-- When this happens (Trigger) -->
                                            <div class="bg-white border border-gray-200 rounded-lg p-6 space-y-4">
                                                <div class="flex items-center gap-2">
                                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 font-semibold text-sm">1</span>
                                                    <h3 class="text-base font-semibold text-gray-900">When</h3>
                                                </div>
                                                
                                                <div class="space-y-4 pl-10">
                                                    <!-- Event Selection -->
                                                    <div>
                                                        <Listbox as="div" v-model="model.metadata.event">
                                                            <ListboxLabel class="block text-sm font-medium leading-6 text-gray-900">Event <span class="text-red-500">*</span></ListboxLabel>
                                                            <div class="relative mt-2">
                                                                <ListboxButton @click="handleClickEventInput" class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                    <span class="block truncate">{{ model.metadata.event || 'Select an event...' }}</span>
                                                                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                                      <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                                    </span>
                                                                </ListboxButton>
                                                                <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                                    <ListboxOptions class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                        <ListboxOption v-if="!eventsLoader" as="template" v-for="(type, key) in events" :key="key" :value="type.description" v-slot="{ active, selected }">
                                                                            <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                                <span :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{ type.description }}</span>
                                                                                <span v-if="selected" :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                                                    <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                                </span>
                                                                            </li>
                                                                        </ListboxOption>
                                                                        <ListboxOption v-if="eventsLoader" as="template" class="py-6">
                                                                            <Loader :isLoading="eventsLoader"/>
                                                                        </ListboxOption>
                                                                    </ListboxOptions>
                                                                </transition>
                                                            </div>
                                                        </Listbox>
                                                        <p v-for="error in validation_errors.event" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                        <p v-for="(error, index) in v$.metadata.event.$errors" :key="index" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                                    </div>

                                                    <!-- Entity Selection -->
                                                    <div v-if="model.metadata.event">
                                                        <Listbox as="div" v-model="model.metadata.entity">
                                                            <ListboxLabel class="block text-sm font-medium leading-6 text-gray-900">Entity <span class="text-red-500">*</span></ListboxLabel>
                                                            <div class="relative mt-2">
                                                                <ListboxButton @click="handleClickEntityInput" class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                    <span class="block truncate">{{ model.metadata.entity?.replace('_', ' ') || 'Select entity...' }}</span>
                                                                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                                      <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                                    </span>
                                                                </ListboxButton>
                                                                <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                                    <ListboxOptions class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                        <ListboxOption as="template" v-for="(event, key) in allowedEntitiesForSelectedEvent" :key="key" :value="event" v-slot="{ active, selected }">
                                                                            <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                                <span :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{ event?.replace('_', ' ') }}</span>
                                                                                <span v-if="selected" :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                                                    <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                                </span>
                                                                            </li>
                                                                        </ListboxOption>
                                                                    </ListboxOptions>
                                                                </transition>
                                                            </div>
                                                        </Listbox>
                                                        <p v-for="error in validation_errors.entity" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                        <p v-for="(error, index) in v$.metadata.entity.$errors" :key="index" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                                    </div>

                                                    <!-- Status Selection -->
                                                    <div v-if="statusInputVisible">
                                                        <Listbox as="div" v-model="model.metadata.status">
                                                            <ListboxLabel class="block text-sm font-medium leading-6 text-gray-900">Status <span class="text-red-500">*</span></ListboxLabel>
                                                            <div class="relative mt-2">
                                                                <ListboxButton @click="handleClickStatusInput" class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                    <span class="block truncate">{{ model.metadata?.status?.name || 'Select status...' }}</span>
                                                                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                                      <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                                    </span>
                                                                </ListboxButton>
                                                                <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                                    <ListboxOptions class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                        <li v-for="(group, key) in workorderStatusGroups" :key="key">
                                                                            <h2 class="bg-gray-50 px-4 py-2 text-sm font-medium text-gray-900 cursor-default border-b border-gray-200">
                                                                                {{ group.name }}
                                                                            </h2>
                                                                            <ul class="text-sm text-gray-800">
                                                                                <ListboxOption as="template" v-for="(s, key) in group.statuses" :key="key" :value="s" v-slot="{ active, selected }">
                                                                                    <li :value="s.id" :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'cursor-default select-none py-2 pl-3 pr-9']">
                                                                                        <div class="flex flex-col">
                                                                                            <div class="flex justify-between items-center">
                                                                                                <span class="inline-flex items-center justify-center rounded-md bg-gray-400/10 px-2 py-0.5 text-xs font-normal text-white ring-1 ring-inset ring-gray-400/20" :style="{ backgroundColor: group.color }">{{ s.name }}</span>
                                                                                                <span v-if="s.name === model.metadata?.status?.name" :class="[active ? 'text-white' : 'text-indigo-600']">
                                                                                                    <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                                                </span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </li>
                                                                                </ListboxOption>
                                                                            </ul>
                                                                        </li>
                                                                        <ListboxOption v-if="statusLoader" as="template" class="py-6">
                                                                            <Loader :isLoading="statusLoader"/>
                                                                        </ListboxOption>
                                                                    </ListboxOptions>
                                                                </transition>
                                                            </div>
                                                        </Listbox>
                                                        <p v-for="error in validation_errors.status" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                        <p v-for="(error, index) in v$.metadata.status.$errors" :key="index" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Recipient Section -->
                                            <div class="bg-white border border-gray-200 rounded-lg p-6 space-y-4">
                                                <div class="flex items-center gap-2">
                                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 font-semibold text-sm">2</span>
                                                    <h3 class="text-base font-semibold text-gray-900">Recipient</h3>
                                                </div>
                                                
                                                <div class="space-y-4 pl-10">
                                                    <!-- For Selection -->
                                                    <div>
                                                        <Listbox as="div" v-model="model.for">
                                                            <ListboxLabel class="block text-sm font-medium leading-6 text-gray-900">For <span class="text-red-500">*</span></ListboxLabel>
                                                            <div class="relative mt-2">
                                                                <ListboxButton class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                    <span class="block truncate">{{ model.for || 'Select...' }}</span>
                                                                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                                        <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                                    </span>
                                                                </ListboxButton>
                                                                <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                                    <ListboxOptions class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                        <ListboxOption as="template" v-for="(event, key) in fors" :key="key" :value="event" v-slot="{ active, selected }">
                                                                            <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                                <span :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{ event }}</span>
                                                                                <span v-if="selected" :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                                                    <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                                </span>
                                                                            </li>
                                                                        </ListboxOption>
                                                                    </ListboxOptions>
                                                                </transition>
                                                            </div>
                                                        </Listbox>
                                                        <p v-for="error in validation_errors.for" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                        <p v-for="(error, index) in v$.for.$errors" :key="index" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                                    </div>

                                                    <!-- Assigned To -->
                                                    <div v-if="employeeInputVisible">
                                                        <Listbox as="div" v-model="model.metadata.assigned_user_id">
                                                            <ListboxLabel class="block text-sm font-medium leading-6 text-gray-900">Assigned To <span class="text-red-500">*</span></ListboxLabel>
                                                            <div class="relative mt-2">
                                                                <ListboxButton class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                    <span class="block truncate">{{
                                                                        employees.find((emp)=>emp.id === model.metadata?.assigned_user_id)?.full_name || 'Select employee...'
                                                                    }}</span>
                                                                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                                        <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                                    </span>
                                                                </ListboxButton>
                                                                <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                                    <ListboxOptions class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                        <ListboxOption as="template" v-for="(employee, key) in employees" :key="key" :value="employee.id" v-slot="{ active, selected }">
                                                                            <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative group cursor-default select-none py-2 pl-3 pr-9']">
                                                                                <div class="flex items-center gap-2">
                                                                                    <img v-if="employee?.image?.content" :src="employee?.image?.content" alt="" class="inline-flex object-cover h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                                                                                    <span v-if="!employee?.image?.content" class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                                                                                        <span class="text-xs font-medium leading-none text-white p-1">{{employee?.name_prefix ?? 'WC' }}</span>
                                                                                    </span>
                                                                                    <div>
                                                                                        <span :class="[selected ? 'font-semibold' : 'font-medium', 'block truncate font-medium']">
                                                                                            {{employee.full_name}}
                                                                                        </span>
                                                                                        <p class="text-xs text-gray-600 group-hover:text-white" :class="[active ? 'text-white': '']" aria-hidden="true">{{ employee?.role?.name}}</p>
                                                                                    </div>
                                                                                </div>
                                                                                <span v-if="selected" :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                                                    <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                                </span>
                                                                            </li>
                                                                        </ListboxOption>
                                                                    </ListboxOptions>
                                                                </transition>
                                                            </div>
                                                        </Listbox>
                                                        <p v-for="(error, index) in v$.metadata.assigned_user_id.$errors" :key="index" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Send As Section -->
                                            <div class="bg-white border border-gray-200 rounded-lg p-6 space-y-4">
                                                <div class="flex items-center gap-2">
                                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 font-semibold text-sm">3</span>
                                                    <h3 class="text-base font-semibold text-gray-900">Send As</h3>
                                                </div>
                                                
                                                <div class="space-y-4 pl-10">
                                                    <div>
                                                        <label class="block text-sm font-medium leading-6 text-gray-900 mb-2">Delivery Method <span class="text-red-500">*</span></label>
                                                        <div class="flex gap-4">
                                                            <label class="inline-flex items-center">
                                                                <input type="radio" v-model="model.metadata.send_as" value="email" class="text-indigo-600 checked:border-indigo-600" />
                                                                <span class="ml-3 block text-sm/6 font-medium text-gray-900">Email</span>
                                                            </label>
                                                            <label class="inline-flex items-center">
                                                                <input type="radio" v-model="model.metadata.send_as" value="sms" class="text-indigo-600 checked:border-indigo-600" />
                                                                <span class="ml-3 block text-sm/6 font-medium text-gray-900">SMS</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Footer -->
                                    <div class="flex-shrink-0 border-t border-gray-200 px-6 py-5 sm:px-8">
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <button type="button" v-if="model.id" @click="deleteNotification" class="rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                                                    Delete
                                                </button>
                                            </div>
                                            <div class="flex justify-end space-x-3">
                                                <button type="button" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50" @click="closeDrawer">
                                                    Cancel
                                                </button>
                                                <button type="submit" class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                                    Save
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                </form>
                            </DialogPanel>
                        </TransitionChild>
                    </div>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

<script setup>
import {ref, watch, computed, reactive, nextTick} from 'vue';
const props = defineProps(['open', 'selectedType', 'templateType']);
const emit = defineEmits(['close', 'documentTypeCreated']);
import store from '../../../../../store/index.js';
import { required, helpers } from '@vuelidate/validators';
import ValidatedInput from '../../../../reuseable/form/inputs/ValidatedInput.vue';
import {
    Dialog,
    DialogPanel,
    DialogTitle,
    Listbox,
    ListboxButton,
    ListboxLabel,
    ListboxOption,
    ListboxOptions,
    TransitionChild,
    TransitionRoot
} from '@headlessui/vue';
import { XMarkIcon, ChevronUpDownIcon } from '@heroicons/vue/24/outline';
import { useVuelidate } from '@vuelidate/core';
import Loader from "../../../../reuseable/Loader.vue";
import {CheckIcon} from "@heroicons/vue/20/solid/index.js";
const events = computed(() => store.state.printDocument.events);
const statusLoader = ref(false);
const statusInputVisible = ref(false);
const employeeInputVisible = ref(false);
let workorderStatusGroups = ref([]);
let employees = computed(()=> store.state.users.data)
let statusGroupsArray = computed((() => store.state.statusGroup.data))
const templates = computed(() => store.state.printDocument.documentTypes);
watch(() => store.state.statusGroup.data, (newVal, oldVal) => {
    workorderStatusGroups.value = {
        ...JSON.parse(JSON.stringify(newVal))
    }
})
const closeDrawer = () => {
    Object.assign(model, initialStates());
    validation_errors.value = {};
    v$.value.$reset();
    emit('close');
};
const fors = ['customer', 'employee', 'vendor']
function initialStates() {
    return {
        id: null,
        name: '',
        html: ' ',
        for: null,
        template_id: null,
        type:'notification',
        template: null,
        metadata: {
           entity: null,
           event: null,
           status:null,
           assigned_user_id: null,
           send_as: 'email',
        }
    };
}

const model = reactive(initialStates());

const allowedEntitiesForSelectedEvent = computed(() => {
    const matchedEvent = Object.values(events.value).find(
        (event) => event.description === model.metadata.event
    );
    return matchedEvent ? matchedEvent.allowed_entities : [];
});

watch([()=>model.metadata.event, ()=>model.metadata.entity], (newVal)=>{
    const matchedEvent = Object.values(events.value).find(
        (event) => event.description === model.metadata.event
    );
    statusInputVisible.value = !!(matchedEvent && matchedEvent.inputs && matchedEvent.inputs.status);
    employeeInputVisible.value = !!(matchedEvent && matchedEvent.inputs && matchedEvent.inputs.assigned_user_id);

})
const stopRestingValues = ref(false);
watch(() => props.selectedType, async (newVal) => {
    if (newVal) {
        stopRestingValues.value = true;
        Object.assign(model, JSON.parse(JSON.stringify(newVal)));
        model.template_id = newVal?.template?.id;
        // model.template = newVal?.template;
        console.log(newVal)
        nextTick(()=>{
            if(model.metadata.status){
                statusInputVisible.value = true;
            }else if(model.metadata.assigned_user_id){
                employeeInputVisible.value = true;
            }
            stopRestingValues.value = false;
        });


    }
});
watch(() => model.template_id, (newVal, oldVal) => {
    if(newVal && templates.value.length > 0){
        const temp = templates.value.find((i)=> i.id === newVal)
        model.template =  {id: temp.id, name: temp.name}
    }else{
        model.template = props.selectedType?.template ??  null
    }
})
function handleClickEntityInput(){
    if(props.selectedType && allowedEntitiesForSelectedEvent.value.length === 0){
        getEvents()
    }

}
function handleClickEventInput(){
    getEvents()
}
function handleClickTemplateInput(){
    getTemplates()
}

watch(() => model.metadata.entity, (newVal) => {
    if (newVal) {
        if(!stopRestingValues.value){
        validation_errors.value.entity = [];
        model.metadata.assigned_user_id = null;
        model.metadata.status = null;}
        getStatues();
    }
});
watch(()=>model.metadata.status, (newVal)=>{
    if(newVal){
        validation_errors.value.status = []
    }
})
watch(() => model.metadata.event, (newVal) => {
   if(!stopRestingValues.value){
       model.metadata.entity = null;
       model.metadata.status = null;
       model.metadata.assigned_user_id = null;

       statusInputVisible.value = false;
       employeeInputVisible.value = false;

       validation_errors.value.entity = [];
       validation_errors.value.event = [];
       validation_errors.value.status = [];
   }
});

const rules = computed(() => ({
    name: { required: helpers.withMessage('Name is required', required) },
    for: { required: helpers.withMessage('For is required', required) },
    template_id: { required: helpers.withMessage('Template is required', required) },
    metadata: {
        entity: { required: helpers.withMessage('Entity is required', required) },
        event: { required: helpers.withMessage('Event is required', required) },
        status: statusInputVisible.value
            ? { required: helpers.withMessage('Status is required', required) }
            : {},
        assigned_user_id: employeeInputVisible.value
            ? { required: helpers.withMessage('Assigned user is required', required) }
            : {},
    }
}));


const v$ = useVuelidate(rules, model);
const validation_errors = ref({});

const handleSubmit = async () => {
    const result = await v$.value.$validate();
    if (result) {
        store.dispatch('notification_template/createOrUpdateDocumentType', model)
            .then((res) => {
                store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
                emit('documentTypeCreated', res.data?.data);
                closeDrawer();
            })
            .catch(error => {
                if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
                    validation_errors.value = error.response.data.errors;
                } else {
                    console.error('Error:', error.message || 'Unknown error');
                }
                store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
            });
    }
};
const eventsLoader = ref(false);
function getEvents(){
    eventsLoader.value = true;
    store.dispatch('printDocument/getEvents', {url: `/named-events?available_for=notification`}).then((res)=>{
    }).catch(() => {
        store.dispatch("notification/showErrorNotification", { message: "Something went wrong" }, { root: true });
    }).finally(() => {
        eventsLoader.value = false;
    });
}
function getTemplates() {
    store.dispatch('printDocument/getDocumentTypes', {url: `/templates?type=notification`}).then((res)=>{
    }).catch(() => {
        store.dispatch("notification/showErrorNotification", { message: "Something went wrong" }, { root: true });
    });
}
function getStatues(){
    statusLoader.value = true
    const type = model.metadata.entity === 'lead' ? 'leads' : model.metadata.entity === 'quote' ? 'estimate' : model.metadata.entity;
    store.dispatch('statusGroup/get', {url: `/status-groups?groupable_type=${type}&is_visible=true`}).finally(()=>{
        statusLoader.value = false
    })
}

function deleteNotification(){
    store.dispatch('notification_template/deleteMessageNotification', model.id).then((res)=>{
        emit('documentTypeCreated', res?.data?.data);
        closeDrawer();
        store.dispatch('notification/showSuccessNotification', { message: 'Deleted Successfully' }, { root: true });
    }).catch(()=>{
        store.dispatch('notification/showErrorNotification', { message: 'Error deleting Registery' }, { root: true });
    })
}
</script>

