<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30" @close="closeDrawer">
            <div class="fixed inset-0" />
            <div class="fixed inset-0 overflow-hidden">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                        <TransitionChild as="template"
                                         enter="transform transition ease-in-out duration-500 sm:duration-700"
                                         enter-from="translate-x-full" enter-to="translate-x-0"
                                         leave="transform transition ease-in-out duration-500 sm:duration-700"
                                         leave-from="translate-x-0" leave-to="translate-x-full">
                            <DialogPanel class="pointer-events-auto w-screen max-w-2xl">
                                <form @submit.prevent="save"
                                      class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl">
                                    <div class="">
                                        <!-- Header -->
                                        <div class="bg-gray-50  px-3 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle
                                                        class="text-base font-semibold leading-6 text-gray-900">{{ (action) }} Register
                                                    </DialogTitle>
                                                    <p class="text-sm text-gray-500">Cash denominations to calculate total register amount.</p>
                                                </div>
                                                <div class="flex h-7 items-center">
                                                    <button type="button"
                                                            class="relative text-gray-400 hover:text-gray-500"
                                                            @click="closeDrawer">
                                                        <span class="absolute -inset-2.5" />
                                                        <span class="sr-only">Close panel</span>
                                                        <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="p-6">
                                            <div class="overflow-x-auto">
                                                <table class="min-w-full border-collapse text-sm ">
                                                    <thead class="bg-gray-100">
                                                    <tr>
                                                        <th class=" px-3 py-3.5 text-left font-semibold text-gray-900">Denominations</th>
                                                        <th class="  px-3 py-3.5 text-left font-semibold text-gray-900">Count</th>
                                                        <th class="  px-3 py-3.5   text-left font-semibold text-gray-900">Total</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr class="border-b border-gray-900/10">
                                                        <td class="  px-3 py-2">$100</td>
                                                        <td class="  px-3 py-2">
                                                            <input type="number" v-model="denominations.bills[100]" min="0" class="w-16 rounded-md border-0 py-1 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                        </td>
                                                        <td class="  px-3 py-2">{{ $formatAmount(computedDenominations[100]) }}</td>
                                                    </tr>
                                                    <tr class="border-b border-gray-900/10">
                                                        <td class="   px-3 py-2">$50</td>
                                                        <td class="   px-3 py-2">
                                                            <input type="number" v-model="denominations.bills[50]" min="0" class="w-16 rounded-md border-0 py-1 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                        </td>
                                                        <td class="   px-3 py-2">{{ $formatAmount(computedDenominations[50]) }}</td>
                                                    </tr>
                                                    <tr class="border-b border-gray-900/10">
                                                        <td class="   px-3 py-2">$20</td>
                                                        <td class="   px-3 py-2">
                                                            <input type="number" v-model="denominations.bills[20]" min="0" class="w-16 rounded-md border-0 py-1 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                        </td>
                                                        <td class="   px-3 py-2">{{ $formatAmount(computedDenominations[20]) }}</td>
                                                    </tr>
                                                    <tr class="border-b border-gray-900/10">
                                                        <td class="   px-3 py-2">$10</td>
                                                        <td class="   px-3 py-2">
                                                            <input type="number" v-model="denominations.bills[10]" min="0" class="w-16 rounded-md border-0 py-1 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                        </td>
                                                        <td class="   px-3 py-2">{{ $formatAmount(computedDenominations[10]) }}</td>
                                                    </tr>
                                                    <tr class="border-b border-gray-900/10">
                                                        <td class="   px-3 py-2">$5</td>
                                                        <td class="   px-3 py-2">
                                                            <input type="number" v-model="denominations.bills[5]" min="0" class="w-16 rounded-md border-0 py-1 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                        </td>
                                                        <td class="   px-3 py-2">{{ $formatAmount(computedDenominations[5]) }}</td>
                                                    </tr>
                                                    <tr class="border-b border-gray-900/10">
                                                        <td class="   px-3 py-2">$2</td>
                                                        <td class="   px-3 py-2">
                                                            <input type="number" v-model="denominations.bills[2]" min="0" class="w-16 rounded-md border-0 py-1 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                        </td>
                                                        <td class="   px-3 py-2">{{ $formatAmount(computedDenominations[2]) }}</td>
                                                    </tr>
                                                    <tr class="border-b border-gray-900/10">
                                                        <td class="   px-3 py-2">$1</td>
                                                        <td class="   px-3 py-2">
                                                            <input type="number" v-model="denominations.bills[1]" min="0" class="w-16 rounded-md border-0 py-1 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                        </td>
                                                        <td class="   px-3 py-2">{{ $formatAmount(computedDenominations[1]) }}</td>
                                                    </tr>
                                                    <tr class="border-b border-gray-900/10">
                                                        <td class="   px-3 py-2">C25</td>
                                                        <td class="   px-3 py-2">
                                                            <input type="number" v-model="denominations.coins[0.25]" min="0" class="w-16 rounded-md border-0 py-1 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                        </td>
                                                        <td class="   px-3 py-2">{{ $formatAmount(computedDenominations[0.25]) }}</td>
                                                    </tr>
                                                    <tr class="border-b border-gray-900/10">
                                                        <td class="   px-3 py-2">C10</td>
                                                        <td class="   px-3 py-2">
                                                            <input type="number" v-model="denominations.coins[0.10]" min="0" class="w-16 rounded-md border-0 py-1 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                        </td>
                                                        <td class="   px-3 py-2">{{ $formatAmount(computedDenominations[0.10]) }}</td>
                                                    </tr>
                                                    <tr class="border-b border-gray-900/10">
                                                        <td class="   px-3 py-2">C5</td>
                                                        <td class="   px-3 py-2">
                                                            <input type="number" v-model="denominations.coins[0.05]" min="0" class="w-16 rounded-md border-0 py-1 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                        </td>
                                                        <td class="   px-3 py-2">{{ $formatAmount(computedDenominations[0.05]) }}</td>
                                                    </tr>
                                                    <tr class="border-b border-gray-900/10">
                                                        <td class="   px-3 py-2">C1</td>
                                                        <td class="   px-3 py-2">
                                                            <input type="number" v-model="denominations.coins[0.01]" min="0" class="w-16 rounded-md border-0 py-1 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                        </td>
                                                        <td class="   px-3 py-2">{{ $formatAmount(computedDenominations[0.01]) }}</td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="flex flex-1 flex-col text-sm  items-end justify-start mt-1 mx-3">
                                                <div class="flex items-center align-center justify-start my-2">
                                                    <span class=" px-3 font-semibold">Extra</span>
                                                    <span class=" px-3">
                                              <input type="number" v-model="denominations.extra" min="0" class="w-36 rounded-md border-0 py-1 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                              </span>
                                                </div>
                                                <div class="flex items-center align-center justify-start my-2">
                                                    <span class=" px-3 font-semibold">Total</span>
                                                    <span class=" px-3">
                                            <input type="number" readonly disabled v-model="totalAmount" min="0" class="w-36 rounded-md border-0 py-1 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                             </span>
                                                </div>
                                            </div>

                                            <div class="mx-3">
                                                <label for="comment" class="block text-sm font-medium leading-6 text-gray-900">Note</label>
                                                <div class="mt-2">
                                                    <textarea rows="2" v-model="note" placeholder="Add your note..." class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <!-- Action buttons -->
                                    <div class="flex-shrink-0 border-t border-gray-200  px-3 py-5 sm:px-6">
                                        <div class="flex justify-end space-x-3">
                                            <button type="button"
                                                    class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                    @click="closeDrawer">Cancel</button>
                                            <button type="submit"
                                                    class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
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
import { ref, computed, reactive} from 'vue'
const props = defineProps(['open', 'action','closingCash'])
const emit = defineEmits(['close', 'closingCashCount']);
const register = computed(() => store.state.app.register)
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import store from "../../store/index.js";
import {useVuelidate} from "@vuelidate/core";


function initialDenominations() {
    return {
        bills: {
            100: 0,
                50: 0,
                20: 0,
                10: 0,
                5: 0,
                2: 0,
                1: 0,
        },
        coins: {
            0.25: 0,
                0.10: 0,
                0.05: 0,
                0.01: 0,
        },
        extra: 0

    }
}

const denominations = reactive(initialDenominations());

const note = ref('');
const computedDenominations = computed(() => {
    const totals = {};
    Object.keys(denominations.bills).forEach(key => {
        totals[key] = denominations.bills[key] * key;
    });
    Object.keys(denominations.coins).forEach(key => {
        totals[key] = denominations.coins[key] * (key);
    });
    return totals;
});

const totalAmount = computed(() => {
    let total = 0;
    Object.values(computedDenominations.value).forEach(value => {
        total += value;
    });
    return total + denominations.extra;
});


const closeDrawer = () => {
    validation_errors.value={}
    Object.assign(denominations, initialDenominations());
    note.value = '';
    emit('close');
}

function initialStates() {
    return {
        total: null
    }
}
const model = reactive(initialStates())
const rules = computed(() => {
    return {};
});
const v$ = useVuelidate(rules, model)

const validation_errors = ref({});
async function save(){
    const payload = {
        id: register.value?.id,
        action: props.action || null,
        denominations: denominations,
        total_amount: totalAmount.value,
        extra_amount: denominations.extra,
        note: note.value
    };
    if(props.closingCash){
        emit('closingCashCount', payload)
        closeDrawer()
    }else{
        const result = await v$.value.$validate();
        if (result) {
            store.dispatch('transactionRegister/openPayinPayout', payload).then( ({data}) => {
                store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
                store.dispatch('transactionRegister/getHistory' , {id: payload.id})
                closeDrawer()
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
    }

}
</script>
