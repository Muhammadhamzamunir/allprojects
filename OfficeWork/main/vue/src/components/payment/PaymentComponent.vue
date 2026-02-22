<template>
    <TransitionRoot as="template" :show="show">
        <Dialog class="relative z-40" @close="close">
            <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0" enter-to="opacity-100" leave="ease-in duration-200" leave-from="opacity-100" leave-to="opacity-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" />
            </TransitionChild>

            <div class="fixed inset-0 z-40 w-screen overflow-y-auto" style="z-index: 100">
                <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                    <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" enter-to="opacity-100 translate-y-0 sm:scale-100" leave="ease-in duration-200" leave-from="opacity-100 translate-y-0 sm:scale-100" leave-to="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                        <DialogPanel class="relative transform overflow-hidden rounded-lg bg-white p-6 text-left shadow-xl transition-all w-full max-w-5xl">
                            <div class="absolute right-0 top-0 hidden pr-4 pt-4 sm:block">
                                <button type="button" class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" @click="close">
                                    <span class="sr-only">Close</span>
                                    <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                </button>
                            </div>
                            <div class="sm:flex sm:items-start">
                                <div class="mt-3  sm:mt-0 sm:text-left w-full">
                                    <div class="grid grid-cols-1 sm:grid-cols-3 ">
                                        <section aria-labelledby="summary-heading" class="rounded-lg bg-gray-50 px-4 py-6 sm:p-6 lg:col-span-1">
                                            <h2 id="summary-heading" class="text-lg font-medium text-gray-900">Sale summary</h2>
                                            <dl class="mt-6 space-y-2">
                                                <div class="flex items-center justify-between">
                                                    <dt class="text-sm text-gray-600">Subtotal</dt>
                                                    <dd class="text-sm font-medium text-gray-900">{{ $formatAmount(saleSummary.subtotal) }}</dd>
                                                </div>
                                                <div class="flex items-center justify-between  border-gray-200 pt-2">
                                                    <dt class="flex items-center text-sm text-gray-600">
                                                        <span>Discount</span>
                                                        <a href="#" class="ml-2 flex-shrink-0 text-gray-400 hover:text-gray-500">
                                                            <span class="sr-only">Learn more about how shipping is calculated</span>
                                                            <QuestionMarkCircleIcon class="h-5 w-5" aria-hidden="true" />
                                                        </a>
                                                    </dt>
                                                    <dd class="text-sm font-medium text-gray-900">{{ $formatAmount(saleSummary.discount) }}</dd>
                                                </div>
                                                <div class="flex items-center justify-between  border-gray-200 pt-2">
                                                    <dt class="flex text-sm text-gray-600">
                                                        <span>Tax</span>
                                                        <a href="#" class="ml-2 flex-shrink-0 text-gray-400 hover:text-gray-500">
                                                            <span class="sr-only">Learn more about how tax is calculated</span>
                                                            <QuestionMarkCircleIcon class="h-5 w-5" aria-hidden="true" />
                                                        </a>
                                                    </dt>
                                                    <dd class="text-sm font-medium text-gray-900">{{ $formatAmount(saleSummary.tax) }}</dd>
                                                </div>
                                                <div v-if="charge_deposit" class="flex items-center justify-between  border-gray-200 pt-2">
                                                    <dt class="flex text-sm text-gray-600">
                                                        <span>Deposit</span>
                                                    </dt>
                                                    <dd class="text-sm font-medium text-gray-900">{{ $formatAmount(deposit_amount) }}</dd>
                                                </div>
                                                <div class="flex items-center justify-between border-y border-gray-200 py-2">
                                                    <dt class="text-base font-medium text-gray-900">Total</dt>
                                                    <dd class="text-base font-medium text-gray-900">{{ $formatAmount(totalAmount) }}</dd>
                                                </div>
                                                <dt v-if="payments?.length>0 || balances?.length > 0" class="text-base  text-gray-900">Previous Payments</dt>
                                                <div v-if="payments.length>0" class="max-h-36 overflow-auto">
                                                    <div  v-for="(pay, index) in payments" :key="pay.id" class="flex  items-center justify-between border-b border-gray-200 " :class="[index === 0 ? 'pb-2' : 'py-2']">
                                                        <dt class="flex  text-sm text-gray-600">
                                                            <div class="flex flex-col">
                                                                <span class="block">{{ (pay.billing_type === 'on_account' ? 'On Account' : pay.billing_type) }} ({{ pay.payment_method }})</span>
                                                                <span class="text-gray-400 text-xs"> {{ new Date(pay.created_at).toLocaleString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' }) }} </span>
                                                            </div>
                                                        </dt>
                                                        <dd class="flex text-sm text-gray-600">${{ pay.payment_amount }}</dd>
                                                    </div>
                                                </div>
                                                <div class="flex items-center justify-between  border-gray-200 pt-2">
                                                    <span class="text-sm text-gray-600">Payment</span>
                                                    <dd class="text-sm font-medium text-gray-900">{{ $formatAmount(totalInputAmount > amountToBePaid && inputValues.cash > 0 ? amountToBePaid.toFixed(2) : totalInputAmount) }}</dd>
                                                </div>

                                                <div  class="flex items-center justify-between ">
                                                    <dt class="text-sm text-gray-600">Balance</dt>
                                                    <dd class="text-sm font-medium " :class="balanceAmount < 0 || balanceAmount > 0 ? 'text-red-600' : 'text-gray-900'">{{$formatAmount(balanceAmount || 0)}}</dd>
                                                </div>
                                                <div v-if="inputValues.cash > 0 && changeDue > 0" class="flex items-center justify-between ">
                                                    <dt class="flex text-sm text-red-600">
                                                        <span>Change Due</span>
                                                        <a href="#" class="ml-2 flex-shrink-0 text-red-400 hover:text-gray-500">
                                                            <span class="sr-only">Learn more about how tax is calculated</span>
                                                            <QuestionMarkCircleIcon class="h-5 w-5" aria-hidden="true" />
                                                        </a>
                                                    </dt>
                                                    <dd  class="text-sm font-medium text-red-600">{{ $formatAmount(changeDue) }}</dd>
                                                </div>
                                            </dl>
                                        </section>
                                        <div class="rounded-lg  sm:p-6 lg:col-span-1">
                                            <div class="flex gap-x-4 ">
                                                <div class="w-full ">
                                                    <div class="text-sm leading-6 border-b border-gray-200 pb-2" >
                                                        <div class="flex h-6 items-center gap-x-2">
                                                            <input v-model="charge_deposit" :class="pay_later || billingType === 'refund' ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer'"
                                                                   :disabled="pay_later || billingType === 'refund'"
                                                                   class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600"
                                                                   name="active"
                                                                   type="checkbox"/>
                                                            <label for="active"  :class="pay_later || billingType === 'refund' ? 'opacity-50 cursor-not-allowed' : ''" class="font-medium text-gray-900">Charge Deposit</label>
                                                        </div>
                                                        <div class="mt-2 flex rounded-md shadow-sm">
                                                            <div disabled :class="!charge_deposit  ? 'opacity-50 ' : ''" class="relative -ml-px inline-flex items-center gap-x-0.5 rounded-l-md px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 w-32">
                                                                Deposit<span v-if="business_settings.deposit_amount > 0">({{business_settings.deposit_amount}}{{business_settings.deposit_type}})</span>
                                                            </div>
                                                            <input type="number" name="total" id="total" :disabled="!charge_deposit" :class="!charge_deposit  ? 'opacity-50 ' : ''" v-model="deposit_amount" min="0" class="block w-full min-w-0 flex-1 rounded-none rounded-r-md border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="$" />
                                                        </div>
                                                    </div>
                                                    <div class="  pt-2 flex justify-between flex-wrap gap-2">
                                                        <button :disabled="pay_later" :class="[pay_later ? 'opacity-50 cursor-not-allowed' : '']" type="button" class="rounded-md  px-3 py-2 text-sm font-semibold text-gray-900 bg-gray-50 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-100 w-20 " @click="incrementCount(100)">$100 <span class="text-xs font-normal" v-if="counts[100] > 0">x{{ counts[100] }}</span></button>
                                                        <button :disabled="pay_later"  :class="[pay_later ? 'opacity-50 cursor-not-allowed' : '']" type="button" class="rounded-md  px-3 py-2 text-sm font-semibold text-gray-900 bg-gray-50 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-100 w-20 " @click="incrementCount(50)">$50 <span class="text-xs font-normal" v-if="counts[50] > 0">x{{ counts[50] }}</span></button>
                                                        <button :disabled="pay_later"  :class="[pay_later ? 'opacity-50 cursor-not-allowed' : '']" type="button" class="rounded-md  px-3 py-2 text-sm font-semibold text-gray-900 bg-gray-50 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-100 w-20 " @click="incrementCount(20)">$20 <span class="text-xs font-normal" v-if="counts[20] > 0">x{{ counts[20] }}</span></button>
                                                        <button :disabled="pay_later" :class="[pay_later ? 'opacity-50 cursor-not-allowed' : '']" type="button" class="rounded-md  px-3 py-2 text-sm font-semibold text-gray-900 bg-gray-50 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-100 w-20 " @click="incrementCount(10)">$10 <span class="text-xs font-normal" v-if="counts[10] > 0">x{{ counts[10] }}</span></button>

                                                        <button :disabled="pay_later" :class="[pay_later ? 'opacity-50 cursor-not-allowed' : '']"  type="button" class="rounded-md  px-3 py-2 text-sm font-semibold text-gray-900 bg-gray-50 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-100 w-20 " @click="incrementCount(5)">$5 <span class="text-xs font-normal" v-if="counts[5] > 0">x{{ counts[5] }}</span></button>
                                                        <!--                                                        <button type="button" class="rounded-md  px-3 py-2 text-sm font-semibold text-gray-900 bg-gray-50 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-100 w-20 " @click="incrementCount(2)">$2 <span class="text-xs font-normal" v-if="counts[2] > 0">x{{ counts[2] }}</span></button>-->
                                                        <button  :disabled="pay_later" :class="[pay_later ? 'opacity-50 cursor-not-allowed' : '']" type="button" class="rounded-md  px-3 py-2 text-sm font-semibold text-gray-900 bg-gray-50 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-100 w-20 " @click="incrementCount(1)">$1 <span class="text-xs font-normal" v-if="counts[1] > 0">x{{ counts[1] }}</span></button>

                                                        <!--                                                            <button type="button" class="rounded-md  px-3 py-2 text-sm font-semibold text-gray-900 bg-gray-50 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-100 w-20 " @click="incrementCount('C50')">C50 <span class="text-xs font-normal" v-if="counts['C50']">x{{ counts['C50'] }}</span></button>-->
                                                        <button :disabled="pay_later" :class="[pay_later ? 'opacity-50 cursor-not-allowed' : '']" type="button" class="rounded-md  px-3 py-2 text-sm font-semibold text-gray-900 bg-gray-50 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-100 w-20 " @click="incrementCount('C25')">C25 <span class="text-xs font-normal" v-if="counts['C25']">x{{ counts['C25'] }}</span></button>
                                                        <!--                                                            <button type="button" class="rounded-md  px-3 py-2 text-sm font-semibold text-gray-900 bg-gray-50 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-100 w-20 " @click="incrementCount('C20')">C20 <span class="text-xs font-normal" v-if="counts['C20']">x{{ counts['C20'] }}</span></button>-->
                                                        <!--                                                            <button type="button" class="rounded-md  px-3 py-2 text-sm font-semibold text-gray-900 bg-gray-50 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-100 w-20 " @click="incrementCount('C10')">C10 <span class="text-xs font-normal" v-if="counts['C10']">x{{ counts['C10'] }}</span></button>-->
                                                        <button :disabled="pay_later" :class="[pay_later ? 'opacity-50 cursor-not-allowed' : '']" type="button" class="rounded-md  px-3 py-2 text-sm font-semibold text-gray-900 bg-gray-50 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-100 w-20 " @click="incrementCount('C5')">C5 <span class="text-xs font-normal" v-if="counts['C5']">x{{ counts['C5'] }}</span></button>
                                                        <button :disabled="pay_later" :class="[pay_later ? 'opacity-50 cursor-not-allowed' : '']" type="button" class="rounded-md  px-3 py-2 text-sm font-semibold text-gray-900 bg-gray-50 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-100 w-20 " @click="incrementCount('C1')">C1 <span class="text-xs font-normal" v-if="counts['C1']">x{{ counts['C1'] }}</span></button>
                                                    </div>

                                                    <div class="p-2 flex justify-between flex-wrap gap-1 ">
                                                        <button :disabled="pay_later" :class="[pay_later ? 'opacity-50 cursor-not-allowed' : '']" type="button" @click="resetCounts()" class="rounded-md bg-white flex px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 w-20 items-center justify-center gap-1"><ArrowPathIcon class="h-4 w-4 text-sm text-gray-900"></ArrowPathIcon>Reset</button>
                                                        <button :disabled="pay_later" :class="[pay_later ? 'opacity-50 cursor-not-allowed' : '']" type="button" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 w-20">Open </button>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>
                                        <div class="sm:p-6 lg:col-span-1">
                                            <div class="w-full  ">
                                                <div class="w-4/4 mx-auto">
                                                    <div v-for="method in payment_methods" :key="method.id">
                                                       <div v-if="method.active" class="mt-2 flex rounded-md shadow-sm" :class="[pay_later ? 'opacity-50 cursor-not-allowed pointer-events-none' : '']">
                                                           <div  class="relative -ml-px inline-flex items-center gap-x-1.5 rounded-l-md px-3 py-2  text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300  w-32 " >
                                                               {{(method.name)}}
                                                           </div>
                                                           <input :disabled="pay_later"  v-model="inputValues[method.name]" type="number" name="cash" id="cash" class="block w-full min-w-0 flex-1 rounded-none  border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="$" />
                                                           <button :disabled="pay_later"  type="button" class="relative -ml-px inline-flex items-center gap-x-1.5 rounded-r-md px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 bg-gray-50  hover:bg-gray-100 " @click="fillRemainingAmount(method.name)">
                                                               Max
                                                           </button>
                                                       </div>
                                                    </div>
                                                    <div class="mt-2 flex rounded-md shadow-sm" :class="[pay_later ? 'opacity-50 cursor-not-allowed pointer-events-none' : '']">
                                                        <div disabled class="relative -ml-px inline-flex items-center gap-x-1.5 rounded-l-md px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 w-32">
                                                            Total
                                                        </div>
                                                        <input :disabled="pay_later" type="number" name="total" id="total" :value="pay_later ? 0 : totalInputAmount" min="0" readonly class="block w-full min-w-0 flex-1 rounded-none rounded-r-md border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="$" />
                                                    </div>
                                                    <div class="mt-2 flex gap-2" v-has-permission="'make-payments-against-balance'">
                                                        <div class="flex h-6 items-center">
                                                            <input v-model="pay_later"
                                                                   :class="isPayLaterDisabled ? 'opacity-50 cursor-not-allowed' : ''"
                                                                   :disabled="isPayLaterDisabled"
                                                                   class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600"
                                                                   name="active"
                                                                   type="checkbox"/>
                                                        </div>
                                                        <div class="text-sm leading-6" >
                                                            <label for="active" :class="isPayLaterDisabled ? 'opacity-50 cursor-not-allowed' : ''" class="font-medium text-gray-900">On Account</label>
                                                            <!--                                                            <p class="text-gray-500">Pay later</p>-->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                                <button  type="button"  :disabled="checkDisable" :class="{
                                     'cursor-not-allowed opacity-75': checkDisable,
                                      'inline-flex w-full justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 sm:ml-3 sm:w-auto': true
                                    }"  @click="processPayment()">Process Payment</button>

                                <!--                                <button  :disabled="amountToBePaid <= 0 || !checkDisable" type="button" :class="{-->
                                <!--                                      'cursor-not-allowed opacity-75': amountToBePaid <= 0 || !checkDisable,-->
                                <!--                                      'inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto': true-->
                                <!--                                    }"  @click="processPayment(true)">Pay Later</button>-->

                                <button type="button" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto" @click="close">Cancel</button>
                            </div>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

<script setup>
import store from "../../store/index.js";
import {computed, ref, watch} from 'vue'
import { Dialog, DialogPanel, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { XMarkIcon,ArrowPathIcon} from '@heroicons/vue/24/outline'
import {QuestionMarkCircleIcon} from "@heroicons/vue/20/solid/index.js";
const sale_lead = computed(()=> store.state.sale.data.lead)
const billingType = ref('charge');
const business_settings = computed(()=> store.state.app.business_setting)
const payment_methods = computed(()=> store.state.app.paymentMethods)
const charge_deposit = ref(false);
const deposit_amount = ref(0);
const pay_later = ref(false)
const saleSummary = ref({discount: 0, total: 0, tax:0, subtotal:0})
const props = defineProps({
    sale: { type: Object, required: true },
    show: { type: Boolean, required: true },
    payments: { type: Array, required: true },
    balances: { type: Array, default: () => [] },
    from: { type: String, default: '' },
    payment_method: { type: String, default: 'charge' }
})
const emit = defineEmits(['close', 'processPayment']);
watch(() => props.show, (newVal) => {
    if (newVal) {
        billingType.value = props.payment_method
        inputValues.value = payment_methods.value
            .filter(method => method.active)
            .reduce((acc, method) => {
                acc[method.name] = parseFloat((0).toFixed(2));
                return acc;
            }, {});
    }
});
watch([() => props.sale, ()=>props.show],
    async ([saleData]) => {
        if (saleData) {
            saleSummary.value = saleData;
        }
    }, { deep: true });
const paid = computed(() =>
    props.payments.reduce((sum, p) => sum + p.payment_amount, 0)
)
const baseAmountToBePaid = computed(() => {
    if (billingType.value === 'refund' || billingType.value === 'exchange') {
        return props.sale.total || 0
    }
    const saleTotalAmt = props.sale.total_amount || 0
    return saleTotalAmt - paid.value
})
const amountToBePaid = computed(() => {
    if (billingType.value === 'deposit' || charge_deposit.value) {
        return deposit_amount.value
    }
    return baseAmountToBePaid.value
})
const close = () => {
    resetAllValues()
    billingType.value = 'charge'
    emit('close')
}
const balanceAmount = computed(() => {

    if (changeDue.value > 0) {
        return 0
    }
    const rawBalance = amountToBePaid.value - totalInputAmount.value;
    return rawBalance.toFixed(2);
})
const checkDisable  = computed(()=>{
    if(parseFloat(totalInputAmount.value) === 0 || parseFloat(amountToBePaid.value) === 0) return true
    return false
})
const autoDepositAmount = computed(() => {
    const type = business_settings.value?.deposit_type
    const configured = parseFloat(business_settings.value?.deposit_amount || 0)

    if (type === '%') {
        return +(baseAmountToBePaid.value * (configured / 100)).toFixed(2)
    }
    return +configured.toFixed(2)
})

watch(charge_deposit, (isDeposit) => {
    billingType.value = isDeposit ? 'deposit' : 'charge'
    if (isDeposit) {
        totalInputAmount.value = 0
        deposit_amount.value   = autoDepositAmount.value
        amountToBePaid.value = autoDepositAmount.value
        saleSummary.value = {discount: 0, total: 0, tax:0, subtotal:0}
    }else{
        saleSummary.value = props.sale
        deposit_amount.value= 0
        amountToBePaid.value = baseAmountToBePaid.value
    }
})
watch(deposit_amount, (newVal) => {
    if(charge_deposit.value){
        amountToBePaid.value = newVal
    }
})
function resetAllValues(){
    totalInputAmount.value = 0;
    balanceAmount.value = 0
    billingType.value = 'charge'
    pay_later.value = false
    charge_deposit.value = false
    deposit_amount.value = 0
    resetCounts()
}

const counts = ref({
    100: 0,
    50: 0,
    20: 0,
    10: 0,
    5: 0,
    2: 0,
    1: 0,
    C50: 0,
    C25: 0,
    C20: 0,
    C10: 0,
    C5: 0,
    C1: 0
});


const inputValues = ref({});

const totalInputValue = computed(() => {
    const total= Object.values(inputValues.value).reduce((total, value) => {
        const numValue = Number(value);
        return total + (isNaN(numValue) ? 0 : numValue);
    }, 0);
    return total.toFixed(2)
});

const totalInputAmount = computed( () => {
    return  totalInputValue.value
})
const totalAmount = computed(() => { return charge_deposit.value ? deposit_amount.value : (props.sale.total || 0) });
const changeDue = computed( () => {
    if(totalInputValue.value >= amountToBePaid.value && inputValues.value.cash > 0 ){
        return parseFloat(
            (totalInputValue.value - amountToBePaid.value).toFixed(2)
        );
    }
    return 0;
});

const remainingAmount = computed(() => {
    return ((amountToBePaid.value || 0) - totalInputValue.value).toFixed(2);

});

const fillRemainingAmount = (inputKey) => {
    inputValues.value[inputKey] = parseFloat((parseFloat(inputValues.value[inputKey]) + parseFloat(remainingAmount.value)).toFixed(2)).toFixed(2);
};
const incrementCount = (denomination) => {
    counts.value[denomination]++;
    if(isNaN(denomination) && denomination?.includes('C')){
        let value = parseInt(denomination.replace('C', ''));
        if (isNaN(value)) value = 0;
        denomination =value/100
    }
    inputValues.value.cash = parseFloat(
        (parseFloat(inputValues.value.cash) + parseFloat(denomination)).toFixed(2)
    ).toFixed(2);
};

const resetCounts = () => {
    Object.keys(counts.value).forEach(key => {
        counts.value[key] = 0;
    });

    Object.keys(inputValues.value).forEach(key => {
        inputValues.value[key] = 0;
    });
};

watch(pay_later, (newVal) =>{
    if(newVal){
        Object.keys(inputValues.value).forEach(key => {
            inputValues.value[key] = 0;
        });
        resetCounts()
        inputValues.value['on account'] = balanceAmount.value
        billingType.value = 'on_account'
    }else{
        inputValues.value['on account'] = 0
        billingType.value = props.payment_method ?? 'charge'
    }
})
const isPayLaterDisabled = computed(() => {
    if (charge_deposit.value) return true
    if (billingType.value === 'refund') return true

    if(props.from === 'sale' && !sale_lead.value) return true

    return false
})

const processPayment = () => {
    emit('processPayment', {
        'pay_later': pay_later.value,
        'inputValues': inputValues.value,
        'till': counts,
        'changeDue': changeDue.value,
        'payment': parseFloat(parseFloat(totalInputAmount.value) - parseFloat(changeDue.value)),
        'total_amount':totalInputAmount.value > amountToBePaid.value && inputValues.value.cash > 0 ? amountToBePaid.value : totalInputAmount.value,
        'balance': balanceAmount.value,
        'deposit_amount':  parseFloat(deposit_amount.value) || 0,
        'billing_type':  billingType.value,
       
    });
    close()
}
</script>
