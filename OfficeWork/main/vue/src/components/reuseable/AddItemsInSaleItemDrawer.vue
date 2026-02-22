<template>
  <TransitionRoot as="template" :show="open">
    <Dialog class="relative z-30" @close="closeDrawer">
      <div class="fixed inset-0" />
      <div class="fixed inset-0 overflow-hidden">
        <div class="absolute inset-0 overflow-hidden">
          <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
            <TransitionChild
              as="template"
              enter="transform transition ease-in-out duration-500 sm:duration-700"
              enter-from="translate-x-full"
              enter-to="translate-x-0"
              leave="transform transition ease-in-out duration-500 sm:duration-700"
              leave-from="translate-x-0"
              leave-to="translate-x-full"
            >
              <DialogPanel class="pointer-events-auto w-screen max-w-2xl">
                <div class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl">
                  <div class="flex-1">
                    <!-- Header -->
                    <div class="bg-gray-50 px-4 py-6 sm:px-6">
                      <div class="flex items-start justify-between space-x-3">
                        <div class="space-y-1">
                          <DialogTitle
                            class="text-base font-semibold leading-6 text-gray-900"
                          >
                            Add Item
                          </DialogTitle>
                          <p class="text-sm text-gray-500">
                            Add more items in sale items
                          </p>
                        </div>
                        <div class="flex h-7 items-center">
                          <button
                            type="button"
                            class="relative text-gray-400 hover:text-gray-500"
                            @click="closeDrawer"
                          >
                            <span class="absolute -inset-2.5" />
                            <span class="sr-only">Close panel</span>
                            <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                          </button>
                        </div>
                      </div>
                    </div>

                    <div class="p-6">
                      <inventory-component @selectItem="selectItem" />

                      <div class="mt-6" >
                        <div class="">
                          <table class="w-full text-left">
                            <thead class="border-b border-gray-900/5 bg-gray-100">
                              <tr>
                                <th class="px-3 py-3.5 text-sm font-semibold text-gray-900 ">
                                  Item
                                </th>
                                <th class="px-3 py-3.5 text-sm font-semibold text-gray-900 ">
                                  Quantity
                                </th>
                                <th class="hidden px-3 py-3.5 text-sm font-semibold text-gray-900 sm:table-cell text-right">
                                  Price
                                </th>
                                <th class="px-3 py-3.5 text-sm font-semibold text-gray-900  w-8"></th>
                              </tr>
                            </thead>

                            <tbody v-if="selectedItems.length > 0">
                              <tr v-for="(item, key) in selectedItems" :key="key" class="border-b border-gray-200">
                                <td class="py-2 px-3">
                                  <div class="flex gap-x-2 items-center">
                                    <div
                                      class="flex flex-col font-semibold gap-x-2 text-sm text-gray-800"
                                    >
                                      <p>{{ item.name }}</p>
                                      <div class="flex text-sm">
                                        <template v-for="(attr, idx) in item?.inventory_item?.attributes" :key="idx">
                                          <p v-if="idx === 0" class="mt-1 text-gray-500">
                                            {{ attr.value }}
                                          </p>
                                          <p v-else class="mt-1 ml-4 border-l border-gray-200 pl-4 text-gray-500">
                                            {{ attr.value }}
                                          </p>
                                        </template>
                                      </div>
                                     </div>
                                    </div>
                                 
                                </td>

                                <td class="py-2 px-3 text-sm">
                               {{ item.quantity }}
                                  
                                </td>
                                <td class="py-2 px-3 text-sm text-right text-gray-900">
                                  {{ $formatAmount(1 * Math.abs(item.price)) }}
                                </td>
                                <td class="py-2 px-3 w-8 text-right font-medium">
                                  <button
                                    type="button"
                                    @click="removeItem(key)"
                                    class="text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                  >
                                    <span class="sr-only">Remove</span>
                                    <TrashIcon class="h-5 w-5" aria-hidden="true" />
                                  </button>
                                </td>
                              </tr>
                            </tbody>
                            <tbody v-else>
                              <tr>
                                <td colspan="4" class="border-b border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
                                  <NoSymbolIcon
                                    class="mx-auto h-6 w-6 text-gray-400"
                                    aria-hidden="true"
                                  />
                                  <p class="mt-4 font-semibold text-gray-900">
                                    No records found
                                  </p>
                                  <p class="mt-2 text-gray-500">
                                    We couldn’t find anything. Please try again.
                                  </p>
                                </td>
                              </tr>
                            </tbody>
                            <tfoot v-if="selectedItems.length > 0" class="border-t border-gray-900/5">
                              <tr>
                                <th scope="row"
                                  colspan="3"
                                  class="hidden pl-4 pr-3 pt-4 text-right text-sm font-semibold text-gray-900 sm:table-cell sm:pl-0"
                                >
                                  Total
                                </th>
                                <th
                                  scope="row"
                                  class="pl-4 pr-3 pt-4 text-left text-sm font-semibold text-gray-900 sm:hidden"
                                >
                                  Total
                                </th>
                                <td
                                  class="pl-3 pr-4 pt-4 text-right text-sm font-semibold text-gray-900 sm:pr-0"
                                >
                                  {{ $formatAmount(total) }}
                                </td>
                              </tr>
                            </tfoot>
                          </table>

                          
                        </div>
                      </div>
                    </div>
                  </div>

                  <div
                    class="flex-shrink-0 border-t border-gray-200 px-4 py-5 sm:px-6"
                  >
                    <div class="flex justify-end space-x-3">
                      <button
                        type="button"
                        class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                        @click="closeDrawer"
                      >
                        Cancel
                      </button>
                      <button
                        type="button"
                        @click="handleSave"
                        class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                      >
                        Save
                      </button>
                    </div>
                  </div>
                </div>
              </DialogPanel>
            </TransitionChild>
          </div>
        </div>
      </div>
    </Dialog>
  </TransitionRoot>
</template>

<script setup>
import { ref, watch, computed, reactive, inject} from 'vue'
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { XMarkIcon, TrashIcon , NoSymbolIcon} from '@heroicons/vue/24/outline'
import {ExclamationCircleIcon} from "@heroicons/vue/24/solid/index.js";
import VueDatePicker from "@vuepic/vue-datepicker";
import {helpers, required} from "@vuelidate/validators";
import {useVuelidate} from "@vuelidate/core";
import InventoryComponent from './InventoryComponent.vue';
import store from "../../store/index.js";
import { getTimeLine } from '../../composables/WorkOrder/useFetchTimeLine.js';
const props = defineProps(['open', 'saleItem', 'from'])
const emit = defineEmits(['close','addSaleItems']);
const total = computed(() =>
  selectedItems.value.reduce(
    (sum, item) => sum + item.quantity * Math.abs(item.price),
    0
  )
);
const selectedItems = ref([])
const closeDrawer = () => {
  selectedItems.value = [];
  emit('close');      
}

const selectItem = (inventory) => {
  const existingItem = selectedItems.value.find(item => item.id === inventory?.id);
  
  if (existingItem) {
    existingItem.quantity += 1;
  } else {
    selectedItems.value.push({
      ...inventory,
      quantity: 1,
      price: inventory?.inventory_item?.[0]?.price || 0
    });
  }
};

const handleSave = () => {
  const payload = selectedItems.value.map(item => ({
    inventory_item_id: item?.inventory_item?.[0]?.id,
    quantity: item.quantity,
    fault_item_id: store.state.workOrderDetail?.active_item_id ?? null,
    parent_id: props.saleItem?.id
  }));
    if(props.from === 'sale'){   
    store.dispatch('sale/selectItem', selectedItems.value.map(item => ({
      ...item,
      parent_id: props.saleItem?.id,
      is_child: true,
    }))).then((res)=>{ 
      closeDrawer();
    }).catch((err)=>{
      store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
    return;
   }
  store.dispatch('quote/storeChildItem', {items: payload}).then((res)=>{
    store.dispatch('workOrderDetail/updateFaultItem', res.data.data);
   closeDrawer();
    getTimeLine();
    getSummary();
  }).catch((err)=>{
    store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
  });
  
};

const removeItem = (index) => {
  selectedItems.value.splice(index, 1);
};

function getSummary(){
    if(!store.state.workOrderDetail?.data?.id ) return;
   return store.dispatch('workOrderDetail/getSummary', { url: `/workorder-summary/${store.state.workOrderDetail?.data?.id}` }).then((res) => {
        return res;
    }).catch((error)=>{
        console.log(error)
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    })
}
</script>
