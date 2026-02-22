<template>
    <div class="flex h-[81vh]  flex-col">
        <div class="isolate flex flex-auto overflow-hidden bg-white">
            <div ref="container" class="flex flex-auto flex-col overflow-auto">
                <div ref="containerNav" class="sticky top-0 z-10 grid flex-none grid-cols-7 bg-white text-xs text-gray-500 shadow ring-1 ring-black ring-opacity-5 md:hidden">
                    <button type="button" class="flex flex-col items-center pb-1.5 pt-3">
                        <span>W</span>
                        <!-- Default: "text-gray-900", Selected: "bg-gray-900 text-white", Today (Not Selected): "text-indigo-600", Today (Selected): "bg-indigo-600 text-white" -->
                        <span class="mt-3 flex h-8 w-8 items-center justify-center rounded-full text-base font-semibold text-gray-900">19</span>
                    </button>
                    <button type="button" class="flex flex-col items-center pb-1.5 pt-3">
                        <span>T</span>
                        <span class="mt-3 flex h-8 w-8 items-center justify-center rounded-full text-base font-semibold text-indigo-600">20</span>
                    </button>
                    <button type="button" class="flex flex-col items-center pb-1.5 pt-3">
                        <span>F</span>
                        <span class="mt-3 flex h-8 w-8 items-center justify-center rounded-full text-base font-semibold text-gray-900">21</span>
                    </button>
                    <button type="button" class="flex flex-col items-center pb-1.5 pt-3">
                        <span>S</span>
                        <span class="mt-3 flex h-8 w-8 items-center justify-center rounded-full bg-gray-900 text-base font-semibold text-white">22</span>
                    </button>
                    <button type="button" class="flex flex-col items-center pb-1.5 pt-3">
                        <span>S</span>
                        <span class="mt-3 flex h-8 w-8 items-center justify-center rounded-full text-base font-semibold text-gray-900">23</span>
                    </button>
                    <button type="button" class="flex flex-col items-center pb-1.5 pt-3">
                        <span>M</span>
                        <span class="mt-3 flex h-8 w-8 items-center justify-center rounded-full text-base font-semibold text-gray-900">24</span>
                    </button>
                    <button type="button" class="flex flex-col items-center pb-1.5 pt-3">
                        <span>T</span>
                        <span class="mt-3 flex h-8 w-8 items-center justify-center rounded-full text-base font-semibold text-gray-900">25</span>
                    </button>
                </div>
                <div class="flex w-full flex-auto">
                    <div class="w-14 flex-none bg-white ring-1 ring-gray-100" />
                    <div class="grid flex-auto grid-cols-1 grid-rows-1">
                        <!-- Horizontal lines -->
                        <div class="col-start-1 col-end-2 row-start-1 grid divide-y divide-gray-100" style="grid-template-rows: repeat(48, minmax(3.5rem, 1fr))">
                            <div ref="containerOffset" class="row-end-1 h-7"></div>
                            <div>
                                <div class="sticky left-0 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">12AM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">1AM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">2AM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">3AM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">4AM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">5AM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">6AM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">7AM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">8AM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">9AM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">10AM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">11AM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">12PM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">1PM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">2PM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">3PM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">4PM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">5PM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">6PM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">7PM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">8PM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">9PM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">10PM</div>
                            </div>
                            <div />
                            <div>
                                <div class="sticky left-0 -ml-14 -mt-2.5 w-14 pr-2 text-right text-xs leading-5 text-gray-400">11PM</div>
                            </div>
                            <div />
                        </div>

                        <!-- Events -->
                        <ol class="col-start-1 col-end-2 row-start-1 grid grid-cols-12 " style="grid-template-rows: 1.75rem repeat(288, minmax(0, 1fr)) auto">
                            <li v-for="event in dailyEvents" :key="event.id"
                                :style="{ gridRow: event.gridRowStart + ' / span ' + event.gridRowSpan }"
                                class="relative mt-px flex "
                                :class="sameTimeCount.find((i) => i.timeKey === `${event.startTime}`)?.count >1 ?`col-span-${12/sameTimeCount.find((i) => i.timeKey === `${event.startTime}`)?.count} z-20`:'col-span-12'"
                            >
                                <a @click="showEvent(event.id)" class="group absolute inset-1 text-white flex flex-col overflow-y-auto rounded-lg bg-blue-50 p-2 text-xs leading-5 hover:bg-blue-100" :style="{backgroundColor: event?.status?.status_group?.color }">
                                    <p class="font-semibold flex justify-between items-center">
                                        <span>
                                            <time :datetime="event.datetime">{{ event.startTime }}</time> - <time :datetime="event.datetime">{{ event.endTime }}</time>
                                        </span>
                                        <div class="text-sm" v-if="event?.employee">
                                            <img v-tooltip="event?.employee?.full_name" v-if="event?.employee?.image " :src="event?.employee?.image?.content " alt="" class="inline-flex object-cover h-5 w-5 items-center justify-center rounded-full bg-gray-500">
                                            <span v-tooltip="event?.employee?.full_name" v-else-if="event?.employee?.name_prefix || event?.employee?.full_name" class="inline-flex h-5 w-5 p-1 items-center justify-center rounded-full bg-gray-500">
                                             <span class="text-xs leading-none text-white ">{{ event?.employee?.name_prefix || 'WC' }}</span>
                                           </span>
                                        </div>
                                    </p>
                                    <p class="event-1">{{ event.name }} - {{ event?.booking_type }}</p>
                                    <p class="order-1">{{ event.location }}</p>
                                </a>
                            </li>
                        </ol>


                    </div>
                </div>
            </div>
            <div class="hidden w-1/2 max-w-md flex-none border-l border-gray-100 px-8 py-10 md:block">
                <div class="flex items-center text-center text-gray-900">
                    <button @click="goToPreviousMonth" type="button" class="-m-1.5 flex flex-none items-center justify-center p-1.5 text-gray-400 hover:text-gray-500">
                        <span class="sr-only">Previous month</span>
                        <ChevronLeftIcon class="h-5 w-5" aria-hidden="true" />
                    </button>
                    <div class="flex-auto text-sm font-semibold">{{ formatDate(days[10].date) }}</div>
                    <button @click="goToNextMonth" type="button" class="-m-1.5 flex flex-none items-center justify-center p-1.5 text-gray-400 hover:text-gray-500">
                        <span class="sr-only">Next month</span>
                        <ChevronRightIcon class="h-5 w-5" aria-hidden="true" />
                    </button>
                </div>
                <div class="mt-6 grid grid-cols-7 text-center text-xs leading-6 text-gray-500">
                    <div>M</div>
                    <div>T</div>
                    <div>W</div>
                    <div>T</div>
                    <div>F</div>
                    <div>S</div>
                    <div>S</div>
                </div>
                <div class="isolate mt-2 grid grid-cols-7 gap-px rounded-lg bg-gray-200 text-sm shadow ring-1 ring-gray-200">
                    <button v-for="(day, dayIdx) in days" :key="day.date" type="button" :class="['py-1.5 hover:bg-gray-100 focus:z-10', day.isCurrentMonth ? 'bg-white' : 'bg-gray-50', (day.isSelected || day.isToday) && 'font-semibold', day.isSelected && 'text-white', !day.isSelected && day.isCurrentMonth && !day.isToday && 'text-gray-900', !day.isSelected && !day.isCurrentMonth && !day.isToday && 'text-gray-400', day.isToday && !day.isSelected && 'text-indigo-600', dayIdx === 0 && 'rounded-tl-lg', dayIdx === 6 && 'rounded-tr-lg', dayIdx === days.length - 7 && 'rounded-bl-lg', dayIdx === days.length - 1 && 'rounded-br-lg']">
                        <time @click.stop="changeToDayView(day.date)" :datetime="day.date" :class="['mx-auto flex h-7 w-7 items-center justify-center rounded-full', day.isToday && 'bg-indigo-600 text-white', formatDateToISO(currentDate) ===day.date  && 'bg-gray-900 text-white']">{{ day.date.split('-').pop().replace(/^0/, '') }}</time>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted , watch} from 'vue'
import { ChevronLeftIcon, ChevronRightIcon } from '@heroicons/vue/20/solid'

const props = defineProps(['dailyEvents','days','currentDate'])

const emits = defineEmits(['showEventModal','changeToDayView','goToPreviousMonth','goToNextMonth'])
function showEvent(id){
    emits('showEventModal', id);
}
function goToPreviousMonth(){
    emits('goToPreviousMonth');
}
function goToNextMonth(){
    emits('goToNextMonth');
}
function formatDate(dateString) {
    const date = new Date(dateString);
    const options = { year: 'numeric', month: 'long' };
    return date.toLocaleDateString('en-US', options);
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
const sameTimeCount= ref([])
function changeToDayView(date){
    emits('changeToDayView', date)
}
watch(() => props.dailyEvents, (newVal) => {
    calculateCountByGridRowSpan(newVal)
})
onMounted(()=>{
    calculateCountByGridRowSpan(props.dailyEvents)
})
function calculateCountByGridRowSpan(events) {
    const timeGroups = {};
    events.forEach(item => {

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

function formatDateToISO(date) {
    const dateObject = new Date(date);
    const year = dateObject.getFullYear();
    const month = String(dateObject.getMonth() + 1).padStart(2, '0');
    const day = String(dateObject.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

</script>
