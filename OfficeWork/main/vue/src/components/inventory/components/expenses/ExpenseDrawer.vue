<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30"  @close="close">
            <div class="fixed inset-0" />

            <div class="fixed inset-0 overflow-y-scroll">
                <div class="absolute inset-0 overflow-y-scroll">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                        <TransitionChild as="template" enter="transform transition ease-in-out duration-500 sm:duration-700" enter-from="translate-x-full" enter-to="translate-x-0" leave="transform transition ease-in-out duration-500 sm:duration-700" leave-from="translate-x-0" leave-to="translate-x-full">
                            <DialogPanel class="pointer-events-auto w-screen max-w-2xl" >
                                <div class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl" @click="handleBlur">
                                    <div class="flex-1 flex flex-col">
                                        <!-- Header -->
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle class="text-base font-semibold leading-6 text-gray-900">Expense Summary</DialogTitle>
                                                    <p class="text-sm text-gray-500">Detailed summary of expenses.</p>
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
                                        <div class="space-y-6 sm:space-y-0 sm:divide-gray-200 sm:py-0 flex flex-col flex-1">
                                            <!-- GRN Details -->
                                            <div class="mb-2 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6 px-6">
                                                <div class="relative col-span-6 mt-6 ">
                                                    <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                                        <div class="w-full border-t border-gray-300" />
                                                    </div>
                                                    <div class="relative flex justify-center">
                                                        <span class="bg-white px-2 text-sm text-gray-500"> Expense Details</span>
                                                    </div>
                                                </div>
                                                <div class="col-span-6 col-start-1">
                                                    <label for="vendor" class="block text-sm font-medium leading-6 text-gray-900">Expense Against <span class="text-red-600 text-[15px]">*</span></label>
                                                    <div class="w-full mt-2">
                                                        <label for="desktop-search-candidate" class="sr-only">Search</label>
                                                        <ClientSearchDropDown v-model="selectedCustomer" :filters="['customer', 'supplier', 'employee']"/>
                                                        <p v-if="customerRequiredErrorMsg" :key="customerRequiredErrorMsg" class="mt-2 text-sm text-red-600">{{ customerRequiredErrorMsg }}</p>
                                                    </div>
                                                    <div v-if="selectedCustomer" class="rounded-lg border border-gray-200 bg-white mt-2 px-6 py-5 shadow-sm text-sm">
                                                        <dt class="text-gray-900 flex items-center align-center">
                                                            <div class="flex flex-1 items-center">
                                                                <div>
                                                                    <div class="font-medium text-gray-900 flex items-center">{{ selectedCustomer?.clientable?.full_name || '' }}
                                                                        <span v-if="selectedCustomer?.business" class="ml-2 inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">{{ selectedCustomer?.business?.name }}</span>
                                                                        <TruckIcon v-if="selectedCustomer.type.includes('supplier')" :class="['ml-2 size-5']" v-tooltip:top="'Supplier'"></TruckIcon>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="sm:ml-6 sm:mt-0 sm:flex-shrink-0">
                                                                <button type="button" @click="selectedCustomer = null" class="-m-2.5 flex items-center justify-center bg-white p-2.5 text-gray-400 hover:text-gray-500">
                                                                    <span class="sr-only">Remove</span>
                                                                    <TrashIcon class="h-5 w-5" aria-hidden="true" />
                                                                </button>
                                                            </div>
                                                        </dt>
                                                        <dd class="mt-2 text-gray-500">
                                                            <span class="text-gray-800">Email: </span>  {{ selectedCustomer?.clientable?.email ?? 'Not set'  }}
                                                            <br /> <span class="text-gray-800">Phone: </span>  {{ selectedCustomer?.clientable?.phone ?? 'Not set' }}
                                                            <br /><span class="text-gray-800">Address: </span>  {{ selectedCustomer?.clientable?.address ?? 'Not set' }}
                                                            <br /><span class="text-gray-800">Balance:
                                                                    <span v-if="selectedCustomer?.clientable?.balance === 0 " class="text-sm font-normal text-gray-500">{{ $formatAmount(selectedCustomer?.clientable?.balance ?? 0) }}</span>
                                                                    <span v-else class="text-sm font-semibold text-red-500">{{ $formatAmount(selectedCustomer?.clientable?.balance ?? 0) }}</span>
                                                                </span>
                                                            <br />
                                                        </dd>
                                                    </div>
                                                </div>
                                                <div class="sm:col-span-3 sm:col-start-1">
                                                    <label for="employee" class="block text-sm font-medium leading-6 text-gray-900">Date</label>
                                                    <div class="mt-2">
                                                        <VueDatePicker time-picker-inline  v-model="model.date" placeholder="Select Date" :teleport="true" :format="$dateRangeFormat()"></VueDatePicker>
                                                    </div>
                                                </div>
                                                <div class="sm:col-span-3">
                                                    <ValidatedInput
                                                        type="text" name="reference_no" label="Reference (If Any)"
                                                        :isRequired="false"
                                                        placeholder="" v-model="model.reference_no" />
                                                </div>
                                            </div>
                                            <!-- Payments -->
                                            <div class=" px-4 sm:grid sm:gap-2 sm:space-y-0 sm:px-6 sm:py-2">
                                                <table class="w-full ">
                                                    <thead class="bg-gray-100">
                                                    <tr class="text-sm leading-6 text-gray-900 border-b border-gray-900/5">
                                                        <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold text-gray-900">
                                                            <span>Category</span>
                                                        </th>
                                                        <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold flex justify-end text-gray-900 mr-20">
                                                            Amount
                                                        </th>
                                                    </tr>
                                                    </thead>
                                                    <tbody class="relative">
                                                    <tr v-for="item in model.items" :key="item" class="py-3.5">
                                                        <td class="pt-3.5">
                                                            <div class="">
                                                                <select id="reasons" name="reasons" v-model="item.reason" class="w-[85%] block rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                    <option :value="null"> Select </option>
                                                                    <option :value="reason" v-for="reason in reasons">{{reason}}</option>
                                                                </select>
                                                            </div>
                                                        </td>
                                                        <td class="px-4 pt-3.5 pb-0 text-sm text-gray-500 flex flex-1 justify-end ">
                                                            <input
                                                                v-model.number="item.amount"
                                                                type="number"
                                                                min="0"
                                                                step="0.01"
                                                                @input="format(item)"
                                                                class="w-32 rounded-md border-0 py-1.5 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                            />
                                                        </td>
                                                    </tr>
                                                    <tr
                                                        class="px-3 text-sm font-semibold text-indigo-600 hover:text-indigo-500 cursor-pointer pt-3"
                                                        @click="addMoreExpense"
                                                    >
                                                        + Add more
                                                      </tr>
                                                    </tbody>

                                                </table>
                                                <div class="flex justify-end pt-1 text-right py-2 border-t border-gray-900/10">
                                                    <div class="w-1/3 text-sm py-2">
                                                        <div class="px-4 flex justify-between ">
                                                            <span class="text-sm font-semibold text-gray-900">Total</span>
                                                            <span class="text-sm font-semibold text-gray-900">{{ $formatAmount(calculateTotal() || 0 )}}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="pb-6 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6 px-6">
                                                <div class="sm:col-span-6 sm:col-start-1 w-full">
                                                    <label for="lead_comment"
                                                           class="block text-sm font-medium leading-6 text-gray-900">Note</label>
                                                    <div class="mt-2">
                                                    <textarea v-model="model.note" name="lead_comment" rows="3"
                                                              class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                    </div>
                                                    <p class="mt-3 text-sm leading-6 text-gray-600">Write a few sentences
                                                        about Expense.</p>
                                                </div>
<!--                                                <div class="sm:col-span-full">-->
<!--                                                    <label for="type" class="block text-sm font-medium leading-6 text-gray-900 mb-2.5">File </label>-->
<!--                                                    <div-->
<!--                                                        class="mt-2  rounded-lg border border-dashed border-gray-900/25  pb-10 pt-0.5"-->
<!--                                                        :class="{ 'bg-blue-100': isDragging }"-->
<!--                                                        @dragover.prevent="isDragging = true"-->
<!--                                                        @dragleave.prevent="isDragging = false"-->
<!--                                                        @drop.prevent="handleDrop"-->
<!--                                                    >-->
<!--                                                        <div id="progressBar" v-if="isUploading"   :style="{ width: progress + '%' }"  class="group border-l-4    border-indigo-600 py-2 pl-4  pb-10 md:border-l-0 md:border-t-4 md:pb-0 md:pl-0 md:pt-4"/>-->

<!--                                                        <div class="text-center pt-10 flex justify-center px-6">-->

<!--                                                        </div>-->
<!--                                                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">-->
<!--                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v20c0 4.418 7.163 8 16 8 1.381 0 2.721-.087 4-.252M8 14c0 4.418 7.163 8 16 8s16-3.582 16-8M8 14c0-4.418 7.163-8 16-8s16 3.582 16 8m0 0v14m0-4c0 4.418-7.163 8-16 8S8 28.418 8 24m32 10v6m0 0v6m0-6h6m-6 0h-6" />-->
<!--                                                        </svg>-->
<!--                                                        <div class="mt-4 flex text-sm justify-center leading-6 text-gray-600">-->
<!--                                                            <label for="file-upload" class="relative cursor-pointer rounded-md bg-white font-semibold text-indigo-600  hover:text-indigo-500">-->
<!--                                                                <input-->
<!--                                                                    id="file-upload"-->
<!--                                                                    name="file-upload"-->
<!--                                                                    accept=""-->
<!--                                                                    type="file"-->
<!--                                                                    class="sr-only"-->
<!--                                                                    ref="fileInput"-->
<!--                                                                    @change="handleFileChange"-->
<!--                                                                />-->
<!--                                                                <span  v-if="!model.image">Upload a file</span>-->
<!--                                                            </label>-->
<!--                                                            <div v-if="model.image" class="mt-4 text-center">-->
<!--                                                                <p class="text-lg font-semibold text-gray-900">{{ model.image.name }}</p>-->
<!--                                                                <p class="text-sm text-gray-500">{{ model.image.type }}, {{ model.image.size }}</p>-->
<!--                                                                <button type="button" @click="model.image = null; " class="mt-2 text-sm  text-center font-semibold text-indigo-600 hover:text-indigo-900">Change file</button>-->
<!--                                                            </div>-->
<!--                                                            &lt;!&ndash;                                                        <div v-else>&ndash;&gt;-->
<!--                                                            &lt;!&ndash;                                                            <span class="mx-1"> or drag and drop</span>&ndash;&gt;-->
<!--                                                            &lt;!&ndash;                                                        </div>&ndash;&gt;-->
<!--                                                        </div>-->
<!--                                                    </div>-->
<!--                                                    <p v-if="errorMessage.length > 0 " :key="errorMessage" class="mt-2 text-sm text-red-600" v-for="errorMessage in errorMessage">{{ errorMessage }}</p>-->
<!--                                                </div>-->
                                                <div class="sm:col-span-3">
                                                    <label for="reasons" class="block text-sm font-medium leading-6 text-gray-900">Payment Method</label>
                                                    <select id="reasons" name="reasons" v-model="model.payment_method" class="w-full  mt-2.5 block rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                        <option :value="method.value" v-for="method in payment_methods">{{method.label}}</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="flex items-end w-full flex-1">
                                            <div class=" border-t border-gray-200 w-full px-4 py-5 sm:px-6  ">
                                                <div class="flex justify-end space-x-3 ">
                                                    <button type="button"
                                                            class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                            @click="close">Cancel</button>
                                                    <button type="button"  @click="createExpense"
                                                            class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
                                                </div>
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
import { XMarkIcon,TruckIcon, UserIcon,UserGroupIcon } from '@heroicons/vue/24/outline'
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
const props = defineProps(['open','expense', 'purchaseOrder', 'referenceType', 'type', 'referenceData'])
const emit = defineEmits(['close','expenseCreated'])
import ClientSearchDropDown from '../../../reuseable/ClientSearchDropDown.vue';
const isDragging = ref(false);
const fileInput = ref(null);
const progress = ref(0);
const errorMessage = ref([]);
const customerRequiredErrorMsg = ref(false)
function getVendors(){
    store.dispatch('vendor/getVendors')
}
const currentFilter = ref('all');
const updateFilter = (newFilter) => {
    // setTimeout(() => {
    //     showDropdown.value = true;
    // }, 260);
    showDropdown.value = true;
    currentFilter.value = newFilter;
};
watch([()=>props.open] ,([newVal])=>{
    if(newVal){
        model.payment_method = payment_methods.value[0].value;
        if (props.referenceData && props.referenceData.length > 0 && props.referenceType === 'payroll') {
            model.reference_no = props.referenceData.reduce((acc, data) => {
                return acc ? acc + ',' + data?.commission?.commissionable?.uid : data?.commission?.commissionable?.uid;
            }, '')
            model.items[0].amount = props.referenceData.reduce((acc, data) => {
                return acc + data.amount;
            }, 0);
            model.balances = props.referenceData?.map(data => data.id) || [];

        }
        if (props.referenceData && props.referenceData.length > 0 && props.referenceType === 'pay') {
            // model.reference_no = props.referenceData.reduce((acc, data) => {
            //     return acc ? acc + ',' + data?.commission?.commissionable?.uid : data?.commission?.commissionable?.uid;
            // }, '')
            model.items[0].amount = props.referenceData.reduce((acc, data) => {
                return acc + data.accrued;
            }, 0);
            model.payrolls = props.referenceData[0]?.payrolls

        }
    }
})

const payment_methods = ref([
    {
        id: null,
        value:'cash',
        label:'Cash'
    },
    {
        id: null,
        value:'bank',
        label:'Bank'
    },
    {
        id: null,
        value:'balance_adjustment',
        label:'Balance Adjustment'
    }

])
function format(item) {
    if (typeof item.amount === 'number') {
        item.amount = parseFloat(item.amount.toFixed(2));
    }
}
function initialStates() {
    return {
        id: null,
        date: new Date(),
        client: null,
        note: null,
        total: 0,
            items : [{
            reason: null,
            amount:0
        }],
        payment_method: payment_methods.value[0].value,
        reference_no: null,
        reference_id: null,
        reference_type: null,
        image: null
    }
}

let model = reactive(initialStates());
const query = ref('')
const showDropdown = ref(false);


const toggleDropdown = () => {
    showDropdown.value = !showDropdown.value;
};

const customers = computed( () => store.state.users.clients)
const selectedCustomer = ref(null)
const filteredCustomers = computed(() => {
    const searchQuery = query.value.toLowerCase();
    return customers.value.filter((customer) => {
        const fullNameMatch = customer.full_name.toLowerCase().includes(searchQuery);
        const emailMatch = customer.email ? customer.email.toLowerCase().includes(searchQuery) : false;
        const phoneMatch = customer.phone ? customer.phone.toLowerCase().includes(searchQuery) : false;
        const filteredByNamespace = currentFilter.value !== 'all' ? customer.namespace.includes(currentFilter.value) : true;
        return (fullNameMatch || emailMatch || phoneMatch) && filteredByNamespace;
    });
});

const filterClass = (filter) => {
    return [
        currentFilter.value === filter ? 'bg-indigo-600 text-white' : 'bg-gray-50 text-gray-900',
        'inline-flex cursor-pointer items-center mx-1 rounded-md px-4 py-1 text-xs font-medium ring-1 ring-inset ring-gray-500/10'
    ].join(' ');
};
function handleBlur(){
    setTimeout(() => {
        showDropdown.value = false;
        query.value = '';
    }, 280);
}
watch(selectedCustomer,  (newVal, oldVal) => {
    model.client = newVal;
    if(newVal){
        customerRequiredErrorMsg.value = false
    }
});
watch(()=>props.open,async (newVal)=>{
    if(newVal){
        if(props.expense){
            model.items[0].reason = reasons[8];
            model.items[0].amount = props.expense.total;
            selectedCustomer.value = customers.value.length > 0 ? customers.value.find((customer) => customer.id === props.expense.vendor_id) : null;
            model.reference_no  = props.expense.reference_no
            model.reference_id = props.expense?.id
        }

        selections()
        model.reference_type = props.referenceType
    }
})
watch(customers, (newVal, oldVal) => {
    if (newVal.length > 0 && props.expense) {
        selectedCustomer.value = newVal.find((customer) => customer.id === props.expense?.vendor_id);
    }
    selections()
})
async function getClient(id){
    return await store.dispatch('users/getClient', id)
}
async function selections() {
    if (props.referenceType === 'purchase_order') {
        const po = store.state.purchaseOrder.purchase_order;
        const vendorId = po?.vendor?.client?.id ?? null;

        model.reference_id = po?.id ?? null;
        model.items[0].reason = reasons[1];
        model.items[0].amount = po?.total ?? 0;
        model.reference_no = po?.uid ?? null;

        selectedCustomer.value = vendorId ? await getClient(vendorId) : null;
    }

    else if (props.referenceType === 'payroll') {
        const userId = store.state.users.user?.id ?? null;

        model.reference_id = userId;
        model.items[0].reason = reasons[7];

        selectedCustomer.value = userId ? await getClient(userId) : null;
    }

    else if (props.referenceType === 'vendor') {
        const clientId = store.state.vendor.vendor?.client?.id ?? null;

        model.reference_id = clientId;
        model.items[0].reason = reasons[8];

        selectedCustomer.value = clientId ? await getClient(clientId) : null;
    }

    else if (props.referenceType === 'customer') {
        const customerId = store.state.customer.customer?.id ?? null;

        model.reference_id = customerId;
        model.items[0].reason = reasons[8];

        selectedCustomer.value = customerId ? await getClient(customerId) : null;
    }

    else if (props.referenceType === 'pay') {
        const employeeId = props.referenceData?.[0]?.id ?? null;

        model.reference_id = employeeId;
        model.reference_type = 'payroll';
        model.items[0].reason = reasons[7];

        selectedCustomer.value = employeeId ? await getClient(employeeId) : null;
    }
}

const close = () => {
    emit('close')
    Object.assign(model,initialStates())
    showDropdown.value = false
    validation_errors.value = {};
    currentFilter.value = 'all';
    // payment_methods.value = [{id:99999, value:'balance_adjustment', label:'Balance Adjustment'}]

}

const  income_reasons = [
    "Revenue from Sales and Orders",
    "Advance Payments",
    "Vendor Refunds",
];


const reasons = [
    "Owner Withdrawals",
    "Vendor Payments",
    "Miscellaneous Expenses",
    "Staff Training",
    "Tax Payments",
    "Rent Payments",
    "Marketing Expenses",
    "Salaries and Wages",
    "Vendor Refunds",
    "Customer Refunds",
];
function addMoreExpense(){
    model.items.push({
        reason: null,
        amount:0
    })
}
function calculateTotal(){
    let total = 0;
    model.items.forEach((item)=>{
        total += Number(item.amount)
    })
    model.total = total
    return total
}
function getClients(){
    const query = encodeURIComponent(['employee', 'customer', 'supplier'])
    store.dispatch('users/getClients', {url: `/clients?type=${query}`});
}
const validation_errors = ref({});
function createExpense(){
    if(!model.client){
        customerRequiredErrorMsg.value  = 'Expense Against is required.'
        return
    }
    store.dispatch('expense/createORUpdate', {...model, items: JSON.stringify(model.items)}).then(async (res)=> {
        store.dispatch('notification/showSuccessNotification', {
            message: 'Expense created successfully'}, {root: true});
            emit('expenseCreated');
        if(props.referenceType === 'purchase_order'){
            store.dispatch('purchaseOrder/updateExpense', res.data.data)
        }
        Object.assign(model,initialStates());
        selectedCustomer.value = null;

        close()
    }).catch((error)=>{
        if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
            let errors = error.response.data.errors;
            validation_errors.value = {
                ...JSON.parse(JSON.stringify(errors))
            }
        } else {
            console.error('Error:', error.message || 'Unknown error');
        }
        store.dispatch('notification/showErrorNotification', {message: 'Something went wrong'}, {root: true});
    });
}
const handleDrop = (event) => {
    isDragging.value = false;
    const droppedFiles = Array.from(event.dataTransfer.files);
    if (droppedFiles?.length > 0) {
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(droppedFiles[0]);
        fileInput.value.files = dataTransfer.files;
        model.image = {
            name: droppedFiles[0].name,
            type: droppedFiles[0].type,
            content: droppedFiles[0],
            size: `${(droppedFiles[0].size / 1024).toFixed(2)} KB`
        };
        errorMessage.value = null;
    }
};

const isUploading = ref(false);
const handleFileChange = (event) => {
    const file = event.target.files[0];
    // const allowedTypes = ['image/jpeg','image/png', 'image/gif', 'image/webp'];
    // if (!allowedTypes.includes(file.type)) {
    //     errorMessage .value.push('Only JPG, PNG, GIF, or WebP files are allowed.');
    // }

    const maxSizeInBytes = 1 * 1024 * 1024;
    if (file.size > maxSizeInBytes) {
        errorMessage .value.push('File size must not exceed 1MB.');
    }

    if(errorMessage.value?.length > 0){
        return false;
    }

    if (file) {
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
        errorMessage.value = [];
        progress.value=0
    }

};

</script>
