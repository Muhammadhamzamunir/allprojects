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
                                <form @submit.prevent="addFormElement" class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl">
                                    <div class="flex-1">
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6 flex items-center justify-between">
                                            <div>
                                                <DialogTitle class="text-base font-semibold leading-6 text-gray-900">Field</DialogTitle>
                                                <p class="text-sm text-gray-500">Add or edit form field.</p>
                                            </div>
                                            <button type="button" class="text-gray-400 hover:text-gray-500" @click="closeDrawer">
                                                <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                            </button>
                                        </div>
                                        <div class="p-6 pb-0 space-y-4 sm:flex sm:items-center sm:space-x-10 sm:space-y-0">
                                            <div v-for="(tab, tabIdx) in tabs" :key="tab.name" class="flex items-center">
                                                <input
                                                    v-model="activeType"
                                                    :id="tab.name"
                                                    type="radio"
                                                    :value="tabIdx"
                                                    class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                                />
                                                <label :for="tab.name" class="ml-3 block text-sm/6 font-medium text-gray-900">
                                                    {{ tab.name }}
                                                </label>
                                                <span
                                                    v-if="activeType === tabIdx"
                                                    class="absolute inset-x-0 bottom-0 h-0.5 bg-indigo-500"
                                                ></span>
                                            </div>
                                        </div>
                                        <div v-if="activeType === 0" class="px-6 space-y-4">
                                            <div class="py-2">
                                                <label class="block text-sm font-medium leading-6 text-gray-900">Field <span  class="text-red-600 text-[15px]">*</span></label>
                                                <Listbox v-model="selectedSystemField" @update:modelValue="updateModelWithSystemField">
                                                    <div class="relative mt-2">
                                                        <ListboxButton class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                        <span class="block truncate">
                                                            {{ selectedSystemField ? (systemFields.find((item)=> item.value === selectedSystemField)?.name) : ('None') }}
                                                        </span>
                                                          <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                            <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                        </span>
                                                        </ListboxButton>

                                                        <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                            <ListboxOptions v-if="systemFields.length > 0" class="absolute z-30 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                <ListboxOption
                                                                    v-for="(field, key) in systemFields"
                                                                    :key="key"
                                                                    :value="field.value"
                                                                    :disabled="checkFiledExist(field)"
                                                                    v-slot="{ active, selected, disabled }"
                                                                >
                                                                    <template v-if="field.for === selectedSection">
                                                                        <li
                                                                            :class="[
                                                                                'relative cursor-default select-none py-2 pl-3 pr-9',
                                                                                active ? 'bg-indigo-600 text-white' : 'text-gray-900',
                                                                                disabled ? 'cursor-not-allowed opacity-60' : ''
                                                                            ]"
                                                                        >
                                                                            <span :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">
                                                                                {{ field.name }}
                                                                            </span>
                                                                            <span
                                                                                v-if="selected || checkFiledExist(field)"
                                                                                :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']"
                                                                            >
                                                                                <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                            </span>
                                                                        </li>
                                                                    </template>
                                                                </ListboxOption>
                                                            </ListboxOptions>
                                                        </transition>
                                                    </div>
                                                </Listbox>
                                                <p v-if="validationErrors?.systemField"  class="mt-2 text-sm text-red-600">{{ validationErrors?.systemField }}</p>
                                             <div class="pt-4">
                                             <ValidatedInput type="text" name="print_label" label="Print Label" v-model="model.print_label" :isDisabled="true" :validationErrors="validationErrors.print_label  ? [validationErrors.print_label] : []"/>
                                           </div> 
                                            </div>
                                            
                                        </div>

                                        <div v-if="activeType === 1" class="px-6 space-y-4 py-2">
                                            <ValidatedInput type="text" name="name" label="Field Name" v-model="model.label" :isRequired="true" :validationErrors="validationErrors.label  ? [validationErrors.label] : []"/>
                                            <div>
                                             <ValidatedInput type="text" name="print_label" label="Print Label" v-model="model.print_label" :isDisabled="true" :validationErrors="validationErrors.print_label  ? [validationErrors.print_label] : []"/>
                                           </div> 
                                            <div>
                                                <label class="block text-sm font-medium leading-6 text-gray-900">Field Type <span  class="text-red-600 text-[15px]">*</span></label>
                                                <Listbox v-model="model.type">
                                                    <div class="relative mt-2">
                                                        <ListboxButton class="relative w-full min-h-9  cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                            <span class="block truncate">
                                                                {{ model.type !== 'catalog'  ? (elementTypes.find((item)=> item.value === model.type)?.label) : ('Select') }}
                                                            </span>
                                                            <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                            <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                        </span>
                                                        </ListboxButton>

                                                        <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                            <ListboxOptions  class="absolute z-30 mt-1 max-h-44 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                <ListboxOption as="template" v-for="(field, key) in elementTypes" :key="key" :value="field.value" v-slot="{ active, selected }">
                                                                    <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                            <span :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">
                                                                                {{ (field.label) }}
                                                                            </span>
                                                                        <span v-if="selected" :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                                            <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                        </span>
                                                                    </li>
                                                                </ListboxOption>
                                                            </ListboxOptions>
                                                        </transition>
                                                    </div>
                                                </Listbox>
                                                <p v-if="validationErrors?.type" class="mt-2 text-sm text-red-600">{{ validationErrors?.type }}</p>
                                            </div>
                                            <div v-if="isAskForSelectTypeVisible">
                                                <label class="block text-sm font-medium leading-6 text-gray-900">Select Type <span  class="text-red-600 text-[15px]">*</span></label>
                                                <select v-model="valueAskForSelectType" class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                    <option value="options">Options</option>
                                                    <option value="catalog">Catalog</option>
                                                </select>
                                                <p v-if="validationErrors?.askForSelectTypeVisible" class="mt-2 text-sm text-red-600">{{ validationErrors?.askForSelectTypeVisible }}</p>
                                            </div>
                                            <div v-if="model.type === 'file'" class="pl-4">
                                                <label class="block text-sm font-medium text-gray-900">Allowed File Types</label>
                                                <input type="text" v-model="model.fileTypes" placeholder="e.g., .jpg, .png, .pdf" class="mt-2 text-gray-900 ring-gray-300  placeholder:text-gray-400 focus:ring-indigo-600 block w-full rounded-md border-0 py-1.5 pl-3 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6" />
                                            </div>
                                            <div v-if="(model.type === 'select' && selectTypeIsOptionType) || model.type === 'radio'|| model.type === 'checkbox'" class="pl-4">
                                                <label class="block text-sm font-medium text-gray-900">Options</label>
                                                <div v-for="(option, index) in model.options" :key="index" class="flex items-center space-x-2 mt-2 ">
                                                    <ValidatedInput label="" name="options" :isRequired="false" type="text" v-model="model.options[index]" class="flex-1"/>
                                                    <TrashIcon class="w-5 h-5 text-gray-500 cursor-pointer" v-if="model.options.length > 1" @click="removeOption(index)" />
                                                </div>
                                                <p v-if="validationErrors?.options" class="mt-2 text-sm text-red-600">{{ validationErrors.options }}</p>
                                                <button type="button" class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500 mt-4 cursor-pointer" @click="addOption">
                                                    + <span>Add Option</span>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="px-6" >
                                            <div class="py-2" v-if="['issues', 'catalog', 'accessories', 'service_detail', 'asset_location'].includes(model.type)">
                                                <label class="block text-sm font-medium leading-6 text-gray-900">Catalog</label>
                                                <select v-model="model.catalog_id" class="mt-2  block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                    <option v-for="(type, key) in catalogs" :key="key" :value="type.id">{{ type.name }}</option>
                                                </select>
                                                <p v-if="validationErrors?.catalog_id"  class="mt-2 text-sm text-red-600">{{ validationErrors?.catalog_id }}</p>
                                            </div>
                                            <div class="py-2">
                                                <label class="block text-sm font-medium leading-6 text-gray-900 ">Position</label>
                                                <select v-model="model.position" class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                    <option  key="1" value="1">1 Column</option>
                                                    <option  key="2" value="2">2 Column</option>
                                                    <option v-if="selectedSection === 'order_details'"  key="4" value="4">4 Column</option>
                                                </select>
                                            </div>
                                            <div class="py-2" v-if="['issues', 'catalog', 'accessories'].includes(model.type)">
                                                <label class="block text-sm font-medium leading-6 text-gray-900">Selection Type</label>
                                                <select v-model="model.is_single_select_catalog" class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                    <option :value="false" :disabled="model.type === 'service_detail' || model.type === 'asset_location'">Multi Select</option>
                                                    <option :value="true">Single Select</option>
                                                </select>
                                            </div>
                                            
                                            <div  class="py-2">
                                                <label class="block text-sm font-medium leading-6 text-gray-900 ">Required</label>
                                                <SwitchGroup as="div" class=" flex gap-2 items-center cursor-pointer mt-2">
                                                    <Switch  v-model="model.required"  :class="[model.required ? 'bg-indigo-600' : 'bg-gray-200', 'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2']">
                                                        <span class="sr-only">Use setting</span>
                                                        <span :class="[model.required ? 'translate-x-5' : 'translate-x-0', 'pointer-events-none relative inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out']">
                                                          <span :class="[model.required ? 'opacity-0 duration-100 ease-out' : 'opacity-100 duration-200 ease-in', 'absolute inset-0 flex h-full w-full items-center justify-center transition-opacity']" aria-hidden="true">
                                                            <svg class="h-3 cursor-pointer w-3 text-gray-400" fill="none" viewBox="0 0 12 12">
                                                              <path d="M4 8l2-2m0 0l2-2M6 6L4 4m2 2l2 2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                            </svg>
                                                          </span>
                                                          <span :class="[model.required ? 'opacity-100 duration-200 ease-in' : 'opacity-0 duration-100 ease-out', 'absolute inset-0 flex h-full w-full items-center justify-center transition-opacity']" aria-hidden="true">
                                                            <svg class="h-3 cursor-pointer w-3 text-indigo-600" fill="currentColor" viewBox="0 0 12 12">
                                                              <path d="M3.707 5.293a1 1 0 00-1.414 1.414l1.414-1.414zM5 8l-.707.707a1 1 0 001.414 0L5 8zm4.707-3.293a1 1 0 00-1.414-1.414l1.414 1.414zm-7.414 2l2 2 1.414-1.414-2-2-1.414 1.414zm3.414 2l4-4-1.414-1.414-4 4 1.414 1.414z" />
                                                            </svg>
                                                          </span>
                                                         </span>
                                                    </Switch>
                                                    <SwitchLabel  as="span" class="text-sm" >
                                                        <span class="block text-sm  text-gray-500">{{ model.required ? 'Yes' : 'No' }}</span>
                                                    </SwitchLabel>
                                                </SwitchGroup>
                                            </div>
                                      <div class="py-2" v-if="selectedSection !== 'order_details'">
                                          <label class="block text-sm font-medium leading-6 text-gray-900 ">Show on Work Order</label>
                                          <SwitchGroup as="div" class="flex gap-2 items-center cursor-pointer mt-2">
                                              <Switch  v-model="model.visible"  :class="[model.visible ? 'bg-indigo-600' : 'bg-gray-200', 'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2']">
                                                  <span class="sr-only">Use setting</span>
                                                  <span :class="[model.visible ? 'translate-x-5' : 'translate-x-0', 'pointer-events-none relative inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out']">
                                                              <span :class="[model.visible ? 'opacity-0 duration-100 ease-out' : 'opacity-100 duration-200 ease-in', 'absolute inset-0 flex h-full w-full items-center justify-center transition-opacity']" aria-hidden="true">
                                                                <svg class="h-3 cursor-pointer w-3 text-gray-400" fill="none" viewBox="0 0 12 12">
                                                                  <path d="M4 8l2-2m0 0l2-2M6 6L4 4m2 2l2 2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                                </svg>
                                                              </span>
                                                              <span :class="[model.visible ? 'opacity-100 duration-200 ease-in' : 'opacity-0 duration-100 ease-out', 'absolute inset-0 flex h-full w-full items-center justify-center transition-opacity']" aria-hidden="true">
                                                                <svg class="h-3 cursor-pointer w-3 text-indigo-600" fill="currentColor" viewBox="0 0 12 12">
                                                                  <path d="M3.707 5.293a1 1 0 00-1.414 1.414l1.414-1.414zM5 8l-.707.707a1 1 0 001.414 0L5 8zm4.707-3.293a1 1 0 00-1.414-1.414l1.414 1.414zm-7.414 2l2 2 1.414-1.414-2-2-1.414 1.414zm3.414 2l4-4-1.414-1.414-4 4 1.414 1.414z" />
                                                                </svg>
                                                              </span>
                                                    </span>
                                              </Switch>
                                              <SwitchLabel  as="span" class="text-sm" >
                                                  <span class="block text-sm  text-gray-500">{{ model.visible ? 'Yes' : 'No' }}</span>
                                              </SwitchLabel>
                                          </SwitchGroup>
                                      </div>

                                        </div>
                                    </div>
                                    <div class="border-t border-gray-200 px-4 py-5 flex justify-end">
                                        <button type="button" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-gray-300 hover:bg-gray-50" @click="closeDrawer">Cancel</button>
                                        <button type="submit" class="ml-3 rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Save</button>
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
import {ref, reactive, watch, computed} from 'vue';
import {
    Dialog,
    DialogPanel,
    DialogTitle, Listbox, ListboxButton, ListboxOption, ListboxOptions,
    Switch,
    SwitchGroup,
    SwitchLabel,
    TransitionChild,
    TransitionRoot
} from '@headlessui/vue';
import { XMarkIcon, TrashIcon } from '@heroicons/vue/20/solid';
import ValidatedInput from '../../../reuseable/form/inputs/ValidatedInput.vue';
import cloneDeep from 'lodash/cloneDeep';
import store from "../../../../store/index.js";
import {CheckIcon} from "@heroicons/vue/20/solid/index.js";
import ChevronUpDownIcon from "@heroicons/vue/24/outline/ChevronUpDownIcon.js";
const props = defineProps(['open', 'selectedField','selectedSection','formFields']);
const emit = defineEmits(['close', 'customField']);
const selectedSystemField = ref(null);
const catalogs = computed(()=>store.state.registery.data)
const formFields = computed(() => store.state.formCustomization.formFields);
const elementTypes = ref([
    { label: 'Text', value: 'text' },
    { label: 'Text Area', value: 'textarea' },
    { label: 'Password', value: 'password' },
    { label: 'Number', value: 'number' },
    { label: 'Hidden Field', value: 'hidden' },
    { label: 'Email', value: 'email' },
    // { label: 'File', value: 'file' },
    { label: 'Select', value: 'select' },
    { label: 'Checkbox', value: 'checkbox' },
    { label: 'Radio', value: 'radio' },
    { label: 'Phone', value: 'tel' },
    { label: 'Date', value: 'date' },
    { label: 'URL', value: 'url' },
    { label: 'Toggle', value: 'toggle' },
]);
const systemFields = ref ([
    // {
    //     id :  1,
    //     name:   'Deposit',
    //     for: 'assets',
    //     value:  { "label": "Deposit", "type": "number", "options": [ "" ], "required": false, "fileTypes": "", "isSystemField": true, "position" : 1 , "visible": false, },
    // },
    {
        id :  2,
        name:   'Location',
        for: 'assets',
        value:  { "label": "Location", "type": "asset_location", "options": [ "" ], "required": false, "fileTypes": "", "isSystemField": true, "position" : 1 , "visible": false,  "print_label": "{Assets Location}"},
    },
    {
        id :  3,
        name:   'Note(s)',
        for: 'assets',
        value:  { "label": "Note(s)", "type": "textarea", "options": [ "" ], "required": false, "fileTypes": "", "isSystemField": true, "position" : 2, "visible": false,  "print_label": "{Assets Note(s)}" },
    },
    {
        id :  4,
        name:   'Issues',
        for: 'assets',
        value: { "label": "Issues", "type": "issues", "options": [ "" ], "required": false, "fileTypes": "", "isSystemField": true, "position" : 2, "visible": false, "print_label": "{Assets Issues}" },
    },
    {
        id :  5,
        name:   'Accessories',
        for: 'assets',
        value: {"label": "Accessories", "type": "accessories", "options": [ "" ], "required": false, "fileTypes": "", "isSystemField": true, "position" : 2, "visible": false, "print_label": "{Assets Accessories}" },
    },
    {
        id : 6,
        name:   'Service Detail',
        for: 'assets',
        value:  { "label": "Service Detail", "type": "service_detail", "options": [ "" ], "required": false, "fileTypes": "", "isSystemField": true, "position" : 2, "visible": false, "print_label": "{Assets Service Detail}" },
     },
    ])
const tabs = [
    { name: "System Fields", current: true },
    { name: "Custom Fields", current: false },
];
const activeType = ref(0);
const stopTypeWatcher = ref(false)
const stopCatalogIDWatcher = ref(false)
function initialStates() {
    return { label: '', type: '', options: [''], required: false, fileTypes: '', isSystemField : false, position: 1, visible: false, print_label: '' };
}
const model = reactive(initialStates());

watch(()=>model.type, (newVal)=>{
    if (!(newVal === 'select' || newVal === 'radio'|| newVal === 'checkbox')){
        model.options = ['']
    }
})
watch(activeType, (newVal)=>{
    if(newVal === 0){
        model.isSystemField = true;
        model.type = selectedSystemField.value?.type
    }else{
        model.isSystemField = false;
        selectedSystemField.value ? model.type='text' : ''
    }
    isAskForSelectTypeVisible.value = false
})
watch(selectedSystemField,(newVal)=>{
    if(newVal) validationErrors.value.systemField = null
},{ deep: true })
watch(() => model.options, (newOptions) => {
        if (newOptions.every((option) => option.trim() !== "")) {
            validationErrors.value.options = null;
        }
    },{ deep: true });
watch(()=>model.label,(newVal)=>{
    if(newVal) validationErrors.value.label = null
},{ deep: true })

watch(()=>model.catalog_id,(newVal)=>{
    if(newVal) {
        if(!stopCatalogIDWatcher.value){
            model.is_single_select_catalog =  model.is_single_select_catalog  ??  false
        }
        validationErrors.value.catalog_id = null

    }else{
        delete model.is_single_select_catalog;
    }
    stopCatalogIDWatcher.value = false
},{ deep: true })

const isAskForSelectTypeVisible = ref(false);
const valueAskForSelectType = ref(false);
const selectTypeIsOptionType = ref(false);
watch(()=>model.type,(newVal)=>{
    if(newVal) {
        validationErrors.value.type = null
        if(!stopTypeWatcher.value){
            model.catalog_id = null
            delete model.is_single_select_catalog;
        }
        model.not_delete_able =   false;
        //We are doing this because initially we created the catalog as a separate field type, but later we changed it to a select dropdown
       if(newVal === 'select' || newVal === 'catalog') {
           isAskForSelectTypeVisible.value = true
       }else{
           isAskForSelectTypeVisible.value = false
       }
        stopTypeWatcher.value = false
    }
},{ deep: true })

const closeDrawer = () => {
    Object.assign(model, initialStates());
    activeType.value = 0;
    selectedSystemField.value = null
    model.catalog_id = null
    validationErrors.value = {}
    delete model.is_single_select_catalog
    selectTypeIsOptionType.value = false
    isAskForSelectTypeVisible.value = false
    valueAskForSelectType.value = null
    emit('close');
};

watch(()=>props.open, (newVal)=>{
    if(newVal && props.selectedField){
        stopTypeWatcher.value  = true
        if(props.selectedField.catalog_id){
            stopCatalogIDWatcher.value = true
        }
        Object.assign(model, cloneDeep(props.selectedField));
        if(props.selectedField.isSystemField){
            activeType.value = 0;
            selectedSystemField.value = systemFields.value.find((item) => item.value.label === props.selectedField.label)?.value || null;
        }else {
            activeType.value = 1;
        }
         //We are doing this because initially we created the catalog as a separate field type, but later we changed it to a select dropdown
        if(!props.selectedField.isSystemField &&  props.selectedField.type === 'catalog'){
            valueAskForSelectType.value = 'catalog';
        }else if(!props.selectedField.isSystemField &&  props.selectedField.type === 'select'){
            valueAskForSelectType.value = 'options';
        }
    }
    if(newVal){
        getCatalog()
    }
})
//We are doing this because initially we created the catalog as a separate field type, but later we changed it to a select dropdown
watch(valueAskForSelectType, (newVal)=>{
   if(newVal === 'catalog'){
       model.type = 'catalog';
       selectTypeIsOptionType.value = false
   }else if(newVal === 'options'){
       model.type = 'select';
       selectTypeIsOptionType.value = true
   }
   if(newVal){
      validationErrors.value.askForSelectTypeVisible = null
   }
})

const addOption = () => model.options.push('');
const removeOption = (index) => model.options.splice(index, 1);
const updateModelWithSystemField = () => {
    if (activeType.value === 0 && selectedSystemField.value) {
        const { position, required, ...rest } = selectedSystemField.value;
        Object.assign(model, rest);
    }
};
const validationErrors = ref({});
function addFormElement(){
    if(activeType.value === 1 &&  labelExist() ){
        validationErrors.value.label = 'Name is already taken.'
        return
    }
    if(activeType.value === 0 && labelExist()){
        validationErrors.value.systemField = 'Field is already taken.'
        return
    }
    if(activeType.value  === 0 && !selectedSystemField.value){
        validationErrors.value.systemField = 'Field is required.'
        return
    }

    if( (model.type === 'issues' || model.type=== 'catalog' || model.type === 'accessories' || model.type === 'service_detail' || model.type === 'asset_location') && !model.catalog_id){
        validationErrors.value.catalog_id = 'Catalog is required.'
        return
    }
    if(activeType.value === 1 && (model.label === '' || model.label === null ||model.label === undefined)){
        validationErrors.value.label = 'Field name is required.'
        return
    }
    if(activeType.value === 1 && (model.type === '' || model.type === null || model.type === undefined)){
        validationErrors.value.type = 'Field type is required.'
        return
    }
    if((model.type === 'select' || model.type === 'catalog') && !valueAskForSelectType.value){
        validationErrors.value.askForSelectTypeVisible = 'Select type is required.'
        return
    }
    if ((model.type === 'select' && selectTypeIsOptionType) || model.type === 'radio' || model.type === 'checkbox') {
        if (model.options.some(option => option.trim() === '')) {
            validationErrors.value.options = "Options cannot be empty.";
            return;
        }
    }
     if(model.type === 'asset_location' || model.type === 'service_detail') {
            model.is_single_select_catalog = true
        }
    emit('customField', {...model})
    closeDrawer()
}
function getCatalog(){
    store.dispatch('registery/getRegistery', '/registories?registry_type=custom&withoutchildren=true').then((res)=>{}).catch((err)=>{
        store.dispatch('notification/showErrorNotification', { message: 'Something Went Wrong' }, { root: true });
    })
}

function labelExist() {
    return !!props.formFields?.[props.selectedSection]?.filter((field)=> field.label !== props.selectedField?.label)?.some(item => item.label === model.label);
}

function checkFiledExist(field) {
    return !!props.formFields?.[props.selectedSection]?.filter((field)=> field.label !== props.selectedField?.label)?.some(item => item.label === field.value.label);
}

watch(() => model.label, (newVal) => {
     if(newVal){
        model.print_label = `{${props.selectedSection === 'assets' ? 'Assets' : 'Order Details'} ${newVal}}`
     }
})
</script>
