<template>
    <div>
        <div class="px-4 sm:px-0 flex justify-between items-center pr-10">
           <div>
               <h3 class="text-base/7 font-semibold text-gray-900">Client Information</h3>
               <p class="mt-1 max-w-2xl text-sm/6 text-gray-500">View and update your client information.</p>
           </div>
            <div>
                <p v-has-permission="'edit-customers'" class="font-semibold text-indigo-600 hover:text-indigo-500  text-sm cursor-pointer" @click="openDrawer(customer)">Update</p>
            </div>
        </div>
        <div class="mt-6 border-t border-gray-100">
            <dl class="divide-y divide-gray-100 border-b  border-gray-100">
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Type</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $titleCase(customer?.type) }}</dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Full Name</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0">{{ customer?.clientable?.full_name}}</dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0" v-if="customer?.clientable?.business_name">
                    <dt class="text-sm/6 font-medium text-gray-900" >Business Name</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0"><span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700" v-if="customer?.clientable?.business_name">{{ customer?.clientable?.business_name }}</span> <span v-else>Not Set</span></dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Email Address</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0">{{ customer?.clientable?.email || 'Not Set'}}</dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Phone</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0">{{ customer?.clientable?.phone || 'Not Set'}}</dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Secondary Phone</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0">{{ customer?.clientable?.secondary_phone || 'Not Set'}}</dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Address</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0">{{ customer?.clientable?.address || 'Not Set'}}</dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">City</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0"> {{ customer?.clientable?.city || 'Not Set'}}</dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Country</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0">{{ customer?.clientable?.country || 'Not Set'}}</dd>
                </div>
                <div class="px-4 py-6  sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Balance</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0" :class="[ customer?.clientable?.balance === 0 ? 'font-normal text-gray-500' :'font-semibold text-red-500' ]">{{ $formatAmount(customer?.clientable?.balance || 0)}}</dd>
                </div>
            </dl>
        </div>
    </div>

    <NewCustomerDrawer :open="drawerOpen" :leadData="selectedCustomer" @close="closeDrawer"/>
</template>

<script setup>
import store from "../../store/index.js";
import {computed, inject, onMounted, ref, watch} from "vue";
import NewCustomerDrawer from "./NewCustomerDrawer.vue";
import {useRoute} from "vue-router";
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const customer = computed(() => store.state.customer.customer)
const route = useRoute();
onMounted(() => {
    if(route.params.id && customer.value?.id !== route.params.id){
        store.dispatch('customer/getCustomer', route.params.id).then((res) => {
            setBreadcrumbs([
                { name: 'Clients', to: { name: 'Customers' }, current: false },
                { name:  res.data.data?.clientable?.full_name, to: {name: 'CustomerGeneral', params: {id: res.data.data.id}}, current: false },
                { name:  'General', to: '', current: true },
            ]);
        });
    }else{
        setBreadcrumbs([
            { name: 'Clients', to: { name: 'Customers' }, current: false },
            { name:  customer.value?.clientable?.full_name, to: {name: 'CustomerGeneral', params: {id: customer.value.id}}, current: false },
            { name:  'General' , to: '', current: true },
        ]);
    }
})


watch(customer, (newVal, oldVal) => {
    if (newVal) {
        setBreadcrumbs([
            { name: 'Clients', to: { name: 'Customers' }, current: false },
            { name:  newVal?.clientable?.full_name, to: {name: 'CustomerGeneral', params: {id: newVal.id}}, current: false },
            { name:  'General' , to: '', current: true },
        ]);
    }
})
const drawerOpen = ref(false);
const selectedCustomer = ref(null);

const openDrawer = (lead) => {
    selectedCustomer.value = lead
    drawerOpen.value = true;
};
const closeDrawer = () => {
    drawerOpen.value = false;
    selectedCustomer.value =null
};
</script>


