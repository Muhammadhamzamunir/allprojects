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
                                                        class="text-base font-semibold leading-6 text-gray-900">Pricing Group
                                                    </DialogTitle>
                                                    <p class="text-sm text-gray-500">Set pricing group amount and type for inventory.</p>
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
                                            <div class="grid grid-cols-1 gap-6  border-gray-900/10 pb-4 md:grid-cols-2">

                                                <div class="sm:col-span-1">
                                                    <ValidatedInput type="text"
                                                                    name="name" :isRequired="true"
                                                                    label="Name"   :client-validation-errors="v$.name.$errors"
                                                                    v-model="model.name"
                                                                    :validation-errors="validation_errors?.name"/>
                                                </div>
                                                <div class="sm:col-span-1 ">
                                                    <label for="amount" class="block text-sm font-medium leading-6 text-gray-900">Percentage Markup <span class="text-red-600 text-[15px]">*</span></label>
                                                    <div class="relative mt-2.5 rounded-md shadow-sm">
                                                        <div class="absolute inset-y-0 left-0 flex items-center">
                                                            <select name="type" v-model="model.type" autocomplete="country" class="h-full w-16 rounded-md border-0 bg-transparent py-0 pl-3 pr-7 text-gray-500 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm">
<!--                                                                <option value="$">$</option>-->
                                                                <option value="%">%</option>
                                                            </select>
                                                        </div>
                                                        <input type="number" step="any" name="amount" v-model="model.amount" id="amount" :class="[!v$.amount.$pending && v$.amount.$error? 'text-red-900 ring-red-300 placeholder:text-red-300 focus:ring-red-500':'text-gray-900  ring-gray-300 placeholder:text-gray-400 focus:ring-indigo-600', 'block w-full rounded-md border-0  py-1.5 pl-16 text-gray-900 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6']"
                                                                placeholder="" />
                                                        <div v-if="validation_errors?.amount" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                                            <ExclamationCircleIcon class="h-5 w-5 text-red-500" aria-hidden="true" />
                                                        </div>

                                                    </div>
                                                    <template v-if="validation_errors?.amount">
                                                        <p v-for="error in validation_errors?.amount" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                    </template>
                                                    <span class="mt-2 text-sm text-red-600" v-if="!v$.amount.$pending && v$.amount.$error">
                                                        {{v$.amount.required.$message}}
                                                    </span>
                                                </div>
                                                <div class="relative flex gap-x-3">
                                                    <div class="flex h-6 items-center">
                                                        <input name="active" v-model="model.default" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                                    </div>
                                                    <div class="text-sm leading-6">
                                                        <label for="active" class="font-medium text-gray-900">Set as Default</label>
                                                        <p class="text-gray-500">When set, the pricing group can be applied to applicable inventory items.</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <!-- Action buttons -->
                                    <div class="flex-shrink-0 flex justify-between items-center border-t border-gray-200 px-4 py-5 sm:px-6">
                                        <div>
                                            <button type="button" v-if="model.id" @click="deletePricingGroup" class="rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm ring-1 ring-inset ring-red-300 hover:bg-red-500">Delete</button>
                                        </div>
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
import ValidatedInput from '../../../reuseable/form/inputs/ValidatedInput.vue'
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import store from "../../../../store/index.js";
import {ExclamationCircleIcon} from "@heroicons/vue/24/solid/index.js";
import {helpers, required} from "@vuelidate/validators";
import {useVuelidate} from "@vuelidate/core";
const props = defineProps(['open', 'pricingGroupData',])
const emit = defineEmits(['close','updateOrCreated']);
const validation_errors = ref({});
const closeDrawer = () => {

    Object.assign(model, initialStates());
    validation_errors.value={}
    v$.value.$reset()
    emit('close');
}

function initialStates() {
    return {
        id: null,
        name: null,
        active: true,
        type: '%',
        amount: null,
        default: false,
    }
}
const model = reactive(initialStates())
const rules = computed(() => {
    return {
        name: { required: helpers.withMessage('Name is required', required) },
        amount: { required: helpers.withMessage('Amount is required', required) },
    };
});
const v$ = useVuelidate(rules, model)
watch(() => props.pricingGroupData,
    (newVal, oldVal) => {
        if (newVal?.id) {
            Object.assign(model, newVal);

        } else {
            Object.assign(model, initialStates());
        }
    },
    { immediate: true }
);



async function saveDiscount(){
    const result = await v$.value.$validate();
    if (result) {
        store.dispatch('pricingGroup/createORUpdatePricingGroup', model).then( ({data}) => {
            emit('updateOrCreated');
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
function deletePricingGroup(){
    store.dispatch('pricingGroup/deletePricingGroup', model.id).then((res)=>{
        emit('updateOrCreated');
        closeDrawer();
        store.dispatch('notification/showSuccessNotification', { message: 'Deleted Successfully' }, { root: true });
    }).catch(()=>{
        store.dispatch('notification/showErrorNotification', { message: 'Error deleting Registery' }, { root: true });
    })
}
</script>
