<template>
    <div class="max-w-8xl px-8 ">
        <div class="flow-root ">
            <div class="-mx-2 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-10 pb-12 scrollbar-hide ">
                <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-2">
                    <dl class="mx-auto grid grid-cols-1 gap-px md:grid-cols-6 lg:grid-cols-8 align-middle bg-white divide-x divide-gray-200">
                        <div v-for="stat in stats" :key="stat.name" class="flex  items-center justify-between gap-x-2 bg-white px-2 sm:px-2 xl:px-2">
                            <div class="flex items-center gap-x-1">
                                <svg viewBox="0 0 2 2" :class="['h-2.5 w-2.5 flex-none', stat.color]">
                                    <circle cx="1" cy="1" r="1" />
                                </svg>
                                <dt class="text-sm font-medium leading-6 whitespace-nowrap text-gray-500">{{ stat.name }}</dt>
                            </div>
                            <dd class="flex-none text-xl font-medium leading-10 tracking-tight text-gray-900">{{ stat.value }}</dd>
                        </div>
                    </dl>
                    <div class=" z-0 mt-8 relative shadow  ring-1 ring-black ring-opacity-5 sm:rounded-lg" style="min-height: 500px">
                        <div class="border-gray-200 bg-white py-4 rounded-lg">
                            <div class="mx-auto flex max-w-8xl items-center justify-between px-4 sm:px-6 lg:px-6">
                                <div class="flex gap-x-2">
                                    <div class="relative" style="width: 200%">
                                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                            <MagnifyingGlassIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                        </div>
                                        <input id="search" name="search" v-model="searchText" class="block w-full rounded-md border-0 bg-white py-1.5 pl-10 pr-3 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="Search by #, Name, Email, Company Name, Phone No." type="search" />
                                    </div>
                                    <VueDatePicker time-picker-inline  v-model="dateRange" range/>
                                </div>
                                <div class="hidden sm:block">
                                    <div class=" flex items-center divide-x divide-gray-200">
                                        <PopoverGroup class="-mx-4 flex items-center divide-x divide-gray-200">
                                            <Popover v-for="(section, sectionIdx) in filters" :key="section.name" class="relative inline-block px-4 text-left">
                                                <PopoverButton class="group inline-flex justify-center text-sm font-medium text-gray-700 hover:text-gray-900">
                                                    <FunnelIconSolid v-if="section.options.filter(option => option.checked).length > 0" class="mr-2 h-5 w-5 flex-none text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                                    <FunnelIconOutline v-else class="mr-2 h-5 w-5 flex-none text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                                    <span class="whitespace-nowrap">{{ section.name }}</span>
                                                    <span v-if="section.options.filter(option => option.checked).length > 0" class="ml-1.5 rounded bg-gray-200 px-1.5 py-0.5 text-xs font-semibold tabular-nums text-gray-700">{{ section.options.filter(option => option.checked).length }}</span>
                                                    <ChevronDownIcon class="-mr-1 ml-1 h-5 w-5 flex-shrink-0 text-gray-400 group-hover:text-gray-500" aria-hidden="true" />
                                                </PopoverButton>

                                                <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                                                    <PopoverPanel class="absolute right-0 z-10 mt-2 origin-top-right rounded-md bg-white p-4 shadow-2xl ring-1 ring-black ring-opacity-5 focus:outline-none">
                                                        <form class="space-y-4">
                                                            <div v-for="(option, optionIdx) in section.options" :key="option.value" class="flex items-center">
                                                                <input :id="`filter-${section.id}-${optionIdx}`"
                                                                       :name="`${section.id}[]`"
                                                                       v-model="option.checked" type="checkbox"
                                                                       class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"/>
                                                                <label :for="`filter-${section.id}-${optionIdx}`" class="ml-3 whitespace-nowrap pr-6 text-sm font-medium text-gray-900">{{ option.label }}</label>
                                                            </div>
                                                        </form>
                                                    </PopoverPanel>
                                                </transition>
                                            </Popover>

                                            <Menu as="div" class="px-2 relative inline-block text-left">
                                                <div>
                                                    <MenuButton class="inline-flex w-full justify-center gap-x-1.5 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 ring-1 ring-gray-200 shadow-sm hover:bg-gray-50">
                                                        <Cog8ToothIcon class="-mr-1 h-5 w-5 text-gray-400" aria-hidden="true" />
                                                        <ChevronDownIcon class="-mr-1 h-5 w-5 text-gray-400" aria-hidden="true" />
                                                    </MenuButton>
                                                </div>

                                                <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                                                    <MenuItems class="absolute right-0 z-10 mt-2 w-56 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                                                        <div class="py-1">
                                                            <MenuItem v-slot="{ active }">
                                                                <a @click="clearAll" :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 cursor-pointer py-2 text-sm']">Clear all filters</a>
                                                            </MenuItem>

                                                        </div>
                                                    </MenuItems>
                                                </transition>
                                            </Menu>
                                        </PopoverGroup>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <table  class="min-w-full divide-y divide-gray-300 ">
                            <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">ID#</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Customer</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Type</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Billing</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Register</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Last Updated</th>
                            </tr>
                            </thead>
                            <tbody v-if="invoices.length > 0"  class="divide-y divide-gray-200 bg-white">
                            <tr v-for="invoice in invoices" :key="invoice.id" class="cursor-pointer">
                                <td class="whitespace-nowrap py-3 px-3 text-sm font-medium text-gray-900 sm:pl-6" @click="navigate(invoice.id)">
                                    <div class="flex">
                                        <div  class="mr-1.5 h-4 w-4 flex-shrink-0"></div>
                                        {{ invoice.uid }}
                                    </div>
                                </td>
                                <td class="whitespace-nowrap py-3 px-3 text-sm" @click="navigate(invoice.id)">
                                    <div v-if="invoice?.work_order" class="flex items-center">
                                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gray-500">
                                                <span class="text-sm font-medium leading-none text-white">{{ invoice?.work_order?.lead?.customer?.name_prefix || 'WC' }}</span>
                                             </span>
                                        <div v-if="invoice?.work_order?.lead?.customer" class="ml-4">
                                            <div class="font-medium text-gray-900">{{ invoice?.work_order?.lead?.customer?.full_name }}<span v-if="invoice?.work_order.lead?.customer?.business_name" class="ml-2 inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">{{ invoice?.work_order.lead?.customer?.business_name }}</span></div>
                                            <div class="mt-1 text-gray-500">{{ invoice?.work_order?.lead?.customer?.email }}</div>
                                        </div>
                                        <div v-else class="ml-4">
                                            <div class="font-medium text-gray-900">Walk-In Customer</div>
                                        </div>
                                    </div>
                                    <div v-else class="flex items-center">
                                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gray-500">
                                                <span class="text-sm font-medium leading-none text-white">{{ invoice?.sale?.customer?.name_prefix || 'WC' }}</span>
                                             </span>
                                        <div v-if="invoice?.sale?.customer" class="ml-4">
                                            <div class="font-medium text-gray-900">{{ invoice?.sale?.customer?.full_name }}<span v-if="invoice?.sale?.customer?.business_name" class="ml-2 inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">{{ invoice?.sale?.customer?.business_name }}</span></div>
                                            <div class="mt-1 text-gray-500">{{ invoice?.sale?.customer?.email }}</div>
                                        </div>
                                        <div v-else class="ml-4">
                                            <div class="font-medium text-gray-900">Walk-In Customer</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="whitespace-nowrap py-3 px-3 text-sm text-gray-500" @click="navigate(invoice.id)">{{ (invoice.type?invoice.type: invoice.sale ? 'Sale' : 'Work order' ) }}</td>
                                <td class="whitespace-nowrap py-3 px-3 text-sm">
                                    <div class="flex-none self-end">
                                        <dt class="sr-only">Status</dt>
                                        <Listbox as="div" :key="invoice.id" :model-value="invoice.status" @update:model-value="val => invoice.status = val">
                                            <ListboxLabel class="sr-only">Change published status</ListboxLabel>
                                            <div class="relative">
                                                <div :class="`inline-flex divide-x divide-white rounded-md shadow-sm`">
                                                    <div class="inline-flex items-center gap-x-1.5 rounded-l-md px-3 py-1 text-white shadow-sm"  :style="{ backgroundColor: invoice?.work_order?.status.status_group.color ?? 'gray'}">
                                                        <p class="text-xs font-semibold">{{ (invoice?.status) }}</p>
                                                    </div>
                                                    <ListboxButton class="inline-flex items-center rounded-l-none rounded-r-md p-1 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-50"  :style="{ backgroundColor: invoice?.work_order?.status.status_group.color ?? 'gray' }">
                                                        <span class="sr-only">Change published status</span>
                                                        <ChevronDownIcon class="h-5 w-5 text-white" aria-hidden="true" />
                                                    </ListboxButton>
                                                </div>
                                                <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                    <ListboxOptions class="absolute right-0 z-10 mt-2 w-48 origin-top-right divide-y divide-gray-200  rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" style="max-height: 250px; overflow-y: auto;">
                                                        <li v-for="(group, key) in statusGroups" :key="key">
                                                            <h2 class="bg-gray-50 px-4 py-2 text-xs font-medium text-gray-900 cursor-default border-b border-gray-200">
                                                                {{ (group.name) }}
                                                            </h2>
                                                            <ul class="text-sm text-gray-800">
                                                                <ListboxOption as="template" v-for="(status, key) in group.statuses" :key="key" :value="status" v-slot="{ active, selected }">
                                                                    <li :class="[active ? 'bg-gray-200 cursor-pointer' : '', 'text-white select-none py-2 px-3 text-xs']"
                                                                        @click="handleStatusChange(status, workorder)">
                                                                        <div class="flex flex-col">
                                                                            <div class="flex justify-between">
                                                                                <span class="inline-flex items-center justify-center rounded-md bg-gray-400/10 px-2 py-0.5 text-xs font-normal ring-1 ring-inset ring-gray-400/20"  :style="{ backgroundColor: group.color }" >{{ (status.name) }}</span>
                                                                                <span v-if="invoice.work_order.status.name === status.name" :class="active ? 'text-indigo-600' : 'text-indigo-600'">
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
                                </td>
                                <td class="whitespace-nowrap py-3 px-3 text-sm text-gray-500" @click="navigate(invoice.id)">
                                    <div class="text-gray-900">Total: {{ $formatAmount(invoice?.payment?.total_amount || 0.00) }}</div>
                                    <div class="text-gray-500">Balance: {{ $formatAmount(invoice?.payment?.total_amount - invoice?.payment?.payment_amount || 0.00) }}</div>
                                </td>
                               <td class="whitespace-nowrap py-3 px-3 text-sm text-gray-500">{{ (invoice?.payment?.transaction_register?.name) }}</td>
                                <td class="whitespace-nowrap py-3 px-3 text-sm text-gray-500" @click="navigate(invoice.id)">{{ formatDistanceToNow(parseISO(invoice.updated_at), { addSuffix: true }) }}</td>
                            </tr>
                            </tbody>
                            <tfoot class="text-center">
                            <tr v-if="invoices.length > 0">
                                <th scope="row" colspan="9">
                                    <div class="flex items-center justify-between bg-white px-4 py-3 sm:px-6">
                                        <div class="flex flex-1 justify-between sm:hidden">
                                            <a href="#" class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Previous</a>
                                            <a href="#" class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Next</a>
                                        </div>
                                        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                                            <div>
                                                <p class="text-sm text-gray-700">
                                                    Showing
                                                    {{ ' ' }}
                                                    <span class="font-medium">{{ invoices_meta.from }}</span>
                                                    {{ ' ' }}
                                                    to
                                                    {{ ' ' }}
                                                    <span class="font-medium">{{ invoices_meta.to }}</span>
                                                    {{ ' ' }}
                                                    of
                                                    {{ ' ' }}
                                                    <span class="font-medium">{{ invoices_meta.total }}</span>
                                                    {{ ' ' }}
                                                    results
                                                </p>
                                            </div>
                                            <div class="flex items-center gap-x-4">
                                                <div class="flex items-center">
                                                    <label class="whitespace-nowrap pr-2 text-sm font-medium text-gray-700">Per Page</label>
                                                    <select name="perPage" v-model="perPage" class="block  rounded-md border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6" style="padding-right: 2.0rem">
                                                        <option value="10">10</option>
                                                        <option value="25">25</option>
                                                        <option value="50">50</option>
                                                        <option value="100">100</option>
                                                    </select>
                                                </div>
                                                <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">

                                                    <template v-for="(link, index) of invoices_links">
                                                        <a v-if="link.label.toLowerCase().includes('previous')" @click="getPage(link)" href="#" class="relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                                                            <span class="sr-only">Previous</span>
                                                            <ChevronLeftIcon class="h-5 w-5" aria-hidden="true" />
                                                        </a>
                                                        <a v-else-if="link.label.toLowerCase().includes('next')" @click="getPage(link)" href="#" class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                                                            <span class="sr-only">Next</span>
                                                            <ChevronRightIcon class="h-5 w-5" aria-hidden="true" />
                                                        </a>
                                                        <a v-else
                                                           :disabled="!link.url"
                                                           v-html="link.label"
                                                           href="#"
                                                           @click="getPage(link)"
                                                           :class="[ link.active ? 'relative z-10 inline-flex items-center bg-indigo-600 px-4 py-2 text-sm font-semibold text-white focus:z-20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600'
                                                        : 'relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0']">
                                                        </a>
                                                    </template>

                                                </nav>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                            </tr>
                            </tfoot>
                        </table>

                        <div v-if="invoices.length === 0" class="text-center py-14">
                            <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                            <h3 class="mt-2 text-sm font-semibold text-gray-900">No results found</h3>
                            <p class="mt-1 text-sm text-gray-500">We couldn't find anything. Please try again.</p>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</template>

<script setup>
import VueDatePicker from '@vuepic/vue-datepicker';
import {differenceInCalendarDays, formatDistanceToNow, parseISO} from 'date-fns';

import {CheckIcon, ChevronDownIcon, ChevronLeftIcon, ChevronRightIcon, FunnelIcon as FunnelIconSolid} from "@heroicons/vue/20/solid/index.js";
import {
    Listbox, ListboxButton,
    ListboxLabel, ListboxOption, ListboxOptions,
    Menu,
    MenuButton,
    MenuItem,
    MenuItems,
    Popover,
    PopoverButton,
    PopoverGroup,
    PopoverPanel
} from "@headlessui/vue";
import { FunnelIcon as FunnelIconOutline, Cog8ToothIcon, MagnifyingGlassIcon } from '@heroicons/vue/24/outline'
import store from "../../store/index.js";
import {capitalize, computed, inject, onMounted, reactive, ref, watch} from "vue";
import { upperFirst} from "lodash";
import {NoSymbolIcon} from "@heroicons/vue/24/outline/index.js";



const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');

onMounted(() => {
    setBreadcrumbs([
        { name: 'Invoices', to: {name: 'Invoice'}, current: true }
    ]);
});



const searchText = ref('');
const dateRange = ref([]);
const perPage = ref(10);

const filters = reactive(
    [
        {
            id: 'status',
            name: 'Status',
            options: store.state.workorder.status.map(status => ({
                value: status,
                label: capitalize(status),
                checked: false
            })),
        },

        {
            id: 'invoice_type',
            name: 'Invoice Type',
            options:[
                {
                    value: 'Work order',
                    label: 'Work order',
                    checked: false
                },{
                    value: "Sale",
                    label: 'Sale',
                    checked: false
                }
            ]
        },
    ]
);
const statusGroups = ref([]);
let typingTimer;
const typingDelay = 500;
watch([searchText, dateRange, perPage, filters], () => {
    clearTimeout(typingTimer);
    typingTimer = setTimeout(() => {
        getInvoices()
    }, typingDelay);
}, { deep: true });
watch([ dateRange, perPage, filters], () => {
        getInvoices()
}, { deep: true });
const invoices = ref([]);
onMounted( () => getInvoices())
function getInvoices(){
    const selectedOptions = filters.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));

    const query = encodeURIComponent(searchText.value);
    const dateRangeString = encodeURIComponent(JSON.stringify(dateRange.value));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));

    store.dispatch('invoice/getInvoices', {url:'/invoices'})

}

watch(()=>store.state.invoice.data,(newVal, oldVal) => {
    invoices.value=newVal
})

const invoices_links = computed((() => store.state.invoice.links))
const invoices_meta = computed((() => store.state.invoice.meta))

function getPage(link){
    if (!link.url || link.active){
        return;
    }
    store.dispatch('invoice/getInvoices', { url: link.url })
}


const stats = computed(() => {
    const counts = {
        scheduled: 0,
        draft: 0,
        'in progress': 0,
        completed: 0
    };

    // workorders.value.forEach(workorder => {
    //     if (counts.hasOwnProperty(workorder.status)) {
    //         counts[workorder.status]++;
    //     }
    // });

    return [
        { name: 'Scheduled', value: counts.scheduled, color: 'fill-red-300' },
        { name: 'Draft', value: counts.draft, color: 'fill-green-300' },
        { name: 'In Progress', value: counts['in progress'], color: 'fill-blue-300' },
        { name: 'Completed', value: counts.completed, color: 'fill-indigo-300' }
    ];
});

function updateTime(futureDate) {
    if(!futureDate){
        return '';
    }
    const now = new Date();
    const targetDate = new Date(futureDate);
    const diffDays = differenceInCalendarDays(targetDate, now);

    // Handling the pluralization of "day/days"
    const dayWord = Math.abs(diffDays) === 1 ? 'Day' : 'Days';

    if (diffDays > 0) {
        return `${diffDays} ${dayWord} left`;
    } else if (diffDays < 0) {
        return `Overdue by ${Math.abs(diffDays)} ${dayWord}`;
    } else {
        return 'Today';
    }
}
function navigate(id){
    // router.push({ name: 'WorkOrderDetails', params: { id: id } });
}

const payment = (workorder) => {
    let payments = workorder.payments || []
    let total_payment = 0.0;
    if (payments.length === 0) {
        return {
            'paid' : 0.0,
            'balance' : workorder.quote.total
        }
    }

    total_payment = payments.reduce((total, payment) => {
        return total + payment.payment_amount;
    }, 0);

    return {
        'paid' : total_payment,
        'balance' : parseFloat(workorder.quote.total) - total_payment
    }
}

const handleStatusChange = (newStatus, workorder) => {
    if (workorder.status !== newStatus) {
        workorder.status = newStatus;
        store.state.workorder.data = workorder
        store.dispatch('workorder/createWorkorder').then( () => {
            store.dispatch('notification/showSuccessNotification', { message: `Changed Status to ${ upperFirst(newStatus) }` }, { root: true });
        })
    } else {
        console.log("Status unchanged");
    }
};

function clearAll(){
    filters.forEach(section => {
        section.options.forEach(option => {
            option.checked = false
        })
    })
    searchText.value = '';
    dateRange.value = [];
    getInvoices()
}
</script>
<style scoped>

.scrollbar-hide::-webkit-scrollbar {
    display: none;
}

/* For IE, Edge and Firefox */
.scrollbar-hide {
    -ms-overflow-style: none;  /* IE and Edge */
    scrollbar-width: 20px;  /* Firefox */

}
</style>
