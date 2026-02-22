<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-40" @close="close">
            <div class="fixed inset-0" />

            <div class="fixed inset-0 overflow-y-scroll">
                <div class="absolute inset-0 overflow-y-scroll">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                        <TransitionChild as="template" enter="transform transition ease-in-out duration-500 sm:duration-700" enter-from="translate-x-full" enter-to="translate-x-0" leave="transform transition ease-in-out duration-500 sm:duration-700" leave-from="translate-x-0" leave-to="translate-x-full">
                            <DialogPanel class="pointer-events-auto w-screen max-w-2xl">
                                <div class="flex h-full flex-col overflow-hidden bg-white shadow-xl">
                                    <div class="flex-1 flex flex-col">
                                        <!-- Header -->
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle class="text-base font-semibold leading-6 text-gray-900">Refurbish</DialogTitle>
                                                    <p class="text-sm text-gray-500">Choose an item to refurbish.</p>
                                                </div>
                                                <div class="flex h-7 items-center">
                                                    <button type="button" class="relative text-gray-400 hover:text-gray-500" @click="close">
                                                        <span class="absolute -inset-2.5" />
                                                        <span class="sr-only">Close panel</span>
                                                        <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="space-y-6 flex-1 sm:space-y-0  sm:divide-gray-200 sm:py-0">
                                            <div class="space-y-2 px-4 sm:grid sm:gap-4 sm:space-y-0 sm:px-6 sm:py-2">
                                                <table class="w-full text-left">
                                                    <thead class="border-b border-gray-900/5 bg-gray-100">
                                                        <tr>
                                                        <th class="px-3 py-3.5 text-sm font-semibold text-gray-900  max-w-8"></th>
                                                        <th class="px-3 py-3.5 text-sm font-semibold text-gray-900 ">Item</th>
                                                        <th class="px-3 py-3.5 text-sm font-semibold text-gray-900 ">Quantity</th>
                                                        <th class="hidden px-3 py-3.5 text-sm font-semibold text-gray-900 sm:table-cell text-right">Cost</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody v-if="itemData">
                                                        <tr  class="border-b border-gray-200">
                                                      <td class="py-2 px-3  w-8">
                                                        <input
                                                        :id="itemData.id"
                                                        name="refurbish_item"
                                                        type="radio"
                                                        v-model="selectedItem"
                                                        :value="itemData"
                                                        class="size-4 rounded-full border-gray-300 text-indigo-600 focus:ring-indigo-600"
                                                        />
                                                    </td>

                                                        
                                                        <td class="py-2">
                                                            <div class="flex gap-x-2 items-center">
                                                            <div class="flex-auto">
                                                        
                                                                <div v-if="selectedItem?.id === itemData.id">
                                                                <div class="w-44 sm:w-64">
                                                                    <div class="relative rounded-md shadow-sm">
                                                                    <input
                                                                        type="text"
                                                                        :id="`item-${itemData.id}`"
                                                                        v-model="itemData.name"
                                                                        placeholder="Enter item name"
                                                                        class="block w-full rounded-md border-0 py-1.5 pl-3 text-gray-900 ring-1 ring-inset ring-gray-300 
                                                                            placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 
                                                                            sm:text-sm sm:leading-6"
                                                                    />
                                                                    </div>
                                                                </div>
                                                                </div>

                                                               
                                                                <div v-else class="flex flex-col font-medium gap-x-2 text-sm text-gray-800">
                                                                    <p>{{ itemData.name }}</p>
                                                                    <div class="flex text-sm">
                                                                        <template v-for="(attr,key) in item?.inventory_item?.attributes">
                                                                            <p v-if="key === 0" class="mt-1 text-gray-500">{{ attr.value }}</p>
                                                                            <p v-else class="mt-1 ml-4 border-l border-gray-200 pl-4 text-gray-500"> {{ attr.value }}</p>
                                                                        </template>
                                                                    </div>
                                                    
                                                                </div>
                                                            </div>
                                                            </div>
                                                        </td>
                                                        <td class="py-2 px-3 text-sm">
                                                            {{ itemData.quantity }}
                                                        </td>
                                                        <td class="py-2 px-3 text-sm text-right text-gray-900">
                                                            {{ $formatAmount(itemData.quantity * Math.abs(itemData.cost))}}
                                                        </td>
                                                       
                                                        </tr>
                                                    <tr v-for="(item, key) in itemData.children" :key="key" class="border-b border-gray-200">
                                                      <td class="py-2 px-3  w-8"></td>

                                                        
                                                        <td class="py-2 pl-8"> <!-- Indent child items -->
                                                            <div class="flex gap-x-2 items-center">
                                                            <div class="flex-auto">
                                                                <div class="flex flex-col font-medium gap-x-2 text-sm text-gray-800">
                                                                    <p>{{ item.name }}</p>
                                                                    <div class="flex text-sm">
                                                                        <template v-for="(attr,key) in item?.inventory_item?.attributes">
                                                                            <p v-if="key === 0" class="mt-1 text-gray-500">{{ attr.value }}</p>
                                                                            <p v-else class="mt-1 ml-4 border-l border-gray-200 pl-4 text-gray-500"> {{ attr.value }}</p>
                                                                        </template>
                                                                    </div>
                                                    
                                                                </div>
                                                            </div>
                                                            </div>
                                                        </td>
                                                        <td class="py-2 px-3 text-sm">
                                                            {{ item.quantity }}
                                                        </td>
                                                        <td class="py-2 px-3 text-sm text-right text-gray-900">
                                                            {{ $formatAmount(item.quantity * Math.abs(item.cost))}}
                                                        </td>
                                                    
                                                        </tr>
                                                    </tbody>
                                                    <tfoot v-if="itemData" class="border-t border-gray-900/5">
                                                    <tr>
                                                        
                                                        <th scope="row" colspan="3" class="hidden pl-4 pr-3 pt-4 text-right text-sm font-semibold text-gray-900 sm:table-cell sm:pl-0">Total</th>
                                                        <th scope="row" class="pl-4 pr-3 pt-4 text-left text-sm font-semibold text-gray-900 sm:hidden">Total</th>
                                                        <td class="pl-3 pr-4 pt-4 text-right text-sm font-semibold text-gray-900 sm:pr-0">{{ $formatAmount(parseFloat(total || 0) || 0) }}</td>
                                                    </tr>
                                                    </tfoot>
                                                </table>
                                                <div v-if="!itemData" class="border-b border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
                                                        <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                                                        <p class="mt-4 font-semibold text-gray-900">No records found</p>
                                                        <p class="mt-2 text-gray-500">We couldn’t find anything. Please try again.</p>
                                                    </div>
                                            </div>
                                        </div>
                                        <div class="flex-shrink-0 border-t border-gray-200 px-4 py-5 sm:px-6">
                                            <div class="flex justify-end space-x-3">
                                                <button type="button"
                                                        class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                        @click="close">Cancel</button>
                                                <button type="submit" @click="saveRefurbish()"
                                                        class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
                                            </div>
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
import {
    Dialog,
    DialogPanel,
    DialogTitle,
    TransitionChild,
    TransitionRoot
} from '@headlessui/vue'
import { XMarkIcon, NoSymbolIcon, TrashIcon , WrenchIcon} from '@heroicons/vue/24/outline'

import { computed, ref, watch } from "vue";
import store from "../../../../store/index.js";
import refurbish from '../../../../store/modules/refurbish.js';
const props = defineProps(['open', 'refurbishItem']);
const emit = defineEmits(['close']);
const selectedItem = ref(null);
const itemData = ref({});
watch(() => props.refurbishItem, (newData) => {
  if (newData) {
    const updatedData = {
      ...newData,
      price: Math.abs(newData.price),
      cost: Math.abs(newData.cost),
      quantity: Math.abs(newData.quantity)
    };

    itemData.value = updatedData;
    selectedItem.value = updatedData;
  }
}, { immediate: true });


function close() {
    emit('close');
    itemData.value = {};
}
function saveRefurbish(){
    const payload = {
        id: selectedItem.value?.refurbish?.id,
        name: itemData.value.name || selectedItem.value?.name,
        inventory_cost: total.value || 0,
        quote_item_id: selectedItem.value?.id,
        cost : total.value - Math.abs(selectedItem.value?.cost || 0),
        inventory_item_id : selectedItem.value?.inventory_item?.id
    }
    store.dispatch('refurbish/store',payload).then(()=>{
        store.dispatch('notification/showSuccessNotification', { message: 'Refurbish added successfully' }, { root: true });
        const quote_id = store.state.quote.data?.id;
        store.dispatch('quote/getQuote', {id: quote_id})
        close()
    }).catch(err=>{
        console.error(err);
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    })
}
const total = computed(() => {
    if (!itemData.value || !itemData.value.quantity || !itemData.value.cost) return 0;
    let sum = itemData.value.quantity * Math.abs(itemData.value.cost);
    if (Array.isArray(itemData.value.children)) {
        sum += itemData.value.children.reduce((acc, child) => {
            return acc + (child.quantity * Math.abs(child.cost));
        }, 0);
    }
    return sum;
});


</script>
