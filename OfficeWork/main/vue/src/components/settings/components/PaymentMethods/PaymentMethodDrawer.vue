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
                                                        class="text-base font-semibold leading-6 text-gray-900">Payment Method
                                                    </DialogTitle>
                                                    <p class="text-sm text-gray-500">Set different Payment Methods.</p>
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
                                            <div class="grid grid-cols-1 gap-x-8 gap-y-6 border-gray-900/10 pb-4 md:grid-cols-2">

                                                <div class="sm:col-span-1" >
                                                    <ValidatedInput type="text" :isDisabled ="data?.name=== 'cash'"
                                                                    name="name" :isRequired="true"
                                                                    label="Name"   :client-validation-errors="v$.name.$errors"
                                                                    v-model="model.name"
                                                                    :validation-errors="validation_errors?.name"/>
                                                </div>
                                                <div class="sm:col-span-1">
                                                    <ValidatedInput type="text"
                                                                    name="short_name"
                                                                    label="Short Name"
                                                                    v-model="model.short_name"
                                                                    :validation-errors="validation_errors?.short_name"/>
                                                </div>
                                                <div class="sm:col-span-1">
                                                    <ValidatedInput type="text"
                                                                    name="code"
                                                                    label="Code"
                                                                    v-model="model.code"
                                                                    :validation-errors="validation_errors?.code"/>
                                                </div>
                                            </div>
                                            <div class="relative flex gap-x-3 mt-4  ">
                                                <div class="flex h-6 items-center">
                                                    <input name="active" v-model="model.active" :disabled="data?.name=== 'cash'" :class="[data?.name=== 'cash' ? 'opacity-45 cursor-not-allowed': 'cursor-pointer']" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                                </div>
                                                <div class="text-sm leading-6">
                                                    <label for="active" class="font-medium text-gray-900">Active</label>
                                                    <p class="text-gray-500">When active, the payment method will be visible to collect payments.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Action buttons -->
                                    <div class="flex-shrink-0 border-t border-gray-200 px-4 py-5 sm:px-6">
                                        <div class="flex justify-between space-x-3">
                                            <button type="button" @click="deletePaymentMethod(model.id)"  :disabled="data?.name=== 'cash'" :class="[data?.name=== 'cash' ? 'opacity-45 cursor-not-allowed': 'cursor-pointer']"
                                                    class="inline-flex justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">Delete</button>
                                            <div>
                                                <button type="button"
                                                        class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                        @click="closeDrawer">Cancel</button>
                                                <button type="submit" v-show="saveButtonRef"
                                                        class="inline-flex justify-center rounded-md bg-indigo-600 ml-2 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
                                            </div>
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
import { ref, watch, computed, reactive, inject} from 'vue'
const props = defineProps(['open', 'data',])
const emit = defineEmits(['close']);
import ValidatedInput from '../../../reuseable/form/inputs/ValidatedInput.vue'
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import store from "../../../../store/index.js";
import {helpers, required} from "@vuelidate/validators";
import {useVuelidate} from "@vuelidate/core";
const closeDrawer = () => {
    Object.assign(model, initialStates());
    validation_errors.value={}
    v$.value.$reset()
    emit('close');
}

function initialStates() {
    return {
        id:null,
        name: null,
        active: true,
        short_name: null,
        code: null,
    }
}
const model = reactive(initialStates())
const rules = computed(() => (
    {
        name: {required:helpers.withMessage('Name is required', required)},
    }
))
const v$ = useVuelidate(rules, model)
watch(
    () => props.data, (newVal, oldVal) => {
        if (newVal?.id) {
            Object.assign(model, newVal);
            console.log(model.active);
            console.log(newVal.active);
            model.active = newVal.active;
        } else {
            Object.assign(model, initialStates());
        }
    },
    { immediate: true }
);


const validation_errors = ref({});
async function saveDiscount(){
    const result = await v$.value.$validate();
    if (result) {
        store.dispatch('paymentMethods/updateOrCreate', model).then( ({data}) => {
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
        });}
}

const deletePaymentMethod = () => {
    store.dispatch('paymentMethods/delete', model?.id).then( ({data}) => {
        store.dispatch('notification/showSuccessNotification', { message: 'Deleted Successfully' }, { root: true });
        closeDrawer()
    }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
    });
}
const checkPermission = inject('checkPermission')
const saveButtonRef = ref();

watch(()=>props.open,  (newVal,oldVal)=>{
    const hasCreatePermission = checkPermission('create-taxes');
    const hasEditPermission = checkPermission('edit-taxes');
    const hasTax = props.data;
    if (newVal) {
        if (hasCreatePermission && hasEditPermission) {
            saveButtonRef.value = true;
        }
        else if (hasCreatePermission && (typeof hasTax ==='object' ? Object.keys(hasTax).length === 0 : !hasTax)  ) {
            saveButtonRef.value = true;
        }
        else if (hasEditPermission && (typeof hasTax ==='object' ? Object.keys(hasTax).length > 0 : hasTax)) {
            saveButtonRef.value = true;
        }
        else {
            saveButtonRef.value = false;
        }
    }

})
</script>
