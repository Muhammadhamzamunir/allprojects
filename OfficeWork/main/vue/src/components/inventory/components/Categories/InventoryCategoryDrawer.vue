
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
                                            <div class="divide-y divide-gray-200 px-4 sm:px-6">
                                                <div class=" mt-8 mb-6 w-full   flex gap-3">
                                                    <div class="flex flex-col   w-full">
                                                        <ValidatedInput type="text" name="name" label="Name"
                                                                        placeholder="" v-model="model.name" :isRequired="true"
                                                                        :client-validation-errors="v$.name.$errors"
                                                                        :validation-errors="validation_errors?.name" />
                                                        <div class="w-full mt-6">
                                                            <div class="flex justify-between items-center">
                                                                <label  for="country" class="block text-sm font-medium leading-6 text-gray-900">Type</label>
                                                            </div>

                                                            <div class="mt-2.5">
                                                                <select v-model="model.type" name="category" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                    <option v-for="(item, key) in types" :key="key" :value="item.value">
                                                                        {{ item.name }}
                                                                    </option>
                                                                </select>
                                                                <span class="mt-2 text-sm text-red-600" v-if="!v$.type.$pending && v$.type.$error">
                                                                {{v$.type.required.$message}}
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="w-full mt-6">
                                                            <div class="flex justify-between items-center">
                                                                <label  for="country" class="block text-sm font-medium leading-6 text-gray-900">Add Into Category</label>
<!--                                                                <button @click="openSelectInventoryDrawer()"  type="button" class="ml-4 px-3 font-semibold text-indigo-600 hover:text-indigo-500 text-xs">Apply</button>-->
                                                            </div>
                                                            <div class="mt-2.5">
                                                                <select v-model="model.parent" name="category" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                    <option :value="null">None</option>
                                                                    <option v-for="(item, key) in processedCategories" :key="key" :value="item.id">
                                                                        {{ item.name }}
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="w-full mt-6">
                                                            <div class="sm:col-span-full pb-12 ">
                                                                <div class=" grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6 ">
                                                                    <div class="sm:col-span-full  sm:col-start-1">
                                                                        <label for="email" class="block text-sm font-medium leading-6 text-gray-900">Sub Categories</label>
                                                                        <div class="mt-2 flex ">
                                                                            <div class="relative flex flex-grow items-stretch focus-within:z-10">
                                                                                <input type="text" name="category" v-model="className" id="email" class="block w-full rounded-none rounded-l-md border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                                            </div>
                                                                            <button @click="addTaxClass"  type="button" class="relative -ml-px inline-flex items-center gap-x-1.5 rounded-r-md px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                                                                                <PlusIcon class="-ml-0.5 h-5 w-5 text-gray-400" aria-hidden="true" />
                                                                                Add
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                    <div v-if="model.children.length > 0" class="sm:col-start-1 col-span-full gap-y-3">
                                                                        <div v-for="(tax_class, key) in  model.children" class="flex mb-2">
                                                                               <div class="col-span-3 flex">
                                                                                   <input type="text" name="class" :value="tax_class.name"  @change="updateTax('name', key, $event.target.value)" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                                               </div>

                                                                                <div class="flex ml-2">
                                                                                    <button type="button" @click="removeTaxClass(key)" v-tooltip="'Remove'"><TrashIcon class="h-5 w-5 mr-2 text-gray-500" aria-hidden="true" /></button>
                                                                                </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex-shrink-0 flex items-center justify-between border-t border-gray-200 px-4 py-5 sm:px-6">
                                        <div>
                                            <button type="button" v-if="model.id" @click="deleteCategory" class="rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm ring-1 ring-inset ring-red-300 hover:bg-red-500">Delete</button>
                                        </div>
                                        <div class="flex flex-shrink-0 justify-end">
                                            <button type="button"  class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50" @click="closeDrawer">Cancel</button>
                                            <button v-show="saveButtonRef" @click="handleInventoryCategoryClick" type="button" class="ml-4 inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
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
    <SelectInventoryCategoryDrawer :open="openSelectInventoryCategory" :category="selectedParentCategory" @selectedCategory="selectCategoryFromDrawer" @closeDrawer="closeSelectInventoryDrawer" />
</template>

<script setup>
import {reactive, ref, watch, computed, inject} from 'vue'
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import { PlusIcon  } from '@heroicons/vue/20/solid'
import {TrashIcon} from "@heroicons/vue/24/outline/index.js";
import SelectInventoryCategoryDrawer from "../SelectInventoryCategoryDrawer.vue";
import store from "../../../../store/index.js";
import ValidatedInput from "../../../reuseable/form/inputs/ValidatedInput.vue";
import {helpers, required} from "@vuelidate/validators";
import {useVuelidate} from "@vuelidate/core";
const props = defineProps(['open', 'category','fromAddInventoryPage', 'type'])
const emit = defineEmits(['close','addedCategory']);
const validation_errors = ref({});
const className = ref('')
const openSelectInventoryCategory = ref(false)
const categories = computed(() => store.state.inventory.categories);
const selectedParentCategory = ref(null);
const open = computed(() => props.open);
function emptyState()  {
   return {
       id:null,
       name:null,
       parent:null,
       children:[],
       type: 'product'
   }
}
const types = [{value: 'product', name: 'Product',},
                {value: 'service', name: 'Service'}]
let model = reactive(emptyState())
const rules = computed (() => ({
    name: {required:helpers.withMessage('Name is required', required)},
    type: {required:helpers.withMessage('Type is required', required)},

}))
watch(()=>props.type, (newVal) => {
if(newVal) model.type = newVal;
});
watch(() => props.category, (newVal) => {
    if (newVal) {
        Object.assign(model, {...newVal, parent: newVal?.parent?.id ,children: newVal?.children , id : newVal?.id || null , business: newVal?.business || null, name: newVal?.name || null});
    }
}, { deep: true });
const v$ = useVuelidate(rules, model)
const closeDrawer = () => {
    if(openSelectInventoryCategory.value) return
    Object.assign(model, emptyState());
    validation_errors.value = {};
    v$.value.$reset();
    emit('close');
}
function processCategories(categories, prefix = '') {
    let result = [];
    categories.forEach(category => {
        const namePath = prefix + category.name;
        result.push({ name: namePath, value: category.name, id: category.id, type: category.type });
        if (category.children && category.children.length > 0) {
            const children = processCategories(category.children, namePath + ' > ');
            result = result.concat(children);
        }
    });
    return result.filter((item)=> item.type === model.type);
}
const addTaxClass = () => {
    if ( className.value === '') return;
    model.children.push({id:null, name: className.value, parent: model.id, children:[] })
    className.value = '';
}
const removeTaxClass = (index) => {
    model.children.splice(index, 1);
}
function selectCategoryFromDrawer(categoryId) {
    model.parent = categoryId;
    openSelectInventoryCategory.value = false
    selectedParentCategory.value = null
}
const updateTax = (key, index, value) => {
    model.children[index][key] = value;
}
const processedCategories = computed(() => processCategories(categories.value, ''));
const handleInventoryCategoryClick = async () => {
    const result = await v$.value.$validate();
   if(result){
       store.dispatch('inventory/createOrUpdateInventoryCategory', {...model, children:  JSON.stringify(model.children)}).then( ({data}) => {
           store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
           if(props.fromAddInventoryPage){
               emit('addedCategory',model)
           }
           closeDrawer()
       }).catch(error => {
           if (error.response && error.response.status === 422) {
               const errors = error.response.data?.errors || {};
               validation_errors.value = {
                   ...JSON.parse(JSON.stringify(errors))
               };
           } else {
               console.error('Error:', error.message || 'Unknown error');
           }

           store.dispatch('notification/showErrorNotification', { message: 'Error creating Inventory Category' }, { root: true });
       });
   }
}
function deleteCategory(){
    store.dispatch('category/deleteCategory', model.id).then( ({data}) => {
        store.dispatch('notification/showSuccessNotification', { message: 'Deleted Successfully' }, { root: true });
        closeDrawer()
    }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
    })
}
function openSelectInventoryDrawer() {
    openSelectInventoryCategory.value = true
    selectedParentCategory.value = model.parent
}
function closeSelectInventoryDrawer() {
    openSelectInventoryCategory.value = false
    selectedParentCategory.value = null
}
const saveButtonRef = ref();
const checkPermission = inject('checkPermission')
watch(()=>props.open,  (newVal,oldVal)=>{
    const hasCreatePermission = checkPermission('create-inventory-categories');
    const hasEditPermission = checkPermission('edit-inventory-categories');
    const hasCategoryData = props.category;
    if (newVal) {
        if (hasCreatePermission && hasEditPermission) {
            saveButtonRef.value = true;
        }
        else if (hasCreatePermission && (typeof hasCategoryData ==='object' ? Object.keys(hasCategoryData).length === 0 : !hasCategoryData)  ) {
            saveButtonRef.value = true;
        }
        else if (hasEditPermission && (typeof hasCategoryData ==='object' ? Object.keys(hasCategoryData).length > 0 : hasCategoryData)) {
            saveButtonRef.value = true;
        }
        else {
            saveButtonRef.value = false;
        }
    }

})
</script>
