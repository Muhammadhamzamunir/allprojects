<template>
    <div class="max-w-8xl px-8">
        <div class="flow-root flex-grow-1">
            <div class="-mx-2 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-10">
                <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-2">
                   <div class="">
                       <div>
                           <div class="flex justify-between items-center p-6 my-3 bg-gray-50 rounded-lg">
                               <div class="flex gap-2 items-center">
                                   <h2 class="text-base font-semibold leading-7 text-gray-900">Total To Pay: </h2>
                                   <p class="text-base font-semibold leading-7 text-gray-500">
                                       {{ (payrolls?.stats?.payable || 0) < 0 ? '- ' : '' }}{{ $formatAmount(user?.amount_payable || 0) }}
                                   </p>
                               </div>
                           </div>
                           <div class="flex items-center justify-between pt-6  pb-3">
                               <div class="flex items-center gap-3">
                                   <vue-date-picker v-model="dateRange" :teleport="true" month-picker />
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
                           </div>

                       </div>
                       <div class="space-y-2 overflow-x-auto  sm:grid sm:gap-4 sm:space-y-0  sm:py-2">
                           <table class="w-full table-auto">
                               <thead class="bg-gray-100">
                               <tr class="text-sm leading-6 text-gray-900 border-b border-gray-900/5">
                                   <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold text-gray-900">
                                       <span>Created</span>
                                   </th>
                                   <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                                       Description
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
                               <tr v-if="payrolls.data?.length > 0 &&!isLoading" v-for="payroll in payrolls.data"  :key ="payroll.id"  class="border-b py-3.5 border-gray-900/10">
                                   <td class="">
                                       <div class="px-3 text-sm text-gray-500">{{ $timeFormat(payroll?.created_at) }}</div>
                                   </td>
                                   <td class="">
                                       <div class="px-3 text-sm text-gray-500">{{ payroll?.description }}</div>
                                   </td>
                                   <td class="px-4 py-5 text-sm text-gray-500 ">
                                       <span v-if="payroll?.commission" @click="payroll.commission?.commissionable?.uid.includes('WO') ? navigate(payroll.commission?.commissionable?.id) : null" class="text-indigo-600 font-semibold cursor-pointer hover:text-indigo-500">{{ payroll.commission?.commissionable?.uid }}</span>
                                       <span v-else> {{ payroll.description }}</span>
                                   </td>
                                   <td class="px-4 py-5 text-sm text-gray-500 ">{{ $formatAmount(payroll.amount) }}</td>
                                   <td class="px-4 py-5 text-sm text-gray-500 ">
                                       <span v-if="payroll?.paid" class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Paid</span>
                                       <span v-else class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10">Unpaid</span>
                                   </td>
                               </tr>
                               </tbody>
                           </table>
                           <div v-if="payrolls.data?.length === 0 && !isLoading" class="border-b border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
                               <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                               <p class="mt-4 font-semibold text-gray-900">No results found</p>
                               <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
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

</template>
<script setup>
import {computed, onMounted, watch, ref, inject} from 'vue';
import { NoSymbolIcon} from "@heroicons/vue/24/outline/index.js";
import Loader from "../../../reuseable/Loader.vue";
import { Popover, PopoverButton, PopoverGroup, PopoverPanel} from "@headlessui/vue";
import {ChevronDownIcon,FunnelIcon as FunnelIconSolid} from "@heroicons/vue/20/solid/index.js";
const setBreadcrumbs = inject('setBreadcrumbs');
import store from "../../../../store/index.js";
import { FunnelIcon as FunnelIconOutline,  } from '@heroicons/vue/24/outline'
const payrolls = computed(() => store.state.Profile.payroll);
const dateRange = ref(null);
const filters = ref([
    {
        id:'status',
        name:"Status",
        options: [
            {
                value: 'unpaid',
                label: 'Unpaid',
                checked: true
            },
            {
                value: 'paid',
                label: 'Paid',
                checked: false
            },

        ]

    }
]);
onMounted(() => {
    setBreadcrumbs([
        { name: 'Settings', to: { name: 'Settings' }, current: false },
        { name: 'Profile', to: { name: 'Profile' }, current: false },
        { name: 'Payroll', to: { name: 'ProfilePayrolls' }, current: true },
    ]);
    getPayrolls();
});
const user = computed(() => store.state.user.data)
watch(user,(newVal)=>{
    if(newVal){
        getPayrolls();
    }
})
watch([dateRange, filters], (newVal) => {
    getPayrolls();
}, {deep: true})
const commissionDrawerOpen = ref(false);
const isLoading = ref(false);
const selectedCommission = ref(null);
const openCommissionDrawer = (item) => {
    commissionDrawerOpen.value = true;
    selectedCommission.value = item
};
const closeCommissionDrawer = () => {
    commissionDrawerOpen.value = false;
    selectedCommission.value = null;
};

function getPayrolls() {
    if(user.value){
        isLoading.value = true
        const selectedOptions = filters.value.map(section => ({
            id: section.id,
            selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
        }));
        const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
        const month = encodeURIComponent(JSON.stringify(dateRange.value));
        store.dispatch('Profile/getPayroll', {url : `/payrolls?employee_id=${store.state.user.data?.id}&month=${month}&filters=${filterString}`}).catch(error => {
            store.dispatch('notification/showErrorNotification', { message: 'Error fetching payrolls' }, { root: true });
        }).finally(()=> isLoading.value = false);
    }
}
</script>
