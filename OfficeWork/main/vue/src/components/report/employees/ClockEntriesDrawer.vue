<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30" @close="closeDrawer">
            <div class="fixed inset-0" />
            <div class="fixed inset-0 overflow-hidden">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                        <TransitionChild as="template"
                                         enter="transform transition ease-in-out duration-500 sm:duration-700"
                                         enter-from="translate-x-full" enter-to="translate-x-0"
                                         leave="transform transition ease-in-out duration-500 sm:duration-700"
                                         leave-from="translate-x-0" leave-to="translate-x-full">
                            <DialogPanel class="pointer-events-auto w-screen max-w-2xl">
                                <form @submit.prevent="saveDiscount"
                                      class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl">
                                    <div class="flex-1">
                                        <!-- Header -->
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle
                                                        class="text-base font-semibold leading-6 text-gray-900">Clock Entries
                                                    </DialogTitle>
                                                    <p class="text-sm text-gray-500">Add or update employee clock entries to track work hours and break hours accurately.  </p>
                                                </div>
                                                <div class="flex h-7 items-center">
                                                    <button type="button"
                                                            class="relative text-gray-400 hover:text-gray-500"
                                                            @click="closeDrawer">
                                                        <span class="absolute -inset-2.5" />
                                                        <span class="sr-only">Close panel</span>
                                                        <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class=" p-6">
                                            <div class="grid grid-cols-1 gap-6 border-gray-900/10 pb-4 md:grid-cols-2">
                                                <div class="sm:col-span-1 sm:col-start-1">
                                                    <label for="employee"
                                                           class="block text-sm font-medium leading-6 text-gray-900">Employee  <span  class="text-red-600 text-[15px]">*</span></label>
                                                    <div class="mt-2.5">
                                                        <Listbox class="pr-2 pb-2" as="div" v-model="model.user">
                                                            <div class="relative mt-2">
                                                                <ListboxButton
                                                                    class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                <span class="block truncate">{{
                                                                        (model.user?.full_name || 'none')
                                                                    }}</span>
                                                                    <span
                                                                        class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                                    <ChevronUpDownIcon class="h-5 w-5 text-gray-400"
                                                                                       aria-hidden="true" />
                                                                </span>
                                                                </ListboxButton>

                                                                <transition
                                                                    leave-active-class="transition ease-in duration-100"
                                                                    leave-from-class="opacity-100"
                                                                    leave-to-class="opacity-0">
                                                                    <ListboxOptions
                                                                        class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                        <ListboxOption as="template"
                                                                                       v-for="(employee, key) in employees" :key="key"
                                                                                       :value="employee" v-slot="{ active, selected }">
                                                                            <li
                                                                                :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                            <span
                                                                                :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{
                                                                                    (employee.full_name) }}</span>

                                                                                <span v-if="selected"
                                                                                      :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                                                <CheckIcon class="h-5 w-5"
                                                                                           aria-hidden="true" />
                                                                            </span>
                                                                            </li>
                                                                        </ListboxOption>
                                                                    </ListboxOptions>
                                                                </transition>
                                                            </div>
                                                        </Listbox>
                                                        <template v-if="v$.user.$errors">
                                                            <p v-for="error in v$.user.$errors" :key="error" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                                        </template>
                                                    </div>
                                                </div>
                                                <div class="sm:col-span-1"></div>
                                                <div class="sm:col-span-1">
                                                    <label for="lead_comment"
                                                           class="block text-sm font-medium leading-6 text-gray-900">Clock In <span  class="text-red-600 text-[15px]">*</span></label>
                                                    <div class="mt-2.5">
                                                        <VueDatePicker time-picker-inline  v-model="model.clock_in" :is-24="false"  placeholder=""></VueDatePicker>
                                                    </div>
                                                    <template v-if="validation_errors.clock_in">
                                                        <p v-for="error in validation_errors.clock_in" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                    </template>
                                                    <template v-if="v$.clock_in.$errors">
                                                        <p v-for="error in v$.clock_in.$errors" :key="error" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                                    </template>
                                                </div>
                                                <div class="sm:col-span-1">
                                                    <label for="lead_comment"
                                                           class="block text-sm font-medium leading-6 text-gray-900">Clock Out <span  class="text-red-600 text-[15px]">*</span></label>
                                                    <div class="mt-2.5">
                                                        <VueDatePicker time-picker-inline  v-model="model.clock_out" :is-24="false"   placeholder=""></VueDatePicker>
                                                    </div>
                                                    <template v-if="validation_errors.clock_out">
                                                        <p v-for="error in validation_errors.clock_out" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                    </template>
                                                    <template v-if="v$.clock_out.$errors">
                                                        <p v-for="error in v$.clock_out.$errors" :key="error" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Action buttons -->
                                    <div class="flex-shrink-0 border-t border-gray-200 px-4 py-5 sm:px-6">
                                        <div class="flex justify-end space-x-3">
                                            <button type="button"
                                                    class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                    @click="closeDrawer">Cancel</button>
                                            <button type="submit"
                                                    class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </DialogPanel>
                        </TransitionChild>
                    </div>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

<script setup>
import { ref, watch, computed, reactive} from 'vue'
import {
    Dialog,
    DialogPanel,
    DialogTitle,
    Listbox, ListboxButton,
    ListboxOption, ListboxOptions,
    TransitionChild,
    TransitionRoot
} from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import store from "../../../store/index.js";
import VueDatePicker from "@vuepic/vue-datepicker";
import {helpers, required} from "@vuelidate/validators";
import {useVuelidate} from "@vuelidate/core";
import {CheckIcon, ChevronUpDownIcon} from "@heroicons/vue/20/solid/index.js";
const props = defineProps(['open', 'selectedEntry', 'selectedEmployee'])
const emit = defineEmits(['close','handleDrawerResult']);
const validation_errors = ref({});
let employees = computed(() => store.state.employee.data);

const closeDrawer = () => {
    Object.assign(model, initialStates());
    validation_errors.value={}
    v$.value.$reset()
    emit('close');
}

function initialStates() {
    return {
        id: null,
        user: null,
        clock_in: null,
        clock_out: null
    }
}
const model = reactive(initialStates())
const clockOutGreaterThanClockIn = (value) => {
    return value && model.clock_in && new Date(value) > new Date(model.clock_in);
};
const rules = computed(() => {
    return {
        user: { required: helpers.withMessage('Employee is required', required) },
        clock_in: { required: helpers.withMessage('Clock in time and date is required', required) },
        clock_out: { required: helpers.withMessage('Clock out time and date is required', required)
            , clockOutGreaterThanClockIn: helpers.withMessage('Clock out time should be greater than clock in time', clockOutGreaterThanClockIn) },
    };
});
const v$ = useVuelidate(rules, model)
watch(
    () => props.open,
    (newVal, oldVal) => {
        if(newVal){
            model.user = employees.value.find(employee => employee.id === props.selectedEmployee)
        }
    },
    { immediate: true }
);
watch(
    () => props.selectedEntry,
    (newVal, oldVal) => {
        if(newVal){
            Object.assign(model, newVal)
        }
    },
    { immediate: true }
);




async function saveDiscount(){
    const result = await v$.value.$validate();
    if (result) {
            store.dispatch('createOrUpdateClockEntry', model).then( (res) => {
                store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
                store.dispatch('users/getUsers');
                emit('handleDrawerResult', res.data.data)
                closeDrawer()
            }).catch(error => {
                if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
                    let errors = error.response.data.errors;
                    validation_errors.value = {
                        ...JSON.parse(JSON.stringify(errors))
                    }
                    store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
                } else {
                    console.error('Error:', error.message || 'Unknown error');
                }
            });
        }


}
</script>
