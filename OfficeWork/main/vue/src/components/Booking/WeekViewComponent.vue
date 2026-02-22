<template>
    <div class="flex  flex-col">
        <div ref="container" class="isolate flex flex-auto flex-col overflow-auto bg-white">
            <div style="width: 165%" class="flex max-w-full flex-none flex-col sm:max-w-none md:max-w-full max-h-[76vh] overflow-y-scroll">
                <div ref="containerNav" class="sticky top-0 z-30 flex-none bg-white shadow ring-1 ring-black ring-opacity-5 sm:pr-8">
                    <div class="grid grid-cols-7 text-sm leading-6 text-gray-500 sm:hidden">
                        <button
                            v-for="(day, index) in weeklyEvents.weekDays"
                            :key="index"
                            type="button"
                            class="flex flex-col items-center pb-3 pt-2"
                        >
                            {{ day.dayOfWeek.charAt(0) }}
                            <span
                                class="mt-1 flex h-8 w-8 items-center justify-center font-semibold text-gray-900"
                                :class="{ 'bg-indigo-600 text-white': day?.dateObj===new Date() }"
                            >
                            {{ day.date }}
                          </span>
                        </button>
                    </div>
                    <div class="-mr-px hidden grid-cols-7 divide-x divide-gray-100 border-r border-gray-100 text-sm leading-6 text-gray-500 sm:grid">
                        <div class="col-end-1 w-14" />
                        <div
                            v-for="(day, index) in weeklyEvents.weekDays"
                            :key="index"
                            class="flex items-center justify-center py-3"
                        >
                          <span>
                            {{ day.dayOfWeek.slice(0,3) }}
                           <span
                               class="items-center justify-center font-semibold text-gray-900"
                               :class="{
                                'p-1 px-1.5 items-center justify-center rounded-full bg-indigo-600 text-white': isToday(day.dateObj)
                              }"
                           >
                              {{ day.date }}
                            </span>

                      </span>
                        </div>
                    </div>

                </div>
                <div class="flex flex-auto ">
                    <div class="sticky left-0  w-14 flex-none bg-white ring-1 ring-gray-100" />
                    <div class="grid flex-auto grid-cols-1 grid-rows-1 ">
                        <!-- Horizontal lines -->
                        <div class="col-start-1 col-end-2 row-start-1 grid divide-y divide-gray-100" style="grid-template-rows: repeat(48, minmax(3.5rem, 1fr))">
                            <div ref="containerOffset" class="row-end-1 h-5" />
                            <div>
                                <div class="sticky left-0  -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">12AM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0  -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">1AM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0  -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">2AM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0  -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">3AM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0  -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">4AM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0  -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">5AM</div>
                            </div>
                            <div />
                            <div >
                                <div class="sticky left-0  -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">6AM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0  -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">7AM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0  -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">8AM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0  -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">9AM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0  -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">10AM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0  -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">11AM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0  -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">12PM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0  -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">1PM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0  -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">2PM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0  -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">3PM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0  -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">4PM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0  -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">5PM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0  -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">6PM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0  -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">7PM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0  -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">8PM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0  -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">9PM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0  -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">10PM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0  -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">11PM</div>
                            </div>
                            <div />
                        </div>

                        <!-- Vertical lines -->
<!--                        <div class="col-start-1 col-end-2 row-start-1 hidden grid-cols-7 grid-rows-1 divide-x divide-gray-100 sm:grid sm:grid-cols-7">-->
<!--                            <div class="col-start-1 row-span-full z-20"  @click="openEventModal(weeklyEvents.weekDays[0]?.dateObj)" />-->
<!--                            <div class="col-start-2 row-span-full z-20"  @click="openEventModal(weeklyEvents.weekDays[1]?.dateObj)"/>-->
<!--                            <div class="col-start-3 row-span-full z-20"  @click="openEventModal(weeklyEvents.weekDays[2]?.dateObj)"/>-->
<!--                            <div class="col-start-4 row-span-full z-20"  @click="openEventModal(weeklyEvents.weekDays[3]?.dateObj)"/>-->
<!--                            <div class="col-start-5 row-span-full z-20"  @click="openEventModal(weeklyEvents.weekDays[4]?.dateObj)"/>-->
<!--                            <div class="col-start-6 row-span-full z-20"  @click="openEventModal(weeklyEvents.weekDays[5]?.dateObj)"/>-->
<!--                            <div class="col-start-7 row-span-full z-20"  @click="openEventModal(weeklyEvents.weekDays[6]?.dateObj)"/>-->
<!--                            <div class="col-start-8 row-span-full w-8"  />-->
<!--                        </div>-->
                        <div class="col-start-1 col-end-2 row-start-1 hidden grid-cols-7 grid-rows-1 divide-x divide-gray-100 sm:grid sm:grid-cols-7">
                            <div
                                v-for="(day, dayIndex) in weeklyEvents.weekDays"
                                :key="dayIndex"
                                class="row-span-full z-20"
                                :style="{ gridColumnStart: dayIndex + 1, gridRowStart: 1, gridRowEnd: 'span 288' }"
                            >
                                <div class="w-full h-4"  />
                                <div
                                    v-for="timeIndex in 288"
                                    :key="timeIndex"
                                    :dataindex="timeIndex"
                                    class="w-full h-[calc(100%/288)]"
                                    @click="handleCellClick(day.dateObj, timeIndex)"
                                />
                            </div>
                            <div class="col-start-8 row-span-full w-8"  />
                        </div>

                        <ol class="col-start-1  col-end-2 row-start-1 grid grid-cols-1 sm:grid-cols-7 sm:pr-8 " style="grid-template-rows: 1.75rem repeat(288, minmax(0, 1fr)) auto">
                            <li v-for="(event, index) in weeklyEvents.weeklyEvents"
                                :key="event.id"
                                class=" mt-px "
                                :style="{
                                    gridColumn:  event.gridColumn - 1,
                                    gridRow: `${event.gridRowStart} / span ${event.gridRowSpan}`,
                                }">
                                <div class="  w-full h-full relative  z-20"  :style="{
                                  zIndex: getZIndexForEvent(event, weeklyEvents.weeklyEvents)
                                }">
                                    <div v-for="(subEvent, subIndex) in  getOverlappingEvents(event)"
                                         :key="subEvent.id"
                                         class="w-full h-full transition-all duration-200 ease-out hover:-translate-y-4  absolute" :class="[`z-[${subIndex}] hover:z-[999]` ]" :style="{
                                          top: `${subIndex * 25}px`,
                                        }">
                                        <a @click="showEvent(subEvent.id)"
                                           class="group absolute inset-1 flex flex-col rounded-lg h-full w-ful bg-blue-50 border border-white p-2 text-xs leading-5 cursor-pointer hover:bg-blue-100"  :style="{backgroundColor: subEvent?.status?.status_group?.color }">
                                            <p class="text-white font-semibold flex justify-between items-center">
                                                <time :datetime="subEvent.datetime">{{ subEvent.startTime }} - {{ subEvent.endTime }}</time>
                                                <div class="text-sm" v-if="subEvent?.employee">
                                                    <img v-tooltip="subEvent?.employee?.full_name" v-if="subEvent?.employee?.image " :src="subEvent?.employee?.image?.content " alt="" class="inline-flex object-cover h-5 w-5 items-center justify-center rounded-full bg-gray-500">
                                                    <span v-tooltip="subEvent?.employee?.full_name" v-else-if="subEvent?.employee?.name_prefix || subEvent?.employee?.full_name" class="inline-flex h-5 w-5 p-1 items-center justify-center rounded-full bg-gray-500">
                                                     <span class="text-xs leading-none text-white ">{{ subEvent?.employee?.name_prefix || 'WC' }}</span>
                                                   </span>
                                                </div>
                                            </p>
                                            <p class="order-1 flex-1 text-white">
<!--                                                <span  class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-gray-500">-->
<!--                                                        <span class="text-xxs font-medium leading-none text-white">{{ subEvent?.name_prefix ?? 'WC'}}</span>-->
<!--                                                     </span>  -->
                                                {{ (subEvent.name) }} - {{ subEvent.booking_type }}</p>
                                        </a>
                                    </div>
                                </div>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <CreateEventComponent :show="showModal" :selectedDate="selectedDate" @close="closeEventModal" ></CreateEventComponent>
</template>

<script setup>
import { ref, onMounted,watch } from 'vue'
import CreateEventComponent from "./CreateEventComponent.vue";
const props = defineProps(['weeklyEvents'])
const emits = defineEmits(['showEventModal'])
function showEvent(id){
    emits('showEventModal', id);
}

const container = ref(null)
const containerNav = ref(null)
const containerOffset = ref(null)

onMounted(() => {
    // Set the container scroll position based on the current time.
    const currentMinute = new Date().getHours() * 60
    container.value.scrollTop =
        ((container.value.scrollHeight - containerNav.value.offsetHeight - containerOffset.value.offsetHeight) *
            currentMinute) /
        1440
})
const showModal = ref(false)
function  closeEventModal(){
    showModal.value = false
    selectedDate.value = null

}
const selectedDate = ref(null)
function openEventModal(date){
   let formatted = date.toLocaleString().split(',')[0].replace(/\//g, '-');
    const formatedDate = new Date(formatted);
    selectedDate.value = date
    showModal.value = true
}
const isToday = (date) => {
    const today = new Date();
    return (
        date.getDate() === today.getDate() &&
        date.getMonth() === today.getMonth() &&
        date.getFullYear() === today.getFullYear()
    );
};
const sameTimeCount= ref([])
watch(() => props.weeklyEvents, (newVal) => {
    calculateCountOnTheBaseOfSameTime(newVal.weeklyEvents)
})
onMounted(()=>{
    calculateCountOnTheBaseOfSameTime(props.weeklyEvents?.weeklyEvents)
})
function calculateCountOnTheBaseOfSameTime(events) {
    const timeGroups = {};
    events?.forEach(item => {
        const dateKey = new Date(item.datetime).toDateString();
        const timeKey = `${dateKey}-${item.startTime}`;
        if (!timeGroups[timeKey]) {
            timeGroups[timeKey] = [];
        }
        timeGroups[timeKey].push(item);
    });

    const result = Object.entries(timeGroups).map(([timeKey, items]) => ({
        timeKey,
        count: items.length,
        events: items
    }));
    sameTimeCount.value = result;
}
function getOverlappingEvents(event) {
    const dateString = new Date(event.datetime).toDateString();
    const timeKey = `${dateString}-${event.startTime}`;
    const overlapGroup = sameTimeCount.value.find(group => group.timeKey === timeKey);
    return overlapGroup ? overlapGroup.events : [event];
}


function getZIndexForEvent(event, weeklyEvents) {
    const groupedByStartTime = weeklyEvents.reduce((groups, currentEvent) => {
        const startTime = new Date(currentEvent.datetime).toISOString().substring(11, 16);  // HH:MM format
        if (!groups[startTime]) {
            groups[startTime] = [];
        }
        groups[startTime].push(currentEvent);
        return groups;
    }, {});

    const sortedTimes = Object.keys(groupedByStartTime).sort((a, b) => {
        return a.localeCompare(b);  // Sorting in HH:MM order
    });

    let zIndexCounter = 0;
    let eventZIndexes = {};
    sortedTimes.forEach(time => {
        const eventsAtSameTime = groupedByStartTime[time];
        eventsAtSameTime.forEach((ev, idx) => {
            eventZIndexes[ev.id] = Math.min(21 + zIndexCounter, 30);
            zIndexCounter++;
        });
    });

    return eventZIndexes[event.id];
}
function handleCellClick(date, timeIndex) {
    const totalMinutes = (timeIndex - 1) * 5;
    const hours = Math.floor(totalMinutes / 60);
    const minutes = totalMinutes % 60;

    const clickedDateTime = new Date(date);
    clickedDateTime.setHours(hours, minutes, 0, 0);
    console.log(    clickedDateTime)
    openEventModal(clickedDateTime);
}



</script>
