<template>
    <div>
        <h2 class="text-base font-semibold leading-7 text-gray-900">Integration</h2>
        <p class="mt-1 text-sm leading-6 text-gray-500">Manage and configure 3rd Party configurations.</p>
      <div class="mt-6 grid gap-6 grid-cols-2 sm:grid-cols-4">
          <div class="min-h-32 border-b relative  bg-gray-50 rounded-xl border border-gray-200 p-6" v-for="(party, key) in parties" :key="key">
              <div class="flex items-center gap-2">
                  <img :src="party.image_url" class="size-12 object-cover"/>
              </div>
                  <h2 class="font-semibold text-base mt-5 leading-7 text-gray-900">{{party.name}}</h2>
              <div>
                  <p class="mt-1 text-sm leading-6 text-gray-500">
                      {{party.description}}
                  </p>
              </div>
              <div class="absolute top-6 right-6" v-if="!party.connected">
                  <button @click="party.function_name ? party.function_name() : () => {}" type="submit" :disabled="party.beta" :class="{'opacity-50 cursor-not-allowed': party.beta}" class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Connect</button>
              </div>
              <div class="absolute top-6 right-6" v-else>
                  <button @click="party.function_name ? party.function_name(party) : () => {}" type="submit" :disabled="party.beta" :class="{'opacity-50 cursor-not-allowed': party.beta}" class="rounded-md bg-green-500 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-500">Connected</button>
              </div>
              <span v-if="party.beta" class="absolute -top-3 right-3 rounded-full bg-indigo-600/10 px-2.5 py-1.5 text-xs font-semibold text-indigo-600">Coming Soon</span>
          </div>
      </div>
    </div>
    <TwilioIntegrationDrawer :open="twilioIntegrationDrawerOpen"  @close="closeTwilioIntegrationDrawer"/>
    <StripeIntegrationDrawer :open="stripeIntegrationDrawerOpen"  @close="closeStripeIntegrationDrawer"/>
</template>

<script setup>
import { onMounted, ref, inject} from 'vue';
import TwilioIntegrationDrawer from "./TwilioIntegrationDrawer.vue";
import StripeIntegrationDrawer from "./StripeIntegrationDrawer.vue";
const setBreadcrumbs = inject('setBreadcrumbs');
onMounted(() => {
    setBreadcrumbs([
        { name: 'Settings', to: { name: 'Settings' }, current: false },
        { name: 'Integrations', to: { name: 'IntegrationsSetting' }, current: true },
    ]);
});

const parties = ref([
    {
        id: 1,
        name: 'Twilio',
        value: 'twilio',
        description:  'Twilio powers global SMS and Calls communications to connect you with customers.',
        image_url : new URL('../../../assets/twilio.webp', import.meta.url).href,
        connected: true,
        beta: false,
        function_name: openTwilioIntegrationDrawer

    },
    {
        id: 2,
        name: 'Stripe',
        value: 'stripe',
        description: 'Stripe provides payment infrastructure for the internet, helping businesses accept payments globally.',
        image_url: new URL('../../../assets/stripe.png', import.meta.url).href,
        connected: false,
        beta:false,
        function_name: openStripeIntegrationDrawer
    },
    {
        id: 3,
        name: 'Square',
        value: 'square',
        description: 'Square simplifies payment processing and business management for sellers everywhere.',
        image_url: new URL('../../../assets/square.png', import.meta.url).href,
        connected: false,
        beta: true,
        function_name: () => alert('Square integration coming soon!')
    }
])
const twilioIntegrationDrawerOpen = ref(false)
function openTwilioIntegrationDrawer(){
    twilioIntegrationDrawerOpen.value = true
}
function closeTwilioIntegrationDrawer(){
    twilioIntegrationDrawerOpen.value = false
}
const stripeIntegrationDrawerOpen = ref(false)
function openStripeIntegrationDrawer(){
    stripeIntegrationDrawerOpen.value = true
}
function closeStripeIntegrationDrawer(){
    stripeIntegrationDrawerOpen.value = false
}


</script>




