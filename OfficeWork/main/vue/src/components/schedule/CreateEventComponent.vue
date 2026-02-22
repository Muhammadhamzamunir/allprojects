<template>
    <TransitionRoot as="template" :show="show">
        <Dialog class="relative z-30" @close="close" style="z-index: 30">
            <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0" enter-to="opacity-100" leave="ease-in duration-200" leave-from="opacity-100" leave-to="opacity-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" />
            </TransitionChild>

            <div class="fixed inset-0 z-30 w-screen overflow-y-auto">
                <div class="flex min-h-full items-center justify-center p-4 px-6 text-center sm:p-0">
                    <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" enter-to="opacity-100 translate-y-0 sm:scale-100" leave="ease-in duration-200" leave-from="opacity-100 translate-y-0 sm:scale-100" leave-to="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                        <DialogPanel class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all w-full lg:max-w-5xl md:max-w-3xl sm:my-8  sm:p-6">
                            <div class="absolute right-0 top-0 hidden pr-4 pt-4 sm:block">
                                <button type="button" class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" @click="close">
                                    <span class="sr-only">Close</span>
                                    <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                </button>
                            </div>
                            <CardComponent class="mt-6 mx-3 p-6 bg-white">
                                <div class="w-full gap-x-4 bg-white ">
                                    <div class=" space-y-4 sm:space-y-4">
                                        <div class="space-y-8 grid grid-cols-4 gap-x-2  sm:space-y-0  sm:pb-0">

                                            <div class="  sm:pb-3">
                                                <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900 ">Order Type</label>
                                                <div class="mt-2.5">
                                                    <Listbox class=" w-full rounded-md" as="div" v-model="schedule_type">
                                                        <div class="relative mt-2">
                                                            <ListboxButton class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                <span class="block truncate">{{ (schedule_types?.find((item)=>item.id === schedule_type)?.name || 'None')  }}</span>
                                                                <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                          <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                        </span>
                                                            </ListboxButton>

                                                            <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                                <ListboxOptions class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                    <ListboxOption as="template" v-for="(type, key) in schedule_types" :key="key" :value="type.id" v-slot="{ active, selected }">
                                                                        <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                            <span :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{ (type.name) }}</span>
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
                                            <div class="  sm:pb-3">
                                                <label for="dueDate" class="block text-sm font-medium leading-6 text-gray-900 ">Scheduled</label>
                                                <div class="mt-2.5">
                                                    <VueDatePicker time-picker-inline  class="rounded-md" v-model="dueDate" :is-24="false" :clearable="false"  placeholder="Select Time"></VueDatePicker>
                                                </div>
                                            </div>

<!--                                            <div class="  sm:pb-3">-->
<!--                                                <label for="email" class="block text-sm font-medium leading-6 text-gray-900 ">Duration</label>-->
<!--                                                <div class="mt-2.5">-->
<!--                                                    <select id="duration" name="duration" autocomplete="duration" v-model="duration" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">-->
<!--                                                        <option>30 min</option>-->
<!--                                                        <option>45 min</option>-->
<!--                                                        <option>60 min</option>-->
<!--                                                        <option>90 min</option>-->
<!--                                                        <option>120 min</option>-->
<!--                                                    </select>-->
<!--                                                </div>-->
<!--                                            </div>-->
                                            <div class="sm:pb-3">
                                                <div class="flex align-center">
                                                    <ClockIcon class="h-6 w-5 mr-2 text-gray-400" aria-hidden="true" />
                                                    <label for="email" class="block text-sm font-medium leading-6 text-gray-900">Duration</label>
                                                </div>
                                                <div class="mt-2.5 grid grid-cols-12 rounded-md shadow-sm">
                                                    <input type="number" placeholder="hours" min="0" max="23"  v-model="duration.hours" autocomplete="given-name" class="col-span-6 w-full -ml-px block rounded-l-md  border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                    <input type="number" autocomplete="given-name" min="0" max="60" v-model="duration.minutes"  placeholder="minutes" class="col-span-6 w-full -ml-px block rounded-r-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                </div>
                                            </div>
                                            <div class="  sm:pb-6">
                                                <label for="country" class="block text-sm font-medium leading-6 text-gray-900 ">Assigned</label>
                                                <div class="mt-2.5">
                                                    <Listbox as="div" v-model="employee">
                                                        <div class="relative mt-2">
                                                            <ListboxButton class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                <span class="block truncate">{{ (employee?.full_name||'none') }}</span>
                                                                <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                          <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                        </span>
                                                            </ListboxButton>

                                                            <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                                <ListboxOptions class="absolute z-10 mt-1 max-h-44 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
<!--                                                                    <ListboxOption as="template" :value="null" v-slot="{ active, selected }">-->
<!--                                                                        <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">-->
<!--                                                                            <div class="flex items-center">-->
<!--                                                                                <span :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{ ('none') }}</span>-->
<!--                                                                            </div>-->
<!--                                                                            <span v-if="selected" :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">-->
<!--                                                                        <CheckIcon class="h-5 w-5" aria-hidden="true" />-->
<!--                                                                    </span>-->
<!--                                                                        </li>-->
<!--                                                                    </ListboxOption>-->
                                                                    <ListboxOption as="template" v-for="(employee, key) in employees" :key="key" :value="employee" v-slot="{ active, selected }">
                                                                        <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative group cursor-default select-none py-2 pl-3 pr-9']">
                                                                            <div class="flex items-center gap-2">
                                                                                <img v-if="employee?.image?.content " :src="employee?.image?.content " alt="" class="inline-flex object-cover h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                                                                                <span v-if="!employee?.image?.content " class="inline-flex min-h-7 min-w-7 max-h-7 max-w-7 items-center justify-center rounded-full bg-gray-500">
                                                                                 <span class="text-xs font-medium leading-none text-white p-1">{{employee?.name_prefix ?? 'WC' }}</span>
                                                                                </span>
                                                                                <div>
                                                                                    <div class="flex items-center gap-1">
                                                                                         <span :class="[selected ? 'font-semibold' : 'font-medium', 'block truncate font-medium']">
                                                                                          {{(employee.full_name) }}
                                                                                      </span>
                                                                                        <span
                                                                                            class="bg-gray-400 text-white rounded-full text-sm w-5 h-5 flex items-center justify-center"
                                                                                        >
                                                                                      {{ employee?.workorders_count }}
                                                                                    </span>

                                                                                    </div>
                                                                                    <p class=" text-xs text-gray-600 group-hover:text-white " :class="[active ? 'text-white': '']" aria-hidden="true">{{ (employee?.roles[0]?.name)}}</p>

                                                                                </div>
                                                                            </div>

                                                                            <span v-if="selected" :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-3']">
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
                                            <div class="col-span-2  sm:pb-6">
                                                <label for="location" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Location</label>
                                                <div class="mt-2.5 ">
                                                    <input type="text" name="location" id="location" v-model="location" autocomplete="given-name" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                </div>
                                            </div>
                                            <div class="col-span-2  sm:pb-3">
                                                <label for="street-address" class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5">Note</label>
                                                <div class="mt-2.5 ">
                                                    <textarea id="note" name="note" v-model="note"  rows="1" class="block w-full max-w-2xl rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex w-full flex-none gap-x-4 bg-white border-t border-gray-100 ">
                                <dl class="w-full grid grid-cols-1 text-sm leading-6 sm:grid-cols-2 gap-8">
                                    <CustomerComponent :statusGroups="leadsStatusGroups" :defaultStatus="defaultLeadStatus"></CustomerComponent>
                                    <ItemComponent></ItemComponent>
                                </dl>
                                </div>
                            </CardComponent>


                            <div class="mt-5 sm:mt-4  sm:flex sm:flex-row-reverse">
                                <button type="button" v-show="saveButtonRef" class="inline-flex w-full justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 sm:ml-3 sm:w-auto" @click="addSchedule">Save</button>
                                <button type="button" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto" @click="close">Cancel</button>
                            </div>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

<script setup>
import {computed, inject, ref, watch} from 'vue'
import {
    Dialog,
    DialogPanel,
    Listbox,
    ListboxButton, ListboxOption, ListboxOptions,
    TransitionChild,
    TransitionRoot
} from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import CardComponent from "../../layouts/CardComponent.vue"
import store from "../../store/index.js";
import ItemComponent from "../work-order/ItemComponent.vue";
import CustomerComponent from "../work-order/CustomerComponent.vue";
import {CheckIcon, ChevronUpDownIcon, ClockIcon} from "@heroicons/vue/24/outline/index.js";
import VueDatePicker from "@vuepic/vue-datepicker";
const props = defineProps([
    'show','selectedDate','selectedEmployee'
]);

const emit = defineEmits(['close'])
watch(() => props.show, (newval) => {
   if(newval) getStatusGroups()
})

let workorderStatusGroups = ref([]);
let defaultWorkorderStatus = ref(null);
let leadsStatusGroups = ref([]);
let defaultLeadStatus = ref(null);
function getStatusGroups (){
    store.dispatch('statusGroup/get', { url: `/status-groups?is_visible=true` }).then( res => {
        let data = res.data.data
        workorderStatusGroups.value = data.filter(item => item.groupable_type === 'work_order');
        defaultWorkorderStatus.value = workorderStatusGroups.value[0].statuses[1];

        leadsStatusGroups.value = data.filter(item => item.groupable_type === 'leads');
        defaultLeadStatus.value =  leadsStatusGroups.value[0].statuses[0];
    }).catch(error => {
        console.log(error);
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
}



watch(() => props.show, () => {
    store.dispatch('workorder/resetWorkOrder')
})
const close = () => {
    emit('close')
    employee.value = null
    store.dispatch('workorder/resetWorkOrder')
}


watch (() => props.selectedEmployee, (newVal, oldVal) => {
    if (newVal) {
        employee.value = newVal
    }
})
const user = computed(() => store.state.user.data);

const schedule_types = computed(() => store.state.workorder.order_types)

let employees = computed(() => store.state.employee.data)

let scheduled_status = computed(() => store.state.status.status)


const note = computed({
    get() {
        return store.state.workorder.data.note;
    },
    set(value) {
        store.state.workorder.data.note = value;
    }
});

const prevNote = computed({
    get() {
        return store.state.workorder.data.prevNote;
    },
    set(value) {
        store.state.workorder.data.prevNote = value;
    }
});


const employee = computed({
    get() {
        return store.state.workorder.data.employee;
    },
    set(value) {
        store.state.workorder.data.employee = value;
    }
});

const schedule_type = computed({
    get() {
        return store.state.workorder.data.order_type_id ?? schedule_types.value[0]?.id ?? null;
    },
    set(value) {
        store.state.workorder.data.order_type_id = value;
    }
});


const dueDate = computed({
    get() {
        return store.state.workorder.data.schedule_date ? new Date(formatDate(store.state.workorder.data.schedule_date))  : props.selectedDate ? props.selectedDate: new Date();
    },
    set(value) {
        store.state.workorder.data.schedule_date = value;
    }
});

const location = computed({
    get() {
        return store.state.workorder.data.location ?? '';
    },
    set(value) {
        store.state.workorder.data.location = value;
    }
});

const duration = computed({
    get() {
        return store.state.workorder.data.duration ?? {hours: '' , minutes: ''};
    },
    set(value) {
        store.state.workorder.data.duration = value;
    }
});
function formatDate(dateString) {
    if (typeof dateString !== "string") {
        return dateString;
    }
    if (!dateString.includes("T")) {
        return dateString;
    }
    let [datePart, timePart] = dateString.split("T");
    let [year, month, day] = datePart.split("-");
    let [hours, minutes, seconds] = timePart.split(":");
    seconds = seconds.split(".")[0];
    return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
}
function formatUTC(date) {
    return date;
}
function addSchedule(){
    store.state.workorder.data.type = 'Workorder';
    store.state.workorder.data.status = defaultWorkorderStatus.value;
    store.state.workorder.data.schedule_date = dueDate.value.toLocaleString() ?? new Date();
    store.state.workorder.data.delivery = store.state.workorder.data.delivery ?? '';
    if (note.value !== '' && note.value !== prevNote.value){
        store.dispatch('workorder/setActivity', { id: null, type: 'comment', metadata: { created_by: user.value, description: note.value, assigned: null, label:'Comment'}, created_at: new Date()  })
    }

    store.dispatch('workorder/createWorkorder').then(res => {
        store.dispatch('notification/showSuccessNotification', { message: 'Schedule created Successfully' }, { root: true });
        store.dispatch('workorder/againGetScheduleWorkorder');
        close();
    }).catch(error => {
        if (error.response && error.response.data && error.response.data.errors) {
            let errors = error.response.data.errors;
            const customerErrorPresent = Object.keys(errors).some(key => key.includes('lead'));
            if (customerErrorPresent){
                store.dispatch('notification/showErrorNotification', { message: 'Customer is Required' }, { root: true });
            }
        } else {
            console.error('Error:', error.message || 'Unknown error');
        }
    });


}
const checkPermission = inject('checkPermission')
const saveButtonRef = ref();
const work_order_id = computed(()=>store.state.workorder.data.id)
watch([()=>props.show , work_order_id],  (newVal,oldVal)=>{
    const hasCreatePermission = checkPermission('create-schedule-work-order');
    const hasEditPermission = checkPermission('edit-schedule-work-order');
    const hasID = work_order_id.value;
    if (props.show) {
        if (hasCreatePermission && hasEditPermission) {
            saveButtonRef.value = true;
        }
        else if (hasCreatePermission && !hasID ) {
            saveButtonRef.value = true;
        }
        else if (hasEditPermission && hasID) {
            saveButtonRef.value = true;
        }
        else {
            saveButtonRef.value = false;
        }

        if(schedule_types.value.length === 0){
            getOrderTypes()
        }
        getCustomFields();
    }

})
function getOrderTypes() {
    store.dispatch("workorder/getOrderTypes", )
        .then((res) => {
            if(res.data){
                store.state.workorder.data.order_type_id = null
                store.state.workorder.data.order_type_id = store.state.workorder.order_types[0].id;
            }
        })
        .catch((error) => {
            store.dispatch("notification/showErrorNotification", { message: "Something went wrong" }, { root: true });
        });
}
watch(()=> store.state.workorder.data.order_type_id, (newVal)=>{
    if(newVal){
        getCustomFields();
    }
})
function getCustomFields(){
    store.dispatch('formCustomization/getFormField', {url : `/customer-forms?custom_form_name=work_order&order_type_id=${schedule_type.value}`}).then(res => {
    }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    })
}
</script>
