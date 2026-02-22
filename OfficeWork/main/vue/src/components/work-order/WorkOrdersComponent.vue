<template>
    <div class="">
        <div class="max-w-8xl px-8  ">
            <div class="flow-root relative">
                <div class="-mx-2 -my-2  sm:-mx-6 lg:-mx-10 scrollbar-hide relative">
                    <div
                        class="inline-block overflow-visible relative max-w-full min-w-full py-2 align-middle sm:px-6 lg:px-2">
                        <div class="py-2 flex items-center justify-between flex-wrap"
                            :class="[$equal(selectedTab?.value, 'calender') ? 'absolute top-2' : 'block']">
                            <div>
                                <div class="isolate inline-flex rounded-md shadow-sm">
                                    <button v-for="(tab, index) in tabs" :key="tab.name" type="button"
                                        @click.prevent="selectTab(tab)" :class="[
                                            'relative inline-flex items-center justify-center px-3 py-2 text-sm font-semibold ring-1 ring-inset focus:z-10',
                                            index === 0 ? 'rounded-l-md' : '',
                                            index === tabs.length - 1 ? 'rounded-r-md' : '',
                                            index !== 0 ? '-ml-px' : '',
                                            tab.current
                                                ? 'bg-indigo-600 text-white ring-indigo-600'
                                                : 'bg-white text-gray-600 ring-gray-300 hover:bg-gray-50'
                                        ]">
                                        <component :is="tab.icon" class="h-5 w-5 " />
                                    </button>
                                </div>
                            </div>
                            <div v-if="selectedTab?.value !== 'calender'"
                                class=" flex items-center justify-end gap-x-3">
                                <router-link type="button" :to="{ name: 'EstimateCreate' }"
                                    class="block flex rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                    <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white text-sm font-semibold"
                                        aria-hidden="true" />
                                    New Estimate
                               </router-link>

                                <router-link type="button" :to="{ name: 'WorkOrderCreate' }"
                                    class="block flex rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                    <PlusIcon class="-ml-0.5 mr-1.5 h-5 w-5 text-white text-sm font-semibold"
                                        aria-hidden="true" />
                                    New Work Order
                                </router-link>
                            </div>
                        </div>



                        <div v-if="$equal(selectedTab?.value, 'table')">
                            <TableComponent :data="workorders" :columns="columns" :perPage="perPage"
                                :isLoading="isLoading" :meta="meta" :filters="filters" :statusGroups="statusGroups"
                                :favouritesFilters="favouritesFilters" @updateColumns="handleColumnsChange"
                                @updateDateAndSearchTextAndPerPage="handleUpdateDateAndSearchTextAndPerPage"
                                @updateFiltersORDateRangeOrPerPageOrSearchText="handleUpdateFiltersORDateRangeOrPerPageOrSearchText"
                                @updatePage="handleUpdatePage" @navigate="handleNavigate"
                                @updateStatus="handleUpdateStatus" />
                        </div>
                        <div v-if="$equal(selectedTab?.value, 'kanban')">
                            <KanBanWorkOrder />
                        </div>
                        <div v-if="$equal(selectedTab?.value, 'calender')">
                            <ScheduleComponent />
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <ConfirmationModal :open="confirmationModalOpen" :modalFor="confirmationModalFor" @confirm="cancelWorkOrder"
        @close="closeConfirmationModal" />
</template>

<script setup>
import KanBanWorkOrder from "./KanBanWorkOrder.vue";
import ScheduleComponent from "../schedule/ScheduleComponent.vue";
import { TableCellsIcon, CalendarDaysIcon } from "@heroicons/vue/20/solid/index.js";
import { ViewColumnsIcon, PlusIcon } from '@heroicons/vue/24/outline'
import store from "../../store/index.js";
import { capitalize, computed, inject, onMounted, reactive, ref, watch } from "vue";
import router from "../../router/router.js";
import TableComponent from "../reuseable/TableComponent.vue";
import ConfirmationModal from "../reuseable/ConfirmationModal.vue";
let workorderStatusGroups = ref([]);
let estimateStatusGroups = ref([]);
const workorder = computed(() => store.state.workorder.data);
const breadcrumbs = inject('breadcrumbs');
const setBreadcrumbs = inject('setBreadcrumbs');
const isLoading = ref(false);
const dp = ref();
const tabs = ref([
    { name: 'Table', value: 'table', icon: TableCellsIcon, current: false },
    { name: 'Kan ban', value: 'kanban', icon: ViewColumnsIcon, current: false },
    { name: 'Calender', value: 'calender', icon: CalendarDaysIcon, current: false },
]);
onMounted(async () => {
    setBreadcrumbs([
        { name: 'Work Orders', to: { name: 'WorkOrders' }, current: true }
    ]);

    await Promise.all([getWorkOrderPreference()]);
});
const selectedTab = computed(() => {
    return tabs.value.find(tab => tab.current);
});

function selectTab(selectedTab) {
    const payload = {
        id: store.state.workorder.preferences?.id || null,
        table_name: 'work_orders',
        metadata: { display_type: selectedTab }
    }
    store.dispatch('table/storeDisplaySetting', payload).then((res) => {
        tabs.value.forEach(tab => {
            tab.current = tab.name === selectedTab.name;
        })
    }).catch(() => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });

}

const current_branch = computed(() => store.state.app.current_branch ?? null)
const isWorkOrdersFetched = ref(false);
function getStatusGroups() {
    isLoading.value = true
    store.dispatch('statusGroup/get', { url: `/status-groups?is_visible=true` }).then(res => {
        let data = res.data.data

        workorderStatusGroups.value = data.filter(item => item.groupable_type === 'work_order');
        estimateStatusGroups.value = data.filter(item => item.groupable_type === 'estimate');
    }).catch(error => {
        if (![401, 419].includes(error.response.status)) {
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        }
    }).finally(() => {
        if (isWorkOrdersFetched.value === true) {
            isLoading.value = false
        }
    });
}
function getWorkOrderPreference() {
    store.dispatch('table/get', { url: '/table-preferences?table_name=work_orders' }).then(res => {
        if (!res.data.preferences || !res.data?.preferences?.metadata) {
            selectTab(tabs.value[0])
        }
    }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    })
}

const statusGroups = ref([]);

watch(() => store.state.statusGroup.data, (newVal) => {
    statusGroups.value = [...newVal];
    updateStatusOptions();
}, { deep: true });

function updateStatusOptions() {
    const statusOptions = statusGroups.value.reduce((acc, statusGroup) => {
        const nestedStatuses = statusGroup.statuses
            .filter(status => status.status_group.groupable_type !== 'leads' && status.status_group.groupable_type !== 'invoice')
            .map(status => ({
                value: status.name,
                label: capitalize(status.name),
                checked: false
            }));

        return acc.concat(nestedStatuses);
    }, []);

    const index = filters.findIndex(option => option.id === 'status');
    if (index !== -1) {
        filters[index].options = statusOptions;
    } else {
        filters.push({
            id: 'status',
            name: 'Status',
            options: statusOptions
        });
    }
}
const workorders = computed((() => store.state.workorder.workorders))
const meta = computed((() => store.state.workorder.meta))
const stats = computed((() => store.state.workorder.stats))
const order_types = computed((() => store.state.workorder.order_types))
const total = computed(() => stats.value.reduce((sum, stat) => sum + stat.value, 0));
const searchText = ref('');
const dateRange = ref([]);
const perPage = ref(10);
const filters = reactive(
    [
        {
            id: 'branches',
            name: 'Locations',
            options: store.state.app.business_branches.map(status => ({
                value: status.id,
                label: capitalize(status.branch_name),
                checked: status.id === current_branch.value.id
            })),
        },
        {
            id: 'status',
            name: 'Status',
            options: statusGroups.value.map(status => ({
                value: status.name,
                label: capitalize(status.name),
                checked: false
            })),
        },
        {
            id: 'priority',
            name: 'Priority',
            options: store.state.workorder.priority.map(priority => ({
                value: priority,
                label: capitalize(priority),
                checked: false
            })),
        },
        {
            id: 'order_type',
            name: 'Order Type',
            options: store.state.workorder.order_types?.map(orderType => ({
                value: orderType.id,
                label: capitalize(orderType.name),
                checked: false
            })),
        },
        {
            id: 'type',
            name: 'Type',
            options: [
                {
                    value: 'Workorder',
                    label: 'Work Order',
                    checked: false
                },
                {
                    value: 'Estimate',
                    label: 'Estimate',
                    checked: false
                },

            ],
        },
    ]
);

watch(
    [() => store.state.app.business_branches, current_branch],
    ([branches = [], curBranch]) => {
        const curId = curBranch?.id ?? null;

        filters[0].options = branches.map(branch => ({
            value: branch.id,
            label: capitalize(branch.branch_name),
            checked: curId !== null ? branch.id === curId : false,
        }));
    },
    { immediate: true }
);

const display_type = computed(() => store.state.workorder.preferences?.metadata?.display_type)
watch(display_type, (newVal) => {
    if (newVal) {
        tabs.value = tabs.value.map((data) => {
            return {
                ...data,
                current: data.value === newVal.value
            };
        });
    }
});

watch(selectedTab, async (newVal, oldValue) => {
    if (newVal && newVal.value !== oldValue?.value && newVal.value === 'table') {
        await Promise.all([getStatusGroups(), getOrderTypes()]);
    }
})
watch(order_types, (newVal) => {
    Object.assign(filters, filters.map((filter) => {
        if (filter.id === 'order_type') {
            return {
                ...filter,
                options: newVal?.length > 0 ? newVal?.map(orderType => ({
                    value: orderType?.name,
                    label: capitalize(orderType.name),
                    checked: false
                })) : [],
            };
        } else {
            return filter;
        }
    }))
}, { immediate: true });


function getOrderTypes() {
    store.dispatch("workorder/getOrderTypes")
        .catch((error) => {
            store.dispatch("notification/showErrorNotification", { message: "Something went wrong" }, { root: true });
        });
}

const columns = computed(() => {
    const storedColumns = store.state.workorder.preferences?.columns || [];
    const defaultCols = defaultColumns.value;
    const defaultMap = new Map(defaultCols.map(col => [col.id, col]));
    const orderedFromStored = storedColumns
        .map(stored => {
            const defaultColumn = defaultMap.get(stored.id);
            if (!defaultColumn) return null;

            return reactive({
                ...stored,
                key: defaultColumn.key,
                label: defaultColumn.label,
                value: defaultColumn?.value || null,
                sort_on: defaultColumn.sort_on,
                sorted: defaultColumn.sorted,
            });
        })
        .filter(Boolean);

    const storedIds = new Set(storedColumns.map(col => col.id));
    const newColumns = defaultCols
        .filter(defaultCol => !storedIds.has(defaultCol.id));
    return [...orderedFromStored, ...newColumns];
});

const favouritesFilters = computed(() => store.state.workorder.preferences?.favourite_filters || []);
const defaultColumns = ref([
    { id: 1, label: 'ID', key: 'uid', sort_on: 'uid', visible: true, sorted: 'not' },
    { id: 2, label: 'Client', key: 'lead.client', value: 'lead.client', sort_on: 'lead.client.clientable.full_name', visible: true, sorted: 'not' },
    { id: 3, label: 'Item/Service', key: 'item_or_service', sort_on: 'item_or_service.serial_number', visible: true, sorted: 'not' },
    { id: 4, label: 'Location', key: 'item_or_service.location.name', sort_on: 'item_or_service.location.name', visible: true, sorted: 'not' },
    { id: 5, label: 'Status', key: 'status', sort_on: 'status.name', visible: true, sorted: 'not' },
    { id: 6, label: 'Schedule Date', key: 'expected_date', value: 'schedule_date', sort_on: 'schedule_date', visible: true, sorted: 'not' },
    { id: 7, label: 'Assigned', key: 'employee_only_image', value: 'employee', sort_on: 'dynamic_attributes.order_details.Assigned.name', visible: true, sorted: 'not' },
    { id: 8, label: 'Order Type', key: 'order_type.name', value: 'order_type.name', sort_on: 'order_type.name', visible: true, sorted: 'not' },
    { id: 14, label: 'Type', key: 'type', value: 'type', sort_on: 'type', visible: true, sorted: 'not' },
    { id: 9, label: 'Due Date', key: 'due_date', sort_on: 'due_date', visible: true, sorted: 'not' },
    { id: 10, label: 'Billing', key: 'billing', sort_on: 'quote.total', visible: true, sorted: 'not' },
    { id: 11, label: 'Invoice', key: 'invoices', value: 'invoices', sort_on: 'invoices.at(-1).status.name', visible: true, sorted: 'not' },
    { id: 12, label: 'Last Updated', key: 'updated_at', sort_on: 'updated_at', visible: true, sorted: 'not' },
    { id: 13, label: 'Created', key: 'created_at', sort_on: 'created_at', visible: false, sorted: 'not' },
]);
const handleNavigate = (workorder) => {
    if (workorder?.type?.toLowerCase() === 'estimate') {
        router.push({ name: 'EstimateDetails', params: { id: workorder.id } });
    } else {
        router.push({ name: 'WorkOrderDetails', params: { id: workorder.id }, hash: `#${workorder?.item_or_service?.id || ''}` });
    }
}
const handleColumnsChange = (newColumns) => {
    const payload = {
        id: null,
        table_name: 'work_orders',
        columns: newColumns,
        favourite_filters: favouritesFilters.value,
        metadata: { display_type: selectedTab.value }
    }
    store.dispatch('table/store', payload).then((res) => {
        store.dispatch('notification/showSuccessNotification', { message: 'Updated successfully' }, { root: true });
        if (store.state.workorder.preferences) {
            store.state.workorder.preferences.favourite_filters = res.data.data?.favourite_filters
            store.state.workorder.preferences.columns = res.data.data?.columns
        }
    }).catch(() => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
};
const handleUpdateFiltersORDateRangeOrPerPageOrSearchText = (obj) => {
    isLoading.value = true
    const selectedOptions = obj.filters.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));

    const query = encodeURIComponent(obj.searchText);
    const dateRangeString = encodeURIComponent(JSON.stringify(obj.dateRange));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
    store.dispatch('workorder/getWorkOrders', { url: `/workorders?&query=${query}&count=${obj.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        if (![401, 419].includes(error.response.status)) {
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        }
    }).finally(() => {
        isLoading.value = false
    });
}
function handleUpdatePage(link) {
    isLoading.value = true
    const selectedOptions = link.filters.map(section => ({
        id: section.id,
        selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
    }));
    const query = encodeURIComponent(link.searchText);
    const dateRangeString = encodeURIComponent(JSON.stringify(link.dateRange));
    const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
    store.dispatch('workorder/getWorkOrders', { url: link.url + `&query=${query}&count=${link.perPage}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
        if (![401, 419].includes(error.response.status)) {
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        }
    }).finally(() => {
        isLoading.value = false
    });
}
function handleUpdateDateAndSearchTextAndPerPage(data) {
    searchText.value = data.searchText
    dateRange.value = data.dateRange
    perPage.value = data.perPage
}

const confirmationModalOpen = ref(false);
const confirmationModalFor = ref('');
const statusData = ref(null);
const business_settings = computed(() => store.state.app.business_setting)
const handleUpdateStatus = (data) => {
    let status = data.status.name;
    if (business_settings.value?.work_order_completion_status_id === data.status.id) {
        confirmationModalFor.value = 'status'
        confirmationModalOpen.value = true
        statusData.value = data
        return;
    } else {
        updateWorkOrderStatus(data)
    }
};

const closeConfirmationModal = () => {
    confirmationModalOpen.value = false
}

function cancelWorkOrder() {
    updateWorkOrderStatus(statusData.value)
}
function saveWorkOrder() {
    if (workorder.value?.status?.name?.toLowerCase() === 'archived') {
        store.dispatch('workorder/deleteWorkOrder', { id: workorder.value.id, status: workorder.value.status }).then(() => {
            store.dispatch('notification/showSuccessNotification', { message: `Work Order Archived` }, { root: true });
            router.push({ name: 'WorkOrders' });
        }).catch((error) => {
            console.log(error)
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        })
        return;
    }
    store.dispatch('workorder/createWorkorder', workorder).then(() => {
        store.dispatch('workorder/resetWorkOrder')
        const selectedOptions = filters.map(section => ({
            id: section.id,
            selected: section.options.filter(opt => opt.checked).map(opt => opt.value)
        }));

        const query = encodeURIComponent(searchText.value);
        const dateRangeString = encodeURIComponent(JSON.stringify(dateRange.value));
        const filterString = encodeURIComponent(JSON.stringify(selectedOptions));
        const page = meta.value?.current_page || 1
        store.dispatch('workorder/getWorkOrders', { url: `/workorders?page=${page}&query=${query}&count=${perPage.value}&date_range=${dateRangeString}&filters=${filterString}` }).catch(error => {
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        }).finally(() => isLoading.value = false);
        store.dispatch('notification/showSuccessNotification', { message: `Status change Successfully` }, { root: true });
    }).catch(() => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    })
}
function updateWorkOrderStatus(data) {
    const item_or_service_id = data.data.item_or_service.id;

    const payload = {
        status_id: data.status.id,
    };
    // if (data?.status?.name?.toLowerCase() === 'archived') {
    //     store.dispatch('workorder/deleteWorkOrder', { id: workorderId, status: data.status }).then(() => {
    //         store.dispatch('notification/showSuccessNotification', { message: `Work Order Archived` }, { root: true });
    //         router.push({ name: 'WorkOrders' });
    //     }).catch((error) => {
    //         console.log(error)
    //         store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    //     })
    //     return;
    // }

    store.commit('app/SetIsLoading', true, { root: true })
    store.dispatch('fault_item/faultItemExtras', { id: item_or_service_id, data: {status_id: data.status.id} })
        .then((res) => {
            // store.state.workorder.workorders = store.state.workorder.workorders.map((workorder) => {
            //     if (workorder.id === workorderId) {
            //         return { ...workorder, status: res.data.data.status };
            //     }
            //     return workorder;
            // });
            store.state.workorder.workorders = store.state.workorder.workorders.map((workorder) => {
                if (workorder.id === data.data.id && workorder.item_or_service.id === item_or_service_id) {
                    return { ...workorder, status: res.data.data.status };
                }
                return workorder;
            })

            store.dispatch('notification/showSuccessNotification', { message: 'Work order status updated' }, { root: true });
        })
        .catch(() => {
            store.dispatch('notification/showErrorNotification', { message: 'Failed to update status' }, { root: true });
        }).finally(() => {
            store.commit('app/SetIsLoading', false, { root: true });
            statusData.value = null
        });
}
</script>
