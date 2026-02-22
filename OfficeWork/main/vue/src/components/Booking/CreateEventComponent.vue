<template>
    <TransitionRoot as="template" :show="show">
        <Dialog class="relative z-30" @close="close">
            <div class="fixed inset-0" />

            <!-- Drawer container -->
            <div class="fixed inset-0 overflow-hidden">
                <div class="absolute inset-0 overflow-hidden">
                    <!-- Right side drawer -->
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                        <TransitionChild as="template"
                            enter="transform transition ease-in-out duration-500 sm:duration-700"
                            enter-from="translate-x-full" enter-to="translate-x-0"
                            leave="transform transition ease-in-out duration-500 sm:duration-700"
                            leave-from="translate-x-0" leave-to="translate-x-full">
                            <DialogPanel class="pointer-events-auto w-screen max-w-2xl">
                                <div class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl">
                                    <!-- Header -->

                                    <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                        <div class="flex items-start justify-between space-x-3">
                                            <div class="space-y-1">
                                                <DialogTitle class="text-base font-semibold leading-6 text-gray-900">
                                                    Booking
                                                </DialogTitle>
                                                <p class="text-sm text-gray-500">Create or edit booking details.</p>
                                            </div>
                                            <div class="flex h-7 items-center">
                                                <button type="button" class="relative text-gray-400 hover:text-gray-500"
                                                    @click="close">
                                                    <span class="absolute -inset-2.5" />
                                                    <span class="sr-only">Close panel</span>
                                                    <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Main content -->
                                    <div class="flex-1  p-6">
                                        <Divider title="Client Information" />

                                        <!-- Customer Section -->
                                        <div class=" ">
                                            <CustomerComponent :apply="'booking'"   :statusGroups="leadsStatusGroups"
                                                :defaultStatus="defaultLeadStatus" />
                                            <span v-if="validationErrors['lead']"
                                                class="mt-4 text-sm text-red-600">{{ validationErrors['lead']
                                                }}</span>
                                        </div>
                                        <Divider title="Other Information" />
                                        <div class="grid sm:grid-cols-2 grid-col-1 gap-6">
                                            <!-- Booking Type -->
                                            <div>
                                                <label class="block text-sm font-medium leading-6 text-gray-900">Booking
                                                    Type</label>
                                                <div class="mt-2">
                                                    <Listbox v-model="booking_type" as="div">
                                                        <div class="relative">
                                                            <ListboxButton
                                                                class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm">
                                                                <span class="block truncate">{{ booking_type || 'None'
                                                                }}</span>
                                                                <span
                                                                    class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                                    <ChevronUpDownIcon class="h-5 w-5 text-gray-400" />
                                                                </span>
                                                            </ListboxButton>
                                                            <transition
                                                                leave-active-class="transition ease-in duration-100"
                                                                leave-from-class="opacity-100"
                                                                leave-to-class="opacity-0">
                                                                <ListboxOptions
                                                                    class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                    <ListboxOption v-for="(type, key) in schedule_types"
                                                                        :key="key" :value="type"
                                                                        v-slot="{ active, selected }">
                                                                        <li
                                                                            :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'cursor-default select-none py-2 pl-3 pr-9']">
                                                                            <span
                                                                                :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">
                                                                                {{ type }}
                                                                            </span>
                                                                            <span v-if="selected"
                                                                                :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                                                <CheckIcon class="h-5 w-5" />
                                                                            </span>
                                                                        </li>
                                                                    </ListboxOption>
                                                                </ListboxOptions>
                                                            </transition>
                                                        </div>
                                                    </Listbox>
                                                    <span v-if="validationErrors['booking_type']"
                                                        class="mt-2 text-sm text-red-600">Booking type is
                                                        required</span>
                                                </div>
                                            </div>

                                            <!-- Assigned Employee -->
                                            <div>
                                                <label
                                                    class="block text-sm font-medium leading-6 text-gray-900">Assigned</label>
                                                <div class="mt-2">
                                                    <Listbox v-model="employee" as="div">
                                                        <div class="relative">
                                                            <ListboxButton
                                                                class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm">
                                                                <span class="block truncate">{{ employee?.full_name ||
                                                                    'None' }}</span>
                                                                <span
                                                                    class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                                    <ChevronUpDownIcon class="h-5 w-5 text-gray-400" />
                                                                </span>
                                                            </ListboxButton>
                                                            <transition
                                                                leave-active-class="transition ease-in duration-100"
                                                                leave-from-class="opacity-100"
                                                                leave-to-class="opacity-0">
                                                                <ListboxOptions
                                                                    class="absolute z-10 mt-1 max-h-44 w-full overflow-auto rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                    <ListboxOption :value="null"
                                                                        v-slot="{ active, selected }">
                                                                        <li
                                                                            :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'cursor-default select-none py-2 pl-3 pr-9']">
                                                                            <span
                                                                                :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">None</span>
                                                                        </li>
                                                                    </ListboxOption>
                                                                    <ListboxOption v-for="(emp, key) in employees"
                                                                        :key="key" :value="emp"
                                                                        v-slot="{ active, selected }">
                                                                        <li
                                                                            :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'group cursor-default select-none py-2 pl-3 pr-9']">
                                                                            <div class="flex items-center gap-2">
                                                                                <img v-if="emp?.image?.content"
                                                                                    :src="emp.image.content"
                                                                                    class="h-7 w-7 rounded-full object-cover" />
                                                                                <span v-else
                                                                                    class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-gray-500 text-white text-xs">
                                                                                    {{ emp?.name_prefix || 'WC' }}
                                                                                </span>
                                                                                <div>
                                                                                    <span
                                                                                        class="block truncate font-medium">{{
                                                                                            emp.full_name }}</span>
                                                                                    <p
                                                                                        class="text-xs text-gray-500 group-hover:text-white">
                                                                                        {{ emp?.role?.name }}</p>
                                                                                </div>
                                                                            </div>
                                                                            <span v-if="selected"
                                                                                class="absolute inset-y-0 right-0 flex items-center pr-4 text-indigo-600">
                                                                                <CheckIcon class="h-5 w-5" />
                                                                            </span>
                                                                        </li>
                                                                    </ListboxOption>
                                                                </ListboxOptions>
                                                            </transition>
                                                        </div>
                                                    </Listbox>
                                                </div>
                                            </div>

                                            <!-- Scheduled Date -->
                                            <div>
                                                <label
                                                    class="block text-sm font-medium leading-6 text-gray-900">Scheduled
                                                    Date</label>
                                                <div class="mt-2">
                                                    <VueDatePicker time-picker-inline v-model="dueDate" :is-24="false"
                                                        :clearable="false" />
                                                    <span v-if="validationErrors['schedule_date']"
                                                        class="mt-2 text-sm text-red-600">
                                                        {{ validationErrors['schedule_date'] }}
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- Duration -->
                                            <div>
                                                <label
                                                    class="block text-sm font-medium leading-6 text-gray-900">Duration</label>
                                                <div class="mt-2 grid grid-cols-2 gap-1">
                                                    <input type="number" placeholder="Hours" v-model="duration.hours"
                                                        class="block w-full rounded-md border-gray-300 text-gray-900 shadow-sm focus:ring-indigo-600 focus:border-indigo-600 sm:text-sm" />
                                                    <input type="number" placeholder="Minutes"
                                                        v-model="duration.minutes"
                                                        class="block w-full rounded-md border-gray-300 text-gray-900 shadow-sm focus:ring-indigo-600 focus:border-indigo-600 sm:text-sm" />
                                                </div>
                                                <div v-if="validationErrors['duration.hours'] || validationErrors['duration.minutes']"
                                                    class="mt-2 text-sm text-red-600">
                                                    Duration is required
                                                </div>
                                            </div>

                                            <!-- Note -->
                                            <div class="col-span-2">
                                                <label
                                                    class="block text-sm font-medium leading-6 text-gray-900">Note</label>
                                                <textarea v-model="note" rows="2"
                                                    class="mt-2 block w-full rounded-md border-gray-300 text-gray-900 shadow-sm focus:ring-indigo-600 focus:border-indigo-600 sm:text-sm"></textarea>
                                            </div>
                                        </div>
                                        
                                        <Divider title="Service Information" />
                                        <div>
                                            <InventoryComponent @selectItem="selectItem" :show_only_services="true" />
                                        </div>

                                        <!-- Quote table -->
                                        <div class="space-y-2 sm:grid sm:gap-4 sm:space-y-0 sm:py-2">
                                            <table class="w-full text-left">
                                                <thead class="bg-gray-100">
                                                    <tr
                                                        class="text-sm leading-6 text-gray-900 border-b border-gray-900/5">
                                                        <th scope="colgroup" colspan="1"
                                                            class="px-3 py-3.5 text-left font-semibold text-gray-900">
                                                            Item / Services</th>
                                                        <th scope="colgroup" colspan="1"
                                                            class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                                                            Price</th>
                                                        <th scope="colgroup" colspan="1"
                                                            class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                                                            Quantity</th>
                                                        <th scope="colgroup" colspan="1"
                                                            class="px-3 py-3.5 text-left font-semibold text-gray-900">
                                                            Subtotal</th>
                                                        <th scope="colgroup" colspan="1"
                                                            class="px-3 py-3.5 text-left font-semibold text-gray-900">
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(item, key) in quote.items" :key="key"
                                                        class="border-b py-3.5 border-gray-900/10">
                                                        <td class="">
                                                            <div class="px-3 text-sm font-medium">{{ (item.name) }}
                                                            </div>
                                                        </td>
                                                        <td class="px-4 py-3.5 text-sm text-gray-900 ">
                                                            {{ $formatAmount(item.price) }}
                                                        </td>
                                                        <td class="px-4 py-3.5 text-sm text-gray-900 ">
                                                            <input type="number" min="1"
                                                                class="w-16 rounded-md border-0 py-1 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                                v-model.number="item.quantity"
                                                                @input="onQuantityChange(item)" />
                                                        </td>
                                                        <td class="px-4 py-3.5 text-sm text-gray-900 ">
                                                            <div><span>{{ $formatAmount(item.subtotal) }}</span></div>
                                                            <div v-if="item.discount_amount > 0"><s>{{ $formatAmount(item.price * item.quantity) }}</s></div>
                                                        </td>
                                                        <td class="px-4 py-3.5 text-sm text-gray-900 ">
                                                            <TrashIcon class="text-gray-900 h-5 w-5 cursor-pointer"
                                                                @click="removeItem(key)" />
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div v-if="quote.items.length === 0"
                                                class="border-t border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
                                                <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400"
                                                    aria-hidden="true" />
                                                <p class="mt-4 font-semibold text-gray-900">No record found</p>
                                                <p class="mt-2 text-gray-500">We couldn’t find anything. Please try
                                                    again.</p>
                                            </div>
                                            <div class="flex justify-end mt-2 text-right"
                                                :class="[!quote.items.length > 0 ? 'border-t border-gray-200' : '']">
                                                <div class="w-1/2 text-sm">
                                                    <div class="px-6 py-2 flex justify-between">
                                                        <span class="font-normal text-gray-500">Subtotal</span>
                                                        <span class="text-sm font-normal text-gray-500">{{
                                                            $formatAmount(quote.subtotal || 0) }}</span>
                                                    </div>
                                                    <div class="px-6 py-2 flex justify-between">
                                                        <span class="font-normal text-gray-500">Discount</span>
                                                        <span class="text-sm font-normal text-gray-500">{{
                                                            $formatAmount(quote.discount || 0) }}</span>
                                                    </div>
                                                    <div class="px-6 py-2 flex justify-between">
                                                        <span class="font-normal text-gray-500">Tax</span>
                                                        <span class="text-sm font-normal text-gray-500">{{
                                                            $formatAmount(quote.tax || 0) }}</span>
                                                    </div>

                                                    <div
                                                        class="px-6 py-2 flex justify-between border-t border-gray-200">
                                                        <span class="text-sm font-semibold text-gray-900">Total</span>
                                                        <span class="text-sm font-semibold text-gray-900">{{
                                                            $formatAmount(quote.total || 0) }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <!-- Footer -->
                                    <div class="border-t border-gray-200  px-6 py-4 flex justify-between">
                                        <div class="flex gap-3">
                                            <button v-if="store.state.booking.values.id" type="button"
                                                class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-500"
                                                @click="convertToWorkorder">Convert to Workorder</button>
<!--                                            <button v-if="store.state.booking.values.id" type="button"-->
<!--                                                class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-500"-->
<!--                                                @click="convertToEstimate">Convert to Estimate</button>-->
                                        </div>
                                        <div class="flex gap-3">

                                            <button type="button"
                                                class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-gray-300 hover:bg-gray-50"
                                                @click="close">Cancel</button>
                                            <button type="button"
                                                class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-500"
                                                @click="addBooking">Save</button>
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
import { ref, computed, watch, nextTick } from 'vue'
import {
    Dialog, DialogPanel, Listbox, ListboxButton, ListboxOption, ListboxOptions,
    TransitionChild, TransitionRoot, DialogTitle
} from '@headlessui/vue'
import { XMarkIcon, CheckIcon, ChevronUpDownIcon, TrashIcon, NoSymbolIcon } from '@heroicons/vue/24/outline'
import CustomerComponent from './CustomerComponent.vue'
import Divider from '../reuseable/Divider.vue'
import InventoryComponent from '../reuseable/InventoryComponent.vue'
import VueDatePicker from '@vuepic/vue-datepicker'
import { useRouter } from 'vue-router'
import store from '../../store/index.js'

const props = defineProps(['show', 'selectedDate'])
const emit = defineEmits(['close'])
const router = useRouter()

const close = () => {
    emit('close')
    validationErrors.value = {}
    store.dispatch('booking/resetBooking')
}

const schedule_types = ref([
    'Standard', 'Diagnostic', 'Drop-Off', 'Same Day', 'Walk-In', 'Pickup', 'Mobile', 'On-Site'
])

const employees = computed(() => store.state.users.data)
const workorderStatusGroups = ref([])
const defaultWorkorderStatus = ref(null)
const leadsStatusGroups = ref([])
const defaultLeadStatus = ref(null)
const validationErrors = ref({})

const note = computed({
    get: () => store.state.booking.values.note,
    set: val => (store.state.booking.values.note = val)
})
const employee = computed({
    get: () => store.state.booking.values.employee,
    set: val => (store.state.booking.values.employee = val)
})
const booking_type = computed({
    get: () => store.state.booking.values.booking_type ?? schedule_types.value[0],
    set: val => (store.state.booking.values.booking_type = val)
})
const lead = computed({
    get: () => store.state.booking.values.lead ?? null,
    set: val => (store.state.booking.values.lead = val)
})
const dueDate = computed({
    get: () => store.state.booking.values.schedule_date ? new Date(store.state.booking.values.schedule_date) : props.selectedDate ?? new Date(),
    set: val => (store.state.booking.values.schedule_date = val)
})
const duration = computed({
    get: () => store.state.booking.values.duration ?? { hours: '', minutes: '' },
    set: val => (store.state.booking.values.duration = val)
})
const quote = computed({
    get: () => store.state.booking.values.quote ?? {
        items: [],
        subtotal: 0,
        discount: 0,
        tax: 0,
        total: 0
    },
    set: val => (store.state.booking.values.quote = val)
})


function getPriceFromInventoryData(data) {
    return data.inventory_item?.[0]?.branch_inventory?.pricing_groups?.find(pg => pg.default)?.price || 0
}

function selectItem(data) {
    const existing = quote.value.items.find(i => i.id === data.id)
    const price = getPriceFromInventoryData(data)
    if (existing) {
        existing.quantity += 1
    } else {
        quote.value.items.push({
            id: data.id,
            name: data.name,
            type: data.type,
            category: data.type,
            quantity: 1,
            price,
            original_price: price,
            inventory: data,
            discount_data: data.discount ? { type: data.discount.type || '%', amount: data.discount.amount } : { type: '%', amount: 0 },
            tax_class: data.tax_class ?? (data.inventory_item?.[0]?.tax_class ?? null),
            tax_amount: 0,
            taxable: data.taxable ?? false,
            discount_amount: 0,
            subtotal: price
        })
    }
    applyDiscountAndTaxToItem(quote.value.items.find(i => i.id === data.id))
    calculateTotals()
}

function removeItem(index) {
    quote.value.items.splice(index, 1)
    calculateTotals()
}

function onQuantityChange(item) {
    if (!item.quantity || item.quantity < 1) item.quantity = 1
    applyDiscountAndTaxToItem(item)
    calculateTotals()
}
function applyDiscountAndTaxToItem(item) {
    const qty = item.quantity || 0
    const price = parseFloat(item.price || 0)
    const gross = price * qty

    let discount_amount = 0
    const discount = item.discount_data
    if (discount?.amount) {
        if (discount.type === '$') {
            discount_amount = parseFloat(discount.amount) * qty
        } else {
            discount_amount = (parseFloat(discount.amount) / 100) * gross
        }
    }

    const afterDiscount = Math.max(0, gross - discount_amount)
    item.discount_amount = parseFloat(discount_amount.toFixed(2))

    const taxesFromStore = store.state.tax?.data ?? []
    let percentRate = 0
    let fixedTax = 0

    const taxClass = item.tax_class ?? (item.inventory?.tax_class ?? null)
    if (taxClass && taxClass.rate !== undefined && item.taxable) {
        percentRate = parseFloat(taxClass.rate)
    } else if (item.taxable) {
        taxesFromStore.forEach(t => {
            if (!t.active) return
            if (t.type === '%') percentRate += parseFloat(t.amount || 0)
            else if (t.type === '$') fixedTax += parseFloat(t.amount || 0) * qty
        })
    }


    const taxInPrice = store.state.app.business_setting?.tax_in_price === 'exclusive'
    let tax_amount = 0

    if (percentRate > 0) {
        if (taxInPrice) {
            tax_amount = (percentRate / 100) * afterDiscount
        } else {
            tax_amount = afterDiscount * (percentRate / (100 + percentRate))
        }
    }
    tax_amount += fixedTax
    item.tax_amount = parseFloat(tax_amount.toFixed(2))
    item.subtotal = parseFloat(afterDiscount.toFixed(2))
}


function calculateTotals() {
    let grossSubtotal = 0
    let totalDiscount = 0
    let totalTax = 0
    let total = 0

    quote.value.items.forEach(item => {
        applyDiscountAndTaxToItem(item)
        grossSubtotal += item.subtotal
        totalDiscount += item.discount_amount
        totalTax += item.tax_amount
    })

    total = grossSubtotal
    if (store.state.app.business_setting?.tax_in_price === 'exclusive') {
        total += totalTax
    }

    quote.value.subtotal = parseFloat(grossSubtotal.toFixed(2))
    quote.value.discount = parseFloat(totalDiscount.toFixed(2))
    quote.value.tax = parseFloat(totalTax.toFixed(2))
    quote.value.total = parseFloat(total.toFixed(2))
}


function addBooking() {
    const { hours, minutes } = store.state.booking.values.duration || {}
    const missing = {}
    if (!booking_type.value) missing['booking_type'] = 'Booking type is required'
    if (!dueDate.value) missing['schedule_date'] = 'Schedule date is required'
    if (!hours && !minutes) missing['duration.hours'] = 'Duration required'
    if (Object.keys(missing).length > 0) {
        validationErrors.value = missing
        return
    }

    const payload = {
        ...store.state.booking.values,
        quote: quote.value,
        employee: employee.value ? { id: employee.value.id } : null,
        duration: `${hours || 0}h:${minutes || 0}m`,
        schedule_date: dueDate.value ? new Date(dueDate.value).toISOString() : null
    }

    if (!payload.lead) {
        validationErrors.value = { lead: 'Client is required' }
        return
    }
    store.dispatch('booking/createORUpdateBooking', payload)
        .then(() => close())
        .catch(() => {
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' })
        })
}


function getStatusGroups() {
     const type = encodeURIComponent(JSON.stringify([ 'leads', 'work_order' ]));
    store.dispatch('statusGroup/get', { url: `/status-groups?is_visible=true&groupable_type=${type}` }).then(res => {
        const data = res.data.data
        leadsStatusGroups.value = data.filter(i => i.groupable_type === 'leads')
        defaultLeadStatus.value = leadsStatusGroups.value[0]?.statuses[0]
    })
}

 function convertToWorkorder() {
    store.dispatch('booking/convertBooking').then( () => {
        router.push({ name: 'WorkOrderCreate' }).then(async ()=>{
            await nextTick()
            store.state.workOrderDetail.active_item_id = store.state.workOrderDetail?.data?.fault_items[0]?.id;
        })

        close()
    })
}

function convertToEstimate() {
    store.dispatch('booking/convertBooking').then(() => {
        router.push({ name: 'Estimate' })
        close()
    })
}

watch(() => props.show, (newVal) => {
    if (newVal) {
        getStatusGroups()
    }
})

watch(duration, (newVal) => {
    validationErrors.value = { ...validationErrors.value, 'duration.hours': null, 'duration.minutes': null }
}, { deep: true })
watch(booking_type, (newVal) => {
    validationErrors.value = { ...validationErrors.value, 'booking_type': null }
})
watch(lead, (newVal) => {
    validationErrors.value = { ...validationErrors.value, 'lead': null }
})
</script>
