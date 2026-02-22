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
                            <DialogPanel class="pointer-events-auto w-screen max-w-md">
                                <form @submit.prevent="handleSubmit"
                                      class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl">
                                    <div class="flex-1">
                                        <!-- Header -->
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

                                        <div class="grid grid-cols-1 gap-x-6 gap-y-6 sm:max-w-full px-6 py-6 sm:grid-cols-6">
                                            <div class="col-span-6">
                                                <ValidatedInput type="text" name="name" label="Name "
                                                                placeholder="" v-model="model.name"
                                                                :isRequired="true" :client-validation-errors="v$.name.$errors"
                                                                :validation-errors="validation_errors?.name" />
                                            </div>


                                            <div class="col-span-6">
                                                <Listbox as="div" v-model="model.metadata.entity_type">
                                                    <ListboxLabel class="text-sm font-medium text-gray-900">Entity</ListboxLabel>
                                                    <div class="relative mt-2">
                                                        <ListboxButton class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                            <span class="block truncate  min-h-5">{{ (model.metadata.entity_type) }}</span>
                                                            <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                      <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                    </span>
                                                        </ListboxButton>
                                                        <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                            <ListboxOptions class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 sm:text-sm">
                                                                <ListboxOption as="template" v-for="(type, key) in entityTypes" :key="key" :value="type.name" v-slot="{ active, selected }">
                                                                    <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                        <span :class="[selected ? 'font-semibold' : 'font-normal', 'block']">{{ (type.name) }}</span>
                                                                    </li>
                                                                </ListboxOption>
                                                            </ListboxOptions>
                                                        </transition>
                                                    </div>
                                                </Listbox>
                                            </div>

                                            <div class="col-span-6">
                                                <Listbox as="div" v-model="model.metadata.printer_type">
                                                    <ListboxLabel class="text-sm font-medium text-gray-900">Printer Type</ListboxLabel>
                                                    <div class="relative mt-2">
                                                        <ListboxButton class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                            <span class="block truncate min-h-5">{{ (model.metadata.printer_type) }}</span>
                                                            <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                          <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                        </span>
                                                        </ListboxButton>
                                                        <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                            <ListboxOptions class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 sm:text-sm">
                                                                <ListboxOption as="template" v-for="(type, key) in printerTypes" :key="key" :value="type.name" v-slot="{ active, selected }">
                                                                    <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                        <span :class="[selected ? 'font-semibold' : 'font-normal', 'block']">{{ (type.name) }}</span>
                                                                    </li>
                                                                </ListboxOption>
                                                            </ListboxOptions>
                                                        </transition>
                                                    </div>
                                                </Listbox>
                                            </div>

                                            <div class="col-span-6">
                                                <Listbox as="div" v-model="model.metadata.size">
                                                    <ListboxLabel class="text-sm font-medium text-gray-900">Size</ListboxLabel>
                                                    <div class="relative mt-2">
                                                        <ListboxButton class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                            <span class="block truncate min-h-5">{{ (model.metadata.size) }}</span>
                                                            <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                              <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                            </span>
                                                        </ListboxButton>
                                                        <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                            <ListboxOptions class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 sm:text-sm">
                                                                <ListboxOption as="template" v-for="(type, key) in filteredDocumentSizes" :key="key" :value="type.name" v-slot="{ active, selected }">
                                                                    <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                        <span :class="[selected ? 'font-semibold' : 'font-normal', 'block']">{{ (type.name) }}</span>
                                                                    </li>
                                                                </ListboxOption>
                                                            </ListboxOptions>
                                                        </transition>
                                                    </div>
                                                </Listbox>
                                            </div>

                                            <div class="col-span-3" v-if="showHeightAndWidthInputs">
                                                <label class="block text-sm font-medium text-gray-900">Width</label>
                                                <div class="mt-2 grid grid-cols-12">
                                                    <select v-model="model.metadata.width_unit" class="col-span-5 rounded-l-md border-gray-300 text-sm">
                                                        <option value="in">in</option>
                                                        <option value="mm">mm</option>
                                                    </select>
                                                    <input type="number" step="any" v-model="model.metadata.width" class="col-span-7 rounded-r-md border-gray-300 text-sm" />
                                                </div>
                                            </div>

                                            <div class="col-span-3" v-if="showHeightAndWidthInputs">
                                                <label class="block text-sm font-medium text-gray-900">Height</label>
                                                <div class="mt-2 grid grid-cols-12">
                                                    <select v-model="model.metadata.height_unit" class="col-span-5 rounded-l-md border-gray-300 text-sm">
                                                        <option value="in">in</option>
                                                        <option value="mm">mm</option>
                                                    </select>
                                                    <input type="number" step="any" v-model="model.metadata.height" class="col-span-7 rounded-r-md border-gray-300 text-sm" />
                                                </div>
                                            </div>

                                        </div>

                                    </div>

                                    <!-- Footer -->
                                    <div class="flex-shrink-0 flex justify-between items-center border-t border-gray-200 px-4 py-5 sm:px-6">
                                        <div>
                                            <button type="button" v-if="model.id" @click="deleteTemplate" class="rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm ring-1 ring-inset ring-red-300 hover:bg-red-500">Delete</button>
                                        </div>
                                        <div class="flex justify-end space-x-3">
                                            <button type="button"
                                                    class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                    @click="closeDrawer">Cancel</button>
                                            <button type="submit"
                                                    class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Save</button>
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
import {ref, watch, computed, reactive} from 'vue';
const props = defineProps(['open', 'selectedType']);
const emit = defineEmits(['close', 'documentTypeCreated']);
import store from '../../../../store/index.js';
import { required, helpers } from '@vuelidate/validators';
import ValidatedInput from '../../../reuseable/form/inputs/ValidatedInput.vue';
import {
    Dialog,
    DialogPanel,
    DialogTitle,
    Listbox,
    ListboxButton,
    ListboxLabel,
    ListboxOption,
    ListboxOptions,
    TransitionChild,
    TransitionRoot
} from '@headlessui/vue';
import { XMarkIcon, ChevronUpDownIcon } from '@heroicons/vue/24/outline';
import { useVuelidate } from '@vuelidate/core';
const documentSizes = ref([
    { id: 1, name: 'A4', type: 'Full Page', width: 8.27, height: 11.69, width_unit: 'in', height_unit: 'in' },
    { id: 2, name: 'A5', type: 'Full Page', width: 5.83, height: 8.27, width_unit: 'in', height_unit: 'in' },
    { id: 3, name: '58mm', type: 'Receipt', width: 58, height: 58, width_unit: 'mm', height_unit: 'mm' },
    { id: 4, name: '80mm', type: 'Receipt', width: 80, height: 150, width_unit: 'mm', height_unit: 'mm' },
    { id: 5, name: 'Small', type: 'Label', width: 30, height: 20, width_unit: 'mm', height_unit: 'mm' },
    { id: 6, name: 'Medium', type: 'Label', width: 70, height: 36, width_unit: 'mm', height_unit: 'mm' },
    { id: 7, name: 'Large', type: 'Label', width: 102, height: 152, width_unit: 'mm', height_unit: 'mm' },
    { id: 8, name: 'Custom', type: 'Custom', width: 5.27, height: 9.2, width_unit: 'in', height_unit: 'in' }
]);

const entityTypes = [
    { id: 1, name: 'Work Order' },
    { id: 2, name: 'Sale' },
    { id: 3, name: 'Inventory' },
    { id: 4, name: 'Quote' },
    { id: 4, name: 'Invoice' }
];

const printerTypes = [
    { id: 1, name: 'Receipt' },
    { id: 2, name: 'Label' },
    { id: 3, name: 'Full Page' }
];
const showHeightAndWidthInputs = ref(false);

const closeDrawer = () => {
    Object.assign(model, initialStates());
    validation_errors.value = {};
    v$.value.$reset();
    emit('close');
};

function initialStates() {
    return {
        id: null,
        name: '',
        html: '',
        type:'print',
        metadata: {
            size: 'A4',
            printer_type: 'Full Page',
            entity_type: 'Work Order',
            height_unit: 'in',
            width_unit: 'in',
            height: 11.69,
            width: 8.27,
        }
    };
}

const model = reactive(initialStates());

const filteredDocumentSizes = computed(() => {
    return documentSizes.value.filter(size => size.type === model.metadata.printer_type || size.type === 'Custom');
});

watch(() => model.metadata.printer_type, (newVal) => {
    const filteredSizes = filteredDocumentSizes.value;
        if (filteredSizes.length > 0 &&  !props.selectedType) {
            const firstSize = filteredSizes[0];
            model.metadata.size = firstSize?.name;
            model.metadata.width = firstSize?.width;
            model.metadata.height = firstSize?.height;
            model.metadata.width_unit = firstSize?.width_unit;
            model.metadata.height_unit = firstSize?.height_unit;
            showHeightAndWidthInputs.value = firstSize.name === 'Custom';
        }
}, { immediate: true });

watch(() => model.metadata.size, (newVal) => {
    const selectedSize = documentSizes.value.find(size => size.name === newVal);
    if (newVal === 'Custom') {
        showHeightAndWidthInputs.value = true;
    } else {
        model.metadata.width = selectedSize?.width;
        model.metadata.height = selectedSize?.height;
        model.metadata.width_unit = selectedSize?.width_unit;
        model.metadata.height_unit = selectedSize?.height_unit;
        showHeightAndWidthInputs.value = false;
    }
}, { immediate: true });

watch(() => props.selectedType, (newVal) => {
    if (newVal?.id) {
        Object.assign(model, newVal);
        if (newVal.metadata?.size) {
            const selectedSize = documentSizes.value.find(size => size.name === newVal.metadata.size);
            if (newVal.metadata.size === 'Custom') {
                showHeightAndWidthInputs.value = true;
            } else if (selectedSize) {
                model.metadata.width = selectedSize?.width;
                model.metadata.height = selectedSize?.height;
                model.metadata.width_unit = selectedSize?.width_unit;
                model.metadata.height_unit = selectedSize?.height_unit;
                showHeightAndWidthInputs.value = false;
            }
        }
    }
}, { immediate: true });

const rules = computed(() => ({
    name: { required: helpers.withMessage('Name is required', required) },
}));

const v$ = useVuelidate(rules, model);
const validation_errors = ref({});

const handleSubmit = async () => {
    const result = await v$.value.$validate();
    if (result) {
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
};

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

