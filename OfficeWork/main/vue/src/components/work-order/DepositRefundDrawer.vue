<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30" @close="closeDrawer">
            <div class="fixed inset-0" />

            <div class="fixed inset-0 overflow-hidden">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
                        <TransitionChild as="template"
                            enter="transform transition ease-in-out duration-500 sm:duration-700"
                            enter-from="translate-x-full" enter-to="translate-x-0"
                            leave="transform transition ease-in-out duration-500 sm:duration-700"
                            leave-from="translate-x-0" leave-to="translate-x-full">
                            <DialogPanel class="pointer-events-auto w-screen max-w-md">
                                <div class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl ">
                                    <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                        <div class="flex items-center justify-between">
                                            <DialogTitle class="text-base font-semibold leading-6 text-gray-900">
                                                Deposit OR Refund</DialogTitle>
                                            <div class="ml-3 flex h-7 items-center">
                                                <button type="button" class="relative text-gray-400 hover:text-gray-500"
                                                @click="closeDrawer">
                                                    <span class="absolute -inset-2.5" />
                                                    <span class="sr-only">Close panel</span>
                                                    <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                                </button>
                                            </div>
                                        </div>
                                        <div class="mt-1">
                                            <p class="text-sm text-gray-500">Process deposits or refunds for customer accounts.</p>
                                        </div>
                                    </div>
<!--                                    <div class=" px-2 py-2 sm:px-2 border-b  ">-->
<!--                                        <div class=" flex items-center my-2 rounded-lg border-gray-900/5 h-32 bg-gray-100 p-4"-->
<!--                                            aria-hidden="true">-->
<!--                                            <div class=" flex min-w-0 flex-1 items-center">-->
<!--                                                <span class=" inline-block flex-shrink-0">-->
<!--                                                    &lt;!&ndash; <img class="h-16 w-16 rounded-full"-->
<!--                                                        src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"-->
<!--                                                        alt="" /> &ndash;&gt;-->
<!--                                                        <span class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-gray-500">-->
<!--                                                <span class="text-lg font-medium leading-none text-white">{{ workorder?.customer?.name_prefix || 'WC' }}</span>-->
<!--                                             </span>-->
<!--                                                </span>-->
<!--                                                <div class="ml-4 truncate">-->
<!--                                                    <p class="truncate text-lg font-medium text-gray-900">Muhammad hamza-->
<!--                                                        Munir-->
<!--                                                    </p>-->
<!--                                                    <p class="truncate text-sm text-gray-500">hamzamunir7171@gmail.com-->
<!--                                                    </p>-->
<!--                                                </div>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
                                    <div class=" py-5 sm:px-0 sm:py-0">
                                        <dl class="px-6">
                                            <div class="sm:flex  sm:py-5 border-b border-gray-200">
                                                <dt
                                                    class="text-sm font-medium text-gray-900 sm:w-40 sm:flex-shrink-0 lg:w-48">
                                                    Account Credits</dt>
                                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:ml-6 sm:mt-0">
                                                    <p>$0.00</p>
                                                </dd>
                                            </div>
                                            <div class="sm:flex  sm:py-5 border-b border-gray-200">
                                                <dt
                                                    class="text-sm font-medium text-gray-900 sm:w-40 sm:flex-shrink-0 lg:w-48">
                                                    Deposit</dt>
                                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:ml-6 sm:mt-0">
                                                    {{ $formatAmount(payment.deposit)}}</dd>
                                            </div>
                                            <div class="sm:flex  sm:py-5 border-b border-gray-200" >
                                                <dt
                                                    class="text-sm font-medium text-gray-900 sm:w-40 sm:flex-shrink-0 lg:w-48">
                                                    Refund</dt>
                                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:ml-6 sm:mt-0">
                                                    {{ $formatAmount(payment.refund)}}</dd>
                                            </div>


                                            <div class="  py-5  sm:flex sm:items-center sm:space-x-10 sm:space-y-0">
                                                <div  class="flex items-center">
                                                    <input name="method" v-model="model.selectedMethod" type="radio"
                                                        value="deposit"
                                                        class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                                    <label
                                                        class="ml-3 block text-sm font-medium leading-6 text-gray-900">{{
                                                            ('deposit') }}</label>
                                                </div>
                                            </div>

                                            <div class="py-6   ">
<!--                                                <label for="source"-->
<!--                                                    class="block text-sm font-medium leading-6 text-gray-900">Payment-->
<!--                                                    Source</label>-->
<!--                                                <select id="source" name="source" v-model="model.selectedSource"-->

<!--                                                    class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">-->
<!--                                                    <option v-for="source in paymentSources" :key="source" :value="source">{{(source)  }}-->
<!--                                                    </option>-->

<!--                                                </select>-->

                                               <div class="mt-0">
                                                   <ValidatedInput type="number"
                                                                   name="amount"
                                                                   label="Amount"
                                                                   placeholder="0.00"
                                                                   v-model="model.amount"
                                                                   :validation-errors="validation_errors?.amount"
                                                                   :client-validation-errors="v$.amount.$errors"
                                                                   :isRequired="true"
                                                   />
                                               </div>
<!--                                                <div v-if="model.selectedMethod === 'refund'"-->
<!--                                                    class="mt-3  flex justify-end">-->

<!--                                                    <div class="relative gap-2 flex items-end">-->
<!--                                                        <div class="flex  h-6 items-center">-->
<!--                                                            <input id="amount" aria-describedby="amount"-->
<!--                                                                name="amount" type="checkbox"   @change="updateAmount($event.target.checked)"-->
<!--                                                                class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />-->
<!--                                                        </div>-->
<!--                                                        <div class="text-sm leading-6">-->
<!--                                                            <label for="comments" class="font-medium text-gray-700">Deposit:-->
<!--                                                                {{ $formatAmount(user.accountBalance) }}</label>-->
<!--                                                        </div>-->
<!--                                                    </div>-->
<!--                                                </div>-->
                                            </div>
                                        </dl>
                                    </div>
                                    <div class="flex-shrink-0  flex-auto flex justify-end items-end  ">
                                        <div class="w-full border-t border-gray-200 py-5 px-4 sm:px-6">
                                            <div class="flex justify-end space-x-3 ">
                                                <button type="button"
                                                        class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                        @click="closeDrawer">Cancel</button>
                                                <button type="submit" @click="handleSave()"
                                                        class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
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
import { ref, watch,reactive, computed } from 'vue'
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import ValidatedInput from "../reuseable/form/inputs/ValidatedInput.vue";
import { useVuelidate } from '@vuelidate/core'
import { required,helpers,minValue  } from '@vuelidate/validators'
const props = defineProps(['open','payment'])
const emit = defineEmits(['close', 'save']);
const closeDrawer = () => {
    emit('close');
    Object.assign(model,initialStates())
}

function initialStates() {
    return {
        selectedMethod: 'deposit',
        amount: null,
    }
}
const model = reactive(initialStates());
const rules = computed(() => {
    return {
        amount: {
            required: helpers.withMessage('Amount is required', required),
            minValue: helpers.withMessage('Amount must be greater than 0', minValue(1))
        },
    }
})
const v$ = useVuelidate(rules, model)
const validation_errors = ref({});
const selectedSource = ref('Credit Card')
const amount = ref()
const methods = ['deposit', 'refund']
const paymentSources = ['cash', 'card']
const user = ref({
    accountBalance: 10
});
watch(()=>props.open,(newVal,oldVal)=>{
    if(newVal){
        Object.assign(model,initialStates())
        v$.value.$reset();
    }
})
function updateAmount(isChecked) {
    model.amount = isChecked ? user.value.accountBalance : 0;
}
const handleSave = async () => {
    const result = await v$.value.$validate();
    if (result) {
        emit('save', model);
    }
}
</script>
