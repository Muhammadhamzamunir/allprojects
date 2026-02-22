<template>
    <div v-if="!isLoading && statusGroups.length" class="flex gap-4 overflow-auto pb-2" @dragover="autoScrollHandler" @drop="stopAutoScroll">
        <draggable v-model="statusGroups" :disabled=true   class="flex gap-3 "  :style="{ height: remainingHeight + 'px' }" >
            <div v-for="group in statusGroups" :key="group.id"  :data-group-id="group.id" class="  h-full min-w-[355px] " :class="{'bg-blue-50': group.isDragging}" >
                <h3 class="font-semibold p-2 mb-3 rounded-md text-sm text-gray-900" :style="{backgroundColor : hexToRgba(group.color, 0.4)}">{{ (group.name) }}</h3>
                <draggable :disabled=true v-model="group.statuses"  group="statuses" class="flex gap-3  mt-1 h-[95%] pb-2"  :key="group.id + '-statuses'" >
                    <div v-for="(status, index) in group.statuses" :style="{ backgroundColor: status.isDragging ? hexToRgba(group.color, 0.9) : hexToRgba(group.color, 0.4),}"
                         @dragover.prevent="onWorkOrderDragOver(status)"
                         @drop="onWorkOrderDrop(status)"
                         :key="status.id"
                         :data-status-id="status.id"
                         class="flex rounded-md flex-col min-w-[355px] max-w-[355px] pt-1 pb-3">
                        <div class="flex items-center  divide-x-[0.125rem] divide-gray-600 ">
                            <h4 class="font-semibold p-2 pr-1.5  text-gray-900 text-sm">{{ (status.name) }}</h4>
<!--                            <span class="w-9  rounded-full bg-white px-2.5 py-0.5 text-center text-xs/5 font-medium whitespace-nowrap text-gray-600 ring-1 ring-gray-200 ring-inset" aria-hidden="true">{{ status.workorders.length }}</span> -->
                            <span class="pl-1.5 text-sm font-semibold leading-5 whitespace-nowrap text-gray-900" aria-hidden="true">{{ status.fault_items.length }}</span>
                        </div>
                      <div class="overflow-y-auto px-2 py-1 h-full w-full" :key="index" ref="scrollRefs" @scroll="handlePagniatedScroll(group.id,status.id, status.fault_items_pagination,index)" @dragover="autoScrollHandler" @drop="stopAutoScroll">
                        <draggable v-model="status.fault_items" group="workorders" class="space-y-2 rounded min-h-full" @end="OnWorkOrderDrag" :key="status.id + '-workorders'" >
                          <div v-for="fault_item in status.fault_items" @click="handleNavigate(fault_item)" :data-id="workorder.id" :key="workorder.id" @dragstart="onWorkOrderDragStart(workorder)" @dragend="onWorkOrderDragEnd(workorder)" :class="[workorder.isBeingDragged ? 'blur-sm': 'hover:ring-2 hover:ring-gray-200 relative']"   class="bg-white text-sm p-3 rounded-md shadow w-full min-h-full cursor-pointer">
                            <div class=" flex items-center justify-between">
                                 <div class="flex items-center">
                                   <h2  class="font-semibold  text-sm whitespace-nowrap text-gray-900">{{ (fault_item?.work_order?.type) }} - {{fault_item?.work_order?.uid}}</h2>
                                   <ExclamationTriangleIcon v-if="fault_item.quote?.need_attention" v-tooltip="'One or more inventory items in this work order requires attention.'"  class="h-5 w-5 text-red-600 "  />
                                   <ChevronDoubleUpIcon v-if="fault_item?.work_order?.priority.toLowerCase() === 'high'" v-tooltip="'High'"  :class="[' h-6 w-6 flex-shrink-0', fault_item?.work_order?.priority.toLowerCase() === 'high' ? 'text-red-600' : 'text-grey-400' ]" aria-hidden="true" />
                                 </div>
                                <div v-if="fault_item?.work_order?.due_date" class="flex whitespace-nowrap items-center text-sm text-gray-900">
                                    <ClockIcon :class="['mr-1.5 h-5 w-5 text-gray-400 flex-shrink-0']" aria-hidden="true" />
                                    {{ $dueDateAndTme(fault_item?.work_order?.due_date) }}
                                </div>
                           </div>
                            <div class=" flex items-center gap-1 mt-2">
                                <UserCircleIcon class="h-4 w-4  text-gray-400" aria-hidden="true" />
                                <h2 class="text-sm text-gray-900">{{fault_item?.work_order?.lead?.client?.clientable?.full_name}}</h2>
                            </div>
                            <div class=" flex items-center flex-wrap">
                                <WrenchIcon v-if="fault_item?.registry_breadcrumbs.length > 1 || workorder?.item_or_service?.service" class="h-4 w-4 mr-1 text-gray-400" aria-hidden="true" />
                                <div  v-if="fault_item?.registry_breadcrumbs.length" class=" text-gray-900 flex  gap-1" v-for="(item,key) in fault_item?.registry_breadcrumbs" :key="key">
                                  <span class="mr-1 whitespace-nowrap"> {{ (item.name) }}  </span>
                                </div>
                                <div v-else class="font-medium text-gray-800">
                                    {{fault_item?.service?.name}}
                                </div>
                                <span v-if="item_or_service?.taskType" class="flex whitespace-nowrap items-center rounded-md bg-gray-100 px-2 py-1  text-xs font-medium text-gray-600">{{workorder.item_or_service?.taskType?.name}}</span>
                            </div>
                              <div class="grid grid-cols-12 gap-1 text-sm text-gray-900">
                                  <div class="col-span-4 whitespace-nowrap ">Status:</div>
                                  <div class="col-span-8 whitespace-nowrap">
                                      <Listbox as="div" :key="fault_item.status" :model-value="fault_item.status" >
                                          <ListboxLabel class="sr-only">Change published status</ListboxLabel>
                                          <div class="relative">
                                              <div :class="`inline-flex divide-x divide-white rounded-md shadow-sm`">
                                                  <div class="inline-flex items-center gap-x-1.5 rounded-l-md bg-indigo-600 px-3 py-1 text-white shadow-sm" :style="{ backgroundColor: fault_item.status?.status_group?.color }">
                                                      <p class="text-xs font-semibold whitespace-nowrap">{{  (fault_item.status?.name) }} </p>
                                                  </div>
                                                  <ListboxButton @click.stop class="inline-flex items-center rounded-l-none rounded-r-md bg-indigo-600 p-1 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 focus:ring-offset-gray-50" :style="{ backgroundColor: fault_item.status?.status_group?.color }">
                                                      <span class="sr-only">Change published status</span>
                                                      <ChevronDownIcon class="h-5 w-5 text-white" aria-hidden="true" />
                                                  </ListboxButton>
                                              </div>
                                              <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                  <ListboxOptions
                                                      :class="[ 1 >= 3 ? 'bottom-full mb-2' : 'top-full mt-2',
                                                                    'absolute right-0 z-10 mt-2 w-48 origin-top-right divide-y divide-gray-200 rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none'
                                                                ]"
                                                      style="max-height: 250px; overflow-y: auto;">
                                                      <li v-for="(group, key) in   statusGroups" :key="key">
                                                          <h2 class="bg-gray-50 px-4 py-2 text-xs font-medium text-gray-900 cursor-default border-b border-gray-200">
                                                              {{ (group.name) }}
                                                          </h2>
                                                          <ul class="text-sm text-gray-800">
                                                              <ListboxOption as="template" v-for="(status, key) in workorder?.type === 'Workorder' ? group.statuses.filter(status => status.name !== 'scheduled').filter((i)=> i.status_group.groupable_type === 'work_order') : workorder?.type === 'Estimate' ? group.statuses.filter(status => status.name !== 'scheduled').filter((i)=> i.status_group.groupable_type === 'estimate') : group.statuses.filter(status => status.name !== 'scheduled')" :key="key" :value="status" v-slot="{ active, selected }">
                                                                  <li :class="[active ? 'bg-gray-200 cursor-pointer' : '', 'text-white select-none py-2 px-3 text-xs']"
                                                                      @click.stop="handleStatusChange(status, fault_item)">
                                                                      <div class="flex flex-col">
                                                                          <div class="flex justify-between">
                                                                              <span class="inline-flex items-center justify-center rounded-md bg-gray-400/10 px-2 py-0.5 text-xs font-normal ring-1 ring-inset ring-gray-400/20" :style="{ backgroundColor: group.color }">{{ (status.name) }}</span>
                                                                              <span v-if="fault_item.status.name === status.name" :class="active ? 'text-indigo-600' : 'text-indigo-600'">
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
                              </div>
                            <div class="grid grid-cols-12 gap-1 text-sm text-gray-900" v-if="fault_item?.asset_id">
                                <div class="col-span-4 whitespace-nowrap ">Serial Number:</div>
                                <div class="col-span-8 whitespace-nowrap">{{ fault_item?.serial_number }}</div>
                            </div>
                            <div class="grid grid-cols-12 gap-1 text-sm text-gray-900" v-if="fault_item?.work_order?.order_type">
                                <div class="col-span-4 whitespace-nowrap ">Order Type:</div>
                                <div class="col-span-8 whitespace-nowrap">{{ fault_item?.work_order?.order_type?.name }}</div>
                            </div>
                            <div class="grid grid-cols-12 gap-1 text-sm text-gray-900" v-if="fault_item?.location">
                                <div class="col-span-4 whitespace-nowrap ">Location:</div>
                                <div class="col-span-8 whitespace-nowrap">{{ fault_item?.location?.name }}</div>
                            </div>
                            <div class="grid grid-cols-12 gap-1 text-sm text-gray-900" >
                                <div class="col-span-4 whitespace-nowrap ">Total:</div>
                                <div class="col-span-8 whitespace-nowrap">{{ $formatAmount(fault_item?.work_order?.summary?.total || 0.00) }}</div>
                            </div>
                              <div class="grid grid-cols-12 gap-1 text-sm text-gray-900" >
                                <div class="col-span-4 whitespace-nowrap ">Balance:</div>
                                <div class="col-span-8 whitespace-nowrap" :class="[ (fault_item?.work_order?.summary?.balance)?.toFixed(2) != 0 ? 'text-red-500 font-semibold' : '']">{{ $formatAmount(fault_item?.work_order?.summary?.balance || 0.00) }}</div>
                             </div>
                              <div class="flex text-sm justify-between items-center ">
                                  <div class="text-sm mt-2" v-if="fault_item?.employee">
                                      <img v-tooltip="fault_item?.employee?.full_name" v-if="fault_item?.employee?.image " :src="fault_item?.employee?.image?.content " alt="" class="inline-flex object-cover h-5 w-5 items-center justify-center rounded-full bg-gray-500">
                                      <span v-tooltip="fault_item?.employee?.full_name" v-else-if="fault_item?.employee?.name_prefix || fault_item?.employee?.full_name" class="inline-flex h-5 w-5 p-1 items-center justify-center rounded-full bg-gray-500">
                                         <span class="text-xs leading-none text-white ">{{ fault_item?.employee?.name_prefix || 'WC' }}</span>
                                       </span>
                                  </div>
                                  <div v-if="fault_item.schedule_date" class="flex mt-2 whitespace-nowrap items-center text-sm text-gray-900">
                                      <CalendarDaysIcon :class="['mr-1.5 h-5 w-5 text-gray-400 flex-shrink-0']" aria-hidden="true" />
                                      {{ $timeFormat(fault_item?.schedule_date) }}
                                  </div>
                              </div>

                          </div>
                        </draggable>
                          <div v-if="isPaginationLoaderRunning[group.id]?.[status.id]" class="py-3 w-full bg-transparent flex justify-center items-center flex-col">
                              <Loader :isLoading="true" />
                          </div>
                      </div>
                    </div>
                </draggable>
            </div>
        </draggable>
    </div>
    <div v-if="statusGroups.length === 0 && !isLoading" class="text-center py-14">
        <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
        <h3 class="mt-2 text-sm font-semibold text-gray-900">No results found</h3>
        <p class="mt-1 text-sm text-gray-500">We couldn't find anything. Please try again.</p>
    </div>
    <div v-if="isLoading" class="py-64 w-full flex justify-center items-center border rounded-lg border-gray-100 flex-col min-h-64">
        <Loader :isLoading="isLoading" />
    </div>
    <ConfirmationModal  :open="confirmationModalOpen" :modalFor="confirmationModalFor" @confirm="cancelWorkOrder" @close="closeConfirmationModal"/>
</template>

<script setup>
import {ref, onMounted, inject, watch, onBeforeUnmount, computed, nextTick} from 'vue';
import { VueDraggableNext as Draggable } from 'vue-draggable-next';
import store from '../../store/index.js';
import {
    CalendarDaysIcon,
    ChevronDoubleUpIcon,
    ExclamationTriangleIcon,
    ClockIcon,
    ChevronDownIcon, CheckIcon
} from "@heroicons/vue/20/solid/index.js";
import {NoSymbolIcon, UserCircleIcon, WrenchIcon} from "@heroicons/vue/24/outline/index.js";
import router from "../../router/router.js";
import Loader from "../reuseable/Loader.vue";
import {Listbox, ListboxButton, ListboxLabel, ListboxOption, ListboxOptions} from "@headlessui/vue";
import ConfirmationModal from "../reuseable/ConfirmationModal.vue";
const setBreadcrumbs = inject('setBreadcrumbs');
const statusGroups = ref([]);
watch(() => store.state.statusGroup.data, (newData) => {
    statusGroups.value = newData.map(group => ({
        id: group.id,
        name: group.name,
        priority: group.priority,
        color: group.color,
        groupable_type: group.groupable_type,
        statuses: group.statuses.map(status => ({
            id: status.id,
            name: status.name,
            priority: status.priority,
            status_group: status.status_group,
            fault_items_pagination: status.fault_items_pagination,
            // workorders: (status.workorders || []).sort((a, b) => b?.display_index - a?.display_index)
            fault_items: (status.fault_items || [])
        }))
    }));
}, { immediate: true });
const isLoading = ref(false)
onMounted(() => {
    getStatusGroups();
});

function getStatusGroups() {
    isLoading.value = true
    const relationships = ['statuses.fault_items', 'statuses.estimates'];
    const groupable_types = ['work_order', 'estimate']
    const encodedRelationships = encodeURIComponent(JSON.stringify(relationships));
    const encodedGroupableType = encodeURIComponent(JSON.stringify(groupable_types));
    let  url=`/status-groups?with=${encodedRelationships}&groupable_type=${encodedGroupableType}&is_visible=true`
    store.dispatch('statusGroup/get', { url:url })
        .then(res => {})
        .catch(error => {
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        }).finally(()=> isLoading.value = false);
}
const pendingDrag = ref(null)

    function OnWorkOrderDrag(event) {
      const { item, from, to } = event;

        const dragged = item._underlying_vm_          // the work-order object

        if (!dragged) return

        // const workorderId = draggedWorkOrder.id;

          const fromStatusEl = from.closest('[data-status-id]')
          const toStatusEl   = to.closest('[data-status-id]')
          const fromStatusId = fromStatusEl ? +fromStatusEl.dataset.statusId : null
          const toStatusId   = toStatusEl   ? +toStatusEl.dataset.statusId   : null
          const children = Array.from(to.children)
          const ids      = children.map(c => +c.dataset.id)
          const ascIdx   = ids.indexOf(dragged.id)
          const descIdx  = ids.length - 1 - ascIdx

          const toStatusObj = statusGroups.value
              .flatMap(g => g.statuses)
              .find(s => s.id === toStatusId)

          if (toStatusObj && business_settings.value?.work_order_completion_status_id === toStatusObj.id) {

              pendingDrag.value = {
                  workorder : dragged,
                  fromGroupId  : +fromStatusEl.closest('[data-group-id]').dataset.groupId,
                  fromStatusId,
                  fromIdx : Array.from(from.children).findIndex(c => +c.dataset.id === dragged.id),
                  toGroupId  : +toStatusEl.closest('[data-group-id]').dataset.groupId,
                  toStatusId,
                  toIdx  : descIdx
              }

              confirmationModalFor.value = 'status'
              confirmationModalOpen.value = true
              return
          }
        updateWorkOrderStatus(dragged.id, toStatusId, descIdx)

    }
    function updateWorkOrderStatus(workorderId, statusId, newIndex) {
      let url = `/workorders/${workorderId}`;
      const data = {
        status_id: statusId,
        display_index: newIndex
      };

      store.dispatch('fault_item/faultItemExtras', { id: workorderId , data })
          .then((res) => {
              const updatedStatus = res.data.data.status;
              store.dispatch('notification/showSuccessNotification', { message: 'Work order status updated' }, { root: true });

              for (const group of statusGroups.value) {
                  for (const status of group.statuses) {
                      const workorder = status.fault_items.find(w => w.id === workorderId);
                      if (workorder) {
                          workorder.status = updatedStatus;
                          return;
                      }
                  }
              }
          })
          .catch(() => {
            store.dispatch('notification/showErrorNotification', { message: 'Failed to update status' }, { root: true });
          });
    }
function onWorkOrderDragStart(item) {
    item.isBeingDragged = true;
}

function onWorkOrderDragEnd(item) {
    item.isBeingDragged = false;
}

const onWorkOrderDragOver = (status) => {
    statusGroups.value.forEach(group => {
        group.statuses.forEach(stat => {
            stat.isDragging = false;
        });
    });
    status.isDragging = true;
};

const handleNavigate = (workorder) => {
    if(workorder?.uid?.includes('EST')){
        router.push({name: 'EstimateDetails', params: {id: workorder?.work_order?.id}, hash: `#${workorder?.id || ''}`});
    }else{
        router.push({name: 'WorkOrderDetails', params: {id: workorder?.work_order?.id}, hash: `#${workorder?.id || ''}`});
    }
}
const onWorkOrderDrop = (status) => {
    status.isDragging = false;
};

function hexToRgba(hex, opacity) {
    // Remove "#" if present
    hex = hex.replace('#', '');

    // Convert short hex to full
    if (hex.length === 3) {
        hex = hex.split('').map(c => c + c).join('');
    }

    const bigint = parseInt(hex, 16);
    const r = (bigint >> 16) & 255;
    const g = (bigint >> 8) & 255;
    const b = bigint & 255;

    return `rgba(${r}, ${g}, ${b}, ${opacity})`;
}

let autoScrollAnimationFrame = null;
const scrollDelta = { left: 0, top: 0 };
function autoScrollHandler(event) {
    const container = event.currentTarget;
    const rect = container.getBoundingClientRect();
    const sensitivity = 100; // pixels from the edge to start scrolling
    const speed = 5;       // pixels per animation frame (adjust for smoothness)

    // Determine horizontal scroll delta
    if (event.clientX - rect.left < sensitivity) {
        scrollDelta.left = -speed;
    } else if (rect.right - event.clientX < sensitivity) {
        scrollDelta.left = speed;
    } else {
        scrollDelta.left = 0;
    }

    // Determine vertical scroll delta
    if (event.clientY - rect.top < sensitivity) {
        scrollDelta.top = -speed;
    } else if (rect.bottom - event.clientY < sensitivity) {
        scrollDelta.top = speed;
    } else {
        scrollDelta.top = 0;
    }

    // Start the auto-scroll loop if not already started and if scrolling is needed
    if ((scrollDelta.left !== 0 || scrollDelta.top !== 0) && !autoScrollAnimationFrame) {
        autoScrollStep(container);
    }
}
function autoScrollStep(container) {
    // Update scroll position by the small delta values
    container.scrollLeft += scrollDelta.left;
    container.scrollTop += scrollDelta.top;

    // Continue the loop if scrolling is still needed
    if (scrollDelta.left !== 0 || scrollDelta.top !== 0) {
        autoScrollAnimationFrame = requestAnimationFrame(() => autoScrollStep(container));
    } else {
        cancelAnimationFrame(autoScrollAnimationFrame);
        autoScrollAnimationFrame = null;
    }
}
function stopAutoScroll() {
    if (autoScrollAnimationFrame) {
        cancelAnimationFrame(autoScrollAnimationFrame);
        autoScrollAnimationFrame = null;
    }
    // Reset deltas so that the auto-scroll loop does not restart unintentionally
    scrollDelta.left = 0;
    scrollDelta.top = 0;
}
const scrollRefs = ref([])
const isAPIInProgress = ref(false);
const isPaginationLoaderRunning = ref({});
function handlePagniatedScroll(group, status, pagniation,index){
    const el = scrollRefs.value[index]
    if (el) {
        const scrollBottom = el.scrollTop + el.clientHeight
        const scrollHeight = el.scrollHeight

        const buffer = 20
        if (scrollHeight - scrollBottom <= buffer) {
            if(pagniation.next_cursor && !isAPIInProgress.value){
                isAPIInProgress.value = true
                if (!isPaginationLoaderRunning.value[group]) {
                    isPaginationLoaderRunning.value[group] = {};
                }
                isPaginationLoaderRunning.value[group][status] = true;
                let url = `next/status-workorders?cursor=${pagniation.next_cursor}`
                store.dispatch('statusGroup/getNextRecords',{url: url, trackers: {group, status}}).catch(()=>{

                }).finally(()=>{
                    scrollUpSlightly(scrollRefs.value[index]);
                    isAPIInProgress.value = false
                    isPaginationLoaderRunning.value[group][status] = false;

                })
            }

        }
    }
}
function scrollUpSlightly(el, offset = 55) {
    if (el && el.scrollTop > offset) {
        el.scrollTop -= offset;
    }
}

const payment = (workorder) => {
    let payments = workorder.payments || []
    const balances = workorder?.balances || [];
    const totalBalance = balances.reduce((acc, balance) => acc + balance.amount, 0);
    const totalQuote = parseFloat(workorder?.quote?.total || 0);
    if (payments.length === 0) {
        return {
            'paid': 0.0,
            'balance': totalQuote
        }
    }

    const { deposit, total_payment , refund} = payments.reduce((acc, payment) => {
        if (payment.billing_type === 'deposit') {
            acc.deposit += payment.payment_amount;
        }
        else if(payment.billing_type === 'refund'){
            acc.total_payment -= payment.payment_amount;
            acc.refund += payment.payment_amount;
        }
        else {
            acc.total_payment += payment.payment_amount;
        }
        return acc;
    }, { deposit: 0.0, total_payment: 0.0 , refund: 0.0 });

    const balance =  (totalQuote - total_payment - deposit) ;

    return {
        deposit,
        paid: total_payment + deposit,
        balance,
        refund,
        totalBalance
    };
}

const remainingHeight = ref(0);

const calculateRemainingHeight = () => {
    const navbar = document.querySelector('.navbar'); // or '#navbar'
    const navbarHeight = navbar?.offsetHeight || 0;
    remainingHeight.value = window.innerHeight - navbarHeight - 120;
};

onMounted(() => {
    calculateRemainingHeight();
    window.addEventListener('resize', calculateRemainingHeight);
});

onBeforeUnmount(() => {
    window.removeEventListener('resize', calculateRemainingHeight);
});
const workorder = computed(() => store.state.workorder.data);
const prev_record = ref(null);
const confirmationModalOpen = ref(false);
const confirmationModalFor = ref('');
const handleStatusChange = (newStatus, row) => {
    if (row.status !== newStatus) {
        prev_record.value = { ...row, status: { ...row.status } };
        const data = {
            data: {...row},
            status: newStatus
        }
        handleUpdateStatus(data)
    }
}
const business_settings = computed(() => store.state.app.business_setting)
const handleUpdateStatus = async (data) => {
    let status = data.status.name;
    store.state.workorder.data = data.data
    store.state.workorder.data.status = data.status
    await nextTick();
    if(business_settings.value?.work_order_completion_status_id === data.status.id)
    {
        confirmationModalFor.value = status
        confirmationModalOpen.value = true
        return;
    }else{
        saveWorkOrder();
    }
};


const openConfirmationModal = () => {
    confirmationModalOpen.value = true
}
const closeConfirmationModal = () => {
    if (pendingDrag.value) {
        rollbackDrag()
        pendingDrag.value = null
    }
    confirmationModalOpen.value = false
}
function rollbackDrag () {
    const d = pendingDrag.value
    if (!d) return

    /* Remove from the destination column */
    const toGroup   = statusGroups.value.find(g => g.id === d.toGroupId)
    const toStatus  = toGroup?.statuses.find(s => s.id === d.toStatusId)
    const toIdx     = toStatus?.fault_items.findIndex(w => w.id === d.workorder.id)
    if (toIdx > -1) toStatus.fault_items.splice(toIdx, 1)

    /* Insert back into the source column */
    const fromGroup  = statusGroups.value.find(g => g.id === d.fromGroupId)
    const fromStatus = fromGroup?.statuses.find(s => s.id === d.fromStatusId)
    if (fromStatus)  fromStatus.fault_items.splice(d.fromIdx, 0, d.workorder)

    /* Force Vue to react */
    statusGroups.value = [...statusGroups.value]
}
function cancelWorkOrder(){
    if (pendingDrag.value) {
        const { workorder, toStatusId, toIdx } = pendingDrag.value
        updateWorkOrderStatus(workorder.id, toStatusId, toIdx)
        pendingDrag.value = null
    } else {
        saveWorkOrder()
    }
    confirmationModalOpen.value = false
}
function saveWorkOrder(){
    let url = `/workorders/${workorder.value.id}`;
    const data = {
        status_id: workorder.value.status.id,
    };
    store.dispatch('fault_item/faultItemExtras', {id: workorder.value.id, data}).then( (res) => {
        const updatedWo   = res.data.data
        const newStatus   = updatedWo.status
        const newGroupId  = newStatus.status_group.id
        const newStatusId = newStatus.id
        const updatedRecord = {
        ...prev_record.value,
        status: newStatus,
      };
        if (prev_record.value) {
            const oldGroupId  = prev_record.value.status.status_group.id
            const oldStatusId = prev_record.value.status.id

            const oldGroup  = statusGroups.value.find(g => g.id === oldGroupId || g.name === prev_record.value.status.status_group.name)
            const oldColumn = oldGroup?.statuses.find(s => s.id === oldStatusId)

            if (oldColumn) {
                const oldIdx = oldColumn.fault_items.findIndex(w => w.id === updatedRecord.id)
                if (oldIdx > -1) oldColumn.fault_items.splice(oldIdx, 1) // reactive
            }
        }
        const newGroup  = statusGroups.value.find(g => g.id === newGroupId || g.name === newStatus?.status_group?.name)
        const newColumn = newGroup?.statuses.find(s => s.id === newStatusId)
        if (newColumn) {
            newColumn.fault_items.unshift({ ...updatedRecord })
        }
        statusGroups.value = [...statusGroups.value]
        prev_record.value  = null
        store.dispatch('notification/showSuccessNotification', { message: `Status change Successfully` }, { root: true });
    }).catch((error)=>{
        console.log(error);
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    })
}


</script>


