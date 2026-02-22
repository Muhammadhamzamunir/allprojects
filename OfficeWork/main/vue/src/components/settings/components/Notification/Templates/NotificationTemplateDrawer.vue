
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
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle class="text-base font-semibold leading-6 text-gray-900">
                                                        Template
                                                    </DialogTitle>
                                                    <p class="text-sm text-gray-500">Edit and update template.</p>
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
                                        <div class="flex flex-1 flex-col justify-between">
                                            <div class="divide-y divide-gray-200 px-4 sm:px-6">
                                                <div class="mt-8 mb-6 w-full flex-col flex">
                                                    <div class="w-full mb-6">
                                                        <ValidatedInput type="text" name="name" label="Name "
                                                                        placeholder="" v-model="model.name"
                                                                        :isRequired="true" :client-validation-errors="v$.name.$errors"
                                                                        :validation-errors="validation_errors?.name" />

                                                    </div>

                                                    <div class="w-full mb-6" >
                                                        <Listbox as="div" v-model="model.metadata.type">
                                                            <ListboxLabel class="text-sm font-medium text-gray-900">Type <span class="text-red-600 text-[15px]">*</span></ListboxLabel>
                                                            <div class="relative mt-2">
                                                                <ListboxButton   class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                    <span class="block truncate min-h-6">{{ (model.metadata.type) }}</span>
                                                                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                                  <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                        </span>
                                                                </ListboxButton>
                                                                <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                                    <ListboxOptions class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 sm:text-sm">
                                                                        <ListboxOption  as="template" v-for="(event, key) in types" :key="key" :value="event" v-slot="{ active, selected }">
                                                                            <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                                <span :class="[selected ? 'font-semibold' : 'font-normal', 'block']">{{ (event) }}</span>
                                                                            </li>
                                                                        </ListboxOption>
                                                                    </ListboxOptions>
                                                                </transition>
                                                            </div>
                                                        </Listbox>
                                                        <p v-for="error in validation_errors.type" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                        <p v-for="(error, index) in v$.metadata.type.$errors" :key="index" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                                    </div>

                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                    <div class="lex-shrink-0 flex justify-between items-center border-t border-gray-200 px-4 py-5 sm:px-6">
                                        <div>
                                            <button type="button" v-if="model.id" @click="deleteTemplate" class="rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm ring-1 ring-inset ring-red-300 hover:bg-red-500">Delete</button>
                                        </div>
                                        <div class="flex justify-end space-x-3">
                                            <button type="button"
                                                    class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                    @click="closeDrawer">Cancel</button>
                                            <button type="submit" @click="handleAddTemplate"
                                                    class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Save</button>
                                        </div>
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
import {
    Dialog,
    DialogPanel,
    DialogTitle,
    Listbox, ListboxButton,
    ListboxLabel,
    ListboxOption, ListboxOptions,
    TransitionChild,
    TransitionRoot
} from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import ValidatedInput from '../../../../reuseable/form/inputs/ValidatedInput.vue';
import store from '../../../../../store/index.js';
import {helpers, required} from "@vuelidate/validators";
import {useVuelidate} from "@vuelidate/core";
import {ChevronUpDownIcon} from "@heroicons/vue/24/outline/index.js";
const props = defineProps(['open', 'selectedType'])
const emit = defineEmits(['close','documentTypeCreated']);
const types = ['email', 'sms']
function emptyState()  {
   return {
       id: null,
       name: '',
       html: ' ',
       type:'notification',
       metadata: {
           type: null,
       }
   }
}

let model = reactive(emptyState())

watch(() => props.selectedType, (newVal, oldVal) => {
    model = Object.assign(model, newVal)
})
const rules = computed (() => ({
    name: {required:helpers.withMessage('Name is required', required)},
    metadata: {
        type: { required: helpers.withMessage('Type is required', required) },
    }
}))
const v$ = useVuelidate(rules, model)
const closeDrawer = () => {
    Object.assign(model, emptyState());
    validation_errors.value = {};
    v$.value.$reset();
    emit('close');
}


const validation_errors = ref({});

const handleAddTemplate = async () => {
    const result = await v$.value.$validate();
   if(result){
       store.dispatch('printDocument/createOrUpdateDocumentType', model)
           .then((res) => {
               store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
               emit('documentTypeCreated', res.data?.data);
               closeDrawer();
           })
           .catch(error => {
               if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
                   validation_errors.value = error.response.data.errors;
               } else {
                   console.error('Error:', error.message || 'Unknown error');
               }
               store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
           });
   }
}

function deleteTemplate(){
    store.dispatch('printDocument/deleteDocumentType', model.id).then((res)=>{
        emit('documentTypeCreated', res?.data?.data);
        closeDrawer();
        store.dispatch('notification/showSuccessNotification', { message: 'Deleted Successfully' }, { root: true });
    }).catch(()=>{
        store.dispatch('notification/showErrorNotification', { message: 'Error deleting Registery' }, { root: true });
    })
}
</script>
