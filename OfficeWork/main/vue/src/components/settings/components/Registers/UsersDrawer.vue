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
                                <form @submit.prevent="handleSubmit"
                                    class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl">
                                    <div class="flex-1">
                                        <!-- Header -->
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle
                                                        class="text-base font-semibold leading-6 text-gray-900">User
                                                    </DialogTitle>
                                                    <p class="text-sm text-gray-500">Enter details to add a new user account.</p>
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


                                        <div class="grid grid-cols-1 gap-x-6 gap-y-8 sm:max-w-full px-6 py-6 sm:grid-cols-6">

                                            <div class="sm:col-span-3">
                                                <ValidatedInput type="text" name="first_name" label="First Name"
                                                    placeholder="" v-model="userData.first_name" :isRequired="true"  :client-validation-errors="v$.first_name.$errors"
                                                    :validation-errors="validation_errors?.first_name" />
                                            </div>
                                            <div class="sm:col-span-3">
                                                <ValidatedInput type="text" name="last_name" label="Last Name"
                                                    placeholder=""
                                                    v-model="userData.last_name"
                                                    :validation-errors="validation_errors?.last_name" />
                                            </div>
                                            <div class="col-span-3">

                                                <ValidatedInput type="email" name="email" label="Email "
                                                    placeholder="" v-model="userData.email"
                                                    :isRequired="true" :client-validation-errors="v$.email.$errors"
                                                    :validation-errors="validation_errors?.email" />
                                            </div>
                                            <div class="col-span-3">
                                                <label class="block text-sm font-medium leading-6 text-gray-900">Phone </label>
                                                <MazPhoneNumberInput
                                                    v-model="userData.phone" size="sm" fetchCountry class="mt-2.5"
                                                    show-code-on-list block
                                                    :preferred-countries="['AU', 'FR', 'BE', 'DE', 'US', 'GB']"
                                                    :ignored-countries="['AC']" @update="phoneInputResults = $event" />
                                                <template v-if="validation_errors?.phone">
                                                    <p  class="mt-2 text-sm text-red-600">{{ validation_errors?.phone }}</p>
                                                </template>
                                            </div>

                                            <div class="sm:col-span-3 mb-6">
                                                <label for="Joining Date" class="block text-sm font-medium leading-6 text-gray-900 mb-2.5">Joining Date</label>
                                                <VueDatePicker   v-model="userData.joining_date" :format="format" :enable-time-picker="false" placeholder=""></VueDatePicker>
                                            </div>

                                            <div class="sm:col-span-3 mb-6">
                                                <label for="role" class="block text-sm font-medium leading-6 text-gray-900">Role</label>
                                                <select id="role"   v-model="userData.role" name="role" class="mt-2.5 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                    <option v-for="role in roles"  :value="role.name" :key="role.id" >
                                                        {{ (role.name) }} </option>
                                                </select>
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
const props = defineProps(['open', 'user',])
const emit = defineEmits(['close']);
import store from "../../../../store/index.js";
import { required,helpers,email  } from '@vuelidate/validators'
import ValidatedInput from '../../../reuseable/form/inputs/ValidatedInput.vue'
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'

import {useVuelidate} from "@vuelidate/core";
import MazPhoneNumberInput from "maz-ui/components/MazPhoneNumberInput";
import VueDatePicker from "@vuepic/vue-datepicker";
const closeDrawer = () => {
    Object.assign(userData, initialStates());
    validation_errors.value = {};
    v$.value.$reset();
    emit('close');

}
const roles = computed(() => store.state.app.roles.filter(role => role.guard_name === 'web'));
function initialStates() {
    return {id:null , first_name: '', last_name: '', email: '', phone: '', role: '', joining_date: '' }
}
const userData = reactive(initialStates())

const rules = computed (() => ({
    first_name: {required: helpers.withMessage('First name is required', required)},
    email: {
        required: helpers.withMessage('Email is required', required),
        email: helpers.withMessage('Email must be valid', email)
    },
  })
);
const phoneInputResults = ref()
const v$ = useVuelidate(rules, userData);

const validation_errors = ref({});
watch(() => props.user, (newVal, oldVal) => {
        if (newVal?.first_name) {
            Object.assign(userData, { ...newVal, role: newVal?.role[0]?.name });
        }
    },
    { immediate: true }
);

const formatDate = (dateString) => {
  const [year, month, day] = dateString?.split('T')[0]?.split('-');
  return `${year}-${month}-${day}`;
};
watch(
    [phoneInputResults, userData],
    (newValues, oldValues) => {
        const [newPhoneInputResults, newUserData] = newValues;
        if (
            validation_errors.value?.phone &&
            newPhoneInputResults.isValid ||
            newUserData?.phone?.length === 0
        ) {
            validation_errors.value = { phone: null };
        }
    }
);

const handleSubmit = async () => {

    const result = await v$.value.$validate();
    const isPhoneValid = userData?.phone.length > 0 ? phoneInputResults.value.isValid: true;
    if(!isPhoneValid && userData?.phone.length > 0) {
        validation_errors.value = {
            ...JSON.parse(JSON.stringify({phone: 'Invalid Phone Number'}))
        }
    }

    if (result && isPhoneValid) {
        store.dispatch('users/updateOrCreate', userData).then(() => {
            store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
            closeDrawer()
        }).catch(error => {
            if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
                let errors = error.response.data.errors;
                validation_errors.value = {
                    ...JSON.parse(JSON.stringify(errors))
                }
            } else {
                console.error('Error:', error.message || 'Unknown error');
            }
            store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
        });
    }
}

const date = ref(new Date());

const format = (date) => {
    const day = date?.getDate();
    const month = date?.getMonth() + 1;
    const year = date?.getFullYear();
  userData.joining_date = `${year}-${month}-${day}`
    return  `${day}/${month}/${year}`;
}
</script>

