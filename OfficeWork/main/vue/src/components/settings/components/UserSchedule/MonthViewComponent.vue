<template>
    <div class="flex  flex-col">
        <div ref="container" class="isolate flex flex-auto flex-col overflow-x-auto bg-white">
            <div  class="flex max-w-full flex-none flex-col sm:max-w-none md:max-w-full lg:max-h-[76vh] overflow-x-auto overflow-y-scroll">
                <div class="sticky top-0 z-30 bg-white w-full">
                    <div class="text-sm divide-x divide-gray-200  leading-6 text-gray-500 flex overflow-visible">
                        <div class=" min-w-36 "></div>
                        <div v-for="(day, index) in weekDays.weekDays" :key="index" class="flex items-center justify-center bg-white border-b border-gray-200 py-3 min-w-56 max-w-56">
                            <span>{{ day.dayOfWeek.slice(0, 3) }}
                                <span class="items-center justify-center font-semibold mr-0.5 text-gray-900" :class="{ 'p-1 px-1.5 items-center justify-center rounded-full bg-indigo-600 text-white': isToday(day.dateObj) }">
                                    {{ day.date }}
                                </span>
                            </span>
                        </div>
                        <div class="col-start-1 min-w-14 max-w-full bg-white border-b border-gray-200  "></div>
                    </div>
                </div>

                <div class="flex flex-auto ">
                    <div class=" z-10 w-36 flex-none bg-white ring-1 ring-gray-200 " />
                    <div class="grid flex-auto grid-cols-1 grid-rows-1 " style="min-width: 80%;">
                        <div class="col-start-1 col-end-2 row-start-1 grid divide-y divide-gray-200 "  >
                            <div ref="containerOffset" class="row-end-1 relative h-2" />
                            <div  class="relative">
                                <div class="absolute flex justify-normal   gap-2 left-0 z-20 -ml-36 top-[30%]  mt-0 w-40 pr-4 text-left text-sm     ">
                                    <div class="text-gray-900  font-semibold flex flex-col" >
                                        Events
                                    </div>
                                </div>
                                <div class="relative">
                                    <ol class=" col-start-1 col-end-2 row-start-1 flex grid-cols-1 sm:grid-cols-7 sm:pr-8 divide-x divide-gray-200  z-0"   >
                                        <li @click.stop="openEventModal(weekDays.weekDays[key].dateObj,events[key]?.events[0])" v-for="(d,key) in  Array.from({ length: weekDays?.weekDays?.length }, (_, i) => i)"
                                            :key="key"
                                            class="relative   max-w-56 min-h-[9.5rem] cursor-pointer min-w-56 "
                                            :class="[events[key]?.events.length ? 'bg-gray-200': 'bg-white']"
                                            :style="{
                                                   gridColumn: key+1,
                                               }"
                                        >
                                            <div class="" v-if="events[key]?.events.length>0">
                                                <div  class="px-2 py-2">
                                                    <div class="flex justify-between items-center">
                                                         <span class="my-1  inline-flex items-center   text-xs font-semibold text-gray-700 ">
                                                         {{events[key]?.events[0]?.title}}
                                                          </span>
                                                        <StarIcon  class="h-5 w-5 text-gray-500" />
                                                    </div>
                                                    <p class="text-xs text-gray-700 mt-2 text-ellipsis max-w-full max-h-24 overflow-auto">
                                                        {{ events[key]?.events[0]?.description }}
                                                    </p>
                                                    <p class="cursor-pointer text-sm text-blue-700  group-hover:text-blue-700" v-if="events[key]?.events[0]?.start_time || events[key]?.events[0]?.end_time">
                                                        <time>{{localTimeString(events[key]?.events[0].start_time?.hours,events[key]?.events[0].start_time?.minutes) }} - {{localTimeString(events[key]?.events[0].end_time?.hours ,events[key]?.events[0]?.end_time?.minutes)  }}</time>
                                                    </p>
                                                </div>
                                            </div>
                                        </li>
                                        <li class=" " />
                                    </ol>
                                </div>
                            </div>
                            <div v-for="(data, key) in weeklyData.filter((d)=> d.employee.is_active)" :key="data?.employee.id" class="relative">
                                <div class="absolute flex justify-normal   gap-2 left-0 z-20 -ml-36 top-[30%]  mt-0 w-40 pr-4 text-left text-sm     ">
                                    <img v-if="data?.employee?.image?.content " :src="data?.employee?.image?.content " alt="" class="inline-flex object-cover min-h-7 max-h-7 min-w-7 max-w-7 items-center justify-center rounded-full bg-gray-500">
                                    <span v-if="!data?.employee?.image?.content " class="inline-flex min-h-7 max-h-7 min-w-7 max-w-7 items-center justify-center rounded-full bg-gray-500">
                                     <span class="text-xs font-medium leading-none text-white p-1">{{data?.employee?.name_prefix ?? 'WC' }}</span>
                                    </span>
                                    <div class="text-gray-900  font-semibold flex flex-col" >
                                        {{ data?.employee.full_name }}
                                        <span class=" text-gray-600 text-xs font-normal">{{ (data?.employee?.roles[0]?.name) }}</span>
                                        <div>
                                           <span class="my-1  inline-flex font-semibold  items-center  rounded-full bg-blue-50  px-2 py-1 text-xs font-medium text-blue-700 ">
                                            <ClockIcon class="h-4 w-4" aria-hidden="true" />
                                             {{calculateWeeklyTime(data.schedules)}}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="relative">
                                    <ol class=" col-start-1 col-end-2 row-start-1 flex grid-cols-1 sm:grid-cols-7 sm:pr-8 divide-x divide-gray-200  z-0"   >
                                        <li @click.stop="openScheduleModal(weekDays.weekDays[key].dateObj, data.employee, data.schedules[key])" v-for="(d,key) in  Array.from({ length: weekDays?.weekDays?.length }, (_, i) => i)"
                                            :key="key"
                                            class="relative  max-w-56 min-h-[9.5rem] min-w-56 "
                                            :class="[data.schedules[key]?.schedules !== null ?
                                                     data.schedules[key]?.schedules[0]?.is_working_day ?
                                                     'bg-yellow-0' :
                                                     data.schedules[key]?.schedules[0]?.leave_type === 'sick_leave' ?
                                                     'bg-red-50 diagonal-lines' :
                                                     data.schedules[key]?.schedules[0]?.leave_type === 'vacation' ?
                                                     'bg-yellow-50 diagonal-lines' :
                                                     data.schedules[key]?.schedules[0]?.leave_type === 'regular' ?
                                                     'bg-gray-50' :
                                                     'bg-red-50 diagonal-lines' :
                                                     '']"
                                            :style="{
                                                   gridColumn: key+1,
                                               }"
                                        >
                                            <div class="" v-if="data.schedules[key]?.schedules !== null">
                                                <div class="px-2" v-if="data.schedules[key]?.schedules[0]?.is_working_day">
                                                    <div class="flex justify-end items-center">
                                                        <span class="my-1  inline-flex items-center font-semibold rounded-full bg-blue-50  px-2 py-1 text-xs font-medium text-blue-700 ">
                                                             <ClockIcon class="h-4 w-4" aria-hidden="true" />
                                                            {{calculateDayTime(data.schedules[key]?.schedules[0]?.total_hours) }}
                                                      </span>

                                                    </div>
                                                    <a v-for="(shift,key ) in data.schedules[key]?.schedules[0]?.shifts"
                                                       class="group  mb-1 inset-1 flex flex-col rounded-lg bg-blue-50 p-1 px-2 text-xs leading-5 hover:bg-blue-200">
                                                        <p class="cursor-pointer text-sm text-blue-700  group-hover:text-blue-700">
                                                            <time>{{localTimeString(shift.start_time?.hours,shift.start_time?.minutes) }} - {{localTimeString(shift.end_time?.hours ,shift?.end_time?.minutes)  }}</time>
                                                        </p>
                                                    </a>
                                                </div>
                                                <div v-else  class=" px-2 py-2">
                                                    <div class="flex justify-between items-center ">
                                                         <span class="my-1  inline-flex items-center   text-xs font-semibold text-gray-700 ">
                                                          {{ data.schedules[key]?.schedules[0]?.leave_type ==='sick_leave' ? 'Sick Leave' : data.schedules[key]?.schedules[0]?.leave_type ==='vacation' ? 'Vacations' :  data.schedules[key]?.schedules[0]?.leave_type ==='day_off' ? 'Day Off' : data.schedules[key]?.schedules[0]?.leave_type ==='regular' ? 'Regular' : ''   }}
                                                          </span>
                                                        <BriefcaseIcon v-if="data.schedules[key]?.schedules[0]?.leave_type === 'sick_leave'" class="h-5 w-5 text-red-500" />
                                                        <SunIcon v-if="data.schedules[key]?.schedules[0]?.leave_type === 'vacation'" class="h-5 w-5 text-yellow-500 " />
                                                        <ClockIcon v-if="data.schedules[key]?.schedules[0]?.leave_type === 'day_off'" class="h-5 w-5 text-red-500" />
                                                        <CloudIcon v-if="data.schedules[key]?.schedules[0]?.leave_type === 'regular'" class="h-5 w-5 text-gray-500" />
                                                    </div>
                                                    <p class="text-xs text-gray-700 h-full mt-2 text-ellipsis max-w-full max-h-24 overflow-auto">
                                                        {{ data.schedules[key]?.schedules[0]?.reason }}
                                                    </p>

                                                </div>
                                            </div>
                                        </li>
                                        <li class=" " />
                                    </ol>
                                </div>
                            </div>
                            <div />
                            <div />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <EventDrawer :show="showEventModal" :selectedDate="new Date(selectedDate)" :selectedEvent="selectedSchedule"  @close="closeEventModal"  ></EventDrawer>
    <ScheduleDrawer :show="showScheduleModal" :selectedDate="new Date(selectedDate)"  :selectedEmployee="selectedEmployee" @close="closeScheduleModal" :selectedSchedule="selectedSchedule" ></ScheduleDrawer>
</template>

<script setup>
import {ref, inject} from 'vue'
import {
    ClockIcon,
    BriefcaseIcon,
    SunIcon,
    StarIcon,
    CloudIcon
} from "@heroicons/vue/24/outline/index.js";
import ScheduleDrawer from "./ScheduleDrawer.vue";
import EventDrawer from "./EventDrawer.vue";
const props = defineProps(['weekDays' , 'selectedEmployees','weeklyData','events'])
const emits = defineEmits(['showEventModal','changeToDayView','goToPreviousMonth','goToNextMonth'])
const checkPermission = inject('checkPermission')
const showEventModal = ref(false)
const showScheduleModal = ref(false)
const selectedDate = ref(null)
const selectedEmployee = ref(null)
const selectedSchedule = ref(null)
function openEventModal(date, schedule =  null){
    showEventModal.value = true
    selectedDate.value = date
    selectedSchedule.value = schedule
}
function openScheduleModal(date, employee, schedule =  null){
    if(!schedule?.schedules && !checkPermission('create-employee-schedules')){
        return
    }
    showScheduleModal.value = true
    selectedDate.value = date
    selectedEmployee.value = employee
    selectedSchedule.value = schedule
}
function  closeEventModal(){
    showEventModal.value = false
    selectedDate.value = null
    selectedEmployee.value = null
    selectedSchedule.value = null
}
function  closeScheduleModal(){
    showScheduleModal.value = false
    selectedDate.value = null
    selectedEmployee.value = null
    selectedSchedule.value = null
}
const isToday = (date) => {
    const today = new Date();
    return (
        date.getDate() === today.getDate() &&
        date.getMonth() === today.getMonth() &&
        date.getFullYear() === today.getFullYear()
    );
};
const localTimeString = (hours,minutes) => {
    const ampm = hours >= 12 ? 'PM' : 'AM';
    const formattedHours = hours % 12 || 12;
    const formattedMinutes = ('0' + minutes).slice(-2);
    return `${formattedHours}:${formattedMinutes} ${ampm}`;
};
function calculateDayTime(decimal) {
    const hours = Math.floor(decimal);
    const minutes = Math.round((decimal - hours) * 60);
    return `${hours}h ${minutes}m`;
}

function calculateWeeklyTime(schedules) {
    if (!schedules || schedules.length === 0) return `0h 0m`;
    let totalTimeInDecimal = 0;
    schedules.forEach(schedule => {
        if (schedule.schedules && schedule.schedules.length > 0) {
            schedule.schedules.forEach(item => {
                if (item.is_working_day && item.total_hours !== null) {
                    totalTimeInDecimal += parseFloat(item.total_hours);
                }
            });
        }
    });
    return calculateDayTime(totalTimeInDecimal);
}

</script>

