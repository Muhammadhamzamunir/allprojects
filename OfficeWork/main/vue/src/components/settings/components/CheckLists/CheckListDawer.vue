<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30" @close="closeDrawer">
            <div class="fixed inset-0" />
            <div class="fixed inset-0 overflow-hidden">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                        <TransitionChild as="template" enter="transform transition ease-in-out duration-500 sm:duration-700" enter-from="translate-x-full" enter-to="translate-x-0" leave="transform transition ease-in-out duration-500 sm:duration-700" leave-from="translate-x-0" leave-to="translate-x-full">
                            <DialogPanel class="pointer-events-auto w-screen max-w-2xl">
                                <form @submit.prevent="handleSubmit" class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl">
                                    <div class="flex-1">
                                        <!-- Header -->
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle class="text-base font-semibold leading-6 text-gray-900">Checklist</DialogTitle>
                                                    <p class="text-sm text-gray-500">Create and customize your checklist with items.</p>
                                                </div>
                                                <div class="flex h-7 items-center">
                                                    <button type="button" class="relative text-gray-400 hover:text-gray-500" @click="closeDrawer">
                                                        <span class="absolute -inset-2.5" />
                                                        <span class="sr-only">Close panel</span>
                                                        <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 gap-x-6 gap-y-4 sm:max-w-full px-6 py-6 sm:grid-cols-6">
                                            <div class="sm:col-span-3">
                                                <ValidatedInput type="text"
                                                                name="checklist_name"
                                                                label="Type"
                                                                placeholder="i.e: New Mobile"
                                                                :isRequired="true"
                                                                v-model="selectedChecklist.type"
                                                                :validation-errors="validation_errors.branch_name"
                                                                :client-validation-errors="v$.type.$errors"
                                                />
                                            </div>

                                            <div v-for="(group, groupIndex) in selectedChecklist.groups" :key="groupIndex" class="sm:col-span-6 border border-gray-300 min-h-64 pb-4">
                                                <div class="bg-gray-50 flex justify-between py-2 px-2">
                                                    <input type="text"
                                                           v-model="selectedChecklist.groups[groupIndex].name"
                                                           class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                           placeholder="List Name" />
                                                    <button type="button" @click="removeGroup(groupIndex)" v-tooltip="'Remove'">
                                                        <XMarkIcon class="h-5 w-5 ml-2 text-red-500 font-bold" aria-hidden="true" />
                                                    </button>
                                                </div>
                                                <div class="flex gap-2 px-2">
                                                    <button type="button" class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500 mt-2 pr-3 border-r border-gray-300" @click="addGroup(groupIndex)">+ Add List Group</button>
                                                    <button type="button" class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500 mt-2" @click="addItemOutsideGroup(groupIndex)">+ Add List Item</button>
                                                </div>
                                                <div v-for="(checklistGroup, checklistGroupIndex) in group.groups" :key="checklistGroupIndex" class="px-4 mt-3">
                                                    <div v-if="checklistGroup.is_type_of === 'group'">
                                                        <div class="px-3 flex">
                                                            <input type="text"
                                                                   v-model="selectedChecklist.groups[groupIndex].groups[checklistGroupIndex].name"
                                                                   class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                                   placeholder="List Group" />
                                                            <button type="button" @click="removeChecklistGroup(groupIndex, checklistGroupIndex)" v-tooltip="'Remove'">
                                                                <XMarkIcon class="h-5 w-5 ml-2 text-red-500 font-bold" aria-hidden="true" />
                                                            </button>
                                                        </div>
                                                        <div v-for="(item, itemIndex) in checklistGroup.items" :key="itemIndex">
                                                            <div class="flex justify-between px-2 mx-8 py-2 my-1 hover:bg-gray-100 rounded border-l-4 border-gray-400 mb-3">
                                                                <input type="text"
                                                                       v-model="selectedChecklist.groups[groupIndex].groups[checklistGroupIndex].items[itemIndex].name"
                                                                       class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                                       placeholder="Group Item" />
                                                                <button type="button" @click="removeItem(groupIndex, checklistGroupIndex, itemIndex)" v-tooltip="'Remove'">
                                                                    <XMarkIcon class="h-5 w-5 ml-2 text-red-500 font-bold" aria-hidden="true" />
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <button type="button" class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500 mx-8" @click="addItem(groupIndex, checklistGroupIndex)">+ Add Group Item</button>
                                                    </div>
                                                    <div v-if="checklistGroup.is_type_of === 'item'">
                                                        <div class="flex justify-between px-2 mx-8 py-2 my-1 hover:bg-gray-100 rounded border-l-4 border-gray-400 mb-3">
                                                            <input type="text"
                                                                   v-model="selectedChecklist.groups[groupIndex].groups[checklistGroupIndex].name"
                                                                   class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                                   placeholder="List Item" />
                                                            <button type="button" @click="removeItemOutsideGroup(groupIndex, checklistGroupIndex)" v-tooltip="'Remove'">
                                                                <XMarkIcon class="h-5 w-5 ml-2 text-red-500 font-bold" aria-hidden="true" />
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex gap-2 px-6">
                                            <button type="button" class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500 mb-10" @click="addTitle">+ Add New List</button>
                                        </div>
                                    </div>

                                    <!-- Action buttons -->
                                    <div class="flex-shrink-0 border-t border-gray-200 px-4 py-5 sm:px-6">
                                        <div class="flex justify-end space-x-3">
                                            <button type="button" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50" @click="closeDrawer">Cancel</button>
                                            <button type="submit" v-show="saveButtonRef" class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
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
import {ref, watch, computed, reactive, inject} from 'vue'
import {helpers, required} from "@vuelidate/validators";
import {useVuelidate} from "@vuelidate/core";
import ValidatedInput from '../../../reuseable/form/inputs/ValidatedInput.vue'
import {
    Dialog,
    DialogPanel,
    DialogTitle,
    TransitionChild,
    TransitionRoot
} from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import store from '../../../../store/index.js'
const props = defineProps(['open'])
const emit = defineEmits(['close'])
function initialStates(){
    return {
      id:null,
      type:'',
       groups:[
         {
              name:'',
                groups:[ {
                   name:'',
                    is_type_of:'group',
                    items:[
                       {
                           id: Date.now(),
                           name: '',
                           is_type_of:'item',
                           status: '',
                           users: [],
                           remarks: '',
                           service: '',
                       }
                    ]
                }]
            },
            {
            name:'',
            groups:[

            ]
            }
        ],


    }
}

const selectedChecklist = reactive(initialStates())
const validation_errors = ref({})
const rules = computed(() => ({
    type: {required:helpers.withMessage('Type is required', required)},
}))
const v$ = useVuelidate(rules, selectedChecklist)

watch(
    () => store.state.checklists.checklist,
    (newVal) => {
        if (newVal?.id) {
            Object.assign(selectedChecklist, newVal)
        }
    },
    { immediate: true }
)

function closeDrawer() {

    Object.assign(selectedChecklist, initialStates())
    validation_errors.value = {};
    v$.value.$reset();
    emit('close');
}

function addGroup(groupIndex) {
    selectedChecklist.groups[groupIndex].groups.unshift({
        id: Date.now(),
        name: '',
        is_type_of: 'group',
        items: []
    })
}

function removeGroup(groupIndex) {
    selectedChecklist.groups.splice(groupIndex, 1)
}

function addItem(groupIndex, checklistGroupIndex = null) {
    const targetGroup = checklistGroupIndex === null
        ? selectedChecklist.groups[groupIndex]
        : selectedChecklist.groups[groupIndex].groups[checklistGroupIndex]

    targetGroup.items.push({
        id: Date.now(),
        name: '',
        is_type_of:'item',
        status: '',
        users: [],
        remarks: '',
        service: '',
    })
}

function removeItem(groupIndex, checklistGroupIndex = null, itemIndex = null) {
    const targetGroup = checklistGroupIndex === null
        ? selectedChecklist.groups[groupIndex]
        : selectedChecklist.groups[groupIndex].groups[checklistGroupIndex]

    if (itemIndex !== null) {
        targetGroup.items.splice(itemIndex, 1)
    }
}

function removeChecklistGroup(groupIndex, checklistGroupIndex) {
    selectedChecklist.groups[groupIndex].groups.splice(checklistGroupIndex, 1)
}

function addTitle() {
    selectedChecklist.groups.push({
        id: Date.now(),
        name: '',
        groups: [],
        is_type_of: 'group'
    })
}
function addItemOutsideGroup (index) {
    selectedChecklist.groups[index].groups.unshift({
        id: Date.now(),
        name: '',
        is_type_of:'item',
        status: '',
        users: [],
        remarks: '',
        service: '',
    })
}
function removeItemOutsideGroup (index, itemIndex) {
    selectedChecklist.groups[index].groups.splice(itemIndex, 1)
}

async function handleSubmit() {
    const  result = await v$.value.$validate();
    if (result) {
    store.dispatch('checklists/updateOrCreate', selectedChecklist).then( ({data}) => {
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
        store.dispatch('notification/showErrorNotification', { message: 'Error creating Checklist' }, { root: true });
    });}
}
const checkPermission = inject('checkPermission')
const saveButtonRef = ref();

watch([()=>props.open, selectedChecklist],  (newVal,oldVal)=>{
    const hasCreatePermission = checkPermission('create-checklists');
    const hasEditPermission = checkPermission('edit-checklists');
    const hasID = selectedChecklist.id;
    if (newVal) {
        if (hasCreatePermission && hasEditPermission) {
            saveButtonRef.value = true;
        }
        else if (hasCreatePermission &&  !hasID) {
            saveButtonRef.value = true;
        }
        else if (hasEditPermission &&  hasID) {
            saveButtonRef.value = true;
        }
        else {
            saveButtonRef.value = false;
        }
    }

})
</script>



