<template>
    <form @submit.prevent="saveDiscount">
        <div class="space-y-12">
            <div class="grid grid-cols-1 gap-x-8 border-b border-gray-900/10 pb-12 md:grid-cols-3">
                <div>
                    <h2 class="text-base font-semibold leading-7 text-gray-900">Discount Information</h2>
                    <p class="mt-1 text-sm leading-6 text-gray-600">Define the discount amount and its application type to tailor discounts according to your business needs.</p>
                </div>

                <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-6 md:col-span-2">
                    <div class="sm:col-span-4">
                        <ValidatedInput type="text"
                                        name="name"
                                        label="Name"
                                        v-model="model.name"
                                        :validation-errors="validation_errors?.name"/>
                    </div>

                    <div class="sm:col-span-3">
                        <div class="relative flex gap-x-3">
                            <div class="flex h-6 items-center">
                                <input name="active" v-model="model.active" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                            </div>
                            <div class="text-sm leading-6">
                                <label for="active" class="font-medium text-gray-900">Active</label>
                                <p class="text-gray-500">When active, the discount can be applied to applicable transactions.</p>
                            </div>
                        </div>
                    </div>

                    <div class="sm:col-span-3 sm:col-start-1">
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

                    <div class="sm:col-span-3 sm:col-start-1">
                        <label for="country" class="block text-sm font-medium leading-6 text-gray-900">Type</label>
                        <div class="mt-2">
                            <select id="discount_type" name="discount_type" v-model="model.discount_type"  autocomplete="country-name" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                                <option value="fixed">Fixed</option>
                                <option value="time based">Time Based</option>
                            </select>
                        </div>
                    </div>
                    <div v-if="model.discount_type === 'time based'" class="sm:col-span-3 sm:col-start-1">
                        <label for="start_date" class="block text-sm font-medium leading-6 text-gray-900">Start Date</label>
                        <div class="mt-2">
                            <VueDatePicker time-picker-inline  v-model="model.start_date" placeholder="Select Date"></VueDatePicker>
                        </div>
                    </div>
                    <div v-if="model.discount_type === 'time based'" class="sm:col-span-3 sm:col-start-1">
                        <label for="end_date" class="block text-sm font-medium leading-6 text-gray-900">End Date</label>
                        <div class="mt-2">
                            <VueDatePicker time-picker-inline  v-model="model.end_date" placeholder="Select Date"></VueDatePicker>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <button type="button" @click="navigate({name: 'Discounts'})" class="text-sm font-semibold leading-6 text-gray-900">Cancel</button>
            <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
        </div>
    </form>
</template>

<script setup>
import {inject, onMounted, ref, watch} from "vue";
import VueDatePicker from "@vuepic/vue-datepicker";
import ValidatedInput from "../../../reuseable/form/inputs/ValidatedInput.vue";
import store from "../../../../store/index.js";
import {useRoute, useRouter} from "vue-router";
import {ExclamationCircleIcon} from "@heroicons/vue/24/solid/index.js";
const router = useRouter()
const route = useRoute()

const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
onMounted(async () => {
    if (route.params.id) {
        await store.dispatch('discount/getDiscount', route.params.id);
    }
    setBreadcrumbsMethod()
});

function setBreadcrumbsMethod(){
    if (setBreadcrumbs) {
        setBreadcrumbs([
            { name: 'Inventory', to: {name: 'Inventory'}, current: false },
            { name: 'Discounts', to: {name: 'Discounts'}, current: false },
            { name: model.value.name ?? 'Create', to: '', current: true },
        ]);
    }
}

let model = ref({
    id: null,
    name: null,
    active: true,
    type: '%',
    amount: null,
    discount_type: 'fixed',
    start_date: null,
    end_date: null,
})


watch(() => store.state.discount.discount, (newVal, oldVal) => {
    model.value = {
        ...JSON.parse(JSON.stringify(newVal))
    }
    setBreadcrumbsMethod()
})


const validation_errors = ref({});
function saveDiscount(){
    store.dispatch('discount/createDiscount', model.value).then( ({data}) => {
        store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
        router.push({
            name: 'EditDiscount',
            params: { id: data.data.id },
        })
    }).catch(error => {
        if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
            let errors = error.response.data.errors;
            validation_errors.value = {
                ...JSON.parse(JSON.stringify(errors))
            }
            store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
        } else {
            console.error('Error:', error.message || 'Unknown error');
        }
    });
}

function navigate(url){
    router.push(url);
}
</script>
