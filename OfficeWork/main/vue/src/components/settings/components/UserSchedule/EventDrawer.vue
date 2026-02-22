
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
                            <DialogPanel class="pointer-events-auto w-screen max-w-2xl bg-white flex flex-col h-full shadow-xl">

                                <div class="bg-gray-50 px-4 py-6 sm:px-6 flex-shrink-0">
                                    <div class="flex items-start justify-between space-x-3">
                                        <div class="space-y-1">
                                            <DialogTitle
                                                class="text-base font-semibold leading-6 text-gray-900">Event {{ new Date(selectedDate).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric'  }) }}
                                            </DialogTitle>
                                            <p class="text-sm text-gray-500">Enter details to create an event.</p>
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

                                <div class="flex-grow p-6 flex flex-col">
                                    <div  class="">
                                        <div class="mt-2">
                                            <ValidatedInput type="text" name="title" label="Title "
                                                            placeholder="" v-model="model.title"
                                                            :isRequired="true" :client-validation-errors="v$.title.$errors"
                                                            :validation-errors="validation_errors?.title" />
                                        </div>

                                        <div class="block mt-6">
                                            <label for="lead_comment" class="block text-sm font-medium leading-6 text-gray-900">Description</label>
                                            <div class="mt-2.5">
                                                <textarea v-model="model.description" name="reason" rows="3" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                            </div>
                                           <div class="mt-6">
                                               <label for="lead_comment" class="block text-sm font-medium leading-6   text-gray-900">Time</label>
                                               <div  class="flex space-x-2 items-center mt-2.5">
                                                   <VueDatePicker  v-model="model.start_time" time-picker :is-24="false" :teleport="true" placeholder="Start Time">
                                                       <template #input-icon>
                                                           <ClockIcon class="h-5 w-5 ml-2 text-gray-500" />
                                                       </template>
                                                   </VueDatePicker>
                                                   <span class="border-b border-gray-300 h-1 w-5"></span>
                                                   <VueDatePicker  v-model="model.end_time" time-picker :is-24="false" :teleport="true" placeholder="End Time">
                                                       <template #input-icon>
                                                           <ClockIcon class="h-5 w-5 ml-2 text-gray-500" />
                                                       </template>
                                                   </VueDatePicker>
                                               </div>
                                           </div>
                                            <div class="mt-6">
                                                <div class="flex items-center">
                                                    <input type="checkbox" v-model="autofillEvent" class="mr-2 cursor-pointer rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                                    Autofill the Event
                                                </div>
                                                <div v-if="autofillEvent" class="mt-2  space-x-4">
                                                    <VueDatePicker  v-model="model.till_date" :disabled-dates="disabledDates" :teleport="true" placeholder="Until Date" />
                                                    <p v-if="validation_errors.till_date"  v-for="error in validation_errors.till_date" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <!-- Action Buttons (Fixed at bottom) -->
                                <div class="flex-shrink-0 flex justify-between border-t border-gray-200 px-4 py-5 sm:px-6">
                                   <div>
                                       <button type="button" v-if="model.id" @click="deleteEvent" class="rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm ring-1 ring-inset ring-red-300 hover:bg-red-500">Delete</button>
                                   </div>
                                    <div class="flex justify-end space-x-3">
                                        <button type="button" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto" @click="close">
                                            Cancel
                                        </button>
                                        <button type="button" class="inline-flex w-full justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 sm:ml-3 sm:w-auto" @click="saveEvent">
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
import {ref, watch, computed, reactive} from "vue";
import {Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot} from "@headlessui/vue";
import VueDatePicker from "@vuepic/vue-datepicker";
import { XMarkIcon, ClockIcon } from "@heroicons/vue/24/outline/index.js";
const props = defineProps(["show", 'selectedDate','selectedEvent']);
const emit = defineEmits(["close", 'eventDeleted']);
import store from '../../../../store/index.js';
import ValidatedInput from "../../../reuseable/form/inputs/ValidatedInput.vue";
import {useVuelidate} from "@vuelidate/core";
import {helpers, required} from "@vuelidate/validators";


const disabledDates = computed(() => {
    const selectedDateObject = new Date(props.selectedDate);
    const disabledDatesArray = [];
    let currentDate = new Date(selectedDateObject);
    currentDate.setDate(currentDate.getDate());
    const date = new Date();
    while (currentDate >= new Date(date.getFullYear(), date.getMonth()-1, 1)) {
        disabledDatesArray.push(currentDate.toISOString().split('T')[0]);
        currentDate.setDate(currentDate.getDate() - 1);
    }
    return disabledDatesArray;
});

const close = () => {
    emit("close");
    validation_errors.value = {};
    v$.value.$reset();
    Object.assign(model, initialStates());
};

function initialStates() {
    return {
        id: null,
        title: null,
        description: null,
        start_time: null,
        end_time: null,
        till_date: null,
        date: null,
    };
}
watch(()=>props.selectedDate,(newVal,oldVal)=>{
    model.date = newVal.toLocaleString()
})
watch(()=>props.selectedEvent,(newVal,oldVal)=>{
   Object.assign(model,newVal)
})
const model = reactive(initialStates());
const validation_errors = ref({});

const rules = computed(() => ({
    title: { required: helpers.withMessage('Title is required', required) },
}))
const v$ = useVuelidate(rules, model);




const workingHours = ref([{ id: null, start_time: null, end_time: null }]);
const addSlot = () => workingHours.value.push({ id: null, start_time: null, end_time: null });
const removeSlot = (index) => workingHours.value.splice(index, 1);

const autofillEvent = ref(false);






const saveEvent = async () => {
    const result = await v$.value.$validate();
    if(result){
        store.dispatch('events/createOrUpdateEvent', {...model, till_date: model?.till_date?.toLocaleString()})
            .then(({ data }) => {
                store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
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
    }

};
const deleteEvent = async () => {
        store.dispatch('events/deleteEvent', model.id)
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
