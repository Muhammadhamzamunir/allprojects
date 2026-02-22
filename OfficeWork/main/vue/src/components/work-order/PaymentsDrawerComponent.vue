<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30"  @close="close">
            <div class="fixed inset-0" />

            <div class="fixed inset-0 overflow-hidden">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                        <TransitionChild as="template" enter="transform transition ease-in-out duration-500 sm:duration-700" enter-from="translate-x-full" enter-to="translate-x-0" leave="transform transition ease-in-out duration-500 sm:duration-700" leave-from="translate-x-0" leave-to="translate-x-full">
                            <DialogPanel class="pointer-events-auto w-screen max-w-2xl">
                                <form class="flex h-full flex-col overflow-hidden bg-white shadow-xl">
                                    <div class="flex-1">
                                        <!-- Header -->
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle class="text-base font-semibold leading-6 text-gray-900">Payments and Invoices</DialogTitle>
                                                    <p class="text-sm text-gray-500">Overview of completed transactions and Invoices.</p>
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
                                                        <th scope="colgroup" colspan="2" class="relative isolate font-semibold">
                                                            <span>Payments</span>
                                                        </th>
                                                        <th scope="colgroup" class="relative isolate font-semibold flex justify-end py-2">
                                                            <button type="button"
                                                                    @click="openDrawer()"
                                                                    class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm  font-medium cursor-pointer text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                                                                <ArrowsUpDownIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400"
                                                                                  aria-hidden="true" />
                                                                Deposit / Refund
                                                            </button>
                                                        </th>

                                                    </tr>
                                                    <tr v-for="payment in payments" :key="payment.id" class="border-b border-gray-100">
                                                        <td class="relative py-2 pr-6">
                                                            <div class="flex gap-x-6">
                                                                <ArrowUpCircleIcon class="h-6 w-5 flex-none text-gray-400 sm:block" :class="payment.billing_type === 'refund' ? '' : 'rotate-180'" aria-hidden="true" />
                                                                <div class="flex-auto">
                                                                    <div class="flex items-start gap-x-3">
                                                                        <div class="text-sm font-medium leading-6 text-gray-900">{{ $formatAmount(payment.payment_amount) }}</div>
                                                                        <div :class="[statuses[(payment.billing_type)], 'rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset']">{{ (payment.billing_type === 'pre_payment' ? 'Pre Payment'  : payment.billing_type) }}</div>
                                                                    </div>
                                                                    <div class="mt-1 text-xs leading-5 text-gray-500">{{ $timeFormat(payment.created_at) }}</div>
                                                                </div>
                                                            </div>
                                                            <div class="0" />
                                                            <div   />
                                                        </td>
                                                        <td class="hidden py-2 pr-6 sm:table-cell">
                                                            <div class="text-sm leading-6 text-gray-900">{{ (payment.payment_method) }}</div>
                                                            <div class="mt-1 text-xs leading-5 text-gray-500">{{ payment.transaction_register?.name }}</div>
                                                        </td>
                                                        <td class="py-2 text-right">
                                                            <div class="flex justify-end">
                                                                <a href="#" class="text-sm font-medium leading-6 text-indigo-600 hover:text-indigo-500"
                                                                >View<span class="hidden sm:inline"> transaction</span><span class="sr-only">, invoice</span></a
                                                                >
                                                            </div>
                                                            <div v-if="payment.invoice" class="mt-1 text-xs leading-5 text-gray-500">
                                                                Invoice <span class="text-gray-900">#{{ payment.invoice?.uid }}</span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                    <tr v-if="payments.length === 0 && store.state.workorder.data?.balances.length === 0" class="border-t border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14" >
                                                        <td colspan="3" class="flex flex-col justify-center items-center min-h-40">
                                                            <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                                                            <p class="mt-4 font-semibold text-gray-900">No results found</p>
                                                            <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
                                                        </td>
                                                    </tr>
                                                    <tfoot class="border-t border-gray-900/5">
                                                    <tr>
                                                        <th scope="row" colspan="2" class="hidden pl-4 pr-3 pt-4 text-right text-sm font-semibold text-gray-900 sm:table-cell sm:pl-0">Total</th>
                                                        <th scope="row" class="pl-4 pr-3 pt-4 text-left text-sm font-semibold text-gray-900 sm:hidden">Total</th>
                                                        <td class="pl-3 pr-4 pt-4 text-right text-sm font-semibold text-gray-900 sm:pr-0">{{ $formatAmount(parseFloat(store.state.workorder?.data?.quote?.total || 0)|| 0) }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row" colspan="2" class="hidden pl-4 pr-3 pt-2 text-right text-sm font-normal text-gray-500 sm:table-cell sm:pl-0">Paid</th>
                                                        <th scope="row" class="pl-4 pr-3 pt-2 text-left text-sm font-normal text-gray-500 sm:hidden">Paid</th>
                                                        <td class="pl-3 pr-4 pt-2 text-right text-sm text-gray-500 sm:pr-0">{{ $formatAmount(payment.paid) }}</td>
                                                    </tr>
                                                    <tr >
                                                        <th scope="row" colspan="2" class="hidden pl-4 pr-3 pt-2 text-right text-sm font-normal text-gray-500 sm:table-cell sm:pl-0">Balance</th>
                                                        <th scope="row" class="pl-4 pr-3 pt-2 text-left text-sm font-normal text-gray-500 sm:hidden">Balance</th>
                                                        <td class="pl-3 pr-4 pt-2 text-right text-sm text-gray-500 sm:pr-0" :class="[payment.balance >=0 ? 'font-normal text-gray-500' : 'font-semibold text-red-500']">{{ $formatAmount(payment.balance) }}</td>
                                                    </tr>
                                                    <tr v-if="payment.totalBalance > 0 ">
                                                        <th scope="row" colspan="2" class="hidden pl-4 pr-3 pt-2 text-right text-sm font-normal text-gray-500 sm:table-cell sm:pl-0">On Account</th>
                                                        <th scope="row" class="pl-4 pr-3 pt-2 text-left text-sm font-normal text-gray-500 sm:hidden">On Account</th>
                                                        <td class="pl-3 pr-4 pt-2 text-right text-sm text-gray-500 sm:pr-0">{{ $formatAmount(payment.totalBalance) }}</td>
                                                    </tr>

                                                    </tfoot>
                                                </table>
                                            </div>

                                            <!-- Invoices -->
                                            <div class="space-y-2 px-4 sm:items-center sm:gap-4 sm:space-y-0 sm:px-6 sm:py-5">
                                                <div class="flex justify-between  border-t border-gray-900/5 pt-4 py-2">
<!--                                                    <h3 class="text-sm font-semibold leading-6 text-gray-900">Invoices</h3>-->
<!--                                                    <button @click="newInvoice()" type="button" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">-->
<!--                                                        <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5" aria-hidden="true" />-->
<!--                                                        Invoice-->
<!--                                                    </button>-->
                                                </div>
<!--                                                <div>-->
<!--                                                    <div class="flow-root">-->
<!--                                                        <div class="-mx-4 -my-2 border-b border-gray-900/5 overflow-x-auto sm:-mx-6 lg:-mx-6" style="min-height: 40vh">-->
<!--                                                            <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-6">-->
<!--                                                                <table v-if="invoices.length > 0" class="min-w-full divide-y divide-gray-300">-->
<!--                                                                    <thead>-->
<!--                                                                    <tr>-->
<!--                                                                        <th scope="col" class="whitespace-nowrap py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">ID</th>-->
<!--                                                                        <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>-->
<!--                                                                        <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Net amount</th>-->
<!--                                                                        <th scope="col" class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Created</th>-->
<!--                                                                        <th scope="col"></th>-->
<!--                                                                    </tr>-->
<!--                                                                    </thead>-->
<!--                                                                    <tbody class="divide-y divide-gray-200 bg-white">-->
<!--                                                                    <tr class="border-b border-gray-900/5" v-for="invoice in invoices" :key="invoice.id">-->
<!--                                                                        <td class="whitespace-nowrap py-2 pl-4 pr-3 text-sm text-gray-500 sm:pl-0">{{ invoice.uid }}</td>-->
<!--                                                                        <td class="whitespace-nowrap px-2 py-2 text-sm font-medium text-gray-900">-->
<!--                                                                            <Listbox as="div" :key="invoice.id" :model-value="invoice.status" @update:model-value="val => invoice.status = val">-->
<!--                                                                                <ListboxLabel class="sr-only">Change Invoice status</ListboxLabel>-->
<!--                                                                                <div class="relative">-->
<!--                                                                                    <div class="inline-flex divide-x divide-indigo-700 rounded-md shadow-sm">-->
<!--                                                                                        <div class="inline-flex items-center gap-x-1.5 rounded-l-md bg-indigo-600 px-3 text-white shadow-sm">-->
<!--                                                                                            <p class="text-xs">{{ (invoice.status) }}</p>-->
<!--                                                                                        </div>-->
<!--                                                                                        <ListboxButton class="inline-flex items-center rounded-l-none rounded-r-md bg-indigo-600 px-1 py-1 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 focus:ring-offset-gray-50">-->
<!--                                                                                            <span class="sr-only">Change published status</span>-->
<!--                                                                                            <ChevronDownIcon class="h-5 w-5 text-white" aria-hidden="true" />-->
<!--                                                                                        </ListboxButton>-->
<!--                                                                                    </div>-->
<!--                                                                                    <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">-->
<!--                                                                                        <ListboxOptions class="absolute right-0 z-10 mt-2 w-48 origin-top-right divide-y divide-gray-200 overflow-hidden rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">-->
<!--                                                                                            <ListboxOption as="template" v-for="(status, key) in invoiceStatuses" :key="key" :value="status" v-slot="{ active, selected }">-->
<!--                                                                                                <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'cursor-default select-none py-2 px-3 text-sm']" @click="handleStatusChange(status, invoice)">-->
<!--                                                                                                    <div class="flex justify-between">-->
<!--                                                                                                        <p :class="selected ? 'font-semibold' : 'font-normal'">{{ (status) }}</p>-->
<!--                                                                                                        <span v-if="selected" :class="active ? 'text-white' : 'text-indigo-600'">-->
<!--                                                                                                                <CheckIcon class="h-5 w-5" aria-hidden="true" />-->
<!--                                                                                                            </span>-->
<!--                                                                                                    </div>-->
<!--                                                                                                </li>-->
<!--                                                                                            </ListboxOption>-->
<!--                                                                                        </ListboxOptions>-->
<!--                                                                                    </transition>-->
<!--                                                                                </div>-->
<!--                                                                            </Listbox>-->
<!--                                                                        </td>-->
<!--                                                                        <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $formatAmount(invoice.invoice_amount) }}</td>-->
<!--                                                                        <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{ $timeFormat(invoice.created_at) }}</td>-->
<!--                                                                        <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">-->
<!--                                                                            <Menu as="div" class="relative ml-2 inline-block flex-shrink-0 text-left">-->
<!--                                                                                <MenuButton class="flex items-center mt-1 rounded-full bg-gray-100 text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-100">-->
<!--                                                                                    <span class="sr-only">Open options</span>-->
<!--                                                                                    <EllipsisVerticalIcon class="h-5 w-5" aria-hidden="true" />-->
<!--                                                                                </MenuButton>-->
<!--                                                                                <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">-->
<!--                                                                                    <MenuItems class="absolute right-0 mt-2 z-10 w-48 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">-->
<!--                                                                                        <div class="py-1">-->
<!--                                                                                            <MenuItem v-slot="{ active }">-->
<!--                                                                                                <a @click="handleStatusChange(invoiceStatuses[1], invoice)" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">Send to Customer</a>-->
<!--                                                                                            </MenuItem>-->
<!--                                                                                            <MenuItem v-slot="{ active }">-->
<!--                                                                                                <a @click="handleStatusChange('paid', invoice)" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">Mark as Paid</a>-->
<!--                                                                                            </MenuItem>-->
<!--                                                                                            <MenuItem v-slot="{ active }">-->
<!--                                                                                                <a @click="handleStatusChange('archived', invoice)" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">Archive</a>-->
<!--                                                                                            </MenuItem>-->
<!--                                                                                        </div>-->
<!--                                                                                    </MenuItems>-->
<!--                                                                                </transition>-->
<!--                                                                            </Menu>-->
<!--                                                                        </td>-->
<!--                                                                    </tr>-->
<!--                                                                    </tbody>-->
<!--                                                                </table>-->
<!--                                                                <div v-if="invoices.length === 0" class="border-t border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">-->
<!--                                                                    <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />-->
<!--                                                                    <p class="mt-4 font-semibold text-gray-900">No results found</p>-->
<!--                                                                    <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>-->
<!--                                                                </div>-->
<!--                                                            </div>-->
<!--                                                        </div>-->
<!--                                                    </div>-->
<!--                                                </div>-->
                                            </div>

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
import {computed, ref} from 'vue'
import {
    Dialog,
    DialogPanel,
    DialogTitle,
    TransitionChild,
    TransitionRoot
} from '@headlessui/vue'
import { XMarkIcon, NoSymbolIcon } from '@heroicons/vue/24/outline'
import {ArrowsUpDownIcon} from "@heroicons/vue/24/outline/index.js";
import { ArrowDownCircleIcon, ArrowPathIcon, ArrowUpCircleIcon } from '@heroicons/vue/20/solid'
import store from "../../store/index.js";



const invoiceStatuses = [ 'draft', 'awaiting payment', 'paid', 'overdue', 'bad debt']

const statuses = {
    Deposit: 'text-green-700 bg-green-50 ring-green-600/20',
    Charge: 'text-gray-600 bg-gray-50 ring-gray-500/10',
    Refund: 'text-red-700 bg-red-50 ring-red-600/10',
    Pre_payment: 'text-gray-600 bg-gray-50 ring-gray-500/10',
    on_account: 'text-gray-600 bg-gray-50 ring-gray-500/10',
}
const days = [
    {
        date: 'Today',
        dateTime: '2023-03-22',
        transactions: [
            {
                id: 1,
                invoiceNumber: '00012',
                href: '#',
                amount: '$7,600.00 USD',
                tax: '$500.00',
                status: 'Paid',
                client: 'Reform',
                description: 'Website redesign',
                icon: ArrowUpCircleIcon,
            },
            {
                id: 2,
                invoiceNumber: '00011',
                href: '#',
                amount: '$10,000.00 USD',
                status: 'Withdraw',
                client: 'Tom Cook',
                description: 'Salary',
                icon: ArrowDownCircleIcon,
            },
            {
                id: 3,
                invoiceNumber: '00009',
                href: '#',
                amount: '$2,000.00 USD',
                tax: '$130.00',
                status: 'Overdue',
                client: 'Tuple',
                description: 'Logo design',
                icon: ArrowPathIcon,
            },
        ],
    },
]

const transactions = [
    {
        id: 'AAPS0L',
        company: 'Chase & Co.',
        share: 'CAC',
        commission: '+$4.37',
        price: '$3,509.00',
        quantity: '12.00',
        netAmount: '$4,397.00',
    }]

const props = defineProps(['open', 'payments', 'workorder'])

const emit = defineEmits(['close', 'showBilling', 'createWorkorder','openDepositRefundDrawerFromPaymentDrawer'])

const close = () => {
    emit('close')
}
const depositRefundData = ref(null)
const showBilling = () => {
    emit('showBilling')
}
const drawerOpen = ref(false)
const openDrawer = () => {
    if(isRegisterClosed()){
        return;
    }
    emit('close');
    emit('openDepositRefundDrawerFromPaymentDrawer');

};
const closeDrawer = () => {
    // drawerOpen.value = false;
};
const register = computed(() => store.state.app.register)
function isRegisterClosed(){
    if(register.value?.status === 'closed'){
        store.dispatch('notification/showErrorNotification', { message: 'Register is Closed' }, { root: true });
        return true;
    }
    return false;
}


const invoices = computed(() => store.state.workorder.data.invoices ?? [])


const payment = computed(() => {
    const payments = store.state.workorder.data?.payments || [];
    const totalQuote = parseFloat(store.state.workorder?.data?.quote?.total || 0);
    let total = parseFloat(store.state.workorder?.data?.quote?.total || 0);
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
        total,
        totalBalance
    };
});
const handleStatusChange = (newStatus, invoice) => {
    if (invoice.status !== newStatus) {
        let payload = {
            'id' : invoice.id,
            'status' : newStatus,
            'transaction_register_id' : store.state.register
        }
        store.dispatch('invoice/createInvoice', payload).then( ({data}) => {
            store.dispatch('notification/showSuccessNotification', { message: `Changed Status to ${newStatus}` }, { root: true });
        }).catch(error => {
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        });
    } else {
        console.log("Status unchanged");
    }
};

const newInvoice = () => {
    emit('createWorkorder')
    let workOrderId = props.workorder.id
    if(workOrderId){
        let payload = {
            'work_order_id' : workOrderId,
            'status': 'draft',
            'invoice_amount': payment.value.balance
        }
        store.dispatch('invoice/createInvoice', payload).then( ({data}) => {
            store.dispatch('notification/showSuccessNotification', { message: `Created Invoice` }, { root: true });
        }).catch(error => {
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        });
    }

}
</script>
