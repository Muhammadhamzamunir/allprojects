<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30"  @close="close">
            <div class="fixed inset-0" />
            <div class="fixed inset-0 overflow-hidden">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                        <TransitionChild as="template" enter="transform transition ease-in-out duration-500 sm:duration-700" enter-from="translate-x-full" enter-to="translate-x-0" leave="transform transition ease-in-out duration-500 sm:duration-700" leave-from="translate-x-0" leave-to="translate-x-full">
                            <DialogPanel class="pointer-events-auto w-screen max-w-2xl">
                                <div class="flex  h-full flex-col overflow-y-scroll bg-white shadow-xl">
                                    <div class="flex-1">
                                        <!-- Header -->
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle class="text-base font-semibold leading-6 text-gray-900">Base Salary</DialogTitle>
                                                    <p class="text-sm text-gray-500">Add base salary for employee.</p>
                                                </div>
                                                <div class="flex h-7 items-center">
                                                    <button type="button" class="relative text-gray-400 hover:text-gray-500" @click="close">
                                                        <span class="absolute -inset-2.5" />
                                                        <span class="sr-only">Close panel</span>
                                                        <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                                    </button>
                                                </div>
                                            </div>

                                        </div>

                                        <!-- Divider container -->
                                        <div class="space-y-6 sm:space-y-0 sm:divide-gray-200 sm:py-0">
                                            <!-- GRN Details -->
                                            <div class="mb-2 grid grid-cols-1 gap-y-6 gap-x-6  sm:grid-cols-6 px-6 py-6">
                                                <div class="sm:col-span-full">
                                                    <label for="Frequency" class="block text-sm font-medium leading-6 text-gray-900">Salary Type</label>
                                                    <div class="mt-2.5 flex space-x-4">
                                                        <label v-for="type in payFrequencies" :key="type.value" class="flex items-center">
                                                            <input type="radio" name="Frequency" :value="type.value" v-model="model.salary_type" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                                            <span class="ml-3 text-sm/6 flex font-medium text-gray-900 whitespace-nowrap">{{ (type.name) }}</span>
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="sm:col-span-3">
                                                    <label for="employee" class="block text-sm font-medium leading-6 text-gray-900">Calculation Day <span class="text-red-600 text-[15px]">*</span></label>

                                                    <select id="role"   v-model="model.calculation_day" name="calculation_day"
                                                            :class="[v$.calculation_day.$errors.length > 0 || validation_errors?.calculation_day ? ' ring-red-300 focus:ring-red-500' : ' ring-gray-300 focus:ring-indigo-600']"
                                                            class="mt-2.5 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset  focus:ring-2 sm:text-sm sm:leading-6">
                                                        <option v-for="day in calculationDays"  :value="day.value" :key="day.value" >
                                                            {{ (day.name) }} </option>
                                                    </select>
                                                    <template v-if="validation_errors?.calculation_day">
                                                        <p v-for="error in validation_errors?.calculation_day"  class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                    </template>
                                                    <template v-if="v$.calculation_day.$errors.length > 0">
                                                        <p v-for="error in v$.calculation_day.$errors"  class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                                    </template>
                                                </div>
                                                <div class="sm:col-span-3">
                                                   <ValidatedInput type="number" name="base_salary" :isRequired="true"  label="Base Salary" placeholder="" v-model="model.base_salary" :client-validation-errors="v$.base_salary.$errors" :validation-errors="validation_errors?.base_salary" />
                                                </div>
                                                <div class="sm:col-span-6 sm:col-start-1">
                                                    <label for="lead_comment"
                                                           class="block text-sm font-medium leading-6 text-gray-900">Description</label>
                                                    <div class="mt-2">
                                                    <textarea v-model="model.description" name="lead_comment" rows="3"
                                                              class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                    </div>
                                                </div>
                                                <div class="sm:col-span-full flex gap-2  ">
                                                    <div class="flex h-6 items-center">
                                                        <input name="active" v-model="model.allowed_overtime" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                                    </div>
                                                    <div class="text-sm leading-6 ">
                                                        <label for="active" class="font-medium text-gray-900">Overtime Allowed</label>
                                                        <p class="text-gray-500">Allow employee to apply for overtime</p>
                                                    </div>
                                                </div>

                                                <div v-if="model.allowed_overtime" class="sm:col-span-3">
                                                    <ValidatedInput type="number" name="overtime_hourly_rate" label="Overtime Hourly Rate" placeholder="" v-model="model.overtime_hourly_rate" :validation-errors="validation_errors?.base_salary"  />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex-shrink-0 flex-1 flex justify-end items-end  ">
                                        <div class="flex flex-1 justify-end space-x-3 border-t border-gray-200 px-4 py-5 sm:px-6">
                                            <button type="button"
                                                    class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                    @click="close">
                                                Cancel
                                            </button>
                                            <button type="button"  @click="saveBaseSalary"
                                                    class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                                Save
                                            </button>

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
import {computed, reactive, ref, watch} from 'vue'
import {
    Dialog,
    DialogPanel,
    DialogTitle,
    TransitionChild,
    TransitionRoot
} from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import store from "../../../../store/index.js";
import ValidatedInput from "../../../reuseable/form/inputs/ValidatedInput.vue";
import {useVuelidate} from "@vuelidate/core";
import { helpers, required} from "@vuelidate/validators";
const props = defineProps(['open','selectedBaseSalary', 'userID'])
const emit = defineEmits(['close'])
const user = computed(() => store.state.users.user);
const payFrequencies = ref([
    {id: 1, name: 'Monthly' , value: 'monthly'},
    {id: 2, name: 'Hourly', value: 'hourly'},
])
const calculationDaysArray = ref([
    { name: "1st day of month", value: "1st_day_of_month", type: "monthly" },
    { name: "15th of month", value: "15th_of_month", type: "monthly", },
    { name: "1st day of week", value: "1st_day_of_week", type: "hourly", },
    { name: "15th of month", value: "15th_of_month", type: "hourly", },
    { name: "1st day of month", value: "1st_day_of_month", type: "hourly", }
])
const calculationDays = computed(()=>{
    return calculationDaysArray.value.filter((item)=> model.salary_type === item.type);
})
watch()
function initialStates() {
    return {
        id: null,
        salary_type: payFrequencies.value[0].value,
        calculation_day: null,
        base_salary: null,
        allowed_overtime: false,
        overtime_hourly_rate: 0,
        description: null,
        employee_id: null,
    }
}
const rules = computed (() => ({
        base_salary: {required: helpers.withMessage('Base salary is required', required)},
        salary_type:  {required: helpers.withMessage('Salary type is required', required)},
      calculation_day: {required: helpers.withMessage('Calculation day is required', required)},
    })
);
let model = reactive(initialStates());
const v$ = useVuelidate(rules, model);
const validation_errors = ref({})
watch(()=>model.salary_type, (newVal)=>{
    if(newVal) model.calculation_day = null
})
const close = () => {
    emit('close')
    Object.assign(model,initialStates())
    validation_errors.value = {}
    v$.value.$reset();
}
watch(() => props.open, (newVal, oldVal) => {
    if(newVal && props.selectedBaseSalary){
        const { employee, ...baseSalaryWithoutEmployee } = props.selectedBaseSalary;
        Object.assign(model,baseSalaryWithoutEmployee)
    }else if(newVal){
        model.employee_id = store.state.users.user?.id;
    }
})
watch(model, (newVal, oldVal) => {
   if(!newVal.allowed_overtime){
       model.overtime_hourly_rate = 0
   }
})

async function saveBaseSalary(){
    const result = await v$.value.$validate();
    if(result){
        store.dispatch('baseSalary/createORUpdate', {...model, effective_month: JSON.stringify(model.effective_month), ending_month: JSON.stringify(model.ending_month), employee_id: props.userID}).then((res) => {
            store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
            validation_errors.value = {}
            close()
            store.dispatch('users/getUsers')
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
</script>
