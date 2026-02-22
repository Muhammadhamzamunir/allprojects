<template>
    <div class="max-w-8xl px-8 ">
        <div class="flow-root ">
            <div class="-mx-2 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-10 pb-12 scrollbar-hide ">
                <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-2">
                    <div class="py-2 flex items-center justify-between gap-x-3">
                        <div>

                            <div class="flex items-center" id="popoverEmployee">
                                <div class="relative md:mr-4 hidden md:block"  v-if="employees.length > 0">
                                    <button
                                        type="button"
                                        @click="togglePopover"
                                        class="flex items-center gap-x-1.5 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                    >
                                        <FunnelIconSolid v-if="selectedEmployees.length > 0" class="mr-2 h-5 w-5 flex-none text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                        <FunnelIconOutline v-else class="mr-2 h-5 w-5 flex-none text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                        Employees
                                        <span v-if="selectedEmployees.length === employees.length" class="ml-1.5 rounded bg-gray-200 px-1.5 py-0.5 text-xs font-semibold tabular-nums text-gray-700">All</span>
                                        <span v-else-if="selectedEmployees.length > 0" class="ml-1.5 rounded bg-gray-200 px-1.5 py-0.5 text-xs font-semibold tabular-nums text-gray-700">{{ selectedEmployees.length }}</span>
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
                                                <div v-for="employee in employees" :key="employee.id" class="flex items-center px-4 py-2 hover:bg-gray-100 cursor-pointer">
                                                    <input
                                                        :id="employee.id"
                                                        :name="employee.id"
                                                        v-model="selectedEmployees"
                                                        type="checkbox"
                                                        :value="employee.id"
                                                        class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                                    />
                                                    <label
                                                        :for="employee.id"
                                                        class="ml-3 whitespace-nowrap pr-6 text-sm font-medium flex items-center gap-2 text-gray-900"
                                                    >
                                                        <img v-if="employee?.image?.content " :src="employee?.image?.content " alt="" class="inline-flex object-cover h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                                                        <span v-if="!employee?.image?.content " class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                                                         <span class="text-xs font-medium leading-none text-white p-1">{{employee?.name_prefix ?? 'WC' }}</span>
                                                        </span>
                                                        <div>
                                                            {{ employee.full_name }}
                                                            <p class="text-xs text-gray-600 font-normal ">{{ (employee.roles[0]?.name)}}</p>
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </transition>
                                </div>

                                <div class="relative md:mr-4 hidden md:block " id="popoverBranches" v-if="branches.length > 0">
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

<!--                                <VueDatePicker time-picker-inline  v-model="dateRange" :format="$dateRangeFormat()" range/>-->
                                <DateRangePicker v-model="dateRange" :defaultSelectedPreset="'today'"  :className="'flex-1'" />
                              </div>
                        </div>

                        <button type="button" v-has-permission="'run-reports'" @click="runReport" :class="{'flex rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600': true }">Run Report</button>
                    </div>

                    <div class=" z-0 mt-2 relative   " style="min-height: 600px">
                        <div class="border-gray-200 bg-white py-4 rounded-lg">
                            <div class="mx-auto flex max-w-8xl items-center justify-between px-4 sm:px-6 lg:px-6">
                                <div class="flex gap-x-2 text-sm font-semibold text-gray-900">
                                    <div v-if="dateRange && dateRange?.length > 0">
                                        {{ new Date(dateRange[0]).toLocaleDateString('en-US', {
                                        weekday: 'short',
                                        year: 'numeric',
                                        month: 'short',
                                        day: 'numeric',
                                        hour: '2-digit',
                                        minute: '2-digit',
                                        second: '2-digit'
                                    }) + '' }}
                                        to
                                        {{ new Date(dateRange[1] || new Date()).toLocaleDateString('en-US', {
                                        weekday: 'short',
                                        year: 'numeric',
                                        month: 'short',
                                        day: 'numeric',
                                        hour: '2-digit',
                                        minute: '2-digit',
                                        second: '2-digit'
                                    }) + '' }}
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div>

                            <table  class="min-w-full divide-y divide-gray-300 border-b border-gray-200">
                                <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6 whitespace-nowrap ">Employee Name</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 max-w-24">Day</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 max-w-24">Clock In</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Clock Out</th>
<!--                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Break Hours</th>-->
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Working Hours</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900"></th>
                                </tr>
                                </thead>
                                <tbody v-if="!isLoading" class="divide-y divide-gray-200 bg-white ">
                                <template v-for="user in groupedData" :key="user.id">
                                    <tr   class="cursor-pointer bg-gray-50">
                                        <td class="whitespace-nowrap py-3 px-3 text-sm"><div class="font-medium text-gray-900 pl-4">{{ user?.full_name }}</div></td>
                                        <td class="whitespace-nowrap py-3 px-3 text-sm text-gray-500"> </td>
                                        <td class="whitespace-nowrap py-3 px-3 text-sm text-gray-500"></td>
                                        <td class="whitespace-nowrap py-3 px-3 text-sm text-gray-500"></td>
                                        <td class="whitespace-nowrap py-3 px-3 text-sm text-gray-500">
                                            <span v-if="user?.entries.length > 0">
                                            {{user.total_hours.toFixed(2)}}h
                                        </span></td>
                                        <td class="whitespace-nowrap py-3 px-3 text-sm text-gray-500">
                                            <div class="font-normal text-gray-500 flex  items-end justify-end gap-2" @click="openClockEntriesDrawer(null,user.id)">
                                                <button  type="button" class="font-semibold text-indigo-600 hover:text-indigo-500  "> + New Entry </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr v-if="user?.entries.length > 0 " v-for="result in user?.entries" :key="result.id" class="cursor-pointer">
                                        <td >
                                        </td>
                                        <td class="whitespace-nowrap py-5 px-3 text-sm text-gray-500"> {{ new Date(result.clock_in).toLocaleDateString('en-US', {weekday: 'short' , year: 'numeric', month: 'short', day: 'numeric'}) + '' }}</td>
                                        <td class="whitespace-nowrap py-5 px-3 text-sm text-gray-500">{{ new Date(result.clock_in).toLocaleTimeString('en-US', { hour: 'numeric', minute: 'numeric', hour12: true }) }}</td>
                                        <td class="whitespace-nowrap py-5 px-3 text-sm text-gray-500">{{ result.clock_out ? new Date(result.clock_out).toLocaleTimeString('en-US', { hour: 'numeric', minute: 'numeric', hour12: true }) : '---' }}</td>
<!--                                        <td class="whitespace-nowrap py-3 px-3 text-sm text-gray-500">{{ result.break_duration }}</td>-->
                                        <td class="whitespace-nowrap py-5 px-3 text-sm text-gray-500">{{ result.decimal_hours_worked }}</td>
<!--                                        <td class="whitespace-nowrap py-5 px-3 text-sm text-gray-500">{{ result.user?.schedules[0]?.is_working_day ? (result.user?.shift_schedules[0]?.total_hours ?? '0.00') : '0.00' }}</td>-->
                                        <td class="whitespace-nowrap py-5 px-3 text-sm text-gray-500">
                                            <div class="font-normal text-gray-500 flex  items-end justify-end gap-2  ">
                                                <button  type="button" class="font-semibold text-indigo-600 hover:text-indigo-500"  @click="openClockEntriesDrawer(result, user.id)"> View </button>
                                                <button type="button" class="pl-3 border-l border-gray-200 font-semibold text-indigo-600 hover:text-indigo-500 " @click="deleteClockEntry(result.id)">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr v-else>
                                        <td colspan="3" class="whitespace-nowrap py-5 px-3 text-sm text-gray-500">
                                            <div class=" font-normal text-gray-500 flex  items-end justify-end gap-2">
                                               No entries found
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                                </tbody>
                            </table>
                            <div>
                            <div v-if="results.length > 0 && !isLoading">
                                <p class="text-sm text-gray-700 px-3 py-4">
                                    Showing
                                    {{ ' ' }}
                                    <span class="font-medium">{{ resultLength }}</span>
                                    {{ ' ' }}
                                    results
                                </p>
                            </div>
                            </div>

                            <div v-if="results.length === 0  && !isLoading" class="text-center py-14">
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
<ClockEntriesDrawer :open="clockEntriesDrawerOpen" @close="closeClockEntriesDrawer" :selectedEntry="selectedEntry" :selectedEmployee="selectedEmployee" @handleDrawerResult="handleDrawerResult"/>
</template>

<script setup>
import ClockEntriesDrawer from "./ClockEntriesDrawer.vue";
import { ChevronDownIcon, FunnelIcon as FunnelIconSolid} from "@heroicons/vue/20/solid/index.js";


import { FunnelIcon as FunnelIconOutline } from '@heroicons/vue/24/outline'
import store from "../../../store/index.js";
import { computed, inject, onBeforeUnmount, onMounted, ref, watch} from "vue";
import { NoSymbolIcon} from "@heroicons/vue/24/outline/index.js";
import Loader from "../../reuseable/Loader.vue";
import DateRangePicker from "../../reuseable/DateRangePicker.vue";
const current_branch = computed(() => store.state.app.current_branch)
const branches = computed(() => store.state.app.business_branches)
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const clockEntriesDrawerOpen = ref(false);
onMounted(() => {
    setBreadcrumbs([
        { name: 'Reports', to: {name: 'Reports'}, current: false },
        { name: 'Employees', to: {name: 'Reports'}, current: false },
        { name: 'Clock Entries', to: {name: 'ClockedEntriesReport'}, current: true }
    ]);
});
const selectedEmployees = ref([]);
const isLoading = ref(false);
const selectedBranches = ref([]);
const isPopoverOpen = ref(false);
const isPopoverOpenBranches = ref(false);
const selectedEntry = ref(null);
const selectedEmployee = ref(null);
const employees = computed(() => store.state.employee.data)
watch(current_branch, (newVal)=>{
    if(newVal){
        selectedBranches.value.push(newVal.id)
    }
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
const searchText = ref('');
const dateRange = ref([]);
const results = ref([]);
const resultLength = computed(() => {
    return results.value.reduce((acc, result) => {
        return acc + (result.entries ? result.entries.length : 0);
    }, 0);
});

const statusGroups = ref([]);
function openClockEntriesDrawer(row,user) {
    clockEntriesDrawerOpen.value = true
    selectedEntry.value = row
    selectedEmployee.value = user
}
function closeClockEntriesDrawer() {
    clockEntriesDrawerOpen.value = false
    selectedEntry.value = null
    selectedEmployee.value = null
}

onMounted(() => {
    store.dispatch('employee/getEmployees')
})

function clearAll(){
    filters.forEach(section => {
        section.options.forEach(option => {
            option.checked = false
        })
    })
    searchText.value = '';
    dateRange.value = [];
}

function runReport() {
    isLoading.value = true
    const selectedEmployeesId = selectedEmployees.value.length ? selectedEmployees.value : [];
    const selectedBranchesId = selectedBranches.value.length ? selectedBranches.value : [];
    const dateRangeString = dateRange.value ? dateRange.value : [];
    const employeeString = encodeURIComponent(JSON.stringify(selectedEmployeesId));
    const branchesString = encodeURIComponent(JSON.stringify(selectedBranchesId));
    const dateString = encodeURIComponent(JSON.stringify(dateRangeString));
    store.dispatch('clockEntries',{
        url: `/reports/timesheet/entries?employees=${employeeString}&branches=${branchesString}&date_range=${dateString}`
    }).then((response) => {
        results.value = response.data.data;
    }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Error fetching Report' }, { root: true });
        console.error(`Error: ${error}`);
    }).finally(()=> isLoading.value = false);
}

function handleDrawerResult(data){
runReport()
}

function deleteClockEntry(id){
    store.dispatch('deleteClockEntry', id).then(() => {
        store.dispatch('notification/showSuccessNotification', { message: 'Clock Entry Deleted' }, { root: true });
        results.value = results.value.filter(item => item.id !== id);
    }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Error deleting Clock Entry' }, { root: true });
        console.error(`Error: ${error}`);
    });
}




const handleClickOutside = (event) => {
    const popover = document.getElementById('popoverEmployee');
    if (popover && !popover.contains(event.target)) {
        isPopoverOpen.value = false;
    }
};

const groupedData = computed(() => {
    const grouped = results.value.map((entry) => {
        return {
            ...entry,
            total_schedule_hours: entry.entries.length > 0 ? entry.entries.map((entry) => entry.user.shift_schedules?.filter(schedule => schedule.is_working_day === 1).reduce((acc, schedule) => acc + parseFloat(schedule.total_hours || 0), 0)).reduce((a, b) => a + b, 0) : 0,
            total_hours: entry.entries.length > 0 ? entry.entries.reduce((acc, entry) => {return acc + parseFloat(entry.decimal_hours_worked || 0);}, 0) : 0
        };
    });
    return grouped;
});
onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside);
});

const handleClickOutsideBranches = (event) => {
    const popover = document.getElementById('popoverBranches');
    if (popover && !popover.contains(event.target)) {
        isPopoverOpenBranches.value = false;
    }
};
onMounted(() => {
    document.addEventListener('click', handleClickOutsideBranches);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutsideBranches);
});
</script>
