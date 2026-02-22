<template>
  <div class="rounded-lg  shadow-sm  ring-1 ring-gray-900/5 w-full">
    <StepperTabs :items="workorder.fault_items" :activeId="activeId" @update:activeId="setActive"
      :addButtonLabel="'Add Item/Service'" @addItem="addItem"></StepperTabs>
    <div class="px-6 py-4" v-if="workorder.fault_items.length > 0">
      <div v-if="activeItem && !isLoading">

        <div class="flex items-center justify-end flex-wrap gap-4 mb-4">



          <Listbox as="div" v-model="activeItem.employee_id" class="flex-shrink-0">
            <ListboxLabel class="sr-only">Assign</ListboxLabel>
            <div class="relative">
              <ListboxButton
                class="relative inline-flex items-center whitespace-nowrap rounded-lg bg-gray-50 px-2 py-2 text-sm font-medium text-gray-500 hover:bg-gray-100 sm:px-3">
                <UserCircleIcon v-if="!activeItem.employee_id"
                  :class="[activeItem.employee_id === null ? 'text-gray-300' : 'text-gray-300', 'h-5 w-5 flex-shrink-0 sm:-ml-1']"
                  aria-hidden="true" />
                <span v-else-if="activeItem.employee_id && !employees.find(e => e.id === activeItem.employee_id)?.image"
                  class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-gray-500">
                  <span class="text-xxs font-medium leading-none text-white">{{employees.find(e => e.id ===
                    activeItem.employee_id)?.name_prefix ??
                    'WC'}}</span>
                </span>
                <img v-else :src="employees.find(e => e.id === activeItem.employee_id)?.image?.content"
                  :class="[activeItem.employee_id === null ? 'text-gray-300' : 'text-gray-300', 'h-5 rounded-full object-cover w-5 flex-shrink-0 sm:-ml-1']"
                  aria-hidden="true" />
                <span :class="[activeItem.employee_id === null ? '' : '', 'hidden truncate sm:ml-2 sm:block']">{{
                  activeItem.employee_id ? employees.find(e => e.id === activeItem.employee_id)?.full_name : 'Assign'
                  }}</span>
              </ListboxButton>

              <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100"
                leave-to-class="opacity-0">
                <ListboxOptions
                  class="absolute z-10 mt-1 max-h-60 min-w-60 right-0 overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                  <ListboxOption as="template" :value="null" v-slot="{ active, selected }">
                    <li
                      :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                      <div class="flex items-center">
                        <span :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{
                          $titleCase('none') }}</span>
                      </div>
                      <span v-if="selected"
                        :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                        <CheckIcon class="h-5 w-5" aria-hidden="true" />
                      </span>
                    </li>
                  </ListboxOption>
                  <ListboxOption as="template" v-for="(employee, key) in employees" :key="key" :value="employee.id"
                    v-slot="{ active, selected }">
                    <li
                      :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative group cursor-default select-none py-2 pl-3 pr-9 flex']">
                      <div class="">
                        <div class="flex items-center gap-2">
                          <img v-if="employee?.image?.content" :src="employee?.image?.content" alt=""
                            class="inline-flex object-cover h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                          <span v-if="!employee?.image?.content"
                            class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                            <span class="text-xs font-medium leading-none text-white p-1">{{ employee?.name_prefix ??
                              'WC' }}</span>
                          </span>
                          <div>
                            <div class="flex items-center gap-1">
                              <span :class="[selected ? 'font-semibold' : 'font-medium', 'block truncate font-medium']">
                                {{ (employee.full_name) }}
                              </span>
                              <span
                                class="ml-auto w-8 min-w-max rounded-full bg-white px-1.5 py-0 text-center text-xs/5 font-medium whitespace-nowrap text-gray-600 ring-1 ring-gray-200 ring-inset">
                                {{ employee?.workorders_count }}
                              </span>

                            </div>
                            <p class=" text-xs text-gray-600 group-hover:text-white "
                              :class="[active ? 'text-white' : '']" aria-hidden="true">{{ (employee?.roles[0]?.name) }}
                            </p>

                          </div>
                        </div>
                      </div>
                      <span v-if="selected"
                        :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-3']">
                        <CheckIcon class="h-5 w-5" aria-hidden="true" />
                      </span>
                    </li>
                  </ListboxOption>
                </ListboxOptions>
              </transition>
            </div>
          </Listbox>
          <ScheduleDateComponent :activeItem="activeItem" @update:schedule_date="activeItem.schedule_date = $event"
            @update:duration="activeItem.duration = $event"></ScheduleDateComponent>
          <TimerComponent :item="JSON.parse(JSON.stringify(activeItem || {}))"></TimerComponent>
          <Listbox as="div" class="relative ">
            <ListboxLabel class="sr-only">Change published status</ListboxLabel>
            <div class="relative inline-block">
              <div :class="`inline-flex divide-x divide-white rounded-md `">
                <div
                  class="inline-flex items-center gap-x-1.5 whitespace-nowrap rounded-l-md px-3 py-2 text-white shadow-sm bg-gray-500"
                  :style="{ backgroundColor: activeItem?.status?.status_group?.color }">
                  <CheckIcon class="-ml-0.5 h-5 w-5" aria-hidden="true" />
                  <p class="text-sm font-semibold">{{ (activeItem?.status?.name) }}</p>
                </div>
                <ListboxButton
                  class="inline-flex items-center rounded-l-none rounded-r-md p-2 bg-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 focus:ring-offset-gray-50"
                  :style="{ backgroundColor: activeItem?.status?.status_group?.color }">
                  <span class="sr-only">Change published status</span>
                  <ChevronDownIcon class="h-5 w-5 text-white" aria-hidden="true" />
                </ListboxButton>
              </div>
              <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100"
                leave-to-class="opacity-0">
                <ListboxOptions
                  class="absolute right-0 sm:left-0 z-10 mt-2 w-72 origin-top-right divide-y divide-gray-200 overflow-hidden rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
                  style="max-height: 250px; overflow-y: auto;">

                  <li v-for="(group, key) in statusGroups" :key="key">
                    <h2
                      class="bg-gray-50 px-4 py-2 text-sm font-medium text-gray-900 cursor-default border-b border-gray-200">
                      {{ (group.name) }}
                    </h2>
                    <ul class="text-sm text-gray-800">
                      <ListboxOption as="template"
                        v-for="(s, key) in group.statuses.filter((status) => status.name !== 'scheduled')" :key="key"
                        :value="s" v-slot="{ active, selected }">
                        <li :class="[active ? 'bg-gray-200' : '', 'cursor-default select-none p-3 text-sm']"
                          @click="handleStatusChange(s)">
                          <div class="flex flex-col">
                            <div class="flex justify-between">

                              <span
                                class="inline-flex items-center justify-center rounded-md bg-gray-400/10 px-2 py-0.5 text-xs font-normal text-white ring-1 ring-inset ring-gray-400/20"
                                :style="{ backgroundColor: group.color }">{{ (s.name) }}</span>
                              <span v-if="s.name === activeItem?.status?.name"
                                :class="active ? 'text-indigo-600' : 'text-indigo-600'">
                                <CheckIcon class="h-5 w-5" aria-hidden="true" />
                              </span>
                            </div>
                          </div>
                        </li>
                      </ListboxOption>
                    </ul>
                  </li>


                </ListboxOptions>
              </transition>
            </div>
          </Listbox>
        </div>

        <ItemComponent :item="activeItem"></ItemComponent>

        <div v-if="activeItem?.dynamic_attributes?.order_details">
          <OrderTypeItems :item="activeItem"></OrderTypeItems>
        </div>

        <Divider :title="'Checklist'"></Divider>

        <CheckListComponent :item="activeItem"></CheckListComponent>
        <div class=" w-full flex-none gap-x-4 bg-white rounded-b-lg py-6">
          <div class="w-full ">
            <label for="note" class="block text-sm font-medium leading-6 text-gray-900">Note(s)</label>
            <textarea id="note" rows="4" v-model="activeItem.note" ref="noteTextarea"
              class="mt-2  rounded-md bg-white w-full px-3 py-1.5 text-base text-gray-900 border border-gray-300 placeholder:text-gray-400 focus:ring-1 focus:ring-indigo-600 sm:text-sm"
              placeholder="Write your note..." style="overflow:hidden; resize:none" @input="autoResize" />
          </div>
        </div>

        <Divider :title="'Product & Services'"></Divider>

        <div :class="[!workorder.id ? 'opacity-50 cursor-not-allowed' : '']">
          <div :style="{ pointerEvents: !workorder.id ? 'none' : 'auto' }">
            <ProductServiceComponent :item="activeItem"></ProductServiceComponent>
          </div>
        </div>

      </div>
      <div v-if="isLoading" class="flex items-center justify-center py-16">
        <Loader :isLoading="isLoading"></Loader>
      </div>
    </div>
  </div>
  <AttachAssetDrawer :open="assetDrawerOpen" :statusGroups="statusGroups" @close="clseAssetDrawer" />
  <ConfirmationModal :open="confirmationModalOpen" :modalFor="confirmationModalFor" @confirm="confirmModalResult"
    @close="closeConfirmationModal" />
</template>

<script setup>
import { ref, computed, nextTick, onMounted, watch, reactive, onUnmounted, getCurrentInstance } from 'vue';
import { Listbox, ListboxButton, ListboxOptions, ListboxOption, ListboxLabel } from '@headlessui/vue'
import { UserCircleIcon, ChevronDownIcon, CheckIcon } from '@heroicons/vue/24/outline'
import StepperTabs from '../../reuseable/StepperTabs.vue';
import Loader from '../../reuseable/Loader.vue';
import AttachAssetDrawer from './AttachAssetDrawer.vue';
import ItemComponent from '../ItemComponent.vue';
import store from '../../../store';
import OrderTypeItems from './OrderTypeItems.vue';
import Divider from '../../reuseable/Divider.vue';
import { useAutoSave } from '../../../composables/WorkOrder/useAutoSave';
import ScheduleDateComponent from '../../reuseable/form/ScheduleDateComponent.vue';
import TimerComponent from './TimerComponent.vue';
import CheckListComponent from './CheckListComponent.vue';
import ProductServiceComponent from "./ProductService/ProductServiceComponent.vue";
import ConfirmationModal from '../../reuseable/ConfirmationModal.vue';
import { getTimeLine } from '../../../composables/WorkOrder/useFetchTimeLine';
import { useRoute, useRouter } from "vue-router";
const { appContext } = getCurrentInstance()
const isSaving = ref(false)
const assetDrawerOpen = ref(false)
const confirmationModalOpen = ref(false);
const confirmationModalFor = ref(null);
const selectedStatus = ref(null);
const activeItem = reactive({});
const isLoading = ref(false);
const router = useRouter();
let employees = computed(() => store.state.employee.data)

const props = defineProps({
  statusGroups: Array
})
onMounted(() => {
  isFaultItemHydrating.value = true
})
const isHydrating = computed({
  get: () => store.state.workOrderDetail.isHydrating,
  set: (val) => store.commit('workOrderDetail/setIsHydrating', val),
});

const isFaultItemHydrating = computed({
  get: () => store.state.workOrderDetail.isFaultItemHydrating,
  set: (val) => store.commit('workOrderDetail/setFaultItemHydrating', val),
});

const workorder = computed({
  get: () => store.state.workOrderDetail?.data || {},
  set: (val) => store.commit('workOrderDetail/updateWorkOrder', val),
});

const activeId = computed({
  get: () => store.state.workOrderDetail?.active_item_id || null,
  set: (val) => {
    isFaultItemHydrating.value = true;
    store.commit('workOrderDetail/setActiveItemId', val)
  },
})


watch([activeId, () => workorder.value.id], async ([newId, workorderId]) => {
  if (!newId) return
  if (!workorder.value.fault_items || workorder.value.fault_items.length === 0) return

  if (!workorder.value.id) {
    Object.assign(activeItem, ensureDynamicAttributesDefaults(JSON.parse(JSON.stringify(workorder.value.fault_items.find(item => item.id === newId) || {}))))
    setTimeout(()=>{
        isFaultItemHydrating.value = false
      }, 300)
  } else {
    try {
      if (typeof newId !== 'string' || !workorderId) return;
      isFaultItemHydrating.value = true
      isLoading.value = true
      const data   = await store.dispatch('fault_item/getFaultItem', newId)
      getTimeLine()
      await nextTick()
      isFaultItemHydrating.value = true
      await nextTick()
      Object.assign(activeItem, data.data.data || {})
      await nextTick()
    } catch (e) {
      if (e.response.status === 404) {
        store.dispatch(
          'notification/showErrorNotification',
          { message: 'Asset/Item not found' },
          { root: true }
        )
        return;
      }
      store.dispatch(
        'notification/showErrorNotification',
        { message: 'Something went wrong' },
        { root: true }
      )
    } finally {
      await nextTick()
      setTimeout(()=>{
        isFaultItemHydrating.value = false
      }, 300)
      isLoading.value = false
    }
  }
}, { immediate: true })

watch(() => props.statusGroups, (newVal) => {
  if (newVal) {
    isFaultItemHydrating.value = true
    const status = newVal[0].statuses[0]
    if (!activeItem.status && status && !workorder.value.id) {
      activeItem.status = status
      activeItem.status_id = status.id
    }
    setTimeout(()=>{
      isFaultItemHydrating.value = false
    }, 300)
  }
}, { deep: true })

const { isSaving: autoSaving } = useAutoSave(activeItem, async (payload) => {
  isHydrating.value = true
   payload = ensureDynamicAttributesDefaults(payload);
  try {
    if (typeof activeItem.id !== 'string' && !workorder.value?.id) {
      await store.dispatch('fault_item/updateInWorkorder', {
        id: activeItem.id,
        data: { ...payload },
      })
    } else {
      const res = await store.dispatch('fault_item/faultItemExtras', {
        id: activeItem.id,
        data: { ...payload }
      })
      if('status_id' in payload) {
        if(res.data.data.quote) {
          store.commit('quote/setQuote', {data: res.data.data.quote });
        }
      }
      await getTimeLine()
    }
  } finally {
    nextTick(() => {
      setTimeout(() => {
        isHydrating.value = false
      }, 300)
    })
  }
},
  {
    mappings: { status: { to: 'status_id', pick: 'id' } },
    ignoreRevert: ['dynamic_attributes'],
    perPathDelay: { dynamic_attributes: 1000 },
    isHydrating: isFaultItemHydrating,
    forceFull: ['checklist', 'tasks', 'dynamic_attributes'],
  }
)
  //ensure dynamic attributes have order_details and assets 
function ensureDynamicAttributesDefaults(item = {}) {
  const dynamicAttributes = item.dynamic_attributes || {};
  item.dynamic_attributes = {
    assets: dynamicAttributes.assets || {},
    order_details: dynamicAttributes.order_details || {},
    ...dynamicAttributes,
  };
  return item;
}
watch(isSaving, (val) => {
  if (val && workorder.value?.id) {
    store.commit('app/showToastNotification', true, { root: true })
  } else {
    store.commit('app/showToastNotification', false, { root: true })
  }
})

watch(autoSaving, (val) => {
  isSaving.value = val
})

const business_settings = computed(() => store.state.app.business_setting)
const statusesForConfirmation = computed(() => business_settings.value?.work_order_completion_status_id)

const setActive = (id) => {
  activeId.value = id
  if (workorder.value.id) {
    router.push({ name: 'WorkOrderDetails', params: { id: workorder.value.id }, hash: `#${id || ''}` });
  }
}
function initialStates() {
  return {
    id: null,
    add_to_asset: false,
    serial_number: null,
    dynamic_attributes: {
      assets: {},
      order_details: {}
    },
    registry_id: null,
    asset_id: null,
    asset: null,
    registry_breadcrumbs: [],
    schedule_date: null,
    employee_id: null,
    duration: null,
    quote: {},
    status: null,
    timer: {
      "timer": 0,
      "timer_history": [],
      "timer_status": "stop"
    }
  }
}
const model = reactive(initialStates());
const addItem = () => {
  isHydrating.value = true;
  const clone = appContext.config.globalProperties.$clone
  const payload = {
    ...clone(model),
    id: Math.floor(Math.random() * 1000000),
    status: props?.statusGroups[0]?.statuses[0],
    status_id: props?.statusGroups[0]?.statuses[0].id,
    work_order_id: workorder.value?.id,

  }
  if (!workorder.value.id) {
    store.dispatch('fault_item/temporarysave', { data: payload }).then(() => {
    }).finally(() => {
      setTimeout(() => {
        isHydrating.value = false
      }, 300)
    });
  } else {
    store.dispatch('fault_item/updateOrCreate', payload).then(() => {
      getSummary()
    })
  }

}
const clseAssetDrawer = () => {
  assetDrawerOpen.value = false
}

function handleStatusChange(newStatus) {
  if (activeItem.status !== newStatus) {
    if (business_settings.value?.work_order_completion_status_id === newStatus.id) {
      confirmationModalFor.value = 'status';
      confirmationModalOpen.value = true
      selectedStatus.value = newStatus
    } else {
      activeItem.status = newStatus;
      activeItem.status_id = newStatus.id;
    }
  }
}

function closeConfirmationModal() {
  confirmationModalOpen.value = false
  selectedStatus.value = null
}
function confirmModalResult() {
  if (selectedStatus.value) {
    activeItem.status = selectedStatus.value;
    activeItem.status_id = selectedStatus.value.id;
    selectedStatus.value = null
  }
  confirmationModalOpen.value = false
}

onUnmounted(() => {
  activeId.value = null
})
onMounted(() => {
  if (!activeId.value && workorder.value.fault_items.length > 0) {
    activeId.value = workorder.value.fault_items[0].id;
  }

})

function getSummary() {
  if (!store.state.workOrderDetail?.data?.id) return;
  return store.dispatch('workOrderDetail/getSummary', { url: `/workorder-summary/${store.state.workOrderDetail?.data?.id}` }).then((res) => {
    return res;
  }).catch((error) => {
    console.log(error)
    store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
  })
}

const noteTextarea = ref(null)

function autoResize(e) {
  const el = e.target
  el.style.height = 'auto'
  el.style.height = el.scrollHeight + 'px'
}

watch(noteTextarea, () => {

  if (noteTextarea.value) {
    noteTextarea.value.style.overflow = 'hidden'
    noteTextarea.value.style.resize = 'none'
    autoResize({ target: noteTextarea.value })
  }

})
</script>
