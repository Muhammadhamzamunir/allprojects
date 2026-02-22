<template class="p-6 flex flex-col gap-6">
       <div>
           <div class="grid grid-cols-1 sm:hidden mb-4">
               <select
                   v-model="selectedTab"
                   @change="setActiveTab(selectedTab)"
                   aria-label="Select a tab"
                   class="col-start-1 row-start-1 w-full appearance-none rounded-md bg-white py-2 pr-8 pl-3 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600">
                   <option v-for="tab in tabs" :key="tab.name" :value="tab.name">{{ tab.name }}</option>
               </select>
               <ChevronDownIcon class="pointer-events-none col-start-1 row-start-1 mr-2 size-5 self-center justify-self-end fill-gray-500" aria-hidden="true" />
           </div>

           <div class="hidden sm:block mb-4">
               <div class="border-b border-gray-200">
                   <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                       <a
                           v-for="tab in tabs"
                           :key="tab.name"
                           href="#"
                           @click.prevent="setActiveTab(tab.name)"
                           :class="[selectedTab === tab.name ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700',
                                        'group inline-flex items-center border-b-2 px-1 pb-4 text-sm font-medium']"
                           :aria-current="selectedTab === tab.name ? 'page' : undefined">
                           <component
                               :is="tab.icon"
                               :class="[selectedTab === tab.name ? 'text-indigo-500' : 'text-gray-400 group-hover:text-gray-500', 'mr-2 -ml-0.5 size-5']"
                               aria-hidden="true"
                           />
                           <span>{{ tab.name }}</span>
                       </a>
                   </nav>
               </div>
           </div>
           <div v-if="selectedTab === 'Overview'">
               <TransactionsLedgerComponent/>
           </div>
           <div v-if="selectedTab === 'Balances'">
               <BalancesComponent/>
           </div>
           <div v-if="selectedTab === 'Incomes'">
               <IncomesComponent/>
           </div>
           <div v-if="selectedTab === 'Expenses'">
               <ExpenseComponent/>
           </div>
           <div v-if="selectedTab === 'Payrolls'">
               <PayrollsComponent/>
           </div>
           <div v-if="selectedTab === 'Refunds'">
               <RefundComponent/>
           </div>
           <div v-if="selectedTab === 'Invoices'">
               <InvoicesComponent/>
           </div>
       </div>


</template>

<script setup>
import {
    ArrowTrendingDownIcon,
    BookOpenIcon,
} from '@heroicons/vue/20/solid'
import { CurrencyDollarIcon, ReceiptPercentIcon,ArrowDownOnSquareIcon, ArrowTrendingUpIcon,NewspaperIcon
} from "@heroicons/vue/24/outline/index.js";
import router from "../../router/router.js";
import TransactionsLedgerComponent from "./transactionLedger/TransactionsLedgerComponent.vue";
import BalancesComponent from "./balances/BalancesComponent.vue";
import IncomesComponent from "./incomes/IncomesComponent.vue";
import ExpenseComponent from "./expenses/ExpenseComponent.vue";
import PayrollsComponent from "./payrolls/PayrollsComponent.vue";
import InvoicesComponent from "./invoices/InvoicesComponent.vue";
import {inject, onMounted, ref, watch} from "vue";
import {
    ChevronDownIcon
} from "@heroicons/vue/20/solid/index.js";
import RefundComponent from "./refund/RefundComponent.vue";
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
onMounted(() => {
    if (setBreadcrumbs) {
        setBreadcrumbs([
            { name: 'Finance', to: {name: 'finance'}, current: true },
        ]);
    }
});
// Track selected tab
const selectedTab = ref("Overview");
const statuses = {
    Paid: 'text-green-700 bg-green-50 ring-green-600/20',
    Withdraw: 'text-gray-600 bg-gray-50 ring-gray-500/10',
    Overdue: 'text-red-700 bg-red-50 ring-red-600/10',
}
const tabs = [
    {
        id: 1,
        name: 'Overview',
        icon: BookOpenIcon,
        to: 'Transactions',
        iconForeground: 'text-purple-700',
        iconBackground: 'bg-purple-50',
        current: true
    },
    {
        id: 2,
        name: 'Incomes',
        icon: ArrowTrendingDownIcon,
        to: 'Incomes',
        iconForeground: 'text-teal-700',
        iconBackground: 'bg-teal-50',
        current: false
    },
    {
        id: 3,
        name: 'Expenses',
        icon: ArrowTrendingUpIcon,
        to: 'Expenses',
        iconForeground: 'text-purple-700',
        iconBackground: 'bg-purple-50',
        current: false
    },
    {
        id: 4,
        name: 'Balances',
        icon: ReceiptPercentIcon ,
        to: 'Balances',
        iconForeground: 'text-sky-700',
        iconBackground: 'bg-sky-50',
        current: false
    },
    {
        id: 5,
        name: 'Payrolls',
        icon: CurrencyDollarIcon,
        to: 'Payrolls',
        iconForeground: 'text-sky-700',
        iconBackground: 'bg-sky-50',
        current: false
    },
    {
        id: 6,
        name: 'Refunds',
        icon: ArrowDownOnSquareIcon,
        to: 'Refunds',
        iconForeground: 'text-sky-700',
        iconBackground: 'bg-sky-50',
        current: false
    },
    {
        id: 6,
        name: 'Invoices',
        icon: NewspaperIcon,
        to: 'Invoices',
        iconForeground: 'text-sky-700',
        iconBackground: 'bg-sky-50',
        current: false
    }
]

function navigate(to){
    router.push({ name: to });
}

function setActiveTab(tab) {
    selectedTab.value = tab;
    router.push({ path: '/finance', hash: `#${tab}` });
}

function setActiveTabFromHash() {
    const hash = router.currentRoute.value.hash.replace('#', '');
    if (tabs.some((tab) => tab.name === hash)) {
        selectedTab.value = hash;
    } else {
        selectedTab.value = 'Overview';
    }
}

watch(() => router.currentRoute.value.hash, (newHash) => {
        setActiveTabFromHash();
    }, { immediate: true });
</script>
