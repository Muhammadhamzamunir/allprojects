<template>
    <div>
        <div class="px-4 sm:px-0 flex justify-between items-center pr-10">
            <div>
                <h3 class="text-base/7 font-semibold text-gray-900">Vendor Information</h3>
                <p class="mt-1 max-w-2xl text-sm/6 text-gray-500">View and update your vendor information.</p>
            </div>
            <div>
                <p class="font-semibold text-indigo-600 hover:text-indigo-500  text-sm cursor-pointer" v-has-permission="'edit-vendors'" @click="openDrawer(vendor)">Update</p>
            </div>
        </div>
        <div class="mt-6 border-t border-gray-100">
            <dl class="divide-y divide-gray-100 border-b  border-gray-100">
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Vendor</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0">{{ vendor.business_name}}</dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Email</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0">{{ vendor.business_email || 'Not Set'}}</dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Website</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0">{{ vendor.website || 'Not Set'}}</dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Account Number</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0">{{ vendor?.account_no || 'Not Set'}}</dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Phone</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0">{{ vendor.business_phone || 'Not Set'}}</dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Secondary Phone</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0">{{ vendor.secondary_phone || 'Not Set'}}</dd>
                </div>

                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Address</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0">{{ vendor.address || 'Not Set'}}</dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">City</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0"> {{ vendor.city || 'Not Set'}}</dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Country</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0">{{ vendor.country || 'Not Set'}}</dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Representative Full Name</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0">{{ vendor.first_name}} {{ vendor.last_name}}</dd>
                </div>

                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Representative Email Address</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0">{{ vendor.email || 'Not Set'}}</dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Representative Phone</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0">{{ vendor.phone || 'Not Set'}}</dd>
                </div>
                <div class="px-4 py-6  sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                    <dt class="text-sm/6 font-medium text-gray-900">Balance</dt>
                    <dd class="mt-1 text-sm/6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $formatAmount(vendor.balance || 0)}}</dd>
                </div>
            </dl>
        </div>
    </div>


        <VendorDrawer :open="drawerOpen" :vendorData="selectedVendor" @close="closeDrawer" />

</template>

<script setup>
import store from "../../../../store/index.js";
import {computed, inject, onMounted, ref, watch} from "vue";
import VendorDrawer from "./VendorDrawer.vue";
import {useRoute} from "vue-router";
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const vendor = computed(() => store.state.vendor.vendor)
const route = useRoute();
onMounted(() => {
    if(route.params.id && vendor.value?.id !== route.params.id){
        store.dispatch('vendor/getVendor', route.params.id).then((res) => {
            setBreadcrumbs([
                { name: 'Inventory', to: { name: 'Inventory' }, current: false },
                { name: 'Vendors', to: { name: 'Vendors' }, current: false },
                { name: res.data.data.full_name, to: {name: 'VendorGeneral', params: {id: res.data.data.id}}, current: false },
                { name: 'General', to: '', current: true },

            ]);
        });
    }else{
        setBreadcrumbs([
            { name: 'Inventory', to: { name: 'Inventory' }, current: false },
            { name: 'Vendors', to: { name: 'Vendors' }, current: false },
            { name: vendor.value?.full_name, to: {name: 'VendorGeneral', params: {id: vendor.value?.id}}, current: false },
            { name: 'General', to: '', current: true },
        ]);
    }
})
watch(vendor, (newVal, oldVal) => {
    if (newVal) {
        setBreadcrumbs([
            { name: 'Inventory', to: { name: 'Settings' }, current: false },
            { name: 'Vendors', to: { name: 'Vendors' }, current: false },
            { name: newVal.full_name, to: '', current: false },
            { name: 'General', to: '', current: true },

        ]);
    }
})


const drawerOpen = ref(false);
const selectedVendor = ref(null);

const openDrawer = (lead) => {
    selectedVendor.value = lead
    drawerOpen.value = true;
};
const closeDrawer = () => {
    drawerOpen.value = false;
    selectedVendor.value =null
};
</script>


