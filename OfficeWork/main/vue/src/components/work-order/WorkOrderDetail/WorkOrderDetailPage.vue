<template>
    <!-- top navbar -->
    <div class="flex gap-x-2 xl:items-center xl:justify-between flex-col xl:flex-row gap-y-4">
        <div class="flex gap-x-2"> 
            <h2
                class="text-2xl font-bold leading-7 whitespace-nowrap text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight ">
                <span v-if="model && (model?.type?.toLowerCase() == 'estimate')">
                    Estimate - {{ model?.uid || 'ESTXX' }}
                </span>
                <span v-else>
                     Work Order - {{ model?.uid || 'WOXX' }}
                    
                </span>
            </h2>
            <!-- priority -->
            <div class="flex items-center text-sm text-gray-500">
                <Listbox as="div" v-model="model.priority" class="flex-shrink-0">
                    <div class="relative">
                        <ListboxButton
                            class="relative inline-flex items-center whitespace-nowrap rounded-full bg-gray-50 px-2 py-2 text-sm font-medium text-gray-500 hover:bg-gray-100 sm:px-3">
                            <ChevronDoubleUpIcon
                                :class="[(model.priority !== null && model.priority.toLowerCase() === 'high') ? 'text-red-600' : 'text-gray-300', 'h-5 w-5 flex-shrink-0 sm:-ml-1']"
                                aria-hidden="true" />
                            <span :class="[model.priority === null ? '' : '', 'hidden truncate sm:ml-2 sm:block']">{{
                                $titleCase(model.priority)
                                }}</span>
                        </ListboxButton>

                        <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100"
                            leave-to-class="opacity-0">
                            <ListboxOptions
                                class="absolute z-10 mt-1 max-h-60 min-w-32 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                <ListboxOption as="template" v-for="(priority, key) in priorities" :key="key"
                                    :value="priority" v-slot="{ active, selected }">
                                    <li
                                        :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                        <span :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{
                                            $titleCase(priority) }}</span>

                                        <span v-if="selected"
                                            :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                            <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                        </span>
                                    </li>
                                </ListboxOption>
                            </ListboxOptions>
                        </transition>
                    </div>
                </Listbox>
            </div>
            <!-- Due Date -->
            <div class=" flex items-center text-sm text-gray-500">
                <Listbox as="div" v-model="model.due_date" class="flex-shrink-0">
                    <div class="relative">
                        <ListboxButton ref="due_date_button_ref"
                            class="relative inline-flex items-center whitespace-nowrap rounded-full bg-gray-50 px-2 py-2 text-sm font-medium text-gray-500 hover:bg-gray-100 sm:px-3">
                            <ClockIconSolid
                                :class="[model.due_date === null ? 'text-gray-300' : 'text-gray-300', 'h-5 w-5 flex-shrink-0 sm:-ml-1']"
                                aria-hidden="true" />
                            <span :class="[model.due_date === null ? '' : '', 'hidden truncate sm:ml-2 sm:block']">{{
                                model.due_date ? $dueDateAndTme(model.due_date) : 'Due Date' }}</span>
                        </ListboxButton>

                        <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100"
                            leave-to-class="opacity-0">
                            <ListboxOptions
                                class="absolute right-0 z-10 mt-1  overflow-auto rounded-lg bg-white py-3 text-base shadow ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                <ListboxOption as="template" v-slot="{ active }" class="cursor-pointer">
                                    <li
                                        :class="[active ? 'bg-white' : 'bg-white', 'relative cursor-default select-none px-3 py-2']">
                                        <VueDatePicker time-picker-inline :is-24="false"
                                            @update:model-value="due_date_button_ref.$el.click()"
                                            v-model="model.due_date" inline placeholder="Due Date">
                                            <template #action-extra="{ modelValue }">
                                                <button v-if="model.due_date" type="button"
                                                    class="dp__action_button mt-2 text-red-600"
                                                    @click="model.due_date = null">
                                                    Clear
                                                </button>
                                            </template>
                                        </VueDatePicker>
                                    </li>
                                </ListboxOption>
                            </ListboxOptions>
                        </transition>
                    </div>
                </Listbox>
            </div>
        </div>
        <div class="flex gap-x-2 items-center justify-end">
            <button v-if="business_setting && !business_setting?.repair_only_mode" :disabled="!model.id"
                :class="[!model.id ? 'cursor-not-allowed' : '', 'disabled:cursor-not-allowed', 'disabled:opacity-50']"
                @click="openPaymentModal"
                class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                <BanknotesIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white" aria-hidden="true" />
                Payment
            </button>
            <!-- Print Button -->
            <Menu as="div" class="relative ">
                <MenuButton @click="getPrintingItems" :disabled="!model.id"
                    :class="[!model.id ? 'cursor-not-allowed' : '', 'disabled:cursor-not-allowed', 'disabled:opacity-50']"
                    class="inline-flex gap-x-1.5 items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 hover:ring-gray-400">
                    <PrinterIcon class="h-5 w-5" aria-hidden="true" />
                    <ChevronDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                </MenuButton>

                <transition enter-active-class="transition ease-out duration-200"
                    enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100"
                    leave-active-class="transition ease-in duration-75"
                    leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                    <MenuItems
                        class="absolute right-0 z-10 -mr-1 mt-2 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                        <MenuItem v-slot="{ active }" as="div" :disabled="true">
                        <MenuItem v-if="!printItemsLoader" v-for="type in documentTypes" v-slot="{ active }">
                        <a @click="printDocument(type.id)"
                            :class="[active ? 'bg-gray-100' : '', 'block px-4 py-2 text-sm text-gray-700 cursor-pointer']">{{
                                (type.name) }}</a>
                        </MenuItem>
                        <MenuItem v-if="printItemsLoader"
                            class="py-6 w-full flex justify-center items-center flex-col min-h-32">
                        <Loader :isLoading="printItemsLoader" />
                        </MenuItem>
                        </MenuItem>

                    </MenuItems>
                </transition>
            </Menu>
            <!-- Chat Drawer -->
            <Menu as="div" class="relative ">
                <MenuButton :disabled="!model.id"
                    :class="[!model.id ? 'cursor-not-allowed' : '', 'disabled:cursor-not-allowed', 'disabled:opacity-50']"
                    @click="openChatDrawer"
                    class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 hover:ring-gray-400">
                    <ChatBubbleOvalLeftEllipsisIcon class="h-5 w-5 " aria-hidden="true" />
                </MenuButton>
            </Menu>
            <!-- Actions -->
            <Menu as="div" class="relative ">
                <MenuButton :disabled="!model.id"
                    :class="[!model.id ? 'cursor-not-allowed' : '', 'disabled:cursor-not-allowed', 'disabled:opacity-50']"
                    class="inline-flex gap-x-1.5 items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 hover:ring-gray-400">
                    Actions
                    <ChevronDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                </MenuButton>

                <transition enter-active-class="transition ease-out duration-200"
                    enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100"
                    leave-active-class="transition ease-in duration-75"
                    leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                    <MenuItems
                        class="absolute right-0 z-10 -mr-1 mt-2 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                        <MenuItem v-slot="{ active }">
                        <a @click="handleChangeType()"
                            :disabled="model.status?.name !== 'closed' || payments?.length === 0"
                            :class="[active ? 'bg-gray-100 ' : '', 'block px-4 py-2 text-sm text-gray-700', (model.status?.name !== 'closed' || payments?.length === 0) ? 'cursor-not-allowed opacity-50' : 'cursor-pointer opacity-100']">
                            {{ (TYPE === 'purchase' ? 'Refund' : ' Refund') }}</a>
                        </MenuItem>
                        <!-- <MenuItem v-slot="{ active }">
                        <a @click="refurbishDrawerOpen()"
                            :class="[active ? 'bg-gray-100 cursor-pointer' : '', 'block px-4 py-2 text-sm text-gray-700 cursor-pointer']">Refurbish</a>
                        </MenuItem> -->
                    </MenuItems>
                </transition>
            </Menu>
            <!-- Close Button -->
            <span class="block">
                <router-link :to="{ name: 'WorkOrders' }" type="button"
                    class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 hover:ring-gray-400">
                    <XMarkIconOutline class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" aria-hidden="true" />
                    Close
                </router-link>
                <span class="ml-3">
                    <button @click="triggerValidationsAndCreateWorkOrder()" type="button" :class="['cursor-pointer']"
                        class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                        <FolderIcon class="-ml-0.5 mr-1.5 h-5 w-5" aria-hidden="true" />
                        Save
                    </button>
                </span>
            </span>
        </div>
    </div>
    <!-- end top navbar -->

    <div class="mt-4 grid grid-cols-12 gap-4 mb-4">
        <!-- Order Type -->
        <div class="col-span-6 md:col-span-5 lg:col-span-3 xl:col-span-2">
            <Listbox as="div" v-model="model.order_type_id">
                <ListboxLabel class=" text-sm flex font-medium leading-6 text-gray-900">
                    <WrenchScrewdriverIcon class="h-6 w-5 mr-2 text-gray-400" aria-hidden="true" />
                    Order Type
                </ListboxLabel>
                <div class="relative mt-2">
                    <ListboxButton
                        class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                        <span class="block truncate">{{(orderTypes?.find((item) => item.id ===
                            model.order_type_id)?.name
                            ||
                            'None')}}</span>
                        <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                            <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                        </span>
                    </ListboxButton>

                    <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100"
                        leave-to-class="opacity-0">
                        <ListboxOptions
                            class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                            <ListboxOption as="template" v-for="(type, key) in orderTypes" :key="key" :value="type.id"
                                v-slot="{ active, selected }">
                                <li
                                    :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                    <span :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{
                                        (type.name) }}</span>

                                    <span v-if="selected"
                                        :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                        <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                    </span>
                                </li>
                            </ListboxOption>
                        </ListboxOptions>
                    </transition>
                </div>
            </Listbox>
        </div>
    </div>

    <div class="mx-auto grid  grid-cols-1 grid-rows-1 items-start gap-x-8 gap-y-8 lg:mx-0 lg:max-w-none lg:grid-cols-3">
        <!-- Billing summary -->
        <div class="lg:col-start-3 lg:row-end-1 ">
            <h2 class="sr-only">Summary</h2>
            <div class="rounded-lg shadow-sm ring-1 ring-gray-900/5">
                <div
                    class="bg-gray-50 sm:rounded-lg px-3 py-2 sm:px-6 sm:py-4 md:flex md:items-center md:justify-between border-b border-gray-900/5">
                    <dl
                        class="flex-auto space-y-4 divide-y divide-gray-200 text-sm text-gray-600 md:grid md:grid-cols-1 md:gap-x-6 md:space-y-0 md:divide-y-0 lg:flex-none lg:gap-x-2">
                        <h3 class="text-base font-semibold leading-6 text-gray-900">Summary</h3>
                    </dl>
                </div>
                <dl v-if="summary?.fault_items?.length" class="py-2 rounded-b-lg ring-1 ring-gray-900/5 ">
                    <div v-for="item in summary?.fault_items" class="px-6 py-2 flex justify-between">
                        <span class="text-sm font-normal text-gray-500"> {{item.registry_breadcrumbs?.map((crumb) =>
                            crumb.name).join(' ')}}</span>
                        <span class="text-sm font-normal text-gray-500">{{ $formatAmount(item?.total || 0) }}</span>
                    </div>
                </dl>
                <dl class="py-2">
                    <div class="px-6 py-2 flex justify-between">
                        <span class="text-sm font-semibold text-gray-900">Total</span>
                        <span class="text-sm font-semibold text-gray-900">{{ $formatAmount(summary?.total || 0)
                        }}</span>
                    </div>
                    <div class="px-6 py-2 flex justify-between">
                        <span class="text-sm font-normal text-gray-500">Paid</span>
                        <span class="text-sm font-normal text-gray-500">{{ $formatAmount(summary?.paid || 0) }}</span>
                    </div>
                    <div class="px-6 py-2 flex justify-between">
                        <span class="text-sm font-normal text-gray-500">Balance</span>
                        <span class="text-sm font-normal text-gray-500" :class="[
                            (summary?.balance?.toFixed(2) || 0) == 0 ? 'font-normal text-gray-500' : 'font-semibold text-red-500'
                        ]">{{ $formatAmount(summary?.balance || 0) }}</span>
                    </div>

                    <div class=" mx-6 border-t border-gray-200 pt-3"
                        v-if="summary?.deposit > 0.0 || summary?.refund > 0.0 || summary?.on_account > 0">
                        <div class=" py-2 flex justify-between ">
                            <span class="text-sm font-normal text-gray-500">Deposit</span>
                            <span class="text-sm font-normal text-gray-500">{{ $formatAmount(summary?.deposit || 0)
                                }}</span>
                        </div>
                        <div class=" py-2 flex justify-between">
                            <span class="text-sm font-normal text-gray-500">Refund</span>
                            <span class="text-sm font-normal text-gray-500">{{ $formatAmount(summary?.refund || 0)
                                }}</span>
                        </div>
                        <div class="py-2 flex justify-between">
                            <span class="text-sm font-normal text-gray-500">On Account</span>
                            <span class="text-sm font-normal text-gray-500">{{ $formatAmount(summary?.on_account || 0)
                                }}</span>
                        </div>
                    </div>
                </dl>

            </div>
        </div>
        <!-- End Billing summary -->

        <!-- Tabs Content summary -->
        <div class="sm:mx-0 sm:rounded-lg sm:pb-14 lg:col-span-2 lg:row-span-2 lg:row-end-2 xl:pb-20">
            <!-- End Billing summary -->

            <!-- Customer Info -->
            <div class="mb-2">
                <CustomerComponent :statusGroups="leadsStatusGroups"></CustomerComponent>
            </div>
            <!-- End Customer Info -->
            <!-- Overview Tabs -->
            <div class="grid grid-cols-1 sm:hidden">
                <select v-model="selectedTab" aria-label="Select a tab"
                    class="col-start-1 row-start-1 w-full appearance-none rounded-md bg-white py-2 pr-8 pl-3 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600">
                    <option v-for="tab in tabs" :key="tab.name" :value="tab.name">{{ tab.name }}</option>
                </select>
            </div>
            <div class="hidden sm:block ">
                <div class="border-b border-gray-200">
                    <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                        <a v-for="tab in tabs" :key="tab.name" href="#" @click.prevent="selectedTab = tab.name" :class="[selectedTab === tab.name ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700',
                            'group inline-flex items-center border-b-2 px-1 py-4 text-sm font-medium']"
                            :aria-current="selectedTab === tab.name ? 'page' : undefined">
                            <component :is="tab.icon"
                                :class="[selectedTab === tab.name ? 'text-indigo-500' : 'text-gray-400 group-hover:text-gray-500', 'mr-2 -ml-0.5 size-5']"
                                aria-hidden="true" />
                            <span>{{ tab.name }}</span>
                        </a>
                    </nav>
                </div>
            </div>
            <component :is="tabComponents[selectedTab]" v-bind="getComponentProps" />
            <!-- End Overview Tab content -->
        </div>
        <!-- End Tabs Content summary -->

        <!-- Timeline -->
        <div class="lg:col-start-3">
            <TimelineComponent></TimelineComponent>
        </div>
        <!-- End Timeline -->
    </div>
    <ChatDrawer :open="chatDrawerOpen" @close="closeChatDrawer" />
    <PaymentModal :from="'work_order'" :workorder="model" :sale="summary" :show="showPaymentModal"
        @processPayment="processPayment" @close="closePaymentModal" />
</template>

<script setup>
import { reactive, onMounted, inject, watch, computed, ref, onUnmounted, nextTick, toRaw } from 'vue'
import { useAutoSave } from '../../../composables/WorkOrder/useAutoSave.js'
import store from '../../../store/index.js'
import { useRoute, useRouter } from "vue-router";
import CustomerComponent from '../CustomerComponent.vue';
import OverviewComponent from './OverviewComponent.vue';
import ChatDrawer from '../ChatDrawer.vue';
import ToastNotification from '../../reuseable/ToastNotification.vue';
const business_setting = computed(() => store.state.app.business_setting ?? null);
import {
    Listbox,
    ListboxButton,
    ListboxLabel,
    ListboxOption,
    ListboxOptions,
    Menu,
    MenuButton,
    MenuItem,
    MenuItems,
} from '@headlessui/vue'
import {
    PrinterIcon,
    ChatBubbleOvalLeftEllipsisIcon,
    XMarkIcon as XMarkIconOutline,
    ShoppingBagIcon,
    ChevronUpDownIcon,
    FolderIcon,
    BanknotesIcon,
    TruckIcon,
    AdjustmentsHorizontalIcon, ClipboardDocumentListIcon, NoSymbolIcon, PlusIcon, ShieldCheckIcon
} from '@heroicons/vue/24/outline'
import {
    BarsArrowDownIcon,
    BarsArrowUpIcon,
    CheckIcon,
    CalendarDaysIcon,
    EllipsisVerticalIcon,
    ChevronDoubleUpIcon, WrenchScrewdriverIcon, DocumentCurrencyDollarIcon,
    UserCircleIcon,
    ChevronDownIcon, ClockIcon as ClockIconSolid, ExclamationTriangleIcon, ArrowUpCircleIcon
} from "@heroicons/vue/20/solid/index.js";
import { or } from '@vuelidate/validators';
import status from '../../../store/modules/status.js';
import Loader from '../../reuseable/Loader.vue';
import TimelineComponent from "../WorkOrderDetail/TimelineComponent.vue";
import workorder from '../../../store/modules/workorder.js';
import PaymentInvoiceComponent from './Payments/PaymentInvoiceComponent.vue';
import QuoteEstimateComponent from './QuoteAndEstimate/QuoteEstimateComponent.vue';
import PaymentModal from './Payments/PaymentModal.vue';
import { close } from '@formkit/icons';
import { getTimeLine } from '../../../composables/WorkOrder/useFetchTimeLine.js';
import QRCode from 'qrcode';
import JsBarcode from "jsbarcode";
const businees_details = computed(() => store.state.app.business)
const setBreadcrumbs = inject('setBreadcrumbs');
const showPaymentModal = ref(false);
const priorities = ['low', 'normal', 'high'];
const register = computed(() => store.state.app.register)
const printItemsLoader = ref(false);
const workorderStatusGroups = ref([]);
const leadsStatusGroups = ref([]);
const router = useRouter();
const route = useRoute();
const chatDrawerOpen = ref(false);
const due_date_button_ref = ref(null);
const isSaving = ref(false)
const validationErrors = ref({})
const tabs = ref([
    { name: 'Overview', href: '#', icon: AdjustmentsHorizontalIcon, current: false },
    { name: 'Payments & Invoices', href: '#', icon: DocumentCurrencyDollarIcon, current: false },
    { name: 'Quotes / Estimates', href: '#', icon: ClipboardDocumentListIcon, current: true },
]);
const selectedTab = ref(tabs.value[0].name);
const documentTypes = computed(() => store.state.printDocument.documentTypes);
const orderTypes = computed(() => store.state.orderType.data);
const summary = computed(() => store.state.workOrderDetail.summary);
const model = computed({
    get: () => store.state.workOrderDetail?.data || {},
    set: (val) => store.commit('workOrderDetail/updateWorkOrder', val),
});
const isHydrating = computed({
    get: () => store.state.workOrderDetail.isHydrating,
    set: (val) => store.commit('workOrderDetail/setIsHydrating', val),
});

const activeId = computed({
    get: () => store.state.workOrderDetail?.active_item_id || null,
    set: (val) => {
        store.commit('workOrderDetail/setActiveItemId', val)
    },
})
const tabComponents = {
    Overview: OverviewComponent,
    'Payments & Invoices': PaymentInvoiceComponent,
    'Quotes / Estimates': QuoteEstimateComponent,
}
const routeName = computed(() => {
    return (router.currentRoute.value.name === 'EstimateDetails' || router.currentRoute.value.name === 'EstimateCreate') ? 'Estimates' : 'Work Orders';
});
const getComponentProps = computed(() => {
    let props;
    switch (selectedTab.value) {
        case 'Overview':
            return { ...props, statusGroups: workorderStatusGroups.value };
        case 'Payments & Invoices':
            return { ...props, statusGroups: workorderStatusGroups.value };
        // case 'Quotes / Estimates':
        //   return { ...props, quotes: computed(() => store.state.workorder.quotes || []) };
        default:
            return props;
    }
});

function initAutoSave() {
    const { isSaving, validationErrors: errorsRef } = useAutoSave(
        model.value,
        async (payload) => {
            if (!model.value.id) {
                return
            }
            const keys = Object.keys(payload);
            const hasLead = keys.includes('lead');

            if (hasLead && keys.length === 1) {
                await store.dispatch('lead/createLead', payload.lead).then(async (res) => {
                    isHydrating.value = true
                    model.value.lead = res.data.data
                    await nextTick();
                    setTimeout(()=>{
                        isHydrating.value = false
                    }, 300)
                });
            }

            else if (hasLead && keys.length > 1) {
                await store.dispatch('lead/createLead', payload.lead);
                await store.dispatch('workOrderDetail/updateWorkOrder', {
                    ...payload,
                    id: model.value.id
                });
            }

            else if (!hasLead) {
                await store.dispatch('workOrderDetail/updateWorkOrder', {
                    ...payload,
                    id: model.value.id
                });
            }
            getTimeLine();
        },
        {
            mappings: {},
            ignoreRevert: [],
            perPathDelay: {},
            forceFull: ['lead'],
            isHydrating
        }
    );

    validationErrors.value = toRaw(errorsRef)
    watch(isSaving, (val) => {
        if (val && model.value.id) {
            store.commit('app/showToastNotification', true, { root: true })
        } else {
            store.commit('app/showToastNotification', false, { root: true })
        }
    })
}

watch(selectedTab, async (newTab) => {
    if (newTab !== 'Overview') {
        await nextTick()
        getTimeLine()
    }
})

watch(() => route.params.id, async (newId) => {
    try {
        let res
        isHydrating.value = true
        if (newId) {
            res = await store.dispatch('workOrderDetail/getWorkOrder', newId);
            model.value = res?.data?.data;
            if (!router.currentRoute.value.hash && res?.data?.data) {
                activeId.value = res?.data?.data.fault_items[0].id;
                router.push({ name: routeName.value === 'Estimates' ? 'EstimateDetails' : 'WorkOrderDetails', params: { id: newId }, hash: `#${activeId.value || ''}` });
            }
            getSummary(newId)
        }
        const breadcrumps = [
            { name: routeName.value, to: { name: 'WorkOrders' }, current: false },
            { name: res?.data?.data?.uid || 'WOXX', to: '', current: true },
        ]
        model.value.type = routeName.value === 'Estimates' ? 'Estimate' : 'Workorder';
        setBreadcrumbs(breadcrumps);
        isSaving.value = false
        initAutoSave()
    } catch (error) {
        console.log(error);
        store.dispatch('notification/showErrorNotification', { message: error?.message }, { root: true });
    } finally {
        setTimeout(() => {
            isHydrating.value = false
        }, 300)
    }
}, { immediate: true })

watch(() => router.currentRoute.value.hash, (newHash) => {
    setActiveItemFromHash();
}, { immediate: true });

function setActiveItemFromHash() {
    const hash = router.currentRoute.value.hash.replace('#', '');
    if (hash) {
        nextTick(() => {
            activeId.value = hash;
        })
    }
}

onMounted(() => {
    Promise.all([
        getOrderTypes(), getStatusGroups(), getSummary(model.value.id), getEmployees()
    ]).catch(error => {
        console.log(error)
        store.dispatch('notification/showErrorNotification', { message: error?.message }, { root: true });
    })
});
onUnmounted(() => {
    store.dispatch('workOrderDetail/resetWorkOrderDetail');
    store.dispatch('quote/clearQuoteData');
    store.dispatch('workOrderDetail/clearSummary');
    store.dispatch('estimate/clearEstimate');
    store.dispatch('invoice/clearInvoices');
    store.dispatch('timeline/clearTimelineInstantly');
});

async function getOrderTypes() {
    return store.dispatch('orderType/getOrderTypes').then((res) => {
        if (!model.value.id && res.data.data.length) {
            model.value.order_type_id = res.data.data[0].id
        }
        return res;
    }).catch((error) => {
        throw new Error('Error fetching Order Types');
    })
}
function getStatusGroups() {
    const types = ['leads'];
    if(routeName.value === 'Estimates'){
        types.push('estimate');
    }else{
        types.push('work_order');
    }
    const type = encodeURIComponent(JSON.stringify(types));
    return store.dispatch('statusGroup/get', { url: `/status-groups?groupable_type=${type}&is_visible=true` }).then(async res => {
        let data = res.data.data;
        workorderStatusGroups.value = data.filter(item => item.groupable_type === 'work_order' || item.groupable_type === 'estimate');
        leadsStatusGroups.value = data.filter(item => item.groupable_type === 'leads');
        isHydrating.value = true;
        if (!model.value.id) {
            model.value.fault_items[0].status = workorderStatusGroups.value[0]?.statuses[0];
            model.value.fault_items[0].status_id = workorderStatusGroups.value[0]?.statuses[0].id;
        }
        await nextTick();
        setTimeout(() => {
            isHydrating.value = false;
        }, 300)
        return res;
    }).catch(error => {
        throw new Error('Error fetching Status Groups');
    });
}

function getSummary(id) {
    if (!id) return;
    store.dispatch('workOrderDetail/getSummary', { url: `/workorder-summary/${id}` }).then((res) => {
        return res;
    }).catch((error) => {
        console.log(error)
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    })
}
function openChatDrawer() {
    chatDrawerOpen.value = true;
}
function closeChatDrawer() {
    chatDrawerOpen.value = false;
}
function getPrintingItems() {
    printItemsLoader.value = true
    const baseUrl = '/templates';
    const params = new URLSearchParams({ type: 'print', 'metadata[entity_type]': 'Work Order' });
    const url = `${baseUrl}?${params.toString()}`;
    store.dispatch('printDocument/getDocumentTypes', { url }).catch((error) => {
        console.log(error)
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    }).finally(() => {
        printItemsLoader.value = false
    })
}
function isRegisterClosed() {
    if (register.value?.status === 'closed') {
        store.dispatch('notification/showErrorNotification', { message: 'Register is Closed' }, { root: true });
        return true;
    }
    return false;
}
function openPaymentModal() {
    if (isRegisterClosed()) {
        return;
    }
    showPaymentModal.value = true
}
function closePaymentModal() {
    showPaymentModal.value = false
}
function getEmployees() {
  return store.dispatch('employee/getEmployees', { url: `/employees?with_workorders_count=true` });
}
function processPayment(data) {
    if (!model.value.id) return;
    store.dispatch('workOrderDetail/processPayment', { ...data, work_order_id: model.value.id }).then((res) => {
        getSummary(model.value.id)
        getTimeLine();
        closePaymentModal()
        if (selectedTab.value === 'Payments & Invoices') {
            getPayments();
        }
        return res;
    }).catch((error) => {
        openPaymentModal()
        console.log(error)
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    })
}
const getPayments = async () => {
    await store.dispatch("payment/getWorkOrderPayments", {
        url: `/workorder-payments?work_order_id=${model.value.id}`,
    });
};
const printDocument = (id) => {
    const data = documentTypes.value.find((i) => i.id === id);
    if (!data.html) {
        store.dispatch('notification/showErrorNotification', { message: 'Please create a template first' }, { root: true });
        return;
    }
    store.dispatch('printDocument/replaceVariables', { entity_id: model.value.id, entity: 'workorder', html: data.html }).then((res) => {
        const filledHtml = res.data;
        const iframe = document.createElement('iframe');
        iframe.style.position = 'absolute';
        iframe.style.width = '0px';
        iframe.style.height = '0px';
        iframe.style.border = 'none';
        document.body.appendChild(iframe);

        const MM_TO_IN = 1 / 25.4;
        const DEFAULT_MARGIN_IN = 0.5;
        function toInches(value, unit = 'in') {
            return unit === 'mm' ? value * MM_TO_IN : value;
        }
        function chooseMargin(data) {
            if (data.metadata.printer_type === 'Label') return 0;
            const marginNeeded = DEFAULT_MARGIN_IN * 2;
            const wIn = toInches(data.metadata.width, data.metadata.width_unit);
            const hIn = toInches(data.metadata.height, data.metadata.height_unit);
            return (wIn > marginNeeded && hIn > marginNeeded)
                ? `${DEFAULT_MARGIN_IN}in`
                : '0';
        }

        const margin = chooseMargin(data);
        // Convert units to CSS-compliant units (in, mm, px are supported directly)
        const width = `${data.metadata.width}${data.metadata.width_unit}`;
        const height = `${data.metadata.height}${data.metadata.height_unit}`;

        const pageStyle = `
        <style>
            @page {
                size: ${width} ${height};
                margin: ${margin};
            }
            body {
                margin: 0;
                width: ${width};
                height: ${height};
                box-sizing: border-box;
            }
        </style>
    `;

        const iframeDoc = iframe.contentWindow.document;
        iframeDoc.open();
        iframeDoc.write(`
        <html>
        <head>
            <title>Print Work Order</title>
            ${pageStyle}
        </head>
        <body>${filledHtml}</body>
        </html>
    `);
        iframeDoc.close();
        const tracker = window.location.origin + '/' + businees_details.value.application_key + '/tracker/' + model.value.id
        iframe.onload = () => {
            setTimeout(() => {
                const qrContainer = iframe.contentWindow.document.getElementById('qr-code');
                if (qrContainer && tracker) {
                    const canvas = iframe.contentWindow.document.createElement('canvas');
                    qrContainer.appendChild(canvas);
                    QRCode.toCanvas(canvas, tracker, { width: 150 }, (error) => {
                        if (error) console.error(error);
                    });
                }

                const svg = iframe.contentWindow.document.getElementById('barcode');
                if (svg) {
                    JsBarcode(svg, model.value.barcode_number, {
                        format: "CODE128",
                        width: 2,
                        height: 40,
                        displayValue: false
                    });
                }

                iframe.contentWindow.focus();
                iframe.contentWindow.print();

                setTimeout(() => {
                    document.body.removeChild(iframe);
                }, 500);
            }, 300);
        };
    }).catch((error) => {
        console.log(error)
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    })
};
async function triggerValidationsAndCreateWorkOrder() {
    if (model.value.id) {
        store.commit('app/showToastNotification', true, { root: true })
        setTimeout(() => {
            store.commit('app/showToastNotification', false, { root: true })
        }, 1000)
        return;
    }
    const wo = model.value || {}

    if (!wo.lead) {
        store.dispatch('notification/showErrorNotification', { message: 'Client is required!' }, { root: true })
        return
    }

    if (!Array.isArray(wo.fault_items) || wo.fault_items.length === 0) {
        store.dispatch('notification/showErrorNotification', { message: 'Item/Service is required!' }, { root: true })
        return
    }

    try {
        const res = await store.dispatch('workOrderDetail/createWorkorder', wo)

        const id = res?.data?.data?.id
        if (id) {
            router.push({ name: routeName.value === 'Estimates' ? 'EstimateDetails' : 'WorkOrderDetails', params: { id }, query: { t: Date.now() } })
        } else {
            store.dispatch('notification/showErrorNotification', { message: 'Work order saved, but no ID returned' }, { root: true })
        }
    } catch (error) {
        console.error(error)
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong while saving' }, { root: true })
    }
}
</script>
