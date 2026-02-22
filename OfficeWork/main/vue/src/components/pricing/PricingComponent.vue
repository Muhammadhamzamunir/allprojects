<template>
    <div class="bg-white py-12 sm:py-4">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="flex justify-center">
                <fieldset aria-label="Payment frequency">
                    <RadioGroup v-model="frequency" class="grid grid-cols-2 gap-x-1 rounded-full p-1 text-center text-xs/5 font-semibold ring-1 ring-inset ring-gray-200">
                        <RadioGroupOption as="template" v-for="option in frequencies" :key="option.value" :value="option.value" v-slot="{ checked }">
                            <div :class="[checked ? 'bg-indigo-600 text-white' : 'text-gray-500', 'cursor-pointer rounded-full px-2.5 py-1']">{{ option.label }}</div>
                        </RadioGroupOption>
                    </RadioGroup>
                </fieldset>
            </div>
            <div class="isolate mx-auto mt-10 grid max-w-md grid-cols-1 gap-8 lg:mx-0 lg:max-w-none lg:grid-cols-3">
                <div v-for="tier in filteredTiers" :key="tier.id" :class="[subscription?.stripe_price === tier.stripe_price_id ? 'ring-gray-600' : 'hover:ring-indigo-600', 'group rounded-3xl p-8 xl:p-10 ring-1 ring-gray-200 hover:ring-2']">
                    <div class="flex items-center justify-between gap-x-4">
                        <h3 :id="tier.id" :class="['text-lg/8 font-semibold text-gray-900 text-gray-900 group-hover:text-indigo-600']">{{ tier.package.name }}</h3>
                        <p v-if="subscription?.stripe_price	=== tier.stripe_price_id" class="rounded-full bg-indigo-600/10 px-2.5 py-1 text-xs/5 font-semibold text-indigo-600">Current Package</p>
                    </div>
                    <p class="mt-4 text-sm/6 text-gray-600">{{ tier.package.description }}</p>
                    <p class="mt-6 flex items-baseline gap-x-1">
                        <span class="text-4xl font-semibold tracking-tight text-gray-900">{{ $formatAmount(tier.unit_amount) }}</span>
                        <span class="text-sm/6 font-semibold text-gray-600">/{{ frequency }}</span>
                    </p>
                    <a @click="subscription?.stripe_price === tier.stripe_price_id ? $event.preventDefault() : buyPlan(tier)" :aria-describedby="tier.id" :class="[subscription?.stripe_price === tier.stripe_price_id ? 'disabled:bg-gray-500 disabled:text-gray-300 cursor-not-allowed bg-gray-600 text-white shadow-sm' : 'text-indigo-600 cursor-pointer ring-1 ring-inset ring-indigo-200 hover:bg-indigo-500', 'mt-6 block rounded-md px-3 py-2 text-center text-sm/6 font-semibold focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 hover:text-white hover:ring-indigo-300']">
                        {{ subscription?.stripe_price === tier.stripe_price_id ? 'Your current plan' : (subscription && subscription?.stripe_price !== tier.stripe_price_id ? 'Upgrade' : 'Buy plan') }}
                    </a>
                    <ul role="list" class="mt-8 space-y-3 text-sm/6 text-gray-600 xl:mt-10">
                        <li v-for="feature in tier.package.features" :key="feature" class="flex gap-x-3">
                            <CheckIcon class="h-6 w-5 flex-none text-indigo-600" aria-hidden="true" />
                            {{ feature.name }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import {computed, inject, onMounted, ref} from 'vue'
import { RadioGroup, RadioGroupOption } from '@headlessui/vue'
import { CheckIcon } from '@heroicons/vue/20/solid'
import store from "../../store/index.js";

const breadcrumbs = inject('breadcrumbs');

const setBreadcrumbs = inject('setBreadcrumbs');
onMounted( async() => {
    if (setBreadcrumbs) {
        setBreadcrumbs([
            { name: 'Pricing', to: { name: 'Pricing' }, current: true },
        ]);
    }
    await Promise.all([ getPricing()]);
});

const frequencies = [
    { value: 'month', label: 'Monthly', priceSuffix: '/month' },
    { value: 'year', label: 'Annually', priceSuffix: '/year' },
]

const tiers = computed( () => store.state.pricing.data)
const subscription = computed( () => store.state.app.subscription)

const filteredTiers = computed(() => {
    return tiers.value.filter(tier => tier.interval === frequency.value)
})

const frequency = ref(frequencies[0].value)

const getPricing = () => {
    store.dispatch('pricing/getPricing').catch(() => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
}
const buyPlan = (selectedTier) => {
    let payload = {
        price_id: selectedTier.stripe_price_id,
        product_id: selectedTier.package.stripe_id,
    }
    store.dispatch('pricing/subscriptionCheckout', payload).then((response) => {
        const checkoutUrl = response.data.checkoutUrl;
        if (checkoutUrl) {
            window.location.href = checkoutUrl;
            store.dispatch('notification/showSuccessNotification', { message: 'Subscription Redirect' }, { root: true });
        }else{
            store.dispatch('notification/showErrorNotification', { message: 'Failed to get checkout URL' }, { root: true });
        }

    }).catch(() => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
}
</script>
