<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30" @close="closeDrawer">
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
                                <form
                                    class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl">
                                    <div class="flex-1">
                                        <!-- Header -->
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle
                                                        class="text-base font-semibold leading-6 text-gray-900">{{ selectedItem?.name }}
                                                    </DialogTitle>
                                                    <p class="text-sm text-gray-500">Enter extra information for Item/Service.</p>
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
                                        <div  class="grid grid-cols-1 gap-x-6 gap-y-8 sm:max-w-full px-6 py-6 sm:grid-cols-6">
                                            <div class="sm:col-span-3">
                                                <label class="block text-sm font-medium text-gray-900">Quantity</label>
                                                <div class="flex items-center gap-2">
                                                    <input
                                                        type="number"
                                                        v-model.number="item.quantity"
                                                        class="block mt-3 w-full rounded-md border-0 py-1.5 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                    />
                                                </div>
                                            </div>
                                            <div class="sm:col-span-3" v-has-permission="'give-discount'">
                                                <label for="city" class="block text-sm font-medium leading-6 text-gray-900">Discount</label>
                                                <div class="mt-2.5">
                                                    <select name="discount" v-model="discount" autocomplete="discount" :class="['block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6']">
                                                        <option :value="null">None</option>
                                                        <option v-for="discount in discounts" :key="discount.id" :value="discount.id">{{ discount.name }}</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="sm:col-span-3">
                                                <div class="flex justify-between">
                                                    <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900">Tax Class</label>
                                                    <div class="relative flex gap-x-3">
                                                        <div class="flex h-6 items-center">
                                                            <input  @change="handleTaxableChange" :checked="item?.tax_data?.taxable" name="taxable" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                                        </div>
                                                        <div class="text-sm leading-6">
                                                            <label for="comments" class="font-medium text-gray-900">Taxable</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mt-2.5">
                                                   <select
                                                        name="tax"
                                                        v-model="tax"
                                                        :disabled="!item?.tax_data?.taxable"
                                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                        >
                                                        <option v-if="!item?.tax_data?.taxable" :value="null">None</option>
                                                        <option
                                                            v-for="(taxItem, index) in taxes"
                                                            :key="taxItem.id"
                                                            :value="{ id: taxItem.id, type: 'tax' }"
                                                        >
                                                            {{ taxItem.name }} - {{ taxItem.amount }}%
                                                        </option>
                                                        <optgroup
                                                            v-for="(taxItem, index) in taxes"
                                                            :key="'group-' + taxItem.id"
                                                            :label="`Tax Classes`"

                                                        >
                                                            <option
                                                            v-for="cls in taxItem.tax_class"
                                                            :key="cls.id"
                                                            :value="{ id: cls.id, type: 'class' }"
                                                            >
                                                            {{ cls.name }} - {{ cls.rate }}%
                                                            </option>
                                                        </optgroup>
                                                        </select>



                                                </div>
                                            </div>
                                            <div class="sm:col-span-3" >
                                                <label for="city" class="block text-sm font-medium leading-6 text-gray-900">Employee (Assigned)</label>
                                            <Listbox class="pr-2 pb-2" as="div" v-model="item.employee">
                                                <div class="relative mt-2">
                                                    <ListboxButton
                                                        class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                <span class="block truncate">{{ (item.employee?.full_name || 'None') }}</span>
                                                                <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                                    <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                                </span>
                                                    </ListboxButton>

                                                    <transition
                                                        leave-active-class="transition ease-in duration-100"
                                                        leave-from-class="opacity-100"
                                                        leave-to-class="opacity-0">
                                                        <ListboxOptions
                                                            class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                            <ListboxOption as="template" :value="null"
                                                                           v-slot="{ active, selected }">
                                                                <li
                                                                    :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                    <div class="flex items-center">
                                                            <span
                                                                :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{
                                                                    ('None') }}</span>
                                                                    </div>
                                                                    <span v-if="selected"
                                                                          :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                            <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                        </span>
                                                                </li>
                                                            </ListboxOption>
                                                            <ListboxOption as="template"
                                                                           v-for="(employee, key) in employees" :key="key"
                                                                           :value="employee" v-slot="{ active, selected }">
                                                                <li
                                                                    :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative group cursor-default select-none py-2 pl-3 pr-9']">
                                                                    <div class="flex items-center gap-2">
                                                                        <img v-if="employee?.image?.content " :src="employee?.image?.content " alt="" class="inline-flex object-cover h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                                                                        <span v-if="!employee?.image?.content " class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                                                                                 <span class="text-xs font-medium leading-none text-white p-1">{{employee?.name_prefix ?? 'WC' }}</span>
                                                                                </span>
                                                                        <div>
                                                                                     <span :class="[selected ? 'font-semibold' : 'font-medium', 'block truncate font-medium']">
                                                                                  {{(employee.full_name) }}
                                                                              </span>
                                                                            <p class=" text-xs text-gray-600 group-hover:text-white " :class="[active ? 'text-white': '']" aria-hidden="true">{{ (employee?.role?.name)}}</p>

                                                                        </div>
                                                                    </div>
                                                                    <span v-if="selected"
                                                                          :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                                                <CheckIcon class="h-5 w-5"
                                                                                           aria-hidden="true" />
                                                                            </span>
                                                                </li>
                                                            </ListboxOption>
                                                        </ListboxOptions>
                                                    </transition>
                                                </div>
                                            </Listbox>
                                            </div>

                                            <div class="sm:col-span-3">
                                                <label class="block text-sm font-medium leading-6 text-gray-900">Pricing Group</label>
                                                <select v-model="item.pricing_group_id" @change="handlePricingGroupChange" class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                   <option :value="null">None</option>
                                                    <option :value="group.id" v-for="(group, key) in pricingGroups" :key="key">{{group.name}}</option>
                                                </select>
                                            </div>
                                            <div class="sm:col-span-3">

                                                <label class="block text-sm font-medium text-gray-900">Unit Price</label>
                                                <div class="flex items-center gap-2">
                                                    <input
                                                        :disabled="item.pricing_group_id"
                                                        type="number"
                                                        v-model.number="item.price"
                                                        :class="item.pricing_group_id ? 'bg-gray-100 cursor-not-allowed' : ''"
                                                        class="block mt-3 w-full rounded-md border-0 py-1.5 px-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                    />
                                                </div>
                                            </div>
                                            <div class="sm:col-span-6 ">
                                                <label for="city" class="block text-sm font-medium leading-6 text-gray-900">Note</label>
                                                    <textarea rows="5"  name="note" id="note" v-model="item.note"  class="block mt-2.5 w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="Add your Note..." />
                                            </div>
                                            <div v-if="!$equal(item.category, 'service')" class="sm:col-span-6 flex justify-between ">
                                               <div>
                                                   <SwitchGroup as="div" class="flex items-center cursor-pointer" v-if="!$equal(item.category, 'miscellaneous')" v-has-permission="'create-special-orders'" >
                                                       <Switch  v-model="item.special_order" @click="handleSpecialOrderToggle"  :class="[item.special_order ? 'bg-indigo-600' : 'bg-gray-200', 'relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2']">
                                                           <span class="sr-only">Use setting</span>
                                                           <span :class="[item.special_order ? 'translate-x-5' : 'translate-x-0', 'pointer-events-none relative inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out']">
                                                              <span :class="[item.special_order ? 'opacity-0 duration-100 ease-out' : 'opacity-100 duration-200 ease-in', 'absolute inset-0 flex h-full w-full items-center justify-center transition-opacity']" aria-hidden="true">
                                                                <svg class="h-3 cursor-pointer w-3 text-gray-400" fill="none" viewBox="0 0 12 12">
                                                                  <path d="M4 8l2-2m0 0l2-2M6 6L4 4m2 2l2 2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                                </svg>
                                                              </span>
                                                              <span :class="[item.special_order ? 'opacity-100 duration-200 ease-in' : 'opacity-0 duration-100 ease-out', 'absolute inset-0 flex h-full w-full items-center justify-center transition-opacity']" aria-hidden="true">
                                                                <svg class="h-3 cursor-pointer w-3 text-indigo-600" fill="currentColor" viewBox="0 0 12 12">
                                                                  <path d="M3.707 5.293a1 1 0 00-1.414 1.414l1.414-1.414zM5 8l-.707.707a1 1 0 001.414 0L5 8zm4.707-3.293a1 1 0 00-1.414-1.414l1.414 1.414zm-7.414 2l2 2 1.414-1.414-2-2-1.414 1.414zm3.414 2l4-4-1.414-1.414-4 4 1.414 1.414z" />
                                                                </svg>
                                                              </span>
                                                             </span>
                                                       </Switch>
                                                       <SwitchLabel  as="span" class="ml-3 text-sm" >
                                                           <span class="font-medium text-gray-900">Special Order</span>
                                                           <span class="text-gray-500"> ( Item will be marked as Special Order )</span>
                                                       </SwitchLabel>
                                                   </SwitchGroup>
                                               </div>
                                                <Popover v-if="item.inventory?.serialized" class="relative inline-block px-4 text-left">
                                                    <PopoverButton :disabled="item.inventory?.serialized && item.special_order" :class="[item.inventory?.serialized && item.special_order ? 'opacity-50 cursor-not-allowed' : '']" class="group inline-flex justify-center text-sm font-medium text-gray-700 hover:text-gray-900 focus:outline-none">
                                                        <span>{{ 'Serial and Warranty' }}</span>
                                                        <span class="ml-1.5 rounded bg-gray-200 px-1.5 py-0.5 text-xs font-semibold tabular-nums text-gray-700">{{ checkedIds.length || 0 }}</span>
                                                        <ChevronDownIcon class="-mr-1 ml-1 h-5 w-5 flex-shrink-0 text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                                    </PopoverButton>

                                                    <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                                                        <PopoverPanel class="absolute max-h-56 overflow-y-auto right-0 z-10 mt-2 origin-top-right rounded-md bg-white p-4 shadow-2xl ring-1 ring-black ring-opacity-5 focus:outline-none">
                                                            <form class="space-y-4">
                                                                <div v-for="serial in withPreviousSelectedSerials(item)" :key="serial.id" class="flex items-center">
                                                                    <input
                                                                           :value="serial"
                                                                           v-model="checkedIds"
                                                                           type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" />
                                                                    <label :for="`filter-${serial.id}`" class="ml-3 whitespace-nowrap pr-2 text-sm font-medium text-gray-900">{{ serial.serial_number}}</label>
                                                                    <label :for="`filter-${serial.id}`" class="whitespace-nowrap text-sm font-normal text-gray-600">warranty until</label>
                                                                    <label :for="`filter-${serial.id}`" class="ml-1 whitespace-nowrap text-sm font-normal text-gray-600">{{ serial.warranty_date }}</label>
                                                                </div>
                                                            </form>
                                                        </PopoverPanel>
                                                    </transition>
                                                </Popover>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Action buttons -->
                                    <div class="flex-shrink-0 border-t border-gray-200 px-4 py-5 sm:px-6">
                                        <div class="flex justify-end space-x-3">
                                            <button type="button"
                                                class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                @click="closeDrawer">Cancel</button>
                                            <button type="button" @click="handleSubmit"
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
import {ref, watch, computed, reactive, nextTick} from 'vue'
import { cloneDeep } from 'lodash';
const props = defineProps(['open', 'selectedItem', 'from'  ])
const emit = defineEmits(['close','updatedSaleItem']);
import store from "../../store/index.js";
import {
    Dialog,
    DialogPanel,
    DialogTitle,
    Listbox,
    ListboxButton, ListboxOption, ListboxOptions,
    TransitionChild,
    TransitionRoot
} from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import {Switch, SwitchLabel, SwitchGroup, Popover, PopoverPanel, PopoverButton} from '@headlessui/vue'
import {CheckIcon, ChevronDownIcon, ChevronUpDownIcon} from "@heroicons/vue/20/solid/index.js";
import DeleteSaleItemModalComponent from "../reuseable/DeleteSaleItemModalComponent.vue";
import { getTimeLine } from '../../composables/WorkOrder/useFetchTimeLine.js';
const discounts = computed(() =>  store.state.discount.data );
const taxes = computed(() =>  store.state.tax.data );
let employees = computed(() => store.state.users.data);
const pricingGroups = computed((() => store.state.pricingGroup.data))
function initialStates() {
    return { id:null , name: '' ,special_order: false, discount_data: null, tax_data: null, note: '', employee: null, price:0 , quantity:0}
}

const previousTax = ref(null);
const item = reactive(initialStates())
const discount = ref(null)
const tax = ref(null)
const employee = ref('')
const serialSelections = reactive({});
const quantity = ref(0);
const price = ref(0);
const openDrawer = ref(false);
const selectedPricingGroupId = ref(null);


const closeDrawer = () => {
    emit('close');
    discount.value = null
    tax.value = null
    employee.value = ''
    checkedIds.value = []
    selectedPricingGroupId.value = null
    previousTax.value = null
}

const checkedIds = ref([]);
watch(() => props.selectedItem, (newVal, oldVal) => {
      Object.assign(item, newVal);
       if (newVal) {
           const selectedSerialIds = Array.isArray(newVal?.serial_numbers)
               ? newVal.serial_numbers.map((serial) => {
                   if (typeof serial === 'object' && serial !== null) {
                       return serial.id ?? serial.serial_number ?? serial;
                   }
                   return serial;
               })
               : [];

           const selectedSerialIdSet = new Set(
               selectedSerialIds.map((id) => (id != null ? String(id) : id))
           );

           checkedIds.value = (item?.inventory_item?.serial_numbers || []).filter((serial) => {
               const serialId = serial?.id ?? serial;
               return selectedSerialIdSet.has(String(serialId));
           });
       }
       discount.value = item.discount_data?.discount_id || null
        const taxData = newVal?.tax_data?.taxes?.[0] || newVal?.tax_data?.taxes?.["0"];
        if (taxData) {
            if (taxData.tax_class_id) {
            tax.value = { id: taxData.tax_class_id, type: 'class' };
            } else if (taxData.tax_id) {
            tax.value = { id: taxData.tax_id, type: 'tax' };
            } else {
            tax.value = null;
            }
        } else {
            tax.value = null;
        }
       employee.value = item.employee || null

       // console.log("Item Serials " + item);
       if (item?.inventory?.serialized && item.inventory_item?.serial_numbers.length > 0) {
           if (!serialSelections[item.id]) {
               serialSelections[item.id] = {};
           }
           // initializeDefaultSelection(item);
       }

})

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
    if (!i.deleted ) {   // ✅ skip current item completely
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

const handleSubmit = async () => {
  let finalTaxData = props.selectedItem.tax_data;

  if (tax.value && (
      tax.value.id !== props.selectedItem.tax_data?.taxes?.[0]?.tax_id &&
      tax.value.id !== props.selectedItem.tax_data?.taxes?.[0]?.tax_class_id
  )) {
    if (tax.value.type === 'class') {
      finalTaxData = {
        ...item.tax_data,
        taxes: [{
          tax_class_id: tax.value.id,
          tax_id: null,
        }]
      };
    } else {
      finalTaxData = {
        ...item.tax_data,
        taxes: [{
          tax_id: tax.value.id,
          tax_class_id: null,
        }]
      };
    }
  }
  item.discount_data = discount.value ? { discount_id: discount.value } : null;
  item.tax_data = tax.value ? finalTaxData : {
    'taxable': item.tax_data?.taxable ?? false,
    'taxes': [],
    'tax_amount': 0.0
  };
  item.employee_id = item.employee?.id ?? null;
  delete item.employee;
  item.serial_numbers = checkedIds.value?.map(s => (typeof s === 'object' ? s.id : s));

  if(props.from === 'sale'){
    store.dispatch('sale/updateItem', item);
    closeDrawer();
    return
  }
    await store.dispatch('quote/updateItem', item).then( (res) => {
        store.dispatch('workOrderDetail/updateFaultItem', res.data.data);
        closeDrawer();
        getTimeLine();
        getSummary();
    }).catch(error => {
        store.dispatch('notification/showErrorNotification', {message: 'Error updating item'}, { root: true });
    })
};


watch(()=>props.open, async (newVal, oldVal) => {
    if (newVal) {
        await Promise.all([store.dispatch('discount/getDiscounts'), store.dispatch('tax/getTaxes'),  getPricingGroups() ])
    }
})
function getPricingGroups(){
    store.dispatch('pricingGroup/getPricingGroups', { url: `/pricing-groups` }).then(() => {}).catch(()=>{
        store.dispatch('notification/showErrorNotification', {message: 'Error fetching pricing groups'}, { root: true })
    })
}
function handlePricingGroupChange(event) {
   const value = event.target.value === 'None' ? null : event.target.value;
   selectedPricingGroupId.value = value;
   if(value){
      const unitPrice = item?.inventory_item?.branch_inventory?.pricing_groups.find(group => group.pricing_group_id === value)?.price ?? price.value
      item.price = unitPrice ? parseFloat(unitPrice) : 0;
   }else{
        item.price = props.selectedItem.price ? parseFloat(props.selectedItem.price) : 0;
   }
}
function getSummary(){
    if(!store.state.workOrderDetail?.data?.id ) return;
   return store.dispatch('workOrderDetail/getSummary', { url: `/workorder-summary/${store.state.workOrderDetail?.data?.id}` }).then((res) => {
        return res;
    }).catch((error)=>{
        console.log(error)
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    })
}

watch(
    [()=>item.quantity, ()=> item.special_order],
    ([newQty, oldQty]) => {
        if (!props.selectedItem?.inventory?.serialized || !props.open) return;
        if (item.special_order) return;
        const desired = Math.abs(newQty);
        const currently = checkedIds.value.length;
        const pool = withPreviousSelectedSerials(props.selectedItem);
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
    },
    { immediate: false }
);
watch(checkedIds, (newVal) => {
    const isSerialized = props.selectedItem?.inventory?.serialized;
    if (!isSerialized) return;
    if (item.special_order) return;
    if (props.selectedItem?.inventory_item?.serial_numbers?.length === 0) return;
});

function handleSpecialOrderToggle(){
    nextTick(()=>{
        if(item.special_order){
            checkedIds.value = [];
        }
    })
}

function handleTaxableChange(e){
    const isChecked = e.target.checked
     item.tax_data.taxable = isChecked

    if (!isChecked) {
        previousTax.value = tax.value
        tax.value = null
    } else {
        if (previousTax.value) {
        tax.value = previousTax.value
        previousTax.value = null
        }else{
            tax.value = taxes.value[0]
        }
    }
}
</script>

