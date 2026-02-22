<template>
    <div class="bg-gray-100 p-8 min-h-screen  hidden">
        <div class="max-w-5xl mx-auto bg-white shadow-lg p-10 rounded-lg flex flex-col relative min-h-[297mm]" id="printable" v-if="workorder?.id">
            <span class="text-2xl font-bold text-gray-900">Work Order </span>
           <div class="flex gap-2 items-center">
               <span class="text-1xl font-bold text-gray-900">#{{ workorder.uid }}</span>
               <span class="text-gray-700 text-sm">
                {{ new Date(workorder?.created_at).toLocaleString('en-US', { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit', hour12: false }).replace(',', '') }} (Valid for 15 days)
              </span>
           </div>
            <div class="flex justify-between items-start mb-8 mt-4">
                <div class="text-left text-md">
                    <h3 class="font-bold text-md text-gray-900 underline">From</h3>
                    <h3 class=" text-gray-900">{{ workorder?.lead?.business?.name }}</h3>
                    <p class="text-sm text-gray-700"> {{ workorder?.lead?.business?.address }} {{ workorder?.lead?.business?.city }} {{ workorder?.lead?.business?.state }} {{  workorder?.lead?.business?.country }} {{  workorder?.lead?.business?.post_code }}</p>
                    <p class="text-sm text-gray-700">{{ workorder?.lead?.business?.email }}  </p>
                    <p class="text-sm text-gray-700">{{ workorder?.lead?.business?.phone }}  </p>
                </div>
                <div class="mb-8">
                    <h3 class="font-bold text-md text-gray-900 underline">For</h3>
                    <p>{{  workorder?.lead?.customer?.full_name }}</p>
                    <p class="text-sm text-gray-700"> {{  workorder?.lead?.customer?.address }} {{  workorder?.lead?.customer?.city }} {{  workorder?.lead?.customer?.state }} {{  workorder?.lead?.customer?.country }} {{  workorder?.lead?.customer?.post_code }}</p>
                    <p class="text-sm text-gray-700">{{  workorder?.lead?.customer?.email }}  </p>
                    <p class="text-sm text-gray-700" >{{  workorder?.lead?.customer?.phone }}</p>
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
                <span v-if="storeFaultItem && storeFaultItem?.attributes && Object.values(storeFaultItem?.attributes?.other?.attributes ).length>0 " class="text-gray-800 mt-1">Attributes:</span>
                <span v-if="storeFaultItem && storeFaultItem?.attributes && Object.values(storeFaultItem?.attributes?.other?.attributes ).length>0">
                <span v-if="storeFaultItem && storeFaultItem?.attributes " v-for="attribute in Object.values(storeFaultItem?.attributes?.other?.attributes)" class="inline-flex mt-1 ml-2 items-center  px-1  ">{{ attribute.name }} - {{ attribute.value }}</span>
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
                    <tr v-for="(item ,key) in   workorder.quote.items" class="border-b border-gray-100 text-sm py-3">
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
                        <span>{{ $formatAmount(  workorder.quote.subtotal) }}</span>
                    </div>
                    <div class="flex justify-between py-2 text-sm font-normal text-gray-500">
                        <span class="">Tax rate</span>
                        <span>{{   workorder.quote.tax }}</span>
                    </div>
                    <div class="flex justify-between py-2 text-sm font-normal text-gray-500">
                        <span class="">Discount</span>
                        <span>{{ $formatAmount(  workorder.quote.discount) }}</span>
                    </div>
                    <div class="flex justify-between py-2 text-sm font-semibold text-gray-900 border-t border-gray-200">
                        <span>TOTAL</span>
                        <span>{{ $formatAmount(  workorder.quote.total) }}</span>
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
</template>

<script setup>
import {computed, watch} from "vue";
import { getCurrentInstance } from 'vue';
import store from "../../store/index.js";
import {useRoute} from "vue-router";
const route = useRoute();
const storeFaultItem = computed(() => store.state.workorder.data?.item_or_service)
const workorder = computed(()=> store.state.workorder.data)
const instance = getCurrentInstance();
const props= defineProps(['print'])
const emit = defineEmits(['close'])

watch(()=>props.print,(newVal, oldVal)=>{
    if(newVal) printDocument()
})
const printDocument = async () => {
    try {
        await instance.appContext.config.globalProperties.$htmlToPaper('printable').then(()=>{
            emit('close')
        });
    } catch (error) {
        console.error("Print failed:", error);
        emit('close')
    }
};
</script>


