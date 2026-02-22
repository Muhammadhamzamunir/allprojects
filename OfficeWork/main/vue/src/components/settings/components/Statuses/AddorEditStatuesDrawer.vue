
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
                                                <DialogTitle class="text-base font-semibold leading-6 text-gray-900">Status group</DialogTitle>
                                                <div class="ml-3 flex h-7 items-center">
                                                    <button type="button" class="relative text-gray-400 hover:text-gray-500" @click="closeDrawer">
                                                        <span class="absolute -inset-2.5" />
                                                        <span class="sr-only">Close panel</span>
                                                        <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="mt-1">
                                                <p class="text-sm text-gray-500">Create and customize groups for organizing statuses.</p>
                                            </div>
                                        </div>
                                        <div class="flex flex-1 flex-col justify-between">
                                            <div class="divide-y divide-gray-200 px-4 sm:px-6">
                                                <div class=" mt-8 mb-6 w-full   flex gap-3">
                                                    <div class="flex gap-y-6 flex-col  w-full">
                                                        <ValidatedInput type="text" name="groupName" label="Group Name"
                                                                        placeholder="" v-model="model.name" :isRequired="true" :client-validation-errors="v$.name.$errors"
                                                                        :validation-errors="validation_errors?.name" />
                                                        <div>
                                                            <label for="color" class="block text-sm font-medium leading-6 text-gray-900">Group Color</label>
                                                            <input type="color" name="color" v-model="model.color"  list="reds" class=" mt-2 h-9 bg-transparent block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                            <datalist id="reds">
                                                                <option>#BAF3DB</option>
                                                                <option>#4BCE97</option>
                                                                <option>#F8E6A0</option>
                                                                <option>#FEA362</option>
                                                                <option>#FFD5D2</option>
                                                                <option>#F87168</option>
                                                                <option>#579DFF</option>
                                                                <option>#FFFFFF</option>
                                                            </datalist>
                                                        </div>

                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex flex-shrink-0 justify-end px-4 py-4">
                                        <button type="button"  class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50" @click="closeDrawer">Cancel</button>
                                        <button @click="handleAddNewGroup" type="button" class="ml-4 inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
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
import store from "../../../../store/index.js";
import ValidatedInput from "../../../reuseable/form/inputs/ValidatedInput.vue";
import {helpers, required} from "@vuelidate/validators";
import {useVuelidate} from "@vuelidate/core";
const props = defineProps(['open', 'selectedTab'])
const emit = defineEmits(['close','updateData', 'updateStatusGroup']);

function emptyState()  {
   return {
       id:null,
       name:null,
       color:'#000000',
       groupable_type: 'Work Order'
   }
}

let model = reactive(emptyState())

watch(() => store.state.statusGroup.status_group, (newVal, oldVal) => {
    model = Object.assign(model, newVal)
})
const rules = computed (() => ({
    name: {required:helpers.withMessage('Name is required', required)},

}))
const v$ = useVuelidate(rules, model)
const closeDrawer = () => {
    Object.assign(model, emptyState());
    validation_errors.value = {};
    store.state.statusGroup.status_group = {};
    v$.value.$reset();
    emit('close');
}


const validation_errors = ref({});

const handleAddNewGroup = async () => {
    const result = await v$.value.$validate();
    model.groupable_type = props.selectedTab.value;
    if(!model.color){
        model.color = '#000000';
    }
   if(result){
       store.dispatch('statusGroup/updateOrCreate', model).then( ({data}) => {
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
           store.dispatch('notification/showErrorNotification', { message: 'Error creating Status Group' }, { root: true });
       });
   }
}
</script>
