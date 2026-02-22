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
                                                        class="text-base font-semibold leading-6 text-gray-900">Brand
                                                    </DialogTitle>
                                                    <p class="text-sm text-gray-500">Enter details to add a new brand.</p>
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


                                        <div class="grid grid-cols-1 gap-x-6 gap-y-8 sm:max-w-full px-6 py-6 sm:grid-cols-3">

                                            <div class="col-span-3">
                                                <ValidatedInput type="text" name="name" label="Name "
                                                    placeholder="" v-model="brand.name"
                                                    :isRequired="true" :client-validation-errors="v$.name.$errors"
                                                    :validation-errors="validation_errors?.name" />
                                            </div>

                                        </div>
                                    </div>

                                    <!-- Action buttons -->
                                    <div class="flex-shrink-0 flex items-center justify-between border-t border-gray-200 px-4 py-5 sm:px-6">
                                        <div>
                                            <button type="button" v-if="brand.id" @click="deleteBrand" class="rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm ring-1 ring-inset ring-red-300 hover:bg-red-500">Delete</button>
                                        </div>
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
const props = defineProps(['open', 'brandData',])
const emit = defineEmits(['close', 'brandCreated']);
const checkPermission = inject('checkPermission')
import store from "../../../../store/index.js";
import { required,helpers  } from '@vuelidate/validators'
import ValidatedInput from '../../../reuseable/form/inputs/ValidatedInput.vue'
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import {useVuelidate} from "@vuelidate/core";
const closeDrawer = () => {
    Object.assign(brand, initialStates());
    validation_errors.value = {};
    v$.value.$reset();
    emit('close');

}
function initialStates() {
    return {id:null , name: '',  }
}
const brand = reactive(initialStates())

const rules = computed (() => ({
    name: {required: helpers.withMessage('Name is required', required)},

  })
);

const v$ = useVuelidate(rules, brand);

const validation_errors = ref({});
watch(() => props.brandData, (newVal, oldVal) => {
        if (newVal?.id) {
            Object.assign(brand, { ...newVal});
        }
    },
    { immediate: true }
);



const handleSubmit = async () => {
    const result = await v$.value.$validate();
    if (result) {
        store.dispatch('brand/createBrand', brand).then((res) => {
            store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
            if(!brand.id) {
                emit('brandCreated', res.data.data);
            }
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

const deleteBrand = async () => {
    store.dispatch('brand/deleteBrand', brand.id).then((res) => {
        store.dispatch('notification/showSuccessNotification', { message: 'Deleted Successfully' }, { root: true });
        emit('brandCreated');
        closeDrawer()
    }).catch(error => {
        console.error('Error:', error.message || 'Unknown error');
        store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
    });
}
const saveButtonRef = ref();

watch(()=>props.open,  (newVal,oldVal)=>{
    const hasCreatePermission = checkPermission('create-inventory-brands');
    const hasEditPermission = checkPermission('edit-inventory-brands');
    const hasBrandData = props.brandData;
    if (newVal) {
        if (hasCreatePermission && hasEditPermission) {
            saveButtonRef.value = true;
        }
        else if (hasCreatePermission && (typeof hasBrandData ==='object' ? Object.keys(hasBrandData).length === 0 : !hasBrandData)  ) {
            saveButtonRef.value = true;
        }
        else if (hasEditPermission && (typeof hasBrandData ==='object' ? Object.keys(hasBrandData).length > 0 : hasBrandData)) {
            saveButtonRef.value = true;
        }
        else {
            saveButtonRef.value = false;
        }
    }

})
</script>

