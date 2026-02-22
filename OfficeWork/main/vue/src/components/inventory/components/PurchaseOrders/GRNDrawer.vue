<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30"  @close="close">
            <div class="fixed inset-0" />
            <div class="fixed inset-0 overflow-hidden">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                        <TransitionChild as="template" enter="transform transition ease-in-out duration-500 sm:duration-700" enter-from="translate-x-full" enter-to="translate-x-0" leave="transform transition ease-in-out duration-500 sm:duration-700" leave-from="translate-x-0" leave-to="translate-x-full">
                            <DialogPanel class="pointer-events-auto w-screen max-w-2xl">
                                <div class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl">
                                    <div class="flex-1">
                                        <!-- Header -->
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle class="text-base font-semibold leading-6 text-gray-900">GRN Summary</DialogTitle>
                                                    <p class="text-sm text-gray-500">Detailed summary of goods received notes.</p>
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
                                        <div class="space-y-6 sm:space-y-0 mt-2 sm:divide-gray-200 sm:py-0">
                                            <!-- Payments -->
                                            <div class="space-y-2 px-4  sm:grid sm:gap-4 sm:space-y-0 sm:px-6">
                                                <table class="w-full">
                                                    <thead class="bg-gray-100">
                                                    <tr class="text-sm leading-6 text-gray-900 border-b border-gray-900/5">
                                                        <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold text-gray-900">
                                                            <span>Items</span>
                                                        </th>
                                                        <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                                                            Qty
                                                        </th>
                                                        <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                                                            Received
                                                        </th>
                                                        <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold text-gray-900">
                                                            Total
                                                        </th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>

                                                    <tr v-for="(item, key) in model.purchase_order_items" :key="key"  class="border-b py-3.5 border-gray-900/10">
                                                        <td class="">
                                                            <div class="px-3 text-sm font-medium">{{ (item.name) }}</div>
                                                        </td>
                                                        <td class="px-4 py-3.5 text-sm text-gray-500 ">{{ item.received_qty }} / {{ item.ordered_qty }}</td>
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
                                                    </tr>
                                                    </tbody>
                                                </table>
                                                <div v-if="model.purchase_order_items?.length === 0" class="border-t border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
                                                    <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                                                    <p class="mt-4 font-semibold text-gray-900">No results found</p>
                                                    <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
                                                </div>
                                                <div class="flex justify-end mt-2 text-right" :class="[!model.purchase_order_items.length > 0 ? 'border-t border-gray-200':'']" >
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
                                            <!-- GRN Details -->
                                            <div class="mb-2 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6 px-6 sm:py-2">

                                                <div class="relative col-span-6 mt-6 ">
                                                    <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                                        <div class="w-full border-t border-gray-300" />
                                                    </div>
                                                    <div class="relative flex justify-center">
                                                        <span class="bg-white px-2 text-sm text-gray-500"> GRN Details</span>
                                                    </div>
                                                </div>
                                                <div class="sm:col-span-3 sm:col-start-1">
                                                    <label for="employee" class="block text-sm font-medium leading-6 text-gray-900">Received By</label>
                                                    <div class="mt-2">
                                                        <Listbox class="pr-2 pb-2" as="div" v-model="model.received_by">
                                                            <div class="relative mt-2">
                                                                <ListboxButton
                                                                    class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                <span class="block truncate">{{
                                                                        (model.received_by?.full_name || 'none')
                                                                    }}</span>
                                                                    <span
                                                                        class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                                    <ChevronUpDownIcon class="h-5 w-5 text-gray-400"
                                                                                       aria-hidden="true" />
                                                                </span>
                                                                </ListboxButton>

                                                                <transition
                                                                    leave-active-class="transition ease-in duration-100"
                                                                    leave-from-class="opacity-100"
                                                                    leave-to-class="opacity-0">
                                                                    <ListboxOptions
                                                                        class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                        <ListboxOption as="template"
                                                                                       v-for="(employee, key) in employees" :key="key"
                                                                                       :value="employee" v-slot="{ active, selected }">
                                                                            <li
                                                                                :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                            <span
                                                                                :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{
                                                                                    (employee.full_name) }}</span>

                                                                                <span v-if="selected"
                                                                                      :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                                                <CheckIcon class="h-5 w-5"
                                                                                           aria-hidden="true" />
                                                                            </span>
                                                                            </li>
                                                                        </ListboxOption>
                                                                    </ListboxOptions>
                                                                </transition>
                                                            </div>
                                                        </Listbox>
                                                    </div>
                                                </div>
                                                <div class="sm:col-span-3">
                                                    <label for="employee" class="block text-sm font-medium leading-6 text-gray-900">Receive Date</label>
                                                    <div class="mt-2">
                                                        <VueDatePicker time-picker-inline  v-model="model.receive_date" placeholder="Select Date" :teleport="true" :format="$dateRangeFormat()"></VueDatePicker>
                                                    </div>
                                                </div>
                                                <div class="sm:col-span-6 sm:col-start-1">
                                                    <label for="lead_comment"
                                                           class="block text-sm font-medium leading-6 text-gray-900">Note</label>
                                                    <div class="mt-2">
                                                    <textarea v-model="model.note" name="lead_comment" rows="3"
                                                              class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                    </div>
                                                    <p class="mt-3 text-sm leading-6 text-gray-600">Write a few sentences
                                                        about GRN.</p>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="flex-shrink-0 border-t border-gray-200 px-4 py-5 sm:px-6">
                                        <div class="flex justify-end space-x-3">
                                            <button type="button"
                                                    class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                    @click="close">Cancel</button>
                                            <button type="submit" :disable="calculateTotal() === 0" :class="[calculateTotal() === 0 ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer']" @click="newGRN()"
                                                    class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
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
    <PostingDrawer :grn="grnData" :purchase_order_items_model="purchase_order_items" :open="postingDrawerOpen" @close="closePostingDrawer" @reOpenDrawer="reOpenDrawer"/>
</template>

<script setup>
import {computed, reactive, ref, watch,nextTick} from 'vue'
import {
    Dialog,
    DialogPanel,
    DialogTitle,
    TransitionChild,
    TransitionRoot, ListboxButton, Listbox, ListboxOptions, ListboxOption
} from '@headlessui/vue'
import { XMarkIcon, NoSymbolIcon } from '@heroicons/vue/24/outline'
import store from "../../../../store/index.js";
import {CheckIcon, ChevronUpDownIcon} from "@heroicons/vue/20/solid/index.js";
import PostingDrawer from "../Postings/PostingDrawer.vue";
import VueDatePicker from "@vuepic/vue-datepicker";
import {useRoute} from "vue-router";
const props = defineProps(['open','purchase_order_items','grns'])
const emit = defineEmits(['close', 'updateItems', 'reOpenGRNDrawer'])
const user = computed(() => store.state.user.data)
watch(user, (newVal,oldValue)=>{
    if(newVal){
        model.received_by = newVal
    }
})
const route = useRoute();
function initialStates() {
    return {
        id: null,
        received_by: store.state.user.data,
        receive_date: new Date(),
        note: null,
        subtotal: 0,
        total: 0,
        shipping: 0,
        other: 0,
        status: 'draft',
        purchase_order_id: route.params.id ?? props.purchase_order_items?.id ?? null,
        purchase_order_items: [],
        received_qty: 0
    }
}
let model = reactive(initialStates());
let employees = computed(() => store.state.employee.data)
watch(()=>props.open,(newVal,oldVal)=>{
   if(newVal){
       model.purchase_order_items = props.purchase_order_items.items
       model.purchase_order_id = props.purchase_order_items.id
   }
})
const validation_errors = ref({})
const close = () => {
    emit('close')
}
const postingDrawerOpen = ref(false);
const grnData = ref(null);
function openPostingDrawer(data){
    emit('close')
    grnData.value = data
    postingDrawerOpen.value = true
}
function closePostingDrawer(){
    grnData.value = null
    postingDrawerOpen.value = false
    emit('reOpenGRNDrawer');

}
function reOpenDrawer(){
    emit('reOpenGRNDrawer');
}
function newGRN(){
    model.received_qty = model.purchase_order_items.reduce((acc, item)=>{
        return acc + item.received_quantity
    }, 0)
    model.shipping = Number(model.shipping) || 0;
    model.other = Number(model.other) || 0;
    store.dispatch('purchaseOrder/createGRN', model).then(async (res)=> {
        store.dispatch('notification/showSuccessNotification', {
            message: 'GRN created successfully'}, {root: true});
             close()
        Object.assign(model, {
            ...initialStates(),
            purchase_order_items: model.purchase_order_items.map((item) => {
                return {
                    ...item,
                    received_qty: item.received_qty + item.received_quantity,
                    received_quantity: 0
                };
            })
        });
       await nextTick();
        emit('updateItems', model.purchase_order_items)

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

function createPosting(item){
    const data ={
        id: null,
        grn_id: item.id,
        reference_no: item.uid,
        date: new Date(),
        vendor_id: props.purchase_order_items.vendor_id,
        note: null,
        subtotal: item.subtotal,
        total: item.total,
        shipping: item.shipping,
        other: item.other,
        inventory_items: [],

    }
    const grn_items  = props.purchase_order_items.grn_purchase_order_items.filter((i)=>{
        if(i.grn.id === item.id ){
            return i
        }
    })
    data.inventory_items = props.purchase_order_items.items.map((item)=>{
        return {
            ...item,
            received_quantity: grn_items.find((grn_item)=> grn_item.purchase_order_item_id === item.purchase_order_item_id)?.received_quantity || 0,
        }
    });
    store.dispatch('posting/createORUpdate', data).then(async (res)=> {
        store.dispatch('notification/showSuccessNotification', {
            message: 'Posting created successfully'}, {root: true});
        closePostingDrawer();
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

function calculateSubtotal() {
    model.subtotal = model.purchase_order_items.reduce((acc, item) => acc + (item.received_quantity * item.unit_cost), 0);
    const totalReceivedQuantity = model.purchase_order_items.reduce((acc, item) => acc + item.received_quantity, 0);
    const totalOrderedQuantity = model.purchase_order_items.reduce((acc, item) => acc + item.ordered_qty, 0);
    model.shipping = totalReceivedQuantity > 0 && props.purchase_order_items.shipping > 0 ?  parseFloat(((props.purchase_order_items.shipping * totalReceivedQuantity) / totalOrderedQuantity).toFixed(2) ) : parseFloat(model.shipping)
    model.other = totalReceivedQuantity > 0 && props.purchase_order_items.others > 0 ?  parseFloat( ((props.purchase_order_items.others * totalReceivedQuantity) / totalOrderedQuantity).toFixed(2)) : parseFloat(model.other)
    return model.subtotal;
}

function calculateTotal() {
    model.total = calculateSubtotal() + parseFloat(model.shipping || 0) + parseFloat(model.other || 0);
    return model.total || 0;
}


function getStatusColor(status){
    return statusGroups.find((s)=>s.name.toLowerCase() === status.toLowerCase()).color
}

const statusGroups = [
    {
        name: 'Draft',
        color: '#6B7280', // Light Gray
        value: 'draft'
    },
    {
        name: 'Ordered',
        color: '#3B82F6', // Amber
        value: 'ordered'
    },
    {
        name: 'Received',
        color: '#10B981', // Green
        value: 'received'
    },
    {
        name: 'Posted',
        color: '#16A34A', // Blue
        value: 'posted'
    },
    // {
    //     name: 'Partially Fulfilled',
    //     color: '#F97316', // Orange
    //     value: 'partially_fulfilled'
    // },
    // {
    //     name: 'Fulfilled',
    //     color: '#16A34A', // Green
    //     value: 'fulfilled'
    // },
    {
        name: 'Closed',
        color: '#6B7280', // Gray
        value: 'closed'
    },
    {
        name: 'Cancelled',
        color: '#EF4444', // Red
        value: 'cancelled'
    }
]
</script>
