<template>
  <div class="w-full flex-none bg-white py-6 rounded-lg">
    <inventory-component :add_miscellaneous="true" @selectItem="selectItem"></inventory-component>
    <QuoteComponent></QuoteComponent>
  </div>
</template>

<script setup>
import InventoryComponent from "../../../reuseable/InventoryComponent.vue";
import QuoteComponent from "./QuoteComponent.vue";
import { computed, nextTick, onUnmounted, ref } from "vue";
import store from "../../../../store/index.js";
import ToastNotification from "../../../reuseable/ToastNotification.vue";
import { getTimeLine } from "../../../../composables/WorkOrder/useFetchTimeLine.js";
const workorder = computed(() => store.state.workOrderDetail.data);
const quote = computed(() => store.state.quote.data);
const props = defineProps(['item']);  
const selectItem = (inventory) => {
  if (Array.isArray(inventory)) {
    const existingItems = [];
    const newItems = [];

    inventory.forEach(item => {
      const existingItem = quote.value.items.find(
        i => i.inventory_item?.id === item?.inventory_item?.[0]?.id && !i.refurbish?.id
      );

      if (existingItem) {
        existingItem.quantity += 1;
        existingItem.serial_numbers = selectSerialNumber(existingItem);
        existingItems.push(existingItem);
      } else {
        newItems.push({
          inventory_item_id: item?.inventory_item?.[0]?.id,
          quantity: 1,
          fault_item_id: store.state.workOrderDetail?.active_item_id ?? null,
          parent_id: null
        });
      }
    });
    const updatePromises = existingItems.map(existingItem =>
      store.dispatch('quote/updateItem', existingItem)
    ).then((res)=>{
      store.dispatch('workOrderDetail/updateFaultItem', res.data.data);
    });

    Promise.all(updatePromises)
      .then(() => {
        if (newItems.length > 0) {
          return store.dispatch('quote/storeChildItem', { items: newItems }).then((res)=>{
            store.dispatch('workOrderDetail/updateFaultItem', res.data.data);
          });
        }
      })
      .then(() => {
        getTimeLine();
        getSummary();
      })
      .catch((err) => {
        console.log(err);
        store.dispatch(
          'notification/showErrorNotification',
          { message: 'Something went wrong' },
          { root: true }
        );
      });

    return;
  }

  const existingItem = quote.value.items.find(
    i => i.inventory_item?.id === inventory?.inventory_item?.[0]?.id && !i.refurbish?.id
  );

  if (existingItem) {
    existingItem.quantity += 1;
    existingItem.serial_numbers = selectSerialNumber(existingItem);
    store.dispatch('quote/updateItem', existingItem)
      .then((res) => {
        store.dispatch('workOrderDetail/updateFaultItem', res.data.data);
        getTimeLine();
      })
      .catch((err) => {
        console.log(err);
        store.dispatch(
          'notification/showErrorNotification',
          { message: 'Something went wrong' },
          { root: true }
        );
      });
  } else {
    const payload = {
      inventory_item_id: inventory?.inventory_item?.[0]?.id,
      fault_item_id: props.item?.id ?? store.state.workOrderDetail?.active_item_id ?? null
    };

    store.dispatch('quote/storeItem', payload)
      .then((res) => {
        store.dispatch('workOrderDetail/updateFaultItem', res.data.data)
        getTimeLine();
        getSummary();
      })
      .catch((err) => {
        console.log(err);
        store.dispatch(
          'notification/showErrorNotification',
          { message: 'Something went wrong' },
          { root: true }
        );
      });
  }
};

function getSummary() {
  if (!store.state.workOrderDetail?.data?.id) return;
  return store.dispatch('workOrderDetail/getSummary', { url: `/workorder-summary/${store.state.workOrderDetail?.data?.id}` }).then((res) => {
    return res;
  }).catch((error) => {
    console.log(error)
    store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
  })
}
const checkedIds = ref([]);


function selectSerialNumber(item) {
  if (!item?.inventory?.serialized) return;
  if (item.special_order) return;
  const desired = Math.abs(item.quantity);
  const currently = checkedIds.value.length;
  const pool = withPreviousSelectedSerials(item);
  if (desired < currently) {
    checkedIds.value = checkedIds.value.slice(0, desired);
  }

  if (desired > currently) {
    const missing = desired - currently;
    const selectedIds = checkedIds.value.map(s => (typeof s === 'object' ? s.id : s));

    const toAdd = pool
      .filter(s => !selectedIds.includes(s.id))
      .slice(0, missing);

    checkedIds.value.push(...toAdd);
  }
  return checkedIds.value;
}
function withPreviousSelectedSerials(item) {
  if (props.type === 'refund' && !props.selectedItem.exchange) {
    return refundItem?.inventory_item?.serial_numbers?.filter(serial =>
      props.selectedItem?.serial_numbers.includes(serial.id)
    );
  } else {
    const usedSerials = getAllSelectedSerialIds(item.id);

    return item?.inventory_item?.serial_numbers?.filter(serial => {
      const isAttachedToCurrent = item.serial_numbers?.some(s => (s.id ?? s) === serial.id);
      const isFree = serial.quote_item_id == null;
      const isForThisItem = serial.quote_item_id === item.id;

      return isAttachedToCurrent || ((isForThisItem || isFree) && !usedSerials.has(serial.id));
    });
  }
}
function getAllSelectedSerialIds(exceptItemId = null) {
  const selected = [];
  let saleItems = [];

  if (props.from === 'sale') {
    saleItems = store.state.sale.data?.quote?.items || [];
  } else {
    saleItems = store.state.workorder.data.quote?.items || [];
  }

  saleItems.forEach(i => {
    if (!i.deleted) {   // ✅ skip current item completely
      if (i.serial_numbers?.length) {
        selected.push(...i.serial_numbers.map(s => s.id ?? s));
      }
      if (i.children?.length) {
        i.children.forEach(child => {
          if (!child.deleted && child.serial_numbers?.length && child.id !== exceptItemId) {
            selected.push(...child.serial_numbers.map(s => s.id ?? s));
          }
        });
      }
    }
  });

  return new Set(selected);
}
</script>
