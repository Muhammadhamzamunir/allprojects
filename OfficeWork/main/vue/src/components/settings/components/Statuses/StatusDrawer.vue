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
                                                    <DialogTitle
                                                        class="text-base font-semibold leading-6 text-gray-900">Status
                                                    </DialogTitle>
                                                    <p class="text-sm text-gray-500">Add a new status and assign it to a group.</p>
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


                                        <div
                                            class="grid grid-cols-1 gap-x-6 gap-y-8 sm:max-w-full px-6 py-6 sm:grid-cols-6  ">

                                            <div class="sm:col-span-6">
                                                <label for="location" class="block text-sm font-semibold leading-6 text-gray-900">Status Group</label>
                                                <select id="location" v-model="selectedGroup" name="location" class="mt-2.5 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                    <option v-for="group in statusArray" :value="group.id">{{ (group.name) }}</option>

                                                </select>
                                            </div>
                                            <div class="sm:col-span-6">
                                                <ValidatedInput type="text" name="first_name" label=" Name"
                                                                placeholder="" v-model="selectedStatus.name" :isRequired="true" :client-validation-errors="v$.name.$errors"
                                                                :validation-errors="validation_errors?.name" />
                                            </div>


                                        </div>
                                    </div>

                                    <!-- Action buttons -->
                                    <div class="flex-shrink-0 flex items-center justify-between border-t border-gray-200 px-4 py-5 sm:px-6">
                                        <button type="button" v-if="selectedStatus.id && !selectedStatus.default" @click="deleteStatus(selectedStatus)" class="rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm ring-1 ring-inset ring-red-300 hover:bg-red-500">Delete</button>
                                        <div class="flex flex-1 justify-end space-x-3">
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
import { ref, watch, reactive, computed, inject} from 'vue'
const props = defineProps(['open', 'selectedStatus','statusArray','selectedGroup'])
const emit = defineEmits(['close','updateData']);
import {helpers, required} from "@vuelidate/validators";
import {useVuelidate} from "@vuelidate/core";
import ValidatedInput from '../../../reuseable/form/inputs/ValidatedInput.vue'
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import store from "../../../../store/index.js";
const closeDrawer = () => {
    Object.assign(selectedStatus,initialStates())
    validation_errors.value = {};
    v$.value.$reset();
    emit('close');
    emit('updateData',statusesData);

}
function initialStates() {
    return {
        id: null,
        name:'',
        is_visible: true
    }

}
const selectedGroup= ref();
const selectedStatus = reactive(initialStates())
const statusesData = reactive({});
const rules = computed(() =>
    (
        {
            name: {
                required: helpers.withMessage('Name is required', required),
            },
        }) )
const v$ = useVuelidate(rules, selectedStatus)
const validation_errors = ref({});

watch(
    () => props.selectedStatus,
    (newVal, oldVal) => {
        if (newVal?.name) {
           Object.assign(selectedStatus, newVal);

            selectedGroup.value=props.selectedGroup
            statusesData.value = props.statusArray

        } else {
            selectedGroup.value=props.selectedGroup
            statusesData.value = props.statusArray
        }
    },
    { immediate: true }
);


const handleSubmit = async () => {
    const result = await v$.value.$validate();
    if(result){
        store.dispatch('status/updateOrCreate', {
            id: selectedStatus?.id ?? null,
            name: selectedStatus.name,
            status_group_id: props.selectedGroup,
            is_visible: selectedStatus.is_visible
        }).then( ({data}) => {
            store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
            closeDrawer();
        }).catch(error => {
            if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
                let errors = error.response.data.errors;
                validation_errors.value = {
                    ...JSON.parse(JSON.stringify(errors))
                }
            } else {
                console.error('Error:', error.message || 'Unknown error');
            }
            store.dispatch('notification/showErrorNotification', { message: 'Error creating Status' }, { root: true });
        });
    }
}
const checkPermission = inject('checkPermission')
const saveButtonRef = ref();

watch(()=>props.open,  (newVal,oldVal)=>{
    const hasCreatePermission = checkPermission('create-statuses');
    const hasEditPermission = checkPermission('edit-statuses');
    const hasStatus = props.selectedStatus;
    if (newVal) {
        if (hasCreatePermission && hasEditPermission) {
            saveButtonRef.value = true;
        }
        else if (hasCreatePermission && (typeof hasStatus ==='object' ? Object.keys(hasStatus).length === 0 : !hasStatus)  ) {
            saveButtonRef.value = true;
        }
        else if (hasEditPermission && (typeof hasStatus ==='object' ? Object.keys(hasStatus).length > 0 : hasStatus)) {
            saveButtonRef.value = true;
        }
        else {
            saveButtonRef.value = false;
        }
    }

})
function deleteStatus(status) {
    store.dispatch('status/delete', status).then( ({data}) => {
        store.dispatch('notification/showSuccessNotification', { message: 'Deleted Successfully' }, { root: true });
        closeDrawer();
    }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Error deleting Status' }, { root: true });
    });
}
</script>
