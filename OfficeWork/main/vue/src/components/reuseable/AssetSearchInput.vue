<template>
  <div class="w-full mt-3 sm:mt-0 relative" >
    <label class="block text-sm font-medium leading-6 text-gray-900 mb-2.5">
      Serial Number <span class="text-red-600 text-[15px]">*</span>
    </label>
    <div class="flex rounded-md shadow-sm relative" ref="container">
      <div class="relative flex-grow">
        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
          <MagnifyingGlassIcon class="h-5 w-5 text-gray-400" />
        </div>
        <input type="text" v-model="model.serial_number" @input="handleInput" @focus="handleFocus"
          class="w-full rounded-l-md h-full border-0 py-1.5 pl-10 text-sm text-gray-900 ring-1 ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-indigo-600"
          placeholder="Search or add new serial number..." autocomplete="off" />
        <button type="button" class="absolute inset-y-0 right-0 px-2">
          <ChevronUpDownIcon class="h-5 w-5 text-gray-400" />
        </button>
      </div>

      <button  type="button" @click="generateSerialNumber"
        class="inline-flex items-center gap-x-1.5 rounded-r-md px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-gray-300 hover:bg-gray-50">
        <PlusIcon class="h-5 w-5 text-gray-400" />
        Auto Generate
      </button>
    </div>

    <div v-if="dropdownVisible" ref="dropdown" @scroll="handleScroll"
      class="absolute z-10 mt-1 max-h-48 w-full overflow-scroll rounded-md bg-white py-1 text-sm shadow-lg ring-1 ring-black ring-opacity-5">
      <div v-for="asset in filteredAssets" :key="asset.id" @click="selectAsset(asset)"
        class="group flex justify-between items-center rounded-md p-2 cursor-pointer hover:bg-gray-100">
        <div class="ml-3 flex items-center gap-2">
          <span class="font-medium text-gray-800 flex flex-wrap gap-1 whitespace-nowrap"> {{ asset.registry_breadcrumbs.map(crumb => crumb.name).join(' ') }}</span>
          <span class="pl-3 border-l border-gray-200 text-gray-500">{{ asset.serial_number }}</span>
          <span class="pl-3 border-l border-gray-200 text-gray-500 flex items-center">
            {{ asset?.client?.clientable?.full_name }}
            <span v-if= asset?.client?.business?.name 
              class="ml-2 inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">
              {{ asset?.client?.business?.name }}
            </span>
             <TruckIcon v-if="asset?.client?.type === 'supplier'" :class="['ml-2 size-5']" v-tooltip:top="'Supplier'"></TruckIcon>
          </span>
        </div>
        <ChevronRightIcon class="ml-3 hidden group-hover:block h-5 w-5 text-gray-400" />
      </div>
      <div v-if="paginationLoading" class="py-2 flex justify-center">
        <Loader :isLoading="paginationLoading" />
      </div>
      <div v-if="loading" class="py-6 flex justify-center">
        <Loader :isLoading="loading" />
      </div>
    </div>
    <p v-if="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
  </div>
</template>

<script setup>
import { ref, watch, onMounted, onBeforeUnmount, computed } from 'vue';
import { MagnifyingGlassIcon, ChevronUpDownIcon, ChevronRightIcon, PlusIcon, TruckIcon } from '@heroicons/vue/24/outline';
import Loader from './Loader.vue';
import store from '../../store';
import { set } from 'lodash';
import axiosClient from '../../axios';

const props = defineProps({
  model: Object,
  error: String,
});
const emit = defineEmits(['update:model']);
const workorder = computed(() => store.state.workOrderDetail.data);
const assets = ref([]);
const filteredAssets = ref([]);
const loading = ref(false);
const paginationLoading = ref(false);
const dropdownVisible = ref(false);
const cursor = ref(null);
const container = ref(null);
const searchDebounce = ref(null);


const fetchAssets = async () => {
  loading.value = true;
  const query = props.model.serial_number || '';
  store.dispatch('fault_item/getFaultItems', {
    url: `/fault-items?query=${query}&cursor=${cursor.value ? cursor.value : ''}${workorder.value?.lead?.client ? `&client_id=${workorder.value?.lead?.client?.id}` : ''}`,
  }).then((res) => {
    assets.value = res.data.data;
    filteredAssets.value = assets.value;
    cursor.value = res.data?.meta?.next_cursor;
  }).catch((error) => {
    dropdownVisible.value = false;
    store.dispatch('notification/showErrorNotification', { message: 'Error fetching assets' }, { root: true });
  }).finally(() => {
    loading.value = false;
  });

};


const handleInput = () => {
  emit('update:model', { ...props.model });
  clearTimeout(searchDebounce.value);
  searchDebounce.value = setTimeout(() => {
    cursor.value = null;
    fetchAssets();
  }, 400);
};

const handleFocus = () => {
  dropdownVisible.value = true;
  cursor.value = null;
  fetchAssets();
};

const selectAsset = (asset) => {
  const payload = {
    ...props.model,
    serial_number: asset.serial_number,
    registry_id: asset.registry_id,
    // id: asset.id,
    client_id: asset?.client?.id,
    asset_id: asset?.asset?.id,
    registry_breadcrumbs: asset.registry_breadcrumbs,
    fault_items: asset.fault_items,
    client: asset?.client,
    asset: asset?.asset,
    is_old_asset: true,
    dynamic_attributes: {
      ...props.model.dynamic_attributes,
      assets: {
        ...props.model.dynamic_attributes.asset,
        'Location' : [asset?.location?.id]
      }}
  };
  emit('update:model', payload);
  dropdownVisible.value = false;
};


const generateSerialNumber = async () => {
  try {
    const response = await axiosClient.get('/serial-numbers', {
      params: {
        quantity: 1,
        type: 'asset'
      }
    });
    
    if (response.data && response.data.data && response.data.data.length > 0) {
      emit('update:model', {
        ...props.model,
        serial_number: response.data.data[0]?.serial_number,
      });
    }
  } catch (error) {
    store.dispatch('notification/showErrorNotification', { message: 'Error generating serial number' }, { root: true });
  }
};
const handleScroll = (event) => {
  const el = event.target;
  const nearBottom = el.scrollTop + el.clientHeight >= el.scrollHeight - 20;
  if (nearBottom && cursor.value && !paginationLoading.value) {
    fetchNextPage();
  }
};

const fetchNextPage = async () => {
  if (!cursor.value) return;

  paginationLoading.value = true;

  const query = props.model.serial_number || '';

  try {
    const res = await store.dispatch('fault_item/getFaultItems', {
      url: `/fault-items?query=${query}&cursor=${cursor.value}${workorder.value?.lead?.id ? `&client_id=${workorder.value?.lead?.client?.id}` : ''}`,
    });
    assets.value = [...assets.value, ...res.data.data];
    filteredAssets.value = assets.value;
    cursor.value = res.data?.meta?.next_cursor;
  } catch (error) {
    store.dispatch(
      'notification/showErrorNotification',
      { message: 'Error fetching more assets' },
      { root: true }
    );
  } finally {
    paginationLoading.value = false;
  }
};

const handleClickOutside = (event) => {
  if (container.value && !container.value.contains(event.target)) {
    setTimeout(() => {
       dropdownVisible.value = false;
    }, 200)
  }
};

onMounted(() => {
  document.addEventListener('mousedown', handleClickOutside);
});
onBeforeUnmount(() => {
  document.removeEventListener('mousedown', handleClickOutside);
});
</script>
