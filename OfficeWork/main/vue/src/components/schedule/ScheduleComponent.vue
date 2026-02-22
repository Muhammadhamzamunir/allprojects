<template>
    <div class="lg:flex min-h-[80vh]  lg:flex-col">
        <header class="flex items-center justify-between border-b border-gray-200 px-6 pr-0 py-2 lg:flex-none">
            <div></div>

            <div class="flex items-center">
                <div class="relative md:mr-4 hidden md:block" id="popoverEmployee" v-if="employees.length > 0">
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
                        <div v-if="isPopoverOpen"   class="absolute right-0 z-20 mt-3 w-64 origin-top-right overflow-hidden rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                            <div class="py-1">
                                <div v-for="employee in employees.filter((d)=> d.is_active)" :key="employee.id" class="flex items-center px-4 py-2 hover:bg-gray-100 cursor-pointer">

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
                <div class="relative flex items-center rounded-md bg-white shadow-sm md:items-stretch">
                    <template v-if="calendarView === 'Month view' ">
                        <button type="button" @click="goToPreviousMonth" class="flex h-9 w-12 items-center justify-center rounded-l-md border-y border-l border-gray-300 pr-1 text-gray-400 hover:text-gray-500 focus:relative md:w-9 md:pr-0 md:hover:bg-gray-50">
                            <span class="sr-only">Previous month</span>
                            <ChevronLeftIcon class="h-5 w-5" aria-hidden="true" />
                        </button>
                        <button type="button" class="hidden border-y border-gray-300 px-3.5 text-sm font-semibold text-gray-900 hover:bg-gray-50 focus:relative md:block">
                            {{  currentMonthName }}</button>
                        <span class="relative -mx-px h-5 w-px bg-gray-300 md:hidden" />
                        <button type="button" @click="goToNextMonth" class="flex h-9 w-12 items-center justify-center rounded-r-md border-y border-r border-gray-300 pl-1 text-gray-400 hover:text-gray-500 focus:relative md:w-9 md:pl-0 md:hover:bg-gray-50">
                            <span class="sr-only">Next month</span>
                            <ChevronRightIcon class="h-5 w-5" aria-hidden="true" />
                        </button>
                    </template>
                    <template v-if="calendarView === 'Week view' ">
                        <button type="button" @click="goToPreviousWeek" class="flex h-9 w-12 items-center justify-center rounded-l-md border-y border-l border-gray-300 pr-1 text-gray-400 hover:text-gray-500 focus:relative md:w-9 md:pr-0 md:hover:bg-gray-50">
                            <span class="sr-only">Previous week</span>
                            <ChevronLeftIcon class="h-5 w-5" aria-hidden="true" />
                        </button>
                        <button type="button" class="hidden border-y border-gray-300 px-3.5 text-sm font-semibold text-gray-900 hover:bg-gray-50 focus:relative md:block">
                          <span v-if="weekDays?.weekDays">
                             {{weekDays?.weekDays[0]?.dayOfWeek + ' ' + weekDays?.weekDays[0]?.date + ' - ' + weekDays?.weekDays[6]?.dayOfWeek + ' ' + weekDays?.weekDays[6]?.date}}
                        </span>
                        </button>
                        <span class="relative -mx-px h-5 w-px bg-gray-300 md:hidden" />
                        <button type="button" @click="goToNextWeek" class="flex h-9 w-12 items-center justify-center rounded-r-md border-y border-r border-gray-300 pl-1 text-gray-400 hover:text-gray-500 focus:relative md:w-9 md:pl-0 md:hover:bg-gray-50">
                            <span class="sr-only">Next week</span>
                            <ChevronRightIcon class="h-5 w-5" aria-hidden="true" />
                        </button>
                    </template>
                    <template v-if="calendarView === 'Day view' ">
                        <button type="button" @click="goToPreviousDay" class="flex h-9 w-12 items-center justify-center rounded-l-md border-y border-l border-gray-300 pr-1 text-gray-400 hover:text-gray-500 focus:relative md:w-9 md:pr-0 md:hover:bg-gray-50">
                            <span class="sr-only">Previous day</span>
                            <ChevronLeftIcon class="h-5 w-5" aria-hidden="true" />
                        </button>
                        <button type="button" class="hidden border-y border-gray-300 px-3.5 text-sm font-semibold text-gray-900 hover:bg-gray-50 focus:relative md:block">
                            {{ isToday(currentDate) ? "Today" : new Intl.DateTimeFormat('en-US', { month: 'long', day: 'numeric' }).format(new Date(currentDate))}} </button>
                        <span class="relative -mx-px h-5 w-px bg-gray-300 md:hidden" />
                        <button type="button" @click="goToNextDay" class="flex h-9 w-12 items-center justify-center rounded-r-md border-y border-r border-gray-300 pl-1 text-gray-400 hover:text-gray-500 focus:relative md:w-9 md:pl-0 md:hover:bg-gray-50">
                            <span class="sr-only">Next day</span>
                            <ChevronRightIcon class="h-5 w-5" aria-hidden="true" />
                        </button>
                    </template>
                    <template v-if="calendarView === 'Year view' ">
                        <button type="button" @click="goToPreviousMonth" class="flex h-9 w-12 items-center justify-center rounded-l-md border-y border-l border-gray-300 pr-1 text-gray-400 hover:text-gray-500 focus:relative md:w-9 md:pr-0 md:hover:bg-gray-50">
                            <span class="sr-only">Previous month</span>
                            <ChevronLeftIcon class="h-5 w-5" aria-hidden="true" />
                        </button>
                        <button type="button" class="hidden border-y border-gray-300 px-3.5 text-sm font-semibold text-gray-900 hover:bg-gray-50 focus:relative md:block">
                            {{  currentMonthName }}</button>
                        <span class="relative -mx-px h-5 w-px bg-gray-300 md:hidden" />
                        <button type="button" @click="goToNextMonth" class="flex h-9 w-12 items-center justify-center rounded-r-md border-y border-r border-gray-300 pl-1 text-gray-400 hover:text-gray-500 focus:relative md:w-9 md:pl-0 md:hover:bg-gray-50">
                            <span class="sr-only">Next month</span>
                            <ChevronRightIcon class="h-5 w-5" aria-hidden="true" />
                        </button>
                    </template>

                </div>

                <div class="hidden md:ml-4 md:flex md:items-center">
                    <Menu as="div" class="relative">
                        <MenuButton type="button" class="flex items-center gap-x-1.5 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                            {{ (calendarView)  }}
                            <ChevronDownIcon class="-mr-1 h-5 w-5 text-gray-400" aria-hidden="true" />
                        </MenuButton>

                        <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                            <MenuItems class="absolute right-0 z-10 mt-3 w-36 origin-top-right overflow-hidden rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                                <div class="py-1">
                                    <MenuItem v-slot="{ active }">
                                        <a href="#" @click.prevent="setView('Day view')" :class="[calendarView === 'Day view' ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm']">Day View</a>
                                    </MenuItem>
                                    <MenuItem v-slot="{ active }">
                                        <a href="#" @click.prevent="setView('Week view')" :class="[calendarView === 'Week view' ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm']">Week View</a>
                                    </MenuItem>
                                    <MenuItem v-slot="{ active }">
                                        <a href="#" @click.prevent="setView('Month view')" :class="[calendarView === 'Month view' ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm']">Month View</a>
                                    </MenuItem>
<!--                                    <MenuItem v-slot="{ active }">-->
<!--                                        <a href="#" @click.prevent="setView('Year view')" :class="[calendarView === 'Year view' ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm']">Year view</a>-->
<!--                                    </MenuItem>-->
                                </div>
                            </MenuItems>
                        </transition>
                    </Menu>
                    <div class="ml-6 h-6 w-px bg-gray-300" v-has-permission="'create-schedule-work-order'" />
                    <router-link type="button" :to="{ name: 'WorkOrderCreate'}" class="ml-6 flex rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500"><PlusIcon class="-ml-0.5 mr-1 h-5 w-5 text-white text-sm font-semibold" aria-hidden="true" />New Work Order</router-link  >
                </div>
                <Menu as="div" class="relative ml-6 md:hidden">
                    <MenuButton class="-mx-2 flex items-center rounded-full border border-transparent p-2 text-gray-400 hover:text-gray-500">
                        <span class="sr-only">Open menu</span>
                        <EllipsisHorizontalIcon class="h-5 w-5" aria-hidden="true" />
                    </MenuButton>

                    <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                        <MenuItems class="absolute right-0 z-10 mt-3 w-36 origin-top-right divide-y divide-gray-100 overflow-hidden rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                            <div class="py-1">
                                <MenuItem v-slot="{ active }">
                                    <a href="#" @click="showEvent = true" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm']"><PlusIcon class="-ml-0.5 mr-1 h-5 w-5 text-white text-sm font-semibold" aria-hidden="true" />Schedule</a>
                                </MenuItem>
                            </div>
                            <div class="py-1">
                                <MenuItem v-slot="{ active }">
                                    <a href="#" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm']">Go to today</a>
                                </MenuItem>
                            </div>
                            <div class="py-1">
                                <MenuItem v-slot="{ active }">
                                    <a href="#" @click.prevent="setView('Day view')" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm']">Day view</a>
                                </MenuItem>
                                <MenuItem v-slot="{ active }">
                                    <a href="#" @click.prevent="setView('Week view')" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm']">Week view</a>
                                </MenuItem>
                                <MenuItem v-slot="{ active }">
                                    <a href="#" @click.prevent="setView('Month view')" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm']">Month view</a>
                                </MenuItem>
                                <MenuItem v-slot="{ active }">
                                    <a href="#" @click.prevent="setView('Year view')" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm']">Year view</a>
                                </MenuItem>
                            </div>
                        </MenuItems>
                    </transition>
                </Menu>
            </div>
        </header>
        <DailyViewComponent v-if="calendarView === 'Day view' " :dailyEvents="dailyEvents" :days="days" :currentDate="currentDate" :workOrders="workorders"  @showEventModal="showEventModal" @changeToDayView="changeToDayView" @goToPreviousMonth="goToPreviousMonth" @goToNextMonth="goToNextMonth" ></DailyViewComponent>
        <WeekViewComponent v-if="calendarView === 'Week view' " :selectedEmployees="selectedEmployees" :events="events" :workorders="workorders"  :weekDays="weekDays" @changeToDayView="changeToDayViewFromWeek" @showEventModal="showEventModal"></WeekViewComponent>
        <MonthViewComponent v-if="calendarView === 'Month view' " :events="events" :weeklyData="weeklyData"  :workorders="workorders" :weekDays="days"  @showEventModal="showEventModal" @changeToDayView="changeToDayViewFromWeek"></MonthViewComponent>
        <YearlyViewComponent v-if="calendarView === 'Year view' "></YearlyViewComponent>
    </div>
    <CreateEventComponent :show="showEvent" :selectedDate="null" @close="closeEvent"></CreateEventComponent>
</template>

<script setup>
import {
    ChevronDownIcon,
    ChevronLeftIcon,
    ChevronRightIcon,
    EllipsisHorizontalIcon,
} from '@heroicons/vue/20/solid'
import {Menu, MenuButton, MenuItem, MenuItems} from '@headlessui/vue'
import {computed, inject, onMounted, onBeforeUnmount, ref, watch} from "vue";
import { FunnelIcon as FunnelIconSolid} from "@heroicons/vue/20/solid/index.js";
import MonthViewComponent from "./MonthViewComponent.vue";
import WeekViewComponent from "./WeekViewComponent.vue";
import DailyViewComponent from "./DailyViewComponent.vue";
import YearlyViewComponent from "./YearlyViewComponent.vue";
import CreateEventComponent from "./CreateEventComponent.vue";
import { FunnelIcon as FunnelIconOutline, PlusIcon } from '@heroicons/vue/24/outline'
import store from "../../store/index.js";
import { useRoute } from 'vue-router';
const route = useRoute();
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const events = computed(()=> store.state.events.data)
const workorders = computed(()=> store.state.workorder.scheduled_workorders)
const newWorkOrderCreated = computed(()=> store.state.workorder.againAPiCall)
onMounted(() => {
    store.dispatch('employee/getEmployees')
});
onMounted(()=>{
    if(route.query.action) showEvent.value = true
})
const selectedEmployees = ref([]);
const isPopoverOpen = ref(false);



function togglePopover() {
    isPopoverOpen.value = !isPopoverOpen.value;
}
const showEvent = ref(false);
watch(() => route.query.action, () => {
    if(route.query.action) showEvent.value = true
})
const showEventModal = (payload) => {
    store.dispatch('workorder/getWorkOrder', payload)
    showEvent.value = true;
}
function closeEvent(){
    showEvent.value = false;
}
const employees = computed({
    get: () => store.state.employee.data,
})
let calendarView = ref('Month view')
function setView(view) {
    calendarView.value = view;
}

onMounted(()=>{
    calendarView.value = 'Week view'
})
const workOrdersComputed = computed(() => store.state.workorder.workorders);
watch(workOrdersComputed,(newVal)=>{
    formatEvents()
})



function changeToDayView(date){
    calendarView.value = 'Day view'
    currentDate.value = new Date(date)
    dailyEvents.value = generateDailyCalendar(currentYear.value, currentMonth.value, currentDay.value)
}
function changeToDayViewFromWeek(date){
    // selectedEmployees.value = [date.employee.id]
    currentDate.value = new Date(date.date)
    calendarView.value = 'Day view'
}
const currentDate = ref(new Date());
const currentYear = computed(() => currentDate.value.getFullYear());
const currentMonth = computed(() => currentDate.value.getMonth());
const currentDay = computed(() => currentDate.value.getDate()); // This gets the day of the month
const currentMonthName = computed(() => currentDate.value.toLocaleString('default', { month: 'long' }));

const goToPreviousMonth = () => {
    if (currentMonth.value === 0) {
        currentDate.value = new Date(currentYear.value - 1, 11, 1);
    } else {
        currentDate.value = new Date(currentYear.value, currentMonth.value - 1, 1);
    }
    formatEvents();
};

// Function to go to the next month
const goToNextMonth = () => {
    if (currentMonth.value === 11) {
        currentDate.value = new Date(currentYear.value + 1, 0, 1);
    } else {
        currentDate.value = new Date(currentYear.value, currentMonth.value + 1, 1);
    }
    formatEvents();
};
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
const getWeekNumber = (date) => {
    const firstDayOfYear = new Date(date.getFullYear(), 0, 1);
    const pastDaysOfYear = (date - firstDayOfYear) / 86400000;
    return Math.ceil((pastDaysOfYear + firstDayOfYear.getDay() + 1) / 7);
};

const currentWeek = computed(() => getWeekNumber(currentDate.value));
const getWeekDates = (weekNumber, year) => {
    const firstDayOfYear = new Date(year, 0, 1);
    const dayOfWeek = firstDayOfYear.getDay(); // Get the first day of the year
    const startOfWeekOffset = (weekNumber - 1) * 7 - (dayOfWeek - 1);
    const startDateOfWeek = new Date(year, 0, startOfWeekOffset + 1);

    const weekDates = [];
    for (let i = 0; i < 7; i++) {
        const currentDate = new Date(startDateOfWeek);
        currentDate.setDate(startDateOfWeek.getDate() + i);
        weekDates.push(currentDate);
    }

    return weekDates;
};
const goToPreviousWeek = () => {
    currentDate.value = new Date(currentDate.value.getFullYear(), currentDate.value.getMonth(), currentDate.value.getDate() - 7);
    formatEvents();
};

const goToNextWeek = () => {
    currentDate.value = new Date(currentDate.value.getFullYear(), currentDate.value.getMonth(), currentDate.value.getDate() + 7);
    formatEvents();
};


const currentDayOfYear = computed(() => {
    const start = new Date(currentDate.value.getFullYear(), 0, 0);
    const diff = currentDate.value - start;
    const oneDay = 1000 * 60 * 60 * 24;
    return Math.floor(diff / oneDay);
});


const goToPreviousDay = () => {
    currentDate.value = new Date(currentDate.value.getFullYear(), currentDate.value.getMonth(), currentDate.value.getDate() - 1);
    formatEvents();
};

const goToNextDay = () => {
    currentDate.value = new Date(currentDate.value.getFullYear(), currentDate.value.getMonth(), currentDate.value.getDate() + 1);
    formatEvents();
};




const days = ref([]);
const dailyEvents = ref([]);
const weekDays = ref([]);

function formatEvents() {
    days.value = generateCalendarDays(currentYear.value, currentMonth.value);
    dailyEvents.value = generateDailyCalendar(currentYear.value, currentMonth.value, currentDay.value)
    weekDays.value = generateWeeklyCalendar(currentYear.value, currentMonth.value, currentDay.value)
}


function generateCalendarDays(year, month) {
    const toLocalDateString = (date) => {
        return date.getFullYear() + '-' +
            ('0' + (date.getMonth() + 1)).slice(-2) + '-' +
            ('0' + date.getDate()).slice(-2);
    };

    const startDate = new Date(year, month, 1);
    const endDate = new Date(year, month + 1, 0);
    const calendarDays = [];
    for (let day = 1; day <= endDate.getDate(); day++) {
        const date = new Date(year, month, day);
        calendarDays.push({
            dayOfWeek: date.toLocaleDateString('en-US', { weekday: 'long' }),
            date: date.toLocaleDateString('en-US', { day: '2-digit' }),
            dateObj: new Date(date),
            isCurrentMonth: true,
            isToday: toLocalDateString(date) === toLocalDateString(new Date()),
            isSelected: toLocalDateString(date) === toLocalDateString(currentDate.value),
        });
    }
    return {
        weekDays: calendarDays,
    };
}

function generateDailyCalendar(year, month, day) {
    const toLocalTimeString = (date) => {
        const hours = date.getHours();
        const minutes = date.getMinutes();
        const ampm = hours >= 12 ? 'PM' : 'AM';
        const formattedHours = hours % 12 || 12;
        const formattedMinutes = ('0' + minutes).slice(-2);
        return `${formattedHours}:${formattedMinutes} ${ampm}`;
    };

    // For Vue
    const calculateGridRowStart = (date) => {
        const minutes = date.getHours() * 60 + date.getMinutes()
        return Math.floor(minutes / 5)  // +2 for header offset
    }

    const calculateGridRowSpan = (start, end) => {
        const diffMinutes = (end - start) / 1000 / 60
        return Math.ceil(diffMinutes / 5)
    }



    const startDate = new Date(year, month, day, 0, 0, 0);
    const endDate = new Date(year, month, day, 23, 59, 59);

    const result = [];

    workorders.value.forEach((entry) => {
        const { employee, workOrders } = entry;

        const events = [];

        const dailyWork = workOrders[0];

        if (dailyWork?.workOrders?.length > 0) {
            dailyWork.workOrders.forEach((order) => {
                const orderStart = new Date(order.schedule_date);
                const duration = order.duration || {};
                
                // Handle duration as object or string for backwards compatibility
                let hours = 0;
                let minutes = 0;
                
                if (typeof duration === 'object' && duration !== null) {
                    hours = parseInt(duration.hours) || 0;
                    minutes = parseInt(duration.minutes) || 0;
                } else if (typeof duration === 'string') {
                    const hourMatch = duration.match(/(\d+)\s*h/);
                    const minuteMatch = duration.match(/(\d+)\s*m/);
                    hours = hourMatch ? parseInt(hourMatch[1]) : 0;
                    minutes = minuteMatch ? parseInt(minuteMatch[1]) : 0;
                }

                const durationMinutes =
                    (parseInt(hours || 0) * 60) + (parseInt(minutes || 0) || 0);
                const orderEnd = new Date(orderStart.getTime() + durationMinutes * 60000);

                if (orderStart < endDate && orderEnd > startDate) {
                    const gridRowStart = calculateGridRowStart(orderStart);
                    const gridRowSpan = calculateGridRowSpan(orderStart, orderEnd);

                    const event = {
                        id: order?.work_order?.id,
                        uid: order.work_order?.uid,
                        fault_item_id: order?.id,
                        startTime: toLocalTimeString(orderStart),
                        endTime: toLocalTimeString(orderEnd),
                        datetime: orderStart.toISOString(),
                        duration: order.duration,
                        status: order.status,
                        href: '#',
                        gridRowStart,
                        gridRowSpan,
                        employee_id: order.employee_id,
                        employee: employee,
                        name: `${order?.work_order?.lead?.client?.clientable?.full_name || ''}${order?.work_order?.order_type?.name ? ' - ' + order.order_type.name : ''}`,
                        location:  ''
                    };

                    events.push(event);
                }
            });
        }

        result.push({
            employee,
            events: assignOverlappingEventColumns(events.sort((a, b) => a.gridRowStart - b.gridRowStart)),
            schedule: dailyWork?.schedules?.[0] || null
        });
    });
    return result;
}
function assignOverlappingEventColumns(events) {
    const groups = [];
    events.forEach(event => {
        let placed = false;

        for (const group of groups) {
            if (group.some(e => isOverlapping(e, event))) {
                group.push(event);
                placed = true;
                break;
            }
        }

        if (!placed) {
            groups.push([event]);
        }
    });
    groups.forEach(group => {
        // Sort events by start time
        group.sort((a, b) => a.gridRowStart - b.gridRowStart);

        const columns = [];

        for (const event of group) {
            let placed = false;

            for (let i = 0; i < columns.length; i++) {
                const lastInColumn = columns[i][columns[i].length - 1];
                if (!isOverlapping(lastInColumn, event)) {
                    columns[i].push(event);
                    event._colIndex = i;
                    placed = true;
                    break;
                }
            }

            if (!placed) {
                event._colIndex = columns.length;
                columns.push([event]);
            }
        }

        group.forEach(event => {
            event._colCount = columns.length;
        });
    });

    return events;
}

function isOverlapping(a, b) {
    const aStart = a.gridRowStart;
    const aEnd = a.gridRowStart + a.gridRowSpan;
    const bStart = b.gridRowStart;
    const bEnd = b.gridRowStart + b.gridRowSpan;

    return aStart < bEnd && bStart < aEnd;
}

function formatScheduleDate(dateString) {
    if (typeof dateString !== "string") {
        return dateString;
    }
    if (!dateString.includes("T")) {
        return dateString;
    }
    let [datePart, timePart] = dateString.split("T");
    let [year, month, day] = datePart.split("-");
    let [hours, minutes, seconds] = timePart.split(":");
    seconds = seconds.split(".")[0];
    return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
}

function generateWeeklyCalendar(year, month, day) {
    const weekDetails = getWeekDates(currentWeek.value, currentYear.value);
    const weekStartDate = weekDetails[0];
    const weekEndDate = new Date(weekStartDate);
    weekEndDate.setDate(weekStartDate.getDate() + 6);
    const weekDays = [];
    let currentDate = new Date(weekStartDate);
    for (let i = 0; i < 7; i++) {
        weekDays.push({
            dayOfWeek: currentDate.toLocaleDateString('en-US', { weekday: 'long' }),
            date: currentDate.toLocaleDateString('en-US', { day: '2-digit' }),
            dateObj: new Date(currentDate)
        });
        currentDate.setDate(currentDate.getDate() + 1);
    }
    return {
        weekDays,
    };
}
const isToday = (date) => {
    const today = new Date();
    return (
        date.getDate() === today.getDate() &&
        date.getMonth() === today.getMonth() &&
        date.getFullYear() === today.getFullYear()
    );
};


function generateSideCalendarDaysInDailyView(year, month) {
    // const toISODateString = (date) => date.toISOString().split('T')[0];

    const toLocalDateString = (date) => {
        return date.getFullYear() + '-' +
            ('0' + (date.getMonth() + 1)).slice(-2) + '-' +
            ('0' + date.getDate()).slice(-2);
    };

    const startDate = new Date(year, month, 1);
    const endDate = new Date(year, month + 1, 0);

    // Adjust start date to the first Monday of the view
    while (startDate.getDay() !== 1) {
        startDate.setDate(startDate.getDate() - 1);
    }

    // Adjust end date to the last Sunday of the view
    while (endDate.getDay() !== 0) {
        endDate.setDate(endDate.getDate() + 1);
    }

    const length = (endDate - startDate) / (1000 * 60 * 60 * 24) + 1;
    const calendarDays = Array.from({ length }, (_, i) => {
        const date = new Date(startDate.getTime());
        date.setDate(date.getDate() + i);
        return {
            date: toLocalDateString(date),
            isCurrentMonth: date.getMonth() === month,
            events: [],
            isToday: toLocalDateString(date) === toLocalDateString(new Date())
        };
    });

    return calendarDays;
}


function getMonthDates(month, year) {
    const firstDay = new Date(year, month - 1, 1);
    const lastDay = new Date(year, month, 0);
    const dates = [];
    for (let day = 1; day <= lastDay.getDate(); day++) {
        const currentDate = new Date(year, month - 1, day);
        dates.push(currentDate);
    }
    return dates;
}


watch(calendarView, async  (newVal)=>{
    await Promise.all([getScheduledWorkorders(), getEvents()]);
})

watch(currentDate,async (newVal,oldVal)=>{
    await Promise.all([getScheduledWorkorders(), getEvents()]);
})
watch([selectedEmployees, newWorkOrderCreated], (newVal) => {
    getScheduledWorkorders();
});


function getScheduledWorkorders(){
    let stat_date , end_date;
    if(calendarView.value === 'Week view'){
        const weekDetails = getWeekDates(currentWeek.value, currentYear.value);
        stat_date = formatDate(getStartOfDay(weekDetails[0]));
        end_date = formatDate(getEndOfDay(weekDetails[6]));
    }
    if(calendarView.value === 'Day view'){
        stat_date = formatDate(getStartOfDay(currentDate.value));
        end_date = formatDate(getEndOfDay(currentDate.value));
    }
    if(calendarView.value === 'Month view'){
        const monthDetails = getMonthDates(currentMonth.value +1, currentYear.value);
        stat_date = formatDate(getStartOfDay(monthDetails[0]));
        end_date = formatDate(getEndOfDay(monthDetails[monthDetails.length - 1]));
    }
    const employeeString = encodeURIComponent(JSON.stringify(selectedEmployees.value));
    store.dispatch('workorder/getScheduledWorkOrders',{url: `/workorder-schedule?start_date=${stat_date}&end_date=${end_date}&employees=${employeeString}`}).then((res)=>{
        if(calendarView.value === 'Week view'){
            weekDays.value = generateWeeklyCalendar( currentYear.value, currentMonth.value, currentDay.value)
        }
        if(calendarView.value === 'Month view'){
            days.value = generateCalendarDays(currentYear.value, currentMonth.value)
        }
        if(calendarView.value === 'Day view'){
            dailyEvents.value = generateDailyCalendar(currentYear.value, currentMonth.value, currentDay.value)
            days.value = generateSideCalendarDaysInDailyView(currentYear.value, currentMonth.value);
        }
    }).catch((error)=>{
        console.log(error)
        if(![401, 419].includes(error.response.status)) {store.dispatch('notification/showErrorNotification',{message: 'Something went wrong'}, {root: true})}
    })
}
function getEvents(){
    let stat_date , end_date;
    if(calendarView.value === 'Week view'){
        const weekDetails = getWeekDates(currentWeek.value, currentYear.value);
        stat_date = formatDate(getStartOfDay(weekDetails[0]));
        end_date = formatDate(getEndOfDay(weekDetails[6]));
    }
    if(calendarView.value === 'Day view'){
        stat_date = formatDate(getStartOfDay(currentDate.value));
        end_date = formatDate(getEndOfDay(currentDate.value));
    }
    if(calendarView.value === 'Month view'){
        const monthDetails = getMonthDates(currentMonth.value+1, currentYear.value);
        stat_date = formatDate(getStartOfDay(monthDetails[0]));
        end_date = formatDate(getEndOfDay(monthDetails[monthDetails.length - 1]));
    }
    store.dispatch('events/getEvents',{url: `/events?start_date=${stat_date}&end_date=${end_date}`}).then((res)=>{
    }).catch((error)=>{
        if(![401, 419].includes(error.response.status)){
            store.dispatch('notification/showErrorNotification',{message: 'Something went wrong'}, {root : true})
        }
    })
}
function formatDate(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');
    const seconds = String(date.getSeconds()).padStart(2, '0');
    return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
}

function getStartOfDay(date) {
    const newDate = new Date(date);
    newDate.setHours(0, 0, 0, 0);
    return newDate;
}
function getEndOfDay(date) {
    const newDate = new Date(date);
    newDate.setHours(23, 59, 59, 999);
    return newDate;
}
</script>
