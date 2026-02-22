<template>
    <div class=" px-8">
        <div class="flow-root">
            <div class="-mx-2 -my-2  sm:-mx-6 lg:-mx-10 pb-12 ">
                <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-2">
                    <div class="py-2 flex items-center justify-between gap-x-3">
                        <div>
                            <div class="flex items-center" id="popoverEmployee">
                                <div class="relative md:mr-4 hidden md:block" id="popoverReportTypes">
                                    <button
                                        type="button"
                                        @click="togglePopoverReportTypes"
                                        class="flex items-center gap-x-1.5 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                    >
                                        <FunnelIconSolid v-if="selectedReportTypes.length > 0" class="mr-2 h-5 w-5 flex-none text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                        <FunnelIconOutline v-else class="mr-2 h-5 w-5 flex-none text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                        Type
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
                                        <div v-if="isPopoverOpenReportTypes" class="absolute left-0 z-10 mt-2 w-64 origin-top-right overflow-hidden rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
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
                                <div class="relative md:mr-4 hidden md:block" id="popoverBranches">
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
                                        <div v-if="isPopoverOpenBranches" class="absolute left-0 z-10 mt-2 w-48 origin-top-right overflow-hidden rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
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
                                <DateRangePicker v-model="dateRange" :clearable="false"  :teleport="true" :defaultSelectedPreset="'today'" :className="'flex-1'" />
                            </div>
                        </div>

                        <button type="button" @click="runReport" :class="{'flex rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600': true }">Run Report</button>
                    </div>
                    <div class="z-0 mt-2 relative w-full">
                        <!-- Table with sticky header and scrollable body -->
                        <div class="overflow-auto" style="max-height: 700px;"  @scroll.passive="handleScroll">
                            <table class="min-w-full table-fixed">
                                <thead class="bg-gray-50 sticky top-0 z-10">
                                <tr class=" border-b border-gray-200">
                                    <th class="py-3.5 pr-3 pl-4 text-left text-sm font-semibold whitespace-nowrap text-gray-900 ">
                                        Reference
                                    </th>
                                    <th class="py-3.5 px-2 text-left text-sm font-semibold whitespace-normal break-words text-gray-900">
                                        Item/Service
                                    </th>
                                    <th class="py-3.5 px-2 text-left text-sm font-semibold whitespace-nowrap text-gray-900">
                                        Total Sale
                                    </th>
                                    <th class="py-3.5 px-2 text-left text-sm font-semibold whitespace-nowrap text-gray-900">
                                        Cost
                                    </th>
                                    <th class="py-3.5 px-2 text-left text-sm font-semibold whitespace-nowrap text-gray-900">
                                        Commission
                                    </th>
                                    <th class="py-3.5 px-2 text-left text-sm font-semibold whitespace-nowrap text-gray-900">
                                        Profit
                                    </th>
                                    <th class="py-3.5 px-2 text-left text-sm font-semibold whitespace-nowrap text-gray-900">
                                        Markup
                                    </th>
                                    <th class="py-3.5 px-2 text-left text-sm font-semibold whitespace-nowrap text-gray-900">
                                        Margin
                                    </th>
                                </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white" :class="results.length > 0 ? 'border-b border-gray-200': ''" ref="scrollContainer">
                                <tr v-for="item in results" :key="item.id">
                                    <td
                                        class="py-2 pr-3  pl-4 text-sm whitespace-nowrap  text-indigo-600 font-semibold cursor-pointer hover:text-indigo-500"
                                    >
                                        {{ item.uid }}
                                    </td>
                                    <td class="px-2 py-2 text-sm whitespace-normal break-words font-medium  text-gray-900">
                                        <div class="font-medium text-gray-900 inline-flex gap-1" v-for="(i,key) in item?.asset">
                                            <span v-if="key > 0" class="mr-1">{{ (i.name) }}</span>
                                        </div>
                                    </td>
                                    <td class="px-2 py-2 text-sm whitespace-nowrap text-gray-500">
                                        {{ $formatAmount(item.total_sale) }}
                                    </td>
                                    <td class="px-2 py-2 text-sm whitespace-nowrap text-gray-500">
                                        {{ $formatAmount(item.cost) }}
                                    </td>
                                    <td class="px-2 py-2 text-sm whitespace-nowrap text-gray-500">
                                        {{ $formatAmount(item?.commission || 0) }}
                                    </td>
                                    <td
                                        :class="[
                                                        item.gross_profit > 0 ? 'text-green-500 font-semibold'
                                                          : item.gross_profit === 0 ? 'text-gray-500'
                                                          : 'text-red-500 font-semibold',
                                                        'px-2 py-2 text-sm whitespace-nowrap'
                                                      ]"
                                    >
                                        {{ $formatAmount(item.gross_profit) }}
                                    </td>
                                    <td  :class="[
                                                        item.markup > 0 ? 'text-green-500 font-semibold'
                                                          : item.markup === 0 ? 'text-gray-500'
                                                          : 'text-red-500 font-semibold',
                                                        'px-2 py-2 text-sm whitespace-nowrap'
                                                      ]">
                                        {{item.markup.toFixed(2)}}%
                                    </td>
                                    <td  :class="[
                                                        item.margin > 0 ? 'text-green-500 font-semibold'
                                                          : item.margin === 0 ? 'text-gray-500'
                                                          : 'text-red-500 font-semibold',
                                                        'px-2 py-2 text-sm whitespace-nowrap'
                                                      ]">
                                        {{item.margin.toFixed(2)}}%
                                    </td>

                                </tr>
                                <tr v-if="isNextRecordsLoading">
                                    <td colspan="10" class="py-4 w-full text-center">
                                        <div class="w-full flex justify-center items-center">
                                            <Loader :isLoading="isNextRecordsLoading" />
                                        </div>
                                    </td>
                                </tr>

                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination / No Results / Loading States -->
                        <div v-if="results.length && !isLoading" class="pt-3.5">
                            <p class="text-sm text-gray-700">
                                Total results
                                <span class="font-medium">{{ results.length }}</span>
                            </p>
                        </div>
                        <div v-else-if="!isLoading" class="text-center py-14">
                            <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                            <h3 class="mt-2 text-sm font-semibold text-gray-900">No results found</h3>
                            <p class="mt-1 text-sm text-gray-500">
                                We couldn't find anything. Please try again.
                            </p>
                            <div class="mt-6">
                                <button
                                    @click="runReport"
                                    type="button"
                                    class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                                >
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
</template>

<script setup>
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
onMounted(() => {
    setBreadcrumbs([
        { name: 'Reports', to: {name: 'Reports'}, current: false },
        { name: 'Sales', to: {name: 'Reports'}, current: false },
        { name: 'Profit Report', to: {name: 'Reports'}, current: true }
    ]);
});
const report_types = [
    {
        name: 'Work Order',
        value: 'work order'
    },
    {
        name: 'Sale',
        value: 'sale'
    }
];
const scrollContainer = ref(null);
const selectedReportTypes = ref(['work order', 'sale']);
const isLoading = ref(false);
const isNextRecordsLoading = ref(false);
const selectedBranches = ref([]);
const isPopoverOpen = ref(false);
const isPopoverOpenReportTypes = ref(false);
const isPopoverOpenBranches = ref(false);
const selectedEntry = ref(null);
const selectedEmployee = ref(null);
const employees = computed(
    () => store.state.employee.data,
)
watch(current_branch, (newVal)=>{
    if(newVal){
        selectedBranches.value.push(newVal?.id)
    }
});
onMounted(()=>{
    if(current_branch.value){
        selectedBranches.value.push(current_branch.value?.id)
    }
});

function togglePopoverReportTypes() {
    isPopoverOpenReportTypes.value = !isPopoverOpenReportTypes.value;
}
function togglePopover() {
    isPopoverOpen.value = !isPopoverOpen.value;
}
function togglePopoverBranches() {
    isPopoverOpenBranches.value = !isPopoverOpenBranches.value;
}
const searchText = ref('');
const dateRange = ref([]);
const results = ref([]);
const pagination = ref([]);
const resultLength = ref(0)
const statusGroups = ref([]);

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
    const selectedReportTypesId = selectedReportTypes.value.length ? selectedReportTypes.value : [];
    const selectedBranchesId = selectedBranches.value.length ? selectedBranches.value : [];
    const dateRangeString = dateRange.value ? dateRange.value : [];
    const reportTypeString = encodeURIComponent(JSON.stringify(selectedReportTypesId));
    const branchesString = encodeURIComponent(JSON.stringify(selectedBranchesId));
    const dateString = encodeURIComponent(JSON.stringify(dateRangeString));
    store.dispatch('getReport',{
        url: `/reports/profit?type=${reportTypeString}&branches=${branchesString}&date_range=${dateString}`
    }).then((response) => {
        results.value = response.data.data.data;
        pagination.value = response.data.data.pagination;
    }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Error fetching Report' }, { root: true });
        console.error(`Error: ${error}`);
    }).finally(()=> isLoading.value = false);
}

function handleDrawerResult(data){
    runReport()
}
function handleScroll() {
    const el = scrollContainer.value;
    if (!el || isLoading.value) return;
    const nearBottom = el.scrollTop + el.clientHeight >= el.scrollHeight - 20;
    if (nearBottom && pagination.value?.next_cursor) {
        getNextRecords()
    }
}
function getNextRecords() {
    const selectedReportTypesId = selectedReportTypes.value.length ? selectedReportTypes.value : [];
    const selectedBranchesId = selectedBranches.value.length ? selectedBranches.value : [];
    const dateRangeString = dateRange.value ? dateRange.value : [];
    const reportTypeString = encodeURIComponent(JSON.stringify(selectedReportTypesId));
    const branchesString = encodeURIComponent(JSON.stringify(selectedBranchesId));
    const dateString = encodeURIComponent(JSON.stringify(dateRangeString));
    const nextCursorUrl = `/reports/profit?type=${reportTypeString}&branches=${branchesString}&date_range=${dateString}&cursor=${pagination.value.next_cursor}`;
    if (!nextCursorUrl || isNextRecordsLoading.value) return;
    isNextRecordsLoading.value = true;

    store.dispatch('getReport', { url: nextCursorUrl })
        .then((response) => {
            const newData = response.data.data.data;
            results.value = [...results.value, ...newData];
            pagination.value = response.data.data.pagination;
        })
        .catch(error => {
            store.dispatch('notification/showErrorNotification', { message: 'Error fetching next page' }, { root: true });
            console.error(`Error: ${error}`);
        })
        .finally(() => {
            isNextRecordsLoading.value = false;
        });
}
const handleClickOutside = (event) => {
    const popover = document.getElementById('popoverEmployee');
    if (popover && !popover.contains(event.target)) {
        isPopoverOpen.value = false;
    }
};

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

const handleClickOutsideReportTypes = (event) => {
    const popover = document.getElementById('popoverReportTypes');
    if (popover && !popover.contains(event.target)) {
        isPopoverOpenReportTypes.value = false;
    }
};
onMounted(() => {
    document.addEventListener('click', handleClickOutsideReportTypes);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutsideReportTypes);
});
</script>
