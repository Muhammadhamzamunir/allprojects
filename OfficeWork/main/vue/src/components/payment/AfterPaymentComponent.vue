<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30" @close="close">
            <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0" enter-to="opacity-100" leave="ease-in duration-200" leave-from="opacity-100" leave-to="opacity-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" />
            </TransitionChild>

            <div class="fixed inset-0 z-30 w-screen overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" enter-to="opacity-100 translate-y-0 sm:scale-100" leave="ease-in duration-200" leave-from="opacity-100 translate-y-0 sm:scale-100" leave-to="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                        <DialogPanel class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
                            <div>
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-green-100">
                                    <CheckIcon class="h-6 w-6 text-green-600" aria-hidden="true" />
                                </div>
                                <div class="mt-3 text-center sm:mt-5">
                                    <DialogTitle as="h3" class="text-base font-semibold leading-6 text-gray-900">Payment successful</DialogTitle>
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-500">Next you probably want to do one of the following:.</p>
                                    </div>
                                </div>
                            </div>
<!--                            <div class="px-9 pb-6">-->
<!--                                <div class="mt-5 sm:mt-6"/>-->
<!--                                <ValidatedInput type="email"-->
<!--                                                name="email"-->
<!--                                                label="Email"-->
<!--                                                placeholder=""-->
<!--                                                v-model="model.email" :client-validation-errors="v$.email.$errors"-->
<!--                                                :validation-errors="validation_errors?.email"-->
<!--                                                :icon="EnvelopeIcon" />-->

<!--                                <div>-->
<!--                                    <label class="block text-sm font-medium leading-6 text-gray-900 mt-5">Phone </label>-->
<!--                                    <MazPhoneNumberInput-->
<!--                                        v-model="model.phone" size="sm" fetchCountry class="mt-2.5"-->
<!--                                        show-code-on-list block-->
<!--                                        :preferred-countries="['AU', 'FR', 'BE', 'DE', 'US', 'GB']"-->
<!--                                        :ignored-countries="['AC']" @update="phoneInputResults = $event" />-->
<!--                                    <template v-if="validation_errors?.phone">-->
<!--                                        <p  class="mt-2 text-sm text-red-600">{{ validation_errors?.phone }}</p>-->
<!--                                    </template>-->
<!--                                </div>-->

<!--                            </div>-->
                            <div class="mt-5 sm:mt-4 sm:flex justify-center gap-x-3">
<!--                                <button type="button" class="inline-flex w-full min-w-16 justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 sm:w-auto" @click="close">Print</button>-->
<!--                                <button type="button" class="inline-flex w-full min-w-16 justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 sm:w-auto" @click="sendAtEmail" ref="cancelButtonRef">Email </button>-->
<!--                                <button type="button" class="inline-flex w-full min-w-16 justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 sm:w-auto" @click="sendAtPhone" ref="cancelButtonRef">SMS </button>-->
                                    <button v-if="from === 'sale'" type="button"  @click="close()"  class=" flex rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                        <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white text-sm font-semibold" aria-hidden="true" />
                                        New Sale
                                    </button>
                                    <router-link v-if=" from === 'work_order'" type="button"  @click="store.dispatch('workorder/resetWorkOrder'); close()" :to="{name: 'WorkOrder'}" class=" flex rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                        <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white text-sm font-semibold" aria-hidden="true" />
                                        New Work Order
                                    </router-link>
                                    <button type="button"  @click="print()"  class=" flex rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                        <PrinterIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white text-sm font-semibold" aria-hidden="true" />
                                        Print Receipt
                                    </button>
                                    <button  type="button" class="inline-flex w-full min-w-16 justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 sm:w-auto" @click="continueSale">Continue</button>
                            </div>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

<script setup>
import {computed, reactive, ref} from 'vue'
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { CheckIcon, PrinterIcon } from '@heroicons/vue/24/outline'
import store from "../../store/index.js";
import {email, helpers, required} from "@vuelidate/validators";
import {useVuelidate} from "@vuelidate/core";
import {PlusIcon} from "@heroicons/vue/24/outline/index.js";
const props = defineProps(['open','from'])
const emit = defineEmits(['close', 'continueSale'])
const close = () => {
    emit('close')
}
const continueSale = () => {
    emit('continueSale')
}

const print = () => {
    store.dispatch('print/printReceipt').catch(error => {
        console.error(error);
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
}

const rules = computed (() => (
    {
        email: {
            required: helpers.withMessage('Email is required', required),
            email: helpers.withMessage('Email must be valid', email)
        },
    }
))


const model = reactive({
    email: '',
    phone: '',
})
const v$ = useVuelidate(rules, model)
const validation_errors=ref({})
const phoneInputResults = ref()


async function sendAtEmail(){
    const result = await v$.value.$validate();
    if(result){

    }
    else
    {

    }
}


async function sendAtPhone(){
    if(phoneInputResults.value.isValid){

    }
    else
    {
        validation_errors.value = {
            ...JSON.parse(JSON.stringify({phone: 'Invalid Phone Number'}))
        }
    }
}
</script>
