<template>
    <form @submit.prevent="saveTax">
        <div class="space-y-12">
            <div class="border-b border-gray-900/10 pb-12">
                <div class="flex justify-between">
                    <div>
                        <h2 class="text-base font-semibold leading-7 text-gray-900">Tax Information</h2>
                        <p class="mt-1 text-sm leading-6 text-gray-600">Define the tax amount and its application type to tailor discounts according to your business needs.</p>
                    </div>
                    <div>
                        <button v-if="model.id" type="button" @click="deleteTax" class="rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                            <TrashIcon class="h-5 w-5 text-white-500" aria-hidden="true" />
                        </button>
                    </div>
                </div>

                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-12">
                    <div class="sm:col-span-3">
                        <ValidatedInput type="text"
                                        name="name"
                                        label="Name"
                                        v-model="model.name"
                                        :validation-errors="validation_errors?.name"/>
                    </div>
                    <div class="sm:col-span-3  sm:col-start-1">
                        <label for="amount" class="block text-sm font-medium leading-6 text-gray-900">Amount</label>
                        <div class="relative mt-2 rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 flex items-center">
                                <select name="type" v-model="model.type" autocomplete="country" class="h-full rounded-md border-0 bg-transparent py-0 pl-3 pr-7 text-gray-500 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm">
                                    <option value="$">$</option>
                                    <option value="%">%</option>
                                </select>
                            </div>
                            <input type="number" name="amount" v-model="model.amount" id="phone-number" class="block w-full rounded-md border-0 py-1.5 pl-16 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="" />
                            <div v-if="validation_errors?.amount" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                <ExclamationCircleIcon class="h-5 w-5 text-red-500" aria-hidden="true" />
                            </div>
                        </div>
                        <template v-if="validation_errors?.amount">
                            <p v-for="error in validation_errors?.amount" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                        </template>
                    </div>
                </div>
            </div>
        </div>
        <br>
        <div class="border-b border-gray-900/10 pb-12">
            <h2 class="text-base font-semibold leading-7 text-gray-900">Tax Class & Rate</h2>
            <p class="mt-1 text-sm leading-6 text-gray-600">Use a permanent address where you can receive mail.</p>

            <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-12">
                <div class="sm:col-span-3  sm:col-start-1">
                    <label for="email" class="block text-sm font-medium leading-6 text-gray-900">New Item</label>
                    <div class="mt-2 flex rounded-md shadow-sm">
                        <div class="relative flex flex-grow items-stretch focus-within:z-10">
                            <input type="email" name="email" v-model="className" id="email" class="block w-full rounded-none rounded-l-md border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                        </div>
                        <button @click="addTaxClass"  type="button" class="relative -ml-px inline-flex items-center gap-x-1.5 rounded-r-md px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                            <PlusIcon class="-ml-0.5 h-5 w-5 text-gray-400" aria-hidden="true" />
                            Add
                        </button>
                    </div>
                </div>
                <div v-if="model.tax_class.length > 0" class="sm:col-span-4  sm:col-start-1">
                    <div v-for="(tax_class, key) in  model.tax_class" class="mt-2 rounded-md shadow-sm">
                        <div class="flex">
                            <input type="text" :value="tax_class.name"  @change="updateTax('name', key, $event.target.value)" class="relative w-44 -ml-px inline-flex items-center gap-x-1.5 rounded-l-md px-3 py-2 border-gray-300 text-sm font-semibold text-gray-900 hover:bg-gray-50" />
                            <div class="relative flex flex-grow items-stretch focus-within:z-10">
                                <input type="number" min="0" name="number"  :value="tax_class.rate" @change="updateTax('rate', key, $event.target.value)" class="block w-full rounded-none rounded-r-md border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="%" />
                            </div>
                            <div class="flex ml-2">
                                <button type="button" @click="removeTaxClass(key)" v-tooltip="'Remove'"><TrashIcon class="h-5 w-5 mr-2 text-gray-500" aria-hidden="true" /></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-6 flex items-center justify-end gap-x-6">
            <button type="button" @click="navigate({name: 'Taxes'})" class="text-sm font-semibold leading-6 text-gray-900">Cancel</button>
            <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
        </div>
    </form>
</template>

<script setup>
import {inject, onMounted, ref, watch} from "vue";
import ValidatedInput from "../../../reuseable/form/inputs/ValidatedInput.vue";
import store from "../../../../store/index.js";
import {useRoute, useRouter} from "vue-router";
import { ExclamationCircleIcon} from "@heroicons/vue/24/solid/index.js";
import { TrashIcon, PlusIcon} from "@heroicons/vue/24/outline/index.js";
const router = useRouter()
const route = useRoute()

const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
onMounted(async () => {
    if (route.params.id) {
        await store.dispatch('tax/getTax', route.params.id);
    }
    setBreadcrumbsMethod();
});

function setBreadcrumbsMethod(){
    if (setBreadcrumbs) {
        setBreadcrumbs([
            { name: 'Inventory', to: {name: 'Inventory'}, current: false },
            { name: 'Taxes', to: {name: 'Taxes'}, current: false },
            { name: model.value.name ?? 'Create', to: '', current: true },
        ]);
    }
}

let model = ref({
    id: null,
    name: null,
    active: true,
    default: false,
    type: '%',
    amount: null,
    tax_class: []
})

watch(() => store.state.tax.tax, (newVal, oldVal) => {
    model.value = {
        ...JSON.parse(JSON.stringify(newVal))
    }
    setBreadcrumbsMethod();
})

const className = ref('')

const addTaxClass = () => {
    if ( className.value === '') return;
    model.value.tax_class.push({ name: className.value, rate: 0})
    className.value = '';
}
const removeTaxClass = (index) => {
    model.value.tax_class.splice(index, 1);
}

const updateTax = (key, index, value) => {
    model.value.tax_class[index][key] = value;
}

const deleteTax = () => {
    store.dispatch('tax/deleteTax', model.value?.id).then( ({data}) => {
        store.dispatch('notification/showSuccessNotification', { message: 'Deleted Successfully' }, { root: true });
        router.push({name: 'Taxes'})
    }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
    });
}

const validation_errors = ref({});
function saveTax(){
    store.dispatch('tax/createTax', model.value).then( ({data}) => {
        store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
        router.push({
            name: 'EditTax',
            params: { id: data.data.id },
        })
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

function navigate(url){
    router.push(url);
}
</script>
