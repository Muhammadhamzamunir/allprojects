<template >
    <div class="lg:pb-4">
        <header class="pb-4 sm:pb-7">
            <div class=" flex justify-between  flex-wrap items-center gap-6 lg:px-0 sm:flex-nowrap ">
                <div class="flex  items-center">
                    <!--                   <h1 class="text-base font-semibold leading-7 text-gray-900 sm:border-r sm:border-gray-200 pr-6">Dashboard</h1>-->
                    <PopoverGroup class=" p-[5px] flex items-center outer-none ">
                        <Popover v-for="(section, sectionIdx) in filters" :key="section.name" class="relative inline-block  text-left outline-none ">
                            <PopoverButton class="group inline-flex justify-center text-sm font-medium text-gray-700 hover:text-gray-900 pt-1 outline-none ">
                                <FunnelIconSolid v-if="section.options.filter(option => option.checked).length > 0" class="mr-2 h-5 w-5 flex-none text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                <FunnelIconOutline v-else class="mr-2 h-5 w-5 flex-none text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                <span class="whitespace-nowrap">{{ section.name }}</span>
                                <span v-if="section.options.filter(option => option.checked).length > 0" class="ml-1.5 rounded bg-gray-200 px-1.5 py-0.5 text-xs font-semibold tabular-nums text-gray-700">{{ section.options.filter(option => option.checked).length === section.options.length ? 'All' :  section.options.filter(option => option.checked).length }}</span>
                                <ChevronDownIcon class="-mr-1 ml-1 h-5 w-5 flex-shrink-0 text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                            </PopoverButton>

                            <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                                <PopoverPanel class="absolute left-0 z-10 mt-2 origin-top-right rounded-md bg-white p-4 shadow-2xl ring-1 ring-black ring-opacity-5 focus:outline-none">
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
                <div class="flex flex-1 justify-end w-full gap-x-8 text-sm font-semibold leading-6 sm:border-r sm:border-gray-200 pr-6 ">
                    <p v-for="item in dateRangesNavigation" :key="item.name"  @click="selectDate(item)" :class="item.current ? 'text-indigo-600' : 'text-gray-700'" class="cursor-pointer whitespace-nowrap" >{{ item.name }}</p>
                </div>
                <div class="flex items-center gap-x-1">
                    <VueDatePicker time-picker-inline  v-model="dateRange" :format="$dateRangeFormat()"  range/>
                </div>
            </div>
        </header>
        <div class="grid grid-cols-1 sm:grid-cols-1  gap-4 ">
            <div class="grid grid-cols-1 lg:grid-cols-4 md:grid-cols-2 gap-4  mb-8">
                <div class="bg-white  ring-insert ring-gray-100 ring-1 shadow-md rounded-md p-6 ">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="mt-1 flex h-11 w-11 flex-none items-center justify-center rounded-lg bg-gray-50 group-hover:bg-white">
                            <WrenchScrewdriverIcon  class="h-6 w-6 text-gray-600 group-hover:text-indigo-600" aria-hidden="true" />
                        </div>
                        <p class="text-gray-500">Work Orders Revenue</p>
                    </div>
                    <p class="text-2xl font-bold">{{ $formatAmount(totals.work_order.revenue) }}</p>
                    <p class="text-gray-500">{{ totals.work_order.count }}</p>
                </div>
                <div class="bg-white shadow-md ring-insert ring-gray-100 ring-1 rounded-md p-6">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="mt-1 flex h-11 w-11 flex-none items-center justify-center rounded-lg bg-gray-50 group-hover:bg-white">
                            <ShoppingBagIcon  class="h-6 w-6 text-gray-600 group-hover:text-indigo-600" aria-hidden="true" />
                        </div>
                        <p class="text-gray-500">Sales Revenue</p>
                    </div>
                    <p class="text-2xl font-bold">{{ $formatAmount(totals.sale.revenue) }}</p>
                    <p class="text-gray-500">{{ totals.sale.count }}</p>
                </div>
                <div class="bg-white shadow-md ring-insert ring-gray-100 ring-1 rounded-md  p-6">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="mt-1 flex h-11 w-11 flex-none items-center justify-center rounded-lg bg-gray-50 group-hover:bg-white">
                            <CurrencyDollarIcon  class="h-6 w-6 text-gray-600 group-hover:text-indigo-600" aria-hidden="true" />
                        </div>
                        <p class="text-gray-500">Total Revenue</p>
                    </div>
                    <p class="text-2xl font-bold">{{$formatAmount(totals.total.revenue) }}</p>
                    <p class="text-gray-500 h-6"></p>
                </div>
                <div class="bg-white shadow-md ring-insert ring-gray-100 ring-1 rounded-md  p-6  relative">
                    <span class="absolute -top-3 right-3 rounded-full bg-indigo-600/10 px-2.5 py-1.5 text-xs font-semibold text-indigo-600">Coming Soon</span>

                    <div class="flex items-center gap-3 mb-2">
                        <div class="mt-1 flex h-11 w-11 flex-none items-center justify-center rounded-lg bg-gray-50 group-hover:bg-white">
                            <PuzzlePieceIcon  class="h-6 w-6 text-gray-600 group-hover:text-indigo-600" aria-hidden="true" />
                        </div>
                        <p class="text-gray-500">Gross Profit</p>
                    </div><p class="text-gray-500"></p>
                    <p class="text-2xl font-bold">$0</p>
                    <p class="text-gray-500 h-6"></p>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-1  gap-4 ">
            <div class="grid grid-cols-1 lg:grid-cols-4 md:grid-cols-2 gap-4 mb-8">
                <div class="bg-white ring-insert ring-gray-100 ring-1 shadow-md rounded-md p-6 pt-5 ">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-lg font-semibold  text-left ">Leads</h3>
                        <router-link :to="{name:'Leads'}" class="px-3  text-sm text-indigo-600 cursor-pointer font-semibold hover:text-indigo-500">View all</router-link>
                    </div>
                    <div class="grid grid-cols-3 sm:grid-cols-1 text-center gap-4 ">
                        <div class="grid grid-cols-2 sm:grid-cols-1 text-center gap-4">
                            <div v-if="stats?.leads_by_status" v-for="([key, value], index) in Object.entries(stats?.leads_by_status)" :key="index" class="flex justify-between bg-white items-center rounded-md p-2 text-center relative">
                                <p class="text-gray-500" >{{ (key) }}</p>
                                <p class="text-xl font-bold" >{{ value || 0 }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white ring-insert ring-gray-100 ring-1 shadow-md rounded-md p-6 pt-5 ">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-lg font-semibold text-left  ">Estimates</h3>
                        <router-link :to="{name: 'WorkOrders'}" class="px-3  text-sm text-indigo-600 cursor-pointer font-semibold hover:text-indigo-500">View all</router-link>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-1 text-center gap-4">
                        <div v-if="stats?.estimates_by_status" v-for="([key, value], index) in Object.entries(stats?.estimates_by_status)" :key="index" class="flex justify-between bg-white items-center rounded-md p-2 text-center relative">
                            <p class="text-gray-500">{{ (key) }}</p>
                            <span class="flex gap-x-1 items-center">
                                <span class="text-gray-500">({{ $formatAmount(value['amount']) }})</span>
                                <p class="text-xl font-bold" >{{ value['count'] || 0 }}</p>
                            </span>

                        </div>
                    </div>
                </div>
                <div class="bg-white ring-insert ring-gray-100 ring-1 shadow-md rounded-md p-6 pt-5 ">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-lg font-semibold text-left  ">Work orders</h3>
                        <router-link :to="{name: 'WorkOrders'}" class="px-3  text-sm text-indigo-600 cursor-pointer font-semibold hover:text-indigo-500">View all</router-link>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-1 text-center gap-4">
                        <div v-if="stats?.work_orders_by_status" v-for="([key, value], index) in Object.entries(stats?.work_orders_by_status)" :key="index" class="flex justify-between bg-white items-center rounded-md p-2 text-center relative">
                            <p class="text-gray-500">{{ (key) }}</p>
                            <p class="text-xl font-bold" >{{ value || 0 }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white ring-insert ring-gray-100 ring-1 shadow-md rounded-md p-6 pt-5 relative ">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-lg font-semibold  text-left ">Invoices</h3>
                        <router-link :to="{name:'Leads'}" class="px-3  text-sm text-indigo-600 cursor-pointer font-semibold hover:text-indigo-500">View all</router-link>
                    </div>
                    <div class="grid grid-cols-3 sm:grid-cols-1 text-center gap-4 ">
                        <div class="grid grid-cols-2 sm:grid-cols-1 text-center gap-4">
                            <div v-if="stats?.invoices_by_status" v-for="([key, value], index) in Object.entries(stats?.invoices_by_status)" :key="index" class="flex justify-between bg-white items-center rounded-md p-2 text-center relative">
                                <p class="text-gray-500" >{{ (key) }}</p>
                                <p class="text-xl font-bold" >{{ value || 0 }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-4 md:grid-cols-2 gap-4 mb-8">
            <!-- Monthly Trend and Asset Sample -->
            <div class="bg-white min-h-44 relative ring-gray-100 ring-1  shadow-md rounded-lg p-6 col-span-2">
                <h3 class="text-lg font-semibold mb-4">Last 12 Months Revenue</h3>
                <div >
                    <canvas ref="barChart"></canvas>
                </div>
                <div v-if="!hasChartData?.yearlyRevenue" class="text-gray-500 mx-auto right-0 absolute top-28 w-full text-center">
                    No data available to display at the moment. Data will appear here once it's available.
                </div>
            </div>

            <div class="bg-white min-h-44 relative ring-gray-100 ring-1 shadow-md rounded-lg p-6 col-span-2">
                <h3 class="text-lg font-semibold mb-4">Work orders by top devices/assets</h3>
                <div >
                    <canvas ref="topAssetSample"></canvas>
                </div>
                <div v-if="!hasChartData?.topOrderDirectories" class="text-gray-500  absolute top-28 mx-auto right-0 w-full text-center">
                    No data available to display at the moment. Data will appear here once it's available.
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 md:grid-cols-2 gap-x-4 gap-y-8 mb-8 ">
            <!-- Doughnut Chart Container -->
            <div class="bg-white min-h-44 relative ring-gray-100 ring-1 flex-1 shadow-md rounded-lg p-6 ">
                <h3 class="text-lg font-semibold mb-4">Work orders by type</h3>
                <!-- Responsive Canvas -->
                <div class="relative "  >
                    <canvas ref="doughnutChart"></canvas>
                </div>
                <div v-if="!hasChartData?.orderTypes" class="text-gray-500 absolute top-24 mx-auto right-0 w-full text-center">
                    No data available to display at the moment. Data will appear here once it's available.
                </div>
            </div>
            <!-- Pie Chart Container -->
            <div class="bg-white min-h-44 relative  ring-gray-100 ring-1 flex-1 shadow-md  rounded-lg p-6 ">
                <h3 class="text-lg font-semibold mb-4">Top 10 sale items</h3>
                 <div class="space-y-2 ">
                    <div v-for="({ name, value, pct }, idx) in topBars" :key="idx" class="">
                        <div class="flex-shrink-0   font-['-apple-system',BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif,'Apple Color Emoji','Segoe UI Emoji','Segoe UI Symbol']  text-[#8e8e8e] text-xs whitespace-nowrap overflow-hidden overflow-ellipsis">
                            {{ name }}
                        </div>
                        <div class="flex items-center gap-3 ">
                            <div class="flex-1 h-2 bg-gray-100 rounded overflow-hidden relative">
                                <div
                                    class="h-full bg-indigo-600"
                                    :style="{ width: pct + '%' }"
                                ></div>
                            </div>
                            <div class="w-6 text-right  font-['-apple-system',BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif,'Apple Color Emoji','Segoe UI Emoji','Segoe UI Symbol'] text-[#8e8e8e]  text-xs font-medium">
                                {{ value }}
                            </div>
                        </div>
                    </div>
                </div>
                <div v-if="!hasChartData?.top_sale_items" class="text-gray-500  absolute top-[40%] mx-auto right-0 w-full text-center">
                    No data available to display at the moment. Data will appear here once it's available.
                </div>
            </div>
            <div class="bg-white min-h-44  relative ring-gray-100 ring-1 col-span-2 shadow-md rounded-lg p-6 ">
                <h3 class="text-lg font-semibold mb-4">Work orders by employee and status</h3>
                <div >
                    <canvas  ref="chartCanvas"></canvas>
                </div>
                <div v-if="!hasChartData?.topEmployeesOrders" class="text-gray-500 w-full mx-auto right-0 absolute top-28  text-center">
                    No data available to display at the moment. Data will appear here once it's available.
                </div>
            </div>
        </div>
        <!--        <div class="grid grid-cols-1 lg:grid-cols-4 md:grid-cols-2 gap-x-4 gap-y-8 mb-8 ">-->
        <!--            <div class="bg-white col-span-2 shadow-md rounded-lg p-6 ">-->
        <!--                <h3 class="text-lg font-semibold mb-4">Leads Overview</h3>-->
        <!--                <canvas ref="leadChart"></canvas>-->
        <!--            </div>-->
        <!--        </div>-->

        <!--        <div class="bg-white shadow-md rounded-lg p-6">-->
        <!--            <h3 class="text-lg font-semibold mb-4">Column chart</h3>-->
        <!--            <div class="mt-4 h-8 bg-blue-400 rounded-lg" :style="{ width: barData.workOrders + '%' }"></div>-->
        <!--            <p class="mt-2 text-sm text-gray-600">Count: {{ barData.workOrders }}%</p>-->
        <!--        </div>-->

        <!--        <div class="bg-white shadow-md rounded-lg p-6">-->
        <!--            <h3 class="text-lg font-semibold mb-4">Sales</h3>-->
        <!--            <div class="mt-4 h-8 bg-green-400 rounded-lg" :style="{ width: barData.sales + '%' }"></div>-->
        <!--            <p class="mt-2 text-sm text-gray-600">Revenue: {{ barData.sales }}%</p>-->
        <!--        </div>-->
    </div>

</template>

<script setup>
import {capitalize, computed, inject, onMounted, reactive, ref, watch} from 'vue';
import { Chart, registerables } from 'chart.js';
import VueDatePicker from "@vuepic/vue-datepicker";
import ChartDataLabels from 'chartjs-plugin-datalabels';
import store from "../../store/index.js";
import {
    Popover,
    PopoverButton,
    PopoverGroup,
    PopoverPanel
} from "@headlessui/vue";
import { FunnelIcon as FunnelIconOutline, WrenchScrewdriverIcon,ShoppingBagIcon,CurrencyDollarIcon,PuzzlePieceIcon } from '@heroicons/vue/24/outline'
import { FunnelIcon as FunnelIconSolid} from "@heroicons/vue/20/solid/index.js";
import {ChevronDownIcon} from "@heroicons/vue/20/solid/index.js";

Chart.register(...registerables);
Chart.register(ChartDataLabels);
const dateRange = ref([]);
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const stats = computed(()=> store.state.dashboard.data)
Chart.defaults.font.family =
    'Helvetica Neue, Helvetica, Arial, sans-serif'
Chart.defaults.font.size = 12      // matches text-xs
Chart.defaults.color = '#8e8e8e'      // matches text-[#666]
onMounted(() => {
    setBreadcrumbs([
        { name: 'Dashboard', to: {name: 'Dashboard'}, current: true }
    ]);
    selectDate(dateRangesNavigation[2]);
    // getStatistics();

});
const topBars = ref([])
watch(
    () => stats.value.top_sale_items,
    (newItems = {}) => {
        // 1) Sort + take top 10
        const top10 = Object
            .entries(newItems)
            .sort(([, a], [, b]) => b - a)
            .slice(0, 10)
            .map(([name, value]) => ({ name, value }))

        // 2) Find max (avoid division by zero)
        const maxVal = top10.reduce((m, itm) => Math.max(m, itm.value), 0) || 1

        // 3) Truncate names >20 chars and compute percent
        topBars.value = top10.map(({ name, value }) => ({
            name: name,
            value,
            pct: Math.round((value / maxVal) * 100)
        }))
    },
    { immediate: true }  // run once on mount
)
let isFiltersInitialized = false;
const barChart = ref(null);
const lineChart = ref(null);
const doughnutChart = ref(null);
const pieChart = ref(null);
const polarAreaChart = ref(null);
const chartCanvas = ref(null);
const leadChart = ref(null);
const topAssetSample = ref(null);
const backgroundColor = [
    '#42a5f5', // Light Blue
    '#66bb6a', // Light Green
    '#ffb74d', // Light Orange
    '#ba68c8', // Purple
    '#ef5350', // Red
    '#ab47bc', // Deep Purple
    '#29b6f6', // Sky Blue
    '#ff7043', // Deep Orange
    '#ffca28', // Amber
    '#66bb6a', // Green
    '#64b5f6', // Light Blue
    '#ffa726', // Orange
    '#26a69a', // Teal
    '#8d6e63', // Brown
    '#78909c', // Blue Grey
    '#c2185b'  // Pink
]
const totals = ref({
    "work_order": {
        "revenue": 0,
        "count": 0
    },
    "sale": {
        "revenue": 0,
        "count": 0
    },
    "total": {
        "revenue": 0,
        "count": 0
    },
    "gross_profit": {
        "revenue": 0,
        "count": 0
    }
})

const dateRangesNavigation = [
    {
        name: 'Today',
        value: [
            new Date(new Date().setHours(0, 0, 0, 0)).toISOString(),
            new Date().toISOString()
        ],
        current: false
    },
    {
        name: 'Yesterday',
        value: [
            new Date(new Date(new Date().setDate(new Date().getDate() - 1)).setHours(0, 0, 0, 0)).toISOString(),
            new Date(new Date(new Date().setDate(new Date().getDate() - 1)).setHours(23, 59, 59, 999)).toISOString()
        ],
        current: false
    },
    {
        name: 'Last 7 days',
        value: [
            new Date(new Date().setDate(new Date().getDate() - 7)).setHours(0, 0, 0, 0),
            new Date().toISOString()
        ].map(date => new Date(date).toISOString()),
        current: true
    },
    {
        name: 'Last 30 days',
        value: [
            new Date(new Date().setDate(new Date().getDate() - 30)).setHours(0, 0, 0, 0),
            new Date().toISOString()
        ].map(date => new Date(date).toISOString()),
        current: false
    },
    {
        name: 'All-time',
        value: [],
        current: false
    }
];
const current_branch = computed( () => store.state.app.current_branch)

const filters = reactive(
    [
        {
            id: 'branches',
            name: 'Locations',
            options: store.state.app.business_branches.map(status => ({
                value: status.id,
                label: capitalize(status.branch_name),
                checked: status.id === current_branch.value.id
            })),
        },
    ]
);

watch(() => store.state.app.business_branches, (newVal) => {
    filters[0].options = newVal.map(status => ({
        value: status.id,
        label: capitalize(status.branch_name),
        checked: status.id === current_branch.value.id
    }));
    if (!isFiltersInitialized) {
        isFiltersInitialized = true;
    }
})
watch(current_branch, (newVal) => {
    filters[0].options = store.state.app.business_branches.map(status => ({
        value: status.id,
        label: capitalize(status.branch_name),
        checked: status.id === current_branch.value.id
    }));
    getStatistics(dateRange.value ? dateRange.value : dateRangesNavigation.find(range => range.current).value);
    if (!isFiltersInitialized) {
        isFiltersInitialized = true;
    }
})

watch(filters, (newVal) => {
    if (isFiltersInitialized) {
        isFiltersInitialized = false;
        return;
    }
    getStatistics(dateRange.value ? dateRange.value : dateRangesNavigation.find(range => range.current).value);
}, {deep: true});

watch(dateRange, (newVal) => {
    if (newVal) {
        getStatistics();
        dateRangesNavigation.forEach(range => range.current = false);
    } else {
        const currentRange = dateRangesNavigation.find(range => range.current);
        if (!currentRange) {
            selectDate(dateRangesNavigation[dateRangesNavigation.length - 1]);
        }
    }

})
let barChartInstance = null;
let doughnutChartInstance = null;
let pieChartInstance = null;
let topAssetSampleInstance = null;
let chartCanvasInstance = null;
let leadChartInstance = null;

watch(stats, (newVal, oldVal) => {
    totals.value = newVal.totals
    if (barChart.value) {
        if (barChartInstance) {
            barChartInstance.destroy();
        }
        const ctx = barChart.value.getContext('2d');
        barChartInstance = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: newVal.yearly_revenue.labels,
                datasets: [
                    {
                        type: 'line',
                        label: 'Average',
                        data: newVal.yearly_revenue.total,
                        borderColor: '#ffb74d',
                        fill: false,
                        order: 1,
                        tension: 0.1,
                        borderWidth: 2,
                    },
                    {
                        label: 'Work Orders',
                        data: newVal.yearly_revenue.work_order,
                        backgroundColor: '#42a5f5',
                        order: 2,
                    },
                    {
                        label: 'Sales',
                        data: newVal.yearly_revenue.sale,
                        backgroundColor: '#66bb6a',
                        order: 3,
                    },
                ],
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            boxWidth: 20,
                            padding: 15,
                            font: {
                                size: 14,
                            },
                        },
                    },
                    datalabels: {
                        display: false,
                        formatter: (value) => {
                            return value === 0 ? '' : value;
                        },
                    }
                },
                scales: {
                    x: {
                        stacked: false,
                        barThickness: 20,
                    },
                    y: {
                        beginAtZero: true,
                    },
                }
            },
        });
    }
    if (doughnutChart.value) {
        if (doughnutChartInstance) {
            doughnutChartInstance.destroy();
        }
        doughnutChartInstance = new Chart(doughnutChart.value, {
            type: 'doughnut',
            data: {
                labels: Object.keys(newVal.order_types),
                datasets: [{
                    data: Object.values(newVal.order_types),
                    backgroundColor
                }],
            }, options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                    },
                    tooltip: {
                        enabled: true
                    },
                    datalabels: {
                        display: true,
                        align: 'center',
                        color: 'white',
                        font: {
                            weight: 'bold',
                            size: 16
                        },
                        formatter: (value, ctx) => {
                            return ctx.dataset.data[ctx.dataIndex] === 0 ? '' : value
                        }
                    }
                },

            },
        });
    }
    if (pieChart.value) {
        if (pieChartInstance) {
            pieChartInstance.destroy();
        }
        pieChartInstance =  new Chart(pieChart.value, {
            type: 'bar',
            data: {
                labels: Object.keys(newVal.top_sale_items),
                datasets: [{
                    data: Object.values(newVal.top_sale_items),
                    backgroundColor,          // your array of colors
                }]
            },
            options: {
                indexAxis: 'y',            // ← makes bars horizontal
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: { enabled: true },
                    datalabels: {
                        display: true,
                        align: 'end',           // put labels at the end of each bar
                        anchor: 'end',
                        color: 'white',
                        font: {
                            weight: 'bold',
                            size: 14
                        },
                        formatter: (value) => value === 0 ? '' : value
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    },
                    y: {
                        // optional styling for the category axis
                    }
                }
            }
        })
    }
    if (topAssetSample.value) {
        if (topAssetSampleInstance) {
            topAssetSampleInstance.destroy();
        }
        topAssetSampleInstance = new Chart(topAssetSample.value, {
            type: 'bar',
            data: {
                labels: newVal.top_order_directories.labels,
                datasets: newVal.top_order_directories.datasets.map((item, index) => ({
                    label: item.label,
                    backgroundColor: backgroundColor[index % backgroundColor.length],
                    data: item.data
                }))
            },
            options: {
                responsive: true,
                indexAxis: 'y',
                scales: {
                    x: {
                        ticks: {
                            callback: function (value) {
                                return Math.round(value);
                            },
                            stepSize: 1
                        },
                        min: 0,
                        max: Math.max(...newVal.top_order_directories.datasets.flatMap(item => item.data))
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                    },
                    datalabels: {
                        display: false,
                    }
                },
            },
        });
    }
    if (chartCanvas.value) {
        if (chartCanvasInstance) {
            chartCanvasInstance.destroy();
        }
        const statusKeys = ["new", "in progress", "completed", "pending"];
        const usersData = Object.entries(newVal.top_employees_orders).map(([name, status]) => {
            const userStatus = {name};
            statusKeys.forEach(key => {
                userStatus[key] = status[key];
            });
            return userStatus;
        });
        chartCanvasInstance = new Chart(chartCanvas.value, {
            type: 'bar',
            data: {
                labels: usersData.map(user => user.name),
                datasets: statusKeys.map((key, index) => ({
                    label: key.charAt(0).toUpperCase() + key.slice(1),
                    data: usersData.map(user => user[key]),
                    backgroundColor: backgroundColor[key],
                }))
            },
            options: {
                responsive: true,
                indexAxis: 'y',
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    datalabels: {
                        display: false,
                    }
                },
                scales: {
                    x: {
                        stacked: true,
                        ticks: {
                            callback: function (value) {
                                return Math.round(value);
                            },
                            stepSize: 1
                        },
                        min: 0,
                        max: Math.max(...usersData.map(user => {
                            return statusKeys.reduce((sum, key) => sum + user[key], 0);
                        }))
                    },
                    y: {
                        stacked: true,
                    },
                },

            },
        });
    }
    if (leadChart.value) {
        if (leadChartInstance) {
            leadChartInstance.destroy();
        }
        const statusKeys = ["new", "in progress", "completed", "pending"];
        const usersData = Object.entries(newVal.top_employees_orders).map(([name, status]) => {
            const userStatus = {name};
            statusKeys.forEach(key => {
                userStatus[key] = status[key];
            });
            return userStatus;
        });
        leadChartInstance = new Chart(leadChart.value, {
            type: 'bar',
            data: {
                labels: usersData.map(user => user.name),
                datasets: statusKeys.map((key, index) => ({
                    label: key.charAt(0).toUpperCase() + key.slice(1),
                    data: usersData.map(user => user[key]),
                    backgroundColor: backgroundColor[key],
                }))
            },
            options: {
                responsive: true,
                indexAxis: 'y',
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    datalabels: {
                        display: false,
                    }
                },
                scales: {
                    x: {
                        stacked: true,
                        ticks: {
                            callback: function (value) {
                                return Math.round(value);
                            },
                            stepSize: 1
                        },
                        min: 0,
                        max: Math.max(...usersData.map(user => {
                            return statusKeys.reduce((sum, key) => sum + user[key], 0);
                        }))
                    },
                    y: {
                        stacked: true,
                    },
                },

            },
        });
    }

})
const hasChartData = computed(() => {
    const data = stats.value ?? {};

    const yearlyRevenue = Array.isArray(data.yearly_revenue?.labels)
        && data.yearly_revenue?.labels?.length !== 0;

    const orderTypes = data.order_types
        && typeof data.order_types === 'object'
        && Object.keys(data.order_types).length !== 0;

    const top_sale_items = Object.keys(data.top_sale_items || {}).length !== 0;

    const topOrderDirectories = Array.isArray(data.top_order_directories?.labels)
        && data.top_order_directories?.labels.length !== 0;

    const topEmployeesOrders = data.top_employees_orders
        && typeof data.top_employees_orders === 'object'
        && Object.keys(data.top_employees_orders).length !== 0;

    return {
        yearlyRevenue,
        orderTypes,
        top_sale_items,
        topOrderDirectories,
        topEmployeesOrders
    };
});


const selectDate = (item) => {
    dateRange.value = null;
    dateRangesNavigation.forEach(range => range.current = false);
    item.current = true;
    getStatistics(item.value);
};



function getStatistics(date = null) {
    const selectedOptions = filters.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));
    const dateRangeString = date ? encodeURIComponent(JSON.stringify(date)) : encodeURIComponent(JSON.stringify(dateRange.value));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions[0].selected));
    store.dispatch('dashboard/getStatistics', {url: `/statistics?date_range=${dateRangeString}&branches=${filterString}`}).catch(error => {
        if(![401, 419].includes(error.response.status)) store.dispatch('notification/showErrorNotification', {message: 'Something went wrong'}, {root: true});
    });
}

</script>


