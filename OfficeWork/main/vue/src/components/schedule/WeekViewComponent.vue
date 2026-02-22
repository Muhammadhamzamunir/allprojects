<template>
    <div class="flex  flex-col">
        <div ref="container" class="isolate flex flex-auto flex-col overflow-auto bg-white">
            <div style="width: 165%" class="flex max-w-full flex-none flex-col sm:max-w-none md:max-w-full lg:max-h-[76vh] overflow-y-scroll">
                <div class="sticky top-0 z-30 bg-white w-full">
                    <div class="text-sm divide-x divide-gray-200  leading-6 text-gray-500 flex overflow-visible">
                        <div class=" min-w-36 mr-[0.5px] "></div>
                        <div v-for="(day, index) in weekDays.weekDays" :key="index" class="flex items-center justify-center border-b bg-white border-gray-200   py-3 min-w-56 max-w-56">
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
                    <div class=" w-36 flex-none bg-white ring-1 ring-gray-200 " />
                    <div class="grid flex-auto grid-cols-1 grid-rows-1 ">
                        <!-- Horizontal lines -->
                        <div class="col-start-1 col-end-2 row-start-1 grid divide-y divide-gray-200 ">
                            <div ref="containerOffset" class="row-end-1 relative h-2" />
                            <div  class="relative">
                                <div class="absolute flex justify-normal   gap-2 left-0 z-20 -ml-36 top-[30%]  mt-0 w-40 pr-4 text-left text-sm     ">
                                    <div class="text-gray-900  font-semibold flex flex-col" >
                                        Events
                                    </div>
                                </div>
                                <div class="relative">
                                    <ol class=" col-start-1 col-end-2 row-start-1 flex grid-cols-1 sm:grid-cols-7 sm:pr-8 divide-x divide-gray-200  border-l border-gray-200 z-0"   >
                                        <li  v-for="(event,key) in events"
                                            :key="key"
                                            class="relative   max-w-56 min-h-[9.5rem]  min-w-56 "
                                            :class="[event?.events.length ? 'bg-gray-200': 'bg-white']"
                                            :style="{
                                                   gridColumn: key+1,
                                               }"
                                        >
                                            <div class="" v-if="event?.events.length>0">
                                                <div  class="px-2 py-2">
                                                    <div class="flex justify-between items-center">
                                                         <span class="my-1  inline-flex items-center   text-xs font-semibold text-gray-700 ">
                                                         {{event?.events[0]?.title}}
                                                          </span>
                                                        <StarIcon  class="h-5 w-5 text-gray-500" />
                                                    </div>
                                                    <p class="text-xs text-gray-700 mt-2 text-ellipsis max-w-full max-h-24 overflow-auto">
                                                        {{ event?.events[0]?.description }}
                                                    </p>
                                                    <p class=" text-sm text-blue-700  group-hover:text-blue-700" v-if="event?.events[0]?.start_time || event?.events[0]?.end_time">
                                                        <time>{{localTimeString(event?.events[0].start_time?.hours,event?.events[0].start_time?.minutes) }} - {{localTimeString(event?.events[0].end_time?.hours ,event?.events[0]?.end_time?.minutes)  }}</time>
                                                    </p>
                                                </div>
                                            </div>
                                        </li>
                                        <li class=" " />
                                    </ol>
                                </div>
                            </div>
                            <div v-for="(data, key) in workorders.filter((d)=> d.employee.is_active)" v-if="workorders.length  > 0" :key="key" class="relative">
                                <div class="absolute flex justify-normal   gap-2 left-0 z-20 -ml-36 top-[30%]  mt-0 w-40 pr-4 text-left text-sm ">
                                    <img v-if="data?.employee?.image?.content " :src="data?.employee?.image?.content " alt="" class="inline-flex object-cover min-h-7 max-h-7 min-w-7 max-w-7 items-center justify-center rounded-full bg-gray-500">
                                    <span v-if="!data?.employee?.image?.content " class="inline-flex min-h-7 max-h-7 min-w-7 max-w-7 items-center justify-center rounded-full bg-gray-500">
                                     <span class="text-xs font-medium leading-none text-white p-1">{{data?.employee?.name_prefix ?? 'WC' }}</span>
                                    </span>
                                   <div class="text-gray-900  font-semibold flex flex-col" >
                                       {{ data?.employee?.first_name }} {{ data?.employee?.last_name }}
                                       <span class=" text-gray-600 text-xs font-normal">{{ (data?.employee?.role?.name) }}</span>
                                   </div>
                                </div>

                                <div class="relative">
                                    <ol class="col-start-1 col-end-2 row-start-1 flex grid-cols-1 sm:grid-cols-7 sm:pr-8 divide-x divide-gray-200  border-l border-gray-200 z-0"   >
                                            <li
                                                @click.stop="workOrder?.schedules[0]?.is_working_day || workOrder?.schedules.length <= 0  ? createWorkOrder(weekDays.weekDays[key].dateObj, data?.employee) : null"
                                                v-for="(workOrder, key) in data.workOrders"
                                                :key="key"
                                                class="relative   max-w-56 min-h-[9.5rem]  min-w-56  "
                                                :class="[workOrder?.schedules.length > 0 ? workOrder?.schedules[0]?.is_working_day ?  'bg-yellow-0': workOrder?.schedules[0]?.leave_type ==='sick_leave' ? 'bg-red-50 diagonal-lines cursor-not-allowed' : workOrder?.schedules[0]?.leave_type ==='vacation'  ? 'bg-yellow-50 diagonal-lines cursor-not-allowed'  : workOrder?.schedules[0]?.leave_type ==='regular'  ? 'bg-gray-50 diagonal-lines cursor-not-allowed' : 'bg-red-50 diagonal-lines cursor-not-allowed' : 'cursor-pointer']"
                                                :style="{
                                                   gridColumn: key+1,
                                               }"
                                            >

                                            <div v-for="(event, index) in workOrder?.workOrders.slice(0, 2)" class="flex w-full mt-2 flex-col m-0 px-1 pl-2 min-w-full mx-auto" >
                                                <div :key="event?.id" class="flex-1 z-20 relative mb-2 md:mb-0">
                                                    <a @click.stop="navigate(event)" :style="{backgroundColor: event?.status?.status_group?.color }"
                                                       class="group cursor-pointer inset-1 flex flex-col rounded-lg  p-2 text-xs leading-5 hover:bg-blue-200">
                                                        <p class="text-[11px] flex  order-1 md:hidden lg:block text-white ">
                                                            <span @click="navigate(event)" class="text-[11px] text-white font-semibold group-hover:text-white" >
                                                            {{event.work_order.uid}}
                                                          </span> - {{ (event?.work_order.lead?.client?.clientable?.full_name) }}
                                                        </p>
                                                        <p class="text-[11px] text-white font-semibold group-hover:text-white">
                                                            <time> {{ calculateTime(event.schedule_date,event.duration) }} </time>
                                                        </p>

                                                    </a>
                                                </div>
                                            </div>
                                            <li  @click.stop="changeToDayView(weekDays.weekDays[key].dateObj, data?.employee)"
                                                 v-if="workOrder?.workOrders.length > 2"
                                                 class="text-gray-500 mt-1 text-xs ml-4  lg:min-w-32 whitespace-nowrap font-semibold cursor-pointer z-20">
                                                + {{ workOrder?.workOrders.length - 2 }} more
                                            </li>
                                        </li>
                                        <li></li>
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
    <CreateEventComponent :show="showEventModal" :selectedDate="new Date(selectedDate)"  :selectedEmployee="selectedEmployee" @close="closeEventModal" ></CreateEventComponent>
</template>

<script setup>
import {ref, onMounted, watch, computed, inject} from 'vue'
import store from "../../store/index.js";
import CreateEventComponent from "./CreateEventComponent.vue";
import router from "../../router/router.js";
import {StarIcon} from "@heroicons/vue/24/outline/index.js";

const props = defineProps(['weekDays','selectedEmployees','events' ,'workorders'])

const emits = defineEmits(['showEventModal','changeToDayView','goToPreviousMonth','goToNextMonth'])
const checkPermission = inject('checkPermission')

function showEvent(id){
    emits('showEventModal', id);
}
const showEventModal = ref(false)
function  closeEventModal(){
    showEventModal.value = false
    selectedDate.value = null
    selectedEmployee.value = null

}
const selectedDate = ref(null)
const selectedEmployee = ref(null)
function createWorkOrder(date,employee){
    const formatedDate = new Date(date).toISOString();
    selectedDate.value = formatedDate
    showEventModal.value = true
    selectedEmployee.value = employee
    router.push({name: 'WorkOrder', query: {schedule_date: selectedDate.value, employee: selectedEmployee.value?.id}});
}
let employees = computed(() => {
    if (props.selectedEmployees.length > 0) {
        return store.state.employee.data.filter(emp =>
            props.selectedEmployees.includes(emp.id)
        );
    } else {
        return store.state.employee.data;
    }
});
const workOrders =  computed(()=> store.state.workorder.workorders)
function calculateTop(employee, event) {
    const groupedWorkOrders = employee.workOrders.filter(e => e !== null).reduce((acc, workOrder) => {
        acc[workOrder.dayOfWeek] = [...(acc[workOrder.dayOfWeek] || []), workOrder];
        return acc;
    }, {});

    const eventsForDay = groupedWorkOrders[event.dayOfWeek] || [];
    const index = eventsForDay.findIndex(workOrder => workOrder?.id === event?.id);

    return index === 0 ? '5px' : `${index * 65}px`;
}
function navigate(workorder) {
    if(workorder?.work_order?.uid.includes('EST')){
        router.push({name: 'EstimateDetails', params: {id: workorder?.work_order?.id}, hash: `#${workorder?.id || ''}`});
    }else{
        router.push({name: 'WorkOrderDetails', params: {id: workorder?.work_order?.id}, hash: `#${workorder?.id || ''}`});
    }
}
function changeToDayView(date,employee){
    emits('changeToDayView', {date:date, employee:employee})
}
const calculateGridRowStart = (date) => {
    const hours = date.getHours();
    const minutes = date.getMinutes();
    return hours * 12 + Math.floor(minutes / 5) + 1;
}
const toLocalTimeString = (date) => {
    const hours = date.getHours();
    const minutes = date.getMinutes();
    const ampm = hours >= 12 ? 'PM' : 'AM';
    const formattedHours = hours % 12 || 12;
    const formattedMinutes = ('0' + minutes).slice(-2);
    return `${formattedHours}:${formattedMinutes} ${ampm}`;
};

function formatDate(dateString) {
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
function calculateTime(date, duration) {
    const orderStart = new Date(date);

    let hours = 0;
    let minutes = 0;

    if (typeof duration === 'object' && duration !== null) {
        hours = parseInt(duration.hours || 0);
        minutes = parseInt(duration.minutes || 0);
    } else if (typeof duration === 'string') {
        const match = duration.match(/(\d+)h\s*(\d+)?m?/i);
        if (match) {
            hours = parseInt(match[1]) || 0;
            minutes = parseInt(match[2]) || 0;
        }
    }

    const durationMinutes = (hours * 60) + minutes;
    const orderEnd = new Date(orderStart.getTime() + durationMinutes * 60000);

    return `${toLocalTimeString(orderStart)} - ${toLocalTimeString(orderEnd)}`;
}

const groupedWorkOrdersByEmployee = computed(() => {
    return employees.value.map(employee => {
        let employeeWorkOrders = workOrders.value.filter(order => {
            return order.employee && order.employee.id === employee.id
        })

        let workOrdersWithDays = employeeWorkOrders.map(order => {

            const orderDueDate = new Date(order.schedule_date)
            const orderStart = new Date(order.schedule_date);
            const durationMinutes = order.duration ? (parseInt(order.duration?.hours || 0) * 60) + (parseInt(order.duration?.minutes || 0) || 0) :  0;
            const orderEnd = new Date(orderStart.getTime() + durationMinutes * 60000);

            const matchingDay = props?.weekDays?.weekDays?.find(day => {
                const dayDate = new Date(day.dateObj)
                return orderDueDate.getDate() === dayDate.getDate() && orderDueDate.getMonth() === dayDate.getMonth()
            })

            if (matchingDay) {
                const start = calculateGridRowStart(orderDueDate)
                const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                return {
                    ...order,
                    startTime: toLocalTimeString(orderStart),
                    endTime: toLocalTimeString(orderEnd),
                    start,
                    dayOfWeek: days.indexOf(matchingDay.dayOfWeek)===0 ? 7 : days.indexOf(matchingDay.dayOfWeek),
                }
            }


            return null
        })


        return {
            ...employee,
            workOrders: workOrdersWithDays
        }
    })
})


const gridStyle = computed(() => {
    const rowCount = groupedWorkOrdersByEmployee.value.length;
    return {
        gridTemplateRows: `repeat(${rowCount}, minmax(9.5rem, 1fr))`,
    };
});
const isToday = (date) => {
    const today = new Date();
    return (
        date.getDate() === today.getDate() &&
        date.getMonth() === today.getMonth() &&
        date.getFullYear() === today.getFullYear()
    );
};

const sameTimeCount= ref([])
watch(() => props.weekDays, (newVal) => {
    calculateCountOnTheBaseOfSameTime(newVal.weekDays)
})
onMounted(()=>{
    calculateCountOnTheBaseOfSameTime(props.weekDays?.weekDays)
})
function calculateCountOnTheBaseOfSameTime(events) {
    const timeGroups = {};
    events?.forEach(item => {
        const timeKey = `${item.startTime}`;
        if (!timeGroups[timeKey]) {
            timeGroups[timeKey] = [];
        }
        timeGroups[timeKey].push(item.id);
    });
    const result = Object.entries(timeGroups).map(([timeKey, ids]) => ({
        timeKey,
        count: ids.length,
        ids
    }));
    sameTimeCount.value= result
}

const localTimeString = (hours,minutes) => {
    const ampm = hours >= 12 ? 'PM' : 'AM';
    const formattedHours = hours % 12 || 12;
    const formattedMinutes = ('0' + minutes).slice(-2);
    return `${formattedHours}:${formattedMinutes} ${ampm}`;
};


</script>
<style scoped>
.diagonal-lines {
    position: relative;
}

.diagonal-lines::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: repeating-linear-gradient(
        45deg,
        rgba(0, 0, 0, 0.1),
        rgba(0, 0, 0, 0.1) 3px,
        transparent 5px,
        transparent 10px
    );
    pointer-events: none;
    z-index: 1;
}
</style>
