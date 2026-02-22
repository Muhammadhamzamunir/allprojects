<template>
    <div class="flex-none self-end flex items-center gap-1  ">
        <div class="flex border border-gray-200 bg-white rounded-lg p-1.5 px-2 gap-x-1 items-center justify-between">
            <div class="inline-flex gap-1 items-center rounded-md  py-1 text-xs font-medium"
                 :class="{
                    ' text-[#0e9f6e]': workorder?.timer_status === 'working',
                    'text-gray-900' : workorder?.timer_status === 'idle'
                }">
                <ClockIcon class="h-4 w-4 text-gray-400" aria-hidden="true" />
                <h4 class="text-[13px] min-w-[70px] "> {{ timerStates?.hours }}h : {{ timerStates?.minutes }}m : {{ timerStates?.sec }}s
                </h4>
                <div></div>
            </div>
            <span  v-if="workorder.timer_status === 'idle'" class=" rounded-md bg-[#0e9f6e] p-1 text-white "  :class="[!workorder.id ? 'cursor-not-allowed opacity-50' : 'cursor-pointer', 'disabled:cursor-not-allowed', '']">
                <PlayIcon   class="h-4 w-4 " aria-hidden="true"
                          @click="handletimerStart" />
            </span>
            <span v-if="workorder.timer_status === 'working'"  :class="[!workorder.id ? 'cursor-not-allowed opacity-50' : 'cursor-pointer', 'disabled:cursor-not-allowed', '']" class=" rounded-md bg-[#ff5a1f] p-1 text-white ">
                 <PauseIcon   class="h-4 w-4"
                            aria-hidden="true" @click="handletimerPause" />
            </span>
            <Menu as="div" class="relative inline-block text-left ml-1" >
                <div>
                    <MenuButton :class="[!workorder.id ? 'cursor-not-allowed opacity-50' : 'cursor-pointer', '  ', '']"  class="flex items-center rounded-full bg-gray-100 text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-100">
                        <span class="sr-only">Open options</span>
                        <EllipsisVerticalIcon class="h-5 w-5" aria-hidden="true" />
                    </MenuButton>
                </div>

                <transition enter-active-class="transition ease-out duration-100 "
                            enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100"
                            leave-active-class="transition ease-in duration-75"
                            leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                    <MenuItems v-if="workorder.id"
                               class="absolute -left-3 top-6 max-h-96 overflow-y-auto z-10 mt-2 min-w-64 max-w-64 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                        <div class="py-1">
                            <div v-for="(timer, index) in workorder.work_order_timers.sort((a,b)=> b.id - a.id)">
                                <h3 class="block font-semibold bg-gray-50 border-y border-gray-200   px-4 py-2 w-full text-sm" v-if="index === 0 || workorder.work_order_timers[index - 1].user.id !== timer.user.id">
                                    {{ timer?.user?.full_name }}
                                </h3>
                                <MenuItem v-slot="{ active }" >
                                    <button :disabled="store.state.user.data?.id !== timer?.user?.id || workorder?.timer_status === 'working'"    class="text-left" @click="openTimerModalFunc(timer)"
                                            :class="[active ? 'bg-gray-100 text-gray-900 w-full ' : 'text-gray-700 w-full ', 'block  px-4 py-2 w-full text-sm',workorder?.timer_status === 'working' ? 'cursor-not-allowed opacity-50' : 'cursor-pointer', 'disabled:cursor-not-allowed',
                                            store.state.user.data?.id !== timer.user?.id ? 'cursor-not-allowed opacity-50 ' : 'cursor-pointer', 'disabled:cursor-not-allowed']">

                                        {{ formatTime(timer.start_time, timer.end_time, timer.hours_worked) }}
                                    </button>

                                </MenuItem>
                            </div>

                            <MenuItem v-slot="{ active }" @click="openTimerModalFunc(null)">
                                <button :disabled="workorder?.timer_status === 'working'"
                                    :class="[active ? 'bg-gray-100 text-gray-900 w-full' : 'text-gray-700 w-full',
                                         workorder.work_order_timers.length > 0 ? 'text-left border-t border-gray-200' : 'text-left',
                                         'block px-4 py-2 w-full text-sm',workorder?.timer_status === 'working' ? 'cursor-not-allowed opacity-50' : 'cursor-pointer', 'disabled:cursor-not-allowed']">
                                    Add Manually
                                </button>
                            </MenuItem>

                            <!--                            <MenuItem v-slot="{ active }">-->
                            <!--                                <button class="text-left" @click="resetTimer"-->
                            <!--                                        :class="[active ? 'bg-gray-100 text-gray-900 w-full ' : 'text-gray-700 w-full ', 'block  px-4 py-2 w-full text-sm']">-->
                            <!--                                    Clear-->
                            <!--                                </button>-->
                            <!--                            </MenuItem>-->

                        </div>
                    </MenuItems>
                </transition>
            </Menu>
        </div>

    </div>

    <TimerModal :open="openTimerModal" :time="selectedTime"  :workorder="workorder" @close="closeTimerModal" />
</template>


<script setup>
import {
    PlayIcon,
    PauseIcon,ClockIcon
} from '@heroicons/vue/20/solid';
import store from "../../store/index.js";
import {Menu, MenuButton, MenuItem, MenuItems} from '@headlessui/vue';
import {ref, onMounted, watch, onUnmounted, computed} from 'vue';
import TimerModal from "./TimerModal.vue";
import {EllipsisVerticalIcon} from '@heroicons/vue/20/solid'
// import workorder from "../../store/modules/workorder.js";

const props = defineProps(['workorder']);
const intervalId = ref(null);
const selectedTime = ref(null);
const openTimerModal = ref(false);

function closeTimerModal() {
    openTimerModal.value = false;
    selectedTime.value = null;
}

function openTimerModalFunc(time = null) {
    if (timerStates.value.status === 'working') {
        store.dispatch('notification/showErrorNotification', { message: 'Please stop the timer first' }, { root: true });
    }else{
        selectedTime.value = time;
        openTimerModal.value = true;
    }

}

function initialStates() {
    return {
        status: 'idle',
        startTime: null,
        hours: 0,
        minutes: 0,
        sec: 0,
        elapsedTime: 0
    }
}


const timerStates = ref(initialStates());
onMounted(() => {
    timerStates.value = initialStates()
})
watch(() => timerStates.value, (newVal, oldVal) => {
    if (newVal) {
        store.state.workorder.timerStates = newVal
    }
})
const timerInStore = computed(() => store.state.workorder.timerStates)
watch(timerInStore.value, () => (newVal, oldVal) => {
    if (newVal) {
        timerStates.value = newVal
    }
})

// watch(()=>store.state.workorder.data.timer, (newVal)=>{
//     console.log("timer status", newVal)
// })


const counter = ref(1);
watch(()=>store.state.workorder.data.timer, (newVal, preVal) => {
    if (store.state.workorder.data?.id) {
        let hours, minutes, seconds;
        let separatorNumbers = props.workorder?.timer?.split(':');
        let prevHours = parseInt(separatorNumbers[0], 10) || 0;
        let prevMinutes = parseInt(separatorNumbers[1], 10) || 0;
        let prevSeconds = parseInt(separatorNumbers[2], 10) || 0;
        if (props.workorder.timer_status === 'working' && props.workorder.leave_time != null) {
            let utcTimeString
            if (props.workorder.leave_time.endsWith('Z')) {
                let [datePart, timePart1] = props.workorder.leave_time.split('T');
                utcTimeString = datePart + ' ' + timePart1.replace('Z', '');
            } else {
                utcTimeString = props.workorder.leave_time;
            }

            let [datePart, timePart] = utcTimeString.split(' ');
            let [year, month, day] = datePart.split('-').map(Number);
            let [hour, minute, second] = timePart.split(':').map(Number);
            let leaveTimeUTC = new Date(Date.UTC(year, month - 1, day, hour, minute, second));
            let leaveTimeLocal = leaveTimeUTC
            let currentTime = new Date();

            let timeDifference = currentTime - leaveTimeLocal;
            hours = Math.floor(timeDifference / 3600000);
            minutes = Math.floor((timeDifference % 3600000) / 60000);
            seconds = Math.floor((timeDifference % 60000) / 1000)
            hours += prevHours;
            minutes += prevMinutes;
            seconds += prevSeconds;

            if (seconds >= 60) {
                minutes += Math.floor(seconds / 60);
                seconds = seconds % 60;
            }
            if (minutes >= 60) {
                hours += Math.floor(minutes / 60);
                minutes = minutes % 60;
            }

        }
        else
        {
            hours = prevHours;
            minutes = prevMinutes;
            seconds = prevSeconds;
        }
        timerStates.value.status = props.workorder.timer_status;
        timerStates.value.hours = hours;
        timerStates.value.minutes = minutes;
        timerStates.value.sec = seconds;
        timerStates.value.elapsedTime = (hours * 3600) + (minutes * 60) + seconds;
        timerStates.value.startTime = Date.now() - (timerStates.value.elapsedTime * 1000);
        if(timerStates.value.status === 'working'){
            startTimer();
        }
        // store.state.workorder.data.leave_time = null;

    }
});


const handleBeforeUnload = (event) => {
    if (intervalId.value) {
        clearInterval(intervalId.value);
    }
    event.preventDefault();
    event.returnValue = '';
};
onMounted(() => {
    window.addEventListener('beforeunload', handleBeforeUnload);
});
onUnmounted(() => {
    window.removeEventListener('beforeunload', handleBeforeUnload);
});
const pauseTimer = () => {
    if (intervalId.value) {
        clearInterval(intervalId.value);
        intervalId.value = null;
        store.state.workorder.data.leave_time = null;
    }
};
const updatedTime = ref(null);
const startTimer = () => {
    if (intervalId.value) {
        clearInterval(intervalId.value);
    }
    timerStates.value.startTime = Date.now() - (timerStates.value.elapsedTime * 1000);
    intervalId.value = setInterval(() => {
        const currentTime = Date.now();
        const elapsedTimeInSeconds = Math.floor((currentTime - timerStates.value.startTime) / 1000);
        timerStates.value.elapsedTime = elapsedTimeInSeconds;
        const hours = Math.floor(elapsedTimeInSeconds / 3600);
        const minutes = Math.floor((elapsedTimeInSeconds % 3600) / 60);
        const seconds = elapsedTimeInSeconds % 60;
        timerStates.value.hours = hours;
        timerStates.value.minutes = minutes;
        timerStates.value.sec = seconds;
        updatedTime.value = `${timerStates.value.hours}:${timerStates.value.minutes}:${timerStates.value.sec}`
    }, 1000);
};

const handletimerPause = () => {
    if (props.workorder.id) {
        store.dispatch('workorder/updateTimerStatusAndTimer',
            {status:'idle' , timer: updatedTime.value ? updatedTime.value : `${timerStates.value.hours}:${timerStates.value.minutes}:${timerStates.value.sec}`}
        ).then(()=>{
            pauseTimer();
            updateWorkOrder()
    })
}
};

const handletimerStart = () => {
    if (props.workorder.id) {
        updateWorkOrder('working').then(()=>{
            store.dispatch('workorder/updateTimerStatusAndTimer', {status:'working' , timer : `${timerStates.value.hours}:${timerStates.value.minutes}:${timerStates.value.sec}`}
            ).then(()=>{
                startTimer();
            })
        }).catch((error)=>{
            console.log(error)
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong ' }, { root: true });
        });

    }

};


onUnmounted(() => {
    if (intervalId.value) {
        clearInterval(intervalId.value);
    }
    if(timerStates.value.status === 'working'){
        store.dispatch('workorder/updateTimer', {
            id: store.state.workorder.data.id,
            timer: newTimer.value ?? '00:00:00',
            timer_status: props.workorder.timer_status ?? 'idle',
            leave_time: new Date().toISOString()
        }).then((res) => {

        }).catch((error) => {
            // store.dispatch('notification/showErrorNotification', { message: 'Something went wrong ' }, { root: true });
        })
    }
});


const newTimer = computed(() => {
    const {hours, minutes, sec} = timerStates.value;
    return `${hours}:${minutes}:${sec}`;
});


const updateWorkOrder = (status) => {
    return store.dispatch('workorder/updateTimer', {
        id: store.state.workorder.data.id,
        timer: newTimer.value ?? '00:00:00',
        timer_status: status ?? 'idle',
        leave_time: new Date().toISOString()
    }).then((res) => {
        return res;
    }).catch((error) => {
        console.error('Error updating work order:', error);
        throw error;
    });
};
function formatTime(start, end, hoursWorked) {
    const startDate = new Date(start);
    const endDate = end ? new Date(end) : null;

    const options = {
        year: 'numeric',
        month: 'numeric',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        hour12: true // 12-hour format
    };

    const startFormatted = startDate.toLocaleString('en-US', options);

    let endFormatted = '';
    if (endDate) {
        endFormatted = endDate.toLocaleString('en-US', options);
    }
    const isSameDay = endDate && startDate.toDateString() === endDate.toDateString();

    if (!endDate) {
        return `Running: ${startFormatted}`;
    }

    const displayString = isSameDay
        ? `${startFormatted.split(', ')[0]} ${startFormatted.split(', ')[1]} - ${endFormatted.split(', ')[1]}`
        : `${startFormatted.split(', ')[0]} ${startFormatted.split(', ')[1]} - ${endFormatted.split(', ')[0]} ${endFormatted.split(', ')[1]}`;

    const hoursWorkedDisplay = hoursWorked ? ` (${hoursWorked.split(':')[0] === '00' ? '0' : String(hoursWorked.split(':')[0]).padStart(2, '0')}h:${hoursWorked.split(':')[1] === '00' ? '0' : String(hoursWorked.split(':')[1]).padStart(2, '0')}m)` : '';

    return `${displayString}${hoursWorkedDisplay}`;
}


</script>



