<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30" @close="close">
            <div class="fixed inset-0" />

            <div class="fixed inset-0 overflow-hidden">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                        <TransitionChild as="template" enter="transform transition ease-in-out duration-500 sm:duration-700" enter-from="translate-x-full" enter-to="translate-x-0" leave="transform transition ease-in-out duration-500 sm:duration-700" leave-from="translate-x-0" leave-to="translate-x-full">
                            <DialogPanel class="pointer-events-auto w-screen max-w-2xl">
                                <div class="flex h-full flex-col overflow-hidden bg-white shadow-xl">
                                    <div class="flex-1">
                                        <!-- Header -->
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle class="text-base font-semibold leading-6 text-gray-900">Quotes Summary</DialogTitle>
                                                    <p class="text-sm text-gray-500">Detailed summary of quoted services and estimates.</p>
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
                                        <div class="space-y-6 sm:space-y-0  sm:divide-gray-200 sm:py-0">

                                            <!-- Payments -->
                                            <div class="space-y-2 px-4  sm:grid sm:gap-4 sm:space-y-0 sm:px-6 sm:py-2">
                                                <table class="w-full text-left">
                                                    <thead class="sr-only">
                                                    <tr>
                                                        <th>Amount</th>
                                                        <th class="hidden sm:table-cell">Client</th>
                                                        <th>More details</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr class="text-sm leading-6 text-gray-900 border-b border-gray-900/5">
                                                        <th scope="colgroup" colspan="2" class="relative isolate font-semibold py-2">
                                                            <span>Products & Services</span>
                                                        </th>
                                                        <th scope="colgroup" colspan="1" class="relative py-2 isolate text-end">
                                                        </th>
                                                    </tr>
                                                    <tr v-for="(item, key) in quotes.items" :key="key">
                                                        <td class="relative py-2 pr-6">
                                                            <div class="flex gap-x-6">
                                                                <div class="flex-auto">
                                                                    <div class="flex items-center  gap-x-3">
                                                                        <div class="text-sm leading-6 text-gray-800">{{ (item.name) }} x {{ item.quantity }}</div>
                                                                        <WrenchIcon v-if="item.category === 'service'" class="-ml-0.5 mr-1.5 h-4 w-4 text-gray-400" aria-hidden="true" />
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="hidden py-2 pr-6 sm:table-cell">
                                                        </td>
                                                        <td class="py-2 text-right">
                                                            <div class="mt-1 text-sm leading-5 text-gray-400"><span class="text-gray-900">{{ $formatAmount(item.subtotal) }}</span></div>
                                                        </td>
                                                    </tr>
                                                    <div v-if="quotes.items.length === 0" class="border-t border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
                                                        <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                                                        <p class="mt-4 font-semibold text-gray-900">No quotes found</p>
                                                        <p class="mt-2 text-gray-500">We couldn’t find anything. Please add Items.</p>
                                                    </div>
                                                    </tbody>
                                                    <tfoot class="border-t  border-gray-900/5">
                                                    <tr>
                                                        <th scope="row" colspan="2" class="hidden pl-4 pr-3 pt-4 text-right text-sm font-semibold text-gray-900 sm:table-cell sm:pl-0">Total</th>
                                                        <th scope="row" class="pl-4 pr-3 pt-4 text-left text-sm font-semibold text-gray-900 sm:hidden">Total</th>
                                                        <td class="pl-3 pr-4 pt-4 text-right text-sm font-semibold text-gray-900 sm:pr-0">{{ $formatAmount(parseFloat(store.state.workorder?.data?.quote?.total || 0) || 0) }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row" colspan="2" class="hidden pl-4 pr-3 pt-2 text-right text-sm font-normal text-gray-500 sm:table-cell sm:pl-0">Paid</th>
                                                        <th scope="row" class="pl-4 pr-3 pt-2 text-left text-sm font-normal text-gray-500 sm:hidden">Paid</th>
                                                        <td class="pl-3 pr-4 pt-2 text-right text-sm text-gray-500 sm:pr-0">{{ $formatAmount(payment.paid || 0) }}</td>
                                                    </tr>
                                                    <tr >
                                                        <th scope="row" colspan="2" class="hidden pl-4 pr-3 pt-2 text-right text-sm font-normal text-gray-500 sm:table-cell sm:pl-0">Balance</th>
                                                        <th scope="row" class="pl-4 pr-3 pt-2 text-left text-sm font-normal text-gray-500 sm:hidden">Balance</th>
                                                        <td class="pl-3 pr-4 pt-2 text-right text-sm  sm:pr-0" :class="[payment.balance >=0 ? 'font-normal text-gray-500' : 'font-semibold text-red-500']">{{ $formatAmount(payment.balance || 0) }}</td>
                                                    </tr>
                                                    <tr v-if="payment.totalBalance > 0 ">
                                                        <th scope="row" colspan="2" class="hidden pl-4 pr-3 pt-2 text-right text-sm font-normal text-gray-500 sm:table-cell sm:pl-0">On Account</th>
                                                        <th scope="row" class="pl-4 pr-3 pt-2 text-left text-sm font-normal text-gray-500 sm:hidden">Pay Later</th>
                                                        <td class="pl-3 pr-4 pt-2 text-right text-sm text-gray-500 sm:pr-0">{{ $formatAmount(payment.totalBalance) }}</td>
                                                    </tr>
                                                    </tfoot>
                                                </table>
                                            </div>

                                            <!-- Invoices -->
                                            <div class="space-y-2 px-4 sm:items-center sm:gap-4 sm:space-y-0 sm:px-6 sm:py-5">
                                                <div class="flex justify-between border-b border-t border-gray-900/5 pt-4 py-2">
                                                    <h3 class="text-sm font-semibold leading-6 text-gray-900">Quotes</h3>
                                                    <button @click="newInvoice()" type="button" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                                        <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5" aria-hidden="true" />
                                                        Quote
                                                    </button>
                                                </div>
                                                <div>
                                                    <div class="flow-root">
                                                        <div class="-mx-4 -my-2 border-b border-gray-900/5 overflow-x-auto sm:-mx-6 lg:-mx-6" style="min-height: 60vh">
                                                            <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-6">
                                                                <table v-if="estimates.length > 0" class="min-w-full divide-y divide-gray-300">
                                                                    <thead>
                                                                    <tr>
                                                                        <th scope="col" class="whitespace-nowrap py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">ID</th>
                                                                        <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                                                                        <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Net amount</th>
                                                                        <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Created</th>
                                                                        <th scope="col"></th>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody class="divide-y divide-gray-200 bg-white">
                                                                    <tr class="border-b border-gray-900/5" v-for="(quote, key) in estimates" :key="key">
                                                                        <td class="whitespace-nowrap py-2 pl-4 pr-3 text-sm text-gray-500 sm:pl-0">{{ quote.uid }}</td>
                                                                        <td class="whitespace-nowrap px-2 py-2 text-sm font-medium text-gray-900">
                                                                            <div class="flex-none self-end">
                                                                                <dt class="sr-only">Status</dt>
                                                                                <Listbox as="div" :key="quote.id" :model-value="quote.status" @update:model-value="val => quote.status = val">
                                                                                    <ListboxLabel class="sr-only">Change published status</ListboxLabel>
                                                                                    <div class="relative">
                                                                                        <div :class="`inline-flex divide-x divide-white rounded-md shadow-sm`">
                                                                                            <div class="inline-flex items-center gap-x-1.5 rounded-l-md bg-indigo-600 px-3 py-1 text-white shadow-sm" :style="{ backgroundColor: quote.status.status_group.color }">
                                                                                                <p class="text-xs font-semibold">{{  (quote.status.name) }} </p>
                                                                                            </div>
                                                                                            <ListboxButton class="inline-flex items-center rounded-l-none rounded-r-md bg-indigo-600 p-1 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 focus:ring-offset-gray-50" :style="{ backgroundColor: quote.status.status_group.color }">
                                                                                                <span class="sr-only">Change published status</span>
                                                                                                <ChevronDownIcon class="h-5 w-5 text-white" aria-hidden="true" />
                                                                                            </ListboxButton>
                                                                                        </div>
                                                                                        <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                                                            <ListboxOptions
                                                                                                :class="[ key >= 2 ? 'bottom-full mb-2' : 'top-full mt-2',
                                                                                                        'absolute right-0 z-10 mt-2 w-48 origin-top-right divide-y divide-gray-200 rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none'
                                                                                                ]"
                                                                                                style="max-height: 250px; overflow-y: auto;">
                                                                                                <li v-for="(group, key1) in estimateStatusGroups" :key="key1">
                                                                                                    <h2 class="bg-gray-50 px-4 py-2 text-xs font-medium text-gray-900 cursor-default border-b border-gray-200">
                                                                                                        {{ (group.name) }}
                                                                                                    </h2>
                                                                                                    <ul class="text-sm text-gray-800">
                                                                                                        <ListboxOption as="template" v-for="(status, key2) in group.statuses" :key="key2" :value="status" v-slot="{ active, selected }">
                                                                                                            <li :class="[active ? 'bg-gray-200 cursor-pointer' : '', 'text-white select-none py-2 px-3 text-xs']"
                                                                                                                @click="handleStatusChange(status, quote)">
                                                                                                                <div class="flex flex-col">
                                                                                                                    <div class="flex justify-between">
                                                                                                                        <span class="inline-flex items-center justify-center rounded-md bg-gray-400/10 px-2 py-0.5 text-xs font-normal ring-1 ring-inset ring-gray-400/20" :style="{ backgroundColor: group.color }">{{ (status.name) }}</span>
                                                                                                                        <span v-if="quote.status.name === status.name" :class="active ? 'text-indigo-600' : 'text-indigo-600'">
                                                                                                                            <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                                                                        </span>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </li>
                                                                                                        </ListboxOption>
                                                                                                    </ul>
                                                                                                </li>
                                                                                            </ListboxOptions>
                                                                                        </transition>
                                                                                    </div>
                                                                                </Listbox>
                                                                            </div>
                                                                        </td>
                                                                        <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $formatAmount(quote.amount) }}</td>
                                                                        <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $timeFormat(quote.created_at) }}</td>
                                                                        <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">
                                                                            <Menu as="div" class="relative ml-2 inline-block flex-shrink-0 text-left">
                                                                                <MenuButton class="flex items-center rounded-full bg-gray-100 mt-1 text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-100">
                                                                                    <span class="sr-only">Open options</span>
                                                                                    <EllipsisVerticalIcon class="h-5 w-5" aria-hidden="true" />
                                                                                </MenuButton>
                                                                                <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                                                                                    <MenuItems class="absolute right-0 mt-2 z-10 w-48 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                                                                                        <div class="py-1">
                                                                                            <MenuItem v-slot="{ active }">
                                                                                                <a
                                                                                                    :href="`/quote/${quote.id}`"
                                                                                                    target="_blank"
                                                                                                    :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']"
                                                                                                >
                                                                                                    Preview
                                                                                                </a>
                                                                                            </MenuItem>

<!--                                                                                            <MenuItem v-slot="{ active }">-->
<!--                                                                                                <a @click="handleStatusChange(estimateStatusGroups[1].statuses[0], quote)" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">Send as Email</a>-->
<!--                                                                                            </MenuItem>-->
<!--                                                                                            <MenuItem v-slot="{ active }">-->
<!--                                                                                                <a @click="handleStatusChange(estimateStatusGroups[1].statuses[0], quote)" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">Send as Text/SMS</a>-->
<!--                                                                                            </MenuItem>-->
                                                                                            <MenuItem v-slot="{ active }">
                                                                                                <a @click="handleStatusChange(estimateStatusGroups[2].statuses[0], quote)" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">Mark as Approved</a>
                                                                                            </MenuItem>
                                                                                            <MenuItem v-slot="{ active }">
                                                                                                <a @click="handleStatusChange(estimateStatusGroups[3].statuses[0], quote)" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">Mark as Rejected</a>
                                                                                            </MenuItem>
                                                                                            <MenuItem v-slot="{ active }" v-if="quote.status.name === estimateStatusGroups[2].statuses[0].name">
                                                                                                <a @click="handleStatusChange(estimateStatusGroups[3].statuses[1], quote)" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">Convert to Work Order</a>
                                                                                            </MenuItem>
                                                                                        </div>
                                                                                    </MenuItems>
                                                                                </transition>
                                                                            </Menu>
                                                                        </td>
                                                                    </tr>
                                                                    </tbody>
                                                                </table>
                                                                <div v-else class="border-t border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
                                                                    <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                                                                    <p class="mt-4 font-semibold text-gray-900">No Quote found</p>
                                                                    <p class="mt-2 text-gray-500">We couldn’t find anything. Please create new Quote.</p>
                                                                </div>
                                                            </div>
                                                        </div>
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
import {computed} from 'vue'
import {
    Dialog,
    DialogPanel,
    DialogTitle,
    TransitionChild,
    TransitionRoot,
    Menu,
    MenuButton,
    MenuItem,
    MenuItems, ListboxButton, ListboxLabel, Listbox, ListboxOptions, ListboxOption
} from '@headlessui/vue'
import { XMarkIcon, NoSymbolIcon } from '@heroicons/vue/24/outline'
import { PlusIcon, EllipsisVerticalIcon } from '@heroicons/vue/20/solid'
import { WrenchIcon} from "@heroicons/vue/24/outline/index.js";
import store from "../../store/index.js";
import {CheckIcon, ChevronDownIcon} from "@heroicons/vue/20/solid/index.js";

const props = defineProps(['open', 'quotes', 'payments', 'workorder', 'estimateStatusGroups'])

const emit = defineEmits(['close', 'showBilling', 'createWorkorder', 'convertWorkorder'])

const convertWorkorder = (quote) => {
    store.state.workorder.data.quote = quote.quote_data
    emit('convertWorkorder')
}

const payment = computed(() => {
    const payments = store.state.workorder.data?.payments || [];
    const totalQuote = parseFloat(store.state.workorder?.data?.quote?.total || 0);
    const balances = store.state.workorder.data?.balances || [];
    const totalBalance = balances.reduce((acc, balance) => acc + balance.amount, 0);

    if (payments.length === 0 && balances.length === 0) {
        return {
            deposit: 0.0,
            paid: 0.0,
            refund: 0.0,
            balance: totalQuote,
        };
    }

    const { deposit, total_payment , refund} = payments.reduce((acc, payment) => {
        if (payment.billing_type === 'deposit') {
            acc.deposit += payment.payment_amount;
        }
        else if(payment.billing_type === 'refund'){
            acc.total_payment -= payment.payment_amount;
            acc.refund += payment.payment_amount;
        }
        else {
            acc.total_payment += payment.payment_amount;
        }
        return acc;
    }, { deposit: 0.0, total_payment: 0.0 , refund: 0.0 });

    const balance =  (totalQuote - total_payment - deposit) ;

    return {
        deposit,
        paid: total_payment + deposit,
        balance,
        refund,
        totalBalance
    };
});
const close = () => {
    emit('close')
}

const showBilling = () => {
    emit('showBilling')
}

const estimates = computed(() => store.state.workorder.data.estimates ?? [])

const handleStatusChange = (newStatus, quote) => {
    if (quote.status !== newStatus) {
        let payload = {
            'id' : quote.id,
            'status_id' : newStatus?.id ?? null,
            'transaction_register_id' : store.state.register
        }
        store.dispatch('estimate/createQuote', payload).then( (res) => {
            if(newStatus.name !== 'estimate - converted'){
                store.state.workorder.data.status = res.data.data.status;
            }
            store.dispatch('notification/showSuccessNotification', { message: `Changed Status to ${newStatus.name}` }, { root: true });
            if(newStatus.name === 'estimate - converted'){
                convertWorkorder(quote)
            }
        }).catch(error => {
            console.error(error);
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        });
    } else {
        console.log("Status unchanged");
    }
}

const newInvoice = () => {
    let workOrderId = props.workorder.id
    if(workOrderId){
        let payload = {
            'work_order_id' : workOrderId,
            'quote' : {...props.quotes, paid: payment.value.paid, balance: payment.value.balance},
            'status_id':  props.estimateStatusGroups[0].statuses[0]?.id ?? null,
            'amount': payment.value.balance,
        }
        store.dispatch('estimate/createQuote', payload).then( (res) => {
            store.dispatch('notification/showSuccessNotification', { message: `Created Quote` }, { root: true });
        }).catch(error => {
            console.error(error);
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        });
    }
}
</script>
