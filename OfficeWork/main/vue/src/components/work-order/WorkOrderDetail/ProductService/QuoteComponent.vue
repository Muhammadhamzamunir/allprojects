<template>
    <div class="flow-root border-b border-gray-200">
        <ul role="list" class=" divide-y divide-gray-200">
            <li class="flex items-center bg-gray-100">
                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 flex-auto ">Description</div>
                <div class="min-w-20 max-w-20 py-3.5 text-center text-sm font-semibold text-gray-900">Qty / Hrs</div>
                <div class="min-w-20 max-w-20py-3.5 text-center text-sm font-semibold text-gray-900">Subtotal </div>
                <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900"></div>
                <div class="px-4 py-3.5 text-left text-sm font-semibold text-gray-900"></div>
            </li>
            <li v-for="(quoteItem, key) in quote.items" :key="key" class="py-3" :style="{ pointerEvents: ((quoteItem.refund_item && quoteItem.quantity === 0) || (quoteItem?.refurbish && quoteItem?.refurbish?.status === 'refurbished')) ? 'none' : 'auto'}"
                    :class="[ ((quoteItemrefund_item && quoteItemquantity === 0) || (quoteItem?.refurbish && quoteItem?.refurbish?.status === 'refurbished'))? 'opacity-50 cursor-not-allowed' : '']">
                <QuoteItemComponent :item="quoteItem"/>
                <div  v-for="(childItem, index) in quoteItem.children" :key="index">
                    <QuoteItemComponent :item="childItem" :isChild="true"/>
                </div>
            </li>
            <div v-if="quote.items.length === 0" class="border-t border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
                <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                <p class="mt-4 font-semibold text-gray-900">No results found</p>
                <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
            </div>
        </ul>
    </div>
    <div class="flow-root">
        <div class="float-right w-1/3">
        <div class="px-6 py-2 flex justify-between">
            <span class=" text-sm font-normal text-gray-500">Subtotal</span>
            <span class="text-sm font-normal text-gray-500">{{ $formatAmount(quote.subtotal) }}</span>
        </div>
        <div class="px-6 py-2 flex justify-between">
            <div class="flex">
                <span class="text-sm font-normal text-gray-500">Discount</span>
            </div>
            <span class="text-sm font-normal text-gray-500">{{ $formatAmount(quote.discount) }}</span>
        </div>
        <div class="px-6 py-2 flex justify-between">
            <div class="flex">
                <span class="text-sm font-normal text-gray-500">Tax <span class="ml-1" v-if="tax_setting === 'inclusive'">(Included)</span></span>
            </div>
            <span class="text-sm font-normal text-gray-500">{{ $formatAmount(quote.tax) }}</span>
        </div>
        <div class="px-6 py-2 flex justify-between border-t border-gray-200">
            <span class="text-sm font-semibold text-gray-900">Total</span>
            <span class="text-sm font-semibold text-gray-900"> <span class="text-xs text-gray-400 font-normal mr-2"> Estimated Profit ({{$formatAmount(quote.profit || 0)}}) </span> {{ $formatAmount(quote.total || 0) }}</span>
        </div>
    </div>
    </div>
</template>

<script setup>
import {computed, nextTick} from "vue";
import store from "../../../../store/index.js";
import {useAutoSave} from "../../../../composables/WorkOrder/useAutoSave.js";
import {NoSymbolIcon} from "@heroicons/vue/24/outline/index.js";
import QuoteItemComponent from "./QuoteItemComponent.vue";
const quote = computed(() => store.state.quote.data);
const tax_setting = computed(() => store.state.app.business_setting?.tax_in_price);
</script>
