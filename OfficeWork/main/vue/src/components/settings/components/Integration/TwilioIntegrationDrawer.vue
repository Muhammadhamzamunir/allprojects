
<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30" @close="closeDrawer">
            <div class="fixed inset-0" />
            <div class="fixed inset-0 overflow-hidden">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                        <TransitionChild as="template" enter="transform transition ease-in-out duration-500 sm:duration-700" enter-from="translate-x-full" enter-to="translate-x-0" leave="transform transition ease-in-out duration-500 sm:duration-700" leave-from="translate-x-0" leave-to="translate-x-full">
                            <DialogPanel class="pointer-events-auto w-screen max-w-md">
                                <div class="flex h-full flex-col divide-y divide-gray-200 bg-white shadow-xl">
                                    <div class="h-0 flex-1 overflow-y-auto">
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-center justify-between">
                                                <DialogTitle class="text-base font-semibold leading-6 text-gray-900">Twilio</DialogTitle>
                                                <div class="ml-3 flex h-7 items-center">
                                                    <button type="button" class="relative text-gray-400 hover:text-gray-500" @click="closeDrawer">
                                                        <span class="absolute -inset-2.5" />
                                                        <span class="sr-only">Close panel</span>
                                                        <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="mt-1">
                                                <p class="text-sm text-gray-500">Create and customize twilio integration.</p>
                                            </div>
                                        </div>
                                        <div class="flex flex-1 flex-col justify-between">
                                            <div class="divide-y divide-gray-200 px-4 sm:px-6">
                                                <div class=" mt-8 mb-6 w-full   flex gap-3">
                                                    <div class="flex flex-col gap-y-6 w-full">
                                                        <ValidatedInput type="text" name="SID" label="SID"
                                                                        placeholder="AC991r6see6f68840bb2dd15eebfdeec68" v-model="model.sid" :isRequired="true" :client-validation-errors="v$.sid.$errors"
                                                                        :validation-errors="validation_errors?.sid" />

                                                                          <ValidatedInput type="text" name="Token" label="Token"
                                                                        placeholder="becfa265689eb063c4ae6501380470c" v-model="model.token" :isRequired="true" :client-validation-errors="v$.token.$errors"
                                                                        :validation-errors="validation_errors?.token" />

                                                                        <ValidatedInput type="text" name="From" label="From"
                                                                        placeholder="12658018445" v-model="model.from" :isRequired="true" :client-validation-errors="v$.from.$errors"
                                                                        :validation-errors="validation_errors?.from" />

                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex flex-shrink-0 justify-end px-4 py-4">
                                        <button type="button"  class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50" @click="closeDrawer">Cancel</button>
                                        <button @click="handleAddConfiguration" type="button" class="ml-4 inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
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
import {reactive, ref, watch,computed} from 'vue'
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import store from '../../../../store/index.js'
import ValidatedInput from "../../../reuseable/form/inputs/ValidatedInput.vue";
import {helpers, required} from "@vuelidate/validators";
import {useVuelidate} from "@vuelidate/core";
const props = defineProps(['open']);
const emit = defineEmits(['close']);

function emptyState()  {
    return {
        id:null,
        sid:null,
        from:null,
        token: null
    }
}

let model = reactive(emptyState())

watch(() => store.state.statusGroup.status_group, (newVal, oldVal) => {
    model = Object.assign(model, newVal)
})
const rules = computed (() => ({
    sid: {required:helpers.withMessage('SID is required', required)},
    from: {required:helpers.withMessage('From is required', required)},
    token: {required:helpers.withMessage('Token is required', required)},
}))
const v$ = useVuelidate(rules, model)
const closeDrawer = () => {
    Object.assign(model, emptyState());
    validation_errors.value = {};
    v$.value.$reset();
    emit('close');
}


const validation_errors = ref({});

const handleAddConfiguration = async () => {
    const result = await v$.value.$validate();
    if(result){

    }
}
</script>
