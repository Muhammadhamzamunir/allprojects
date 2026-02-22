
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
                                            <div class="flex items-center justify-between">
                                                <DialogTitle class="text-base font-semibold leading-6 text-gray-900">Registery</DialogTitle>
                                                <div class="ml-3 flex h-7 items-center">
                                                    <button type="button" class="relative text-gray-400 hover:text-gray-500" @click="closeDrawer">
                                                        <span class="absolute -inset-2.5" />
                                                        <span class="sr-only">Close panel</span>
                                                        <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="mt-1">
                                                <p class="text-sm text-gray-500">Update asset or service details.</p>
                                            </div>
                                        </div>
                                        <div class="flex flex-1 flex-col justify-between">
                                            <div class="divide-y divide-gray-200 px-4 sm:px-6">
                                                <div class=" mt-8 mb-6 w-full   flex gap-3">
                                                    <div class="flex flex-col rounded-md   w-full">
                                                        <div v-if="model?.registry_type && model.registry_type === 'asset'" class="col-span-full flex items-center gap-x-8 mb-6">
                                                            <img :src="model.image?.content ?? placeholderBusinessLogo" alt="Image" class="h-24 w-24 flex-none rounded-lg ring-1 p-1 shadow ring-gray-50  object-contain"
                                                                 :class="[model.image?.content?'p-0 object-cover':'']"
                                                            />

                                                            <div>
                                                                <button @click="handleChangeImageClick" type="button" class="rounded-md bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-200">Upload Image</button>
                                                                <p v-if="model.image" class="mt-2 text-xs leading-5 text-gray-500 flex flex-wrap max-w-64">


                                                                </p>
                                                                <span v-if="model.image" @click="removeRegisteryImage" class="ml-2 cursor-pointer text-sm font-medium leading-6 text-indigo-600 hover:text-indigo-500"> Remove</span>
                                                                <p v-else class="mt-2 text-xs leading-5 text-gray-500">JPG, JPEG, GIF, PNG or WebP. Max 1MB.</p>
                                                                <template v-if="registryImageError.length > 0">
                                                                    <p v-for="error in registryImageError" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                                </template>
                                                                <input type="file" ref="imageRef" class="hidden" @change="handleFileChange" accept="image/png, image/jpeg, image/gif"/>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <ValidatedInput type="text" name="groupName" label="Name"
                                                                            placeholder="" v-model="model.name" :isRequired="true" :client-validation-errors="v$.name.$errors"
                                                                            :validation-errors="validation_errors?.name" />
                                                        </div>

                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex flex-shrink-0 justify-between px-4 py-4">
                                        <button type="button" @click="deleteRegistry" class="rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm ring-1 ring-inset ring-red-300 hover:bg-red-500">Delete</button>
                                       <div class="flex flex-1 items-center justify-end">
                                           <button type="button"  class="ml-3 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50" @click="closeDrawer">Cancel</button>
                                           <button @click="handleUpdateRegistry" v-has-permission="'edit-catalog-items'" type="button" class="ml-3 inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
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
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import store from "../../../../store/index.js";
import ValidatedInput from "../../../reuseable/form/inputs/ValidatedInput.vue";
const placeholderBusinessLogo = new URL('../../../../assets/businessLogo.jpg', import.meta.url).href;
import {helpers, required} from "@vuelidate/validators";
import {useVuelidate} from "@vuelidate/core";
const props = defineProps(['open', 'selectedRegistryForUpdate'])
const emit = defineEmits(['close', 'updatedItem','deleteRegistry']);

function emptyState() {
    return{
        id:null,
        name:null,
        image:null,
        parent_id: null,
        type:'group'
    }
}
function removeRegisteryImage(){
    model.image = null;
}
let model = reactive(emptyState())
watch(() => props.selectedRegistryForUpdate, (value) => {
    model = Object.assign(model, value)
})

const rules = computed (() => ({
    name: {required:helpers.withMessage('This field is required', required)},
}))
const v$ = useVuelidate(rules, model)
const closeDrawer = () => {
    Object.assign(model, emptyState());
    v$.value.$reset();
    emit('close');
}
const imageRef = ref(null);
function handleChangeImageClick() {
    imageRef.value.click();
}
const registryImageError = ref([]);
function handleFileChange(event){
    const file = event.target.files[0];

    registryImageError.value = [];
    const allowedTypes = ['image/jpeg','image/png', 'image/gif', 'image/webp'];
    if (!allowedTypes.includes(file.type)) {
        registryImageError.value.push('Only JPG, PNG, GIF, or WebP files are allowed.');
    }

    const maxSizeInBytes = 1 * 1024 * 1024;
    if (file.size > maxSizeInBytes) {
        registryImageError.value.push('File size must not exceed 1MB.');
    }

    if(registryImageError.value.length > 0){
        return false;
    }

    const reader = new FileReader();
    reader.onload = () => {

        const sizeInKB = file.size / 1024;
        const sizeInMB = sizeInKB / 1024;

        const formattedSize = sizeInMB > 1 ? `${sizeInMB.toFixed(2)} MB` : `${sizeInKB.toFixed(2)} KB`;

        model.image = {
            name: new Date().getTime(),
            type: file.type,
            size: formattedSize,
            content: reader.result
        }
    }

    reader.readAsDataURL(file);
}
const validation_errors = ref({});

const handleUpdateRegistry = async () => {
    const result = await v$.value.$validate();
   if(result){
       store.dispatch('registery/updateOrCreate', model).then( (res) => {
           store.dispatch('notification/showSuccessNotification', { message: 'Updated Successfully' }, { root: true });
           emit('updatedItem',res.data.data)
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
           store.dispatch('notification/showErrorNotification', { message: 'Error creating Registry' }, { root: true });
       });
   }
}
function deleteRegistry(){
    store.dispatch('registery/deleteRegistry', model.id).then((res)=>{
        emit('deleteRegistry', res.data.data)
        closeDrawer();
        store.dispatch('notification/showSuccessNotification', { message: 'Deleted Successfully' }, { root: true });
    }).catch(()=>{
        store.dispatch('notification/showErrorNotification', { message: 'Error deleting Registery' }, { root: true });
    })
}
</script>
