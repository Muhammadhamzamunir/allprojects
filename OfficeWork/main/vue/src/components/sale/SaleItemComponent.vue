<template>
    <div class="flow-root" :class="[saleItems.filter(item => !item.deleted).length > 0 ? '' : '']">
        <ul role="list" class=" divide-y divide-gray-200">
                <li class="flex items-center bg-gray-100">
                    <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 flex-auto ">Description</div>
                    <div class="min-w-20 max-w-20 py-3.5 text-center text-sm font-semibold text-gray-900">Qty / Hrs</div>
                    <div class="min-w-20 max-w-20py-3.5 text-center text-sm font-semibold text-gray-900">Subtotal </div>
                    <div class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900"></div>
                    <div class="px-4 py-3.5 text-left text-sm font-semibold text-gray-900"></div>
                </li>
                <li v-for="(item, key) in saleItems" :key="key" class="py-3"
                    :style="{ pointerEvents: ((item.refund_item && item.quantity === 0) || (item?.refurbish && item?.refurbish?.status === 'refurbished')) ? 'none' : 'auto'}"
                    :class="[ ((item.refund_item && item.quantity === 0) || (item?.refurbish && item?.refurbish?.status === 'refurbished'))? 'opacity-50 cursor-not-allowed' : '']">
                    <SaleItemRow
                        :item="item"
                        :key="key"
                        :index="key"
                        :from="from"
                        :visibleDetails="visibleDetails"
                        :selectedSerialNumbers="selectedSerialNumbers"
                        :lockSaleItem="lockSaleItem"
                        :openSaleItemDrawer="openSaleItemDrawer"
                        :toggleDetail="toggleDetail"
                        :openAddItemInSaleItemDrawer="openAddItemInSaleItemDrawer"
                        :statusClass="statusClass"
                        :placeholderInventoryLogo="placeholderInventoryLogo"
                        @removeItem="removeItem"
                    />
                    <template v-if="item.children && item.children.length">
                        <template v-for="(child, childKey) in item.children.filter(child => !child.deleted)" :key="`child-${key}-${childKey}`">
                            <li
                                class="ml-8 "
                                :style="{ pointerEvents: ((item.refund_item && item.quantity === 0) || (item?.refurbish && item?.refurbish?.status === 'refurbished') || (child.refund_item && child.quantity === 0)) ? 'none' : 'auto'}"
                                :class="[ ((item.refund_item && item.quantity === 0) || (item?.refurbish && item?.refurbish?.status === 'refurbished') || (child.refund_item && child.quantity === 0))? ' cursor-not-allowed' : '']"
                            >
                                <SaleItemRow
                                    :item="child"
                                    :from="from"
                                    :key="`child-${key}-${childKey}`"
                                    :index="childKey"
                                    :visibleDetails="visibleDetails"
                                    :selectedSerialNumbers="selectedSerialNumbers"
                                    :lockSaleItem="lockSaleItem"
                                    :openSaleItemDrawer="openSaleItemDrawer"
                                    :toggleDetail="toggleDetail"
                                    :openAddItemInSaleItemDrawer="openAddItemInSaleItemDrawer"
                                    :statusClass="statusClass"
                                    :placeholderInventoryLogo="placeholderInventoryLogo"
                                    :isChild="true"
                                    @removeItem="removeItem"
                                />
                            </li>
                        </template>
                    </template>
                </li>
                <li v-if="saleItems.filter(item => !item.deleted).length === 0" class="py-3">
                    <div class=" px-6 py-6 text-center text-sm sm:px-14">
                        <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                        <p class="mt-4 font-semibold text-gray-900">No results found</p>
                        <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
                    </div>
                </li>
        </ul>
    </div>
    <AddItemsInSaleItemDrawer :from="from" :open="addItemsInSaleItemDrawer" @close="closeAddItemInSaleItemDrawer" :saleItem="selectedSaleItemForAddItem" @addSaleItems="addSaleItems" />
    <DeleteSaleItemModalComponent :open="deleteModalOpen" @close="closeDeleteModal" :inventory="selectedItem" @removeItem="removeItemQuantity"/>
    <SaleItemDrawer :type="type" :from="from" :open="saleItemDrawer" @close="closeSaleItemDrawer" @updatedSaleItem="updatedSaleItem" :selectedItem="selectedItem" :selectedItemIndex="selectedItemIndex"  />
</template>
<script setup>
import { ChevronDownIcon, ChevronRightIcon, TrashIcon, LockClosedIcon, EllipsisVerticalIcon, PencilSquareIcon, NoSymbolIcon } from '@heroicons/vue/20/solid'
import {computed, defineAsyncComponent, nextTick, reactive, ref, watch} from "vue";
import store from "../../store/index.js";
import {
    Menu,
    MenuButton,
    MenuItem,
    MenuItems,
} from '@headlessui/vue'
import { WrenchIcon, ShieldCheckIcon} from "@heroicons/vue/24/outline/index.js";
const SaleItemDrawer = defineAsyncComponent(() => import("./SaleItemDrawer.vue"));
const placeholderInventoryLogo = new URL('../../assets/businessLogo.jpg', import.meta.url).href;
import DeleteSaleItemModalComponent from "../reuseable/DeleteSaleItemModalComponent.vue";
import AddItemsInSaleItemDrawer from '../reuseable/AddItemsInSaleItemDrawer.vue';
import SaleItemRow from "./SaleItemRow.vue";
const saleItemDrawer = ref(false);
const deleteModalOpen = ref(false);
const selectedItem = ref(null);
const selectedItemIndex = ref(null);
const removedItemsBackup = ref([]);
const selectedSaleItemForAddItem = ref(null);
const addItemsInSaleItemDrawer = ref(false);
let employees = computed(() => store.state.users.data)
const openSaleItemDrawer = (item,key) => {
    saleItemDrawer.value = true;
    selectedItem.value = {...item};
    selectedItemIndex.value = key;
}
const openDeleteModal = (item, key) => {
    deleteModalOpen.value = true;
    selectedItem.value = item;
    selectedItemIndex.value = key;
}
const closeSaleItemDrawer = () => {
    saleItemDrawer.value = false;
    selectedItem.value = null;
}
const closeDeleteModal = () => {
    deleteModalOpen.value = false;
    selectedItem.value = null;
}
const props = defineProps(['saleItems','from', 'type']);

const emit = defineEmits(['handleInputChange', 'removeItem','update:saleItems']);

const discounts = computed(() =>  store.state.discount.data );

const visibleDetails = ref([]);

const enabled = ref(false);
function lockSaleItem(item){
    if(props.type === 'refund') return false
    if(typeof (item.id) !== 'string') return false
    return false
    // if (item && item.special_order && item.special_order.purchase_order && item?.special_order?.purchase_order?.status !== 'Draft') {
    //     return true;
    // }
    // return props.from === 'workorder' && ['closed', 'cancelled', 'completed'].includes(store.state.workorder.data.status?.name);
}

function toggleDetail(id) {
    const index = visibleDetails.value.indexOf(id);
    if (index > -1) {
        visibleDetails.value.splice(index, 1);
    } else {
        visibleDetails.value.push(id);
    }
}
const handleInputChange = (index, item, key, value, event) => {
    // Treat blank input as 0 immediately
    if (value === '' || value === null) {
        value = '0';
        if (event && event.target) {
            event.target.value = '0'; // show 0 visually
        }
    }

    let numericValue = parseFloat(value);

    if (isNaN(numericValue)) return;

    if (key === 'quantity') {
        const originalQty = item._originalQuantity ?? Math.abs(item.quantity);

        if (props.type === 'refund' &&  !item.exchange) {
            numericValue = -Math.abs(numericValue);

            if (Math.abs(numericValue) > originalQty) {
                numericValue = -originalQty;
            } else if (numericValue > 0) {
                numericValue = 0;
            }
        }

        // Update value manually in DOM to force visual sync
        if (event && event.target) {
            event.target.value = numericValue.toString();
        }

        item.quantity = numericValue;
    } else {
        item[key] = numericValue;
    }
    nextTick(() => {
        event?.target?.focus();
    });

    item.subtotal = item.quantity * item.price;
    emit('handleInputChange', item);
};




const removeItem = (data) => {
    let item;
    if (data.parent_id) {
        const parentIdx = props.saleItems.filter(item => !item.deleted).findIndex(item => item.id === data.parent_id);
        if (parentIdx !== -1) {
            const parentItem = props.saleItems[parentIdx];
            item = parentItem.children.find(child => child.id === data.id);
        }
    } else {

        item = props.saleItems.filter(item => !item.deleted)[data.index];
    }

    if (!item) return; // Guard against undefined item

    if (props.type === 'refund') {
        // Backup the item
        removedItemsBackup.value.push({ ...item, originalIndex: id });

        // Backup children if the item has any
        if (item.children && item.children.length > 0) {
            item.children
                .filter(child => !child.deleted)
                .forEach(child => {
                    removedItemsBackup.value.push({ ...child, originalIndex: child.id, parent_id: item.id });
                });
        }

        emit('removeItem', { index: data.id, data: { id: item.id, parent_id: data.parent_id } });
    } else if (typeof item.id === 'string' && item.category === 'product') {
        openDeleteModal(item, data.id);
    } else if (typeof item.id !== 'string') {
        emit('removeItem', { index: data.id, data: { id: item.id, parent_id: data.parent_id } });
    } else {
        removeItemAndDeletedTrue({}, item);
    }
}

function removeItemAndDeletedTrue(attributes, selectedItem){
    const updateItems = (items) => items.map(item => {
        if (selectedItem.parent_id && item.id === selectedItem.parent_id && item.children) {
            return {
                ...item,
                children: item.children.map(child =>
                    child.id === selectedItem.id
                        ? { ...child, delete_attribute: attributes, deleted: true }
                        : child
                )
            };
        } else if (!selectedItem.parent_id && item.id === selectedItem.id) {
            return { ...item, delete_attribute: attributes, deleted: true };
        }
        return item;
    });

    const updated = updateItems(props.saleItems);
    if (props.from === 'workorder') {
        store.state.quote.data.items = JSON.parse(JSON.stringify(updated));
    } else if (props.from === 'sale') {
        store.state.quote.data.items = JSON.parse(JSON.stringify(updated));
    }
    selectedItem.value = null
}
function removeItemQuantity(i){
    removeItemAndDeletedTrue(i, selectedItem.value)
    nextTick(()=>{
        closeDeleteModal()
    })

}


const serialSelections = reactive({});
const selectedSerialCounts = reactive({});
const selectedSerialNumbers = ref([]);
let skipWatch = false;

// Watch for changes in item quantities and adjust selections
watch(() => props.saleItems, (newItems) => {
    if (skipWatch) {
        skipWatch = false;
        return;
    }


    newItems.forEach(item => {
        if ('miscellaneous' !== item.category && item.inventory.serialized && item.inventory_item.serial_numbers.length > 0) {
            if (!serialSelections[item.id]) {
                serialSelections[item.id] = {};
            }
            initializeDefaultSelection(item);
        }
        // Handle children
        if (item.children && item.children.length > 0) {

            item.children.forEach(child => {
                if ('miscellaneous' !== child.category && child.inventory.serialized && child.inventory_item.serial_numbers.length > 0) {
                    if (!serialSelections[child.id]) {
                        serialSelections[child.id] = {};
                    }
                    initializeDefaultSelection(child);
                }
            });
        }
    });

}, { deep: true, immediate: true });
function updatedSaleItem(item){
   if(item?.inventory?.serialized) initializeDefaultSelection(item);
}

function findSaleItemById(id) {
    for (const item of props.saleItems) {
        if (item.id === id) return item;
        if (item.children && item.children.length) {
            const child = item.children.find(child => child.id === id);
            if (child) return child;
        }
    }
    return null;
}

function initializeDefaultSelection(item) {
    if(item.serial_numbers && item.serial_numbers.length >  Math.abs(item.quantity)){
        item.serial_numbers = item.serial_numbers.slice(0,  Math.abs(item.quantity));
    }
    if(item.special_order &&  item.serial_numbers?.length === 0){
        serialSelections[item.id] = {};
    }
    else
    {
        const usedSerials = getAllSelectedSerialIds(item.id);
        let serials = item.inventory_item.serial_numbers.filter(
            serial => ((serial.quote_item_id === item.id || serial.quote_item_id == null) && !usedSerials.has(serial.id))
        );

        const serialIdsToSelect = item.serial_numbers.length ? item.serial_numbers.map(serialNumber => serialNumber.id ?? serialNumber) : [];
        if(serials.length > 0){
            if( Math.abs(item.quantity) <= serialIdsToSelect.length){
                serials.forEach((serial , index) => {
                    if (serialIdsToSelect.includes(serial.id)) {
                        serialSelections[item.id][serial.id] = { value: true, index: index };
                    } else {
                        serialSelections[item.id][serial.id] = { value: false, index: index };
                    }
                });
            }else{
                serialSelections[item.id] = {};
                const serialsWithoutSelected = serials.filter((s)=>{
                    return !serialIdsToSelect.includes(s.id)
                })
                const serialsWithSelected = serials.filter((s)=>{
                    return serialIdsToSelect.includes(s.id)
                })
                serials = serialsWithSelected.concat(serialsWithoutSelected);
                if(serials.length > 0){
                    serials.forEach((serial , index) => {
                      serialSelections[item.id][serial.id] = { value: true, index: index };
                    });
                }else{
                    serials.slice(0,  Math.abs(item.quantity)).forEach((serial, index) => {
                        serialSelections[item.id][serial.id] = { value: true, index: index };
                    });
                }

                serials.slice( Math.abs(item.quantity)).forEach((serial, index) => {
                    serialSelections[item.id][serial.id] = { value: false, index: index };
                });
            }
        }
    }
    updateSelectedCount(item.id);
}

function updateSelectedCount(itemId) {
    const item = findSaleItemById(itemId);
    if (!item) return;
    let serials = item.inventory_item.serial_numbers.filter(serial => (serial.quote_item_id === item.id || serial.quote_item_id == null))
    const selectedSerials = serialSelections[itemId] ?  Object.keys(serialSelections[itemId])
        .filter(id => serialSelections[itemId][id].value)
        .map(id => ({
            id: parseInt(id, 10),
            index: serialSelections[itemId][id].index
        }))
        .sort((a, b) => a.index - b.index)
        .map(serial => serial.id) : [];
    const serialIdsToSelect = item.serial_numbers.length ? item.serial_numbers.map(serialNumber => serialNumber.id ?? serialNumber) : [];
    const serialsWithoutSelected = serials.filter((s)=>{
        return !serialIdsToSelect.includes(s.id)
    })
    const serialsWithSelected = serials.filter((s)=>{
        return serialIdsToSelect.includes(s.id)
    })
    serials = serialsWithSelected.concat(serialsWithoutSelected);
    selectedSerialNumbers.value[itemId] = serials.filter(serial => selectedSerials.includes(serial.id));
    selectedSerialCounts[itemId] = selectedSerials.length;
    item.serial_numbers = selectedSerials;
    if (!item._originalSerialNumbers) {
        item._originalSerialNumbers = [...( selectedSerialNumbers.value[item.id] || [])];
    }
    skipWatch = true;
}
function getAllSelectedSerialIds(exceptItemId = null) {
  const selected = [];
  props.saleItems.forEach(item => {
    if (!item.deleted) {
      if (item.serial_numbers?.length && item.id !== exceptItemId) {
        selected.push(...item.serial_numbers.map(s => s.id ?? s));
      }
      if (item.children?.length) {
        item.children.forEach(child => {
          if (!child.deleted && child.serial_numbers?.length && child.id !== exceptItemId) {
            selected.push(...child.serial_numbers.map(s => s.id ?? s));
          }
        });
      }
    }
  });
  return new Set(selected);
}

const current_branch = computed(() => store.state.app.current_branch)
function getCurrentBranchInventory(item) {
    if (item && current_branch.value) {
        return item.branch_inventory.find(branch => branch.business_branch_id === current_branch.value.id);
    }
    return null;
}
const statusClass = (status) => {
    if (status === 'in stock' || status === 'ordered' || status === 'received') {
        return "bg-green-50 text-green-700 ring-green-600/20";
    } else if (status === 'out of stock' || status === 'closed' || status === 'cancelled' ) {
        return "bg-red-50 text-red-700 ring-red-600/20";
    } else if (status === 'low stock') {
        return "bg-yellow-50 text-yellow-700 ring-yellow-600/20";
    } else if (status === 'paid') {
        return "text-green-700 bg-green-50 ring-green-600/20";
    } else if (status === 'unpaid') {
        return "text-gray-700 bg-gray-50 ring-gray-600/20";
    } else if (status === 'completed') {
        return 'text-green-700 bg-green-50 ring-green-600/20';
    } else if (status === 'overdue') {
        return 'text-red-700 bg-red-50 ring-red-600/20';
    } else if (status === 'pending') {
        return 'text-yellow-700 bg-yellow-50 ring-yellow-600/20';
    } else if (status === 'Closed' ) {
        return "text-white bg-[#6B7280] ring-[#6B7280]/20";
    } else if ( status === 'Draft') {
        return "text-white bg-[#6B7280] ring-[#6B7280]/20"
    } else if (status === 'Ordered') {
        return "text-white bg-[#3B82F6] ring-[#3B82F6]/20";
    }else if (status === 'Partially Received') {
        return "text-white bg-[#10B981] ring-[#10B981]/20";
    } else if (status === 'Received') {
        return "text-white bg-[#10B981] ring-[#10B981]/20";
    } else if (status === 'Pending') {
        return "text-white bg-[#F97316] ring-[#F97316]/20";
    } else if (status === 'Cancelled') {
        return "text-white bg-[#EF4444] ring-[#EF4444]/20";
    } else if (status === 'In RMA') {
        return "text-white bg-[#F97316] ring-[#F97316]/20";
    }else if (status === 'not_paid') {
        return 'text-white bg-[#EF4444] ring-[#EF4444]/20'
    }else if (status === 'paid') {
        return 'text-white bg-[#10B981] ring-[#10B981]/20'
    }
    else {
        return "bg-gray-50 text-gray-700 ring-gray-600/20";
    }
};
const getStatusClass = (inventory) => {
    const status = getCurrentBranchInventory(inventory.inventory_item)?.status;
    return [
        'inline-block h-2 w-2 flex-shrink-0 rounded-full',
        status === 'in stock' ? 'bg-green-600' : (status === 'out of stock' ? 'bg-red-600' : 'bg-yellow-600')
    ].join(' ');
};

watch([() => props.type, () => props.saleItems], ([newType, newItems]) => {
    newItems.forEach((item, index) => {
        // Handle parent item
        if (item._originalQuantity === undefined) {
            item._originalQuantity = item.quantity;
        }

        if (newType === 'refund') {
            item.quantity = -Math.abs(item.quantity || item._originalQuantity);
            item.price = Math.abs(item.price);
            if (item.tax_data) {
                item.tax_data.tax_amount = -Math.abs(item.tax_data.tax_amount / item.quantity);
            }
        } else {
            item.quantity = item._originalQuantity;
            if (item.tax_data) {
                item.tax_data.tax_amount = Math.abs(item.tax_data.tax_amount * item.quantity);
            }
        }

        item.subtotal = item.quantity * item.price;
        handleInputChange(index, item, 'quantity', item.quantity);

        // Handle children items
        if (item.children && item.children.length > 0) {
            item.children.forEach((child, childIndex) => {
                if (child._originalQuantity === undefined) {
                    child._originalQuantity = child.quantity;
                }

                if (newType === 'refund') {
                    child.quantity = -Math.abs(child.quantity || child._originalQuantity);
                    child.price = Math.abs(child.price);
                    if (child.tax_data) {
                        child.tax_data.tax_amount = -Math.abs(child.tax_data.tax_amount / child.quantity);
                    }
                } else {
                    child.quantity = child._originalQuantity;
                    if (child.tax_data) {
                        child.tax_data.tax_amount = Math.abs(child.tax_data.tax_amount * child.quantity);
                    }
                }

                child.subtotal = child.quantity * child.price;
                handleInputChange(childIndex, child, 'quantity', child.quantity, null, item.id);
            });
        }
    });

    if (newType !== 'refund' && removedItemsBackup.value.length > 0) {
        const updatedItems = [...props.saleItems];

        removedItemsBackup.value
            .filter((item) => typeof item.id === 'string')
            .forEach((backupItem) => {
                // Restore parent item
                if (!backupItem.parent_id) {
                    backupItem.quantity = backupItem._originalQuantity;
                    backupItem.subtotal = backupItem.quantity * backupItem.price;
                    emit('handleInputChange', backupItem);
                    const existingIndex = updatedItems.findIndex(item => item.id === backupItem.id);
                    if (existingIndex === -1) {
                        updatedItems.splice(backupItem.originalIndex, 0, backupItem);
                    }
                } else {
                    // Restore child item
                    const parentIndex = updatedItems.findIndex(item => item.id === backupItem.parent_id);
                    if (parentIndex !== -1) {
                        const parentItem = updatedItems[parentIndex];
                        if (!parentItem.children) {
                            parentItem.children = [];
                        }
                        backupItem.quantity = backupItem._originalQuantity;
                        backupItem.subtotal = backupItem.quantity * backupItem.price;
                        emit('handleInputChange', backupItem);
                        const existingChildIndex = parentItem.children.findIndex(child => child.id === backupItem.id);
                        if (existingChildIndex === -1) {
                            parentItem.children.push(backupItem);
                        }
                    }
                }
            });

        // Update saleItems
        if (props.from === 'workorder') {
            store.state.workorder.data.quote.items = JSON.parse(JSON.stringify(updatedItems));
        } else if (props.from === 'sale') {
            store.state.sale.data.quote.items = JSON.parse(JSON.stringify(updatedItems));
        }
        emit('update:saleItems', updatedItems);
        removedItemsBackup.value = []; // Clear backup once restored
    }

    if (newType !== 'refund') {
        props.saleItems.forEach((item, index) => {
            item.subtotal = item.quantity * item.price;
            handleInputChange(index, item, 'quantity', item.quantity);
            // Handle children
            if (item.children && item.children.length > 0) {
                item.children.forEach((child, childIndex) => {
                    child.subtotal = child.quantity * child.price;
                    handleInputChange(childIndex, child, 'quantity', child.quantity, null, item.id);
                });
            }
        });
    }
}, { immediate: true });




function openAddItemInSaleItemDrawer(saleItem) {
    addItemsInSaleItemDrawer.value = true;
    selectedSaleItemForAddItem.value = saleItem
}
function closeAddItemInSaleItemDrawer() {
    addItemsInSaleItemDrawer.value = false;
    selectedSaleItemForAddItem.value = null;
}
function addSaleItems(payload){
    if(props.from === 'sale'){
        store.dispatch('sale/selectItem', payload);

    }else{
        store.dispatch('workorder/selectItem', payload);
    }
}

</script>
