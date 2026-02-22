<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-40" @close="closeDrawer">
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
                                <form class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl"
                                      @submit.prevent="saveLead">
                                    <div class="flex-1">

                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle class="text-base font-semibold leading-6 text-gray-900">
                                                        {{ model.uid ? 'Item '+model.uid : ' Add Item / Service' }}
                                                    </DialogTitle>
                                                    <p class="text-sm text-gray-500">Add item / service details and issues for the work order.</p>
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
                                        <div class="relative mt-6 flex-1 px-4 sm:px-6">
                                                   <div class="mb-6">
                                                       <div v-if="formFields && formFields?.assets_other_information?.find((item)=> item.value === 'device_asset_information' )?.visible">
                                                            <div class="relative col-span-6 flex gap-x-3">
                                                                <div class="flex h-6 items-center">
                                                                    <input name="add_to_asset" v-model="faultItem.add_to_asset" type="checkbox"
                                                                           class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600 disabled:cursor-not-allowed disabled:opacity-50"
                                                                           :disabled="(faultItem?.id !== null && store.state.workorder.data.id) || is_asset_already_exists"
                                                                    />
                                                                </div>
                                                                <div class="text-sm leading-6">
                                                                    <label for="active" class="font-medium text-gray-900">Add to Asset Records</label>
                                                                    <p class="text-gray-500">When enabled, the asset will be  tracked.</p>
                                                                </div>
                                                            </div>
                                                            <div class="col-span-6 sm:flex sm:items-center sm:justify-between mt-6">
                                                                <div class="mt-3 sm:mt-0 w-full">
                                                                    <label for="desktop-search-candidate" class="block text-sm font-medium leading-6 text-gray-900 mb-2.5">Serial Number <span class="text-red-600 text-[15px]">*</span> </label>
                                                                    <div class="flex rounded-md shadow-sm">
                                                                        <div class="relative flex-grow focus-within:z-10" >
                                                                            <div class="relative" ref="popoverEmployee">
                                                                                <div class="flex">
                                                                                    <div class="flex-auto relative" >
                                                                                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                                                                            <MagnifyingGlassIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                                                        </div>
                                                                                        <input
                                                                                            type="text"
                                                                                            v-model="faultItem.serial_number"
                                                                                            @input="serialNumberSearchQuery = $event.target.value"
                                                                                            @focus="searchAssetFocused = true"
                                                                                            @blur="handleBlur"
                                                                                            class="hidden w-full rounded-l-md border-0 py-1.5 pl-10 text-sm leading-6 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:block"
                                                                                            placeholder="Search or Add new serial number..."
                                                                                            autocomplete="off"
                                                                                        />
                                                                                        <button
                                                                                            type="button"
                                                                                            class="absolute inset-y-0 right-0 flex items-center px-2 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                                                                                        >
                                                                                        <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                                                        </button>

                                                                                    </div>

                                                                                    <button
                                                                                        :disabled="isButtonDisabled"
                                                                                        @click="generateSerialNumber"
                                                                                        type="button"
                                                                                        class="relative -ml-px inline-flex items-center gap-x-1.5 rounded-r-md px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">
                                                                                        <PlusIcon class="-ml-0.5 h-5 w-5 text-gray-400" aria-hidden="true" /> Auto Generate
                                                                                    </button>

                                                                                </div>

                                                                                <div @scroll.passive="handleAssetScroll" ref="assetScrollContainer" v-if="filteredAssets?.length > 0 && !assetLoading" class="absolute z-10 mt-1 max-h-48 w-full   overflow-y-scroll rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                                    <div v-for="asset in filteredAssets.sort((a, b) => b.id - a.id)" :key="asset.id" @click="selectAsset(asset)" class="group flex justify-between select-none items-center rounded-md p-2 cursor-pointer  hover:bg-gray-100">

                                                                                        <div class="ml-3 h-8 flex items-center  ">
                                                                                            <div class=" inline-flex gap-1" v-for="(item,key) in asset?.directories">
                                                                                                <span v-if="key > 0"  class="mr-1 whitespace-nowrap"> {{ item.name }}  </span>
                                                                                            </div>
                                                                                            <span class="ml-2 pl-3 border-l border-gray-200 truncate text-gray-500 whitespace-nowrap">{{ asset?.serial_number }}</span>
                                                                                            <span class="ml-2 pl-3 border-l border-gray-200 truncate text-gray-500 whitespace-nowrap">{{ asset?.customer?.full_name }} <span v-if="asset?.customer?.business_name" class="ml-2 inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">{{asset?.customer?.business_name }}</span> </span>
                                                                                        </div>
                                                                                        <ChevronRightIcon class="ml-3 group-hover:block hidden h-6 w-6 flex-none text-gray-400" aria-hidden="true" />
                                                                                    </div>
                                                                                    <div v-if="assetPaginationLoading" class="py-2 w-full flex justify-center items-center flex-col " >
                                                                                        <Loader  :isLoading="assetPaginationLoading" />
                                                                                </div>
                                                                                </div>
                                                                                <div v-if="assetLoading" class="py-6 w-full flex justify-center items-center flex-col " :class="[assetLoading ? '' : 'min-h-48']">
                                                                                        <Loader  :isLoading="assetLoading" />
                                                                                </div>

                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                            </div>

                                                           <p v-if="serialNumberErrorMsg"  class="mt-2 text-sm text-red-600">Serial number is required.</p>
                                                           <div v-if="faultItem && oldAssets?.length > 0" class="relative col-span-6 my-6">
                                                               <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                                                   <div class="w-full border-t border-gray-300" />
                                                               </div>
                                                               <div class="relative flex justify-center">
                                                                   <span class="bg-white px-2 text-sm text-gray-500 "> Asset History</span>
                                                               </div>
                                                           </div>
                                                           <div v-if="faultItem && oldAssets?.length > 0" class="mt-2">
                                                               <div v-for="(data, key) in oldAssets" :key="key" class="ring-1 ring-gray-100 py-2 px-2 rounded-md mb-2 bg-gray-100">
                                                                   <div class="flex justify-between items-center">
                                                                       <div>
                                                                           <div v-if="data?.id" class="text-sm text-gray-800 leading-4">{{data?.type}} # {{ data?.uid }}
                                                                               <br/>
                                                                               <span class="text-sm text-gray-500">{{ new Date(data?.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' , hour: 'numeric', minute: 'numeric' }) }}, Balance: <span :class="[
                                                                                payment(data).balance == 0 ? 'font-normal text-gray-500' :
                                                                                'font-semibold text-red-500'
                                                                            ]">
                                                                             {{ $formatAmount(payment(data).balance || 0) }}
                                                                        </span> </span>
                                                                           </div>
                                                                       </div>
                                                                       <div class="flex gap-1">
                                                                           <div class="ml-2 inline-flex items-center">
                                                                               <div class="inline-flex items-center gap-x-1.5 rounded-md bg-indigo-600 px-3 py-1 text-white shadow-sm" :style="{ backgroundColor: data?.status?.status_group?.color }">
                                                                                   <p class="text-xs font-semibold">{{ data?.status?.name }}</p>
                                                                               </div>
                                                                           </div>
                                                                       </div>
                                                                   </div>
                                                               </div>
                                                           </div>

                                                                <div class="relative col-span-6 my-6" ref="scroll_ref">
                                                                    <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                                                        <div class="w-full border-t border-gray-300" />
                                                                    </div>
                                                                    <div class="relative flex justify-center">
                                                                    <span class="bg-white px-2 text-sm text-gray-500"> Device/Assets
                                                                        Information</span>
                                                                    </div>
                                                                </div>

                                                                <nav class="flex pb-6 w-full" aria-label="Breadcrumb">
                                                                    <ol role="list" class="flex items-center space-x-2 justify-between w-full">
                                                                        <div class="flex space-x-4 flex-wrap max-w-[75%]">
                                                                            <li v-for="(page, key) in directories" :key="key" >
                                                                                <div class="flex items-center cursor-pointer" @click="handleNavigation(page)">
                                                                                    <ChevronRightIcon v-if="key > 0" class="h-4 w-4 flex-shrink-0 text-gray-400" aria-hidden="true" />
                                                                                    <a :class="[' text-xs font-medium hover:text-gray-700', page.current ? 'text-gray-900' : 'text-gray-500', key>0 ?'ml-2':'']" :aria-current="page.current ? 'page' : undefined">{{ page.name }}</a>
                                                                                </div>
                                                                            </li><span class="text-red-600 text-[15px] relative -left-2 -mt-1">*</span>
                                                                        </div>
                                                                        <input type="search" placeholder="Search..." v-model="query"     @input="searchAssets"   class="w-36 rounded-md border-0 py-1.5 pl-3 text-sm leading-6 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:block">
                                                                    </ol>
                                                                </nav>

                                                                <div class="flex-none text-center max-h-96 overflow-y-scroll py-3 px-2" v-if="!selectedRegistery">
                                                                    <ul role="list" class="grid grid-cols-1 gap-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3">
                                                                        <li @click="openRegistryDrawer"  class="col-span-1 flex flex-col cursor-pointer divide-y divide-gray-200 rounded-lg bg-white text-center shadow-lg hover:ring-2 hover:ring-indigo-500">
                                                                            <div class="flex flex-1 flex-col p-2 ">
                                                                                <PlusIcon class="mx-auto h-12 w-12 flex-shrink-0 text-gray-400" aria-hidden="true" />
                                                                                <h3 class="mt-2 text-sm font-medium">Create New</h3>
                                                                            </div>
                                                                        </li>
                                                                        <li   :class="[finalSelectedRegistery?.id===registory.id ? 'ring-2 ring-indigo-500':'']" @click="()=> handleRegisteryClick(registory)"  v-for="registory in filteredRegisteries.sort((a,b)=>a.name.localeCompare(b.name))" :key="registory.id" class="col-span-1 flex flex-col cursor-pointer divide-y divide-gray-200 rounded-lg bg-white text-center shadow-lg hover:ring-2 hover:ring-indigo-500">
                                                                            <div class="flex flex-1 flex-col p-2 ">
                                                                                <img class="mx-auto h-16 w-16 flex-shrink-0 rounded object-contain overflow-clip"  :src="registory.image?.content ?? placeholderImage" alt="" />
                                                                                <h3 class="mt-2 text-sm font-medium">{{ registory.name }}</h3>
                                                                            </div>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                                <div class="flex-none text-center max-h-96 overflow-y-scroll py-3 px-2" v-if="selectedRegistery">

                                                                    <ul role="list" class="grid grid-cols-1 gap-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3">
                                                                        <li v-if="directories.length < 5" @click="openRegistryDrawer"  class="col-span-1 flex flex-col cursor-pointer divide-y divide-gray-200 rounded-lg bg-white text-center shadow-lg hover:ring-2 hover:ring-indigo-500">
                                                                            <div class="flex flex-1 flex-col p-2 ">
                                                                                <PlusIcon class="mx-auto h-12 w-12 flex-shrink-0 text-gray-400" aria-hidden="true" />
                                                                                <h3 class="mt-2 text-sm font-medium">Create New</h3>
                                                                            </div>
                                                                        </li>
                                                                        <li v-for="registory in (selectedRegistery?.children.filter(child =>
                                                                                                                                    query === '' || child.name.toLowerCase().includes(query.toLowerCase()))).sort((a,b)=>a.name.localeCompare(b.name))"
                                                                            :key="registory.id"
                                                                            @click="handleRegisteryClick(registory)"
                                                                            :class="[finalSelectedRegistery?.id===registory.id ? 'ring-2 ring-indigo-500':'']"
                                                                            class="col-span-1 flex flex-col cursor-pointer divide-y divide-gray-200 rounded-lg bg-white text-center shadow-lg hover:ring-2 hover:ring-indigo-500">
                                                                            <div class="flex flex-1 flex-col p-2">
                                                                                <img class="mx-auto h-16 w-16 flex-shrink-0 rounded object-contain overflow-clip"  :src="registory.image?.content ?? placeholderImage" alt="" />
                                                                                <h3 class="mt-2 text-sm font-medium">{{ registory.name }}</h3>
                                                                            </div>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                                <p v-if="errorMsg"  class="mt-2 text-sm text-red-600">Please select an item.</p>
                                                            </div>
<!--                                                       <div v-if="formFields && formFields?.assets_other_information?.find((item)=> item.value === 'service_information' )?.visible">-->
<!--                                                           <div class="relative col-span-6 my-6">-->
<!--                                                               <div class="absolute inset-0 flex items-center" aria-hidden="true">-->
<!--                                                                   <div class="w-full border-t border-gray-300" />-->
<!--                                                               </div>-->
<!--                                                               <div class="relative flex justify-center">-->
<!--                                                                   <span class="bg-white px-2 text-sm text-gray-500 "> Service Information</span>-->
<!--                                                               </div>-->
<!--                                                           </div>-->
<!--                                                           <MultiSelectTagInputWithId title="Service Detail" :dontShowtitle="false" :data="services" :activeItemsList="selectedService" @selectedItems="selectService" @removeItem="removeSelectedService"/>-->
<!--                                                       </div>-->

                                                            <div class="relative col-span-6 my-6">
                                                                <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                                                    <div class="w-full border-t border-gray-300" />
                                                                </div>
                                                                <div class="relative flex justify-center">
                                                                    <span class="bg-white px-2 text-sm text-gray-500 "> Other Information</span>
                                                                </div>
                                                            </div>
                                                            <div class="flex-none">
                                                                <div class="mt-4">
                                                                    <FormKit type="form" ref="assetDetailForm" @submit="handleSave" :submit-attrs="{ inputClass: '$reset hidden',wrapperClass: '$reset hidden', outerClass: '$reset hidden' }" :messages-class="'$reset hidden'" >
                                                                    <DynamicFormFieldsComponent :isDrawer="true" :formFields="formFields?.assets || []" :groupValues="temporary_service_dynamic_attributes" @update:groupValues="temporary_service_dynamic_attributes = $event"></DynamicFormFieldsComponent>
                                                                    </FormKit>
                                                                </div>
                                                            </div>
                                                    </div>
                                                    </div>
                                                    </div>

                                                    <!-- Action buttons -->
                                      <div class="flex-shrink-0 border-t border-gray-200 px-4 py-5 sm:px-6">
                                    <div class="flex justify-end space-x-3">
                                        <button type="button"
                                                class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                @click="closeDrawer">Cancel</button>
                                        <button type="submit" @click="triggerValidationsAndSave"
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
    <RegisteryDrawer :open="registryDrawerOpen" :registeryType="registeryType" :selectedRegisteryParentIDs="selectedRegisteryParentIDs" @close="closeRegistryDrawer" @createdItem="createdItem"/>
</template>

<script setup>
import {ref, computed, watch, reactive, nextTick, onMounted} from 'vue'
const placeholderImage = new URL('../../assets/businessLogo.jpg', import.meta.url).href;
import {
    Dialog,
    DialogPanel,
    DialogTitle,
    TransitionChild,
    TransitionRoot
} from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import { PlusIcon } from '@heroicons/vue/20/solid'
import store from "../../store/index.js";
import {
    ChevronUpDownIcon
} from "@heroicons/vue/24/outline/index.js";
import { ChevronRightIcon, MagnifyingGlassIcon} from "@heroicons/vue/20/solid/index.js";
import RegisteryDrawer from "../settings/components/Registery/RegisteryDrawer.vue";
import DynamicFormFieldsComponent from "../reuseable/form/DynamicFormFieldsComponent.vue";
import {FormKit} from "@formkit/vue";
import Loader from "../reuseable/Loader.vue";
const placeholderInventoryLogo = new URL('../../assets/businessLogo.jpg', import.meta.url).href;
const query = ref('')
const registeries = computed(() => store.state.registery.data.filter((item) => item.registry_type === 'asset'));
const services = computed(() => store.state.inventory.data.filter((item) => item.type === 'service'));
const faultItemNextPage = computed(() => store.state.assets.faultItemNextPage);
const serialNumberErrorMsg = ref(false);
const asset_locations = computed(() => store.state.asset_locations.data)
const selectedRegistery = ref(null);
const errorMsg = ref(false)
const selectedIssuesList = ref([])
const selectedAccessoriesList = ref([])
const registryDrawerOpen = ref(false)
const selectedRegisteryParentIDs = ref(null)
const registeryType = ref(null)
const selectedService = ref([]);
const oldAssets = computed(() => {
    const workOrders = faultItem.value?.work_orders;
    const currentWorkOrderUid = store.state.workorder?.data?.uid;

    if (!workOrders?.length) return [];
    return workOrders
        .filter(ref => ref?.uid !== currentWorkOrderUid).sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
        .slice(0, 3);
});

// onMounted(async ()=>{
//     await Promise.all([ getRegistery(), getIssues(), getAccessories() ]);
// })

 function openRegistryDrawer(reg){

     registryDrawerOpen.value = true
     registeryType.value =
         directories.length === 1 ? 'group' :
         directories.length === 2 ? 'brand' :
         directories.length === 3 ? 'model' :
         directories.length === 4 ? 'variant' :
                         'group';

     selectedRegisteryParentIDs.value= {
         value:{
             'selectGroupParent': directories[1]?.id,
             'selectedModelParent': directories[2]?.id,
             'selectedVariantParent': directories[3]?.id
         }
     }
     emit('close');
 }
 function closeRegistryDrawer(){
     registryDrawerOpen.value = false
     selectedRegisteryParentIDs.value = null
     registeryType.value = null
     emit('reOpen')
 }
 function createdItem(){
     getRegistery()

 }
function getRegistery(){
    store.dispatch('registery/getRegistery').then((res)=>{}).catch((error)=>{
        console.log(error)
        store.dispatch('notification/showErrorNotification', { message: 'Something Went Wrong' }, { root: true });
    })
}

function getAssetLocations(){
    store.dispatch('asset_locations/get')
}

const props = defineProps(['open','fault_item'])
const emit = defineEmits(['close', 'reOpen']);
let employees = computed(() => store.state.employee.data)
const directories = reactive([
    {
        id:null,
        name: 'Group',
        current: true,
        value:registeries.value
    },

]);
function initialStates(){
    return {
        id: null,
        uid: null,
        type: 'individual',
        first_name: null,
        last_name: null,
        full_name:null,
        store_credits: false,
        business_name: null,
        email: null,
        phone: null,
        secondary_phone: null,
        address: '',
        city: '',
        state: '',
        country: '',
        post_code: null,
    }
}

let model = reactive(initialStates());
const formFields = computed(() => store.state.formCustomization.formFields?.dynamic_attributes)
const temporary_service_dynamic_attributes = ref(null);
const service_dynamic_attributes = computed({
    get() {
        return store.state.workorder.data.dynamic_attributes.assets;
    },
    set(value) {
        store.state.workorder.data.dynamic_attributes.assets = value;
    }
});
const closeDrawer = () => {
    emit('close');
    errorMsg.value = false
    serialNumberErrorMsg.value = false
    finalSelectedRegistery.value = null
    selectedService.value = []
    serialNumberSearchQuery.value = ''
    selectedRegistery.value = null
    // temporary_service_dynamic_attributes.value = null
    faultItem.value = initialState()
    directories.length = 1
    filteredAssets.value = []

}
watch(() => props.open, async (newVal, oldVal) => {
    if (newVal === true) {
        temporary_service_dynamic_attributes.value = {...service_dynamic_attributes.value}
        await Promise.all([
            getRegistery() , getIssues(), getServices()
        ]);
         selectRegisteriesOnMounted()
    }
});


watch(registeries,async (newVal,oldVal)=>{
    // selectRegisteriesOnMounted()
    finalSelectedRegistery.value=null
    const prevDirectories = [...directories];
    directories.splice(0, directories.length, {
        id: null,
        name: 'Group',
        current: true,
        value: newVal
    });
    await setDirectories(store.state.workorder.data.item_or_service?.directories ?? prevDirectories);
})

async function selectRegisteriesOnMounted(){
    if(store.state.workorder.data.item_or_service){
        finalSelectedRegistery.value=null
        directories.splice(0, directories.length);
        directories.push({
            id: null,
            name: 'Group',
            current: true,
            value: registeries.value
        })
        await  setDirectories(store.state.workorder.data.item_or_service?.directories??[])
    }
}
function removeAttr(attr){
    attr.value = ''
    attr.show = false
}

const storeFaultItem = computed(() => store.state.workorder.data.item_or_service)

const task_types = computed(() => store.state.workorder.task_types)
const issues = computed(() => store.state.issues.data)

const otherAttr = ref(null);
function initialState() {
    return {
        id: null,
        type: 'asset',
        asset: {
            id: null,
            registry_id:null
        },
        service: {
            id: null,
        },
        serial_number:null,
        registry: null,
        add_to_asset: false,
        pre_payment_amount: 0.0,
        is_pre_payment_paid: false,
        task_type_id : null,
        work_orders: [],
    };
}

const faultItem = ref(initialState());

watch(() => props.fault_item, (newVal) => {
    faultItem.value = newVal ? JSON.parse(JSON.stringify(newVal)) : initialState();
    faultItem.value.add_to_asset = newVal?.add_to_asset;
    selectedIssuesList.value=newVal?.issues || [];
    selectedAccessoriesList.value= newVal?.accessories || [];
});

watch(() => faultItem.value.add_to_asset, async (newVal, oldVal) => {
    if (!newVal) {
        faultItem.value.asset = {
            id: null,
            serial_number:null,
            registry_id:null
        }
        serialNumberErrorMsg.value= false
    }
});

const addOtherAttributes = () => {
    faultItem.value.attributes.other.attributes[otherAttr.value] = { name:otherAttr.value, value:'', show:true}
    otherAttr.value = null
}
const tabs = ref([
    { name: 'Item', href: '#', current: true },
    { name: 'Service', href: '#', current: false },

]);
const validation_errors = ref({});
function switchTab(event) {
    const selectedTabName = event.target.value;
    setCurrentTab(selectedTabName);
}

function setCurrentTab(selectedTabName) {
    tabs.value.forEach(tab => {
        tab.current = (tab.name === selectedTabName);
    });
}

const filteredRegisteries = ref([]);
function searchAssets(){
    if (query.value===''){
        filteredRegisteries.value= registeries.value
    }
    else {
        if(!selectedRegistery.value){
            filteredRegisteries.value = registeries.value.filter((registery) => {
                const searchQuery = query.value.toLowerCase();
                const nameMatch = registery.name.toLowerCase().includes(searchQuery);
                return nameMatch ;
            })
        }else{
            filteredRegisteries.value = selectedRegistery.value?.children.filter((registery) => {
                const searchQuery = query.value.toLowerCase();
                const nameMatch = registery.name.toLowerCase().includes(searchQuery);
                return nameMatch ;
            })
        }
    }
}

watch(registeries,(newVal,oldVal)=>{
    filteredRegisteries.value=newVal
})

watch(selectedRegistery,async (newVal,oldVal)=>{
   Object.assign(directories,[...directories.map((dir)=>({...dir,current:false})), {
       id:newVal?.id || null,
       name: newVal?.name || 'Group',
       current: true,
       type:newVal?.type,
       value:newVal
   }])
    await nextTick()

})
watch(formFields,(newVal)=>{
    getIssues()
})
function getIssues(){
    const issuesInputExist = formFields.value?.assets.find((item)=>  item.type === 'issues');
    if(issuesInputExist && issues.value.length ===0 && issuesInputExist.catalog_id){
        store.dispatch('issues/getIssues', {url: `/issues?catalog_id=${issuesInputExist.catalog_id}`});
    }
}
function handleBlur(){
    setTimeout(() => {
        searchAssetFocused.value = false;
    }, 250);
}
//Todo: Refactor this code
async function handleRegisteryClick(registory){
    if(finalSelectedRegistery.value!= null && registory?.children.length > 0){
        finalSelectedRegistery.value=null
        directories.pop();
        await nextTick();
        selectedRegistery.value=registory
        return
    }
    if(registory?.children.length > 0){
        selectedRegistery.value=registory
    }else{
       if(finalSelectedRegistery.value===null){
           Object.assign(directories,[...directories.map((dir)=>({...dir,current:false})), {
               id:registory?.id || null,
               name: registory?.name || 'Group',
               current: true,
               type:registory?.type,
               value:registory
           }])
           finalSelectedRegistery.value=registory
       }else{
           if (directories.length > 0) {
               directories[directories.length - 1] = {
                   id:registory?.id || null,
                   name: registory?.name || 'Group',
                   type:registory?.type,
                   current: true,
                   value:registory
               };
           }
           finalSelectedRegistery.value=registory
        }
    }
    query.value=''
}
const finalSelectedRegistery  = ref(null)
function handleNavigation(page){
    const index = directories.findIndex((dir) => dir.name === page.name);
    if(directories.length>1 && index !== directories.length - 1){
        if(finalSelectedRegistery.value &&  index === directories.length - 2){
            finalSelectedRegistery.value=null
            directories.pop()
            return
        }
        if (index !== -1 ) {
             const newDirectories = directories.slice(0, index );
             directories.splice(0, directories.length, ...newDirectories);
        }
        if(page.name==='Group'){
            if(!selectedRegistery.value){
                Object.assign(directories,[{
                    id:null,
                    name: 'Group',
                    current: true,
                    type:'group',
                    value: registeries.value
                }])
            }
            selectedRegistery.value = null
            filteredRegisteries.value= registeries.value
        }else{
            selectedRegistery.value = page.value;
        }
        query.value=''
        finalSelectedRegistery.value=null
    }

}

watch(finalSelectedRegistery,(newVal,oldValue) => {
    if(newVal) errorMsg.value =  false
})
const scroll_ref = ref(null);
const pre_deposit = ref(0)
function handleSave() {
     const is_visible =  formFields.value?.assets_other_information?.find((item)=> item.value === 'device_asset_information' )?.visible
      if(!faultItem.value.add_to_asset && is_visible){
          scroll_ref.value?.scrollIntoView({ behavior: "smooth", block: "center" });
          serialNumberErrorMsg.value= false
      }
    if(is_visible  && (faultItem.value.serial_number === '' || faultItem.value.serial_number=== null)){
        scroll_ref.value?.scrollIntoView({ behavior: "smooth", block: "center" });
        serialNumberErrorMsg.value= true
    }
    else  if (is_visible && finalSelectedRegistery.value === null) {
        scroll_ref.value?.scrollIntoView({ behavior: "smooth", block: "center" });
        errorMsg.value = true;
    } else {

        service_dynamic_attributes.value = formFields.value?.assets.reduce((acc, item) => {
            const label = item.label;
            acc[label] = temporary_service_dynamic_attributes.value[label] || null;
            return acc;
        }, {}) || {};

        faultItem.value = {
            ...faultItem.value,
            pre_payment_amount: service_dynamic_attributes.value?.['Deposit'] || 0.0,
            asset: is_visible ?
            { id: faultItem.value?.asset?.id ?? null,
                registry: finalSelectedRegistery.value} : { id: null,
                serial_number:null,
                registry_id:null
            },
            directories :is_visible ? directories.map((dir) => ({id: dir.id, name: dir.name, type: dir.type})) : [{id:null, name: 'Group', current: true, value: null},],
            add_to_asset: is_visible ?  faultItem.value.add_to_asset :  false,
            type:'asset',
            task_type_id : null,
            service : {id: service_dynamic_attributes.value?.['Service Detail']?.length > 0 ?  service_dynamic_attributes.value?.['Service Detail'][0] : null,},
            location: service_dynamic_attributes.value?.['Location']?.length > 0 ? {id : service_dynamic_attributes.value?.['Location'][0]} : null
        };
        const customerId = store.state.workorder.data.lead?.id ?? null;

        let assetCustomer = null;
        if (!customerId && faultItem.value.id) {
            assetCustomer = assets.value.find((f)=> f.id === faultItem.value.id )?.lead;
            store.dispatch('workorder/applyCustomer', assetCustomer);
        }

        store.dispatch('workorder/applyFaultItem', faultItem.value).then(() => {


        })
        closeDrawer()
    }
}
const searchedAssetSerial = ref(null)
const assetLoading = ref(false)
const assets = computed(() => store.state.assets.faultItems || []);
const searchAssetFocused=ref(false)
watch(searchAssetFocused,(newVal)=>{
    if(newVal){
        getAssets(`/fault-items?client_id=${store.state.workorder.data.lead?.client?.id || ''}&query=${faultItem.value.serial_number ?? ''}`)
    }
})
async function getAssets(query = null) {
    assetLoading.value = true;

    const defaultQuery = `/fault-items?client_id=${store.state.workorder.data.lead?.client?.id || ''}`;
    const url = query ?? defaultQuery;

    await store.dispatch('assets/getFaultItems', { url })
        .finally(() => {
            assetLoading.value = false;
        });
}
const serialNumberSearchQuery = ref('');
// const filteredAssets = computed(() => {
//     if (serialNumberSearchQuery.value !== '') serialNumberErrorMsg.value = false;
//     return assets.value
// });
const filteredAssets = computed(() => {
    if (serialNumberSearchQuery.value !== '') serialNumberErrorMsg.value = false;

    const searchQuery = serialNumberSearchQuery.value.toLowerCase();
    const customerId = store.state.workorder.data.lead?.customer?.id;

    if (searchQuery === '') {
        return searchAssetFocused.value
            ? (customerId ? assets.value.filter(asset => asset.customer.id === customerId) : assets.value)
            : [];
    }
    // return assets.value
    return assets.value.filter(asset => {
        const serial = asset?.serial_number || '';
        const serialMatch = serial.toLowerCase().includes(searchQuery);
        return customerId ? serialMatch && asset.customer.id === customerId : serialMatch;
    });
});

let debounceTimeout = null;
watch(serialNumberSearchQuery, (newVal) => {
    clearTimeout(debounceTimeout);
    debounceTimeout = setTimeout(() => {
        const url = `/fault-items?client_id=${store.state.workorder.data.lead?.client?.id || ''}&query=${newVal}`;
        getAssets(url);
    }, 560);
});

function generateSerialNumber() {
    const randomNumber = Math.floor(Math.random() * 10000);
    const timestampInSeconds = Math.floor(Date.now() / 1000);
    faultItem.value.serial_number = `${timestampInSeconds}${randomNumber}`;
    serialNumberSearchQuery.value = '';
    serialNumberErrorMsg.value = false;
}
const isButtonDisabled = computed(() => {
    return assets.value.some(asset => asset?.serial_number && asset?.serial_number === faultItem.value?.serial_number);
});
watch(isButtonDisabled, (newVal, oldValue) => {
    if (newVal === false) {
        selectedRegistery.value=null
        finalSelectedRegistery.value=null
        faultItem.value.asset = {
            id: null,
            registry_id: null
        };
        directories.splice(0, directories.length+1);

        temporary_service_dynamic_attributes.value['Location'] = null;
        faultItem.value.location = null;
        faultItem.value.id = null;
        faultItem.value.work_orders = [];
        faultItem.value.asset = null;
    }
})
async function selectAsset(asset) {
   console.trace('Function triggered');
    faultItem.value.id = asset?.id;
    faultItem.value.asset = asset?.asset
    faultItem.value.work_orders  = asset.work_orders
    finalSelectedRegistery.value=null
    faultItem.value.serial_number = asset?.serial_number;
    serialNumberSearchQuery.value = '';
    directories.splice(0, directories.length);
    temporary_service_dynamic_attributes.value['Location'] = [asset.location?.id]
    faultItem.value.location = asset.location;
    directories.push({
        id: null,
        name: 'Group',
        current: true,
        value: registeries.value
    });
    await nextTick();
    await setDirectories(asset?.directories)
}

const fault_items= computed(()=>store.state.workorder.data.item_or_service)
async function setDirectories(directories = []){
    for (const dir of directories) {
        if (dir.id && dir.type === 'group') {
            handleRegisteryClick(registeries.value.find((reg) => reg.id === dir.id))
            await nextTick();
        }
        if (dir.id && dir.type === 'brand') {
            handleRegisteryClick(selectedRegistery.value?.children?.find((reg) => reg.id === dir.id))

            await nextTick();
        }
        if (dir.id && dir.type === 'model') {
            handleRegisteryClick(selectedRegistery.value?.children?.find((reg) => reg.id === dir.id))

            await nextTick();
        }
        if(dir.id && dir.type==='variant'){
            handleRegisteryClick(selectedRegistery.value?.children?.find((reg)=>reg.id===dir.id))
            await nextTick();
        }
    }
}

function getServices(){
    store.dispatch('inventory/searchInventoryPage')
}
const assetDetailForm = ref(null);

async function triggerValidationsAndSave(){
    const node = assetDetailForm.value.node;
    await node.submit();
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
            acc.total_payment += payment.payment_amount;
            acc.refund += payment.payment_amount;
        }
        else {
            acc.total_payment += payment.payment_amount;
        }
        return acc;
    }, { deposit: 0.0, total_payment: 0.0 , refund: 0.0 });

    const balance =  (totalQuote - total_payment - deposit).toFixed(2) ;

    return {
        deposit,
        paid: total_payment + deposit,
        balance,
        refund,
        totalBalance
    };
}
const assetScrollContainer = ref(null);
const assetPaginationLoading = ref(false);
const handleAssetScroll = () => {
    const el = assetScrollContainer.value;
    if (!el || assetPaginationLoading.value) return;
    const nearBottom = el.scrollTop + el.clientHeight >= el.scrollHeight - 20;
    if (nearBottom && faultItemNextPage.value) {
        assetPaginationLoading.value = true;
       store.dispatch('assets/getFaultItems', { url: faultItemNextPage.value })
        .finally(() => {
            assetPaginationLoading.value = false;
        });
    }
}
const is_asset_already_exists = computed(() => {
    return faultItem.value?.asset?.id
});
watch(is_asset_already_exists, (newVal, oldValue) => {

    if (newVal) {
        faultItem.value.add_to_asset = true;
    }else{
        faultItem.value.add_to_asset = false;
    }
})
</script>
