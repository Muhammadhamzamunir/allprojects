
<template>
    <TransitionRoot as="template" :show="show">
        <Dialog class="relative z-30" @close="close">
            <div class="fixed inset-0" />
            <div class="fixed inset-0 overflow-hidden">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                        <TransitionChild as="template"
                                         enter="transform transition ease-in-out duration-500 sm:duration-700"
                                         enter-from="translate-x-full" enter-to="translate-x-0"
                                         leave="transform transition ease-in-out duration-500 sm:duration-700"
                                         leave-from="translate-x-0" leave-to="translate-x-full">
                            <DialogPanel class="pointer-events-auto w-screen max-w-md bg-white flex flex-col h-full shadow-xl">

                                <div class="bg-gray-50 px-4 py-6 sm:px-6 flex-shrink-0">
                                    <div class="flex items-start justify-between space-x-3">
                                        <div class="space-y-1">
                                            <DialogTitle
                                                class="text-base font-semibold leading-6 text-gray-900">{{selectedEmployee?.full_name}} {{ new Date(selectedDate).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric'  }) }}
                                            </DialogTitle>
                                            <p class="text-sm text-gray-500">Enter details to add  employee schedule.</p>
                                        </div>
                                        <div class="flex h-7 items-center">
                                            <button type="button"
                                                    class="relative text-gray-400 hover:text-gray-500"
                                                    @click="close">
                                                <span class="absolute -inset-2.5" />
                                                <span class="sr-only">Close panel</span>
                                                <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex-grow p-6 gap-y-6 flex flex-col">
                                    <fieldset>
                                        <div class=" space-y-6 sm:flex sm:items-center sm:space-x-10 sm:space-y-0">
                                            <div v-for="(tab, tabIdx) in tabs" :key="tab.name" class="flex items-center">
                                                <input
                                                    v-model="activeTab"
                                                    :id="tab.name"
                                                    type="radio"
                                                    :value="tabIdx"
                                                    class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                                />
                                                <label :for="tab.name" class="ml-3 block text-sm/6 font-medium text-gray-900">
                                                    {{ tab.name }}
                                                </label>
                                                <span
                                                    v-if="activeTab === tabIdx"
                                                    class="absolute inset-x-0 bottom-0 h-0.5 bg-indigo-500"
                                                ></span>
                                            </div>
                                        </div>
                                    </fieldset>
                                    <div v-if="activeTab === 0" class="px-0">
                                        <label for="leave_type" class="block text-sm font-medium leading-6 text-gray-900">Start & End Time</label>
                                        <div v-for="(slot, index) in workingHours" :key="index" class="mt-2.5 flex  space-x-2 items-center ">
                                            <VueDatePicker class=""   v-model="slot.range" time-picker :is-24="false" :teleport="true" range >
                                                <template #input-icon>
                                                    <ClockIcon class="h-5 w-5 ml-2 text-gray-500" />
                                                </template>
                                            </VueDatePicker>
                                            <button v-if="workingHours.length > 1" @click="removeSlot(index)" class="">
                                                <TrashIcon class="w-5 h-5 text-gray-500" />
                                            </button>
                                        </div>
                                        <button class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500 mt-2" @click="addSlot">+ Add Working Hours</button>
                                        <div class="mt-6">
                                            <label for="lead_comment" class="block text-sm font-medium leading-6 text-gray-900">Until Date</label>
                                            <div  class= "">
                                                <VueDatePicker class="mt-2.5" time-picker-inline :enable-time-picker="false"  :disabled-dates="disabledDates"  v-model="autofillEndDate" :teleport="true" placeholder="" />
                                                <p v-if="validation_errors.till_date" v-for="error in validation_errors.till_date" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div v-if="activeTab === 1" class="">
                                        <div class="">
                                            <label for="leave_type" class="block text-sm font-medium leading-6 text-gray-900">Type</label>
                                            <div class="mt-2.5 gap-x-4 flex flex-wrap gap-y-3">
                                                <div v-for="leaveType in leaveTypes" :key="leaveType.id" class="flex items-center ">
                                                    <input v-model="leave_type" :id="leaveType.id" :checked="leave_type?.id === leaveType?.id" name="leave_type" type="radio" :value="leaveType" class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-500" />
                                                    <label :for="leaveType.id" class="ml-3 block text-sm font-medium text-gray-700">
                                                        {{ leaveType.label }}
                                                    </label>
                                                    <span v-if="leaveType.icon" class="ml-1.5 text-gray-500">
                                                <component :is="leaveType.icon" class="h-5 w-5" :class="leaveType.iconColor" aria-hidden="true" />
                                            </span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="block mt-6">
                                            <label for="lead_comment" class="block text-sm font-medium leading-6 text-gray-900">Reason</label>
                                            <div class="mt-2.5">
                                                <textarea v-model="nonWorkingReason" name="reason" rows="3" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                            </div>
                                            <div class="mt-6">
                                                <div class="">
                                                    <label for="lead_comment" class="block text-sm font-medium leading-6 text-gray-900">Until Date</label>
                                                    <VueDatePicker class="mt-2.5" time-picker-inline :enable-time-picker="false" :disabled-dates="disabledDates"  v-model="nonWorkingTillDate" :teleport="true" placeholder="" />
                                                    <p v-if="validation_errors?.till_date" v-for="error in validation_errors.till_date" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <!-- Action Buttons (Fixed at bottom) -->
                                <div class="flex-shrink-0 border-t flex justify-between items-center border-gray-200 px-4 py-5 sm:px-6">
                                    <div>
                                        <button type="button" v-if="scheduleId" @click="deleteSchedule" class="rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm ring-1 ring-inset ring-red-300 hover:bg-red-500">Delete</button>
                                    </div>
                                    <div class="flex justify-end space-x-3">
                                        <button type="button" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto" @click="close">
                                            Cancel
                                        </button>
                                        <button v-show="saveButtonRef" type="button" class="inline-flex w-full justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 sm:ml-3 sm:w-auto" @click="saveSchedule">
                                            Save
                                        </button>
                                    </div>
                                </div>
                            </DialogPanel>
                        </TransitionChild>
                    </div>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>
<script setup>
import {ref, onMounted, watch, computed, inject} from "vue";
import {Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot} from "@headlessui/vue";
import VueDatePicker from "@vuepic/vue-datepicker";
import { XMarkIcon, TrashIcon, ClockIcon, BriefcaseIcon, SunIcon } from "@heroicons/vue/24/outline/index.js";
const props = defineProps(["show", 'selectedDate', 'selectedEmployee','selectedSchedule']);
const emit = defineEmits(["close", 'scheduleCreated']);
import store from '../../../../store/index.js';

const validation_errors = ref({});
const disabledDates = computed(() => {
    const selectedDateObject = new Date(props.selectedDate);
    const disabledDatesArray = [];
    let currentDate = new Date(selectedDateObject);
    currentDate.setDate(currentDate.getDate() );
    const date = new Date();
    while (currentDate >= new Date(date.getFullYear(), date.getMonth()-1, 1)) {
        disabledDatesArray.push(currentDate.toISOString().split('T')[0]);
        currentDate.setDate(currentDate.getDate() - 1);
    }
    return disabledDatesArray;
});

const close = () => {
    activeTab.value = 0
    autofillScheduleNonWorking.value = false
    autofillSchedule.value = false
    nonWorkingTillDate.value= null
    nonWorkingReason.value = null
    autofillEndDate.value = null
    workingHours.value = [{ id: null, start_time: null, end_time: null }]
    leave_type.value = leaveTypes[0];
    scheduleId.value = null;
    emit("close");
};

const tabs = [
    { name: "Working Day", current: true },
    { name: "Non-Working Day", current: false },
];

const activeTab = ref(0);
const leaveTypes = [
    { id: "sick_leave", label: "Sick Leave", iconColor: 'text-red-500', icon: BriefcaseIcon },
    { id: "vacation", label: "Vacation", iconColor: 'text-yellow-500', icon: SunIcon },
    { id: "day_off", label: "Day Off", iconColor: 'text-blue-500', icon: ClockIcon },
    // { id: "regular", label: "Regular", iconColor: 'text-gray-300', icon: CloudIcon },
];
const workingHours = ref([{ id: null, start_time: null, end_time: null, range: null }]);
const addSlot = () => workingHours.value.push({ id: null, start_time: null, end_time: null });
const removeSlot = (index) => workingHours.value.splice(index, 1);
const nonWorkingTillDate = ref(null);
const leave_type = ref(null);
const autofillSchedule = ref(false);
const autofillScheduleNonWorking = ref(false);
const autofillEndDate = ref(null);
const nonWorkingReason = ref("");
onMounted(()=>{
    leave_type.value = leaveTypes[0]
})
watch(() => workingHours.value,  (newWorkingHours) => {
        newWorkingHours.forEach((slot, index) => {
            if (slot.range && slot.range.length === 2) {
                workingHours.value[index].start_time = slot.range[0] || null;
                workingHours.value[index].end_time = slot.range[1] || null;
            }
        });
    },
    { deep: true }
);
function calculateTotalWorkingHours() {
    let totalHours = 0;
    workingHours.value.forEach(slot => {
        const startMinutes = slot.start_time?.hours * 60 + slot.start_time?.minutes + slot.start_time?.seconds / 60;
        const endMinutes = slot.end_time?.hours * 60 + slot.end_time?.minutes + slot.end_time?.seconds / 60;
        if (endMinutes > startMinutes) {
            const diffInMinutes = endMinutes - startMinutes;
            const diffInHours = diffInMinutes / 60;
            totalHours += diffInHours;
        }
    });
    return totalHours.toFixed(2);
}
const scheduleId = ref(null);
watch(() => props.selectedSchedule, (newVal) => {
    if (!newVal || !newVal.schedules?.length) return;
    const schedule = newVal.schedules[0];
    if (schedule.is_working_day) {
        workingHours.value = schedule.shifts;
        scheduleId.value = schedule.id;
        activeTab.value = 0;
    } else {
        leave_type.value = leaveTypes.find(type => type.id === schedule.leave_type);
        nonWorkingReason.value = schedule.reason;
        scheduleId.value = schedule.id;
        activeTab.value = 1;
    }
});

const saveSchedule = () => {
    const data = {};
    if (activeTab.value === 0) {
        data.id = scheduleId.value;
        data.is_working_day = true;
        data.employee_id = props.selectedEmployee?.id;
        data.shifts = workingHours.value;
        data.date = props.selectedDate;
        data.till_date = autofillEndDate.value ? new Date(new Date(autofillEndDate.value).setHours(0, 0, 0, 0)).toISOString() : null;
        data.total_hours = calculateTotalWorkingHours();
    } else {
        data.id = scheduleId.value;
        data.is_working_day = false;
        data.employee_id = props.selectedEmployee?.id;
        data.date = props.selectedDate;
        data.leave_type = leave_type.value.id;
        data.reason = nonWorkingReason.value;
        data.till_date = nonWorkingTillDate.value ? new Date(new Date(nonWorkingTillDate.value).setHours(0, 0, 0, 0)).toISOString() : null;
    }

    store.dispatch('userSchedule/createUserSchedule', data)
        .then(({ data }) => {
            store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
            close();
        }).catch(error => {
        if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
            console.log(error.response.data.errors);
            let errors = error.response.data.errors;
            validation_errors.value = { ...JSON.parse(JSON.stringify(errors)) };
        } else {
            console.error('Error:', error.message || 'Unknown error');
        }
        store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
    });
};
const checkPermission = inject('checkPermission')
const saveButtonRef = ref();

watch(()=>props.show,  (newVal)=>{
    const hasCreatePermission = checkPermission('create-employee-schedules');
    const hasEditPermission = checkPermission('edit-employee-schedules');
    if (newVal) {
        const hasSchedules = props.selectedSchedule?.schedules;
        if (hasCreatePermission && hasEditPermission) {
            saveButtonRef.value = true;
        }
        else if (hasCreatePermission && !hasSchedules  ) {
            saveButtonRef.value = true;
        }
        else if (hasEditPermission && hasSchedules.length) {
            saveButtonRef.value = true;
        }
        else {
            saveButtonRef.value = false;
        }
    }

})
const deleteSchedule = async () => {
    store.dispatch('userSchedule/deleteSchedule', scheduleId.value)
        .then(({ data }) => {
            store.dispatch('notification/showSuccessNotification', { message: 'Deleted Successfully' }, { root: true });
            close();
        }).catch(error => {
        if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
            let errors = error.response.data.errors;
            validation_errors.value = { ...JSON.parse(JSON.stringify(errors)) };
        } else {
            console.error('Error:', error.message || 'Unknown error');
        }
        store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
    });
};
</script>
