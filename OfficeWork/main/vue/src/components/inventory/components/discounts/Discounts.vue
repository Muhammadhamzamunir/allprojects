<template>
    <div class="max-w-8xl px-8">
        <div class="flow-root">
            <div class="-mx-2 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-10">
                <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-2">
                    <div class="py-2 flex items-center justify-end gap-x-3">
                        <router-link type="button" :to="{name: 'AddDiscount'}" class="block flex rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                            <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white text-sm font-semibold" aria-hidden="true" />
                            New Discount</router-link>
                    </div>

                    <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg" >
                        <div class="border-gray-200 bg-white py-4">
                            <div class="mx-auto flex max-w-8xl items-center justify-between px-4 sm:px-6 lg:px-6">
                                <div class="flex gap-x-2">
                                    <div class="relative" style="width: 200%">
                                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                            <MagnifyingGlassIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                        </div>
                                        <input id="search" name="search" v-model="searchText" class="block w-full rounded-md border-0 bg-white py-1.5 pl-10 pr-3 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="Search by Name" type="search" />
                                    </div>
                                </div>
                                <div class="hidden sm:block">
                                    <div class="flow-root">
                                        <PopoverGroup class="-mx-4 flex items-center divide-x divide-gray-200">
                                            <Popover v-for="(section, sectionIdx) in filters" :key="section.name" class="relative inline-block px-4 text-left">
                                                <PopoverButton class="group inline-flex justify-center text-sm font-medium text-gray-700 hover:text-gray-900">
                                                    <FunnelIconSolid v-if="section.options.filter(option => option.checked).length > 0" class="mr-2 h-5 w-5 flex-none text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                                    <FunnelIconOutline v-else class="mr-2 h-5 w-5 flex-none text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                                    <span>{{ section.name }}</span>
                                                    <span v-if="section.options.filter(option => option.checked).length > 0" class="ml-1.5 rounded bg-gray-200 px-1.5 py-0.5 text-xs font-semibold tabular-nums text-gray-700">{{ section.options.filter(option => option.checked).length }}</span>
                                                    <ChevronDownIcon class="-mr-1 ml-1 h-5 w-5 flex-shrink-0 text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                                </PopoverButton>

                                                <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                                                    <PopoverPanel class="absolute right-0 z-10 mt-2 origin-top-right rounded-md bg-white p-4 shadow-2xl ring-1 ring-black ring-opacity-5 focus:outline-none">
                                                        <form class="space-y-4">
                                                            <div v-for="(option, optionIdx) in section.options" :key="option.value" class="flex items-center">
                                                                <input :id="`filter-${section.id}-${optionIdx}`"
                                                                       :name="`${section.id}[]`"
                                                                       v-model="option.checked" type="checkbox"
                                                                       class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"/>
                                                                <label :for="`filter-${section.id}-${optionIdx}`" class="ml-3 whitespace-nowrap pr-6 text-sm font-medium text-gray-900">{{ option.label }}</label>
                                                            </div>
                                                        </form>
                                                    </PopoverPanel>
                                                </transition>
                                            </Popover>
                                            <Menu as="div" class="px-2 relative inline-block text-left">
                                                <div>
                                                    <MenuButton class="inline-flex w-full justify-center gap-x-1.5 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-gray-200 shadow-sm hover:bg-gray-50">
                                                        <Cog8ToothIcon class="-mr-1 h-5 w-5 text-gray-400" aria-hidden="true" />
                                                        <ChevronDownIcon class="-mr-1 h-5 w-5 text-gray-400" aria-hidden="true" />
                                                    </MenuButton>
                                                </div>

                                                <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                                                    <MenuItems class="absolute right-0 z-10 mt-2 w-56 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                                                        <div class="py-1">
                                                            <MenuItem v-slot="{ active }">
                                                                <a href="#" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm']">Account settings</a>
                                                            </MenuItem>
                                                            <MenuItem v-slot="{ active }">
                                                                <a href="#" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm']">Support</a>
                                                            </MenuItem>
                                                            <MenuItem v-slot="{ active }">
                                                                <a href="#" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm']">License</a>
                                                            </MenuItem>
                                                            <form method="POST" action="#">
                                                                <MenuItem v-slot="{ active }">
                                                                    <button type="submit" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block w-full px-4 py-2 text-left text-sm']">Sign out</button>
                                                                </MenuItem>
                                                            </form>
                                                        </div>
                                                    </MenuItems>
                                                </transition>
                                            </Menu>
                                        </PopoverGroup>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <table class="min-w-full divide-y divide-gray-300">
                            <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Name</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Amount</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Type</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Active</th>
                            </tr>
                            </thead>
                            <tbody v-if="discounts.length > 0" class="divide-y divide-gray-200 bg-white">
                            <!--                                <tr v-for="workorder in workorders" :key="workorder.id" class="cursor-pointer" @click="navigate(workorder.id)">-->
                            <tr v-for="discount in discounts" :key="discount.id" class="cursor-pointer" @click="navigate(discount.id)">
                                <td class="whitespace-nowrap py-3 px-3 text-sm font-medium text-gray-900 sm:pl-6" >{{ discount.name }}</td>

                                <td class="whitespace-nowrap py-3 px-3 text-sm text-gray-500">{{ discount.type  === '$' ?  discount.type + discount.amount : discount.amount + discount.type }}</td>
                                <td class="whitespace-nowrap py-3 px-3 text-sm text-gray-500">{{ (discount.discount_type) }}</td>
                                <td class="whitespace-nowrap py-3 px-3 text-sm text-gray-500">
                                    <span :class="[ discount.active ? 'text-green-700 bg-green-50 ring-green-600/20' : 'text-red-700 bg-red-50 ring-red-600/10' ,'rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset']">{{ discount.active ? 'Yes' : 'No' }}</span>
                                </td>
                            </tr>
                            </tbody>
                            <tfoot class="text-center">
                            <tr v-if="discounts.length > 0">
                                <th scope="row" colspan="9">
                                    <div class="flex items-center justify-between bg-white px-4 py-3 sm:px-6">
                                        <div class="flex flex-1 justify-between sm:hidden">
                                            <a href="#" class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Previous</a>
                                            <a href="#" class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Next</a>
                                        </div>
                                        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                                            <div>
                                                <p class="text-sm text-gray-700">
                                                    Showing
                                                    {{ ' ' }}
                                                    <span class="font-medium">{{ meta.from }}</span>
                                                    {{ ' ' }}
                                                    to
                                                    {{ ' ' }}
                                                    <span class="font-medium">{{ meta.to }}</span>
                                                    {{ ' ' }}
                                                    of
                                                    {{ ' ' }}
                                                    <span class="font-medium">{{ meta.total }}</span>
                                                    {{ ' ' }}
                                                    results
                                                </p>
                                            </div>
                                            <div class="flex items-center gap-x-4">
                                                <div class="flex items-center">
                                                    <label class="whitespace-nowrap pr-2 text-sm font-medium text-gray-700">Per Page</label>
                                                    <select name="perPage" v-model="perPage" class="block  rounded-md border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6" style="padding-right: 2.0rem">
                                                        <option value="10">10</option>
                                                        <option value="25">25</option>
                                                        <option value="50">50</option>
                                                        <option value="100">100</option>
                                                    </select>
                                                </div>
                                                <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                                                    <template v-for="(link, index) of meta.links">
                                                        <a v-if="link.label.toLowerCase().includes('previous')" @click="getPage(link)" href="#" class="relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                                                            <span class="sr-only">Previous</span>
                                                            <ChevronLeftIcon class="h-5 w-5" aria-hidden="true" />
                                                        </a>
                                                        <a v-else-if="link.label.toLowerCase().includes('next')" @click="getPage(link)" href="#" class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                                                            <span class="sr-only">Next</span>
                                                            <ChevronRightIcon class="h-5 w-5" aria-hidden="true" />
                                                        </a>
                                                        <a v-else
                                                           :disabled="!link.url"
                                                           v-html="link.label"
                                                           href="#"
                                                           @click="getPage(link)"
                                                           :class="[ link.active ? 'relative z-10 inline-flex items-center bg-indigo-600 px-4 py-2 text-sm font-semibold text-white focus:z-20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600'
                                                        : 'relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0']">
                                                        </a>
                                                    </template>
                                                </nav>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                            </tr>
                            </tfoot>
                        </table>
                        <div v-if="discounts.length === 0" class="text-center py-14">
                            <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                            <h3 class="mt-2 text-sm font-semibold text-gray-900">No results found</h3>
                            <p class="mt-1 text-sm text-gray-500">We couldn't find anything. Please try again.</p>
                            <div class="mt-6">
                                <router-link type="button" :to="{name: 'AddLead'}" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                    <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5" aria-hidden="true" />
                                    New Customer
                                </router-link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</template>

<script setup>

import { ChevronDownIcon, ChevronLeftIcon, ChevronRightIcon, FunnelIcon as FunnelIconSolid} from "@heroicons/vue/20/solid/index.js";
import {
    Menu,
    MenuButton,
    MenuItem,
    MenuItems,
    Popover,
    PopoverButton,
    PopoverGroup,
    PopoverPanel
} from "@headlessui/vue";
import { FunnelIcon as FunnelIconOutline, Cog8ToothIcon, MagnifyingGlassIcon, PlusIcon } from '@heroicons/vue/24/outline'
import {capitalize, computed, inject, onMounted, reactive, ref, watch} from "vue";
import store from "../../../../store/index.js";
import router from "../../../../router/router.js";
import {NoSymbolIcon} from "@heroicons/vue/24/outline/index.js";

const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
onMounted(() => {
    if (setBreadcrumbs) {
        setBreadcrumbs([
            { name: 'Inventory', to: {name: 'Inventory'}, current: false },
            { name: 'Discounts', to: {name: 'Discounts'}, current: true },
        ]);
    }
    getDiscounts()
});

const statuses = computed(() => store.state.workorder.status)

const searchText = ref('');
const dateRange = ref([]);
const perPage = ref(10);

const filters = reactive(
    [
        {
            id: 'discount_type',
            name: 'Type',
            options: [
                {
                    value: 'fixed',
                    label: capitalize('fixed'),
                    checked: false
                },
                {
                    value: 'time based',
                    label: capitalize('time based'),
                    checked: false
                }
            ]
        }
    ]
);

watch([searchText, dateRange, perPage, filters], () => {
    getDiscounts()
}, { deep: true });


function getDiscounts(){
    const selectedOptions = filters.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));

    const query = encodeURIComponent(searchText.value);
    const dateRangeString = encodeURIComponent(JSON.stringify(dateRange.value));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));

    store.dispatch('discount/getDiscounts', { url: `/discounts?type=lead&query=${query}&count=${perPage.value}&date_range=${dateRangeString}&filters=${filterString}` })
}


const discounts = computed((() => store.state.discount.data))
const meta = computed((() => store.state.discount.meta))
function getPage(link){
    if (!link.url || link.active){
        return;
    }
    // store.dispatch('workorder/getWorkOrders', { url: link.url })
}

function navigate(id){
    router.push({ name: 'EditDiscount', params: { id: id } });
}
</script>
