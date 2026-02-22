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
                                                        class="text-base font-semibold leading-6 text-gray-900">Vendor
                                                    </DialogTitle>
                                                    <p class="text-sm text-gray-500">Enter details to add a new vendor.</p>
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


                                        <div class="grid grid-cols-1 gap-x-6 gap-y-6 sm:max-w-full px-6 py-6 sm:grid-cols-6">
                                            <div class="relative col-span-6  ">
                                                <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                                    <div class="w-full border-t border-gray-300" />
                                                </div>
                                                <div class="relative flex justify-center">
                                                    <span class="bg-white px-2 text-sm text-gray-500"> Vendor Information</span>
                                                </div>
                                            </div>
                                            <div class="col-span-3">
                                                <ValidatedInput type="text" name="name" label="Vendor Name "
                                                    placeholder="" v-model="model.business_name"
                                                    :isRequired="true" :client-validation-errors="v$.business_name.$errors"
                                                    :validation-errors="validation_errors?.business_name" />
                                            </div>
                                            <div class="col-span-3">
                                                <ValidatedInput
                                                    type="email" name="email" label="Email"
                                                    placeholder="" v-model="model.business_email" :client-validation-errors="v$.business_email?.$errors"
                                                    :validation-errors="validation_errors?.business_email" :icon="EnvelopeIcon"/>
                                            </div>
                                            <div class="col-span-3">
                                                <ValidatedInput
                                                    type="website" name="website" label="Website"
                                                    placeholder="" v-model="model.website"
                                                    :validation-errors="validation_errors?.website" />
                                            </div>
                                            <div class="col-span-3">
                                                <ValidatedInput
                                                    type="text" name="account_number" label="Account No"
                                                    placeholder="" v-model="model.account_no"
                                                    :validation-errors="validation_errors?.account_no" />
                                            </div>

                                            <div class="sm:col-span-3">
                                                <label class="block text-sm font-medium leading-6 text-gray-900">Phone </label>
                                                <MazPhoneNumberInput
                                                    v-model="model.business_phone" size="sm" fetchCountry class="mt-2.5"
                                                    show-code-on-list block
                                                    :preferred-countries="['AU', 'FR', 'BE', 'DE', 'US', 'GB']"
                                                    :ignored-countries="['AC']" @update="businessPhoneInputResults = $event" />
                                                <template v-if="validation_errors?.business_phone">
                                                    <p v-for="error in validation_errors?.business_phone"  class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                </template>
                                            </div>
                                            <div class="sm:col-span-3">
                                                <label class="block text-sm font-medium leading-6 text-gray-900">Secondary Phone </label>
                                                <MazPhoneNumberInput
                                                    v-model="model.secondary_phone" size="sm" fetchCountry class="mt-2.5"
                                                    show-code-on-list block
                                                    :preferred-countries="['AU', 'FR', 'BE', 'DE', 'US', 'GB']"
                                                    :ignored-countries="['AC']" @update="secondaryPhoneInputResults = $event" />
                                                <template v-if="validation_errors?.secondary_phone">
                                                    <p v-for="error in validation_errors?.secondary_phone"  class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                </template>

                                            </div>
                                            <div class="sm:col-span-4">
                                                <ValidatedInput type="text" name="address" label="Street
                                                    Address"
                                                                placeholder="" v-model="model.address"
                                                                :validation-errors="validation_errors?.address" />
                                            </div>
                                            <div class="sm:col-span-2">
                                                <ValidatedInput type="text"
                                                                name="city"
                                                                label="City"
                                                                v-model="model.city"
                                                                :validation-errors="validation_errors?.city"/>
                                            </div>
                                            <div class="sm:col-span-2 sm:col-start-1">
                                                <ValidatedInput type="text"
                                                                name="state"
                                                                label="State / Province"
                                                                v-model="model.state"
                                                                :validation-errors="validation_errors?.state"/>
                                            </div>


                                            <div class="sm:col-span-2">
                                                <ValidatedInput type="text"
                                                                name="postcode"
                                                                label="ZIP / Postal code"
                                                                v-model="model.post_code"
                                                                :validation-errors="validation_errors?.post_code"/>
                                            </div>
                                            <div class="sm:col-span-2">
                                                <div>
                                                    <label for="country" class="block text-sm font-semibold leading-6 text-gray-900">Country</label>
                                                    <select id="country" name="country" v-model="model.country"  class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                        <option v-for="(country, key) in Country.getAllCountries()" :key="key" :value="country.isoCode">{{  country.name }} {{  country.flag }}</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="relative col-span-6  ">
                                                <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                                    <div class="w-full border-t border-gray-300" />
                                                </div>
                                                <div class="relative flex justify-center">
                                                    <span class="bg-white px-2 text-sm text-gray-500"> Representative Information</span>
                                                </div>
                                            </div>
                                            <div class="sm:col-span-3 sm:col-start-1">
                                                <ValidatedInput
                                                    type="text" name="first_name" label="First Name" :client-validation-errors="v$.first_name?.$errors"
                                                    :isRequired=true placeholder="" v-model="model.first_name"
                                                    :validation-errors="validation_errors?.first_name" />
                                            </div>
                                            <div class="sm:col-span-3">
                                                <ValidatedInput
                                                    type="text" name="last_name" label="Last Name"
                                                    placeholder="" v-model="model.last_name"
                                                    :validation-errors="validation_errors?.last_name" />
                                            </div>
                                            <div class="col-span-3">
                                                <ValidatedInput
                                                    type="email" name="email" label="Email"
                                                    placeholder="" v-model="model.email" :client-validation-errors="v$.email?.$errors"
                                                    :validation-errors="validation_errors?.email" :icon="EnvelopeIcon"/>
                                            </div>
                                            <div class="sm:col-span-3">
                                                <label class="block text-sm font-medium leading-6 text-gray-900">Phone </label>
                                                <MazPhoneNumberInput
                                                    v-model="model.phone" size="sm" fetchCountry class="mt-2.5"
                                                    show-code-on-list block
                                                    :preferred-countries="['AU', 'FR', 'BE', 'DE', 'US', 'GB']"
                                                    :ignored-countries="['AC']" @update="phoneInputResults = $event" />
                                                <template v-if="validation_errors?.phone">
                                                    <p v-for="error in validation_errors?.phone"  class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                </template>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Action buttons -->
                                    <div class="flex-shrink-0 flex items-center justify-between border-t border-gray-200 px-4 py-5 sm:px-6">
                                        <div>
                                            <button type="button" v-if="model.id" @click="deleteVendor" class="rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm ring-1 ring-inset ring-red-300 hover:bg-red-500">Delete</button>
                                        </div>
                                        <div class="flex justify-end space-x-3">
                                            <button type="button"
                                                class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                @click="closeDrawer">Cancel</button>
                                            <button type="submit" v-show="saveButtonRef"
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
import {  EnvelopeIcon } from '@heroicons/vue/24/outline'
import { ref, watch, computed, reactive, inject} from 'vue'
const props = defineProps(['open', 'vendorData',])
const emit = defineEmits(['close', 'vendorCreated']);
import store from "../../../../store/index.js";
import { required,helpers,email  } from '@vuelidate/validators'
import ValidatedInput from '../../../reuseable/form/inputs/ValidatedInput.vue'
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import {useVuelidate} from "@vuelidate/core";
import MazPhoneNumberInput from "maz-ui/components/MazPhoneNumberInput";
import { Country} from "country-state-city";
import router from "../../../../router/router.js";
const closeDrawer = () => {
    Object.assign(model, initialStates());
    validation_errors.value = {};
    v$.value.$reset();
    emit('close');

}
function initialStates() {
    return {
        id:null ,
        business_name: '',
        business_email: null,
        business_phone  : null,
        secondary_phone : null,
        account_no : null,
        website : null,
        first_name : null,
        last_name : null,
        phone:null,
        email:null,
        address:null,
        city:null,
        state:null,
        country:null,
        post_code:null
    }
}
const model = reactive(initialStates())

const rules = computed (() => ({
    business_name: {required: helpers.withMessage('Vendor name is required', required)},
    first_name: { required: helpers.withMessage('First name is required', required) },
    business_email: {
        email: helpers.withMessage('Email must be valid', email)
    },
    email: {
        email: helpers.withMessage('Email must be valid', email)
    }
  })
);

const v$ = useVuelidate(rules, model);

const validation_errors = ref({phone: null,
    business_phone: null});


watch(() => props.vendorData, (newVal, oldVal) => {
        if (newVal) {
            Object.assign(model, { ...newVal});
        }
    },
    { immediate: true }
);
const phoneInputResults = ref()
const businessPhoneInputResults = ref()
const secondaryPhoneInputResults = ref()

watch([phoneInputResults, model],
    (newValues, oldValues) => {
        const [newPhoneInputResults, newModel] = newValues;
        if (
            validation_errors.value?.phone &&
            newPhoneInputResults.isValid ||
            newModel?.phone?.length === 0
        ) {
            validation_errors.value = {...validation_errors.value, phone: null };
        }
    }
);

watch([secondaryPhoneInputResults, model],
    (newValues, oldValues) => {
        const [newSecondaryPhoneInputResults, newModel] = newValues;
        if (
            validation_errors.value?.secondary_phone &&
            newSecondaryPhoneInputResults.isValid ||
            newModel?.secondary_phone?.length === 0
        ) {
            validation_errors.value = {...validation_errors.value, secondary_phone: null };
        }
    }
);
watch([businessPhoneInputResults, model],
    (newValues, oldValues) => {
        const [newBusinessPhoneInputResults, newModel] = newValues;
        if (
            validation_errors.value?.business_phone &&
            newBusinessPhoneInputResults.isValid ||
            newModel?.business_phone?.length === 0
        ) {
            validation_errors.value = {...validation_errors.value, business_phone: null };
        }
    }
);
const handleSubmit = async () => {
    const result = await v$.value.$validate();
    const errors = { phone: [],
        business_phone: [],
        secondary_phone: []};
    const isPhoneValid = model?.phone?.length > 0 ? phoneInputResults.value.isValid: true;
    if(!isPhoneValid && model?.phone?.length > 0) {
        errors.phone.push('Invalid Phone Number');
    }
    const isBusinessPhoneValid = model?.business_phone?.length > 0 ? businessPhoneInputResults.value.isValid: true;
    if(!isBusinessPhoneValid && model?.business_phone?.length > 0) {
        errors.business_phone.push('Invalid Phone Number');
    }
    const isSecondaryPhoneValid = model?.secondary_phone?.length > 0 ? secondaryPhoneInputResults.value.isValid: true;
    if(!isSecondaryPhoneValid && model?.secondary_phone?.length > 0) {
        errors.secondary_phone.push('Invalid Secondary Phone Number');
    }

    const samePhone = model.business_phone === model.secondary_phone && model.business_phone !== '' && model.secondary_phone !== '';
    if(samePhone) {
        errors.secondary_phone.push('Secondary Phone Number should not be same as  Phone Number');
    }
    validation_errors.value = { ...validation_errors.value, ...errors };

    if(result && isPhoneValid && isSecondaryPhoneValid && isBusinessPhoneValid && !samePhone) {
        store.dispatch('vendor/createORUpdate', model).then((res) => {
            store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
            if(!model.id) {
                emit('vendorCreated', res.data.data)
            }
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
const deleteVendor = async () => {
    store.dispatch('vendor/deleteVendor', model.id).then((res) => {
        store.dispatch('notification/showSuccessNotification', { message: 'Deleted Successfully' }, { root: true });
        router.push({name: 'Vendors'})
        closeDrawer()
    }).catch(error => {
        console.error('Error:', error.message || 'Unknown error');
        store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
    });
}
const checkPermission = inject('checkPermission')
const saveButtonRef = ref();

watch(()=>props.open,  (newVal,oldVal)=>{
    const hasCreatePermission = checkPermission('create-vendors');
    const hasEditPermission = checkPermission('edit-vendors');
    const hasVendorData = props.vendorData;
    if (newVal) {
        if (hasCreatePermission && hasEditPermission) {
            saveButtonRef.value = true;
        }
        else if (hasCreatePermission && (typeof hasVendorData ==='object' ? Object.keys(hasVendorData).length === 0 : !hasVendorData)  ) {
            saveButtonRef.value = true;
        }
        else if (hasEditPermission && (typeof hasVendorData ==='object' ? Object.keys(hasVendorData).length > 0 : hasVendorData)) {
            saveButtonRef.value = true;
        }
        else {
            saveButtonRef.value = false;
        }
    }

})

</script>

