<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-40" @close="closeDrawer">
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
                                <form class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl"
                                      @submit.prevent="saveLead">
                                    <div class="flex-1" @click="handleBlur2">

                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle class="text-base font-semibold leading-6 text-gray-900">
                                                        {{ model.uid ? 'Asset '+model.uid : ' Add Asset' }}
                                                    </DialogTitle>
                                                    <p class="text-sm text-gray-500">Add asset details and issues for the work order.</p>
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
                                        <div class="relative mt-6 flex-1 px-4 sm:px-6">
                                            <div class="mb-6">
                                                <div>
                                                    <div class="col-span-6 mt-6 col-start-1">
                                                        <label for="vendor" class="block text-sm font-medium leading-6 text-gray-900">Asset Against <span class="text-red-600 text-[15px]">*</span></label>
                                                        <div class="w-full mt-2">
                                                            <label for="desktop-search-candidate" class="sr-only">Search</label>
                                                            <div class="flex rounded-md shadow-sm">
                                                                <div class="relative flex-grow focus-within:z-10" >
                                                                    <div class="relative "  >
                                                                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                                                            <MagnifyingGlassIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                                        </div>
                                                                        <input
                                                                            v-model="queryForCustomer"
                                                                            @click.stop="showDropdown = true "
                                                                            class="hidden w-full  rounded-md border-0 py-1.5 pl-10 text-sm leading-6 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:block"
                                                                            placeholder="Search Customer by Name, Email, Phone ..."
                                                                            autocomplete="off"
                                                                        />
                                                                        <button
                                                                            type="button"
                                                                            @click.stop="toggleDropdown"
                                                                            class="absolute inset-y-0 right-0 flex items-center rounded-r-md px-2 focus:outline-none"
                                                                        >
                                                                            <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                                        </button>
                                                                        <div  v-if="showDropdown" ref="dropdownRef" @scroll="handlePaginatedScroll" class="absolute z-10 mt-1 max-h-72  w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                            <div v-if="!isLoading && filteredCustomers.length > 0" v-for="person in filteredCustomers" :key="person.id" :value="person"  >
                                                                                <div  :class="['group flex  select-none items-center rounded-md p-2 cursor-pointer',  'hover:bg-gray-100 hover:text-gray-900']" @click="selectCustomer(person) ">
                                                                                <span class="inline-flex min-h-8 min-w-8 max-h-8 max-w-8 items-center justify-center rounded-full bg-gray-500">
                                                                                    <span class="text-sm font-medium leading-none text-white">{{ person.name_prefix}}</span>
                                                                                </span>
                                                                                    <div class="ml-3 flex-auto divide-x divide-gray-200 flex gap-x-2">
                                                                                        <span class="truncate">{{ (person.full_name) }} <span v-if="person?.business_name" class="ml-2 inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">{{person?.business_name }}</span> </span>
                                                                                        <span v-if="person.email" class="pl-2 text-gray-500">{{ (person.email) }}</span>
                                                                                        <span v-if="person.phone" class="pl-2 text-gray-500">{{ (person.phone) }}</span>
                                                                                    </div>
                                                                                    <ChevronRightIcon  class="group-hover:block hidden ml-3 h-5 w-5 flex-none text-gray-400" aria-hidden="true" />
                                                                                </div>
                                                                            </div>
                                                                            <div v-if="filteredCustomers.length === 0 && !isLoading" class="py-6 w-full flex justify-center items-center flex-col">
                                                                                <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                                                                                <p class="mt-4 font-semibold text-gray-900">No results found</p>
                                                                                <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
                                                                            </div>
                                                                            <div v-if="isLoading || isAPIInProgress" class="py-6 w-full flex justify-center items-center flex-col " :class="[isAPIInProgress ? '' : 'min-h-48']">
                                                                                <Loader  :isLoading="true" />
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <p v-if="customerRequiredErrorMsg" :key="customerRequiredErrorMsg" class="mt-2 text-sm text-red-600">Asset Against field is required</p>
                                                        </div>

                                                        <div v-if="selectedCustomer" class="rounded-lg border border-gray-200 bg-white mt-2 px-6 py-5 shadow-sm text-sm">
                                                            <dt class="text-gray-900 flex items-center align-center">
                                                                <div class="flex flex-1 items-center">
                                                                    <UserGroupIcon class="h-6 w-5 mr-2 text-gray-400" aria-hidden="true" />
                                                                    <span> {{ (selectedCustomer.full_name !== ' ' ? selectedCustomer.full_name : selectedCustomer.business_name)  }}</span>

                                                                </div>
                                                                <div class="sm:ml-6 sm:mt-0 sm:flex-shrink-0">
                                                                    <button type="button" @click="selectedCustomer = null" class="-m-2.5 flex items-center justify-center bg-white p-2.5 text-gray-400 hover:text-gray-500">
                                                                        <span class="sr-only">Remove</span>
                                                                        <TrashIcon class="h-5 w-5" aria-hidden="true" />
                                                                    </button>
                                                                </div>
                                                            </dt>
                                                            <dd class="mt-2 text-gray-500">
                                                                <span class="text-gray-800">Email: </span>  {{ selectedCustomer.email ?? 'Not set'  }}
                                                                <br /> <span class="text-gray-800">Phone: </span>  {{ selectedCustomer.phone ?? 'Not set' }}
                                                                <br /><span class="text-gray-800">Address: </span>  {{ selectedCustomer.address ?? 'Not set' }}
                                                                <br /><span class="text-gray-800">Balance:
                                                                    <span v-if="selectedCustomer.balance === 0 " class="text-sm font-normal text-gray-500">{{ $formatAmount(selectedCustomer.balance ?? 0) }}</span>
                                                                    <span v-else class="text-sm font-semibold text-red-500">{{ $formatAmount(selectedCustomer.balance ?? 0) }}</span>
                                                                </span>
                                                                <br />
                                                            </dd>
                                                        </div>
                                                    </div>
                                                    <div class="col-span-6 sm:flex sm:items-center sm:justify-between mt-6">
                                                        <div class="mt-3 sm:mt-0 w-full">
                                                            <label for="desktop-search-candidate" class="block text-sm font-medium leading-6 text-gray-900 mb-2.5">Serial Number <span class="text-red-600 text-[15px]">*</span> </label>
                                                            <div class="flex rounded-md shadow-sm">
                                                                <div class="relative flex-grow focus-within:z-10" >
                                                                    <div class="relative" ref="popoverEmployee">
                                                                        <div class="flex">
                                                                            <div class="flex-auto relative" >
                                                                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                                                                    <MagnifyingGlassIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                                                </div>
                                                                                <input
                                                                                    type="text"
                                                                                    v-model="model.serial_number"
                                                                                    @input="serialNumberSearchQuery = $event.target.value"
                                                                                    @focus="searchAssetFocused = true"
                                                                                    @blur="handleBlur"
                                                                                    class="hidden w-full rounded-l-md border-0 py-1.5 pl-10 text-sm leading-6 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:block"
                                                                                    placeholder="Search OR add a new serial number..."
                                                                                    autocomplete="off"
                                                                                />
                                                                                <button
                                                                                    type="button"
                                                                                    class="absolute inset-y-0 right-0 flex items-center px-2 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                                                                                >
                                                                                    <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                                                </button>

                                                                            </div>

                                                                            <button
                                                                                :disabled="isButtonDisabled"
                                                                                @click="generateSerialNumber"
                                                                                type="button"
                                                                                class="relative -ml-px inline-flex items-center gap-x-1.5 rounded-r-md px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">
                                                                                <PlusIcon class="-ml-0.5 h-5 w-5 text-gray-400" aria-hidden="true" /> Auto Generate
                                                                            </button>

                                                                        </div>

                                                                        <div v-if="filteredAssets.length > 0 && !assetLoading" class="absolute z-10 mt-1 max-h-48 w-full   overflow-y-scroll rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                            <div v-for="asset in filteredAssets" :key="asset.id" @click="selectAsset(asset)" class="group flex justify-between select-none items-center rounded-md p-2 cursor-pointer  hover:bg-gray-100">

                                                                                <div class="ml-3 h-8 flex items-center  ">
                                                                                    <div class=" inline-flex gap-1" v-for="(item,key) in asset?.directories">
                                                                                        <span v-if="key > 0"  class="mr-1"> {{ (item.name) }}  </span>
                                                                                    </div>
                                                                                    <span class="ml-2 pl-3 border-l border-gray-200 truncate text-gray-500">{{ (asset.serial_number) }}</span>
                                                                                    <span class="ml-2 pl-3 border-l border-gray-200 truncate text-gray-500 whitespace-nowrap">{{ (asset?.customer?.full_name) }} <span v-if="asset?.customer?.business_name" class="ml-2 inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">{{asset?.customer?.business_name }}</span> </span>
                                                                                </div>
                                                                                <ChevronRightIcon class="ml-3 group-hover:block hidden h-6 w-6 flex-none text-gray-400" aria-hidden="true" />
                                                                            </div>
                                                                        </div>
                                                                        <div v-if="assetLoading && searchAssetFocused" class="py-6 w-full flex justify-center items-center flex-col " :class="[assetLoading ? '' : 'min-h-48']">
                                                                            <Loader  :isLoading="assetLoading" />
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                    <p v-if="serialNumberErrorMsg"  class="mt-2 text-sm text-red-600">Serial number is required.</p>
                                                    <div class="relative col-span-6 my-6" ref="scroll_ref">
                                                        <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                                            <div class="w-full border-t border-gray-300" />
                                                        </div>
                                                        <div class="relative flex justify-center">
                                                                    <span class="bg-white px-2 text-sm text-gray-500"> Device/Assets
                                                                        Information</span>
                                                        </div>
                                                    </div>
                                                    <nav class="flex pb-6 w-full" aria-label="Breadcrumb">
                                                        <ol role="list" class="flex items-center space-x-2 justify-between w-full">
                                                            <div class="flex space-x-4 flex-wrap max-w-[75%]">
                                                                <li v-for="(page, key) in directories" :key="key" >
                                                                    <div class="flex items-center cursor-pointer" @click="handleNavigation(page)">
                                                                        <ChevronRightIcon v-if="key > 0" class="h-4 w-4 flex-shrink-0 text-gray-400" aria-hidden="true" />
                                                                        <a :class="[' text-xs font-medium hover:text-gray-700', page.current ? 'text-gray-900' : 'text-gray-500', key>0 ?'ml-2':'']" :aria-current="page.current ? 'page' : undefined">{{ page.name }}</a>
                                                                    </div>
                                                                </li><span class="text-red-600 text-[15px] relative -left-2 -mt-1">*</span>
                                                            </div>
                                                            <input type="search" placeholder="Search..." v-model="query"     @input="searchAssets"   class="w-36 rounded-md border-0 py-1.5 pl-3 text-sm leading-6 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:block">
                                                        </ol>
                                                    </nav>
                                                    <div class="flex-none text-center max-h-96 overflow-y-scroll py-3 px-2" v-if="!selectedRegistery">
                                                        <ul role="list" class="grid grid-cols-1 gap-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3">
                                                            <li @click="openRegistryDrawer"  class="col-span-1 flex flex-col cursor-pointer divide-y divide-gray-200 rounded-lg bg-white text-center shadow-lg hover:ring-2 hover:ring-indigo-500">
                                                                <div class="flex flex-1 flex-col p-2 ">
                                                                    <PlusIcon class="mx-auto h-12 w-12 flex-shrink-0 text-gray-400" aria-hidden="true" />
                                                                    <h3 class="mt-2 text-sm font-medium">Create New</h3>
                                                                </div>
                                                            </li>
                                                            <li   :class="[finalSelectedRegistery?.id===registory.id ? 'ring-2 ring-indigo-500':'']" @click="()=> handleRegisteryClick(registory)"  v-for="registory in filteredRegisteries.sort((a,b)=>a.name.localeCompare(b.name))" :key="registory.id" class="col-span-1 flex flex-col cursor-pointer divide-y divide-gray-200 rounded-lg bg-white text-center shadow-lg hover:ring-2 hover:ring-indigo-500">
                                                                <div class="flex flex-1 flex-col p-2 ">
                                                                    <img class="mx-auto h-16 w-16 flex-shrink-0 rounded" :class="[registory.image?.content ? 'object-cover' : 'object-contain']" :src="registory.image?.content ?? placeholderImage" alt="" />
                                                                    <h3 class="mt-2 text-sm font-medium">{{ registory.name }}</h3>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div class="flex-none text-center max-h-96 overflow-y-scroll py-3 px-2" v-if="selectedRegistery">

                                                        <ul role="list" class="grid grid-cols-1 gap-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3">
                                                            <li v-if="directories.length < 5" @click="openRegistryDrawer"  class="col-span-1 flex flex-col cursor-pointer divide-y divide-gray-200 rounded-lg bg-white text-center shadow-lg hover:ring-2 hover:ring-indigo-500">
                                                                <div class="flex flex-1 flex-col p-2 ">
                                                                    <PlusIcon class="mx-auto h-12 w-12 flex-shrink-0 text-gray-400" aria-hidden="true" />
                                                                    <h3 class="mt-2 text-sm font-medium">Create New</h3>
                                                                </div>
                                                            </li>
                                                            <li v-for="registory in (selectedRegistery?.children.filter(child =>
                                                                                                                                    query === '' || child.name.toLowerCase().includes(query.toLowerCase()))).sort((a,b)=>a.name.localeCompare(b.name))"
                                                                :key="registory.id"
                                                                @click="handleRegisteryClick(registory)"
                                                                :class="[finalSelectedRegistery?.id===registory.id ? 'ring-2 ring-indigo-500':'']"
                                                                class="col-span-1 flex flex-col cursor-pointer divide-y divide-gray-200 rounded-lg bg-white text-center shadow-lg hover:ring-2 hover:ring-indigo-500">
                                                                <div class="flex flex-1 flex-col p-2">
                                                                    <img class="mx-auto h-16 w-16 flex-shrink-0 rounded" :class="[registory.image?.content ? 'object-cover' : 'object-contain']" :src="registory.image?.content ?? placeholderImage" alt="" />
                                                                    <h3 class="mt-2 text-sm font-medium">{{ registory.name }}</h3>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <p v-if="errorMsg"  class="mt-2 text-sm text-red-600">Please select an item.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="p-6 grid grid-cols-12">
                                        <div class="col-span-6">
                                            <label for="location" class="block text-sm font-medium leading-6 text-gray-900 ">Location</label>
                                            <Listbox v-model="model.location" >
                                                <div class="relative mt-2">
                                                    <ListboxButton
                                                        class="relative w-full mb-2 cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                    >
                                                                                            <span class="block truncate">
                                                                                                {{ model.location ? (model?.location?.name) : ('None') }}
                                                                                            </span>
                                                        <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                                                                <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                                                            </span>
                                                    </ListboxButton>

                                                    <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                        <ListboxOptions class="absolute z-30 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                            <ListboxOption as="template" :value="null" v-slot="{ active, selected }">
                                                                <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                                                        <span :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">
                                                                                                            {{ ('None') }}
                                                                                                        </span>
                                                                    <span v-if="selected" :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                                                                            <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                                                        </span>
                                                                </li>
                                                            </ListboxOption>

                                                            <ListboxOption as="template" v-for="(location, key) in asset_locations" :key="key" :value="location" v-slot="{ active, selected }">
                                                                <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                                                        <span :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">
                                                                                                            {{ (location.name) }}
                                                                                                        </span>
                                                                    <span v-if="selected" :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                                                                            <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                                                        </span>
                                                                </li>
                                                            </ListboxOption>
                                                        </ListboxOptions>
                                                    </transition>
                                                </div>
                                            </Listbox>
                                           </div>

                                    </div>
                                    <!-- Action buttons -->
                                    <div class="flex-shrink-0 border-t border-gray-200 px-4 py-5 sm:px-6">
                                        <div class="flex justify-end space-x-3">
                                            <button type="button"
                                                    class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                    @click="closeDrawer">Cancel</button>
                                            <button type="submit" @click="handleSave"
                                                    class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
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
    <RegisteryDrawer :open="registryDrawerOpen" :registeryType="registeryType" :selectedRegisteryParentIDs="selectedRegisteryParentIDs" @close="closeRegistryDrawer" @createdItem="createdItem"/>
</template>

<script setup>
import {ref, computed, watch, reactive, nextTick} from 'vue'
const placeholderImage = new URL('../../../../assets/businessLogo.jpg', import.meta.url).href;
const asset_locations = computed(() => store.state.asset_locations.data)
import {
    Dialog,
    DialogPanel,
    DialogTitle,
    TransitionChild,
    TransitionRoot
} from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import { PlusIcon } from '@heroicons/vue/20/solid'
import { Listbox, ListboxButton, ListboxOption, ListboxOptions } from '@headlessui/vue'
import store from "../../../../store/index.js";
import {
    CheckIcon,
    ChevronUpDownIcon, NoSymbolIcon, UserGroupIcon
} from "@heroicons/vue/24/outline/index.js";
import {
    ChevronRightIcon,
    MagnifyingGlassIcon,
    TrashIcon
} from "@heroicons/vue/20/solid/index.js";
import RegisteryDrawer from "../../../settings/components/Registery/RegisteryDrawer.vue";
import Loader from "../../../reuseable/Loader.vue";
const placeholderInventoryLogo = new URL('../../assets/businessLogo.jpg', import.meta.url).href;
const query = ref('')
const registeries = computed(() => store.state.registery.data.filter((item) => item.registry_type === 'asset'));
const serialNumberErrorMsg = ref(false);
const selectedRegistery = ref(null);
const registryDrawerOpen = ref(false);
const customerRequiredErrorMsg = ref(false);
const selectedRegisteryParentIDs = ref(null);
const isLoading = ref(false);
const isAPIInProgress = ref(false);
const registeryType = ref(null)
function openRegistryDrawer(reg){
    closeDrawer()
    registryDrawerOpen.value = true
    registeryType.value =
        directories.length === 1 ? 'group' :
            directories.length === 2 ? 'brand' :
                directories.length === 3 ? 'model' :
                    directories.length === 4 ? 'variant' :
                        'group';

    selectedRegisteryParentIDs.value= {
        value:{
            'selectGroupParent': directories[1]?.id,
            'selectedModelParent': directories[2]?.id,
            'selectedVariantParent': directories[3]?.id
        }
    }
}
function closeRegistryDrawer(){
    registryDrawerOpen.value = false
    selectedRegisteryParentIDs.value = null
    registeryType.value = null
    emit('reOpen')
}
function createdItem(){
    getRegistery()
}
const props = defineProps(['open','selected_asset'])
const emit = defineEmits(['close', 'reOpen']);
const directories = reactive([
    {
        id:null,
        name: 'Group',
        current: true,
        value:registeries.value
    },

]);
function initialStates(){
    return {
        id: null,
        directories: null,
        serial_number: null,
        registry_id: null,
        customer_id: null,
        location: null
    }
}

let model = reactive(initialStates());
const closeDrawer = () => {
    emit('close');
    errorMsg.value = false
    customerRequiredErrorMsg.value = false
    serialNumberErrorMsg.value = false
    Object.assign(model, initialStates())
    selectedRegistery.value = null
    selectedRegisteryParentIDs.value = null
    query.value = ''
    selectedRegisteryParentIDs.value = null
    selectedRegistery.value = null
    selectedCustomer.value = null
    serialNumberSearchQuery.value = ''

}
watch(() => props.open, async (newVal, oldVal) => {
    if (newVal === true) {
        await Promise.all([
            getRegistery(), getClients(),getAssets(),
            getAssetLocations() ,
        ]);
        selectRegisteriesOnMounted()
    }
});


watch(registeries,async (newVal,oldVal)=>{
    // selectRegisteriesOnMounted()
    finalSelectedRegistery.value=null
    const prevDirectories = [...directories];
    directories.splice(0, directories.length, {
        id: null,
        name: 'Group',
        current: true,
        value: newVal
    });
    await setDirectories(props.selected_asset?.directories ?? prevDirectories);
})

async function selectRegisteriesOnMounted() {

    if (props.selected_asset?.directories && props.selected_asset?.directories.length > 0) {
        finalSelectedRegistery.value = null
        directories.splice(0, directories.length);
        directories.push({
            id: null,
            name: 'Group',
            current: true,
            value: registeries.value
        })
        await setDirectories(props.selected_asset?.directories ?? [])
    }
}
watch(() => props.selected_asset, (newVal) => {
    if(newVal){
        Object.assign(model, {...newVal})
        selectedCustomer.value =  newVal.customer ? {...newVal.customer, namespace: "App\\Models\\Admin\\Customer"} : null
        selectRegisteriesOnMounted()
    }
});
const filteredRegisteries = ref([]);
function searchAssets(){
    if (query.value===''){
        filteredRegisteries.value= registeries.value
    }
    else {
        if(!selectedRegistery.value){
            filteredRegisteries.value = registeries.value.filter((registery) => {
                const searchQuery = query.value.toLowerCase();
                const nameMatch = registery.name.toLowerCase().includes(searchQuery);
                return nameMatch ;
            })
        }else{
            filteredRegisteries.value = selectedRegistery.value?.children.filter((registery) => {
                const searchQuery = query.value.toLowerCase();
                const nameMatch = registery.name.toLowerCase().includes(searchQuery);
                return nameMatch ;
            })
        }
    }
}

watch(registeries,(newVal,oldVal)=>{
    filteredRegisteries.value=newVal
})

watch(selectedRegistery,async (newVal,oldVal)=>{
    Object.assign(directories,[...directories.map((dir)=>({...dir,current:false})), {
        id:newVal?.id || null,
        name: newVal?.name || 'Group',
        current: true,
        type:newVal?.type,
        value:newVal
    }])
    await nextTick()

})
function handleBlur(){
    setTimeout(() => {
        searchAssetFocused.value = false;
    }, 250);
}
//Todo: Refactor this code
async function handleRegisteryClick(registory){
    if(finalSelectedRegistery.value!= null && registory?.children.length > 0){
        finalSelectedRegistery.value=null
        directories.pop();
        await nextTick();
        selectedRegistery.value=registory
        return
    }
    if(registory?.children.length > 0){
        selectedRegistery.value=registory
    }else{
        if(finalSelectedRegistery.value===null){
            Object.assign(directories,[...directories.map((dir)=>({...dir,current:false})), {
                id:registory?.id || null,
                name: registory?.name || 'Group',
                current: true,
                type:registory?.type,
                value:registory
            }])
            finalSelectedRegistery.value=registory
        }else{
            if (directories.length > 0) {
                directories[directories.length - 1] = {
                    id:registory?.id || null,
                    name: registory?.name || 'Group',
                    type:registory?.type,
                    current: true,
                    value:registory
                };
            }
            finalSelectedRegistery.value=registory
        }
    }
    query.value=''
}
const finalSelectedRegistery  = ref(null)
function handleNavigation(page){
    const index = directories.findIndex((dir) => dir.name === page.name);
    if(directories.length>1 && index !== directories.length - 1){
        if(finalSelectedRegistery.value &&  index === directories.length - 2){
            finalSelectedRegistery.value=null
            directories.pop()
            return
        }
        if (index !== -1 ) {
            const newDirectories = directories.slice(0, index );
            directories.splice(0, directories.length, ...newDirectories);
        }
        if(page.name==='Group'){
            if(!selectedRegistery.value){
                Object.assign(directories,[{
                    id:null,
                    name: 'Group',
                    current: true,
                    type:'group',
                    value: registeries.value
                }])
            }
            selectedRegistery.value = null
            filteredRegisteries.value= registeries.value
        }else{
            selectedRegistery.value = page.value;
        }
        query.value=''
        finalSelectedRegistery.value=null
    }

}
const errorMsg = ref(false)
watch(finalSelectedRegistery,(newVal,oldValue) => {
    if(newVal) errorMsg.value =  false
})
const scroll_ref = ref(null);
function handleSave() {
    if(model.customer_id === '' || model.customer_id=== null){
        scroll_ref.value?.scrollIntoView({ behavior: "smooth", block: "center" });
        customerRequiredErrorMsg.value = true
    }else if(model.serial_number === '' || model.serial_number=== null){
        scroll_ref.value?.scrollIntoView({ behavior: "smooth", block: "center" });
        serialNumberErrorMsg.value= true
    }
    else  if (finalSelectedRegistery.value === null) {
        scroll_ref.value?.scrollIntoView({ behavior: "smooth", block: "center" });
        errorMsg.value = true;
    } else
    {
          model.directories = directories.map((dir) => ({id: dir.id, name: dir.name, type: dir.type}))  ?? []
       store.dispatch('assets/CreateOrUpdate',model).then(()=>{
           closeDrawer()
       }).catch(error => {
           if (error.response && (error.response.status === 422 || error.response.status === 403) && error.response?.data && error.response?.data?.errors) {
               let errors = error.response?.data?.errors;
               validation_errors.value = {
                   ...JSON.parse(JSON.stringify(errors))
               }
           } else {
               console.error('Error:', error.message || 'Unknown error');
           }
           store.dispatch('notification/showErrorNotification', { message: 'Error Processing Customer' }, { root: true });
       })

    }
}
const searchedAssetSerial = ref(null)
const assets = computed(() => store.state.assets.data);
const searchAssetFocused=ref(false)
const assetLoading = ref(false)
async function getAssets(query = null) {
    assetLoading.value = true;

    const defaultQuery = `/assets?customer_id=${selectedCustomer.value?.id || ''}`;
    const url = query ?? defaultQuery;

    await store.dispatch('assets/getAssets', { url })
        .finally(() => {
            assetLoading.value = false;
        });
}
const serialNumberSearchQuery = ref('');
const filteredAssets = computed(() => {
    if(serialNumberSearchQuery.value !== '')  serialNumberErrorMsg.value= false
    const searchQuery = serialNumberSearchQuery.value !== '' ? serialNumberSearchQuery?.value : '';
    const customerId = selectedCustomer.value?.id;
    return searchQuery === ''
        ? (searchAssetFocused.value ?  (customerId ? assets.value.filter((asset) => asset.customer.id === customerId) : assets.value) : [])
        : assets.value.filter((asset) => asset.customer.id === customerId).filter((asset) => {
            const serialNumberMatch = asset.serial_number.includes(searchQuery);
            if (customerId) {
                return serialNumberMatch && asset.customer.id === customerId;
            }
            return serialNumberMatch;
        });
});
// let debounceTimeout = null;
// watch(serialNumberSearchQuery, (newVal) => {
//     clearTimeout(debounceTimeout);
//     debounceTimeout = setTimeout(() => {
//         const url = `/assets??customer_id=${selectedCustomer.value?.id || ''}&query=${newVal}`;
//         getAssets(url);
//     }, 500);
// });
function selectCustomer(customer){
    if(customer.id !== selectedCustomer.value?.id){
        model.directories = []
        model.serial_number = null
        model.registry_id = null
    }
    selectedCustomer.value = customer ; showDropdown.value = false;
}
function generateSerialNumber() {
    const randomNumber = Math.floor(Math.random() * 10000);
    const timestampInSeconds = Math.floor(Date.now() / 1000);
    model.serial_number = `${timestampInSeconds}${randomNumber}`;
    serialNumberSearchQuery.value = '';
    serialNumberErrorMsg.value = false;
}
const isButtonDisabled = computed(() => {
    return assets.value.some(asset => asset.serial_number && asset.serial_number === model?.serial_number);
});
watch(isButtonDisabled, (newVal, oldValue) => {
    if (newVal === false) {
        selectedRegistery.value=null
        finalSelectedRegistery.value=null
        directories.splice(0, directories.length+1);
    }
})
async function selectAsset(asset) {
    finalSelectedRegistery.value=null
    model.serial_number = asset.serial_number;
    serialNumberSearchQuery.value = '';
    directories.splice(0, directories.length);
    directories.push({
        id: null,
        name: 'Group',
        current: true,
        value: registeries.value
    });
    await nextTick();
    await setDirectories(asset?.directories)
    selectedCustomer.value = asset.customer
}

const fault_items= computed(()=>store.state.workorder.data.item_or_service)
async function setDirectories(directories = []){
    for (const dir of directories) {
        if (dir.id && dir.type === 'group') {
            handleRegisteryClick(registeries.value.find((reg) => reg.id === dir.id))
            await nextTick();
        }
        if (dir.id && dir.type === 'brand') {
            handleRegisteryClick(selectedRegistery.value?.children?.find((reg) => reg.id === dir.id))

            await nextTick();
        }
        if (dir.id && dir.type === 'model') {
            handleRegisteryClick(selectedRegistery.value?.children?.find((reg) => reg.id === dir.id))

            await nextTick();
        }
        if(dir.id && dir.type==='variant'){
            handleRegisteryClick(selectedRegistery.value?.children?.find((reg)=>reg.id===dir.id))
            await nextTick();
        }
    }
}

function getServices(){
    store.dispatch('inventory/searchInventoryPage')
}
const assetDetailForm = ref(null);
const queryForCustomer = ref('')
const showDropdown = ref(false);

const filterClass = (filter) => {
    return [
        currentFilter.value === filter ? 'bg-indigo-600 text-white' : 'bg-gray-50 text-gray-900',
        'inline-flex cursor-pointer items-center mx-1 rounded-md px-4 py-1 text-xs font-medium ring-1 ring-inset ring-gray-500/10'
    ].join(' ');
};
const toggleDropdown = () => {
    showDropdown.value = !showDropdown.value;
};
async function triggerValidationsAndSave(){
    const node = assetDetailForm.value.node;
    await node.submit();
}
const customers = computed( () => store.state.users.clients)
const selectedCustomer = ref(null)
watch(selectedCustomer, (newVal, oldVal) => {
    if(newVal){
        model.customer_id = newVal.id
        customerRequiredErrorMsg.value = false
    }else{
        model.customer_id = null
    }
})
const filteredCustomers = computed(() => store.state.customer.customers);
watch(queryForCustomer, (newVal, oldVal) => {
    const trimmed = newVal.trim();
    if (trimmed !== '') {
        getClients();
    } else if (oldVal.trim() !== '') {
        getClients();
    }

})
function getClients(){
    isLoading.value = true
    store.dispatch('customer/getCustomers', {url :`/customers?paginate_type=cursor&query=${queryForCustomer.value}`}).finally(()=> isLoading.value = false);
}
const currentFilter = ref('all');
const updateFilter = (newFilter) => {
    // setTimeout(() => {
    //     showDropdown.value = true;
    // }, 260);
    showDropdown.value = true;
    currentFilter.value = newFilter;
};
function handleBlur2(){
    setTimeout(() => {
        showDropdown.value = false;
        queryForCustomer.value = '';
    }, 280);
}

function getRegistery(){
    store.dispatch('registery/getRegistery')
}

function getAssetLocations(){
    store.dispatch('asset_locations/get')
}
const dropdownRef = ref()
const meta = computed(()=> store.state.customer.meta)
function handlePaginatedScroll(){
    const el = dropdownRef.value
    let pagination =  meta.value
    if (el) {
        const scrollBottom = el.scrollTop + el.clientHeight
        const scrollHeight = el.scrollHeight

        const buffer = 20

        if (scrollHeight - scrollBottom <= buffer) {
            if(pagination.next_cursor && !isAPIInProgress.value){
                isAPIInProgress.value = true
                store.dispatch('customer/getCustomersWithCursor' ,{url :`/customers?paginate_type=cursor&cursor=${pagination.next_cursor}&query=${query.value}`}).finally(() => {
                    isAPIInProgress.value = false;
                    scrollUpSlightly(dropdownRef.value)
                });
            }

        }
    }
}
function scrollUpSlightly(el, offset = 55) {
    if (el && el.scrollTop > offset) {
        el.scrollTop -= offset;
    }
}
</script>
