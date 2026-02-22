<template>
    <div class="pb-6 ">
        <h2 class="text-base font-semibold leading-7 text-gray-900">Payroll</h2>
        <p class="mt-1 text-sm leading-6 text-gray-500">View employee payrolls</p>
    </div>
    <div class="border-t border-gray-300">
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
    </div>
    <div v-if="$equal(selectedTab.value, 'base_salary')" class="">
         <div>
             <div class="flex justify-between py-6">
                 <h2 class="text-base font-semibold leading-7 text-gray-900">Base Salary</h2>
<!--                 <button  @click="openBaseSalaryDrawer(null)" type="button"-->
<!--                         class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500"><span-->
<!--                     aria-hidden="true">+</span>  Base Salary-->
<!--                 </button>-->
             </div>
             <div class="space-y-2 overflow-x-auto  sm:grid sm:gap-4 sm:space-y-0">
                 <table class="w-full table-auto">
                     <thead class="bg-gray-100">
                     <tr class="text-sm leading-6 text-gray-900 border-b border-gray-900/5">
                         <!--                    <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">-->
                         <!--                       Effective -->
                         <!--                    </th>-->
                         <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold text-gray-900">
                             <span>Base Salary</span>
                         </th>
                         <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                             Salary Type
                         </th>
                         <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                            Calculation Day
                         </th>
                         <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                             Overtime Allowed
                         </th>
                         <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                             Overtime Rate
                         </th>
                         <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold text-gray-900">
                             Description
                         </th>
                         <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold text-gray-900">

                         </th>
                     </tr>
                     </thead>
                     <tbody>

                     <tr v-if="baseSalaries?.length > 0 &&!isLoading" v-for="(item, key) in baseSalaries" :key="key"  class="border-b py-3.5 border-gray-900/10">
                         <td class="">
                             <div class="px-3.5 text-sm font-medium">{{ $formatAmount(item.base_salary) }}</div>
                         </td>
                         <td class="px-4 py-5 text-sm text-gray-500 ">
                             <span v-if="item.salary_type"> {{ payFrequencies.find((frequency) => frequency.value === item.salary_type).name }} </span>
                         </td>
                         <td class="px-4 py-5 text-sm text-gray-500 ">
                             <span v-if="item.calculation_day"> {{ (item.calculation_day).replace(/_/g, ' ').replace(/\b\w/g, char => char.toUpperCase()) }} </span>
                         </td>

                         <td class="px-4 py-5 text-sm text-gray-500 ">{{ item.allowed_overtime ? 'Yes' : 'No' }}</td>
                         <td class="px-4 py-5 text-sm text-gray-500 ">
                             {{ $formatAmount(item.overtime_hourly_rate) }}
                         </td>
                         <td class="px-4 py-5 text-sm text-gray-500 ">
                             <div><span>{{ item.description }}</span></div>
                         </td>
                         <td class="px-4 py-5 text-sm text-gray-500  flex justify-end items-center">
                             <button v-has-permission="'create-payroll-permissions'" @click="openBaseSalaryDrawer(item)" type="button"
                                     class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500"> update
                             </button>
                         </td>
                     </tr>
                     </tbody>
                 </table>
                 <div v-if="baseSalaries?.length === 0 && !isLoading" class="border-b border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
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
    <div v-if="$equal(selectedTab.value, 'commission')">
        <div class="flex justify-between py-6">
            <h2 class="text-base font-semibold leading-7 text-gray-900">Commission Rules</h2>
<!--            <button @click="openApplyCommissionDrawer()" type="button"-->
<!--                    class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500"> + Commission Rule-->
<!--            </button>-->
        </div>
        <div class="overflow-x-auto">
            <table class="w-full table-auto">
                <thead class="bg-gray-100">
                <tr class="text-sm leading-6 text-gray-900 border-b border-gray-900/5">
                    <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold text-gray-900">
                        <span>Event</span>
                    </th>
                    <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                        <span>Entity</span>
                    </th>
                    <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                        Rate
                    </th>
                    <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                        Description
                    </th>
                </tr>
                </thead>
                <tbody>
                <tr v-if="user_commissions_rules?.length > 0 " v-for="(item, key) in user_commissions_rules" :key="key"  class="border-b py-3.5 border-gray-900/10">
                    <td class="">
                        <div class="px-3 flex items-center gap-2 text-sm text-gray-500">{{ item?.metadata?.event }}
                            <span class="text-sm text-gray-500" v-if="item?.metadata?.status">></span>
                            <span v-if="item?.metadata?.status" class="rounded-md px-2 py-1 mx-1 text-xs ring-1 ring-inset ring-gray-400/20 text-white" :style="{ backgroundColor: item?.metadata?.status?.status_group?.color }">
                                                    {{ (item?.metadata?.status?.name) }}
                                           </span>
                            <span class="text-sm text-gray-500" v-if="item?.metadata?.assigned_user_id">></span>
                            <span v-if="item?.metadata?.assigned_user_id" class="px-2 flex-1 flex">
                                                <img v-if="getUser(item?.metadata?.assigned_user_id)?.image?.content " :src="getUser(item?.metadata?.assigned_user_id)?.image?.content " alt="" class="inline-flex  object-cover h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                                                <span v-if="!getUser(item?.metadata?.assigned_user_id)?.image?.content " class="inline-flex h-7 w-7 items-center justify-center  rounded-full bg-gray-500">
                                                   <span class="text-sm font-medium leading-none text-white">{{getUser(item?.metadata?.assigned_user_id)?.name_prefix ?? 'WC' }}</span>
                                                </span>

                                                      <span class="ml-2 flex flex-col mr-2 font-medium text-gray-900">{{ getUser(item?.metadata?.assigned_user_id).full_name }}
                                                  <p class=" text-xs font-normal text-gray-600" aria-hidden="true">{{ (getUser(item?.metadata?.assigned_user_id)?.role?.name)}}</p>
                                                </span>

                                           </span>
                        </div>
                    </td>
                    <td class="">
                        <div class="px-3 py-5 text-sm text-gray-500">{{(item?.metadata?.entity?.replace('_', ' '))}}</div>
                    </td>
                    <td class="px-4 py-5 text-sm text-gray-500 ">{{ item?.type }}{{ item?.amount }}</td>
                    <td class="px-4 py-5 text-sm text-gray-500 ">{{ item?.description }}</td>
                </tr>
                </tbody>
            </table>
            <div v-if="user?.commissions_rules?.length === 0" class="border-b border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
                <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                <p class="mt-4 font-semibold text-gray-900">No results found</p>
                <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
            </div>
        </div>
    </div>
    <div v-if="$equal(selectedTab.value, 'payroll')">
        <div class="flex justify-between items-center p-6 my-3 bg-gray-50 rounded-lg">
            <div class="flex gap-2 items-center">
                <h2 class="text-base font-semibold leading-7 text-gray-900">Total To Pay: </h2>
                <p class="text-base font-semibold leading-7 text-gray-500">
                    {{ (payrolls?.stats?.payable || 0) < 0 ? '- ' : '' }}{{ $formatAmount(user?.amount_payable || 0) }}
                </p>
            </div>
        </div>
        <div>
            <div class="flex items-center justify-between pt-6  pb-3">
                <div class="flex items-center gap-3">
                    <vue-date-picker v-model="dateRange" month-picker :clearable="false" />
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
<!--                    <button type="button"  class="flex rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600" @click="calculatePayroll"> Calculate Payroll</button>-->
                </div>
            </div>

        </div>
       <div class="pb-6 relative overflow-x-auto">
           <table class="w-full table-auto">
               <div v-if="isExpenseButtonEnable()" class="absolute  left-10 top-2.5 flex h-6 items-start space-x-3  sm:left-10">
                   <button @click="accure" type="button" class="rounded-md bg-indigo-600 px-2  py-1 text-sm font-semibold text-white shadow-sm  z-30 cursor-pointer hover:bg-indigo-500 focus-visible:outline-indigo-600 outline-none">Accrue</button>
               </div>
               <thead class="bg-gray-100">
                   <tr class="text-sm leading-6 text-gray-900 border-b border-gray-900/5">
                       <th scope="col" class="relative px-7 sm:w-12 sm:px-6">
                           <input v-if="payrolls?.data?.length > 0 && !payrollLoading" :disabled="payrolls?.data?.every(p => p.status === 'paid' || p.status === 'accrued')" :class="[payrolls?.data?.every(p => p.status === 'paid' || p.status === 'accrued') ? 'cursor-not-allowed opacity-50':'']" type="checkbox" class="absolute left-4 top-1/2 -mt-2 h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" :checked="indeterminate || selectedPeople.length === payrolls?.data?.length" :indeterminate="indeterminate" @change="selectedPeople = $event.target.checked ? payrolls?.data?.map((p) => p.id) : payrolls?.data?.filter((balance)=> balance.paid).map((p) => p.id)" />
                       </th>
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
               <tr v-if="payrolls?.data?.length > 0 && !payrollLoading" v-for="payroll in payrolls?.data"  :key ="payroll.id" :class="[selectedPeople.includes(payroll.id) && 'bg-gray-50']"   class="border-b py-3.5 border-gray-900/10">
                   <td class="relative px-7 sm:w-12 sm:px-6">
                       <div v-if="selectedPeople.includes(payroll.id)" class="absolute inset-y-0 left-0 w-0.5 bg-indigo-600"></div>
                       <input :disabled="payroll?.status === 'paid' || payroll?.status === 'accrued'"
                              :class="[payroll?.status === 'paid' || payroll?.status === 'accrued' ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer']"
                              type="checkbox"
                              class="absolute left-4 top-1/2 -mt-2 h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600"
                              :value="payroll.id" v-model="selectedPeople"/>
                   </td>
                   <td class="">
                       <div class="px-3 text-sm text-gray-500">{{ $timeFormat(payroll?.created_at) }}</div>
                   </td>
                   <td class="">
                       <div class="px-3 text-sm text-gray-500">{{ payroll?.description }}</div>
                   </td>
                    <td class="px-4 py-5 text-sm text-gray-500 ">
                        <span
                            v-if="payroll?.reference"
                            @click="handleReferenceClick(payroll)"
                            :class="[
                                payroll.reference.startsWith('WO')
                                    ? 'text-indigo-600 hover:text-indigo-500 cursor-pointer'
                                    : 'text-gray-700',
                                'font-semibold'
                            ]"
                        >
                            {{ payroll.reference }}
                        </span>
                        <span v-else>{{ payroll.description }}</span>
                    </td>
                   <td class="px-4 py-5 text-sm text-gray-500 ">{{ $formatAmount(payroll.amount) }}</td>
                   <td class="px-4 py-5 text-sm text-gray-500 ">
                       <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset"
                             :class="{
                         'bg-red-50 text-red-700 ring-red-600/20': payroll.status === 'unpaid',
                         'bg-yellow-50 text-yellow-700 ring-yellow-600/20': payroll.status === 'accrued',
                         'bg-green-50 text-green-700 ring-green-600/20': payroll.status === 'paid'
                       }">{{ (payroll.status) }}</span>
                   </td>
               </tr>
               </tbody>
           </table>
           <div v-if="payrolls?.data?.length === 0 && !payrollLoading" class="border-b border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
               <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
               <p class="mt-4 font-semibold text-gray-900">No results found</p>
               <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
           </div>
           <div v-if="payrollLoading" class="py-6 w-full flex justify-center items-center flex-col min-h-64">
               <Loader :isLoading="payrollLoading" />
           </div>
       </div>
    </div>
<BaseSalaryDrawer :open="baseSalaryDrawerOpen" :selectedBaseSalary="selectedBaseSalary" @close="closeBaseSalaryDrawer"/>
<CommissionDrawer :open="commissionDrawerOpen" :selectedCommission="selectedCommission" @close="closeCommissionDrawer"/>
<ApplyCommissionDrawer :open="applyCommissionDrawerOpen"  @close="closeApplyCommissionDrawer"/>
<ExpenseDrawer :referenceType="'payroll'"  :type="'expense'" :referenceData="balanceReferenceData" @expenseCreated="expenseCreated" :open="expenseDrawerOpen"  @close="closeExpenseDrawer"></ExpenseDrawer>
 <IncomeDrawer :open="showIncomeDrawer" :referenceType="'payroll'"  @close="closeIncomeDrawer" @incomeCreated="incomeCreated"></IncomeDrawer>
</template>

<script setup>
import {ref, computed, inject, onMounted, watch} from 'vue';
import {
    Popover,
    PopoverButton,
    PopoverGroup,
    PopoverPanel
} from '@headlessui/vue'
import {NoSymbolIcon} from "@heroicons/vue/24/outline/index.js";
import BaseSalaryDrawer from "./BaseSalaryDrawer.vue";
import CommissionDrawer from "../PayrollAndCommission/CommissionDrawer.vue";
import store from "../../../../store/index.js";
import {useRoute, useRouter} from "vue-router";
import Loader from "../../../reuseable/Loader.vue";
import ApplyCommissionDrawer from "./ApplyCommissionDrawer.vue";
import ExpenseDrawer from "../../../inventory/components/expenses/ExpenseDrawer.vue";
import {ChevronDownIcon} from "@heroicons/vue/20/solid/index.js";
import { FunnelIcon as FunnelIconOutline,  } from '@heroicons/vue/24/outline'
import { FunnelIcon as FunnelIconSolid} from "@heroicons/vue/20/solid/index.js";
import IncomeDrawer from "../../../finance/incomes/IncomeDrawer.vue";
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const user = computed(() => store.state.users.user);
const user_commissions_rules = computed(() => store.state.users.user?.commissions_rules);
const commissions = computed(() => store.state.commission.data);
const baseSalaries = computed(() => store.state.baseSalary.data);
let employees = computed(()=> store.state.users.data)
const now = new Date();
const dateRange = ref({
    month: now.getMonth() ,
    year: now.getFullYear()
});
const expenseDrawerOpen = ref(false);
const tabs = ref([
    { name: 'Payroll Summary', value: 'payroll',  current: true },
    { name: 'Base Salary', value: 'base_salary',  current: false },
    {name: 'Commission Rules', value: 'commission',  current: false },
]);
const selectedTab = computed(() => {
    return tabs.value.find(tab => tab.current);
});
function getUser(id) {
    return employees.value.find((emp)=> emp.id === id) ?? {}
}
function isExpenseButtonEnable(){
    const idSet = new Set(selectedPeople.value);
    if(payrolls.value?.data?.filter(item => idSet.has(item.id) && !item.paid).length > 0){
        return true
    }else
    {
        return false
    }
}
const accure = () => {
    const idSet = new Set(selectedPeople.value);
    balanceReferenceData.value = payrolls.value?.data?.filter(item => idSet.has(item.id) && !item.paid);
    payrollLoading.value = true
    store.dispatch('payroll/accrues', {payrolls: payrolls.value?.data?.filter(item => idSet.has(item.id) && !item.paid).map((i)=>i.id)}).then((res)=>{
        payrollLoading.value = false
        getPayrolls()
    }).catch(() => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        payrollLoading.value = false
    });
}
function calculatePayroll(){
    store.dispatch('payroll/calculatePayroll').then((res)=>{})
}
const closeExpenseDrawer = () => {
    expenseDrawerOpen.value = false
}
function switchTab(event) {
    const selectedTabName = event.target.value;
    tabs.value.forEach(tab => {
        tab.current = tab.name === selectedTabName;
    });
    switchTabData(selectedTabName)
}
function selectTab(selectedTab) {
    tabs.value.forEach(tab => {
        tab.current = tab.name === selectedTab.name;
    })
    switchTabData(selectedTab)
}
function switchTabData(selectedTab){

}
const route = useRoute();
const router = useRouter();
const applyCommissionDrawerOpen = ref(false);
const selectedPeople = ref([])
const selectedBalance = ref([])
const indeterminate = computed(() => selectedBalance.value.length > 0 && selectedBalance.value.length < payrolls.value?.data?.length)
const openApplyCommissionDrawer = () => {
    applyCommissionDrawerOpen.value = true
}
const closeApplyCommissionDrawer = () => {
    applyCommissionDrawerOpen.value = false
}
onMounted(() => {
    if(route.params.id && !Object.keys(user.value).length){
        store.dispatch('users/getUser', route.params.id).then((res) => {
            setBreadcrumbs([
                { name: 'Settings', to: { name: 'Settings' }, current: false },
                { name: 'Employees', to: { name: 'UsersSetting' }, current: false },
                { name: res.data.data.full_name, to: {name: 'UserGeneral', params: {id: res.data.data.id}}, current: false },
                { name: 'Payroll', to: '', current: true },

            ]);
        });
    }else{
        setBreadcrumbs([
            { name: 'Settings', to: { name: 'Settings' }, current: false },
            { name: 'Employees', to: { name: 'UsersSetting' }, current: false },
            { name: user.value?.full_name, to: {name: 'UserGeneral', params: {id: user.value?.id}}, current: false },
            { name: 'Payroll', to: '', current: true },
        ]);
    }
})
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
                value: 'accrued',
                label: 'Accrued',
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
function getMonthName(monthIndex) {
    const months = [
        'January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'
    ];
    return months[monthIndex];
}
const isLoading = ref(false);
const commissionDrawerOpen = ref(false);
const selectedCommission = ref(null);
const payrollLoading = ref(false);
function openCommissionDrawer(commission = null){
    commissionDrawerOpen.value = true
    selectedCommission.value = commission

}
function closeCommissionDrawer(){
    commissionDrawerOpen.value = false
    selectedCommission.value = null
}
const baseSalaryDrawerOpen = ref(false);
const selectedBaseSalary = ref(null);
function openBaseSalaryDrawer(salary = null){
    baseSalaryDrawerOpen.value = true
    selectedBaseSalary.value = salary

}
function closeBaseSalaryDrawer(){
    baseSalaryDrawerOpen.value = false
    selectedBaseSalary.value = null
}
const payFrequencies = ref([
    {id: 1, name: 'Monthly' , value: 'monthly'},
    {id: 2, name: 'Weekly', value: 'weekly'},
    {id: 3, name: 'Hourly', value: 'hourly'},
])
const dayFrequencies = ref([
    {id: 1, name: 'First day of the month' , value: 'first_day_of_the_month'},
    {id: 2, name: 'Last day of the month', value: 'last_day_of_the_month'},
    {id: 3, name: 'Specific day of the month', value: 'specific_day_of_the_month'},
    {id: 4, name: 'Weekly', value: 'weekly'},
    {id: 4, name: 'Bi-weekly', value: 'biweekly'},
])
onMounted(() => {
    if(Object.keys(user.value).length) Promise.all([getPayrolls(), getBaseSalaries()]);
})
watch(user, (newVal) => {
    if(newVal){
        Promise.all([getPayrolls(), getBaseSalaries()]);
    }
})
watch([dateRange, filters], (newVal) => {
        getPayrolls();
}, {deep: true})
function expenseCreated(){
    getPayrolls();
}
const payrolls = computed(() => store.state.users.payrolls);
function getBaseSalaries(){
    isLoading.value = true
    store.dispatch('baseSalary/getBaseSalaries', {url: `/base-salaries?employee_id=${user.value.id}`}).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Error fetching Base Salaries' }, { root: true });
    }).finally(()=> isLoading.value = false);
}
function navigate(id)
{
   router.push({name: 'WorkOrderDetails', params: {id: id}})
}

function handleReferenceClick(payroll) {
    if (!payroll?.reference) {
        return;
    }

    const commissionable = payroll?.commission?.commissionable;
    if (!commissionable) {
        return;
    }

    if (payroll.reference.startsWith('WO')) {
        const workOrderId = commissionable.work_order?.id || commissionable.workOrder?.id;
        if (workOrderId) {
            router.push({ name: 'WorkOrderDetails', params: { id: workOrderId } });
        }
        return;
    }

    if (commissionable?.id) {
        router.push({ name: 'SaleDetails', params: { id: commissionable.id } });
    }
}
function getPayrolls(){

    payrollLoading.value = true
    const selectedOptions = filters.value.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
    const month = encodeURIComponent(JSON.stringify(dateRange.value));
    store.dispatch('users/getPayrolls', {url: `/payrolls?employee_id=${user.value.id}&month=${month}&filters=${filterString}` }).then((res)=>{
    }).catch(error => {
        console.log(error)
        store.dispatch('notification/showErrorNotification', { message: 'Error fetching Payroll' }, { root: true });
    }).finally(()=> payrollLoading.value = false);
}
const showIncomeDrawer = ref(false);
const balanceReferenceData = ref([]);
function openIncomeDrawer(){
    showIncomeDrawer.value = true
}
watch(payrolls, (newVal)=>{
    if(newVal?.data?.length > 0){
        newVal?.data?.forEach((balance)=>{
            if(balance.paid){
                selectedPeople.value.push(balance.id);
            }
        })
    }
})

function incomeCreated(){
    getPayrolls();
    balanceReferenceData.value = []
    selectedPeople.value = []
}
function closeIncomeDrawer(){
    showIncomeDrawer.value = false
    balanceReferenceData.value = []
}

</script>
