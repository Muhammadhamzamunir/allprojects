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
                                                        class="text-base font-semibold leading-6 text-gray-900">Task
                                                    </DialogTitle>
                                                    <p class="text-sm text-gray-500">Add task details </p>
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
                                            <div class="grid grid-cols-1 gap-6 border-gray-900/10 pb-4 md:grid-cols-2">
                                                <div class="sm:col-span-1">
                                                    <ValidatedInput type="text"
                                                                    name="title" :isRequired="true"
                                                                    label="Title"   :client-validation-errors="v$.title.$errors"
                                                                    v-model="model.title"
                                                                    :validation-errors="validation_errors?.title"/>
                                                </div>
                                                <div class="sm:col-span-1">
                                                    <label for="lead_comment"
                                                           class="block text-sm font-medium leading-6 text-gray-900">Due Date <span  class="text-red-600 text-[15px]">*</span></label>
                                                    <div class="mt-2.5">
                                                        <VueDatePicker time-picker-inline :enable-time-picker="false"  v-model="model.due_date" :format="format"  placeholder=""></VueDatePicker>
                                                    </div>
                                                    <template v-if="validation_errors.due_date">
                                                        <p v-for="error in validation_errors.due_date" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                    </template>
                                                    <template v-if="v$.due_date.$errors">
                                                        <p v-for="error in v$.due_date.$errors" :key="error" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                                    </template>
                                                </div>
                                                <div class="sm:col-span-full sm:col-start-1">
                                                    <label for="lead_comment"
                                                           class="block text-sm font-medium leading-6 text-gray-900">Description</label>
                                                    <div class="mt-2.5">
                                                    <textarea v-model="model.description" name="description" rows="3"
                                                              class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                    </div>
                                                </div>
                                                <div class="sm:col-span-1 sm:col-start-1">
                                                    <label for="employee"
                                                           class="block text-sm font-medium leading-6 text-gray-900">Assigned By</label>
                                                    <div class="mt-2.5">
                                                        <Listbox class="pr-2 pb-2" as="div" v-model="model.created_by">
                                                            <div class="relative mt-2">
                                                                <ListboxButton
                                                                    class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                <span class="block truncate">{{
                                                                        (model.created_by?.full_name || 'None')
                                                                    }}</span>
                                                                    <span
                                                                        class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                                    <ChevronUpDownIcon class="h-5 w-5 text-gray-400"
                                                                                       aria-hidden="true" />
                                                                </span>
                                                                </ListboxButton>

                                                                <transition
                                                                    leave-active-class="transition ease-in duration-100"
                                                                    leave-from-class="opacity-100"
                                                                    leave-to-class="opacity-0">
                                                                    <ListboxOptions
                                                                        class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                        <ListboxOption as="template"
                                                                                       v-for="(employee, key) in employees" :key="key"
                                                                                       :value="employee" v-slot="{ active, selected }">
                                                                            <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative group cursor-default select-none py-2 pl-3 pr-9']">
                                                                                <div class="flex items-center gap-2">
                                                                                    <img v-if="employee?.image?.content " :src="employee?.image?.content " alt="" class="inline-flex object-cover h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                                                                                    <span v-if="!employee?.image?.content " class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                                                                                 <span class="text-xs font-medium leading-none text-white p-1">{{employee?.name_prefix ?? 'WC' }}</span>
                                                                                </span>
                                                                                    <div>
                                                                                     <span :class="[selected ? 'font-semibold' : 'font-medium', 'block truncate font-medium']">
                                                                                  {{(employee.full_name) }}
                                                                              </span>
                                                                                        <p class=" text-xs text-gray-600 group-hover:text-white " :class="[active ? 'text-white': '']" aria-hidden="true">{{ (employee?.role?.name)}}</p>

                                                                                    </div>
                                                                                </div>
                                                                                <span v-if="selected"
                                                                                      :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                                                <CheckIcon class="h-5 w-5"
                                                                                           aria-hidden="true" />
                                                                            </span>
                                                                            </li>
                                                                        </ListboxOption>
                                                                    </ListboxOptions>
                                                                </transition>
                                                            </div>
                                                        </Listbox>
                                                    </div>
                                                </div>
                                                <div class="sm:col-span-1 " v-has-permission="'assign-tasks'">
                                                    <label for="employee"
                                                           class="block text-sm font-medium leading-6 text-gray-900">Assigned To</label>
                                                    <div class="mt-2.5">
                                                        <Listbox class="pr-2 pb-2" as="div" v-model="model.assigned">
                                                            <div class="relative mt-2">
                                                                <ListboxButton
                                                                    class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                <span class="block truncate">{{
                                                                        (model.assigned?.full_name || 'None')
                                                                    }}</span>
                                                                    <span
                                                                        class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                                    <ChevronUpDownIcon class="h-5 w-5 text-gray-400"
                                                                                       aria-hidden="true" />
                                                                </span>
                                                                </ListboxButton>

                                                                <transition
                                                                    leave-active-class="transition ease-in duration-100"
                                                                    leave-from-class="opacity-100"
                                                                    leave-to-class="opacity-0">
                                                                    <ListboxOptions
                                                                        class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                        <ListboxOption as="template" :value="null"
                                                                                       v-slot="{ active, selected }">
                                                                            <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                                                    <div class="flex items-center">
                                                                                <span
                                                                                    :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{
                                                                                        ('None') }}</span>
                                                                                                    </div>
                                                                                <span v-if="selected" :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                                                <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                            </span>
                                                                            </li>
                                                                        </ListboxOption>
                                                                        <ListboxOption as="template"
                                                                                       v-for="(employee, key) in employees" :key="key"
                                                                                       :value="employee" v-slot="{ active, selected }">
                                                                            <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default group select-none py-2 pl-3 pr-9']">
                                                                            <div class="flex items-center gap-2">
                                                                                <img v-if="employee?.image?.content " :src="employee?.image?.content " alt="" class="inline-flex object-cover h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                                                                                <span v-if="!employee?.image?.content " class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                                                                                 <span class="text-xs font-medium leading-none text-white p-1">{{employee?.name_prefix ?? 'WC' }}</span>
                                                                                </span>
                                                                                <div>
                                                                                     <span :class="[selected ? 'font-semibold' : 'font-medium', 'block truncate font-medium']">
                                                                                  {{(employee.full_name) }}
                                                                              </span>
                                                                                    <p class=" text-xs text-gray-600 group-hover:text-white " :class="[active ? 'text-white': '']" aria-hidden="true">{{ (employee?.role?.name)}}</p>

                                                                                </div>
                                                                            </div>

                                                                                <span v-if="selected" :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                                                <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                            </span>
                                                                            </li>
                                                                        </ListboxOption>
                                                                    </ListboxOptions>
                                                                </transition>
                                                            </div>
                                                        </Listbox>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Action buttons -->
                                    <div class="flex-shrink-0 border-t border-gray-200 px-4 py-5 sm:px-6">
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
import { ref, watch, computed, reactive, inject} from 'vue'
import ValidatedInput from "../reuseable/form/inputs/ValidatedInput.vue";
import {
    Dialog,
    DialogPanel,
    DialogTitle,
    Listbox, ListboxButton,
    ListboxOption, ListboxOptions,
    TransitionChild,
    TransitionRoot
} from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import store from "../../store/index.js";
import VueDatePicker from "@vuepic/vue-datepicker";
import {helpers, required} from "@vuelidate/validators";
import {useVuelidate} from "@vuelidate/core";
import {CheckIcon, ChevronUpDownIcon} from "@heroicons/vue/20/solid/index.js";
const props = defineProps(['open', 'action','task'])
const emit = defineEmits(['close','task']);
const validation_errors = ref({});
let employees = computed(() => store.state.users.data);
let user = computed(()=>  store.state.user.data)
const closeDrawer = () => {
    Object.assign(model, initialStates());
    validation_errors.value={}
    v$.value.$reset()
    emit('close');
}

function initialStates() {
    return {
        id: null,
        title: null,
        description: null,
        assigned: null,
        created_by: null,
        due_date: null,
        completed: false,
        work_order_id:null
    }
}
const model = reactive(initialStates())
const rules = computed(() => {
    return {
        title: { required: helpers.withMessage('Title is required', required) },
        due_date: { required: helpers.withMessage('Due date is required', required) },
    };
});
const v$ = useVuelidate(rules, model)
watch(
    () => props.open,
    (newVal, oldVal) => {
        if(newVal && !props.task){
            model.created_by = user.value
        }
    },
    { immediate: true });

const format = (date) => {
    const day = date.getDate();
    const month = date.getMonth() + 1;
    const year = date.getFullYear();
    model.due_date = `${month}/${day}/${year}`
    return  `${day}/${month}/${year}`;
}
watch(user, (newVal, oldVal)=>{
    if(newVal && !props.task){
        model.created_by = newVal
    }
},{ immediate: true })

watch(()=>props.task, (newVal,oldVal)=>{
    if(newVal){
        Object.assign(model,newVal)
        model.created_by = newVal.assigned_by ?? user.value
        model.assigned = newVal.assigned_to ?? null
        model.work_order_id = newVal?.work_order?.id

    }
},{ immediate: true })
async function saveDiscount(){
    const result = await v$.value.$validate();
    if (result) {
        if(props.action === 'workorder'){
            emit('task', JSON.parse(JSON.stringify(model)));
            closeDrawer()
        }else{
            store.dispatch('task/createTask', model).then( ({data}) => {
                store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
                closeDrawer()
            }).catch(error => {
                if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
                    let errors = error.response.data.errors;
                    validation_errors.value = {
                        ...JSON.parse(JSON.stringify(errors))
                    }
                    store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
                } else {
                    console.error('Error:', error.message || 'Unknown error');
                }
                store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
            });
        }

    }
}
const saveButtonRef = ref();
const checkPermission = inject('checkPermission')
watch(()=>props.open,  (newVal,oldVal)=>{
    const hasCreatePermission = checkPermission('create-tasks');
    const hasEditPermission = checkPermission('edit-tasks');
    const hasTaskData = props.task;
    if (newVal) {
        if (hasCreatePermission && hasEditPermission) {
            saveButtonRef.value = true;
        }
        else if (hasCreatePermission && (typeof hasTaskData ==='object' ? Object.keys(hasTaskData).length === 0 : !hasTaskData)  ) {
            saveButtonRef.value = true;
        }
        else if (hasEditPermission && (typeof hasTaskData ==='object' ? Object.keys(hasTaskData).length > 0 : hasTaskData)) {
            saveButtonRef.value = true;
        }
        else {
            saveButtonRef.value = false;
        }
    }

})
</script>
