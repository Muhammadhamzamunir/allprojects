<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-40"  @close="close">
            <div class="fixed inset-0" />

            <div class="fixed inset-0 overflow-y-scroll">
                <div class="absolute inset-0 overflow-y-scroll">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                        <TransitionChild as="template" enter="transform transition ease-in-out duration-500 sm:duration-700" enter-from="translate-x-full" enter-to="translate-x-0" leave="transform transition ease-in-out duration-500 sm:duration-700" leave-from="translate-x-0" leave-to="translate-x-full">
                            <DialogPanel class="pointer-events-auto w-screen max-w-2xl">
                                <div class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl">
                                    <div class="flex-1">
                                        <!-- Header -->
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle class="text-base font-semibold leading-6 text-gray-900">Refund</DialogTitle>
                                                    <p class="text-sm text-gray-500">Refunds.</p>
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
                                            <div class="mb-2 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6 p-6">
                                                <div class="mt-3 col-span-full sm:mt-0 w-full" >
                                                    <label for="desktop-search-candidate" class="sr-only">Search</label>
                                                    <div class="flex rounded-md shadow-sm">
                                                        <div class="relative flex-grow focus-within:z-10" >
                                                            <div class="relative "  >
                                                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                                                    <MagnifyingGlassIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                                </div>
                                                                <input
                                                                    v-model="query"
                                                                    @click="showDropdown = true "
                                                                    class="hidden w-full  rounded-md border-0 py-1.5 pl-10 text-sm leading-6 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:block"
                                                                    placeholder="Search Customer by Name, Email, Phone ..."
                                                                    autocomplete="off"
                                                                    @blur="handleBlur"
                                                                />
                                                                <button
                                                                    type="button"
                                                                    @click="toggleDropdown"
                                                                    @blur="handleBlur"
                                                                    class="absolute inset-y-0 right-0 flex items-center rounded-r-md px-2 focus:outline-none"
                                                                >
                                                                    <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                                </button>
                                                                <div v-if="showDropdown " ref="dropdownRef" @scroll="handlePaginatedScroll" class="absolute z-10 mt-1 max-h-72  w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                    <div v-if="!isLoading && customers.length > 0" v-for="person in customers" :key="person.id" :value="person"  >
                                                                        <div  :class="['group flex  select-none items-center rounded-md p-2 cursor-pointer',  'hover:bg-gray-100 hover:text-gray-900']" @click="selectedCustomer = person ; showDropdown = false">
                                                                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gray-500">
                                                                        <span class="text-sm font-medium leading-none text-white">{{ person.name_prefix}}</span>
                                                                    </span>
                                                                            <div class="ml-3 flex-auto divide-x divide-gray-200 flex gap-x-2">
                                                                                <span class="truncate">{{ (person.full_name) }}</span>
                                                                                <span v-if="person.email" class="pl-2 text-gray-500">{{ (person.email) }}</span>
                                                                                <span v-if="person.phone" class="pl-2 text-gray-500">{{ (person.phone) }}</span>
                                                                            </div>
                                                                            <ChevronRightIcon  class="group-hover:block hidden ml-3 h-5 w-5 flex-none text-gray-400" aria-hidden="true" />
                                                                        </div>
                                                                    </div>
                                                                    <div v-if="customers.length === 0 && !isLoading" class="py-6 w-full flex justify-center items-center flex-col">
                                                                        <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                                                                        <p class="mt-4 font-semibold text-gray-900">No results found</p>
                                                                        <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
                                                                    </div>
                                                                    <div v-if="isLoading || isAPIInProgress" class="py-6 w-full flex justify-center items-center flex-col " :class="[isAPIInProgress ? '' : 'min-h-48']">
                                                                        <Loader  :isLoading="true" />
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="relative col-span-6 mt-6 ">
                                                    <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                                        <div class="w-full border-t border-gray-300" />
                                                    </div>
                                                    <div class="relative flex justify-center">
                                                        <span class="bg-white px-2 text-sm text-gray-500"> Refund Details</span>
                                                    </div>
                                                </div>

                                                <div class="sm:col-span-3 sm:col-start-1">
                                                    <ValidatedInput
                                                        type="text" name="reference_no" label="Reference No"
                                                        :isRequired="false"
                                                        placeholder="" v-model="model.reference_no" />
                                                </div>
                                                <div class="sm:col-span-3">
                                                    <label for="employee" class="block text-sm font-medium leading-6 text-gray-900">Date</label>
                                                    <div class="mt-2">
                                                        <VueDatePicker time-picker-inline  v-model="model.date" placeholder="Select Date" :teleport="true" :format="$dateRangeFormat()"></VueDatePicker>
                                                    </div>
                                                </div>
                                                <div class="sm:col-span-6 sm:col-start-1">
                                                    <label for="lead_comment"
                                                           class="block text-sm font-medium leading-6 text-gray-900">Note</label>
                                                    <div class="mt-2">
                                                    <textarea v-model="model.note" name="lead_comment" rows="3"
                                                              class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                    </div>
                                                    <p class="mt-3 text-sm leading-6 text-gray-600">Write a few sentences about Refund.</p>
                                                </div>
                                            </div>
                                           <div class="px-6">
                                               <InventoryComponent @selectItem="selectItem" :show_only_products="true"/>
                                           </div>
                                            <div class="mb-5 px-6 h-full w-full flex-auto scroll-py-4 overflow-y-auto md:mt-6  lg:mt-0 ">
                                                <sale-item-component :saleItems="model.quote.items" :from="'sale'" @handleInputChange="handleInputChange" @removeItem="removeItem"></sale-item-component>
                                            </div>
                                            <div class="flex-shrink-0 border-t border-gray-200 px-4 py-5 sm:px-6">
                                                <div class="flex justify-end space-x-3">
                                                    <button type="button"
                                                            class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                            @click="close">Cancel</button>
                                                    <button type="button"  @click="handleSave"
                                                            class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
<!--                                                    <button type="button"  @click="handleSaveAndAddExpense"-->
<!--                                                            class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save & Create Expense</button>-->
                                                </div>
                                            </div>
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
<!--    <ExpenseDrawer referenceType="'purchase_order'" :type="'expense'" :open="expenseDrawerOpen" :expense="expense" @close="closeExpenseDrawer"></ExpenseDrawer>-->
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
import { XMarkIcon, NoSymbolIcon } from '@heroicons/vue/24/outline'
import {
    ChevronRightIcon
} from "@heroicons/vue/24/outline/index.js";
import {
    ChevronUpDownIcon,
    MagnifyingGlassIcon
} from "@heroicons/vue/20/solid/index.js";
import VueDatePicker from "@vuepic/vue-datepicker";
import InventoryComponent from "../reuseable/InventoryComponent.vue";
import store from "../../store/index.js";
import ValidatedInput from "../reuseable/form/inputs/ValidatedInput.vue";
import Loader from "../reuseable/Loader.vue";
import SaleItemComponent from "./SaleItemComponent.vue";
const props = defineProps(['open', 'data'])
const emit = defineEmits(['close','reOpenDrawer', 'postingCreated'])
const expense = ref(null)
function initialStates() {
    return {
        id: null,
        grn_id: null,
        reference_no: null,
        date: new Date(),
        vendor_id: null,
        note: null,
        inventory_items: [],
        subtotal: 0,
        total: 0,
        shipping:0,
        other: 0

    }
}
const customers = computed(() => store.state.customer.customers);

const meta = computed(()=> store.state.customer.meta)
let model = reactive(initialStates());
const query = ref('')
const showDropdown = ref(false);
function selectItem(data) {
    data.forEach(item => {
        model.inventory_items.push({
            ...item,
            received_qty: 0,
            received_quantity: 0,
            unit_cost: item.inventory_item[0]?.cost || 0,
            inventory_item_id: item.inventory_item[0]?.id
        });
    });
}
function calculateSubtotal() {
    model.subtotal = model.inventory_items.reduce((acc, item) => acc + (item.received_quantity * item.unit_cost), 0);
    return model.subtotal;
}
watch(()=>props.data, (newVal, oldVal) => {
    if(newVal){
        const data = JSON.parse(JSON.stringify(newVal));
        Object.assign(model, data);

    }
})
function calculateTotal() {
    model.total = calculateSubtotal() + model.shipping + model.other;
    return model.total || 0;
}

const close = () => {
    Object.assign(model, initialStates());
    emit('close')
}
const validation_errors = ref({});
function createPosting() {
    return new Promise((resolve, reject) => {
        // store.dispatch('posting/createORUpdate', model).then(async (res) => {
        //     store.dispatch('notification/showSuccessNotification', {
        //         message: 'Posting created successfully'
        //     }, {root: true});
        //     if(!model.id) {
        //         emit('postingCreated')
        //     }
        //     resolve(res);
        // }).catch((error) => {
        //     if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
        //         let errors = error.response.data.errors;
        //         validation_errors.value = {
        //             ...JSON.parse(JSON.stringify(errors))
        //         }
        //     } else {
        //         console.error('Error:', error.message || 'Unknown error');
        //     }
        //     store.dispatch('notification/showErrorNotification', {message: 'Something went wrong'}, {root: true});
        //     reject(error);
        // });
    });
}
const isLoading = ref(false)
watch(showDropdown, (newVal, oldVal) => {
    if(newVal){
        getCustomers()
    }
})
function getCustomers(){
    isLoading.value = true
    store.dispatch('customer/getCustomers', {url :`/customers?paginate_type=cursor&query=${query.value}`}).finally(()=> isLoading.value = false);
}
watch(query, (newVal, oldVal) => {
    const trimmed = newVal.trim();
    if (trimmed !== '') {
        getCustomers();
    } else if (oldVal.trim() !== '') {
        getCustomers();
    }

})
const dropdownRef = ref(null);
const isAPIInProgress = ref(false);
function handleBlur(){
    setTimeout(() => {
        showDropdown.value = false;
        query.value = '';
    }, 250);
}
const toggleDropdown = () => {
    showDropdown.value = !showDropdown.value;
};
function handlePaginatedScroll(){
    const el = dropdownRef.value
    let pagination =  meta.value
    if (el) {
        const scrollBottom = el.scrollTop + el.clientHeight
        const scrollHeight = el.scrollHeight

        const buffer = 20

        if (scrollHeight - scrollBottom <= buffer) {
            if(pagination.next_cursor && !isAPIInProgress.value){
                isAPIInProgress.value = true
                store.dispatch('customer/getCustomersWithCursor' ,{url :`/customers?paginate_type=cursor&cursor=${pagination.next_cursor}&query=${query.value}`}).finally(() => {
                    isAPIInProgress.value = false;
                    scrollUpSlightly(dropdownRef.value)
                });
            }

        }
    }
}
function scrollUpSlightly(el, offset = 55) {
    if (el && el.scrollTop > offset) {
        el.scrollTop -= offset;
    }
}
function handleSave() {
    createPosting().then(() => {
       close();
    })
}
function removeItem(key) {
    model.inventory_items.splice(key, 1);
    calculateSubtotal();
    calculateTotal();
}
</script>
