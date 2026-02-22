<template>
    <div class="max-w-8xl px-8">
        <div class="flow-root flex-grow-1">
            <div class="-mx-2 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-10">
                <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-2">

                    <div class="flex items-center justify-between gap-x-3">
                        <div class="pb-6 ">
                            <h2 class="text-base font-semibold leading-7 text-gray-900">Basic Commission
                                Rules</h2>
                            <p class="mt-1 text-sm leading-6 text-gray-500">Create a rule-based commission with simple
                                conditions</p>
                        </div>
                        <div v-has-permission="'create-payroll-and-commissions'" @click="openCommissionDrawer(null, 'basic')"
                            type="button"
                            class="flex cursor-pointer rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                            <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white text-sm font-semibold"
                                aria-hidden="true" />
                            Basic Commission Rule
                        </div>
                    </div>
                    <div class="">
                        <div class="space-y-2 overflow-x-auto  sm:grid sm:gap-4 sm:space-y-0">
                            <table class="w-full table-auto">
                                <thead class="bg-gray-100">
                                    <tr class="text-sm leading-6 text-gray-900 border-b border-gray-900/5">

                                        <th scope="colgroup" colspan="1"
                                            class="px-3 py-3.5 text-left font-semibold text-gray-900">
                                            <span>Description</span>
                                        </th>
                                        <th scope="colgroup" colspan="1"
                                            class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                                            Payout
                                        </th>
                                        <th scope="colgroup" colspan="1"
                                            class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                                            Notes
                                        </th>

                                        <th scope="colgroup" colspan="1"
                                            class="px-3 py-3.5 text-left font-semibold text-gray-900">

                                        </th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr v-if="basicCommissions?.length > 0 && !isLoading" v-for="(item, key) in basicCommissions"
                                        :key="key" class="border-b py-3.5 border-gray-900/10">
                                        <td class="">
                                            <div class="px-3 text-sm text-gray-500">{{ getRulePreview(item) }}</div>
                                        </td>
                                        <td class="px-4 py-5 text-sm text-gray-500 ">{{ getCommissionSummary(item) }}
                                        </td>
                                        <td class="px-4 py-5 text-sm text-gray-500 ">{{ item?.notes || item?.description
                                        }}</td>
                                        <td class="px-4 py-5 text-sm text-gray-500  flex justify-end items-center">
                                            <button @click="openCommissionDrawer(item, 'basic')" type="button"
                                                class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500">
                                                View
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div v-if="basicCommissions?.length === 0 && !isLoading"
                                class="border-b border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
                                <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                                <p class="mt-4 font-semibold text-gray-900">No results found</p>
                                <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
                            </div>
                            <div v-if="isLoading"
                                class="py-6 w-full flex justify-center items-center flex-col min-h-64">
                                <Loader :isLoading="isLoading" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-2 mt-12">

                    <div class="flex items-center justify-between gap-x-3">
                        <div class="pb-6 ">
                            <h2 class="text-base font-semibold leading-7 text-gray-900">Product/Service Commission Rules</h2>
                            <p class="mt-1 text-sm leading-6 text-gray-500">Create a rule-based Product/Service commission with simple conditions</p>
                        </div>
                        <div v-has-permission="'create-payroll-and-commissions'" @click="openCommissionDrawer(null, 'exceptional')"
                            type="button"
                            class="flex cursor-pointer rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                            <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white text-sm font-semibold"
                                aria-hidden="true" />
                            Product/Service Commission Rule
                        </div>  
                    </div>
                    <div class="">
                        <div class="space-y-2 overflow-x-auto  sm:grid sm:gap-4 sm:space-y-0 ">
                            <table class="w-full table-auto">
                                <thead class="bg-gray-100">
                                    <tr class="text-sm leading-6 text-gray-900 border-b border-gray-900/5">

                                        <th scope="colgroup" colspan="1"
                                            class="px-3 py-3.5 text-left font-semibold text-gray-900">
                                            <span>Description</span>
                                        </th>
                                        <th scope="colgroup" colspan="1"
                                            class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                                            Payout
                                        </th>
                                        <th scope="colgroup" colspan="1"
                                            class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                                            Notes
                                        </th>

                                        <th scope="colgroup" colspan="1"
                                            class="px-3 py-3.5 text-left font-semibold text-gray-900">

                                        </th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr v-if="exceptionalCommissions?.length > 0 && !isLoading" v-for="(item, key) in exceptionalCommissions"
                                        :key="key" class="border-b py-3.5 border-gray-900/10">
                                        <td class="">
                                            <div class="px-3 text-sm text-gray-500">{{ getRulePreview(item) }}</div>
                                        </td>
                                        <td class="px-4 py-5 text-sm text-gray-500 ">{{ getCommissionSummary(item) }}
                                        </td>
                                        <td class="px-4 py-5 text-sm text-gray-500 ">{{ item?.notes || item?.description
                                            }}</td>
                                        <td class="px-4 py-5 text-sm text-gray-500  flex justify-end items-center">
                                            <button @click="openCommissionDrawer(item, 'exceptional')" type="button"
                                                class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500">
                                                View
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div v-if="exceptionalCommissions?.length === 0 && !isLoading"
                                class="border-b border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
                                <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                                <p class="mt-4 font-semibold text-gray-900">No results found</p>
                                <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
                            </div>
                            <div v-if="isLoading"
                                class="py-6 w-full flex justify-center items-center flex-col min-h-64">
                                <Loader :isLoading="isLoading" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <CommissionDrawer :open="commissionDrawerOpen" :selectedCommission="selectedCommission"
        :type="selectedCommissionType"
        @close="closeCommissionDrawer" />
</template>
<script setup>
import { computed, onMounted, ref, inject } from 'vue';
import CommissionDrawer from "./CommissionDrawer.vue";
import { NoSymbolIcon, PlusIcon } from "@heroicons/vue/24/outline/index.js";
import Loader from "../../../reuseable/Loader.vue";
const setBreadcrumbs = inject('setBreadcrumbs');
import store from "../../../../store/index.js";
const basicCommissions = computed(() => store.state.commission.data.filter(item => item.commission_type === 'basic'));
const exceptionalCommissions = computed(() => store.state.commission.data.filter(item => item.commission_type === 'exceptional'));
let employees = computed(() => store.state.users.data)
const currency = computed(() => {
    const currencyValue = store.state.app.business_setting?.currency || '$';
    return currencyValue.split('-')[1] || '$';
});
const selectedCommissionType = ref(null);
onMounted(() => {
    setBreadcrumbs([
        { name: 'Settings', to: { name: 'Settings' }, current: false },
        { name: 'Payroll & Commission Rules', to: { name: 'PayrollAndCommissionsSetting', hash: '#payroll' }, current: false },
    ]);
    getCommissions();
});
const commissionDrawerOpen = ref(false);
const isLoading = ref(false);
const selectedCommission = ref(null);
const openCommissionDrawer = (item, type) => {
    commissionDrawerOpen.value = true;
    selectedCommission.value = JSON.parse(JSON.stringify(item));
    selectedCommissionType.value = type;
};
const closeCommissionDrawer = () => {
    commissionDrawerOpen.value = false;
    selectedCommission.value = null;
};
function getUser(id) {
    return employees.value.find((emp) => emp.id === id) ?? {}
}
const buildConditionStrings = (metadata) => {
    if (!metadata) return [];
    const condTypeLabel = metadata.condition_type === 'profit' ? 'Profit' : 'Total';
    const conditions = Array.isArray(metadata.conditions) ? metadata.conditions : [];

    return conditions
        .filter(condition => {
            if (!condition) return false;
            const value = condition.value;
            if (value === null || value === undefined || value === '') {
                return false;
            }
            const numericValue = Number(value);
            if (!Number.isNaN(numericValue) && numericValue === 0) {
                return false;
            }
            return true;
        })
        .map(condition => {
            const valueText = `${currency.value}${condition.value}`;
            return `${condTypeLabel} ${condition.operator} ${valueText}`;
        });
};

const getRulePreview = (item) => {
    if (!item) return '';

    const parts = [];
    const metadata = item.metadata || {};

    const entityText = metadata.entity ? metadata.entity.replace('_', ' ') : '';
    const eventText = metadata.event ? metadata.event.toLowerCase() : '';

    if (entityText || eventText) {
        let whenPart = 'When';

        if (entityText) {
            whenPart += ` ${entityText}`;
        }

        if (eventText) {
            whenPart += ` ${eventText}`;
        }

        if (metadata.status?.name) {
            whenPart += ` "${metadata.status.name}"`;
        }

        const inventoryName = (() => {
            const inventoryMeta = metadata.inventory ?? null;
            if (!inventoryMeta) {
                return null;
            }

            if (typeof inventoryMeta === 'string') {
                return inventoryMeta;
            }

            if (inventoryMeta?.name) {
                return inventoryMeta.name;
            }

            if (inventoryMeta?.original?.name) {
                return inventoryMeta.original.name;
            }

            return null;
        })();

        if (inventoryName) {
            whenPart += ` ${inventoryName}`;
        }

        const inventoryCategoryName = (() => {
            const categoryMeta = metadata.inventory_category ?? null;
            if (!categoryMeta) {
                return null;
            }

            if (typeof categoryMeta === 'string') {
                return categoryMeta;
            }

            if (categoryMeta?.name) {
                return categoryMeta.name;
            }

            if (categoryMeta?.original?.name) {
                return categoryMeta.original.name;
            }

            return null;
        })();

        if (inventoryCategoryName) {
            whenPart += ` ${inventoryCategoryName}`;
        }

        parts.push(whenPart);
    }

    const conditionParts = [];

    if (metadata.assigned_user_id) {
        const employee = getUser(metadata.assigned_user_id);
        if (employee?.full_name) {
            conditionParts.push(`assigned to ${employee.full_name}`);
        }
    }

    const condStrs = buildConditionStrings(metadata);
    if (condStrs.length > 0) {
        conditionParts.push(...condStrs);
    }

    if (conditionParts.length > 0) {
        parts.push(`and ${conditionParts.join(' and ')}`);
    }

    if (item.amount) {
        if (item.type === '%') {
            parts.push(`give commission of ${item.amount}%`);
        } else {
            const symbol = currency.value || '$';
            parts.push(`give commission of ${symbol}${item.amount}`);
        }
    }

    return parts.length > 0 ? `${parts.join(', ')}.` : '';
}

const getCommissionSummary = (item) => {
    if (!item) return '';
    const metadata = item.metadata || {};
    const condType = metadata.condition_type === 'profit' ? 'Profit' : 'Total';

    const base =
        item.type === '%'
            ? `${item.amount}% of ${condType}`
            : `${currency.value}${item.amount}`;

    const conditionStrings = buildConditionStrings(metadata);

    if (conditionStrings.length === 0) {
        return base;
    }

    return `${base} if ${conditionStrings.join(' and ')}`;
}
function getCommissions() {
    isLoading.value = true
    store.dispatch('commission/getCommissions').catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Error fetching Commissions' }, { root: true });
    }).finally(() => isLoading.value = false);
}


</script>
