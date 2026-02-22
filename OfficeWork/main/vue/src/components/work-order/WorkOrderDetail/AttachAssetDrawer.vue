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
                                <div class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl"
                                    @submit.prevent="saveLead">
                                    <div class="flex-1 flex flex-col">
                                        <!-- Header -->
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle
                                                        class="text-base font-semibold leading-6 text-gray-900">
                                                        {{ ' Add Item / Service' }}
                                                    </DialogTitle>
                                                    <p class="text-sm text-gray-500">Add item / service details and
                                                        issues for the work order.</p>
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
                                        <!-- Divider container -->
                                        <div class="relative mt-6 flex-1 px-4 sm:px-6 flex flex-col gap-6">
                                            <!-- Device / Asset Information -->
                                            <div v-if="isDeviceOrAssetInformationVisible" class="flex flex-col gap-6">
                                                <div class="relative col-span-6 flex gap-x-3">
                                                    <div class="flex h-6 items-center">
                                                        <input name="add_to_asset" v-model="model.add_to_asset"
                                                            type="checkbox"
                                                            class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600 disabled:cursor-not-allowed disabled:opacity-50"
                                                             />
                                                    </div>
                                                    <div class="text-sm leading-6">
                                                        <label for="active" class="font-medium text-gray-900">Add to
                                                            Asset Records</label>
                                                        <p class="text-gray-500">When enabled, the asset will be
                                                            tracked.</p>
                                                    </div>
                                                </div>
                                                <div>
                                                    <AssetSearchInput :model="model"
                                                        :error="v$.serial_number.$errors[0]?.$message || validation_errors?.serial_number"
                                                        @update:model="Object.assign(model, $event)" />
                                                </div>
                                                <div v-if="oldAssets?.length > 0">
                                                    <Divider title="Asset History" />
                                                    <div class="mt-2">
                                                        <div v-for="(data, key) in oldAssets" :key="key"
                                                            class="ring-1 ring-gray-100 py-2 px-2 rounded-md mb-2 bg-gray-100">
                                                            <div class="flex justify-between items-center">
                                                                <div>
                                                                    <div v-if="data?.id"
                                                                        class="text-sm text-gray-800 leading-4">
                                                                        {{ data.work_order?.type }} # {{ data.work_order?.uid }}
                                                                        <br />
                                                                        <span class="text-sm text-gray-500">{{ new
                                                                            Date(data?.created_at).toLocaleDateString('en-US',
                                                                            { year: 'numeric', month: 'short', day:
                                                                            'numeric' , hour: 'numeric', minute:
                                                                            'numeric' }) }}, Balance: <span :class="[
                                                                               data?.work_order?.summary?.balance?.toFixed(2) == 0 ? 'font-normal text-gray-500' :
                                                                                    'font-semibold text-red-500'
                                                                            ]">
                                                                                {{ $formatAmount(data?.work_order?.summary?.balance
                                                                                || 0) }}
                                                                            </span> </span>
                                                                    </div>
                                                                </div>
                                                                <div class="flex gap-1">
                                                                    <div class="ml-2 inline-flex items-center">
                                                                        <div class="inline-flex items-center gap-x-1.5 rounded-md bg-indigo-600 px-3 py-1 text-white shadow-sm"
                                                                            :style="{ backgroundColor: data?.status?.status_group?.color }">
                                                                            <p class="text-xs font-semibold">{{
                                                                                data?.status?.name }}</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <Divider title="Device/Assets Information" />
                                                    <div>
                                                        <RegistryDrillDown :model="model"
                                                            @update:model="Object.assign(model, $event)"
                                                            @breadcrumbTrail="breadcrumbs = $event"
                                                            :errorMsg="v$.registry_id.$errors[0]?.$message || validation_errors?.registry_id" />
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Other Information and Formkit form -->
                                            <div class="mb-6" v-if="formFields && formFields?.assets?.length > 0">
                                                <Divider title="Other Information" />
                                                <div class="flex-none">
                                                    <div class="mt-6">
                                                        <FormKit type="form" ref="assetDetailForm"
                                                            @submit="handleSaveItemOrService"
                                                            :submit-attrs="{ inputClass: '$reset hidden', wrapperClass: '$reset hidden', outerClass: '$reset hidden' }"
                                                            :messages-class="'$reset hidden'">
                                                            <DynamicFormFieldsComponent :isDrawer="true"
                                                                :formFields="formFields?.assets || []"
                                                                :groupValues="model.dynamic_attributes.assets"
                                                                @update:groupValues="model.dynamic_attributes.assets = $event">
                                                            </DynamicFormFieldsComponent>
                                                        </FormKit>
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
import { ref, computed, watch, reactive, nextTick, onMounted, getCurrentInstance } from 'vue'
import { PlusIcon, XMarkIcon, ChevronUpDownIcon, ChevronRightIcon, MagnifyingGlassIcon } from '@heroicons/vue/24/outline';
import Loader from '../../reuseable/Loader.vue';
import DynamicFormFieldsComponent from '../../reuseable/form/DynamicFormFieldsComponent.vue';
import RegistryDrillDown from './RegistryDrillDown.vue';
import AssetSearchInput from '../../reuseable/AssetSearchInput.vue';
const placeholderImage = new URL('../../assets/businessLogo.jpg', import.meta.url).href;
import { required, helpers } from '@vuelidate/validators';
import { useVuelidate } from "@vuelidate/core";
import {
    Dialog,
    DialogPanel,
    DialogTitle,
    TransitionChild,
    TransitionRoot
} from '@headlessui/vue';
import store from '../../../store';
import Divider from '../../reuseable/Divider.vue';
import checklists from '../../../store/modules/checklists';
import task from '../../../store/modules/task';
import employee from '../../../store/modules/employee';
import { getTimeLine } from '../../../composables/WorkOrder/useFetchTimeLine.js';
const { appContext } = getCurrentInstance()
const formFields = computed(() => store.state.formCustomization.formFields?.dynamic_attributes);
const workorder = computed(() => store.state.workOrderDetail.data);
const breadcrumbs = ref([]);
const isHydrating = computed({
    get: () => store.state.workOrderDetail.isHydrating,
    set: (val) => store.dispatch('workOrderDetail/setIsHydrating', val),
});
const activeId = computed({
    get: () => store.state.workOrderDetail?.active_item_id || null,
    set: (val) => store.commit('workOrderDetail/setActiveItemId', val),
})
const isFaultItemHydrating = computed({
    get: () => store.state.workOrderDetail.isFaultItemHydrating,
    set: (val) => store.commit('workOrderDetail/setFaultItemHydrating', val),
});
const oldAssets = computed(() => {
    const fault_items = model?.fault_items || [];

    if (!fault_items?.length) return [];
    return fault_items
        .filter(ref => ref?.work_order?.uid !== workorder.value?.uid).sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
        .slice(0, 3);
});
const assetDetailForm = ref();
const props = defineProps({
    open: {
        type: Boolean,
        required: true
    },
    item: {
        type: Object,
        required: false
    },
    statusGroups: Array
})
const emit = defineEmits(['close', 'reOpen','itemUpdated']);
const isDeviceOrAssetInformationVisible = computed(() => {
    if (formFields.value) {
        return formFields.value?.assets_other_information?.find((item) => item.value === 'device_asset_information')?.visible
    }
    return false;
});

watch(() => props.open, (newVal) => {
    if (newVal) {
        Promise.all([getCustomFormFields(),]).catch(error => {
            store.dispatch('notification/showErrorNotification', { message: error?.message }, { root: true });
        });

        if (props.item) {
            Object.assign(model, props.item);
        }
    }
});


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

    }
}
const model = reactive(initialStates());
const rules = computed(() => ({
    serial_number: isDeviceOrAssetInformationVisible.value ? { required: helpers.withMessage('Serial number is required', required) } : {},
    registry_id: isDeviceOrAssetInformationVisible.value ? { required: helpers.withMessage('Catalog item is required', required) } : {},
})
);
const v$ = useVuelidate(rules, model);
const validation_errors = ref({});
function closeDrawer() {
    Object.assign(model, initialStates());
    v$.value.$reset();
    emit('close', false);
}

function getCustomFormFields() {
    if (formFields.value) return;
    return store.dispatch('formCustomization/getFormField', { url: `/customer-forms?custom_form_name=work_order&order_type_id=${workorder.value?.order_type_id}` }).then(res => {
        return res;
    }).catch(error => {
        console.log(error)
        throw new Error('Error fetching custom form fields');
    })
}

const groups = computed(() => props.statusGroups ?? props.statusGroup ?? [])

const firstStatus = computed(() => {
    for (const g of groups.value || []) {
        const s = (g.statuses || []).find(x => x?.name?.toLowerCase() !== 'scheduled')
        if (s) return s
    }
    for (const g of groups.value || []) {
        if (g.statuses?.length && g.statuses[0]) return g.statuses[0]
    }
    return null
})
async function triggerValidationsAndSave() {
    const node = assetDetailForm.value.node;
    await node.submit();
}
async function handleSaveItemOrService() {
    const result = await v$.value.$validate();
    if (result) {
        const defaultStatus = model.status ?? firstStatus.value ?? null
        const location = model.dynamic_attributes.assets?.['Location'];
        isHydrating.value = true
        isFaultItemHydrating.value = true
        if (!workorder.value.id) {
            const clone = appContext.config.globalProperties.$clone
            const payload = {
                ...clone(model),
                status: defaultStatus,
                status_id: defaultStatus?.id,
                registry_breadcrumbs: breadcrumbs.value?.slice(1),
                location_id: location && location.length ? location[0] : null,
                id: model.id || Math.floor(Math.random() * 1000000),
                checklist: model.checklist ?? {},
                tasks: model.tasks ?? [],
                employee_id: model.employee_id ?? null,
                schedule_date: model.schedule_date ?? null,
                duration: model.duration ?? null,
                timer: model.timer ?? {
                    "timer": 0,
                    "timer_history": [],
                    "timer_status": "stop"
                }
            }
            const defaultLeadStatus = store.state.statusGroup.data.find(item => item.groupable_type === 'leads')?.statuses[0] || {
                name: 'Loading...',
                status_group: { color: '#cccccc' }
            }
            const lead = {
                id: null,
                uid: null,
                source: "phone",
                status: defaultLeadStatus,
                employee: null,
                business_branch_id: null,
                lead_comment: '',
                client: model.client
            }
            if (!workorder.value.lead) {
                store.dispatch('workOrderDetail/setLead', lead);
            }
            store.dispatch('fault_item/temporarysave', { data: payload }).then(() => {
                store.state.workOrderDetail.active_item_id = null;
                nextTick(() => {
                    activeId.value = payload.id
                })
            });
            store.commit('workOrderDetail/setActiveItemId', payload.id);
            await nextTick();
           setTimeout(() => {
            isHydrating.value = false
            isFaultItemHydrating.value = false
           }, 500);
            closeDrawer()
            return;
        }

        const payload = {
            ...model,
            status: defaultStatus,
            status_id: defaultStatus?.id,
            work_order_id: workorder.value?.id,
            location_id: location && location.length ? location[0] : null,
            client_id: workorder.value?.lead?.client?.id || null
        }

        store.dispatch('fault_item/updateOrCreate', payload).then(res => { 
            getSummary();
            getTimeLine(); 
            emit('itemUpdated', res.data?.data)
            nextTick(() => {
                activeId.value = res.data?.data?.id
            })
            closeDrawer()
        }).catch(error => {
            console.log(error)
            if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
                let errors = error.response.data.errors;
                validation_errors.value = {
                    ...JSON.parse(JSON.stringify(errors))
                }
            } else {
                console.error('Error:', error.message || 'Unknown error');
            }
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        }).finally(() => {
            nextTick(() => {
                setTimeout(() => {
                    isHydrating.value = false
                    isFaultItemHydrating.value = false
                }, 300)
             
            })
        })
    }

}

function getSummary() {
  if (!store.state.workOrderDetail?.data?.id) return;
  return store.dispatch('workOrderDetail/getSummary', { url: `/workorder-summary/${store.state.workOrderDetail?.data?.id}` }).then((res) => {
    return res;
  }).catch((error) => {
    console.log(error)
    store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
  })
}
</script>
