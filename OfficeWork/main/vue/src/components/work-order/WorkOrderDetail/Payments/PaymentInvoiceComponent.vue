<template>
    <div class="py-4">
        <CardComponent>
            <div class="w-full flex-none gap-x-4 px-6 py-6 rounded-lg bg-white">
                <div
                    class="text-sm flex items-center justify-between leading-6 text-gray-900 border-b border-gray-900/5">
                    <div scope="colgroup" colspan="2" class="relative isolate font-semibold">
                        <span class="relative -top-2">Payments</span>
                    </div>
                    <div scope="colgroup" class="relative isolate font-semibold flex justify-end pb-2">
                    </div>
                </div>
                <div class="sm:grid">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-gray-100">
                                <th scope="col"
                                    class="whitespace-nowrap py-3.5 px-2 text-left text-sm font-semibold text-gray-900 ">
                                    Created</th>
                                <th scope="col"
                                    class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    Amount</th>
                                <th scope="col"
                                    class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    Action</th>
                                <th scope="col"
                                    class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">
                                </th>
                            </tr>
                        </thead>
                        <tbody v-if="payments.length && !isPaymentLoading">
                            <tr v-for="payment in payments" :key="payment.id" lass="text-sm">
                                <td class="whitespace-nowrap py-2.5 px-2 text-sm text-gray-500">
                                    <div class="">{{ $timeFormat(payment.created_at) }}</div>
                                </td>
                                <td class="whitespace-nowrap py-2.5 px-2 text-sm text-gray-500">
                                    <div class="">{{ $formatAmount(payment.payment_amount) }}</div>
                                </td>
                                <td class="relative whitespace-nowrap py-2.5 px-2 text-sm text-gray-500">
                                    <div class="flex gap-x-2 items-center text-sm">
                                        <ArrowUpCircleIcon class="h-6 w-5 flex-none text-gray-400 sm:block"
                                            :class="payment.billing_type === 'refund' ? '' : 'rotate-180'"
                                            aria-hidden="true" />
                                        <div class="flex-auto">
                                            <div class="text-sm text-gray-500">{{ (payment.billing_type === 'on_account'
                                                ?
                                                'On Account' : $titleCase(payment.billing_type)) }}</div>
                                        </div>
                                    </div>
                                    <div class="0" />
                                    <div />
                                </td>
                            </tr>


                        </tbody>
                        <tr v-if="payments.length === 0 && !isPaymentLoading"
                            class="border-t border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
                            <td colspan="3" class="min-h-40">
                                <div class="flex flex-col justify-center items-center py-6">
                                    <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                                    <p class="mt-4 font-semibold text-gray-900">No results found</p>
                                    <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
                                </div>
                            </td>
                        </tr>
                    </table>
                    <div v-if="isPaymentLoading" class="flex items-center justify-center py-16">
                            <Loader :isLoading="isPaymentLoading" />
                    </div>
                    <div class="border-t border-gray-900/5 flex flex-col items-end justify-end"></div>
                    <!--                                            <div  class="border-t border-gray-900/5 flex flex-col items-end justify-end">-->
                    <!--                                            <div class="flex  items-center justify-between w-1/3 px-6">-->
                    <!--                                                <th scope="row" colspan="2" class="hidden pl-4 pr-3 pt-4 text-right text-sm font-semibold text-gray-900 sm:table-cell sm:pl-0">Total</th>-->
                    <!--                                                <th scope="row" colspan="2" class="pl-4 pr-3 pt-4 text-left text-sm font-semibold text-gray-900 sm:hidden">Total</th>-->
                    <!--                                                <td colspan="1" class="pl-3 pr-4 pt-4 text-right text-sm font-semibold text-gray-900 sm:pr-0">{{ $formatAmount(parseFloat(store.state.workorder?.data?.quote?.total_amount || 0)|| 0) }}</td>-->
                    <!--                                            </div>-->
                    <!--                                            <div class="flex  items-center justify-between w-1/3 px-6">-->
                    <!--                                                <th scope="row" colspan="2" class="hidden pl-4 pr-3 pt-2 text-right text-sm font-normal text-gray-500 sm:table-cell sm:pl-0">Paid</th>-->
                    <!--                                                <th scope="row" class="pl-4 pr-3 pt-2 text-left text-sm font-normal text-gray-500 sm:hidden">Paid</th>-->
                    <!--                                                <td colspan="1" class="pl-3 pr-4 pt-2 text-right text-sm text-gray-500 sm:pr-0">{{ $formatAmount(payment.paid) }}</td>-->
                    <!--                                            </div>-->
                    <!--                                            <div class="flex  items-center justify-between w-1/3 px-6">-->
                    <!--                                                <th scope="row" colspan="2" class="hidden pl-4 pr-3 pt-2 text-right text-sm font-normal text-gray-500 sm:table-cell sm:pl-0">Balance</th>-->
                    <!--                                                <th scope="row" class="pl-4 pr-3 pt-2 text-left text-sm font-normal text-gray-500 sm:hidden">Balance</th>-->
                    <!--                                                <td colspan="1" class="pl-3 pr-4 pt-2 text-right text-sm sm:pr-0"-->
                    <!--                                                    :class="[-->
                    <!--                                                            payment.balance > 0 ? 'font-semibold text-green-500' :-->
                    <!--                                                            payment.balance == 0 ? 'font-normal text-gray-500' :-->
                    <!--                                                            'font-semibold text-red-500'-->
                    <!--                                                        ]">-->
                    <!--                                                    {{ payment.balance < 0 ? '' : '' }}{{ $formatAmount(payment.balance  || 0) }}-->
                    <!--                                                </td>-->
                    <!--                                            </div>-->
                    <!--                                            <div class="flex  items-center justify-between w-1/3 px-6" v-if="payment.totalBalance > 0 ">.-->
                    <!--                                                <th scope="row" colspan="2" class="hidden pl-4 pr-3 pt-2 text-right text-sm font-normal text-gray-500 sm:table-cell sm:pl-0">On Account</th>-->
                    <!--                                                <th scope="row" class="pl-4 pr-3 pt-2 text-left text-sm font-normal text-gray-500 sm:hidden">On Account</th>-->
                    <!--                                                <td colspan="1" class="pl-3 pr-4 pt-2 text-right text-sm text-gray-500 sm:pr-0">{{ $formatAmount(payment.totalBalance) }}</td>-->
                    <!--                                            </div>-->

                    <!--                                            </div>-->
                </div>
            </div>
            <div class="w-full flex-none gap-x-4 px-6 pb-6 rounded-b-lg bg-white">
                <div class="space-y-2 sm:items-center sm:gap-4 sm:space-y-0">
                    <div class="flex items-center justify-between border-b-1 border-gray-100 pb-2">
                        <h3 class="text-sm font-semibold leading-6 text-gray-900">Invoices</h3>
                        <button @click="newInvoice()" :disabled="!workorder.id"
                            :class="[!workorder.id ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer']" type="button"
                            class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:ring focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-indigo-600">
                            <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5" aria-hidden="true" />
                            Invoice
                        </button>
                    </div>
                    <div>
                        <div class="flow-root">
                            <div class="">
                                <div class="inline-block min-w-full align-middle">
                                    <table class="min-w-full divide-y divide-gray-100">
                                        <thead>
                                            <tr class="bg-gray-100">
                                                <th scope="col"
                                                    class="whitespace-nowrap py-3.5 px-2 text-left text-sm font-semibold text-gray-900 ">
                                                    ID</th>
                                                <th scope="col"
                                                    class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">
                                                    Status</th>
                                                <th scope="col"
                                                    class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">
                                                    Net amount</th>
                                                <th scope="col"
                                                    class="whitespace-nowrap px-2 py-3.5 text-left text-sm font-semibold text-gray-900">
                                                    Created</th>
                                                <th scope="col"></th>
                                            </tr>
                                        </thead>
                                        <tbody v-if="invoices.length > 0 && !isInvoiceLoading"
                                            class="divide-y divide-gray-200 bg-white">
                                            <tr class="border-b border-gray-900/5" v-for="(invoice, key) in invoices"
                                                :key="key">
                                                <td class="whitespace-nowrap py-2 px-2 text-sm text-gray-500">{{
                                                    invoice.uid
                                                    }}</td>
                                                <td
                                                    class="whitespace-nowrap px-2 py-2 text-sm font-medium text-gray-900">
                                                    <div class="inline-flex">
                                                        <dt class="sr-only">Status</dt>
                                                        <Listbox as="div" :key="invoice.id"
                                                            :model-value="invoice.status"
                                                            @update:model-value="val => invoice.status = val">
                                                            <ListboxLabel class="sr-only">Change published status
                                                            </ListboxLabel>
                                                            <div class="relative">
                                                                <div
                                                                    :class="`inline-flex divide-x divide-white rounded-md shadow-sm`">
                                                                    <div class="inline-flex items-center gap-x-1.5 rounded-l-md bg-indigo-600 px-3 py-1 text-white shadow-sm"
                                                                        :style="{ backgroundColor: invoice?.status?.status_group?.color }">
                                                                        <p class="text-xs font-semibold">{{
                                                                            (invoice?.status?.name) }} </p>
                                                                    </div>
                                                                    <ListboxButton
                                                                        class="inline-flex items-center rounded-l-none rounded-r-md bg-indigo-600 p-1 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 focus:ring-offset-gray-50"
                                                                        :style="{ backgroundColor: invoice.status.status_group.color }">
                                                                        <span class="sr-only">Change published
                                                                            status</span>
                                                                        <ChevronDownIcon class="h-5 w-5 text-white"
                                                                            aria-hidden="true" />
                                                                    </ListboxButton>
                                                                </div>
                                                                <transition
                                                                    leave-active-class="transition ease-in duration-100"
                                                                    leave-from-class="opacity-100"
                                                                    leave-to-class="opacity-0">
                                                                    <ListboxOptions :class="[key >= 2 ? 'bottom-full mb-2' : 'top-full mt-2',
                                                                        'absolute right-0 z-10 mt-2 w-48 origin-top-right divide-y divide-gray-200 rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none'
                                                                    ]" style="max-height: 250px; overflow-y: auto;">
                                                                        <li v-for="(group, key1) in invoiceStatusGroups"
                                                                            :key="key1">
                                                                            <h2
                                                                                class="bg-gray-50 px-4 py-2 text-xs font-medium text-gray-900 cursor-default border-b border-gray-200">
                                                                                {{ (group.name) }}
                                                                            </h2>
                                                                            <ul class="text-sm text-gray-800">
                                                                                <ListboxOption as="template"
                                                                                    v-for="(status, key2) in group.statuses"
                                                                                    :key="key2" :value="status"
                                                                                    v-slot="{ active, selected }">
                                                                                    <li :class="[active ? 'bg-gray-200 cursor-pointer' : '', 'text-white select-none py-2 px-3 text-xs']"
                                                                                        @click="handleInvoiceStatusChange(status, invoice)">
                                                                                        <div class="flex flex-col">
                                                                                            <div
                                                                                                class="flex justify-between">
                                                                                                <span
                                                                                                    class="inline-flex items-center justify-center rounded-md bg-gray-400/10 px-2 py-0.5 text-xs font-normal ring-1 ring-inset ring-gray-400/20"
                                                                                                    :style="{ backgroundColor: group.color }">{{
                                                                                                        (status.name)
                                                                                                    }}</span>
                                                                                                <span
                                                                                                    v-if="invoice.status.name === status.name"
                                                                                                    :class="active ? 'text-indigo-600' : 'text-indigo-600'">
                                                                                                    <CheckIcon
                                                                                                        class="h-5 w-5"
                                                                                                        aria-hidden="true" />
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
                                                <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{
                                                    $formatAmount(invoice.invoice_amount) }}</td>
                                                <td class="whitespace-nowrap px-2 py-2 text-sm text-gray-500">{{
                                                    $timeFormat(invoice.created_at) }}</td>
                                                <td
                                                    class="whitespace-nowrap px-2 py-2 text-sm text-gray-500 flex items-center justify-end">
                                                    <Menu as="div"
                                                        class="relative ml-2 inline-block flex-shrink-0 text-left">
                                                        <MenuButton
                                                            class="flex items-center rounded-full bg-gray-100 mt-1 text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-100">
                                                            <span class="sr-only">Open options</span>
                                                            <EllipsisVerticalIcon class="h-5 w-5" aria-hidden="true" />
                                                        </MenuButton>
                                                        <transition
                                                            enter-active-class="transition ease-out duration-100"
                                                            enter-from-class="transform opacity-0 scale-95"
                                                            enter-to-class="transform opacity-100 scale-100"
                                                            leave-active-class="transition ease-in duration-75"
                                                            leave-from-class="transform opacity-100 scale-100"
                                                            leave-to-class="transform opacity-0 scale-95">
                                                            <MenuItems
                                                                class="absolute right-0 mt-2 z-10 w-48 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                                                                <div class="py-1">
                                                                    <MenuItem v-slot="{ active }">
                                                                    <a :href="`https://app.fixitize.com/${businees_details.application_key}/invoice/${invoice.id}`"
                                                                        target="_blank"
                                                                        :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">
                                                                        Preview
                                                                    </a>
                                                                    </MenuItem>
                                                                    <MenuItem v-slot="{ active }">
                                                                    <a @click="copyPreviewURL(`https://app.fixitize.com/${businees_details.application_key}/invoice/${invoice.id}`)"
                                                                        :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">
                                                                        Copy Preview URL
                                                                    </a>
                                                                    </MenuItem>
                                                                    <MenuItem v-slot="{ active }">
                                                                        <a @click="sendAsEmailOrSMS(invoiceStatusGroups[1].statuses[0], invoice, 'invoice', 'email')" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">Send as Email</a>
                                                                    </MenuItem>
                                                                    <MenuItem v-slot="{ active }">
                                                                    <a @click="collectPayment(invoice)"
                                                                        :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'cursor-pointer block px-4 py-2 text-sm']">
                                                                        Collect Payment
                                                                    </a>
                                                                    </MenuItem>
                                                                  
                                                                </div>
                                                            </MenuItems>

                                                        </transition>
                                                    </Menu>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <div v-if="invoices.length === 0 && !isInvoiceLoading"
                                        class="border-t border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
                                        <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                                        <p class="mt-4 font-semibold text-gray-900">No results found</p>
                                        <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
                                    </div>
                                    <div v-if="isInvoiceLoading" class="flex items-center justify-center py-16">
                                        <Loader :isLoading="isInvoiceLoading" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </CardComponent>
    </div>
    <IncomeDrawer :open="incomeDrawerOpen" :referenceType="'invoice'" :referenceData="selectedInvoice"
        @close="closeIncomeDrawer" @incomeCreated="incomeCreated"></IncomeDrawer>

</template>
<script setup>
import { computed, nextTick, ref, onMounted } from "vue";
import store from "../../../../store/index.js";
import { NoSymbolIcon, ArrowUpCircleIcon, PlusIcon, ChevronDownIcon, CheckIcon, EllipsisVerticalIcon } from "@heroicons/vue/24/outline/index.js";
import { Listbox, ListboxButton, ListboxLabel, ListboxOption, ListboxOptions, Menu, MenuButton, MenuItem, MenuItems } from "@headlessui/vue";
import Loader from "../../../reuseable/Loader.vue";
const payments = computed(() => store.getters['payment/workorder_payments'] || []);
import IncomeDrawer from "../../../finance/incomes/IncomeDrawer.vue";
const invoices = computed(() => store.getters['invoice/workorder_invoices'] || []);
const isInvoiceLoading = computed(() => store.getters['invoice/isLoading'] || false);
const isPaymentLoading = computed(() => store.getters['payment/isLoading'] || false);
const summary = computed(() => store.state.workOrderDetail.summary);
const businees_details = computed(() => store.state.app.business || {});
const invoiceStatusGroups = ref([]);
const workorder = computed(() => store.state.workOrderDetail?.data);
import { getTimeLine } from "../../../../composables/WorkOrder/useFetchTimeLine.js";
const incomeDrawerOpen = ref(false);
const selectedInvoice = ref(null);
function collectPayment(invoice) {
    selectedInvoice.value = [invoice]
    incomeDrawerOpen.value = true
}
function closeIncomeDrawer() {
    incomeDrawerOpen.value = false
    selectedInvoice.value = null
}
function incomeCreated() {
    getInvoices();
    getTimeLine();
    getSummary();

}

function getSummary() {
    const id = workorder.value.id;
    if (!id) return;
    store.dispatch('workOrderDetail/getSummary', { url: `/workorder-summary/${id}` }).then((res) => {
        return res;
    }).catch((error) => {
        console.log(error)
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    })
}
const newInvoice = () => {
    if (!workorder.value?.id) return;
    const payload = {
        'work_order_id': workorder.value.id,
        'fault_items': workorder.value.fault_items,
        'invoice_amount': summary.value.balance || 0
    }
    store.dispatch('invoice/createInvoice', payload).then((res) => {
        store.dispatch('notification/showSuccessNotification', { message: `Invoice Created Successfully` }, { root: true });
        getTimeLine();
    }).catch(error => {
        console.error(error);
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
};
import CardComponent from '../../../../layouts/CardComponent.vue';
const getInvoiceStatusGroup = async () => {
    const type = encodeURIComponent(JSON.stringify(["invoice"]));
    const res = await store.dispatch("statusGroup/get", {
        url: `/status-groups?groupable_type=${type}&is_visible=true`,
    });
    invoiceStatusGroups.value = res.data.data;
};

const getInvoices = async () => {
    if (!workorder.value?.id) return;
    await store.dispatch("invoice/getWorkorderInvoices", {
        url: `/workorder-invoices?work_order_id=${workorder.value.id}`,
    });
};
const getPayments = async () => {
    if (!workorder.value?.id) return;
    await store.dispatch("payment/getWorkOrderPayments", {
        url: `/workorder-payments?work_order_id=${workorder.value.id}`,
    });
};
onMounted(async () => {
    try {
        await Promise.all([getInvoiceStatusGroup(), getInvoices(), getPayments()]);
    } catch (error) {
        store.dispatch("notification/showErrorNotification", {
            message: "Something went wrong",
        }, { root: true });
    }
});
const handleInvoiceStatusChange = (newStatus, invoice) => {
    const previousStatus = invoice.status;
    if (previousStatus !== newStatus) {
        let payload = {
            'id': invoice.id,
            'status_id': newStatus?.id ?? null,
        }
        store.dispatch('invoice/createInvoice', payload).then((res) => {
            getTimeLine();
            store.dispatch('notification/showSuccessNotification', { message: `Changed Status to ${newStatus.name}` }, { root: true });
        }).catch(error => {
            console.error(error);
            invoice.status = previousStatus;
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        });
    } else {
        console.log("Status unchanged");
    }
}
const sendAsEmailOrSMS = (newStatus, invoice, entity, send_as) => {
    let payload = {
        'entity' : entity,
        'entity_id' : invoice.id,
        'status_id' : newStatus?.id ?? null,
        'send_as' : send_as
    }
    store.dispatch('notification/sendAsEmailOrSMS', payload).then(() => {
          getTimeLine();
        store.dispatch('notification/showSuccessNotification', { message: `${send_as === 'email' ? 'Email' : 'SMS'} sent successfully` }, { root: true });
    }).catch(error => {
        console.error(error);
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
}
</script>
