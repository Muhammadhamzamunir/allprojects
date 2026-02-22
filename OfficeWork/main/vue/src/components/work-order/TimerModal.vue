<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-50" @close="close">
            <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0" enter-to="opacity-100" leave="ease-in duration-200" leave-from="opacity-100" leave-to="opacity-0">
                <div class="fixed inset-0 hidden bg-gray-500 bg-opacity-75 transition-opacity md:block" />
            </TransitionChild>

            <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                <div class="flex min-h-full items-stretch justify-center text-center md:items-center md:px-2 lg:px-4">
                    <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0 translate-y-4 md:translate-y-0 md:scale-95" enter-to="opacity-100 translate-y-0 md:scale-100" leave="ease-in duration-200" leave-from="opacity-100 translate-y-0 md:scale-100" leave-to="opacity-0 translate-y-4 md:translate-y-0 md:scale-95">
                        <DialogPanel class="flex w-full transform text-left text-base transition md:my-8 md:max-w-3xl  md:px-4 ">
                            <div class="relative min-h-[550px] rounded-lg flex   overflow-hidden bg-white w-full px-4 pb-8 pt-14 shadow-2xl sm:px-6 sm:pt-8 md:p-6 lg:p-8">
                                <button type="button" class="absolute right-4 top-4 text-gray-400 hover:text-gray-500 sm:right-6 sm:top-8 md:right-6 md:top-6 lg:right-8 lg:top-8" @click="close">
                                    <span class="sr-only">Close</span>
                                    <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                </button>

                                <div class="w-full flex flex-col">
                                    <div class="grid grid-cols-2 gap-x-8 sm:grid-cols-12 mt-10 w-full">
                                        <div class="sm:col-span-6">
                                            <div class="flex align-center">
                                                <CalendarDaysIcon class="h-6 w-5 mr-2 text-gray-400" aria-hidden="true" />
                                                <label for="time" class="block text-sm font-medium leading-6 text-gray-900">Start Time</label>
                                            </div>
                                            <div class="mt-2">
                                                <VueDatePicker time-picker-inline  v-model="startTime" :is-24="false" placeholder="Start Time"></VueDatePicker>
                                                <span v-if="validation_errors?.start_time" v-for="error in validation_errors?.start_time" class="text-red-500 text-sm">{{ error }}</span>
                                            </div>
                                        </div>
                                        <div class="sm:col-span-6">
                                            <div class="flex align-center">
                                                <CalendarDaysIcon class="h-6 w-5 mr-2 text-gray-400" aria-hidden="true" />
                                                <label for="time" class="block text-sm font-medium leading-6 text-gray-900">End Time</label>
                                            </div>
                                            <div class="mt-2">
                                                <VueDatePicker time-picker-inline  v-model="endTime" :is-24="false" placeholder="End Time"></VueDatePicker>
                                                <span v-if="validation_errors?.end_time" v-for="error in validation_errors?.end_time" class="text-red-500 text-sm">{{ error }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-6 flex-auto items-end flex justify-end space-x-3">
                                        <button type="button"
                                                class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                @click="close">Cancel</button>
                                        <div>
                                            <button type="submit" @click="save"
                                                    class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

<script setup>
import { computed, ref, watch, nextTick } from 'vue'
import { Dialog, DialogPanel, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import store from "../../store/index.js"
import VueDatePicker from "@vuepic/vue-datepicker"
import { CalendarDaysIcon } from "@heroicons/vue/20/solid"
const isFaultItemHydrating = computed({
  get: () => store.state.workOrderDetail.isFaultItemHydrating,
  set: (val) => store.commit('workOrderDetail/setFaultItemHydrating', val),
});
const activeId = computed({
    get: () => store.state.workOrderDetail?.active_item_id || null,
    set: (val) => store.commit('workOrderDetail/setActiveItemId', val),
})
const props = defineProps(['open', 'time', 'faultItem'])
const emit = defineEmits(['close'])

const startTime = ref(null)
const endTime = ref(null)
const validation_errors = ref({})

const close = () => {
  emit('close')
  startTime.value = null
  endTime.value = null
  validation_errors.value = {}
}

watch(() => props.time, (newVal) => {
  if (newVal) {
    startTime.value = newVal.start_time ? new Date(newVal.start_time) : null
    endTime.value = newVal.end_time ? new Date(newVal.end_time) : null
  }
}, { immediate: true })


function save() {
  validation_errors.value = {}

  if (!startTime.value || !endTime.value) {
    validation_errors.value = { start_time: ['Start Time is required'], end_time: ['End Time is required'] }
    return
  }

  if (startTime.value > endTime.value) {
    validation_errors.value = { start_time: ['Start Time cannot be greater than End Time'], end_time: ['End Time cannot be less than Start Time'] }
    return
  }

  
  const currentDuration = Math.floor((endTime.value - startTime.value) / 1000)
  const updatedMainTimer = calculateMainTimer(currentDuration)
  
  const payload = {
    ...props.time,
    fault_item_id: props.faultItem.id,
    start_time: startTime.value.toISOString(),
    end_time: endTime.value.toISOString(),
    timer: currentDuration, 
    total_timer: updatedMainTimer, 
    user_id: props.time?.user ? props.time.user?.id : store.state.user.data?.id,
  }
  isFaultItemHydrating.value = true
  store.dispatch('fault_item/updateFaultItemTimers', payload)
    .then(() => {
        close()
        activeId.value = null
        nextTick(() => {
          activeId.value = payload.fault_item_id
        })
    })
    .catch((error) => {
      validation_errors.value = error.response?.data?.errors || {}
      store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true })
    }).finally(() => { setTimeout(()=>{
        isFaultItemHydrating.value = false
      }, 300)})
}


function calculateMainTimer(currentDuration) {
  const previousTotal = props.faultItem.timer?.timer || 0
  if (props.time?.id) {
    const originalDuration = props.time.timer || 0
    const diff = currentDuration - originalDuration
    const newTotal = previousTotal + diff
    return newTotal < 0 ? 0 : newTotal
  }

  return previousTotal + currentDuration
}
</script>

