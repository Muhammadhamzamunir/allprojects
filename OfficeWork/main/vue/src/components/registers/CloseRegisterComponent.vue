<template>
    <div class="max-w-8xl px-8">
        <div class="flow-root">
            <div class="-mx-2 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-10 pb-12 scrollbar-hide">
                <div class="inline-block min-w-full py-3.5 align-middle sm:px-6 lg:px-2 ">
                    <div class="">
                        <h2 class="text-base font-semibold leading-7 text-gray-900">Transcation Register Summary</h2>
                        <p class="mt-1 text-sm leading-6 text-gray-500">Finalize user transactions and securely close the register accounts.</p>
                    </div>
                    <br>
                    <div class="">
                        <div class="mt-6 grid grid-cols-12  gap-x-12">
                            <div class="col-span-8">
                                <div class="flex items-center sm:grid sm:grid-cols-4 sm:gap-x-6">
                                    <dl class="grid flex-1 grid-cols-2 gap-x-6 text-sm sm:col-span-4 sm:grid-cols-4">
                                        <div>
                                            <dt class="font-medium text-gray-900">Location</dt>
                                            <dd class="mt-1 text-gray-500">{{ (current_branch?.branch_name) }}</dd>
                                        </div>
                                        <div class="hidden sm:block">
                                            <dt class="font-medium text-gray-900">Register</dt>
                                            <dd class="mt-1 text-gray-500">{{ (register?.name) }}</dd>
                                        </div>
                                        <div>
                                            <dt class="font-medium text-gray-900">Closure #</dt>
                                            <dd class="mt-1 text-gray-500">{{ closure_no }}</dd>
                                        </div>
                                        <div>
                                            <dt class="font-medium text-gray-900">Opening Time</dt>
                                            <dd class="mt-1 text-gray-500">{{ $timeFormat(opening_time) }}</dd>
                                        </div>
                                    </dl>
                                </div>
                            </div>
                            <div class="col-span-4"></div>
                        </div>
                    </div>
                    <br>
                    <div class="mt-6 grid grid-cols-12  gap-x-12">
                        <div class="col-span-8">
                            <div class=" flex w-full flex-none gap-x-4 bg-white rounded-lg">
                                    <dl class="w-full grid grid-cols-1 ">
                                        <div class="overflow-x-auto ">
                                            <table class="min-w-full border-collapse text-sm">
                                                <thead class="bg-gray-100">
                                                <tr>
                                                    <th
                                                        class="px-3 py-3.5 text-left font-semibold text-gray-900"
                                                    >
                                                        Payment Method
                                                    </th>
                                                    <th
                                                        class="px-3 py-3.5 text-left font-semibold text-gray-900"
                                                    >
                                                        Calculated ($)
                                                    </th>
                                                    <th
                                                        class="px-3 py-3.5 text-left font-semibold text-gray-900"
                                                    >
                                                        Counted ($)
                                                    </th>
                                                    <th
                                                        class="px-3 py-3.5 text-left font-semibold text-gray-900"
                                                    >
                                                        Short/Over ($)
                                                    </th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr
                                                    v-for="(row, index) in model.closing_total"
                                                    :key="index"
                                                    class="border-b border-gray-900/10"
                                                >
                                                    <td class="px-3 py-6">{{ (row.type) }} </td>
                                                    <td class="px-3 py-6">
                                                        {{ $formatAmount(row.calculated) }}
                                                    </td>
                                                    <td class="px-3 py-6 flex gap-3 items-center">
                                                        <input
                                                            type="number"
                                                            v-model.number="row.counted"
                                                            min="0"
                                                            @input="updateShortOver(row)"
                                                            class="w-32 rounded-md border-0 py-1 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                        />
                                                        <ServerIcon @click="openDenominationsDrawer" v-if="row.type === 'cash'" class="h-5 w-5 mr-1 cursor-pointer text-gray-600" aria-hidden="true" />
                                                    </td>
                                                    <td :class="['px-3 py-6', row.short_over < 0 ? 'text-red-400' : 'text-gray-900']">
                                                        {{ $formatAmount(row.short_over) }}
                                                    </td>
                                                </tr>
                                                <tr class="font-semibold border-b border-gray-900/10">
                                                    <td class="px-3 py-6">Total</td>
                                                    <td class="px-3 py-6">{{ $formatAmount(totalCalculated) }}</td>
                                                    <td class="px-3 py-6">{{ $formatAmount(totalCounted) }}</td>
                                                    <td :class="['px-3 py-6', totalShortOver < 0 ? 'text-red-400' : 'text-gray-900']">{{ $formatAmount(totalShortOver) }}</td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </dl>
                                </div>
                            <div class="py-5">
                                <div>
                                    <label for="comment" class="block text-sm font-medium leading-6 text-gray-900">Register Closure Note</label>
                                    <div class="mt-2">
                                        <textarea rows="2" v-model="model.note" placeholder="Add your note..." class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                    </div>
                                </div>
                                <div class="flex justify-end space-x-3 mt-6">
                                    <button type="button"
                                            class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                            @click="cancelRegister">Cancel</button>
                                    <button type="submit" @click="openConfirmationModal"
                                            class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save & Close Register</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-span-4 sm:col-span-4">
                            <div>
                                <h2 class="sr-only">Summary</h2>
                                <div class="rounded-lg bg-gray-50 shadow-sm ring-1 ring-gray-900/5">
                                    <div
                                        class="bg-gray-50 px-4 py-4 sm:rounded-lg sm:px-6 sm:py-4 md:flex md:items-center md:justify-between border-b border-gray-900/5"
                                    >
                                        <dl
                                            class="flex-auto space-y-4 divide-y divide-gray-200 text-sm text-gray-600 md:grid md:grid-cols-1 md:gap-x-6 md:space-y-0 md:divide-y-0 lg:flex-none lg:gap-x-2"
                                        >
                                            <h3 class="text-base font-semibold leading-6 text-gray-900">
                                                Cash Summary
                                            </h3>
                                        </dl>
                                    </div>
                                    <dl class="pt-2">
                                        <div class="px-6 py-2 flex justify-between">
                                            <span class="text-sm font-normal text-gray-500">Open</span>
                                            <span class="text-sm font-normal text-gray-500">{{ $formatAmount(actions?.open || '0.00') }}</span>
                                        </div>
                                        <div class="px-6 py-2 flex justify-between">
                                            <span class="text-sm font-normal text-gray-500">Pay In</span>
                                            <span class="text-sm font-normal text-gray-500">{{ $formatAmount(actions?.payin || '0.00') }}</span>
                                        </div>
                                        <div class="px-6 py-2 flex justify-between">
                                            <span class="text-sm font-normal text-gray-500">Pay out</span>
                                            <span :class="['text-sm font-normal', actions?.payout >= 0  ? ' text-gray-500' : ' text-red-500']">{{ $formatAmount(actions?.payout || '0.00') }}</span>
                                        </div>
                                        <div class="px-6 py-2 flex justify-between">
                                            <span class="text-sm font-normal text-gray-500">Cash Received</span>
                                            <span class="text-sm font-normal text-gray-500">{{ $formatAmount(actions?.charge || '0.00') }}</span>
                                        </div>
                                    </dl>

                                    <div class="mt-4 border-t border-gray-900/5 py-4">
                                        <dl>
                                            <div class="px-6 pb-2 flex justify-between">
                                                <span class="text-sm font-normal text-gray-500">Total</span>
                                                <span class="text-sm font-normal text-gray-500">{{ $formatAmount(closingTotal['cash'] || '0.00') }}</span>
                                            </div>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <ConfirmationModal :modalFor="modalFor" :open="confirmationModal" @close="closeModal" @confirm="confirmCloseRegister" />
    <DenominationDrawerComponent :open="denominationsDrawer" :closingCash="closingCash" @closingCashCount="closingCashCount" @close="closeDenominationsDrawer" />
</template>

<script setup>
import {reactive, ref, computed, onMounted, inject,watch} from "vue";
import {ServerIcon} from "@heroicons/vue/24/outline/index.js";
import DenominationDrawerComponent from "./DenominationDrawerComponent.vue";
import ConfirmationModal from "../reuseable/ConfirmationModal.vue";
import store from "../../store/index.js";
import {useRoute, useRouter} from "vue-router";
const route = useRoute();
const router = useRouter();
const register = computed(() => store.state.app.register);
const current_branch = computed(() => store.state.app.current_branch)

const id =  route.params.id;
const confirmationModal = ref(false);
const modalFor = ref(null)
const openConfirmationModal = () => {
    confirmationModal.value = true;
    modalFor.value = 'Close Register'
}
const closeModal = () => {
    modalFor.value = null
    confirmationModal.value = false;
}
const cancelWorkOrder = () => {
    confirmationModal.value = false;
    modalFor.value = null
}
const confirmCloseRegister = () => {
    confirmationModal.value = false;
    modalFor.value = null
    closeRegister()
    router.push({name: 'Dashboard'})
}
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
onMounted(() => {
    setBreadcrumbs([
        {name: 'Register', to: {name: 'CloseRegister', params: {id: id} }, current: false},
        {name: 'Close', to: {name: 'CloseRegister', params: {id: id} }, current: true}
    ]);
});

const denominationsDrawer = ref(false);
const closingCash = ref(false);

function openDenominationsDrawer() {
    denominationsDrawer.value = true;
    closingCash.value = true;
}

function closeDenominationsDrawer() {
    denominationsDrawer.value = false;
    closingCash.value = false;
}
const actions = computed(() => store.state.transactionRegister.closingTotals?.actions)
const closing_totals= computed(() => store.state.transactionRegister.closingTotals)
const closure_no= computed(() => store.state.transactionRegister.closingTotals?.closure_no)
const opening_time	= computed(() => store.state.transactionRegister.closingTotals?.opening_time)
const closingTotal = ref({})
watch(closing_totals, (newVal) => {
    closingTotal.value = newVal.payment_methods_total
    Object.entries(newVal.payment_methods_total).forEach(([key, value]) => {
        const existingEntry = model.closing_total.find(item => item.type === key);
        if (existingEntry) {
            existingEntry.calculated = value;
        } else {
            model.closing_total.push({
                type: key,
                calculated: value,
                counted: 0,
                short_over: -value,
            });
        }
    });

})
watch(register, (newVal) => {
    getDataFromBackend(newVal.id ? newVal.id  : newVal)
})
onMounted(() => {
  getDataFromBackend(id)
})
function getDataFromBackend(id) {
    store.dispatch('transactionRegister/getClosingTotals', id).then((res) => {
    }).catch(error => {
        if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
            let errors = error.response.data.errors;
            validation_errors.value = {
                ...JSON.parse(JSON.stringify(errors))
            }
        } else {
            console.error('Error:', error.message || 'Unknown error');
        }
        store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
    });
}

function initialStates() {
    return {
        id: id,
        action: 'closed',
        note: '',
        closing_total: []
    };
}

const model = reactive(initialStates());
watch(closingTotal, (newValue) => {
    updateModel(newValue);
});
function updateModel(newValue) {
    model.closing_total.forEach(item => {
        item.calculated = newValue[item.type] || 0;
    });
}
function updateShortOver(row) {
        if (row.counted === null || row.counted === '') {
            row.counted = 0;
        }
      row.short_over = row.counted - row.calculated;
}


const totalCalculated = computed(() =>
    model.closing_total.reduce((acc, item) => acc + item.calculated, 0)
);

const totalCounted = computed(() =>
    model.closing_total.reduce((acc, item) => acc + item.counted, 0)
);

const totalShortOver = computed(() =>
    model.closing_total.reduce((acc, item) => acc + item.short_over, 0)
);

// function closingCashCount(count) {
//     model.closing_total[0].counted = count.total_amount + model.closing_total[0].counted;
//     updateShortOver(model.closing_total[0]);
//     model.closing_total[0].denominations = count;
// }
function closingCashCount(count) {
    const cashEntry = model.closing_total.find(item => item.type === "cash");

    if (cashEntry) {
        cashEntry.counted += count.total_amount;
        updateShortOver(cashEntry);
        cashEntry.denominations = count;
    }
}

function cancelRegister(){
    router.push({ name: 'RegistersSetting' });
}
function closeRegister() {
    const payload = {
        id: model.id,
        action: model.action,
        denominations: model.closing_total,
        total_amount: totalCounted.value,
        extra_amount: 0,
        note: '',
    };
    store.dispatch('transactionRegister/openPayinPayout', payload).then( ({data}) => {
        store.dispatch('notification/showSuccessNotification', { message: 'Register Closed Successfully' }, { root: true });
    }).catch(error => {
        if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
            let errors = error.response.data.errors;
            validation_errors.value = {
                ...JSON.parse(JSON.stringify(errors))
            }
        } else {
            console.error('Error:', error.message || 'Unknown error');
        }
        store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
    });

}

onMounted(() => {
    if(store.state.app.register?.status === 'closed'){
        router.push({ name: 'Dashboard' });
    }
})
watch(register, (newValue, oldValue) => {
    if(newValue?.status === 'closed'){
        router.push({ name: 'Dashboard' });
    }
})
</script>
