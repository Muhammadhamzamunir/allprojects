<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-50" @close="closeDrawer">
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
                                                <DialogTitle class="text-base font-semibold leading-6 text-gray-900">Registry</DialogTitle>
                                                <div class="ml-3 flex h-7 items-center">
                                                    <button type="button" class="relative text-gray-400 hover:text-gray-500" @click="closeDrawer">
                                                        <span class="absolute -inset-2.5" />
                                                        <span class="sr-only">Close panel</span>
                                                        <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="mt-1">
                                                <p class="text-sm text-gray-500">Add and manage asset or service details.</p>
                                            </div>
                                        </div>
                                        <div class="flex flex-1 flex-col justify-between">
                                            <div class="divide-y divide-gray-200 px-4 sm:px-6">
                                                <div class="mt-8 mb-6 w-full flex gap-3">
                                                    <div class="flex flex-col rounded-md w-full">
                                                        <div class="col-span-full flex items-center gap-x-8 mb-6">
                                                            <img :src="model.image?.content ?? placeholderBusinessLogo" alt="Image" class="h-24 w-24 flex-none rounded-lg ring-1 p-1 overflow-clip shadow ring-gray-50 object-contain"/>
                                                            <div>
                                                                <button @click="handleChangeImageClick" type="button" class="rounded-md bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-200">Upload Image</button>
                                                                <p v-if="model.image" class="mt-2 text-xs leading-5 text-gray-500 flex flex-wrap max-w-64">{{ model.image.name }} ({{ model.image.size }})</p>
                                                                <span v-if="model.image" @click="removeRegisteryImage" class="ml-2 cursor-pointer text-sm font-medium leading-6 text-indigo-600 hover:text-indigo-500">Remove</span>
                                                                <p v-else class="mt-2 text-xs leading-5 text-gray-500">JPG, JPEG, GIF, PNG or WebP. Max 1MB.</p>
                                                                <template v-if="registryImageError.length > 0">
                                                                    <p v-for="error in registryImageError" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                                </template>
                                                                <input type="file" ref="imageRef" class="hidden" @change="handleFileChange" accept="image/png, image/jpeg, image/gif, image/webp"/>
                                                            </div>
                                                        </div>
                                                        <div v-if="registeryType === 'group'">
                                                            <ValidatedInput type="text" name="groupName" label="Group Name"
                                                                            placeholder="Enter group name" v-model="model.name" :isRequired="true" :client-validation-errors="v$.name.$errors"
                                                                            :validation-errors="validation_errors?.name" />
                                                        </div>
                                                        <div v-if="registeryType === 'brand'">
                                                            <div class="sm:col-span-3">
                                                                <label for="group_name" class="block text-sm font-medium leading-6 text-gray-900">Group</label>
                                                                <select id="group_name" v-model="groupId" name="group_name" class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                    <option value="" disabled>Select a group</option>
                                                                    <option v-for="registry in groups" :value="registry.id" :key="registry.id">{{ registry.name }}</option>
                                                                </select>
                                                                <template v-if="validation_errors?.parent_id">
                                                                    <p v-for="error in validation_errors?.parent_id" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                                </template>
                                                                <span class="mt-2 text-sm text-red-600" v-if="!v$.parent_id.$pending && v$.parent_id.$error">{{ v$.parent_id.required.$message }}</span>
                                                            </div>
                                                            <div class="sm:col-span-3 mt-6">
                                                                <ValidatedInput type="text" name="brandName" label="Brand Name"
                                                                                placeholder="Enter brand name" v-model="model.name" :isRequired="true" :client-validation-errors="v$.name.$errors"
                                                                                :validation-errors="validation_errors?.name" />
                                                            </div>
                                                        </div>
                                                        <div v-if="registeryType === 'model'">
                                                            <div class="sm:col-span-3">
                                                                <label for="group_name" class="block text-sm font-medium leading-6 text-gray-900">Group</label>
                                                                <select id="group_name" v-model="groupId" name="group_name" class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                    <option value="" disabled>Select a group</option>
                                                                    <option v-for="registry in groups" :value="registry.id" :key="registry.id">{{ registry.name }}</option>
                                                                </select>
                                                            </div>
                                                            <div class="sm:col-span-3 mt-6">
                                                                <label for="brand_name" class="block text-sm font-medium leading-6 text-gray-900">Brand</label>
                                                                <select id="brand_name" v-model="model.parent_id" name="brand_name" class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                    <option value="" disabled>Select a brand</option>
                                                                    <option v-for="brand in filteredBrands" :value="brand.id" :key="brand.id">{{ brand.name }}</option>
                                                                </select>
                                                                <template v-if="validation_errors?.parent_id">
                                                                    <p v-for="error in validation_errors?.parent_id" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                                </template>
                                                                <span class="mt-2 text-sm text-red-600" v-if="!v$.parent_id.$pending && v$.parent_id.$error">{{ v$.parent_id.required.$message }}</span>
                                                            </div>
                                                            <div class="sm:col-span-3 mt-6">
                                                                <ValidatedInput type="text" name="modelName" label="Model Name"
                                                                                placeholder="Enter model name" v-model="model.name" :isRequired="true" :client-validation-errors="v$.name.$errors"
                                                                                :validation-errors="validation_errors?.name" />
                                                            </div>
                                                        </div>
                                                        <div v-if="registeryType === 'variant'">
                                                            <div class="sm:col-span-3">
                                                                <label for="group_name" class="block text-sm font-medium leading-6 text-gray-900">Group</label>
                                                                <select @change="model.parent_id = null; brandId = null; fetchBrands(groupId)" id="group_name" v-model="groupId" name="group_name" class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                    <option value="" disabled>Select a group</option>
                                                                    <option v-for="registry in groups" :value="registry.id" :key="registry.id">{{ registry.name }}</option>
                                                                </select>
                                                            </div>
                                                            <div class="sm:col-span-3 mt-6">
                                                                <label for="brand_name" class="block text-sm font-medium leading-6 text-gray-900">Brand</label>
                                                                <select @change="model.parent_id = null; fetchModels(brandId)" id="brand_name" v-model="brandId" name="brand_name" class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                    <option value="" disabled>Select a brand</option>
                                                                    <option v-for="brand in filteredBrands" :value="brand.id" :key="brand.id" >{{ brand.name }}</option>
                                                                </select>
                                                            </div>
                                                            <div class="sm:col-span-3 mt-6">
                                                                <label for="model_name" class="block text-sm font-medium leading-6 text-gray-900">Model</label>
                                                                <select id="model_name" v-model="model.parent_id" name="model_name" class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                    <option value="" disabled>Select a model</option>
                                                                    <option v-for="model in filteredModels" :value="model.id" :key="model.id">{{ model.name }}</option>
                                                                </select>
                                                                <template v-if="validation_errors?.parent_id">
                                                                    <p v-for="error in validation_errors?.parent_id" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                                </template>
                                                                <span class="mt-2 text-sm text-red-600" v-if="!v$.parent_id.$pending && v$.parent_id.$error">{{ v$.parent_id.required.$message }}</span>
                                                            </div>
                                                            <div class="sm:col-span-3 mt-6">
                                                                <ValidatedInput type="text" name="variantName" label="Variant Name"
                                                                                placeholder="Enter variant name" v-model="model.name" :isRequired="true" :client-validation-errors="v$.name.$errors"
                                                                                :validation-errors="validation_errors?.name" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex flex-shrink-0 justify-between px-4 py-4">
                                        <button type="button" v-if="model.id" @click="deleteRegistry" class="rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm ring-1 ring-inset ring-red-300 hover:bg-red-500">Delete</button>
                                        <div class="flex flex-1 items-center justify-end">
                                            <button type="button" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50" @click="closeDrawer">Cancel</button>
                                            <button @click="handleAddNewGroup" type="button" class="ml-4 inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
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
import { reactive, ref, watch, computed, onMounted } from 'vue';
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue';
import { XMarkIcon } from '@heroicons/vue/24/outline';
import store from '../../../../store/index.js';
import ValidatedInput from '../../../reuseable/form/inputs/ValidatedInput.vue';
import { helpers, required } from '@vuelidate/validators';
import { useVuelidate } from '@vuelidate/core';

const placeholderBusinessLogo = new URL('../../../../assets/businessLogo.jpg', import.meta.url).href;

const props = defineProps({
    open: Boolean,
    registeryType: String,
    selectedRegisteryParentIDs: Object,
    selectedRegistryForUpdate: Object,
});

const emit = defineEmits(['close', 'refreshRegistryCatalog', 'deleteRegistry']);

const model = reactive({
    name: null,
    image: null,
    parent_id: null,
    type: 'group',
    id: null,
    registry_type: 'asset',
});

const groupId = ref(null);
const brandId = ref(null);
const groups = ref([]);
const filteredBrands = ref([]);
const filteredModels = ref([]);
const registryImageError = ref([]);
const validation_errors = ref({});

const rules = computed(() => ({
    name: { required: helpers.withMessage('This field is required', required) },
    parent_id: props.registeryType !== 'group' ? { required: helpers.withMessage('This field is required', required) } : {},
}));

const v$ = useVuelidate(rules, model);
const imageRef = ref(null);

onMounted(async () => {
    await fetchGroups();
    initializeSelections();
});

watch(() => props.open, async () => {
    if (props.open) {
        await fetchGroups();
        initializeSelections();
    }
});

async function fetchGroups() {
    try {
        const res = await store.dispatch('registery/getRegistery', `/registories?registry_type=asset&type=group`);
        groups.value = res.data.data;
    } catch (error) {
        console.error('Failed to fetch groups:', error);
    }
}

async function fetchBrands(groupId) {
    try {
        const res = await store.dispatch('registery/getRegistery', `/registories?parent_id=${groupId}&registry_type=asset&type=brand`);
        filteredBrands.value = res.data.data;
    } catch (error) {
        console.error('Failed to fetch brands:', error);
        filteredBrands.value = [];
    }
}

async function fetchModels(brandId) {
    try {
        const res = await store.dispatch('registery/getRegistery', `/registories?parent_id=${brandId}&registry_type=asset&type=model`);
        filteredModels.value = res.data.data;
    } catch (error) {
        console.error('Failed to fetch models:', error);
        filteredModels.value = [];
    }
}

function initializeSelections() {
  
    if (props.registeryType === 'group') {
        model.type = 'group';
        model.parent_id = null;
    } else if (props.registeryType === 'brand') {
        groupId.value = props.selectedRegisteryParentIDs?.selectGroupParent || null;
        model.parent_id = groupId.value;
        model.type = 'brand';
        if (groupId.value) fetchBrands(groupId.value);
    } else if (props.registeryType === 'model') {
        groupId.value = props.selectedRegisteryParentIDs?.selectGroupParent || null;
        brandId.value = props.selectedRegisteryParentIDs?.selectedModelParent || null;
        model.parent_id = brandId.value;
        model.type = 'model';
        if (groupId.value) fetchBrands(groupId.value);
        if (brandId.value) fetchModels(brandId.value);
    } else if (props.registeryType === 'variant') {
        groupId.value = props.selectedRegisteryParentIDs?.selectGroupParent || null;
        brandId.value = props.selectedRegisteryParentIDs?.selectedModelParent || null;
        model.parent_id = props.selectedRegisteryParentIDs?.selectedVariantParent || null;
        model.type = 'variant';
        if (groupId.value) fetchBrands(groupId.value);
        if (brandId.value) fetchModels(brandId.value);
    }

    if (props.selectedRegistryForUpdate) {
        Object.assign(model, props.selectedRegistryForUpdate);
        if (props.registeryType !== 'group' && props.selectedRegistryForUpdate?.parent_id) {
            if (props.registeryType === 'brand') {
                groupId.value = props.selectedRegistryForUpdate.parent_id;
                // fetchBrands(groupId.value);
            } else if (props.registeryType === 'model') {
                brandId.value = props.selectedRegistryForUpdate.parent_id;
                const parentGroup = groups.value.find(g => g.children?.some(b => b.id === brandId.value));
                // groupId.value = parentGroup?.id || null;
                // if (groupId.value) fetchBrands(groupId.value);
                // if (brandId.value) fetchModels(brandId.value);
            } else if (props.registeryType === 'variant') {
                model.parent_id = props.selectedRegistryForUpdate.parent_id;
                const parentModel = filteredModels.value.find(m => m.id === model.parent_id);
                brandId.value = parentModel?.parent_id || props.selectedRegisteryParentIDs?.selectedModelParent || null;
                const parentGroup = groups.value.find(g => g.children?.some(b => b.id === brandId.value));
                groupId.value = parentGroup?.id || props.selectedRegisteryParentIDs?.selectGroupParent || null;
                // if (groupId.value) fetchBrands(groupId.value);
                // if (brandId.value) fetchModels(brandId.value);
            }
        }
    }
    
}

watch(() => props.selectedRegistryForUpdate, (newVal) => {
    if (newVal) {
        Object.assign(model, newVal);
        initializeSelections();
    }
});

function removeRegisteryImage() {
    model.image = null;
}

function handleChangeImageClick() {
    imageRef.value.click();
}

function handleFileChange(event) {
    const file = event.target.files[0];
    registryImageError.value = [];
    const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!allowedTypes.includes(file.type)) {
        registryImageError.value.push('Only JPG, PNG, GIF, or WebP files are allowed.');
        return;
    }

    const maxSizeInBytes = 1 * 1024 * 1024;
    if (file.size > maxSizeInBytes) {
        registryImageError.value.push('File size must not exceed 1MB.');
        return;
    }

    const reader = new FileReader();
    reader.onload = () => {
        const sizeInKB = file.size / 1024;
        const sizeInMB = sizeInKB / 1024;
        const formattedSize = sizeInMB > 1 ? `${sizeInMB.toFixed(2)} MB` : `${sizeInKB.toFixed(2)} KB`;

        model.image = {
            name: file.name,
            type: file.type,
            size: formattedSize,
            content: reader.result,
        };
    };
    reader.readAsDataURL(file);
}

async function handleAddNewGroup() {
    const result = await v$.value.$validate();
    if (result) {
        try {
            await store.dispatch('registery/updateOrCreate', model);
            store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
            emit('refreshRegistryCatalog', model.registry_type, model.parent_id, model.type);
            closeDrawer();
        } catch (error) {
            if (error.response?.status === 422 && error.response.data?.errors) {
                validation_errors.value = { ...error.response.data.errors };
            } else {
                console.error('Error:', error.message || 'Unknown error');
            }
            store.dispatch('notification/showErrorNotification', { message: 'Error saving registry' }, { root: true });
        }
    }
}

async function deleteRegistry() {
    try {
        await store.dispatch('registery/deleteRegistry', model.id);
        store.dispatch('notification/showSuccessNotification', { message: 'Deleted Successfully' }, { root: true });
        emit('deleteRegistry', { registry_type: model.registry_type, parent_id: model.parent_id, type: model.type });
        closeDrawer();
    } catch (error) {
        store.dispatch('notification/showErrorNotification', { message: 'Error deleting registry' }, { root: true });
    }
}

function closeDrawer() {
    Object.assign(model, {
        name: null,
        image: null,
        parent_id: null,
        type: 'group',
        id: null,
        registry_type: 'asset',
    });
    v$.value.$reset();
    groupId.value = null;
    brandId.value = null;
    filteredBrands.value = [];
    filteredModels.value = [];
    emit('close');
}
</script>