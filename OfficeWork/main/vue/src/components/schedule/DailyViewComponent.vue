<template>
    <div class="flex flex-col">
        <div class="relative flex flex-auto overflow-hidden bg-white">
            <div ref="container" class="flex relative flex-auto  flex-col overflow-auto"  :style="{ height: remainingHeight + 'px' }">
                <div class="flex sticky top-0 z-10 bg-white border-b border-gray-200">
                    <!-- Time label spacer -->
                    <div class="w-14 flex-none bg-white"></div>
                    <!-- Employee headers -->
                    <div
                        v-for="employee in dailyEvents"
                        :key="employee.employee.id"
                        class=" flex-none border-l border-gray-100"
                        :style="dailyEvents.length <= 3 ? { width: `calc(95.8% / ${dailyEvents.length})` } : {}"
                        :class="[dailyEvents.length > 3 ? 'w-64' : '']"
                    >
                        <div class="flex items-center justify-center gap-2 py-2">
                            <img
                                v-if="employee?.employee?.image?.content"
                                :src="employee.employee.image.content"
                                alt=""
                                class="object-cover min-h-7 max-h-7 min-w-7 max-w-7 rounded-full bg-gray-500"
                            />
                            <span
                                v-else
                                class="inline-flex min-h-7 max-h-7 min-w-7 max-w-7 items-center justify-center rounded-full bg-gray-500"
                            >
                            <span class="text-xs font-medium leading-none text-white p-1">
                              {{ employee.employee?.name_prefix ?? 'WC' }}
                            </span>
                          </span>
                            <div class="text-gray-900 font-semibold flex flex-col text-left">
                                {{ employee.employee.full_name }}
                                <span class="text-gray-600 text-xs font-normal">
                              {{ (employee.employee?.role?.name) }}
                            </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- MAIN GRID AREA (Time labels + Employee events) -->
                <div class="flex h-full w-full mt-2">
                    <div class="w-14 flex-none bg-white">
                        <div class="grid" style="grid-template-rows: 1.7rem repeat(288, 0.75rem)">
                            <template v-for="i in 288" :key="i">
                                <div>
                                    <div
                                        v-if="i % 12 === 0"
                                        class="sticky left-0 -ml-14 -mt-2 w-14 pr-2 text-right text-xs leading-5 text-gray-400"
                                    >
                                        {{ formatHourLabel(i / 12) }}
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Event Columns -->
                    <div class="relative flex flex-auto h-full w-full " @click="handleEventAreaClick">
                        <div
                            v-for="employee in dailyEvents"
                            :key="employee.employee.id"
                            class=" flex-none  relative"
                            :style="dailyEvents.length <= 3 ? { width: `calc(100% / ${dailyEvents.length})` } : {}"
                            :class="[dailyEvents.length > 3 ? 'w-64' : '']"
                        >
                            <div class="relative" style="height: calc(0.75rem * 288 + 1.7rem)">
                                <!-- Time grid background -->
                                <div class=" border-l border-gray-100 border-t" ></div>
                                <div
                                    class="absolute inset-0 grid  z-0"
                                    style="grid-template-rows: 1.7rem repeat(288, 0.75rem)"
                                >
                                    <div v-for="i in 288"  class=" border-l border-gray-100"  :class="{ 'border-t border-gray-100': i % 6 === 0 }" :key="i"></div>
                                </div>

                                <!-- Events -->
                                <div class="relative grid z-0" style="grid-template-rows: 1.75rem repeat(288, 0.75rem)">
                                    <template v-for="event in employee.events" :key="event.id">
                                        <div :style="{
                                                  top: `calc(${event.gridRowStart} * 0.75rem)`,
                                                  height: `calc(${event.gridRowSpan} * 0.75rem)`,
                                                  width: `calc(100% / ${event._colCount})`,
                                                  left: `calc((100% / ${event._colCount}) * ${event._colIndex})`
                                                }" class="absolute px-1 py-0.5">
                                            <div @click="navigate(event)" :style="{ backgroundColor: event?.status?.status_group?.color || '#999' }" class="group h-full w-full rounded-md p-2 text-xs text-white font-medium cursor-pointer overflow-hidden">
                                                <span class="block truncate">{{ event.startTime }} - {{ event.endTime }}</span>
                                                <span class="text-[11px] font-semibold  truncate"> <span class="block truncate"> {{ event.uid }} - {{ ( event.name) }}</span></span>

                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Mini Calendar -->
            <div class="hidden w-1/2 max-w-md flex-none border-l border-gray-100 px-8 py-10 md:block">
                <div class="flex items-center text-center text-gray-900">
                    <button @click="goToPreviousMonth" class="-m-1.5 flex items-center justify-center p-1.5 text-gray-400 hover:text-gray-500">
                        <ChevronLeftIcon class="h-5 w-5" />
                    </button>
                    <div class="flex-auto text-sm font-semibold">{{ formatDate(days[10]?.date) }}</div>
                    <button @click="goToNextMonth" class="-m-1.5 flex items-center justify-center p-1.5 text-gray-400 hover:text-gray-500">
                        <ChevronRightIcon class="h-5 w-5" />
                    </button>
                </div>

                <div class="mt-6 grid grid-cols-7 text-center text-xs leading-6 text-gray-500">
                    <div>M</div><div>T</div><div>W</div><div>T</div><div>F</div><div>S</div><div>S</div>
                </div>

                <div class="isolate mt-2 grid grid-cols-7 gap-px rounded-lg bg-gray-200 text-sm shadow ring-1 ring-gray-200">
                    <button
                        v-for="(day, dayIdx) in days"
                        :key="day.date"
                        type="button"
                        @click.stop="changeToDayView(day.date)"
                        :class="[
                          'py-1.5 hover:bg-gray-100 focus:z-10',
                          day.isCurrentMonth ? 'bg-white' : 'bg-gray-50',
                          (day.isSelected || day.isToday) && 'font-semibold',
                          day.isSelected && 'text-white',
                          !day.isSelected && day.isCurrentMonth && !day.isToday && 'text-gray-900',
                          !day.isSelected && !day.isCurrentMonth && !day.isToday && 'text-gray-400',
                          day.isToday && !day.isSelected && 'text-indigo-600',
                          dayIdx === 0 && 'rounded-tl-lg',
                          dayIdx === 6 && 'rounded-tr-lg',
                          dayIdx === days.length - 7 && 'rounded-bl-lg',
                          dayIdx === days.length - 1 && 'rounded-br-lg'
                        ]"
                                >
                                    <time
                                        :datetime="day.date"
                                        :class="[
                            'mx-auto flex h-7 w-7 items-center justify-center rounded-full',
                            day.isToday && 'bg-indigo-600 text-white',
                            formatDateToISO(currentDate) === day.date && 'bg-gray-900 text-white'
                          ]"
                        >
                            {{ day.date?.split('-').pop().replace(/^0/, '') }}
                        </time>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>


<script setup>
import {onBeforeUnmount, onMounted, ref} from 'vue'
import { ChevronLeftIcon, ChevronRightIcon } from '@heroicons/vue/20/solid'
import router from '../../router/router.js'
const props = defineProps(['dailyEvents', 'days', 'currentDate'])
const emits = defineEmits(['showEventModal', 'changeToDayView', 'goToPreviousMonth', 'goToNextMonth'])

const container = ref(null)


function goToPreviousMonth() {
    emits('goToPreviousMonth')
}
function goToNextMonth() {
    emits('goToNextMonth')
}
function changeToDayView(date) {
    emits('changeToDayView', date)
}
function navigate(workorder) {
    const routeName = workorder?.uid?.includes('EST') ? 'EstimateDetails' : 'WorkOrderDetails'
    router.push({ name: routeName, params: { id: workorder.id, hash: `#${workorder?.fault_item_id || ''}` } })
}
function formatDate(dateString) {
    return new Date(dateString).toLocaleDateString('en-US', { year: 'numeric', month: 'long' })
}
function formatDateToISO(date) {
    const d = new Date(date)
    return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`
}


const formatHourLabel = (hour) => {
    const h = Math.floor(hour) % 24
    const suffix = h < 12 ? 'AM' : 'PM'
    const display = h % 12 === 0 ? 12 : h % 12
    return `${display}${suffix}`
}

const remainingHeight = ref(0);

const calculateRemainingHeight = () => {
    const navbar = document.querySelector('.navbar'); // or '#navbar'
    const navbarHeight = navbar?.offsetHeight || 0;
    remainingHeight.value = window.innerHeight - navbarHeight - 120;
};

onMounted(() => {
    calculateRemainingHeight();
    window.addEventListener('resize', calculateRemainingHeight);
});

onBeforeUnmount(() => {
    window.removeEventListener('resize', calculateRemainingHeight);
});
const selectedDate = ref('')
const selectedEmployee = ref(null)

function handleEventAreaClick(event) {
    const bounds = container.value.getBoundingClientRect();
    const y = event.clientY - bounds.top;
    const x = event.clientX - bounds.left;

    const headerOffset = 27.2; // 1.7rem
    const rowHeight = 12; // 0.75rem
    const rowIndex = Math.floor((y - headerOffset) / rowHeight);
    if (rowIndex < 0 || rowIndex >= 288) return;

    const hour = Math.floor(rowIndex / 12);
    const minutes = (rowIndex % 12) * 5;

    const currentDate = new Date(props.currentDate);
    currentDate.setHours(hour);
    currentDate.setMinutes(minutes);
    currentDate.setSeconds(0);
    currentDate.setMilliseconds(0);
    const formattedDate = currentDate.toISOString();
    selectedDate.value = formattedDate;
    const totalWidth = container.value.offsetWidth - 56;
    const relativeX = x - 56;
    const colWidth = props.dailyEvents.length <= 3
        ? totalWidth / props.dailyEvents.length
        : 256;

    const employeeIndex = Math.floor(relativeX / colWidth);
    const employee = props.dailyEvents[employeeIndex]?.employee;

    if (!employee) return;

    selectedEmployee.value = employee;

    router.push({
        name: 'WorkOrder',
        query: {
            schedule_date: selectedDate.value,
            employee: selectedEmployee.value?.id
        }
    });
}


</script>
