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
                                <form @submit.prevent="handleSubmit"
                                    class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl">
                                    <div class="flex-1">
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle
                                                        class="text-base font-semibold leading-6 text-gray-900">Employee
                                                    </DialogTitle>
                                                    <p class="text-sm text-gray-500">Enter details to add a new employee account.</p>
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


                                        <div class="grid grid-cols-1 gap-x-6 gap-y-8 sm:max-w-full px-6 py-6 sm:grid-cols-6">
                                            <div class="sm:col-span-3">
                                                <ValidatedInput type="text" name="first_name" label="First Name"
                                                    placeholder="" v-model="userData.first_name" :isRequired="true"  :client-validation-errors="v$.first_name.$errors"
                                                    :validation-errors="validation_errors?.first_name" />
                                            </div>
                                            <div class="sm:col-span-3">
                                                <ValidatedInput type="text" name="last_name" label="Last Name"
                                                    placeholder=""
                                                    v-model="userData.last_name"
                                                    :validation-errors="validation_errors?.last_name" />
                                            </div>
                                            <div class="col-span-3">
                                                <ValidatedInput type="email" name="email" label="Email "
                                                    placeholder="" v-model="userData.email"
                                                    :isRequired="true" :client-validation-errors="v$.email.$errors"
                                                    :validation-errors="validation_errors?.email" />
                                            </div>
                                            <div class="col-span-3">
                                                <label class="block text-sm font-medium leading-6 text-gray-900">Phone </label>
                                                <MazPhoneNumberInput
                                                    v-model="userData.phone" size="sm" fetchCountry class="mt-2.5"
                                                    show-code-on-list block
                                                    :preferred-countries="['AU', 'FR', 'BE', 'DE', 'US', 'GB']"
                                                    :ignored-countries="['AC']" @update="phoneInputResults = $event" />
                                                <template v-if="validation_errors?.phone">
                                                    <p v-for="error in validation_errors?.phone"  class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                </template>
                                            </div>

                                            <div class="sm:col-span-3 ">
                                                <label for="Joining Date" class="block text-sm font-medium leading-6 text-gray-900 mb-2.5">Joining Date</label>
                                                <VueDatePicker :enable-time-picker="false"  v-model="userData.joining_date" :format="format"  placeholder=""></VueDatePicker>
                                            </div>

                                            <div class="sm:col-span-3 " >
                                                <label for="role" class="block text-sm font-medium leading-6 text-gray-900">Role <span class="text-red-600 text-[15px]">*</span></label>
                                                <select id="role"   v-model="userData.role" name="role"
                                                        :class="[v$.role.$errors.length > 0 || validation_errors?.role ? ' ring-red-300 focus:ring-red-500' : ' ring-gray-300 focus:ring-indigo-600']"
                                                        class="mt-2.5 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset  focus:ring-2 sm:text-sm sm:leading-6">
                                                    <option v-for="role in roles"  :value="role.name" :key="role.id" >
                                                        {{ $titleCase(role.name) }} </option>
                                                </select>
                                                <template v-if="validation_errors?.role">
                                                    <p v-for="error in validation_errors?.role"  class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                </template>
                                                <template v-if="v$.role.$errors.length > 0">
                                                    <p v-for="error in v$.role.$errors"  class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                                </template>
                                            </div>
                                            <div class="sm:col-span-3" @click="getBranches">
                                                <MultiSelectTagInput title="Locations" :data="branches" :activeItemsList="selectedLocationsList" @selectedItems="selectLocation" @removeItem="removeLocationFromList"/>
                                            </div>
                                            <div class="sm:col-span-full flex gap-2 ">
                                                <div class="flex h-6 items-center">
                                                    <input name="active" v-model="userData.is_active" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                                </div>
                                                <div class="text-sm leading-6">
                                                    <label for="active" class="font-medium text-gray-900">Active</label>
                                                    <p class="text-gray-500">Inactive users will not be able to login</p>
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
const props = defineProps(['open', 'user',])
const emit = defineEmits(['close']);
import store from "../../../../store/index.js";
import { required,helpers,email  } from '@vuelidate/validators'
import ValidatedInput from '../../../reuseable/form/inputs/ValidatedInput.vue'
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'

import {useVuelidate} from "@vuelidate/core";
import MazPhoneNumberInput from "maz-ui/components/MazPhoneNumberInput";
import VueDatePicker from "@vuepic/vue-datepicker";
import MultiSelectTagInput from "../../../reuseable/MultiSelectTagInput.vue";
const branches = computed(() => {
    return store.state.settings.business_branches?.map(branch => ({
        id: branch.id,
        name: branch.branch_name
    }));
});
const current_branch = computed(() =>  store.state.app.current_branch);
const closeDrawer = () => {
    Object.assign(userData, initialStates());
    validation_errors.value = {};
    v$.value.$reset();
    emit('close');
}
const roles = computed(() => store.state.app.roles.filter(role => role.guard_name !== 'admin' && role.name !== 'business owner'));
function initialStates() {
    return {id:null , first_name: '', last_name: '', email: '', phone: '', role: null, joining_date: '' , is_active: true}
}
const userData = reactive(initialStates())

const rules = computed (() => ({
    first_name: {required: helpers.withMessage('First name is required', required)},
    email: {
        required: helpers.withMessage('Email is required', required),
        email: helpers.withMessage('Email must be valid', email)
    },
    role: {required: helpers.withMessage('Role is required', required)},
  })
);

const selectedLocationsList = ref([]);

watch(current_branch, (newBranch) => {
    if(!props.user){
        if (newBranch && !selectedLocationsList.value.some(loc => loc.id === newBranch.id)) {
            selectedLocationsList.value.push({
                id: newBranch.id,
                name: newBranch.branch_name
            });
        }
    }
}, { immediate: true });
function selectLocation(issues){
    selectedLocationsList.value=issues
}
function removeLocationFromList(updatedList){
    selectedLocationsList.value = updatedList;
}
const phoneInputResults = ref()
const v$ = useVuelidate(rules, userData);

const validation_errors = ref({});
watch(() => props.user, (newVal, oldVal) => {
        if (newVal?.first_name) {
            console.log(newVal?.role?.name);
            Object.assign(userData, { ...newVal, role: newVal?.role?.name });
            selectedLocationsList.value = newVal.business_branches.map(branch => ({
                id: branch.id,
                name: branch.branch_name
            }));
        }
    },
    { immediate: true }
);

const formatDate = (dateString) => {
  const [year, month, day] = dateString?.split('T')[0]?.split('-');
  return `${year}-${month}-${day}`;
};
watch(
    [phoneInputResults, userData],
    (newValues, oldValues) => {
        const [newPhoneInputResults, newUserData] = newValues;
        if (
            validation_errors.value?.phone &&
            newPhoneInputResults.isValid ||
            newUserData?.phone?.length === 0
        ) {
            validation_errors.value = { phone: null };
        }
    }
);

const handleSubmit = async () => {

    const result = await v$.value.$validate();
    const isPhoneValid = userData?.phone.length > 0 ? phoneInputResults.value.isValid: true;
    if(!isPhoneValid && userData?.phone.length > 0) {
        validation_errors.value = {
            ...JSON.parse(JSON.stringify({phone: ['Invalid Phone Number']}))
        }
    }

    if (result && isPhoneValid) {
        userData.business_branches = selectedLocationsList.value || [];
        store.dispatch('users/updateOrCreate', userData).then((res) => {
            store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
            if(res.data.id === store.state.user.data.id){
                store.dispatch('updateUser', res.data)
            }
            store.dispatch('users/updateLoggedInUserInUsers', res.data)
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
            store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
        });
    }
}

const date = ref(new Date());

const format = (date) => {
    const day = date.getDate();
    const month = date.getMonth() + 1;
    const year = date.getFullYear();
  userData.joining_date = `${year}-${month}-${day}`
    return  `${day}/${month}/${year}`;
}

const checkPermission = inject('checkPermission')
const saveButtonRef = ref();

watch(()=>props.open,  (newVal,oldVal)=>{
    const hasCreatePermission = checkPermission('create-employees');
    const hasEditPermission = checkPermission('edit-employees');
    const hasUser = props.user;
    if (newVal) {
        if (hasCreatePermission && hasEditPermission) {
            saveButtonRef.value = true;
        }
        else if (hasCreatePermission && (typeof hasUser ==='object' ? Object.keys(hasUser).length === 0 : !hasUser)  ) {
            saveButtonRef.value = true;
        }
        else if (hasEditPermission && (typeof hasUser ==='object' ? Object.keys(hasUser).length > 0 : hasUser)) {
            saveButtonRef.value = true;
        }
        else {
            saveButtonRef.value = false;
        }
    }

})

function getBranches() {
    store.dispatch('settings/getBranches').then((branches) => {
    }).catch(error => {
        console.error('Error fetching branches:', error);
    });
}
</script>

