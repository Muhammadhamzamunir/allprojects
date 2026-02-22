<template>
    <div class="max-w-8xl px-8 ">
        <div class="flow-root ">
            <div class="-mx-2 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-10 pb-12 scrollbar-hide ">
                <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-2">
                    <div class="py-2 flex items-center justify-between gap-x-3">
                        <div>

                            <div class="flex items-center gap-x-2" >
                                <div class="relative hidden md:block" id="popoverReportTypes">
                                    <button
                                        type="button"
                                        @click="togglePopoverReportTypes"
                                        class="flex items-center gap-x-1.5 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                    >
                                        <FunnelIconSolid v-if="selectedReportTypes.length > 0" class="mr-2 h-5 w-5 flex-none text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                        <FunnelIconOutline v-else class="mr-2 h-5 w-5 flex-none text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                        Add Items By
                                        <span v-if="selectedReportTypes.length === report_types.length" class="ml-1.5 rounded bg-gray-200 px-1.5 py-0.5 text-xs font-semibold tabular-nums text-gray-700">All</span>
                                        <span v-else-if="selectedReportTypes.length > 0" class="ml-1.5 rounded bg-gray-200 px-1.5 py-0.5 text-xs font-semibold tabular-nums text-gray-700">{{ selectedReportTypes.length }}</span>
                                        <ChevronDownIcon class="-mr-1 h-5 w-5 text-gray-400" aria-hidden="true" />
                                    </button>

                                    <transition
                                        enter-active-class="transition ease-out duration-100"
                                        enter-from-class="transform opacity-0 scale-95"
                                        enter-to-class="transform opacity-100 scale-100"
                                        leave-active-class="transition ease-in duration-75"
                                        leave-from-class="transform opacity-100 scale-100"
                                        leave-to-class="transform opacity-0 scale-95"
                                    >
                                        <div v-if="isPopoverOpenReportTypes"   class="absolute left-0 z-10 mt-2 w-64 origin-top-right overflow-hidden rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                                            <div class="py-1">
                                                <div v-for="(report_type, key) in report_types" :key="key" class="flex items-center px-4 py-2 hover:bg-gray-100 cursor-pointer">
                                                    <input
                                                        :id="key"
                                                        :name="report_type.name"
                                                        v-model="selectedReportTypes"
                                                        type="checkbox"
                                                        :value="report_type.value"
                                                        class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                                    />
                                                    <label
                                                        :for="key"
                                                        class="ml-3 whitespace-nowrap pr-6 text-sm font-medium flex items-center gap-2 text-gray-900"
                                                    >
                                                        <div>
                                                            {{ report_type.name }}
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </transition>
                                </div>
                                <div class="relative hidden md:block" id="popoverEmployee" v-if="vendors.length > 0">
                                    <button
                                        type="button"
                                        @click="togglePopover"
                                        class="flex items-center gap-x-1.5 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                    >
                                        <FunnelIconSolid v-if="selectedVendors.length > 0" class="mr-2 h-5 w-5 flex-none text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                        <FunnelIconOutline v-else class="mr-2 h-5 w-5 flex-none text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                        Vendors
                                        <span v-if="selectedVendors.length === vendors.length" class="ml-1.5 rounded bg-gray-200 px-1.5 py-0.5 text-xs font-semibold tabular-nums text-gray-700">All</span>
                                        <span v-else-if="selectedVendors.length > 0" class="ml-1.5 rounded bg-gray-200 px-1.5 py-0.5 text-xs font-semibold tabular-nums text-gray-700">{{ selectedVendors.length }}</span>
                                        <ChevronDownIcon class="-mr-1 h-5 w-5 text-gray-400" aria-hidden="true" />
                                    </button>

                                    <transition
                                        enter-active-class="transition ease-out duration-100"
                                        enter-from-class="transform opacity-0 scale-95"
                                        enter-to-class="transform opacity-100 scale-100"
                                        leave-active-class="transition ease-in duration-75"
                                        leave-from-class="transform opacity-100 scale-100"
                                        leave-to-class="transform opacity-0 scale-95"
                                    >
                                        <div v-if="isPopoverOpen"   class="absolute left-0 z-10 mt-2 w-64 origin-top-right overflow-hidden rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                                            <div class="py-1">
                                                <div v-for="vendor in vendors" :key="vendor.id" class="flex items-center px-4 py-2 hover:bg-gray-100 cursor-pointer">
                                                    <input
                                                        :id="vendor.id"
                                                        :name="vendor.id"
                                                        v-model="selectedVendors"
                                                        type="checkbox"
                                                        :value="vendor.id"
                                                        class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                                    />
                                                    <label
                                                        :for="vendor.id"
                                                        class="ml-3 whitespace-nowrap pr-6 text-sm font-medium flex items-center gap-2 text-gray-900"
                                                    ><div>
                                                            {{ vendor.client?.business?.name }}
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </transition>
                                </div>
                                <div class="relative hidden md:block " id="popoverBranches" v-if="branches.length > 0">
                                    <button
                                        type="button"
                                        @click="togglePopoverBranches"
                                        class="flex items-center gap-x-1.5 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                    >
                                        <FunnelIconSolid v-if="selectedBranches.length > 0" class="mr-2 h-5 w-5 flex-none text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                        <FunnelIconOutline v-else class="mr-2 h-5 w-5 flex-none text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                        Locations
                                        <span v-if="selectedBranches.length === branches.length" class="ml-1.5 rounded bg-gray-200 px-1.5 py-0.5 text-xs font-semibold tabular-nums text-gray-700">All</span>
                                        <span v-else-if="selectedBranches.length > 0" class="ml-1.5 rounded bg-gray-200 px-1.5 py-0.5 text-xs font-semibold tabular-nums text-gray-700">{{ selectedBranches.length }}</span>
                                        <ChevronDownIcon class="-mr-1 h-5 w-5 text-gray-400" aria-hidden="true" />
                                    </button>

                                    <transition
                                        enter-active-class="transition ease-out duration-100"
                                        enter-from-class="transform opacity-0 scale-95"
                                        enter-to-class="transform opacity-100 scale-100"
                                        leave-active-class="transition ease-in duration-75"
                                        leave-from-class="transform opacity-100 scale-100"
                                        leave-to-class="transform opacity-0 scale-95"
                                    >
                                        <div v-if="isPopoverOpenBranches"   class="absolute left-0 z-10 mt-2 w-48 origin-top-right overflow-hidden rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                                            <div class="py-1">
                                                <div v-for="(branch, key) in branches.sort((a, b) => new Date(a.created_at) - new Date(b.created_at))" :key="branch.id" class="flex items-center px-4 py-2 hover:bg-gray-100 cursor-pointer">
                                                    <input
                                                        :id="branch.id"
                                                        :name="branch.id"
                                                        v-model="selectedBranches"
                                                        type="checkbox"
                                                        :value="branch.id"
                                                        class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                                    />
                                                    <label
                                                        :for="branch.id"
                                                        class="ml-3 whitespace-nowrap pr-6 text-sm font-medium text-gray-900"
                                                    >
                                                        {{ branch.branch_name }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </transition>
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-x-2">
<!--                            <button @click="placePurchaseOrder" type="button" class="rounded-md bg-indigo-600 px-2 cursor-pointer py-1 flex items-center text-sm font-semibold text-white shadow-sm ring-1 hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">-->
<!--                                <ShoppingCartIcon class="-ml-0.5 mr-1.5 h-4 w-4 text-sm font-semibold" aria-hidden="true" />-->
<!--                                Purchase Order-->
<!--                            </button>-->
<!--                            <button @click="placePosting" type="button" class="rounded-md bg-indigo-600 px-2 cursor-pointer py-2 flex items-center text-sm font-semibold text-white shadow-sm ring-1 hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">-->
<!--                                <ArchiveBoxArrowDownIcon class="-ml-0.5 mr-1.5 h-4 w-4 text-sm font-semibold" aria-hidden="true" />-->
<!--                                Posting-->
<!--                            </button>-->
                            <button type="button" v-has-permission="'run-reports'" @click="runReport" :class="{'flex rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600': true }">Run Report</button>

                        </div>
                    </div>

                    <div class=" z-0 mt-2 relative   " style="min-height: 600px">
                        <div class="relative">
                            <Listbox v-if="selectedInventory.length > 0" as="div" class="absolute left-10 z-20 top-2 flex items-start space-x-3  sm:left-10">
                                <div class="relative">
                                    <div :class="`inline-flex rounded-md  divide-x divide-white shadow-sm group`">
                                        <button @click="placePurchaseOrder"  class="inline-flex rounded-l-md items-center gap-x-1.5  px-2 py-1 cursor-pointer text-white shadow-sm bg-indigo-600 group-hover:bg-indigo-500" >
                                            <p class="text-sm font-semibold"> Purchase Order</p>
                                        </button>
                                        <ListboxButton  class="inline-flex items-center rounded-l-none rounded-r-md p-1 bg-indigo-600 cursor-pointer group-hover:bg-indigo-500 focus:outline-none " >
                                            <ChevronDownIcon class="h-5 w-5 text-white" aria-hidden="true" />
                                        </ListboxButton>
                                    </div>
                                    <transition  leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                        <ListboxOptions
                                            class="absolute z-10 mt-1 max-h-60 min-w-32 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                            <ListboxOption as="template"  v-slot="{ active, selected }" @click=" selectedInventory.length > 1 ? null : placePosting()">
                                                <li :class="[active && !(selectedInventory.length > 1) ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9', (selectedInventory.length > 1) ? 'cursor-not-allowed opacity-50 bg-white text-gray-900 ' : '']">
                                                    <span :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{('Posting')}}</span>
                                                </li>
                                            </ListboxOption>
                                        </ListboxOptions>
                                    </transition>
                                </div>
                            </Listbox>
                            <table  class="min-w-full divide-y divide-gray-300 border-b border-gray-200">
                                <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="relative px-7 sm:w-12 sm:px-6">
                                        <input type="checkbox" class="absolute left-4 top-1/2 -mt-2 h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" :checked="indeterminate || inventories?.length > 0 && selectedInventory.length === inventories?.length" :indeterminate="indeterminate" @change="selectedInventory = $event.target.checked ? inventories?.filter(p => p.vendor?.id).map((p) =>  p.id) : []"/>
                                    </th>
                                    <th scope="col" class="max-w-20 py-3.5 pr-3 text-left text-sm font-semibold text-gray-900"></th>
                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6 whitespace-nowrap"></th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 max-w-24">Name</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Reorder</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Special Order</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Transfer</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">To Order</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Vendor</th>
                                </tr>
                                </thead>
                                <tbody v-if="!isLoading" class="divide-y divide-gray-200 bg-white ">
                                <tr v-if="inventories?.length > 0 "  v-for="item in inventories" :key="item.id" :class="[selectedInventory.includes(item.id) && 'bg-gray-50']">
                                    <td class="relative px-7 sm:w-12 sm:px-6">
                                        <div v-if="selectedInventory.includes(item.id)" class="absolute inset-y-0 left-0 w-0.5 bg-indigo-600"></div>
                                        <input type="checkbox" :disabled="!item.vendor" :class="[!item.vendor && 'cursor-not-allowed opacity-50']" class="absolute left-4 top-1/2 -mt-2 h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" :value="item.id" v-model="selectedInventory" />
                                    </td>
                                    <td class="relative px-7 sm:w-20 sm:px-6">
                                        <ChevronRightIcon v-if="item.inventory_type === 'matrix'" class="absolute left-4 top-1/2 -mt-2 h-4 w-4 text-gray-500  "  />
                                    </td>

                                    <td :class="[' max-w-20 whitespace-nowrap py-2 pr-3 text-sm font-medium cursor-pointer', selectedInventory.includes(item.id) ? 'text-indigo-600' : 'text-gray-900']">
                                        <img :src="item?.image?.content ?? placeholderInventoryLogo" alt="Image" class="h-12 w-12 flex-none rounded-lg ring-1 p-1 shadow ring-gray-50  object-contain"
                                             :class="[item?.image? 'p-0 object-cover':'']"
                                        />
                                    </td>
                                    <td :class="['whitespace-nowrap py-2 pr-3 text-sm font-medium cursor-pointer', selectedInventory.includes(item.id) ? 'text-indigo-600' : 'text-gray-900']">
                                        <span v-if="item.serialized" class="inline-flex items-center rounded-md bg-gray-50 px-2 mr-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">SN</span>
                                        {{ (item.name) }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-500 cursor-pointer">
                                        {{ item.needed }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-500 cursor-pointer">
                                        {{ item.specialOrderQty }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-500 cursor-pointer">
                                        {{ 0 }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-500 cursor-pointer">
                                        {{ item.toOrder }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-500 min-w-80">
                                        <Listbox as="div" :model-value="item.vendor ? item.vendor.id : null" @update:model-value="(value) => { if (value === null) item.vendor = null; else item.vendor = {id: value}; }">
                                            <div class="relative">
                                                <ListboxButton
                                                    class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                    <span class="block truncate">{{vendors.find(v => v.id === item.vendor?.id)?.full_name || 'None'}}</span>
                                                    <span
                                                        class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                        <ChevronUpDownIcon class="h-5 w-5 text-gray-400"
                                                            aria-hidden="true" />
                                                    </span>
                                                </ListboxButton>

                                                <transition
                                                    leave-active-class="transition ease-in duration-100"
                                                    leave-from-class="opacity-100"
                                                    leave-to-class="opacity-0">
                                                    <ListboxOptions
                                                        class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                        <!-- None Option -->
                                                        <ListboxOption as="template" :value="null" v-slot="{ active, selected }">
                                                            <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                <span class="block truncate">None</span>
                                                                <span v-if="selected"
                                                                    :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                                    <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                </span>
                                                            </li>
                                                        </ListboxOption>
                                                        
                                                        <!-- Vendor Options -->
                                                        <ListboxOption as="template" v-for="vendor in vendors" :key="vendor.id" :value="vendor.id" v-slot="{ active, selected }">
                                                            <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                <div class="flex items-center gap-2">
                                                                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                                                                        <span class="text-xs font-medium leading-none text-white">
                                                                            {{ vendor?.name_prefix }}
                                                                        </span>
                                                                    </span>
                                                                    <div class="flex-1 min-w-0 flex items-center gap-2">
                                                                        <span :class="[selected ? 'font-semibold' : 'font-medium', 'block truncate']">
                                                                            {{ vendor?.full_name }}
                                                                        </span>
                                                                        <span v-if="vendor?.client?.business?.name"
                                                                            :class="[active ? 'bg-indigo-700' : 'bg-red-50', active ? 'text-white' : 'text-red-700', 'mt-1 inline-flex items-center rounded-md px-2 py-1 text-xs font-medium']">
                                                                            {{ vendor?.client?.business?.name }}
                                                                        </span>
                                                                        <TruckIcon :class="['size-5']" v-tooltip:top="'Supplier'"></TruckIcon>
                                                                    </div>
                                                                </div>
                                                                <span v-if="selected"
                                                                    :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                                    <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                </span>
                                                            </li>
                                                        </ListboxOption>
                                                    </ListboxOptions>
                                                </transition>
                                            </div>
                                        </Listbox>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <div>
                            <div v-if="inventories.length > 0 && !isLoading">
                                <p class="text-sm text-gray-700 px-3 py-4">
                                    Showing
                                    {{ ' ' }}
                                    <span class="font-medium">{{ inventories.length }}</span>
                                    {{ ' ' }}
                                    results
                                </p>
                            </div>
                            </div>

                            <div v-if="inventories.length === 0  && !isLoading" class="text-center py-14">
                                <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                                <h3 class="mt-2 text-sm font-semibold text-gray-900">No results found</h3>
                                <p class="mt-1 text-sm text-gray-500">We couldn't find anything. Please try again.</p>
                                <div class="mt-6">
                                    <button v-has-permission="'run-reports'" @click="runReport" type="button" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                        Run Report
                                    </button>
                                </div>
                            </div>
                            <div v-if="isLoading" class="py-6 w-full flex justify-center items-center flex-col min-h-64">
                                <Loader :isLoading="isLoading" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <PostingDrawer :open="postingDrawerOpen" :posting="postingData" @postingCreated="postingCreated"  @close="postingDrawerOpen = false"></PostingDrawer>

</template>

<script setup>
import {ChevronDownIcon, ChevronRightIcon, FunnelIcon as FunnelIconSolid} from "@heroicons/vue/20/solid/index.js";


import { FunnelIcon as FunnelIconOutline, CheckIcon, ChevronUpDownIcon, TruckIcon } from '@heroicons/vue/24/outline'
const placeholderInventoryLogo = new URL('../../../assets/businessLogo.jpg', import.meta.url).href;
import store from "../../../store/index.js";
import { computed, inject, onBeforeUnmount, onMounted, ref, watch} from "vue";
import {NoSymbolIcon} from "@heroicons/vue/24/outline/index.js";
import Loader from "../../reuseable/Loader.vue";
import PostingDrawer from "../../inventory/components/Postings/PostingDrawer.vue";
import {Listbox, ListboxButton, ListboxOption, ListboxOptions} from "@headlessui/vue";
const current_branch = computed(() => store.state.app.current_branch)
const branches = computed(() => store.state.app.business_branches)
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
onMounted(() => {
    setBreadcrumbs([
        { name: 'Reports', to: {name: 'Reports'}, current: false },
        { name: 'Inventory', to: {name: 'Reports'}, current: false },
        { name: 'Low Stock & Orders', to: {name: 'LowStockReport'}, current: true }
    ]);
});
const selectedVendors = ref([]);
const selectedReportTypes = ref(['reorder points', 'special orders', 'transfer requests']);
const isLoading = ref(false);
const selectedBranches = ref([]);
const isPopoverOpen = ref(false);
const isPopoverOpenReportTypes = ref(false);
const isPopoverOpenBranches = ref(false);
const vendors = computed(() => store.state.vendor.data)
const inventories = ref([]);
const selectedInventory = ref([]);
const indeterminate = computed(() => selectedInventory.value.length > 0 && selectedInventory.value.length < inventories.value.length)
const postingData = ref(null);

const postingDrawerOpen = ref(false);

const report_types = [
    {
        name: 'Reorder Points',
        value: 'reorder points'
    },
    {
        name: 'Special Orders',
        value: 'special orders'
    },
    {
        name: 'Transfer Requests',
        value: 'transfer requests'
    },
];

watch(current_branch, (newVal)=>{
    if(newVal){
        selectedBranches.value.push(newVal.id)
    }
});

watch(vendors, (newVal) => {
    selectedVendors.value = newVal.map(vendor => vendor.id);
});
onMounted(()=>{
    if(current_branch.value){
        selectedBranches.value.push(current_branch.value?.id)
    }
})
function togglePopover() {
    isPopoverOpen.value = !isPopoverOpen.value;
}
function togglePopoverBranches() {
    isPopoverOpenBranches.value = !isPopoverOpenBranches.value;
}
function togglePopoverReportTypes() {
    isPopoverOpenReportTypes.value = !isPopoverOpenReportTypes.value;
}

onMounted(() => {
    store.dispatch('vendor/getVendors', {url: '/vendors?paginate_type=none'})
})

function postingCreated(){
    runReport()
}
function updateVendorId(event, item) {
    const selectedId = event.target.value;
    if (selectedId === 'None') item.vendor = null;
    else   item.vendor = {id: selectedId};
}


function runReport() {
    isLoading.value = true
    const selectedVendorsId = selectedVendors.value.length ? selectedVendors.value : [];
    const selectedReportTypesId = selectedReportTypes.value.length ? selectedReportTypes.value : [];
    const selectedBranchesId = selectedBranches.value.length ? selectedBranches.value : [];

    const vendorParams = selectedVendorsId.map(id => `vendors[]=${encodeURIComponent(id)}`).join('&');
    const reportTypeParams = selectedReportTypesId.map(type => `report_types[]=${encodeURIComponent(type)}`).join('&');
    const branchParams = selectedBranchesId.map(id => `branches[]=${encodeURIComponent(id)}`).join('&');
    const queryString = [vendorParams, reportTypeParams, branchParams].filter(param => param).join('&');

    store.dispatch('lowStock', {
        url: `/reports/low-stock${queryString ? '?' + queryString : ''}`
    }).then((response) => {
        const raw = response.data.data || [];
        inventories.value = raw.map(item => {
            const base = item;
            const invItem = item.inventory_item?.[0] || null;
            const totals = calculateTotals(invItem, selectedReportTypes.value);
            return { ...base, ...totals };
        });
    }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Error fetching Report' }, { root: true });
        console.error(`Error: ${error}`);
    }).finally(() => isLoading.value = false);
}

const handleClickOutside = (event) => {
    const popover = document.getElementById('popoverEmployee');
    if (popover && !popover.contains(event.target)) {
        isPopoverOpen.value = false;
    }
};
const handleClickOutsideReportTypes = (event) => {
    const popover = document.getElementById('popoverReportTypes');
    if (popover && !popover.contains(event.target)) {
        isPopoverOpenReportTypes.value = false;
    }
};


onMounted(() => {
    document.addEventListener('click', handleClickOutside)
    document.addEventListener('click', handleClickOutsideBranches);
    document.addEventListener('click', handleClickOutsideReportTypes);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside);
    document.removeEventListener('click', handleClickOutsideBranches);
    document.addEventListener('click', handleClickOutsideReportTypes);
});

const handleClickOutsideBranches = (event) => {
    const popover = document.getElementById('popoverBranches');
    if (popover && !popover.contains(event.target)) {
        isPopoverOpenBranches.value = false;
    }
}

function calculateTotals(inventoryItem, selectedTypes = []) {
    if (!inventoryItem) {
        return { needed: 0, specialOrderQty: 0, toOrder: 0 };
    }

    const { in_stock_quantity = 0, point = 0 } = inventoryItem.branch_inventory || {};

    let needed = 0;
    let specialOrderQty = 0;
    let toOrder = 0;

    if (selectedTypes.includes('reorder points')) {
        needed = Math.max(0, point - in_stock_quantity);

        toOrder += needed;
    }
    if (selectedTypes.includes('special orders')) {
        specialOrderQty = (inventoryItem.special_orders || [])
            .reduce((sum, o) => sum + o.qty, 0);
        toOrder += specialOrderQty;
    }

    return { needed, specialOrderQty, toOrder };
}

function placePurchaseOrder(){
    const selectedIds = selectedInventory.value;

    const newData = inventories.value
        .filter(item => selectedIds.includes(item.id))
        .map(item => {
            const invItem = item.inventory_item[0];
            return {
                order_qty: item.toOrder,
                inventory_item_id: invItem.id,
                vendor_id: item.vendor?.id ?? null,
                special_orders: (invItem.special_orders || []).map(o => o.id),
            };
        });

    const payload = JSON.stringify(newData);

    store.dispatch('purchaseOrder/createGroupOrder', payload).then((res)=>{
        selectedInventory.value = [];
        runReport();
        store.dispatch('notification/showSuccessNotification', { message: 'Order placed successfully' }, { root: true });
    }).catch( error => {
        console.error(error);
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
}

function placePosting(){
    const selectedIds = selectedInventory.value;

    const mappedItems = inventories.value
        .filter(item => selectedIds.includes(item.id))
        .map(item => {
            const invItem = item.inventory_item[0]
            console.log(item);
            return {
                ...invItem,
                name:               item.name,
                unit_cost:  invItem.cost,
                received_quantity:  item.toOrder,
                vendor:          item.vendor ?? null,
                special_orders:     (invItem.special_orders || []).map(o => o.id),
            }
        })


    postingData.value = {
        id: null,
        reference_no: null,
        date: new Date(),
        vendor: mappedItems.length > 0 ? mappedItems[0].vendor : null,
        note: null,
        inventory_items: mappedItems,
        subtotal: 0,
        total: 0,
        shipping:0,
        other: 0
    }

    postingDrawerOpen.value = true;
    //
    // store.dispatch('purchaseOrder/createPosting', payload).then((res)=>{
    //     runReport();
    //     store.dispatch('notification/showSuccessNotification', { message: 'Order placed successfully' }, { root: true });
    // }).catch( error => {
    //     console.error(error);
    //     store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    // });
}

</script>
