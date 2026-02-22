<template>
  <div class="flex-none self-end flex items-center gap-1">
    <div class="flex border border-gray-200 bg-white rounded-lg p-1.5 px-2 gap-x-1 items-center justify-between">
      <div class="inline-flex gap-1 items-center rounded-md py-1 text-xs font-medium" :class="{
        'text-[#0e9f6e]': item?.timer?.timer_status === 'start',
        'text-gray-900': item?.timer?.timer_status === 'stop'
      }">
        <ClockIcon class="h-4 w-4 text-gray-400" aria-hidden="true" />
        <h4 class="text-[13px] min-w-[70px]">
          {{ timerStates.hours }}h : {{ timerStates.minutes }}m : {{ timerStates.sec }}s
        </h4>
      </div>

      <button v-if="item.timer?.timer_status === 'stop'"
        class="rounded-md bg-[#0e9f6e] p-1 text-white cursor-pointer disabled:cursor-not-allowed disabled:opacity-50"
        @click="handletimerStart" :disabled="!workorder.id">
        <PlayIcon class="h-4 w-4" aria-hidden="true" />
      </button>

      <button v-if="item.timer?.timer_status === 'start'" :disabled="!workorder.id"
        class="rounded-md bg-[#ff5a1f] p-1 text-white cursor-pointer disabled:cursor-not-allowed disabled:opacity-50"
        @click="handletimerPause">
        <PauseIcon class="h-4 w-4" aria-hidden="true" />
      </button>

      <Menu as="div" class="relative inline-block text-left ml-1">
        <div>
          <MenuButton
            class="flex cursor-pointer items-center rounded-full bg-gray-100 text-gray-400 hover:text-gray-600">
            <span class="sr-only">Open options</span>
            <EllipsisVerticalIcon class="h-5 w-5" aria-hidden="true" />
          </MenuButton>
        </div>

        <transition enter-active-class="transition ease-out duration-100"
          enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100"
          leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100"
          leave-to-class="transform opacity-0 scale-95">
          <MenuItems
            class="absolute -left-3 top-6 max-h-96 overflow-y-auto z-10 mt-2 min-w-64 max-w-64 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5">
            <div class="py-1">
              <div v-for="(timer, index) in item.timer?.timer_history?.sort((a, b) => b.id - a.id)" :key="timer.id" @click="openTimerModalFunc(timer)">
                <h3 v-if="index === 0 || item.timer.timer_history[index - 1].user?.id !== timer.user?.id"
                  class="block font-semibold bg-gray-50 border-y border-gray-200 px-4 py-2 w-full text-sm">
                  {{ timer?.user?.full_name }}
                </h3>
                <MenuItem v-slot="{ active }">
                <button
                  :disabled="store.state.user.data?.id !== timer?.user?.id || item.timer?.timer_status === 'start'"
                  class="text-left"
                  :class="[active ? 'bg-gray-100 text-gray-900 w-full ' : 'text-gray-700 w-full',
                    'block px-4 py-2 w-full text-sm',
                  item.timer?.timer_status === 'start' ? 'cursor-not-allowed opacity-50' : 'cursor-pointer']">
                  {{ formatHistory(timer) }}
                </button>
                </MenuItem>
              </div>

              <MenuItem v-slot="{ active }" @click="openTimerModalFunc(null)">
              <button :disabled="item.timer?.timer_status === 'start'" :class="[active ? 'bg-gray-100 text-gray-900 w-full' : 'text-gray-700 w-full',
              item.timer?.timer_history?.length > 0 ? 'text-left border-t border-gray-200' : 'text-left',
                'block px-4 py-2 w-full text-sm',
              item.timer?.timer_status === 'start' ? 'cursor-not-allowed opacity-50' : 'cursor-pointer']">
                Add Manually
              </button>
              </MenuItem>
            </div>
          </MenuItems>
        </transition>
      </Menu>
    </div>
  </div>
  <TimerModal :open="openTimerModal" :time="selectedTime" :faultItem="item" @close="closeTimerModal" />
</template>

<script setup>
import { ref, onMounted, onUnmounted, watch, computed } from 'vue'
import { Menu, MenuButton, MenuItem, MenuItems } from '@headlessui/vue'
import {
  PlayIcon,
  PauseIcon,
  ClockIcon,
  EllipsisVerticalIcon
} from '@heroicons/vue/20/solid'
import store from "../../../store"
import TimerModal from '../TimerModal.vue'
const props = defineProps({
  item: {
    type: Object,
    required: true
  }
})
const workorder = computed(() => store.state.workOrderDetail.data);
const timerStates = ref({ hours: 0, minutes: 0, sec: 0 })
let intervalId = null
const openTimerModal = ref(false);
const selectedTime = ref(null);
const formatDuration = (seconds) => {
  const h = Math.floor(seconds / 3600)
  const m = Math.floor((seconds % 3600) / 60)
  const s = Math.floor(seconds % 60)
  return `${h}h ${m}m ${s}s`
}

const formatDateTime = (dateStr) => {
  const d = new Date(dateStr)
  return d.toLocaleString()
}

const calculateTime = () => {
  let total = props.item.timer?.timer || 0

  if (props.item.timer?.timer_status === 'start') {
    const latest = props.item.timer?.timer_history?.find(h => !h.end_time)
    if (latest && latest.start_time) {
      const diff = (Date.now() - new Date(latest.start_time).getTime()) / 1000
      total += diff
    }
  }

  const hours = Math.floor(total / 3600)
  const minutes = Math.floor((total % 3600) / 60)
  const sec = Math.floor(total % 60)
  timerStates.value = { hours, minutes, sec }
}

const startInterval = () => {
  if (!intervalId) {
    intervalId = setInterval(() => calculateTime(), 1000)
  }
}

const stopInterval = () => {
  if (intervalId) {
    clearInterval(intervalId)
    intervalId = null
  }
}

const callTimerApi = async (action, extraData = {}) => {
  try {
    const res = await store.dispatch('fault_item/faultItemTimers', {
      id: props.item.id,
      data: { action, ...extraData }
    })
    if (res.data) {
      props.item.timer = res.data.data.timer
      calculateTime()
      if (props.item.timer?.timer_status === 'start') startInterval()
      else stopInterval()
    }
  } catch (e) {
    store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true })
  }
}

const handletimerStart = () => callTimerApi('start')
const handletimerPause = () => callTimerApi('stop')

onMounted(() => {
  calculateTime()
  if (props.item.timer?.timer_status === 'start') startInterval()
})

onUnmounted(() => {
  stopInterval()
})

watch(() => props.item.timer?.timer_status, (newVal) => {
  if (newVal === 'start') startInterval()
  else stopInterval()
})

const formatHistory = (entry) => {
  if (!entry.end_time) {
    const diff = (Date.now() - new Date(entry.start_time).getTime()) / 1000
    return `${formatDateTime(entry.start_time)} - Running (${formatDuration((entry.timer || 0) + diff)})`
  }
  return `${formatDateTime(entry.start_time)} - ${formatDateTime(entry.end_time)} (${formatDuration(entry.timer)})`
}

const openTimerModalFunc = (time) => {
  openTimerModal.value = true
  selectedTime.value = time
}

const closeTimerModal = () => {
  openTimerModal.value = false
  selectedTime.value = null
}
</script>
