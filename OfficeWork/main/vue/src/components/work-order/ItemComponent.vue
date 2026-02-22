<template>
  <div class=" py-2">
    <button class="text-gray-400 text-sm flex items-center gap-1 hover:text-gray-500" @click="openAttachAssetDrawer()">
      <span class="sr-only">Search</span>
      <MagnifyingGlassIcon class="h-6 w-5" aria-hidden="true" />
      <h3 class="text-base mt-1 font-semibold leading-6 text-gray-900">
        Asset/Item
      </h3>
    </button>
  </div>
  <div class="flex flex-wrap gap-6 text-sm text-gray-500">
    <div class="flex-1 min-w-0">

      <div v-if="item && isDeviceOrAssetInformationVisible">
        <div class="font-medium text-gray-900 flex flex-wrap gap-1 cursor-pointer" >
          <span class="text-gray-900" v-if="item.registry_breadcrumbs?.length > 0">
            {{item.registry_breadcrumbs.map(crumb => crumb.name).join(' ')}}
          </span>
        </div>
        <div :class="[item.registry_breadcrumbs?.length > 0 ? 'mt-2' : 'mt-0']" >
          <span class="text-gray-800">Serial Number: </span>
          <span>{{ item.serial_number || 'Not Provided' }}</span>
        </div>

        <div v-if="isVisible('Service Detail')" class="mt-2">
          <span class="text-gray-800">Service Detail: </span>
          <span>
            {{ serviceDetails.length ? serviceDetails.join(', ') : 'Not Provided' }}
          </span>
        </div>
      </div>

      <div v-else-if="isVisible('Service Detail')" class="mt-2 font-medium text-gray-800">
        <span v-if="serviceDetails.length">{{ serviceDetails.join(', ') }}</span>
      </div>

      <!-- Issues -->
      <div v-if="isVisible('Issues')" class="mt-2 flex item-center">
        <span class="text-gray-800 mr-1">Issue(s): </span>
        <span class="flex flex-wrap gap-1 ">
          <span v-for="issue in issues" :key="issue"
            class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">
            {{ issue }}
          </span>
        </span>
      </div>

      <!-- Other Dynamic Attributes -->
      <div v-if="assets_dynamic_attribute" class="mt-2 space-y-2">
        <template v-for="[key, value] in Object.entries(assets_dynamic_attribute)" :key="key">
          <template v-if="!['Issues', 'Service Detail'].includes(key) && isVisible(key)">
            <div>
              <span class="text-gray-800">{{ key }}: </span>
              <span>
                <template v-if="Array.isArray(value)">
                  {{value.length ? value.map(id => findCatalog(key, id)).filter(Boolean).join(', ') : 'Not Provided'}}
                </template>
                <template v-else>
                  {{ value || 'Not Provided' }}
                </template>
              </span>
            </div>
          </template>
        </template>
      </div>
    </div>

    <!-- Old Assets -->
    <div class="flex-1 min-w-0" v-if="item && oldAssets.length">
      <div v-for="(data, key) in oldAssets" :key="key"
        class="ring-1 ring-gray-100 py-2 px-2 rounded-md mb-2 bg-gray-100">
        <div class="flex justify-between items-center">
          <div>
            <div v-if="data?.id" class="text-sm text-gray-800 leading-4">
              {{ data.work_order?.type }} # {{ data.work_order?.uid }}
              <br />
              <span class="text-sm text-gray-500">{{ new
                Date(data?.created_at).toLocaleDateString('en-US',
                  {
                    year: 'numeric', month: 'short', day:
                      'numeric', hour: 'numeric', minute:
                      'numeric'
                  }) }}, Balance: <span :class="[
                  data?.work_order?.summary?.balance?.toFixed(2) == 0 ? 'font-normal text-gray-500' :
                    'font-semibold text-red-500'
                ]">
                  {{ $formatAmount(data?.work_order?.summary?.balance
                    || 0) }}
                </span> </span>
            </div>
          </div>
          <div class="flex gap-1">
            <div class="ml-2 inline-flex items-center">
              <div class="inline-flex items-center gap-x-1.5 rounded-md bg-indigo-600 px-3 py-1 text-white shadow-sm"
                :style="{ backgroundColor: data?.status?.status_group?.color }">
                <p class="text-xs font-semibold">{{
                  data?.status?.name }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <AttachAssetDrawer :open="assetDrawerOpen" :item="JSON.parse(JSON.stringify(item))" @close="closeAssetDrawer"
    @reOpen="reOpen" @itemUpdated="updateActiveItem" />
</template>


<script setup>
import { computed, ref, onMounted, watch, nextTick } from 'vue';
import store from '../../store';
import AttachAssetDrawer from './WorkOrderDetail/AttachAssetDrawer.vue';
import {
    MagnifyingGlassIcon,
    TrashIcon
} from "@heroicons/vue/20/solid";
const props = defineProps({
  item: { type: Object, default: () => ({}) }
});
const workorder = computed(() => store.state.workOrderDetail.data);
const formFields = computed(() => store.state.formCustomization.formFields);
const catalogs = computed(() => store.state.registery.data);
const assets_dynamic_attribute = computed(() => props.item?.dynamic_attributes?.assets || {});
const assetDrawerOpen = ref(false);
const isDeviceOrAssetInformationVisible = computed(() => {
  if (formFields.value) {
    return formFields.value?.dynamic_attributes?.assets_other_information?.find((item) => item.value === 'device_asset_information')?.visible
  }
  return true;
});

const isVisible = (field) => {
  return formFields.value?.dynamic_attributes?.assets?.some(item => item.label === field && item.visible);
};

const isFaultItemHydrating = computed({
  get: () => store.state.workOrderDetail.isFaultItemHydrating,
  set: (val) => store.commit('workOrderDetail/setFaultItemHydrating', val),
});
const findCatalog = (fieldLabel, id) => {
  const catalogId = formFields.value?.dynamic_attributes?.assets?.find(item => item.label === fieldLabel)?.catalog_id;
  const catalog = catalogs.value.find(item => item.id === catalogId);
  return catalog?.children?.find(child => child.id === id)?.name || null;
};
const oldAssets = computed(() => {
  const fault_items = props.item?.fault_items || [];

  if (!fault_items?.length) return [];
  return fault_items
    .filter(ref => ref?.work_order?.uid !== workorder.value?.uid).sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
    .slice(0, 3);
});
const serviceDetails = computed(() =>
  (assets_dynamic_attribute.value['Service Detail'] || [])?.map(id => findCatalog('Service Detail', id))?.filter(Boolean)
);

const issues = computed(() =>
  (assets_dynamic_attribute.value['Issues'] || [])?.map(id => findCatalog('Issues', id))?.filter(Boolean)
);

const formatDate = (date) =>
  new Date(date).toLocaleDateString('en-US', {
    year: 'numeric', month: 'short', day: 'numeric', hour: 'numeric', minute: 'numeric'
  });


watch(() => workorder.value?.order_type_id, () => {
  getCustomFormFields();
});
const getCatalog = () => {
  const filter = encodeURIComponent(JSON.stringify(['children']));
  store.dispatch('registery/getRegistery', `/registories?registry_type=custom&with=${filter}`)
    .catch(() => {
      store.dispatch('notification/showErrorNotification', { message: 'Something Went Wrong' }, { root: true });
    });
};

onMounted(async () => {
  await Promise.all([
    getCatalog(),
    getCustomFormFields()
  ]);
});

function getCustomFormFields() {
  if (!workorder.value?.order_type_id) return;
  return store.dispatch('formCustomization/getFormField', { url: `/customer-forms?custom_form_name=work_order&order_type_id=${workorder.value?.order_type_id}` }).then(res => {
    return res;
  }).catch(error => {
    console.log(error)
    throw new Error('Error fetching custom form fields');
  })
}
function openAttachAssetDrawer() {
  assetDrawerOpen.value = true
}
function closeAssetDrawer() {
  assetDrawerOpen.value = false
}

function reOpen() {
  assetDrawerOpen.value = true
}
async function updateActiveItem(updatedItem) {
  isFaultItemHydrating.value = true
  await nextTick()
  Object.assign(props.item, updatedItem)
  setTimeout(()=>{
        isFaultItemHydrating.value = false
      }, 300)
}
</script>
