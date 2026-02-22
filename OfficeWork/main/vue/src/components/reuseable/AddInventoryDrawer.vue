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
                                        <!-- Header -->
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle
                                                        class="text-base font-semibold leading-6 text-gray-900">Miscellaneous Add-ons
                                                    </DialogTitle>
                                                    <p class="text-sm text-gray-500">Additional Products, Parts, Service Time, or Materials - Not Included in Standard Inventory or Service Packages.</p>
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


                                        <div class="grid grid-cols-1 gap-x-6 gap-y-6 sm:max-w-full px-6 py-6 sm:grid-cols-6">
                                            <div class="col-span-3">
                                                <div class="w-full">
                                                    <label for="country" class="block text-sm font-medium leading-6 text-gray-900">Type</label>
                                                    <div class="mt-2.5">
                                                        <select v-model="model.type" name="vendor" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                            <option v-for="(type, key) in types" :key="key" :value="type.value">{{ type?.name}}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-span-3">
                                                <ValidatedInput type="text" name="name" label="Name "
                                                                placeholder="" v-model="model.name"
                                                                :isRequired="true" :client-validation-errors="v$.name.$errors"
                                                                :validation-errors="validation_errors?.name" />
                                            </div>

                                            <div class="col-span-3">
                                                <ValidatedInput type="number" name="cost" label="Unit Cost"
                                                                placeholder="" v-model="model.cost"
                                                                :isRequired="true" :client-validation-errors="v$.cost.$errors"
                                                                :validation-errors="validation_errors?.cost" />
                                            </div>
                                            <div class="col-span-3">
                                                <ValidatedInput type="number" name="price" label="Price" :isDisabled="model.cost_as_adjustment"
                                                                placeholder="" v-model="model.price"
                                                                :isRequired="true" :client-validation-errors="v$.price.$errors"
                                                                :validation-errors="validation_errors?.price" />
                                            </div>

                                            <div v-if="model.type !== 'service'" class="sm:col-span-full flex gap-6 flex-col">
                                                <div class="flex flex-col text-sm gap-6">
                                                    <label class="flex  items-center gap-2">
                                                        <input
                                                              class="size-4 rounded-full border-gray-300 text-indigo-600 focus:ring-indigo-600"
                                                            type="radio"
                                                            name="inventory_option"
                                                            :checked="!model.add_to_inventory && !model.cost_as_adjustment"
                                                            @change="setInventoryOption('none')"
                                                        />
                                                        <label class="font-medium text-gray-900">None</label>
                                                    </label>
                                                    <label class="flex items-center gap-2">
                                                        <input
                                                            class="size-4 rounded-full border-gray-300 text-indigo-600 focus:ring-indigo-600"
                                                            type="radio"
                                                            name="inventory_option"
                                                            :checked="model.add_to_inventory && !model.cost_as_adjustment"
                                                            @change="setInventoryOption('add')"
                                                        />
                                                        <div>
                                                        <label class="font-medium text-gray-900">Add to Inventory</label>
                                                        <p class="text-gray-500">Add the product directly to your inventory.</p>
                                                        </div>
                                                    </label>
                                                    <label class="flex items-center gap-2">
                                                        <input
                                                             class="size-4 rounded-full border-gray-300 text-indigo-600 focus:ring-indigo-600"
                                                            type="radio"
                                                            name="inventory_option"
                                                            :checked="model.add_to_inventory && model.cost_as_adjustment"
                                                            @change="setInventoryOption('buyback')"
                                                        />
                                                       <div>
                                                         <label class="font-medium text-gray-900">Buy Back & Add to Inventory</label>
                                                        <p class="text-gray-500">Use unit cost as an adjustment in accounting and inventory valuation.</p>
                                                       </div>
                                                    </label>
                                                </div>
                                            </div>
                                         <div v-if="model.add_to_inventory" class="col-span-full grid grid-cols-1 gap-x-6 gap-y-6 sm:max-w-full sm:grid-cols-6">
                                            <div class="col-span-3">
                                                <div class="w-full">
                                                    <label for="country" class="block text-sm font-medium leading-6 text-gray-900">Condition</label>
                                                    <div class="mt-2.5">
                                                        <select v-model="model.condition" name="vendor" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                            <option v-for="(condition, key) in conditions" :key="key" :value="condition.value">{{ condition?.name}}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                             <div class="col-span-3">
                                                <ValidatedInput type="text" name="sku" label="SKU"
                                                                placeholder="" v-model="model.sku"
                                                                :isRequired="true" :client-validation-errors="v$.sku.$errors"
                                                                :validation-errors="validation_errors?.sku" />
                                            </div>

                                            </div>
                                        </div>
                                    </div>

                                    <!-- Action buttons -->
                                    <div class="flex-shrink-0 flex items-center justify-between border-t border-gray-200 px-4 py-5 sm:px-6">
                                        <div></div>
                                        <div class="flex justify-end space-x-3">
                                            <button type="button"
                                                    class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                    @click="closeDrawer">Cancel</button>
                                            <button type="submit"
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
const props = defineProps(['open', 'selectedItem',])
const emit = defineEmits(['close','createdInventory']);
const checkPermission = inject('checkPermission')
import { required,helpers  } from '@vuelidate/validators'
import ValidatedInput from './form/inputs/ValidatedInput.vue'
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue';
import { getTimeLine } from '../../composables/WorkOrder/useFetchTimeLine.js';
import { XMarkIcon } from '@heroicons/vue/24/outline'
import {useVuelidate} from "@vuelidate/core";
import store from "../../store/index.js";
const closeDrawer = () => {
    Object.assign(model, initialStates());
    validation_errors.value = {};
    model.refurbish = null;
    model.inventory = null;
    v$.value.$reset();
    emit('close');
}
const types = [
    { value: 'product', name: 'Product' },
    { value: 'service', name: 'Non-inventory (Service)' },
]
const conditions = [
    { value: 'new', name: 'New' },
    { value: 'used', name: 'Used' },
    { value: 'refurbished', name: 'Refurbished' },
]
function initialStates() {
    return {id: null , name: '', add_to_inventory: false, sku: null, cost: 0,price: 0, quantity:1, type:'product',condition: conditions[0].value, category:'miscellaneous' , cost_as_adjustment:false }
}
const model = reactive(initialStates())
watch(() => props.selectedItem, (newVal) => {
    if (newVal) {
        Object.assign(model, { ...newVal });
    } else {
        Object.assign(model, initialStates());
    }
}, { immediate: true, deep: true });
const rules = computed (() => ({
        name: {required: helpers.withMessage('Name is required', required)},
          cost: {required: helpers.withMessage('Cost is required', required)},
    price: {required: helpers.withMessage('Price is required', required)},
     sku: model.add_to_inventory ? {required: helpers.withMessage('sku is required', required)} : {},
    })
);

const v$ = useVuelidate(rules, model);

const validation_errors = ref({});
watch(() => props.inventoryData, (newVal) => {
        if (newVal?.id) {
            Object.assign(model, { ...newVal});
        }
    },
    { immediate: true }
);

watch(() => model.cost_as_adjustment, (newVal) => {
    if(newVal){
        model.price = model.cost
    }
}, { deep: true });

watch(() => model.cost, (newVal) => {
    if(newVal && model.cost_as_adjustment){
        model.price = model.cost
    }
}, { deep: true });

watch(() => model.cost, (newVal) => {
    if(newVal && model.cost_as_adjustment){
        model.price = model.cost
    }
}, { deep: true });

watch(() => model.type, (newVal) => {
    if(newVal && newVal === 'service'){
        model.add_to_inventory = false;
        model.cost_as_adjustment = false;
        model.condition = conditions[0].value;
        model.sku = null;
    }
}, { deep: true });

watch(() => model.add_to_inventory, (newVal) => {
    if(!newVal){
        model.cost_as_adjustment = false;
         model.condition = conditions[0].value;
         model.sku = null
    }
}, { deep: true });


const handleSubmit = async () => {
    const result = await v$.value.$validate();
    if (result) {
        if(model.cost_as_adjustment){
           
            model.refurbish = {
                id: null,
                status: 'pending',
            }
        }
        if(model.add_to_inventory && typeof model.id === 'string'){
            if (!model.inventory) {
                model.inventory = {}
            }
            model.inventory.sku = model.sku
        }

        model.quantity = props.selectedItem ? props.selectedItem.quantity :  +1
        const  payload = {
                ...model,
                'fault_item_id' : props.item?.id ?? store.state.workOrderDetail?.active_item_id ?? null
        }
        store.dispatch('quote/storeMiscellaneousItem', payload).then((res)=>{
            store.dispatch('workOrderDetail/updateFaultItem', res.data.data);
            closeDrawer();
            getTimeLine();
            getSummary();
        }).catch((err)=>{
            console.log(err);
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        });
        return; 
    
        
    }
}

function setInventoryOption(option) {
    if (option === 'none') {
        model.add_to_inventory = false;
        model.cost_as_adjustment = false;
    } else if (option === 'add') {
        model.add_to_inventory = true;
        model.cost_as_adjustment = false;
    } else if (option === 'buyback') {
        model.add_to_inventory = true;
        model.cost_as_adjustment = true;
    }
}
function getSummary(){
    if(!store.state.workOrderDetail?.data?.id ) return;
   return store.dispatch('workOrderDetail/getSummary', { url: `/workorder-summary/${store.state.workOrderDetail?.data?.id}` }).then((res) => {
        return res;
    }).catch((error)=>{
        console.log(error)
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    })
}
</script>
