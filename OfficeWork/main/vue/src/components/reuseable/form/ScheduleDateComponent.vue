<template>
    <Listbox as="div" v-model="temporary_schedule_date" class="flex-shrink-0">
        <div class="relative">
            <!-- Button -->
            <ListboxButton ref="schedule_date_button_ref"
                class="relative inline-flex items-center whitespace-nowrap rounded-lg bg-gray-50 px-2 py-2 text-sm font-medium text-gray-500 hover:bg-gray-100 sm:px-3">
                <CalendarDaysIcon
                    :class="[activeItem?.schedule_date === null ? 'text-gray-300' : 'text-gray-300', 'h-5 w-5 flex-shrink-0 sm:-ml-1']"
                    aria-hidden="true" />
                <span :class="[activeItem?.schedule_date === null ? '' : '', 'hidden truncate sm:ml-2 sm:block']">
                    {{ activeItem?.schedule_date
                        ? $timeFormat(activeItem?.schedule_date) + ' | ' + activeItem.duration
                        : 'Schedule Date & Duration'
                    }}
                </span>
            </ListboxButton>

            <!-- Dropdown -->
            <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100"
                leave-to-class="opacity-0">
                <ListboxOptions
                    class="absolute right-0 z-10 mt-1 overflow-auto rounded-lg bg-white py-3 text-base shadow ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                    <ListboxOption as="template" v-slot="{ active }" class="cursor-pointer">
                        <li
                            :class="[active ? 'bg-white' : 'bg-white', 'relative cursor-default select-none px-3 py-2']">
                            <VueDatePicker @internal-model-change="handleInternal" :disable-time-range-validation="true"
                                :auto-apply="false" @update:model-value="schedule_date_button_ref.$el.click()" range
                                v-model="temporary_schedule_date" time-picker-inline inline placeholder="Schedule Date">
                                <template #action-extra="{ modelValue }">
                                    <button v-if="activeItem?.schedule_date" type="button"
                                        class="dp__action_button mt-2 text-red-600" @click="clear">
                                        Clear
                                    </button>
                                </template>
                            </VueDatePicker>
                        </li>
                    </ListboxOption>
                </ListboxOptions>
            </transition>
        </div>
    </Listbox>
</template>

<script setup>
import { ref, watch } from 'vue';
import { CalendarDaysIcon } from '@heroicons/vue/20/solid';
import { Listbox, ListboxButton, ListboxOption, ListboxOptions } from '@headlessui/vue';
import VueDatePicker from '@vuepic/vue-datepicker';

const schedule_date_button_ref = ref(null);
const temporary_schedule_date = ref(null);

const props = defineProps(['activeItem']);
const emit = defineEmits(['update:schedule_date', 'update:duration']);

function handleInternal(date) {
    if (!Array.isArray(date) || date.length === 0) return;
    if (date && Array.isArray(date) && date[0] && !date[1]) {
        const start = new Date(date[0]);
        const end = new Date(start.getTime() + 30 * 60000); 
        date[0] = start;
        date[1] = end;
    }
}

watch(temporary_schedule_date, (newVal) => {
    if (newVal) {
        const start = new Date(newVal[0]);
        const end = new Date(newVal[1]);

        const diffMs = end - start;
        const diffMins = Math.floor(diffMs / 60000);
        const hours = Math.floor(diffMins / 60);
        const minutes = diffMins % 60;

        const formattedStart = formatToBackend(start);
        let durationString = '';
       
        durationString += `${hours}h `;
        durationString += `${minutes}m`;
        emit('update:schedule_date', formattedStart);
        emit('update:duration', durationString.trim());
    } else {
        emit('update:schedule_date', null);
        emit('update:duration', null);
    }
});


watch(() => props.activeItem, (newVal) => {
    if (newVal && (newVal.schedule_date || newVal.duration)) {
        const scheduleDate = new Date(newVal.schedule_date);
        const duration = parseDuration(newVal.duration);

        let endDate = new Date(scheduleDate);
        endDate.setHours(endDate.getHours() + duration.hours);
        endDate.setMinutes(endDate.getMinutes() + duration.minutes);

        temporary_schedule_date.value = [scheduleDate, endDate];
    }else{
        temporary_schedule_date.value = null;
    }
});


function formatToBackend(date) {
    if (!date) return null;
    const isoString = date.toISOString();
    return isoString.replace(/\.000Z$/, '.000000Z');
}


function parseDuration(durationString) {
    const hoursMatch = durationString?.match(/(\d+)h/);
    const minutesMatch = durationString?.match(/(\d+)m/);

    return {
        hours: hoursMatch ? parseInt(hoursMatch[1], 10) : 0,
        minutes: minutesMatch ? parseInt(minutesMatch[1], 10) : 0,
    };
}


function clear() {
    temporary_schedule_date.value = null;
    emit('update:schedule_date', null);
    emit('update:duration', null);
}
</script>
