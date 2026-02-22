<template>
    <div class="pb-6 ">
        <h2 class="text-base font-semibold leading-7 text-gray-900">Balances</h2>
        <p class="mt-1 text-sm leading-6 text-gray-500">View vendor balances</p>
    </div>
    <div class="flex justify-between items-center p-6  bg-gray-50 rounded-lg">
        <div class="flex gap-2 items-center">
            <h2 class="text-base font-semibold leading-7 text-gray-900">Total</h2>
            <p class="text-gray-500">{{ $formatAmount(vendor?.balance || 0) }}</p>
        </div>
        <div class="flex items-center text-sm gap-3 divide-y-1 divide-gray-900/5">
            <div class="flex items-center  gap-2">
                <h2 class="text-sm font-semibold leading-7 text-gray-700">Payable</h2>
                <p class="text-gray-500 text-sm">{{ $formatAmount(balances?.stats?.current_month_amount || 0) }}</p>
            </div>
            <div class="border-r w-1 h-5 border-gray-400"></div>
            <div class="flex items-center text-sm gap-2">
                <h2 class="text-sm font-semibold leading-7 text-gray-700">Receivable</h2>
                <p class="text-gray-500 text-sm" >{{ $formatAmount(balances?.stats?.previous_month_amount || 0) }}</p>
            </div>
        </div>
    </div>
    <div>
        <div class="flex items-center justify-between pt-6  pb-3">
            <div class="flex items-center gap-3">
                <vue-date-picker v-model="dateRange" month-picker />
                <PopoverGroup class=" flex items-center divide-x divide-gray-200 border  border-gray-300 rounded-md p-2">
                    <Popover v-for="(section, sectionIdx) in filters" :key="section.name" class=" relative flex items-center justify-center  text-left outline-none">
                        <PopoverButton class="group inline-flex justify-center text-sm font-medium text-gray-700 outline-none hover:text-gray-900">
                            <FunnelIconSolid v-if="section.options.filter(option => option.checked).length > 0" class="mr-2 h-5 w-5 flex-none text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                            <FunnelIconOutline v-else class="mr-2 h-5 w-5 flex-none text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                            <span>{{ section.name }}</span>
                            <span class="ml-1.5 rounded bg-gray-200 px-1.5 py-0.5 text-xs font-semibold tabular-nums text-gray-700">{{ section.options.filter(option => option.checked).length }}</span>
                            <ChevronDownIcon class="-mr-1 ml-1 h-5 w-5 flex-shrink-0 text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                        </PopoverButton>

                        <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                            <PopoverPanel class="absolute -right-10 top-6 z-10 mt-2 origin-top-right rounded-md bg-white p-4 shadow-2xl ring-1 ring-black ring-opacity-5 focus:outline-none">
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
                </PopoverGroup>
            </div>
            <div class="flex flex-1 justify-end items-center  gap-2">
                <button type="button"  @click="openExpenseDrawer()" :class="{'flex rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 cursor-pointer': true }"><span><PlusIcon class="h-5 w-5 text-white"/></span> Expense</button>
                <button type="button"  @click="openIncomeDrawer" :class="{'flex rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 cursor-pointer': true }"><span><PlusIcon class="h-5 w-5 text-white"/></span> Income</button>
            </div>
        </div>

    </div>
    <div class="pb-6 overflow-x-auto">
        <table class="w-full table-auto">
            <thead class="bg-gray-100">
            <tr class="text-sm leading-6 text-gray-900 border-b border-gray-900/5">
                <th scope="col" class="relative px-7 sm:w-12 sm:px-6">
                    <input type="checkbox" class="absolute left-4 top-1/2 -mt-2 h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" :checked="indeterminate || selectedPeople.length === balances?.data?.length" :indeterminate="indeterminate" @change="selectedPeople = $event.target.checked ? balances?.data?.map((p) => p.id) : balances?.data?.filter((balance)=> balance.paid).map((p) => p.id)" />
                </th>
                <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold text-gray-900">
                    <span>Created</span>
                </th>
                <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                    Reference
                </th>
                <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                    Amount
                </th>
                <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                    Status
                </th>
            </tr>
            </thead>
            <tbody>
            <tr v-if="balances?.data?.length > 0 && !isLoading " v-for="balance in balances.data"  :key ="balance.id" :class="[selectedPeople.includes(balance.id) && 'bg-gray-50']"   class="border-b py-3.5 border-gray-900/10">
                <td class="relative px-7 sm:w-12 sm:px-6">
                    <div v-if="selectedPeople.includes(balance.id)" class="absolute inset-y-0 left-0 w-0.5 bg-indigo-600"></div>
                    <input :disabled="balance?.paid"  :class="[balance?.paid ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer']" type="checkbox" class="absolute left-4 top-1/2 -mt-2 h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" :value="balance.id" v-model="selectedPeople" />
                </td>
                <td class="">
                    <div class="px-3 text-sm text-gray-500">{{ $timeFormat(balance?.created_at) }}</div>
                </td>
                <td class="px-4 py-5 text-sm text-gray-500 ">
                    <span class="text-indigo-600 font-semibold cursor-pointer hover:text-indigo-500">{{ balance.referenceable?.uid }}</span>
                </td>
                <td class="px-4 py-5 text-sm text-gray-500 ">{{$formatAmount(balance.amount)}}</td>
                <td class="px-4 py-5 text-sm text-gray-500 ">
                    <span v-if="balance?.paid" class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Paid</span>
                    <span v-else class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10">Unpaid</span>
                </td>
            </tr>
            </tbody>
        </table>
        <div v-if="balances?.data?.length === 0 && !isLoading" class="border-b border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
            <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
            <p class="mt-4 font-semibold text-gray-900">No results found</p>
            <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
        </div>
        <div v-if="isLoading" class="py-6 w-full flex justify-center items-center flex-col min-h-64">
            <Loader :isLoading="isLoading" />
        </div>
    </div>
    <ExpenseDrawer :referenceType="'vendor'" :type="'expense'" :open="expenseDrawerOpen"  @close="closeExpenseDrawer"></ExpenseDrawer>
    <IncomeDrawer :open="showIncomeDrawer" :referenceType="'vendor'" :referenceData="balanceReferenceData" @close="closeIncomeDrawer" @incomeCreated="incomeCreated"></IncomeDrawer>
  </template>

<script setup>
import {computed, ref, onMounted, inject, watch, onUnmounted} from 'vue'
import { useRouter, useRoute } from 'vue-router'
import {
    Popover,
    PopoverButton, PopoverGroup,
    PopoverPanel
} from '@headlessui/vue'
import ExpenseDrawer from "../expenses/ExpenseDrawer.vue";
import { FunnelIcon as FunnelIconOutline,  } from '@heroicons/vue/24/outline'
import { FunnelIcon as FunnelIconSolid} from "@heroicons/vue/20/solid/index.js";

import store from "../../../../store/index.js";
import {NoSymbolIcon} from "@heroicons/vue/24/outline/index.js";
import {ChevronDownIcon, PlusIcon} from "@heroicons/vue/20/solid/index.js";
import Loader from "../../../reuseable/Loader.vue";
import IncomeDrawer from "../../../finance/incomes/IncomeDrawer.vue";
const setBreadcrumbs = inject('setBreadcrumbs')
const router = useRouter()
const route = useRoute();
const dateRange = ref([]);
const vendor = computed(() => store.state.vendor.vendor);
const balances = computed(() => store.state.vendor.balances);
const isLoading = ref(false);
const filters = ref([
    {
        id:'status',
        name:"Status",
        options: [
            {
                value: 'unpaid',
                label: 'Unpaid',
                checked: false
            },
            {
                value: 'paid',
                label: 'Paid',
                checked: true
            },

        ]

    }
]);
const selectedPeople = ref([])
const selectedBalance = ref([])
const indeterminate = computed(() => selectedBalance.value.length > 0 && selectedBalance.value.length < balances.value?.data?.length)
onMounted(() => {
    if(route.params.id && !Object.keys(vendor.value).length){
        store.dispatch('vendor/getVendor', route.params.id).then((res) => {
            setBreadcrumbs([
                { name: 'Inventory', to: { name: 'Inventory' }, current: false },
                { name: 'Vendors', to: { name: 'Vendors' }, current: false },
                { name: res.data.data?.full_name, to: {name: 'VendorGeneral', params: {id: res.data.data?.id}}, current: false },
                { name: 'Balance', to: '', current: true },
            ]);
        });
    }else{
        setBreadcrumbs([
            { name: 'Inventory', to: { name: 'Inventory' }, current: false },
            { name: 'Vendors', to: { name: 'Vendors' }, current: false },
            { name: vendor.value?.full_name, to: {name: 'VendorGeneral', params: {id: vendor.value?.id}}, current: false },
            { name: 'Balance', to: '', current: true },
        ]);
    }
})
onMounted(() => {
    if(Object.keys(vendor.value).length) getBalances();
})

watch([dateRange, vendor, filters], (newVal, oldVal) => {
    getBalances();
},{ deep: true })
function getBalances(){

    isLoading.value = true
    const selectedOptions = filters.value.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));
    const month = encodeURIComponent(JSON.stringify(dateRange.value));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
    store.dispatch('vendor/getBalances', {url: `/balances?balanceable_type=vendor&balanceable_id=${vendor.value.id}&month=${month}&filters=${filterString}` }).then((res)=>{
    }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Error fetching Payroll' }, { root: true });
    }).finally(()=> isLoading.value = false);
}
onUnmounted(()=>{
    store.commit('vendor/setBalances', [])
})
const expenseDrawerOpen = ref(false);
const openExpenseDrawer = () => {
    expenseDrawerOpen.value = true
}
const closeExpenseDrawer = () => {
    expenseDrawerOpen.value = false
}
const showIncomeDrawer = ref(false);
const balanceReferenceData = ref([]);
function openIncomeDrawer(){
    const idSet = new Set(selectedPeople.value);
    balanceReferenceData.value = balances.value?.data?.filter(item => idSet.has(item.id) && !item.paid);
    showIncomeDrawer.value = true
}
watch(balances, (newVal)=>{
    if(newVal?.data?.length > 0){
        newVal?.data?.forEach((balance)=>{
            if(balance.paid){
                selectedPeople.value.push(balance.id);
            }
        })
    }
})

function incomeCreated(){
    getBalances();
    balanceReferenceData.value = []
    selectedPeople.value = []
}
function closeIncomeDrawer(){
    showIncomeDrawer.value = false
    balanceReferenceData.value = []
}
</script>
