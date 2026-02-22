<template>
    <div>
        <div class="lg:w-1/4 pr-4 w-full">
            <label for="attribute" class="block text-sm font-medium leading-6 text-gray-900">Attribute</label>
            <div>
                <div class="mt-2 flex rounded-md shadow-sm">
                    <div class="relative flex flex-grow items-stretch focus-within:z-10">
                        <input type="text" name="new-item" v-model="initiaStates.attributeName"
                            class="block w-full rounded-none rounded-l-md border-0 py-1.5 pl-4 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                            placeholder="i.e Color" />
                    </div>
                    <button type="button" @click="handleAddAttribute"
                        class="relative -ml-px inline-flex items-center gap-x-1.5 rounded-r-md px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                        <PlusIcon class="-ml-0.5 h-5 w-5 text-gray-400" aria-hidden="true" />
                        Add
                    </button>
                </div>
            </div>
        </div>
        <div v-for="(attribute, key) in props.model.matrix_attributes" class="mx-auto rounded-lg bg-gray-50 max-w-8xl mt-1 px-2 py-2 sm:flex sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <div class="sm:flex sm:items-center">
                <h3 class="text-sm font-medium text-gray-500 mr-2">
                    {{ (attribute.name) }}:
                    <span class="sr-only">, active</span>
                </h3>
                <div class="flex rounded-md shadow-sm">
                    <div class="relative flex flex-grow items-stretch focus-within:z-10">
                        <input type="text" name="new-item"
                               :ref="setInputRef('input' + key)"
                               class="block w-full rounded-none rounded-l-md border-0 py-1.5 pl-4 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                               placeholder="Values" />
                    </div>
                    <button type="button"  @click="handleAddAttributeValue(attribute, 'input' + key)"
                            class="relative -ml-px inline-flex items-center gap-x-1.5 rounded-r-md px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                        <PlusIcon class="-ml-0.5 h-5 w-5 text-gray-400" aria-hidden="true" />
                        Add
                    </button>
                </div>
                <div aria-hidden="true" class="hidden h-5 w-px bg-gray-300 sm:ml-4 sm:block" />

                <div class="mt-2 sm:ml-4 sm:mt-0">
                    <div class="-m-1 flex flex-wrap items-center">
                      <span v-for="attrValue in attribute.value" :key="attrValue" class="m-1 inline-flex items-center rounded-full border border-gray-200 bg-white py-1.5 pl-3 pr-2 text-sm font-medium text-gray-900">
                        <span>{{ attrValue }}</span>
                        <button type="button" @click="removeAttributeValue(attribute, attrValue)" class="ml-1 inline-flex h-4 w-4 flex-shrink-0 rounded-full p-1 text-gray-400 hover:bg-gray-200 hover:text-gray-500">
                          <span class="sr-only">Remove filter for {{ attrValue }}</span>
                          <svg class="h-2 w-2" stroke="currentColor" fill="none" viewBox="0 0 8 8">
                            <path stroke-linecap="round" stroke-width="1.5" d="M1 1l6 6m0-6L1 7" />
                          </svg>
                        </button>
                      </span>
                    </div>
                </div>
            </div>
            <button type="button"  @click="removeAttribute(attribute)" class="text-sm relative font-semibold leading-6 text-indigo-600 hover:text-indigo-500"> Remove</button>
        </div>

        <div class="mt-6 overflow-x-auto">
            <div class="mx-auto ">
                <div class="mx-auto max-w-full">
                    <table class="w-full min-w-max text-left">
                        <thead>
                        <tr class="border-t border-gray-100 bg-gray-100">
                            <th scope="col" class="text-left px-3 text-sm font-semibold text-gray-900">
                                #
                            </th>
                            <th scope="col" class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                Title
                            </th>
                            <th v-for="attribute in model.matrix_attributes" :id="attribute.name" scope="col"
                                class="py-3.5 px-3 w-64 text-left text-sm font-semibold text-gray-900">
                                {{ ( attribute.name ) }}
                            </th>
                            <th scope="col" class="py-3.5 px-3  text-left text-sm font-semibold text-gray-900">
                                IDs
                            </th>
                            <th scope="col" class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                Retail Price
                            </th>
                            <th scope="col" class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                Unit Cost
                            </th>
                            <th scope="col" class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                Quantity
                            </th>
                            <th scope="col" class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                Image
                            </th>
                            <th scope="col" class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">

                            </th>
                        </tr>

                        </thead>
                        <tbody>
                        <tr v-for="(item, index) in inventory_items" class="border-t border-gray-100" :key="item.id || index">
                            <td>
                                <span class="text-sm px-3 font-medium leading-6 text-gray-600">
                                    {{ index + 1 }}
                                </span>
                            </td>
                            <td>
                                <div class="text-sm px-3 font-medium leading-6 text-gray-900">
                                    {{ model.name ?? '--' }}
                                    <div class="flex">
                                        <span v-for="attr in item.attributes" class="flex truncate text-sm text-gray-500">
                                            <span class="mr-1 text-gray-400" aria-hidden="true">&middot;</span>
                                            {{ ' ' }}
                                            <span class="mr-1">{{ (attr?.value) }}</span>
                                            {{ ' ' }}
                                        </span>
                                    </div>

                                </div>
                            </td>
                            <td v-for="attribute in model.matrix_attributes" :id="attribute.name" class="w-64">
                                <div class="px-3 ">
                                    <div>
                                        <select id="location" name="location" class="mt-2 block w-full rounded-md border-0 py-1 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                            <option v-for="value in attribute.value" :selected="selectedItemAttribute({ name: attribute.name, value: value}, item.attributes)">{{ value }}</option>
                                        </select>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="flex text-sm px-2">
                                    <div class="font-semibold text-gray-600 text-right">
                                        <div>UPC:</div>
                                        <div>SKU:</div>
                                        <div>Manu. SKU:</div>
                                        <div>EAN:</div>
                                    </div>
                                    <div class="ml-2">
                                        <div :class="[!item.upc?'text-gray-400':'']">{{ item.upc ?? '(not set)' }}</div>
                                        <div :class="[!item.sku?'text-gray-400':'']">{{ item.sku ?? '(not set)' }}</div>
                                        <div :class="[!item.manufacturer_sku?'text-gray-400':'']">{{ item.manufacturer_sku ?? '(not set)' }}</div>
                                        <div :class="[!item.ean?'text-gray-400':'']">{{ item.ean ?? '(not set)' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3">
                                {{ $formatAmount(getCurrentBranchInventory(item)?.branch_inventory?.pricing_groups?.find((i)=> i.default)?.price ?? 0) }}
                            </td>
                            <td class="px-3">
                                {{ $formatAmount(item.cost) }}
                            </td>
                            <td class="px-4">
                                {{ item?.branch_inventory?.in_stock_quantity ?? 0 }}
                            </td>
                            <td class="px-3">
                                <img :src="item.image?.content ?? placeholderInventoryLogo" alt="Image" class="h-16 w-16 flex-none rounded-lg ring-1 p-1 shadow ring-gray-50  object-contain"
                                     :class="[item.image?.content?'p-0 object-cover':'']"
                                />
                            </td>
                            <td class="py-5 px-3 text-right">
                                <div class="flex justify-end gap-x-2">
                                    <span @click="openInventoryDetailDrawer(item)" class="cursor-pointer text-sm font-medium leading-6 text-indigo-600 hover:text-indigo-500">
                                        Update</span>
<!--                                    <span @click="openInventoryDetailDrawer(item)" class="cursor-pointer text-sm font-medium leading-6 text-indigo-600 hover:text-indigo-500">-->
<!--                                        Delete</span>-->
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>


<script setup>
import { PlusIcon } from '@heroicons/vue/20/solid'
const placeholderInventoryLogo = new URL('../../../../assets/businessLogo.jpg', import.meta.url).href;
import {computed, ref, watch} from 'vue';
import store from "../../../../store/index.js";
const statuses = {
    Paid: 'text-green-700 bg-green-50 ring-green-600/20',
    Withdraw: 'text-gray-600 bg-gray-50 ring-gray-500/10',
    Overdue: 'text-red-700 bg-red-50 ring-red-600/10',
}
const current_branch = computed( () => store.state.app.current_branch)

const inputRefs = ref({});

const emit = defineEmits(['openInventoryDetailDrawer', 'addInventoryItem']);
function initiaValues() {
    return {
        attributeName: null
    }
}
const initiaStates = ref(initiaValues);
const props = defineProps(['model']);

const inventory_items = ref(props.model.inventory_item);


watch(() => props.model.inventory_item, (newVal) => {
    inventory_items.value = newVal;
}, { deep: true });

const handleAddAttribute = () => {
    if (initiaStates.value.attributeName.trim() !== '') {

        props.model.matrix_attributes = [...props.model.matrix_attributes, {
            name: initiaStates.value.attributeName.trim(),
            value: []
        }];

        initiaStates.value.attributeName = null;
    }
};

function setInputRef(key) {
    return el => {
        if (el) {
            inputRefs.value[key] = el;
        }
    };
}

const handleAddAttributeValue = (attribute, key) => {
    const inputValue = inputRefs.value[key].value;
     attribute.value.push(inputValue);
    inputRefs.value[key].value = '';
}

function openInventoryDetailDrawer(item){
    emit('openInventoryDetailDrawer', item)
}

const removeAttribute = (attribute) => {
    let index = props.model.matrix_attributes.findIndex(attr => attr.name === attribute.name);
    props.model.matrix_attributes.splice(index, 1);
    // props.model.inventory_item.map( function (item){
    //     let index = item.attributes.findIndex(attr => attr.name = attribute.name);
    //     item.attributes.splice(index, 1);
    // });
}
const removeAttributeValue = (attribute, value) => {
    props.model.matrix_attributes.map(function (attr){
        if(attr.name === attribute.name){
          let index =  attr.value.findIndex( val => val === value);
            if (index !== -1) {
                attr.value.splice(index, 1);
            }
        }
        return attr;
    });

    props.model.inventory_item.map( function (item){
        item.attributes.map(function (attr){
            if(attr.name === attribute.name){
                if( attribute.value.length > 0){
                    attr.value = attribute.value[0];
                }else{
                    attr.value = null;
                }
            }
            return attr;
        });
    });
}

const selectedItemAttribute = (attribute, item_attributes) => {
    if (Array.isArray(item_attributes)) {
        return item_attributes.some(attr => {
            if(!attr) return false;
            return attr.name === attribute.name && attr.value === attribute.value;
        });
    } else if (typeof item_attributes === 'object' && item_attributes !== null) {
        return attribute.name === item_attributes.name && attribute.value === item_attributes.value;

    }
    return false;
}

function getCurrentBranchInventory(item){
    return item;
}

</script>
