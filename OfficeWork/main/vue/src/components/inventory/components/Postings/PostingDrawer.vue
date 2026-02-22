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
                                                    <DialogTitle class="text-base font-semibold leading-6 text-gray-900">Posting Summary</DialogTitle>
                                                    <p class="text-sm text-gray-500">Detailed summary of postings.</p>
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
                                            <div class="mb-2 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6 px-6">
                                                <div class="relative col-span-6 mt-6 ">
                                                    <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                                        <div class="w-full border-t border-gray-300" />
                                                    </div>
                                                    <div class="relative flex justify-center">
                                                        <span class="bg-white px-2 text-sm text-gray-500"> Posting Details</span>
                                                    </div>
                                                </div>
                                                <div class="col-span-6 col-start-1">
                                                    <label for="vendor" class="block text-sm font-medium leading-6 text-gray-900">Vendor</label>
                                                    <div class="w-full mt-2">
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
                                                                        placeholder="Search Vendor by Name, Email, Phone ..."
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
                                                                    <div  v-if="showDropdown && filteredVendors.length > 0" ref="dropdownRef" class="absolute z-10 mt-1 max-h-72  w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                        <div v-for="person in filteredVendors" :key="person.id" :value="person"  >
                                                                            <div  :class="['group flex  select-none items-center rounded-md p-2 cursor-pointer',  'hover:bg-gray-100 hover:text-gray-900']" @click="selectedVendor = person ; showDropdown = false">
                                                                                 <span class="inline-flex min-h-8 min-w-8 max-h-8 max-w-8 items-center justify-center rounded-full bg-gray-500">
                                                                                        <span class="text-sm font-medium leading-none text-white">{{ person.name_prefix }}</span>
                                                                                        </span>
                                                                                        <div class="ml-3 flex-auto divide-x divide-gray-200 flex gap-x-2">
                                                                                        <span class="truncate flex items-center">
                                                                                            {{ person.full_name }}
                                                                                            <span
                                                                                            v-if="person.business?.name"
                                                                                            class="ml-2 inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700"
                                                                                            >
                                                                                            {{ person.business?.name }}
                                                                                            </span>
                                                                                            <TruckIcon :class="['ml-2 size-5']" v-tooltip:top="'Supplier'"></TruckIcon>
                                                                                        </span>
                                                                                        <span v-if="person.email" class="pl-2 text-gray-500">{{ person.email }}</span>
                                                                                        <span v-if="person.phone" class="pl-2 text-gray-500">{{ person.phone }}</span>
                                                                                        </div>
                                                                                <ChevronRightIcon  class="group-hover:block hidden ml-3 h-5 w-5 flex-none text-gray-400" aria-hidden="true" />
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div v-if="selectedVendor" class="rounded-lg border border-gray-200 bg-white mt-2 px-6 py-5 shadow-sm text-sm">
                                                        <dt class="text-gray-900 flex items-center align-center">
                                                            <div class="flex items-center gap-2 mb-1 flex-1">
                                                                        <span class="font-medium text-gray-900">
                                                                            {{ selectedVendor?.full_name ? (selectedVendor?.full_name ) : 'Walk-In Customer' }}
                                                                        </span>
                                                                        <span v-if="selectedVendor?.business?.name"
                                                                            class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">
                                                                            {{ selectedVendor?.business?.name }}
                                                                        </span>
                                                                        <TruckIcon v-if="selectedVendor?.client?.type === 'supplier'"
                                                                            class=" size-5 inline-flex items-center" v-tooltip:top="'Supplier'" />
                                                                    </div>
                                                            <div class="sm:ml-6 sm:mt-0 sm:flex-shrink-0">
                                                                <button type="button" @click="selectedVendor = null" class="-m-2.5 flex items-center justify-center bg-white p-2.5 text-gray-400 hover:text-gray-500">
                                                                    <span class="sr-only">Remove</span>
                                                                    <TrashIcon class="h-5 w-5" aria-hidden="true" />
                                                                </button>
                                                            </div>
                                                        </dt>
                                                        <dd class=" text-gray-500">
                                                            <span class="text-gray-800">Email: </span>  {{ selectedVendor.email ?? 'Not set'  }}
                                                            <br /> <span class="text-gray-800">Phone: </span>  {{ selectedVendor.phone ?? 'Not set' }}
                                                            <br /><span class="text-gray-800">Address: </span>  {{ selectedVendor.address ?? 'Not set' }}
                                                            <br /><span class="text-gray-800">Balance:
                                                            <span v-if="selectedVendor.balance === 0 " class="text-sm font-normal text-gray-500">{{ $formatAmount(selectedVendor.balance ?? 0) }}</span>
                                                            <span v-else class="text-sm font-semibold text-red-500">{{ $formatAmount(selectedVendor.balance ?? 0) }}</span>
                                                             </span>
                                                        </dd>
                                                    </div>
                                                </div>

                                                <div class="sm:col-span-3 sm:col-start-1">
                                                    <ValidatedInput
                                                        type="text" name="reference_no" label="Reference No"
                                                        :isRequired="false"
                                                        placeholder="" v-model="model.reference_no" />
                                                </div>
                                                <div class="sm:col-span-3">
                                                    <label for="employee" class="block text-sm font-medium leading-6 text-gray-900">Reference Date</label>
                                                    <div class="mt-2">
                                                        <VueDatePicker time-picker-inline  v-model="model.date" placeholder="Select Date" :teleport="true" ></VueDatePicker>
                                                    </div>
                                                </div>
                                                <div class="sm:col-span-6 sm:col-start-1">
                                                    <label for="lead_comment"
                                                           class="block text-sm font-medium leading-6 text-gray-900">Note</label>
                                                    <div class="mt-2">
                                                    <textarea v-model="model.note" name="lead_comment" rows="3"
                                                              class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                    </div>
                                                    <p class="mt-3 text-sm leading-6 text-gray-600">Write a few sentences about Posting.</p>
                                                </div>
                                            </div>
                                           <div class="px-6">
                                               <InventoryComponent @selectItem="selectItem" :show_only_products="true"/>
                                           </div>
                                            <div class="space-y-2 px-4  sm:grid sm:gap-4 sm:space-y-0 sm:px-6 sm:py-2">
                                                <table class="w-full text-left">
                                                    <thead class="bg-gray-100">
                                                    <tr class="text-sm leading-6 text-gray-900 border-b border-gray-900/5">
                                                        <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold text-gray-900">
                                                            <span>Item / Services</span>
                                                        </th>
                                                        <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                                                            Unit Cost
                                                        </th>
                                                        <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                                                            Quantity
                                                        </th>
                                                        <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold text-gray-900">
                                                            Total
                                                        </th>
                                                        <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold text-gray-900">
                                                        </th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr v-for="(item, key) in model.inventory_items" :key="key"  class="border-b py-3.5 border-gray-900/10">
                                                        <td class="">
                                                            <div class="px-3 text-sm font-medium">{{ (item.name) }}</div>
                                                        </td>
                                                        <td class="px-4 py-3.5 text-sm text-gray-500 ">
                                                            <input
                                                                v-model.number="item.unit_cost"
                                                                type="number"
                                                                min="0"
                                                                class="w-32 rounded-md border-0 py-1 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                            />
                                                        </td>
                                                        <td class="px-4 py-3.5 text-sm text-gray-500 ">
                                                            <input
                                                                v-model.number="item.received_quantity"
                                                                type="number"
                                                                min="0"
                                                                class="w-32 rounded-md border-0 py-1 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                            />
                                                        </td>
                                                        <td class="px-4 py-3.5 text-sm text-gray-500 ">
                                                            <div><span>{{ $formatAmount(item.unit_cost * item.received_quantity) }}</span></div>
                                                        </td>
                                                        <td class="px-4 py-3.5 text-sm text-gray-500 ">
                                                            <TrashIcon class="text-gray-500 h-5 w-5 cursor-pointer" @click="removeItem(key)"/>
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                                <div v-if="model?.inventory_items.length === 0" class="border-t border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
                                                    <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                                                    <p class="mt-4 font-semibold text-gray-900">No record found</p>
                                                    <p class="mt-2 text-gray-500">We couldn’t find anything. Please try again.</p>
                                                </div>
                                                <div class="flex justify-end mt-2 text-right" :class="[!model.inventory_items.length > 0 ? 'border-t border-gray-200':'']" >
                                                    <div class="w-1/2 text-sm">
                                                        <div class="px-6 py-2 flex justify-between">
                                                            <span class="font-normal text-gray-500">Subtotal</span>
                                                            <span class="text-sm font-normal text-gray-500">{{ $formatAmount(calculateSubtotal() || 0) }}</span>
                                                        </div>
                                                        <div class="px-6 py-2 flex justify-between">
                                                            <span class="font-normal text-gray-500">Shipping</span>
                                                            <input
                                                                type="number"
                                                                v-model.number="model.shipping"
                                                                min="0"
                                                                @input="calculateTotal()"
                                                                class="w-24 rounded-md border-0 py-1 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                            />
                                                        </div>
                                                        <div class="px-6 py-2 flex justify-between">
                                                            <span class="font-normal text-gray-500">Other</span>
                                                            <input
                                                                type="number"
                                                                v-model.number="model.other"
                                                                min="0"
                                                                @input="calculateTotal()"
                                                                class="w-24 rounded-md border-0 py-1 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                            />
                                                        </div>

                                                        <div class="px-6 py-2 flex justify-between border-t border-gray-200">
                                                            <span class="text-sm font-semibold text-gray-900">Total</span>
                                                            <span class="text-sm font-semibold text-gray-900">{{ $formatAmount(calculateTotal() || 0 )}}</span>
                                                        </div>
                                                    </div>
                                                </div>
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
    TransitionRoot,
} from '@headlessui/vue'
import { XMarkIcon, NoSymbolIcon, UserCircleIcon, TruckIcon } from '@heroicons/vue/24/outline'
import {
    ChevronRightIcon
} from "@heroicons/vue/24/outline/index.js";
import store from "../../../../store/index.js";
import {
    ChevronUpDownIcon,
    MagnifyingGlassIcon,
    TrashIcon
} from "@heroicons/vue/20/solid/index.js";
import VueDatePicker from "@vuepic/vue-datepicker";
import ValidatedInput from "../../../reuseable/form/inputs/ValidatedInput.vue";
import InventoryComponent from "../../../reuseable/InventoryComponent.vue";
const props = defineProps(['open', 'posting', 'purchase_order_items_model'])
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


let model = reactive(initialStates());
const query = ref('')
const showDropdown = ref(false);
const expenseDrawerOpen = ref(false);

const toggleDropdown = () => {
    showDropdown.value = !showDropdown.value;
};

const vendors = computed( () => store.state.vendor.data)
const selectedVendor = ref(null)
const filteredVendors = computed(() =>
    query.value === ''
        ? vendors.value
        : vendors.value.filter((customer) => {
            const searchQuery = query.value.toLowerCase();
            const fullNameMatch = customer.name.toLowerCase().includes(searchQuery);
            const emailMatch = customer.email ? customer.email.toLowerCase().includes(searchQuery) : false;
            const phoneMatch = customer.phone ? customer.phone.toLowerCase().includes(searchQuery) : false;
            return fullNameMatch || emailMatch || phoneMatch;
        })
)

function handleBlur(){
    setTimeout(() => {
        showDropdown.value = false;
        query.value = '';
    }, 250);
}
watch(selectedVendor,  (newVal, oldVal) => {
    if(newVal){
        model.vendor_id = newVal?.id;
    }else {
        model.vendor_id = null
    }
});




watch(()=> props.open, async (newVal) => {
    if(newVal){
         getVendors()
        if(props.posting){
            model.reference_no = props.posting.reference_no
            model.vendor_id = props.posting.vendor.id
            model.shipping = props.posting.shipping;
            model.other =  props.posting.other;
            model.inventory_items =  props.posting.inventory_items;
            selectedVendor.value = vendors.value.find(vendor => vendor.id === props.posting.vendor.id)
        }
        calculateTotal()
    }

});
function selectItem(data) {
    if(Array.isArray(data)){
    data.forEach(item => {
        model.inventory_items.push({
            ...item,
            received_qty: 0,
            received_quantity: 0,
            unit_cost: item.inventory_item[0]?.cost || 0,
            inventory_item_id: item.inventory_item[0]?.id
        });
    });}else{
        model.inventory_items.push({
            ...data,
            received_qty: 0,
            received_quantity: 0,
            unit_cost: data.inventory_item[0]?.cost || 0,
            inventory_item_id: data.inventory_item[0]?.id
        });
    }
}
function calculateSubtotal() {
    model.subtotal = model.inventory_items.reduce((acc, item) => acc + (item.received_quantity * item.unit_cost), 0);
    return model.subtotal;
}

function calculateTotal() {
    model.total = calculateSubtotal() + model.shipping + model.other;
    return model.total || 0;
}
function getVendors(){
    store.dispatch('vendor/getVendors')
}
const close = () => {
    Object.assign(model, initialStates());
    selectedVendor.value = null
    emit('close')
}
const validation_errors = ref({});
function createPosting() {
    return new Promise((resolve, reject) => {
        store.dispatch('posting/createORUpdate', model).then(async (res) => {
            store.dispatch('notification/showSuccessNotification', {
                message: 'Posting created successfully'
            }, {root: true});
            if(!model.id) {
                emit('postingCreated')
            }
            resolve(res);
        }).catch((error) => {
            if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
                let errors = error.response.data.errors;
                validation_errors.value = {
                    ...JSON.parse(JSON.stringify(errors))
                }
            } else {
                console.error('Error:', error.message || 'Unknown error');
            }
            store.dispatch('notification/showErrorNotification', {message: 'Something went wrong'}, {root: true});
            reject(error);
        });
    });
}

function handleSave() {
    createPosting().then(() => {
       close();
    })
}
function handleSaveAndAddExpense() {
    createPosting().then(() => {
        emit('close');
        expenseDrawerOpen.value = true
        expense.value = model
    })
}
function closeExpenseDrawer(){
    expenseDrawerOpen.value = false
    expense.value = null
    Object.assign(model, initialStates());
    selectedVendor.value = null
    emit('reOpenDrawer')
}
function removeItem(key) {
    model.inventory_items.splice(key, 1);
    calculateSubtotal();
    calculateTotal();
}
</script>
