<template>
    <div class="pb-6 ">
        <h2 class="text-base font-semibold leading-7 text-gray-900">Payroll</h2>
        <p class="mt-1 text-sm leading-6 text-gray-500">View employee payrolls</p>
    </div>
    <div>
<!--        <div class="flex justify-between py-6">-->
<!--            <h2 class="text-base font-semibold leading-7 text-gray-900">Base Salary</h2>-->
<!--            <button v-has-permission="'create-payroll-permissions'" @click="openBaseSalaryDrawer(null)" type="button"-->
<!--                    class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500"><span-->
<!--                aria-hidden="true">+</span>  Base Salary-->
<!--            </button>-->
<!--        </div>-->
        <div class="space-y-2 overflow-x-auto  sm:grid sm:gap-4 sm:space-y-0">
            <table class="w-full table-auto">
                <thead class="bg-gray-100">
                <tr class="text-sm leading-6 text-gray-900 border-b border-gray-900/5">
                    <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold text-gray-900">
                       Name
                    </th>
                    <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold text-gray-900">
                        Role
                    </th>
                    <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold text-gray-900">
                        Base Salary
                    </th>
                    <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold text-gray-900">
                        Salary Type
                    </th>
                    <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold text-gray-900">
                        Commissions
                    </th>
                </tr>
                </thead>
                <tbody>
                <tr v-if="users?.length > 0 &&!isLoading" v-for="(user, key) in users" :key="key"  class="border-b py-3.5 border-gray-900/10">
                    <td class="flex  items-center px-3.5 py-3.5 text-sm">
                        <img v-if="user?.image?.content " :src="user?.image?.content " alt="" class="inline-flex  object-cover h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                        <span v-if="!user?.image?.content " class="inline-flex h-7 w-7 items-center justify-center  rounded-full bg-gray-500">
                                                   <span class="text-sm font-medium leading-none text-white">{{user?.name_prefix ?? 'WC' }}</span>
                                                </span>
                        <span class="ml-2 mr-2 font-medium text-gray-900">{{ user.full_name }}
                                                 <p class=" text-xs font-normal text-gray-600" aria-hidden="true">{{ (user?.role?.name)}}</p>
                                                </span>
                    </td>
                    <td class="">
                        <div class="px-3.5 py-3.5 text-gray-500 text-sm"><span class="">{{ (user.role.name) }}</span> </div>
                    </td>
                    <td class="">
                        <div class="px-3.5 py-3.5 text-gray-500 text-sm">
                            <button v-if="!user.base_salary" @click="openBaseSalaryDrawer(null, user.id)" type="button"
                                    class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500"><span
                                aria-hidden="true">+</span>  Base Salary
                            </button>
                            <span v-else  class="text-sm leading-6 flex items-center">{{ $formatAmount(user.base_salary.base_salary) }} <span @click="openBaseSalaryDrawer(user.base_salary, user.id)" ><PencilSquareIcon class="h-5 w-5 ml-2 text-indigo-600 font-semibold cursor-pointer" ></PencilSquareIcon></span></span>

                        </div>
                    </td>
                    <td class="">
                        <div v-if="user.base_salary" class="px-3.5 py-3.5 text-gray-500 text-sm">{{ payFrequencies.find((frequency) => frequency.value === user?.base_salary.salary_type)?.name }}</div>
                    </td>
                    <td class="">
                        <div class="px-3.5 py-3.5 text-gray-500 text-sm">
                            <button  v-if="!user.commissions_rules || user.commissions_rules.length === 0" @click="openApplyCommissionDrawer([], user.id)" type="button"
                                    class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500"> + Commission Rule
                            </button>
                            <div v-else  class="text-sm leading-6 flex items-center"> {{user.commissions_rules.length }} Rule(s)
                                <PencilSquareIcon class="h-5 w-5 ml-2 text-indigo-600 font-semibold cursor-pointer" @click="openApplyCommissionDrawer(user.commissions_rules, user.id)"></PencilSquareIcon></div>
                        </div>
                    </td>
                </tr>
                </tbody>
            </table>
            <div v-if="users?.length === 0 && !isLoading" class="border-b border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
                <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                <p class="mt-4 font-semibold text-gray-900">No results found</p>
                <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
            </div>
            <div v-if="isLoading" class="py-6 w-full flex justify-center items-center flex-col min-h-64">
                <Loader :isLoading="isLoading" />
            </div>
        </div>
    </div>
    <BaseSalaryDrawer :open="baseSalaryDrawerOpen" :userID="userID" :selectedBaseSalary="selectedBaseSalary" @close="closeBaseSalaryDrawer"/>
    <ApplyCommissionDrawer :open="applyCommissionDrawerOpen" :userID="userID" :selectedCommission="selectedCommission"  @close="closeApplyCommissionDrawer"/>
</template>

<script setup>
import {ref, computed, inject, onMounted} from 'vue';
import {NoSymbolIcon, PencilSquareIcon} from "@heroicons/vue/24/outline/index.js";
import store from "../../../../store/index.js";
import Loader from "../../../reuseable/Loader.vue";
import BaseSalaryDrawer from "../Users/BaseSalaryDrawer.vue";
import ApplyCommissionDrawer from "../Users/ApplyCommissionDrawer.vue";
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const users = computed(() => store.state.users.data);
const expenseDrawerOpen = ref(false);
const isLoading = ref(false);
onMounted(() => {
    setBreadcrumbs([
        { name: 'Settings', to: { name: 'Settings' }, current: false },
        { name: 'Payroll & Commission Rules', to: { name: 'PayrollAndCommissionsSetting', hash: '#payroll' }, current: false },
    ]);
    getUsers()
})

function getUsers() {
    isLoading.value = true
    const relationships = ['commissions_rules', 'base_salary' ,'roles'];
    const encodedRelationships = encodeURIComponent(JSON.stringify(relationships));
    store.dispatch('users/getUsers', {
        url: `/users?with=${encodedRelationships}`
    }).finally(()=> isLoading.value = false);
}

const selectedCommission = ref(null);
const payrollLoading = ref(false);
const baseSalaryDrawerOpen = ref(false);
const selectedBaseSalary = ref(null);
const userID = ref(null);
const payFrequencies = ref([
    {id: 1, name: 'Monthly' , value: 'monthly'},
    {id: 2, name: 'Weekly', value: 'weekly'},
    {id: 3, name: 'Hourly', value: 'hourly'},
])
function openBaseSalaryDrawer(salary = null, id){
    baseSalaryDrawerOpen.value = true
    selectedBaseSalary.value = salary
    userID.value = id;
}
function closeBaseSalaryDrawer(){
    baseSalaryDrawerOpen.value = false
    selectedBaseSalary.value = null
    userID.value = null
}

const applyCommissionDrawerOpen = ref(false);
const openApplyCommissionDrawer = (commissions,id) => {
    applyCommissionDrawerOpen.value = true
    selectedCommission.value = commissions
    userID.value = id;
}
const closeApplyCommissionDrawer = () => {
    applyCommissionDrawerOpen.value = false
    selectedCommission.value = null
    userID.value = null
}



</script>
