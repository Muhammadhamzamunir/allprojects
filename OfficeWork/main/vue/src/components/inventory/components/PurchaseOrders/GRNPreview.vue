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
                    <button type="button" @click="approveOrReject('estimate - approved')"
                            :class="[ ['estimate - converted', 'estimate - approved', 'estimate - rejected'].includes(quote.status?.name) ? 'disabled cursor-not-allowed bg-gray-400' : 'bg-green-600 hover:bg-indigo-500', 'inline-flex items-center rounded-md px-3 py-2 text-sm font-semibold text-white shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600']">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mr-2 size-5">
                              <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        Approve
                    </button>
                </span>
                <span class="sm:mx-3">
                    <button type="button" @click="approveOrReject('estimate - rejected')"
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
            <dd v-if="storeFaultItem" class="mb-6 text-gray-500 text-sm">

                <div class="font-medium text-gray-900 inline-flex gap-1" v-for="(item,key) in storeFaultItem?.directories">
                    <span v-if="key > 0"  class="mr-1"> {{ (item.name) }}  </span>
                </div>
                <span class="ml-2 inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">{{ storeFaultItem?.taskType  }}</span>
                <br>
                <span class="text-gray-800 mt-1">Serial Number: </span>
                <span class="mt-1">
                {{ storeFaultItem?.asset?.serial_number || 'Not set' }}
            </span>
                <br/>
                <div class="mt-1"><span class="text-gray-800">Issue(s):</span>
                    <div v-if="storeFaultItem?.issues.length>0" class=" inline-flex gap-1" v-for="(issue,key) in storeFaultItem?.issues">
                        <span  class=" ml-2 inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10"> {{ (issue.name) }}  </span>
                    </div>
                    <span v-else class=""> Not set  </span>
                </div>

                <div class="mt-1">
                    <span class="text-gray-800">Accessories:</span>
                    <div v-if="storeFaultItem?.accessories.length>0"  class="font-medium text-gray-500 inline-flex gap-1" v-for="(assessory,key) in storeFaultItem?.accessories">
                        <span  class=" ml-2 inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600"> {{ (assessory.name) }}  </span>
                    </div>
                    <span v-else> Not set  </span>
                </div>
                <span v-if="Object.values(storeFaultItem?.attributes?.other?.attributes ).length>0 " class="text-gray-800 mt-1">Attributes:</span>
                <span v-if="Object.values(storeFaultItem?.attributes?.other?.attributes ).length>0">
                <span v-for="attribute in Object.values(storeFaultItem?.attributes?.other?.attributes)" class="inline-flex mt-1 ml-2 items-center  px-1  ">{{ attribute.name }} - {{ attribute.value }}</span>
            <br/>
            </span>

                <span class="text-gray-800 mt-1">Note(s): </span>
                <span class="mt-1"> {{ storeFaultItem.note || 'Not set'}}</span>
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
                            <h3 class="font-semibold text-gray-900">{{ item.name }}</h3>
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
                </div>
            </div>
            <div class="flex-auto"></div>

            <div class="flex items-end justify-start">
                <div class="border-t border-gray-100 w-full py-3">
                    <p class="text-left text-sm text-gray-900">If necessary, you can also add extra information on the estimate itself or by adding an attachment to the document.</p>
                </div>
            </div>
        </div>
    </div>

    <notification-component></notification-component>

</template>

<script setup>
import {computed, onMounted} from "vue";
import { getCurrentInstance } from 'vue';
import store from "../../../../store/index.js";
import {useRoute} from "vue-router";
const route = useRoute();
const storeFaultItem = computed(() => store.state.quote.data?.workorder?.item_or_service)
const quote = computed(()=> store.state.quote.data)
const business = computed(() => store.state.quote.data.business)
const lead = computed(() => store.state.quote.data.workorder.lead.customer)
const grnId = route.params.id;
onMounted( () => {
    if (grnId) {
        store.dispatch('purchaseOrder/getGRN', grnId).then((res) => {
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
    }
    store.dispatch('estimate/approveOrReject', payload).then( (res) => {
        quote.value = res.data.data;
        store.dispatch('notification/showSuccessNotification', { message: `Quote ${ status === 'estimate - approved' ? 'Approved' : 'Rejected' }` }, { root: true });
    }).catch(error => {
        console.error(error);
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
}
</script>


