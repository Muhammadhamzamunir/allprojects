<template>
    <div class="shadow ring-1 ring-black ring-opacity-5 lg:flex lg:flex-auto lg:flex-col">
        <div class="grid grid-cols-7 gap-px border-b border-gray-300 bg-gray-200 text-center text-xs font-semibold leading-6 text-gray-700 lg:flex-none">
            <div class="bg-white py-2">M<span class="sr-only sm:not-sr-only">on</span></div>
            <div class="bg-white py-2">T<span class="sr-only sm:not-sr-only">ue</span></div>
            <div class="bg-white py-2">W<span class="sr-only sm:not-sr-only">ed</span></div>
            <div class="bg-white py-2">T<span class="sr-only sm:not-sr-only">hu</span></div>
            <div class="bg-white py-2">F<span class="sr-only sm:not-sr-only">ri</span></div>
            <div class="bg-white py-2">S<span class="sr-only sm:not-sr-only">at</span></div>
            <div class="bg-white py-2">S<span class="sr-only sm:not-sr-only">un</span></div>
        </div>
        <div class="flex bg-gray-200 text-xs leading-6 text-gray-700 lg:flex-auto border-b border-gray-200 ">
            <div class="hidden w-full lg:grid lg:grid-cols-7 lg:grid-rows-5 lg:gap-px max-h-[800px]">
                <div @click="openEventModal(day.date)" v-for="day in days" :key="day.date" :class="[day.isCurrentMonth ? 'bg-white' : 'bg-gray-50 text-gray-500', 'relative cursor-pointer px-3 py-2']" style="min-height: 100px">
                    <time @click.stop="changeToDayView(day.date)" :datetime="day.date" :class="day.isToday ? 'flex h-6 w-6 items-center justify-center rounded-full bg-indigo-600 font-semibold text-white' : undefined">{{ day.date.split('-').pop().replace(/^0/, '') }}</time>
                    <ol v-if="day.events.length > 0" class="mt-2">
                        <li v-for="event in day.events.slice(0, 2)" :key="event.id" class="rounded-lg px-1" :style="{backgroundColor: event?.status?.status_group?.color }">
                            <a @click.stop="showEvent(event.id)" class="group flex justify-between items-center">
                                <span class="flex items-center text-white">
                                    <p class="flex-auto truncate font-medium">
                                        {{ (event.name) }}
                                    </p>
                                    <time :datetime="event.datetime" class="ml-3 hidden flex-none xl:block">{{ event.time }}</time>
                                </span>
                                <div class="text-sm" v-if="event?.employee">
                                    <img v-tooltip="event?.employee?.full_name" v-if="event?.employee?.image " :src="event?.employee?.image?.content " alt="" class="inline-flex object-cover h-5 w-5 items-center justify-center rounded-full bg-gray-500">
                                    <span v-tooltip="event?.employee?.full_name" v-else-if="event?.employee?.name_prefix || event?.employee?.full_name" class="inline-flex h-5 w-5 p-1 items-center justify-center rounded-full bg-gray-500">
                                             <span class="text-xs leading-none text-white ">{{ event?.employee?.name_prefix || 'WC' }}</span>
                                           </span>
                                </div>
                           </a>
                        </li>
                        <li @click.stop="changeToDayView(day.date)" v-if="day.events.length > 2" class="text-gray-500">+ {{ day.events.length - 2 }} more</li>
                    </ol>
                </div>
            </div>
            <div class="isolate grid w-full grid-cols-7 grid-rows-6 gap-px lg:hidden">
                <button v-for="day in days" :key="day.date" type="button" :class="[day.isCurrentMonth ? 'bg-white' : 'bg-gray-50', (day.isSelected || day.isToday) && 'font-semibold', day.isSelected && 'text-white', !day.isSelected && day.isToday && 'text-indigo-600', !day.isSelected && day.isCurrentMonth && !day.isToday && 'text-gray-900', !day.isSelected && !day.isCurrentMonth && !day.isToday && 'text-gray-500', 'flex h-14 flex-col px-3 py-2 hover:bg-gray-100 focus:z-10']">
                    <time :datetime="day.date" :class="[day.isSelected && 'flex h-6 w-6 items-center justify-center rounded-full', day.isSelected && day.isToday && 'bg-indigo-600', day.isSelected && !day.isToday && 'bg-gray-900', 'ml-auto']">{{ day.date.split('-').pop().replace(/^0/, '') }}</time>
                    <span class="sr-only">{{ day.events.length }} events</span>
                    <span v-if="day.events.length > 0" class="-mx-0.5 mt-auto flex flex-wrap-reverse">
                        <span v-for="event in day.events" :key="event.id" class="mx-0.5 mb-1 h-1.5 w-1.5 rounded-full bg-gray-400" />
                    </span>
                </button>
            </div>
        </div>
    </div>
    <div v-if="selectedDay?.events.length > 0" class="px-4 py-10 sm:px-6 lg:hidden">
        <ol class="divide-y divide-gray-100 overflow-hidden rounded-lg bg-white text-sm shadow ring-1 ring-black ring-opacity-5">
            <li v-for="event in selectedDay.events" :key="event.id" class="group flex p-4 pr-6">
                <div class="flex-auto">
                    <span class="flex items-center">
                          <p class="font-semibold text-gray-900">{{ event.name }}</p>
                        <time :datetime="event.datetime" class="mt-2 flex items-center text-gray-700">
                            <ClockIcon class="mr-2 h-5 w-5 text-gray-400" aria-hidden="true" />
                            {{ event.time }}
                        </time>
                    </span>

                </div>
                <a @click="showEvent(event.id)" class="ml-6 flex-none self-center rounded-md bg-white px-3 py-2 font-semibold text-gray-900 opacity-0 shadow-sm ring-1 ring-inset ring-gray-300 hover:ring-gray-400 focus:opacity-100 group-hover:opacity-100"
                >Edit<span class="sr-only">, {{ event.name }}</span></a
                >
            </li>
        </ol>
    </div>

    <CreateEventComponent :show="showEventModal" :selectedDate="selectedDate" @close="closeEventModal" ></CreateEventComponent>
</template>

<script setup>
import {ClockIcon} from "@heroicons/vue/20/solid/index.js";
import {ref} from "vue";
import CreateEventComponent from "./CreateEventComponent.vue";
const props = defineProps(['days'])

const emits = defineEmits(['showEventModal','changeToDayView'])
function showEvent(id){
    emits('showEventModal', id);

}
const showEventModal = ref(false)
function  closeEventModal(){
    showEventModal.value = false
    selectedDate.value = null

}
const selectedDate = ref(null)
function openEventModal(date){
    const formatedDate = new Date(date).toISOString();
    selectedDate.value = formatedDate
    showEventModal.value = true
}
const selectedDay = props.days.find((day) => day.isSelected)

function changeToDayView(date){
    emits('changeToDayView', date)
}
</script>
