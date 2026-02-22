<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30"  @close="close">
            <div class="fixed inset-0" />
            <div class="fixed inset-0 overflow-hidden">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                        <TransitionChild as="template" enter="transform transition ease-in-out duration-500 sm:duration-700" enter-from="translate-x-full" enter-to="translate-x-0" leave="transform transition ease-in-out duration-500 sm:duration-700" leave-from="translate-x-0" leave-to="translate-x-full">
                            <DialogPanel class="pointer-events-auto w-screen max-w-2xl">
                                <div class="flex  h-full flex-col overflow-y-scroll bg-white shadow-xl">
                                    <div class="flex-1">
                                        <!-- Header -->
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle class="text-base font-semibold leading-6 text-gray-900">Commission Rule</DialogTitle>
                                                    <p class="text-sm text-gray-500">Add commission rule for employee.</p>
                                                </div>
                                                <div class="flex h-7 items-center">
                                                    <button type="button" class="relative text-gray-400 hover:text-gray-500" @click="close">
                                                        <span class="absolute -inset-2.5" />
                                                        <span class="sr-only">Close panel</span>
                                                        <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                                    </button>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="space-y-6 sm:space-y-0 sm:divide-gray-200 sm:py-0">
                                            <div class="mb-2 grid grid-cols-1 gap-y-6 gap-x-6  sm:grid-cols-6 px-6 py-6">
                                                <div class="sm:col-span-full">
                                                    <div>
                                                        <div class="w-full">
                                                            <div class="w-full">
                                                                <div class="space-y-2 overflow-x-auto sm:grid sm:gap-4 sm:space-y-0 sm:py-2">
                                                                    <table class="w-full table-auto">
                                                                        <thead class="bg-gray-100">
                                                                            <tr class="text-sm leading-6 text-gray-900 border-b border-gray-900/5">
                                                                                <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold text-gray-900 max-w-16 w-16">
                                                                                </th>
                                                                                <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold text-gray-900">
                                                                                    <span>Description</span>
                                                                                </th>
                                                                                <th scope="colgroup" colspan="1" class="px-3 py-3.5 text-left font-semibold whitespace-nowrap text-gray-900">
                                                                                    Payout
                                                                                </th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr
                                                                                v-if="commissions?.length > 0 && !isCommissionLoading"
                                                                                v-for="(item, key) in commissions"
                                                                                :key="key"
                                                                                class="border-b py-3.5 border-gray-900/10"
                                                                                :class="{
                                                                                    'bg-indigo-50/60': isSelected(item),
                                                                                }"
                                                                            >
                                                                                <td class="px-3 py-3.5 align-middle">
                                                                                    <input
                                                                                        type="checkbox"
                                                                                        :checked="isSelected(item)"
                                                                                        v-tooltip="'Apply Commission'"
                                                                                        @change="handleCheckboxChange(item)"
                                                                                        :value="item"
                                                                                        class="cursor-pointer h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600"
                                                                                    />
                                                                                </td>
                                                                                <td class="px-3 text-sm text-gray-500 align-middle leading-6">
                                                                                    {{ getRulePreview(item) }}
                                                                                </td>
                                                                                <td class="px-3 py-3.5 text-sm text-gray-500 align-middle leading-6">
                                                                                    {{ getCommissionSummary(item) }}
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                    <div v-if="commissions?.length === 0 && !isCommissionLoading" class="border-b border-gray-900/5 px-6 py-6 text-center text-sm sm:px-14">
                                                                        <NoSymbolIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                                                                        <p class="mt-4 font-semibold text-gray-900">No results found</p>
                                                                        <p class="mt-2 text-gray-500">We couldn't find anything. Please try again.</p>
                                                                    </div>
                                                                    <div v-if="isCommissionLoading" class="py-6 w-full flex justify-center items-center flex-col min-h-64">
                                                                        <Loader :isLoading="isCommissionLoading" />
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex-shrink-0 flex-1 flex justify-end items-end  ">
                                        <div class="flex flex-1 justify-end space-x-3 border-t border-gray-200 px-4 py-5 sm:px-6">
                                            <button type="button"
                                                    class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                    @click="close">
                                                Cancel
                                            </button>
                                            <button type="button"  @click="saveCommission"
                                                    class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                                Save
                                            </button>

                                        </div>
                                    </div>
                                </div>
                            </DialogPanel>
                        </TransitionChild>
                    </div>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>

</template>

<script setup>
import {computed, ref, watch} from 'vue'

import {
    Dialog,
    DialogPanel,
    DialogTitle,
    TransitionChild,
    TransitionRoot
} from '@headlessui/vue'
import { XMarkIcon, NoSymbolIcon } from '@heroicons/vue/24/outline'
import store from "../../../../store/index.js";
import Loader from "../../../reuseable/Loader.vue";
const props = defineProps(['open','selectedCommission','userID'])
const commissions = computed(() => store.state.commission.data);
let employees = computed(()=> store.state.users.data)
const currency = computed(() => {
    const currencyValue = store.state.app.business_setting?.currency || '$';
    return currencyValue.split('-')[1] || '$';
});
const user = ref(null);
const emit = defineEmits(['close'])
const isCommissionLoading = ref(false);
const selectedCommission = ref([]);
const close = () => {
    emit('close')
    selectedCommission.value = []
}
watch(() => props.open, (newVal) => {
    if(newVal){
        getCommissions()
        selectedCommission.value = Array.isArray(props.selectedCommission)
            ? [...props.selectedCommission]
            : [];
        user.value = props.userID;
    }
})

function getCommissions() {
    isCommissionLoading.value = true
    store.dispatch('commission/getCommissions').catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Error fetching Commissions' }, { root: true });
    }).finally(()=> isCommissionLoading.value = false);
}

function isSelected(item) {
    return selectedCommission.value.some((i) => i.id === item.id);
}

function handleCheckboxChange(item) {
    const existed = selectedCommission.value.find((i)=>i.id === item.id)
    if (existed) {
        selectedCommission.value = selectedCommission.value.filter(i => i.id !== item.id);
    } else {
        selectedCommission.value.push(item);
    }
}


async function saveCommission(){
    const payload= {
        id: user.value,
        data: {
            commission_rules: selectedCommission.value.map((i) => i.id)
        }
    }
    store.dispatch('users/applyCommissions', payload).then((res) => {
        store.dispatch('notification/showSuccessNotification', { message: 'Applied Successfully' }, { root: true });
        store.dispatch('users/getUsers')
        close();
    }).catch(()=>{
        store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
    })

}
function getUser(id) {
    return employees.value.find((emp)=> emp.id === id) ?? {}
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
};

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
};
</script>
