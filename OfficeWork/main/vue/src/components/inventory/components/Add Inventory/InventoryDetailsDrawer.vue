<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-50" @close="closeDrawer">
            <div class="fixed inset-0" />

            <div class="fixed inset-0 overflow-hidden">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                        <TransitionChild as="template"
                            enter="transform transition ease-in-out duration-500 sm:duration-700"
                            enter-from="translate-x-full" enter-to="translate-x-0"
                            leave="transform transition ease-in-out duration-500 sm:duration-700"
                            leave-from="translate-x-0" leave-to="translate-x-full">
                            <DialogPanel class="pointer-events-auto w-screen max-w-2xl">
                                <form @submit.prevent="handleSubmit"
                                    class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl">
                                    <div class="flex-1">
                                        <!-- Header -->
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle
                                                        class="text-base font-semibold leading-6 text-gray-900">Single
                                                        item
                                                    </DialogTitle>
                                                    <p class="text-sm text-gray-500">Get started by filling in the
                                                        information below to create your new project.</p>
                                                </div>
                                                <div class="flex h-7 items-center">
                                                    <button type="button"
                                                        class="relative text-gray-400 hover:text-gray-500"
                                                        @click="closeDrawer">
                                                        <span class="absolute -inset-2.5" />
                                                        <span class="sr-only">Close panel</span>
                                                        <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                                    </button>
                                                </div>
                                            </div>
                                        </div>


                                        <div
                                            class="grid grid-cols-1 gap-x-6 gap-y-8 sm:max-w-full px-6 py-6 sm:grid-cols-6  ">

                                            <div v-if="model.inventory_type === 'matrix'"
                                                class="col-span-full flex items-center gap-x-8">
                                                <img :src="selectedItem.image?.content ?? placeholderInventoryLogo"
                                                    alt="Image"
                                                    class="h-24 w-24 flex-none rounded-lg ring-1 p-1 shadow ring-gray-50  object-contain"
                                                    :class="[selectedItem.image?.content ? 'p-0 object-cover' : '']" />
                                                <div class="">
                                                    <button @click="handleChangeLogoClick" type="button"
                                                        class="rounded-md bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-200">{{
                                                        selectedItem.image ? 'Change Image' : 'Add Image' }}</button>
                                                    <p v-if="selectedItem.image"
                                                        class="mt-2 text-xs leading-5 text-gray-500 flex flex-wrap max-w-64">
                                                        {{ selectedItem.image.name }} {{ selectedItem.image.size }}
                                                        <span @click="removeInventoryImage"
                                                            class="ml-2 cursor-pointer text-sm font-medium leading-6 text-indigo-600 hover:text-indigo-500">
                                                            Remove</span>
                                                    </p>
                                                    <p v-else class="mt-2 text-xs leading-5 text-gray-500">JPG, GIF, PNG
                                                        or WebP. Max 1MB.</p>
                                                    <template v-if="inventoryImageError.length > 0">
                                                        <p v-for="error in inventoryImageError" :key="error"
                                                            class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                    </template>
                                                    <input type="file" ref="inventoryImage" class="hidden"
                                                        @change="handleFileChange"
                                                        accept="image/png, image/jpeg, image/gif, image/webp" />
                                                </div>

                                            </div>
                                            <div class="sm:col-span-3">
                                                <ValidatedInput type="text" name="upc" label="UPC"
                                                    v-model="selectedItem.upc"
                                                    :validation-errors="validation_errors?.upc" />
                                            </div>
                                            <div class="sm:col-span-3">
                                                <ValidatedInput type="text" name="ean" label="EAN"
                                                    v-model="selectedItem.ean"
                                                    :validation-errors="validation_errors?.ean" />
                                            </div>
                                            <div class="sm:col-span-3">
                                                <ValidatedInput type="text" name="sku" label="Custom SKU"
                                                    v-model="selectedItem.sku"
                                                    :validation-errors="validation_errors?.sku" />
                                            </div>
                                            <div class="sm:col-span-3">
                                                <ValidatedInput type="text" name="manufacturer_sku"
                                                    label="Manufacturer SKU" v-model="selectedItem.manufacturer_sku"
                                                    :validation-errors="validation_errors?.manufacturer_sku" />
                                            </div>
                                            <div class="sm:col-span-full">
                                                <h2 class="text-base font-semibold leading-7 text-gray-900 ">Cost</h2>
                                                <div class="my-2">
                                                    <div class="-mx-4 mt-2 border-b   border-gray-200 sm:mx-0 ">
                                                        <table class="min-w-full ">
                                                            <thead>
                                                                <tr class="bg-gray-100">
                                                                    <th scope="col"
                                                                        class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">
                                                                        Unit Cost</th>
                                                                    <th scope="col"
                                                                        class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">
                                                                        Average Cost</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="divide-y divide-gray-200">
                                                                <tr>
                                                                    <td
                                                                        class="hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell">
                                                                        <input type="number" name="cost"
                                                                            @input="handleCostInput($event)"
                                                                            v-model="selectedItem.cost" step="0.01"
                                                                            min="0.0" value="0.0"
                                                                            autocomplete="given-name"
                                                                            class="block rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                                    </td>
                                                                    <td
                                                                        class="hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell">
                                                                        {{
                                                                        $formatAmount(selectedItem.avg_cost) }}</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <h2 class="text-base font-semibold leading-7 text-gray-900 mt-8">Pricing
                                                </h2>
                                                <div class="my-2">
                                                    <div class="-mx-4 mt-2 border-b   border-gray-200 sm:mx-0 ">
                                                        <table class="min-w-full ">
                                                            <thead>
                                                                <tr class="bg-gray-100">
                                                                    <th scope="col"
                                                                        class="py-3.5 px-3 text-left text-sm font-semibold whitespace-nowrap text-gray-900 ">
                                                                        Pricing
                                                                        Group</th>
                                                                    <th scope="col"
                                                                        class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">
                                                                        Retail Price</th>
                                                                    <th scope="col"
                                                                        class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">
                                                                        %Markup</th>
                                                                    <th scope="col"
                                                                        class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">
                                                                        %Margin</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="divide-y divide-gray-200">
                                                                <tr v-if="selectedItem?.branch_inventory?.pricing_groups?.length > 0"
                                                                    v-for="(group, key) in selectedItem?.branch_inventory?.pricing_groups"
                                                                    :key="key">
                                                                    <td
                                                                        :class="[key === 0 ? '' : '', 'relative py-4 px-3 text-sm sm:pl-3']">
                                                                        <p>{{(pricingGroups.find((item) => item.id ===
                                                                            group.pricing_group_id)?.name)}}</p>
                                                                    </td>
                                                                    <td
                                                                        :class="[key === 0 ? '' : 'border-t border-gray-200', 'hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                                        <!--                                                                    <input :disabled="selectedItem.cost <= 0 || (typeof getBranchInventory(key).pricing_group_id === 'string' && selectedItem.cost > 0) " :class="[selectedItem.cost <= 0 ||  (typeof getBranchInventory(key).pricing_group_id === 'string' && selectedItem.cost > 0)   ? 'bg-gray-200' : '']" type="number" name="price"  @input="updateRetailPrice(key)"   v-model="getBranchInventory(key).price" step="0.01" min="0.0"  value="0.0" autocomplete="given-name" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />-->
                                                                        <div class="text-gray-500 px-3"> {{ group.price
                                                                            || 0.0 }}</div>
                                                                        <p v-if="price_null_at && key === price_null_at && getBranchInventory(key).price === ''"
                                                                            class="text-red-600"> Price is required</p>
                                                                    </td>
                                                                    <td
                                                                        :class="[key === 0 ? '' : 'border-t border-gray-200', 'hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                                        <!--                                                                    <input :disabled="selectedItem.cost <= 0 || (typeof getBranchInventory(key).pricing_group_id === 'string' && selectedItem.cost > 0) " :class="[selectedItem.cost <= 0  || (typeof getBranchInventory(key).pricing_group_id === 'string' && selectedItem.cost > 0)  ? 'bg-gray-200' : '']"  type="number" name="markup"  @input="updateMarkup(key)"  v-model="getBranchInventory(key).markup" step="0.01" min="0.0" value="0.0" autocomplete="given-name" class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />-->
                                                                        <div class="text-gray-500 px-3"> {{ group.markup
                                                                            || 0.0 }}</div>
                                                                        <p v-if="price_null_at && key === price_null_at && getBranchInventory(key).markup === ''"
                                                                            class="text-red-600"> Markup is required</p>
                                                                    </td>
                                                                    <td
                                                                        :class="[key === 0 ? '' : 'border-t border-gray-200', 'hidden px-8 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                                        <div class="text-gray-500 px-3"> {{ group.margin
                                                                            || 0.0 }}</div>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="sm:col-span-full">
                                                <h2 class="text-base font-semibold leading-7 text-gray-900">Quantity
                                                </h2>
                                                <div class="mt-2">
                                                    <div class="-mx-4 mt-2 sm:mx-0 ">
                                                        <table class="min-w-full ">
                                                            <thead>
                                                                <tr class="bg-gray-100">
                                                                    <th scope="col"
                                                                        class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">
                                                                        Reorder Point</th>
                                                                    <th scope="col"
                                                                        class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">
                                                                        Min
                                                                        Level</th>
                                                                    <th scope="col"
                                                                        class="hidden px-3 py-3.5 text-left text-sm font-semibold text-gray-900 lg:table-cell">
                                                                        In
                                                                        Stock</th>
                                                                    <th scope="col"
                                                                        class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                                                        Need</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="divide-y divide-gray-200">
                                                                <tr v-if="[current_branch].length > 0"
                                                                    v-for="(branch, key) in [current_branch]"
                                                                    :key="key">
                                                                    <td
                                                                        :class="[key === 0 ? '' : 'border-t border-gray-200', 'hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                                        <input type="number" name="point"
                                                                            v-model="getBranchInventory(key).point"
                                                                            min="0" autocomplete="given-name"
                                                                            class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                                    </td>
                                                                    <td
                                                                        :class="[key === 0 ? '' : 'border-t border-gray-200', 'hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                                        <input type="number" name="level"
                                                                            v-model="getBranchInventory(key).level"
                                                                            min="0" autocomplete="given-name"
                                                                            class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                                    </td>
                                                                    <td
                                                                        :class="[key === 0 ? '' : 'border-t border-gray-200', 'hidden px-3 py-3.5 text-sm text-gray-500 lg:table-cell']">
                                                                        <input type="number" name="in_stock_quantity"
                                                                            v-model="getBranchInventory(key).in_stock_quantity"
                                                                            autocomplete="given-name"
                                                                            class="block w-full rounded-md border-0 py-1 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                                    </td>
                                                                    <td
                                                                        :class="[key === 0 ? '' : 'border-t border-gray-200', 'px-6 py-3.5 text-sm text-gray-500']">
                                                                        <div>{{ getBranchInventory(key).level -
                                                                            getBranchInventory(key).in_stock_quantity <
                                                                                0 ? 0 : getBranchInventory(key).level -
                                                                                getBranchInventory(key).in_stock_quantity
                                                                                }}</div>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="sm:col-span-full" v-if="model.serialized">
                                                <MultiSelectTagInput title="Serial Numbers" :data="[]"
                                                    :activeItemsList="serialNumbersList"
                                                    @selectedItems="handleSerialNumbersUpdate"
                                                    @removeItem="handleSerialNumbersUpdate" />
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Action buttons -->
                                    <div class="flex-shrink-0 border-t border-gray-200 px-4 py-5 sm:px-6">
                                        <div class="flex justify-end space-x-3">
                                            <button type="button"
                                                class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                @click="closeDrawer">Cancel</button>
                                            <button type="submit"
                                                class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </DialogPanel>
                        </TransitionChild>
                    </div>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

<script setup>
import { ref, watch, computed, reactive } from 'vue'
import { useRoute } from 'vue-router'
const props = defineProps(['open', 'selectedItem', 'model', 'getBranchInventory', 'validation_errors'])
const emit = defineEmits(['close', 'setInventoryItem']);
const placeholderInventoryLogo = new URL('../../../../assets/businessLogo.jpg', import.meta.url).href;
import ValidatedInput from '../../../reuseable/form/inputs/ValidatedInput.vue'
import MultiSelectTagInput from '../../../reuseable/MultiSelectTagInput.vue'
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import store from "../../../../store/index.js";
const route = useRoute();
const closeDrawer = () => {
    emit('close');
    // props.selectedItem = initialStates();
}
const pricingGroups = computed((() => store.state.pricingGroup.data))
const branches = computed(() => store.state.app.business_branches)
const current_branch = computed(() => store.state.app.current_branch)

watch(() => props.open, (newVal) => {
    if (newVal) {
        store.dispatch('pricingGroup/getPricingGroups', { url: `/pricing-groups` }).then(() => {
            const defaultGroup = pricingGroups.value.find(g => g.default);
            // if (!props.model.id && defaultGroup) {
            //     props.selectedItem.branch_inventory = props.selectedItem.branch_inventory.map(item => {
            //         return {
            //             ...item,
            //             pricing_group_id: defaultGroup.id
            //         };
            //     });
            //     props.selectedItem.branch_inventory.forEach((_, index) => {
            //         handlePricingGroupChange(index);
            //     });
            // }
        }).catch(() => {
            store.dispatch('notification/showErrorNotification', { message: 'Error fetching pricing groups' }, { root: true });
        });
    }
});

function initialStates() {
    return {
        id: null,
        upc: null,
        ean: null,
        sku: null,
        manufacturer_sku: null,
        cost: 0.00,
        avg_cost: 0.00,
        attributes: [],
        branch_inventory: branchInventory
    }
}

let branchInventory = reactive([]);

watch(pricingGroups, (newPricings) => {
    const item = props.selectedItem?.branch_inventory;
    if (!item) return;

    const existingGroups = item.pricing_groups || [];
    const existingMap = Object.fromEntries(
        existingGroups.map(pg => [pg.pricing_group_id, pg])
    );
    const updatedGroups = newPricings.map(group => {
        const existing = existingMap[group.id];
        return existing
            ? existing
            : {
                price: 0.00,
                markup: 0.00,
                margin: 0.00,
                pricing_group_id: group.id,
                default: group.default
            };
    });
    item.pricing_groups.splice(0, item.pricing_groups.length, ...updatedGroups);
}, { immediate: true });


watch(() => props.selectedItem?.branch_inventory?.in_stock_quantity, async (newVal, oldVal) => {

    if (props.model.serialized ) {
        try {
            const response = await store.dispatch('inventory/getSerialNumbers', { url: `serial-numbers?branch_inventory_id=${props.selectedItem?.branch_inventory?.id || ''}&quantity=${newVal || 0}&type=product` });

            if (response.data && Array.isArray(response.data.data)) {
                props.selectedItem.serial_numbers = response.data.data.map(item => ({
                    id: item.id || null,
                    serial_number: item.serial_number
                }));

                console.log('Serial numbers updated:', props.selectedItem.serial_numbers);
            }
        } catch (error) {
            console.error('Error fetching serial numbers:', error);
            store.dispatch('notification/showErrorNotification', {
                message: 'Error fetching serial numbers'
            }, { root: true });
        }
    }


}, { immediate: true });

watch(() => props.selectedItem?.cost, (newVal, oldVal) => {
    if (Array.isArray(props.selectedItem?.branch_inventory)) {
        props.selectedItem.branch_inventory = props.selectedItem?.branch_inventory.map(item => {
            return {
                ...item,
                price: (parseFloat(item.markup) === 0 && parseFloat(item.price) === 0) ? newVal : (newVal * (1 + item.markup / 100)).toFixed(2),
                margin: (parseFloat(item.markup) === 0 && parseFloat(item.price) === 0) ? item.margin : ((((newVal * (1 + item.markup / 100)) - newVal) / (newVal * (1 + item.markup / 100))) * 100).toFixed(2)
            };
        });
    }

}, { immediate: true });

function getBranchInventory(key) {
    // if(props.selectedItem?.branch_inventory.length === 0) return {id: null, price: 0.00, markup: 0.00, margin: 0.00, point: 0, level: 0, in_stock_quantity: 0,};
    // const inventory = props.selectedItem?.branch_inventory?.[key];
    // if (!inventory) {
    //     console.warn(`Branch inventory for key ${key} is undefined.`);
    //     return null;
    // }
    return props.selectedItem?.branch_inventory;
}
const price_null_at = ref(null);
const handleSubmit = () => {
    emit('setInventoryItem', props.selectedItem);
    closeDrawer();
    // const is_price_null =   props.selectedItem.branch_inventory.findIndex((item)=> parseFloat(item.price) <  0 || item.price === "" || parseFloat(item.markup) <  0 || item.markup === "" )
    //   if(is_price_null === -1){
    //
    //       closeDrawer();
    //   }else{
    //       price_null_at.value = is_price_null
    //   }

    // min="0.0"
}
const updateRetailPrice = (key) => {
    const branchInventory = getBranchInventory(key);
    const markup = branchInventory.price > 0 ? ((branchInventory.price - props.selectedItem?.cost) / props.selectedItem?.cost) * 100 : 0;
    const margin = branchInventory.price > 0 ? ((branchInventory.price - props.selectedItem?.cost) / branchInventory.price) * 100 : 0;
    const updatedBranchInventory = {
        ...branchInventory,
        markup: isNaN(markup) ? 0 : markup.toFixed(2),
        margin: isNaN(margin) ? 0 : margin.toFixed(2)
    };
    props.selectedItem.branch_inventory = props.selectedItem?.branch_inventory.map((item, index) => {
        return index === key ? updatedBranchInventory : item;
    });
    if (price_null_at.value === key) {
        price_null_at.value = null
    }
};

const updateMarkup = (key) => {
    const branchInventory = getBranchInventory(key);
    if (branchInventory.price > 0) {
        const price = props.selectedItem?.cost * (1 + branchInventory.markup / 100);
        const margin = ((price - props.selectedItem?.cost) / price) * 100;
        const updatedBranchInventory = {
            ...branchInventory,
            price: isNaN(price) ? 0 : price.toFixed(2),
            margin: isNaN(margin) ? 0 : margin.toFixed(2)
        };
        props.selectedItem.branch_inventory = props.selectedItem?.branch_inventory.map((item, index) => {
            return index === key ? updatedBranchInventory : item;
        });
    }
    else {
        props.selectedItem.branch_inventory = props.selectedItem?.branch_inventory.map((item, index) => {
            return index === key ? {
                ...item,
                price: 0.00,
                markup: 0.00,
                margin: 0.00,
            } : item;
        });
    }
};
function handlePricingGroupChange(inventory) {
    const cost = parseFloat(props.selectedItem.cost);

    const group = pricingGroups.value.find(g => g.id === inventory.pricing_group_id);

    if (!group) {
        inventory.price = cost.toFixed(2);
        inventory.markup = 0.00;
        inventory.margin = 0.00;
        inventory.price = cost.toFixed(2);
    } else {
        let price = 0;
        if (group.type === '%') {
            price = cost * (1 + group.amount / 100);
            inventory.markup = group.amount;
        } else if (group.type === '$') {
            price = cost + group.amount;
            inventory.markup = ((price - cost) / cost) * 100;
        }

        inventory.price = price.toFixed(2);
        inventory.margin = price > 0 ? (((price - cost) / price) * 100).toFixed(2) : '0.00';
        inventory.price = price.toFixed(2);
    }
}

function handleCostInput(event) {
    const val = parseFloat(event.target.value);
    props.selectedItem.cost = isNaN(val) || val < 0 ? 0.00 : val;
    props.selectedItem?.branch_inventory?.pricing_groups?.map((item, index) => {
        handlePricingGroupChange(item);
    })
}
const inventoryImage = ref(null);
const inventoryImageError = ref([]);
function handleChangeLogoClick() {
    inventoryImage.value.click();
}
function handleFileChange(event) {
    const file = event.target.files[0];

    inventoryImageError.value = [];
    const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!allowedTypes.includes(file.type)) {
        inventoryImageError.value.push('Only JPG, PNG, GIF, or WebP files are allowed.');
    }

    const maxSizeInBytes = 1 * 1024 * 1024;
    if (file.size > maxSizeInBytes) {
        inventoryImageError.value.push('File size must not exceed 1MB.');
    }

    if (inventoryImageError.value.length > 0) {
        return false;
    }

    const reader = new FileReader();
    reader.onload = () => {

        const sizeInKB = file.size / 1024;
        const sizeInMB = sizeInKB / 1024;

        const formattedSize = sizeInMB > 1 ? `${sizeInMB.toFixed(2)} MB` : `${sizeInKB.toFixed(2)} KB`;

        props.selectedItem.image = {
            name: new Date().getTime(),
            type: file.type,
            size: formattedSize,
            content: reader.result
        }
    }

    reader.readAsDataURL(file);
}
function removeInventoryImage() {
    props.selectedItem.image = null;
}
function getPricingGroups() {
    return store.dispatch('pricingGroup/getPricingGroups', { url: `/pricing-groups` }).catch(() => {
        store.dispatch('notification/showErrorNotification', { message: 'Error fetching pricing groups' }, { root: true });
    });
}

// Computed property to transform serial_numbers array to format needed by MultiSelectTagInput
const serialNumbersList = computed(() => {
    if (!props.selectedItem?.serial_numbers || !Array.isArray(props.selectedItem.serial_numbers)) {
        return [];
    }
    return props.selectedItem.serial_numbers
        .filter(item => item.serial_number && item.serial_number.trim() !== '')
        .map((item, index) => ({
            id: index,
            name: item.serial_number
        }));
});


function handleSerialNumbersUpdate(updatedList) {
    if (!props.selectedItem) return;

    props.selectedItem.serial_numbers = updatedList.map(item => ({
        serial_number: item.name
    }));

    const branchInventory = getBranchInventory(0);
    if (branchInventory) {
        branchInventory.in_stock_quantity = updatedList.length;
    }
}

</script>
