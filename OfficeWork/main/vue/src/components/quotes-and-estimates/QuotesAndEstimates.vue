<template>
    <div class="bg-gray-100 p-8 min-h-screen">
        <div class="max-w-5xl mx-auto flex justify-between bg-white shadow-lg p-3 mb-2 rounded-lg px-10 items-center">
            <div class="flex gap-2 items-center">
                <h1 class="text-1xl font-bold text-gray-900">{{ quote.uid }}</h1>
              <div>
                  <div class="inline-flex items-center gap-x-1.5 rounded-md px-3 py-1 text-white shadow-sm bg-indigo-600" :style="{ backgroundColor: quote.status?.status_group.color }">
                      <p class="text-xs font-semibold">{{ (quote.status?.name) }}</p>
                  </div>
              </div>

            </div>
            <div class="flex ml-2 lg:ml-3 lg:mt-0">

                <span class="sm:ml-3">
                    <span class="sm:ml-3">
                    <button type="button" :disabled="['estimate - converted', 'estimate - approved', 'estimate - rejected'].includes(quote.status?.name)" @click="openSignatureModal"
                            :class="[ ['estimate - converted', 'estimate - approved', 'estimate - rejected'].includes(quote.status?.name) ? 'disabled cursor-not-allowed bg-gray-400' : 'bg-green-600 hover:bg-indigo-500', 'inline-flex items-center rounded-md px-3 py-2 text-sm font-semibold text-white shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600']">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mr-2 size-5">
                              <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        Approve
                    </button>
                </span>
                <span class="sm:mx-3">
                    <button type="button" :disabled="['estimate - converted', 'estimate - approved', 'estimate - rejected'].includes(quote.status?.name)" @click="approveOrReject('estimate - rejected')"
                            :class="[ ['estimate - converted', 'estimate - approved', 'estimate - rejected'].includes(quote.status?.name) ? 'disabled cursor-not-allowed bg-gray-400' : 'bg-red-600 hover:bg-indigo-500', 'inline-flex items-center rounded-md px-3 py-2 text-sm font-semibold text-white shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600']">

                             <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 mr-2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>


                        Reject
                    </button>
                </span >
                    <button type="button" @click="printDocument"
                            class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">

                             <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mr-2 size-5">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                            </svg>

                        Print
                    </button>
                </span>
            </div>
        </div>
<!--        <div class="max-w-5xl mx-auto bg-white shadow-lg p-3 mb-2 rounded-lg px-10">-->
<!--            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">-->
<!--                <div class="p-4 0 ">-->
<!--                    <h4 class="font-bold text-gray-900">Status</h4>-->
<!--                    <p class="text-gray-700">In Progress</p>-->
<!--                </div>-->
<!--                <div class="p-4  ">-->
<!--                    <h4 class="font-bold text-gray-900">Work Order ID</h4>-->
<!--                    <p class="text-gray-700">WO-12345</p>-->
<!--                </div>-->
<!--                <div class="p-4  ">-->
<!--                    <h4 class="font-bold text-gray-900">Date</h4>-->
<!--                    <p class="text-gray-700">September 30, 2024</p>-->
<!--                </div>-->

<!--            </div>-->
<!--        </div>-->

        <div class="max-w-5xl mx-auto bg-white shadow-lg p-10 rounded-lg flex flex-col relative min-h-[297mm]" id="printable" v-if="quote?.id">
            <span class="text-2xl font-bold text-gray-900">ESTIMATE/QUOTE </span>
           <div class="flex gap-2 items-center">
               <span class="text-1xl font-bold text-gray-900">#{{ quote.uid }}</span>
               <span class="text-gray-700 text-sm">
                {{ new Date(quote?.created_at).toLocaleString('en-US', { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit', hour12: false }).replace(',', '') }} (Valid for 15 days)
              </span>
           </div>
            <div class="flex justify-between items-start mb-8 mt-4">
                <div class="text-left text-md">
                    <h3 class="font-bold text-md text-gray-900 underline">From</h3>
                    <h3 class=" text-gray-900">{{ business?.name }}</h3>
                    <p class="text-sm text-gray-700"> {{ business?.address }} {{ business?.city }} {{ business?.state }} {{ business?.country }} {{ business?.post_code }}</p>
                    <p class="text-sm text-gray-700">{{ business?.email }}  </p>
                    <p class="text-sm text-gray-700">{{ business?.phone }}  </p>
                </div>
                <div class="mb-8">
                    <h3 class="font-bold text-md text-gray-900 underline">For</h3>
                    <p>{{ lead?.full_name }}</p>
                    <p class="text-sm text-gray-700"> {{ lead?.address }} {{ lead?.city }} {{ lead?.state }} {{ lead?.country }} {{ lead?.post_code }}</p>
                    <p class="text-sm text-gray-700">{{ lead?.email }}  </p>
                    <p class="text-sm text-gray-700" >{{lead?.phone }}</p>
                </div>
            </div>


            <h3 class="font-bold text-md text-gray-900 underline">Asset/Service Details</h3>
            <dd v-if="storeFaultItem" class="mt-2 text-gray-500">
                <div v-if="storeFaultItem?.directories?.length" class="font-medium text-gray-800 inline-flex gap-1" v-for="(item,key) in storeFaultItem?.directories">
                    <span v-if="key > 0"  class="mr-1"> {{ (item.name) }}  </span>
                </div>
<!--                <span v-if="assets_dynamic_attribute?.['Task Type'] && is_visible_true('Task Type','assets')" v-for="(id, key) in assets_dynamic_attribute['Task Type']">-->
<!--                 <span v-if="findCatalog('Task Type', 'assets', id)"  :class="[storeFaultItem?.directories.length > 1 ? 'ml-2' :''  ]" class="inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">{{ findCatalog('Task Type', 'assets', id) }}</span>-->
<!--            </span>-->
                <br v-if="storeFaultItem?.directories?.length">
                <span class=" text-gray-800 mt-1">Serial Number: </span>
                <span class=" mt-1">
            {{ storeFaultItem?.asset?.serial_number || 'Not set' }}
            </span>
                <br>
                <div v-if="is_visible_true('Location','assets')">
                    <span class=" text-gray-800 mt-1">Location: </span>
                    <span class=" mt-1">
                {{ assets_dynamic_attribute?.['Location']?.name || 'Not set' }}
            </span>
                </div>
                <div class="mt-1" v-if="is_visible_true('Issues','assets')"><span class="text-gray-800 ">Issue(s):</span>
                    <div v-if="assets_dynamic_attribute?.['Issues']?.length>0" class="inline-flex gap-1 " v-for="(issue, key) in assets_dynamic_attribute['Issues']" >
                        <span  class=" ml-2 mt-1 inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10" v-if="findCatalog('Issues', 'assets', issue)"> {{  (findCatalog('Issues', 'assets', issue)) }}  </span>
                    </div>
                    <span v-else class=""> Not set </span>
                </div>

                <div class="mt-1" v-if="is_visible_true('Service Detail','assets')">
                    <span class="text-gray-800 ">Service Detail: </span>
                    <template v-if="assets_dynamic_attribute?.['Service Detail']?.length > 0">
                        {{ assets_dynamic_attribute['Service Detail'].map(service => services.find(item => item.id === service)?.name).filter(Boolean).join(', ') }}
                    </template>
                    <span v-else> Not set  </span>
                </div>
                <div class="mt-1" v-if="assets_dynamic_attribute">
                    <template v-for="[key, value] in Object.entries(assets_dynamic_attribute)" :key="key">
                        <template v-if="!['Issues', 'Location', 'Service Detail'].includes(key) && is_visible_true(key, 'assets')">
                            <div v-if="!Array.isArray(value)">
                                <span class="text-gray-800">{{ key }}: </span>
                                <span>{{ value }}</span>
                            </div>
                            <div v-else>
                                <span class="text-gray-800">{{ key }}: </span>
                                <span v-if="value.length">
                              {{ value.map(id => findCatalog(key, 'assets', id)).filter(Boolean).join(", ") || 'Not set' }}
                            </span>
                                <span v-else>{{ 'Not set' }}</span>
                            </div>
                        </template>
                    </template>
                </div>
            </dd>
            <div class="mb-8">
                <table class="w-full table-auto">
                    <thead class="bg-gray-100"  >
                    <tr class="text-left">
                        <th class="py-3.5 px-4 text-left text-sm font-semibold text-gray-900">Item #</th>
                        <th class="py-3.5 px-4 text-left text-sm font-semibold text-gray-900">Description</th>
                        <th class="py-3.5 px-4 text-left text-sm font-semibold text-gray-900">Qty</th>
                        <th class="py-3.5 px-4 text-left text-sm font-semibold text-gray-900">Price </th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="(item ,key) in quote?.quote_data?.items" class="border-b border-gray-100 text-sm py-3">
                        <td class="py-3 px-5">{{key+1}}</td>
                        <td class="py-3 px-4">
                            <h3 class="font-semibold text-gray-900 ">{{ item.name }}
                                <span class="flex text-sm">
                                    <template v-for="(attr,key) in item?.inventory_item?.attributes">
                                        <p v-if="key === 0" class="mt-1 text-gray-500">{{ (attr.value) }}</p>
                                        <p v-else class="mt-1 ml-4 border-l border-gray-200 pl-4 text-gray-500"> {{ (attr.value) }}</p>
                                    </template>
                            </span>
                            </h3>
                        </td>
                        <td class="py-3 px-4">{{ item.quantity }}</td>
                        <td class="py-3 px-4 ">{{ $formatAmount(item.quantity * item.price) }}</td>
                    </tr>

                    </tbody>
                </table>
            </div>

            <div class="flex justify-end text-right">
                <div class="w-1/3 ">
                    <div class="flex justify-between py-2 text-sm font-normal text-gray-500">
                        <span class="">Subtotal</span>
                        <span>{{ $formatAmount(quote?.quote_data?.subtotal) }}</span>
                    </div>
                    <div class="flex justify-between py-2 text-sm font-normal text-gray-500">
                        <span class="">Discount</span>
                        <span>{{ $formatAmount(quote?.quote_data?.discount) }}</span>
                    </div>
                    <div class="flex justify-between py-2 text-sm font-normal text-gray-500">
                        <span class="">Tax <span class="ml-1" v-if="tax_setting === 'inclusive'">(Included)</span></span>
                        <span>{{ $formatAmount(quote?.quote_data?.tax) }}</span>
                    </div>
                    <div class="flex justify-between py-2 text-sm font-semibold text-gray-900 border-t border-gray-200">
                        <span>TOTAL</span>
                        <span>{{ $formatAmount(quote?.quote_data?.total) }}</span>
                    </div>
                    <div class="flex justify-between py-2 text-sm font-normal text-gray-500">
                        <span class="">Paid</span>
                        <span>{{ $formatAmount(quote?.quote_data?.paid || 0) }}</span>
                    </div>
                    <div class="flex justify-between py-2 text-sm font-normal text-gray-500">
                        <span class="">Balance</span>
                        <span :class="[ quote?.quote_data?.balance >=0 ? 'font-normal text-gray-500' : 'font-semibold text-red-500']">{{ $formatAmount(quote?.quote_data?.balance || 0) }}</span>
                    </div>
                </div>
            </div>
            <div class="flex-auto flex items-end justify-end mt-5">
                <img :src="quote?.signature?.content" alt="User Signature" v-if="quote?.signature?.content" class="w-44 h-44" />
            </div>

            <div class="flex items-end justify-start">
                <div class="border-t border-gray-100 w-full py-3">
                    <p class="text-left text-sm text-gray-900">If necessary, you can also add extra information on the estimate itself or by adding an attachment to the document.</p>
                </div>
            </div>
        </div>
    </div>

    <notification-component></notification-component>
    <SignatureModal :open="signatureModalOpen" @close="closeSignatureModal" @signatureCreated="signatureCreated"/>
</template>

<script setup>
import {computed, onMounted,ref} from "vue";
import { getCurrentInstance } from 'vue';
import store from "../../store/index.js";
import {useRoute} from "vue-router";
import NotificationComponent from "../notifications/NotificationComponent.vue";
import  SignatureModal  from "./SignatureModal.vue";
const route = useRoute();
const storeFaultItem = computed(() => store.state.quote.data?.workorder?.item_or_service)
const quote = computed(()=> store.state.quote.data)
const business = computed(() => store.state.quote.data.business)
const lead = computed(() => store.state.quote.data.workorder.lead.customer)
const formFields = computed(() => store.state.formCustomization.formFields)
const catalogs = computed(()=>store.state.registery.data)
const quoteId = route.params.id;
const issues = computed(() => store.state.issues.data)
const assets_dynamic_attribute = ref({});
const services = computed(() => store.state.inventory.data.filter((item) => item.type === 'service'));
const signatureModalOpen = ref(false);
onMounted( () => {
    if (quoteId) {
        store.dispatch('estimate/getQuote', quoteId).then((res) => {
            if(res.data.data.workorder && res.data.data.workorder.order_type){
                assets_dynamic_attribute.value = res.data.data.workorder.dynamic_attributes.assets
                store.dispatch('formCustomization/getFormField', {url : `/customer-forms?custom_form_name=work_order&order_type_id=${res.data.data.workorder.order_type.id}`}).then(async res => {
                   await Promise.all( [getCatalog(), getInventory()])
                })
            }
        });
    }
    store.dispatch('getApp');
})
const instance = getCurrentInstance();
const tax_setting = computed(() => store.state.app.business_setting?.tax_in_price);
const printDocument = async () => {
    try {
        await instance.appContext.config.globalProperties.$htmlToPaper('printable');
    } catch (error) {
        console.error("Print failed:", error);
    }
};

const approveOrReject = (status) => {
    let payload = {
        'id' : quote.value.id,
        'status':  status,
        'signature' : quote.value.signature
    }
    store.dispatch('estimate/approveOrReject', payload).then( (res) => {
        // quote.value = res.data.data;
        store.dispatch('notification/showSuccessNotification', { message: `Quote ${ status === 'estimate - approved' ? 'Approved' : 'Rejected' }` }, { root: true });
    }).catch(error => {
        console.error(error);
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
}
const  is_visible_true = (field, type)=>{
    if (formFields.value){
        return  !!formFields.value?.dynamic_attributes?.[type]?.find((item) => item.label === field)?.visible;
    }
    return true
}
function getInventory(){
    const ServiceInputExist = formFields.value?.dynamic_attributes?.assets.find((item)=>  item.type === 'service_detail');
    if(ServiceInputExist && store.state.inventory.data.length === 0){
        store.dispatch('inventory/searchInventoryPage')
    }
}
function getCatalog(){
    store.dispatch('registery/getRegistery', '/registories?registry_type=custom&withoutchildren=true').then((res)=>{}).catch((err)=>{
        store.dispatch('notification/showErrorNotification', { message: 'Something Went Wrong' }, { root: true });
    })
}
const findCatalog = (fieldLabel, type, id) => {
    if (!catalogs.value.length) return null;
    const catalogId = formFields.value?.dynamic_attributes?.[type]?.find(item => item.label === fieldLabel)?.catalog_id;
    if (!catalogId) return null;
    const catalog = catalogs.value.find(item => item.id === catalogId);
    return catalog?.children?.find(item => item.id === id)?.name || null;
};

function signatureCreated(signature){
    store.state.quote.data.signature = signature;
    approveOrReject('estimate - approved')
}

const closeSignatureModal = () => {
    signatureModalOpen.value = false;
}
const openSignatureModal = () => {
    signatureModalOpen.value = true;
}
</script>


