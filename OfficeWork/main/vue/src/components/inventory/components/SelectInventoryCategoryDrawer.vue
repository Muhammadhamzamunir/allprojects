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
                                                <DialogTitle class="text-base font-semibold leading-6 text-gray-900">Inventory Category</DialogTitle>
                                                <div class="ml-3 flex h-7 items-center">
                                                    <button type="button" class="relative text-gray-400 hover:text-gray-500" @click="closeDrawer">
                                                        <span class="absolute -inset-2.5" />
                                                        <span class="sr-only">Close panel</span>
                                                        <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="mt-1">
                                                <p class="text-sm text-gray-500">Add a category for inventory and ensure proper organization of all inventory subcategories.</p>
                                            </div>
                                        </div>
                                        <div class="flex flex-1 flex-col justify-between">
                                            <div class=" px-4 sm:px-6">
                                                <div v-for="(level, index) in selectedIds" :key="index" class="mb-4">
                                                    <select
                                                        v-model="selectedIds[index]"
                                                        @change="updateSelected(index)"
                                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                    >
                                                        <option :value="null">Select a category</option>
                                                        <option
                                                            v-for="cat in getAvailableCategories(index)"
                                                            :key="cat.id"
                                                            :value="cat.id"
                                                        >
                                                            {{ cat.name }}
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex flex-shrink-0 justify-end px-4 py-4">
                                        <button type="button" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50" @click="closeDrawer">Cancel</button>
                                        <button @click="saveCategory" type="button" class="ml-4 inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Save</button>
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
import { ref, computed,watch } from 'vue'
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import store from "../../../store/index.js";
const props = defineProps(['open','category'])
const emit = defineEmits(['closeDrawer', 'selectedCategory'])
const categories = computed(() => store.state.inventory.categories)
const selectedIds = ref([null])


const flattenCategories = (categories) => {
    let flatCategories = [];

    const flatten = (cats) => {
        for (const cat of cats) {
            flatCategories.push(cat);
            if (cat.children && cat.children.length > 0) {
                flatten(cat.children);
            }
        }
    };

    flatten(categories);
    return flatCategories;
};


watch(() => props.category, (newVal) => {
    if (newVal) {
        selectedIds.value = [];
        const flatCategories = flattenCategories(categories.value);
        const foundCategory = flatCategories.find(cat => cat.id === newVal);
        if (foundCategory) {
            selectedIds.value.unshift(foundCategory.id);
            let parentId = foundCategory.parent ? foundCategory.parent.id : null;

            while (parentId) {
                const parentCategory = flatCategories.find(cat => cat.id === parentId);
                if (parentCategory) {
                    selectedIds.value.unshift(parentCategory.id);
                    parentId = parentCategory.parent ? parentCategory.parent.id : null;
                } else {
                    break;
                }
            }
            if (foundCategory.children && foundCategory.children.length > 0) {
                selectedIds.value.push(null);
                availableCategories.value = foundCategory.children;
            } else {
                availableCategories.value = [];
            }
        }
    }
});

const closeDrawer = () => {
    selectedIds.value = [null]
    emit('closeDrawer')
}

const saveCategory = () => {
     const finalCategoryId = selectedIds.value.reverse().find(id => id !== null);
      emit('selectedCategory', finalCategoryId);
}

const getAvailableCategories = (level) => {
    if (level === 0) {
        return categories.value;
    }
    let currentCategories = categories.value;
    for (let i = 0; i < level; i++) {
        const parentId = selectedIds.value[i];
        const parentCategory = currentCategories.find(cat => cat.id === parentId);
        if (parentCategory) {
            currentCategories = parentCategory.children;
        } else {
            return [];
        }
    }
    return currentCategories;
};


const updateSelected = (level) => {
    if (selectedIds.value[level] !== null) {
        const selectedCategoryId = selectedIds.value[level];
        const flatCategories = flattenCategories(categories.value);
        const selectedCategory = flatCategories.find(cat => cat.id === selectedCategoryId);
        if (selectedCategory && selectedCategory.children.length > 0) {
            if (level === selectedIds.value.length - 1) {
                selectedIds.value.push(null);
            }
            availableCategories.value = selectedCategory.children;
        } else {
            availableCategories.value = [];
        }
    } else {
        for (let i = level + 1; i < selectedIds.value.length; i++) {
            selectedIds.value[i] = null;
        }
        availableCategories.value = [];
    }
};


const availableCategories = ref([]);

</script>


