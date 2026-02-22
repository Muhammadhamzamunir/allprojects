<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30" @close="sideClickClose">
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
                                                    <DialogTitle
                                                        class="text-base font-semibold leading-6 text-gray-900">
                                                        {{ model?.id || (apply === 'work_order' && store.state.workOrderDetail.data.id) ? 'Add Client ' : 'Add Client' }}
                                                    </DialogTitle>
                                                    <p class="text-sm text-gray-500">{{ model?.id ? 'View ' : 'Add' }}
                                                        client details for ongoing or completed work orders.</p>
                                                </div>
                                                <div class="flex h-7 gap-2 items-center">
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
                                        <div>
                                            <label for="Client" class="block text-sm font-medium leading-6 pt-3 text-gray-900 mx-6">Client <span class="text-red-600 text-[15px] relative -mt-1">*</span></label>
                                            <div
                                                class="col-span-6 sm:flex sm:items-center sm:justify-between p-6 pb-0 pt-2">
                                                <ClientSearchDropDown @onSelect="selectCustomer" :filters="['customer', 'supplier']" />
                                            </div>
                                            <p v-if="ErrorMsg" class="mt-2 mx-6 text-sm text-red-600">Client is required.</p>
                                             <div v-if="model.client?.id"
                                                class="rounded-lg mx-6 border border-gray-200 bg-white mt-2 px-6 py-5 shadow-sm text-sm col-span-full">
                                                <dt class="text-gray-900 flex items-center align-center flex-1">
                                                     <div class="flex items-center gap-2 mb-1 flex-1">
                                                        <span class="font-medium text-gray-900">
                                                            {{ model?.client?.clientable?.full_name  || 'Walk-In Customer' }}
                                                        </span>
                                                        <span v-if="model.client.business?.name"
                                                            class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">
                                                            {{ model.client.business?.name }}
                                                        </span>
                                                        <TruckIcon v-if="model.client.type === 'supplier'"
                                                            class="size-5 inline-flex items-center" v-tooltip:top="'Supplier'" />
                                                    </div>
                                                    <div class="sm:ml-6 sm:mt-0 flex items-center gap-1" v-if="model.client.id">
                                                         <button type="button" @click="openClientDrawer(model.client)"
                                                            class=" flex items-center justify-center bg-white  text-gray-400 hover:text-gray-500">
                                                            <span class="sr-only">Edit</span>
                                                            <PencilSquareIcon class="h-5 w-5" aria-hidden="true" />
                                                        </button>
                                                        <button type="button" @click="Object.assign(model, initialState())"
                                                            class=" flex items-center justify-center bg-white  text-gray-400 hover:text-gray-500">
                                                            <span class="sr-only">Remove</span>
                                                            <TrashIcon class="h-5 w-5" aria-hidden="true" />
                                                        </button>
                                                    </div>
                                                </dt>
                                                <dd class=" text-gray-500">
                                                    <span class="text-gray-800">Email: </span> {{
                                                        model.client.clientable.email ?? 'Not Provided' }}
                                                    <br /> <span class="text-gray-800">Phone: </span> {{
                                                        model.client.clientable.phone ?? 'Not Provided' }}
                                                    <br /><span class="text-gray-800">Address: </span> {{
                                                        model.client.clientable.address ?? 'Not Provided' }}
                                                    <br /><span class="text-gray-800">Balance:
                                                        <span v-if="model.client.clientable.balance === 0"
                                                            class="text-sm font-normal text-gray-500">{{
                                                                $formatAmount(model.client.clientable.balance ?? 0)
                                                            }}</span>
                                                        <span v-else class="text-sm font-semibold text-red-500">{{
                                                            $formatAmount(model.client.clientable.balance ?? 0)
                                                        }}</span>
                                                    </span>
                                                </dd>
                                             </div>
                                            <fieldset
                                                v-if="(apply === 'work_order' && !store.state.workOrderDetail.data.id) || apply === 'sale' || apply === 'booking'"
                                                aria-labelledby="customer-size-heading" aria-label="Lead selection"
                                                class="pb-2 px-6">
                                                <div class="relative col-span-6 my-6">
                                                    <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                                        <div class="w-full border-t border-gray-300" />
                                                    </div>
                                                    <div class="relative flex justify-center">
                                                        <span class="bg-white px-2 text-sm text-gray-500">Lead
                                                            Information</span>
                                                    </div>
                                                </div>
                                                <RadioGroup v-model="selected" @update:modelValue="handleLeadSelection"
                                                    class="space-y-2">
                                                    <RadioGroupOption as="template" :key="model.uid" :value="null"
                                                        :aria-label="model.uid" v-slot="{ active, checked }">
                                                        <div
                                                            :class="[active ? 'border-indigo-600 ring-2 ring-indigo-600' : 'border-gray-300', 'relative  cursor-pointer rounded-lg border bg-white px-4 py-2 mx-2 shadow-sm focus:outline-none flex justify-between sm:items-center']">
                                                            <span class="flex items-center">
                                                                <span class="flex flex-col text-sm">
                                                                    <span v-if="model.id"
                                                                        class="font-medium text-gray-900">Lead</span>
                                                                    <span v-else class="font-medium text-gray-900">Lead
                                                                    </span>
                                                                        <!-- <span class="text-gray-500">
                                                                            <span class="block sm:inline">{{
                                                                                model.lead_comment }}</span>
                                                                        </span> -->
                                                                </span>
                                                            </span>
                                                            <span class="flex text-sm sm:ml-4 gap-3 sm:text-right">
                                                                <div
                                                                    class="sm:col-span-3 col-span-full  sm:col-start-1 w-24">
                                                                    <select v-model="model.source" name="source"
                                                                        class="block w-full rounded-md border-0 px-2 py-1.5 sm:py-0.5 text-xs text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-xs sm:leading-6">
                                                                        <option :value="source"
                                                                            v-for="source in sources">{{ source }}
                                                                        </option>
                                                                    </select>
                                                                </div>
                                                                <Listbox as="div" :key="model.id"
                                                                    v-model="model.status">
                                                                    <ListboxLabel class="sr-only">Change published
                                                                        status</ListboxLabel>
                                                                    <div class="relative">
                                                                        <div
                                                                            class="inline-flex divide-x divide-white rounded-md shadow-sm">
                                                                            <div class="inline-flex items-center gap-x-1.5 rounded-l-md bg-indigo-600 px-3 py-1 text-white shadow-sm"
                                                                                :style="{ backgroundColor: model.status?.status_group?.color }">
                                                                                <p class="text-xs font-semibold">{{
                                                                                    model.status?.name }}</p>
                                                                            </div>
                                                                            <ListboxButton
                                                                                class="inline-flex items-center rounded-l-none rounded-r-md bg-indigo-600 p-1 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 focus:ring-offset-gray-50"
                                                                                :style="{ backgroundColor: model.status?.status_group?.color }">
                                                                                <span class="sr-only">Change published
                                                                                    status</span>
                                                                                <ChevronDownIcon
                                                                                    class="h-5 w-5 text-white"
                                                                                    aria-hidden="true" />
                                                                            </ListboxButton>
                                                                        </div>
                                                                        <transition
                                                                            leave-active-class="transition ease-in duration-100"
                                                                            leave-from-class="opacity-100"
                                                                            leave-to-class="opacity-0">
                                                                            <ListboxOptions
                                                                                class="absolute right-0 z-10 mt-2 w-48 origin-top-right divide-y divide-gray-200 rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
                                                                                style="max-height: 250px; overflow-y: auto;">
                                                                                <li v-for="(group, key) in statusGroups"
                                                                                    :key="key">
                                                                                    <h2
                                                                                        class="text-left bg-gray-50 px-4 py-2 text-xs font-medium text-gray-900 cursor-default border-b border-gray-200">
                                                                                        {{ group.name }}
                                                                                    </h2>
                                                                                    <ul class="text-sm text-gray-800">
                                                                                        <ListboxOption as="template"
                                                                                            v-for="status in group.statuses"
                                                                                            :key="status.id"
                                                                                            :value="status"
                                                                                            v-slot="{ active }">
                                                                                            <li
                                                                                                :class="[active ? 'bg-gray-200 cursor-pointer' : '', 'select-none py-2 px-3 text-xs']">
                                                                                                <div
                                                                                                    class="flex flex-col">
                                                                                                    <div
                                                                                                        class="flex justify-between">
                                                                                                        <span
                                                                                                            class="inline-flex items-center justify-center rounded-md bg-gray-400/10 px-2 py-0.5 text-xs font-normal ring-1 ring-inset text-white ring-gray-400/20"
                                                                                                            :style="{ backgroundColor: group.color }">{{
                                                                                                                status.name
                                                                                                            }}</span>
                                                                                                        <span
                                                                                                            v-if="model.status.name === status.name"
                                                                                                            :class="active ? 'text-indigo-600' : 'text-indigo-600'">
                                                                                                            <CheckIcon
                                                                                                                class="h-5 w-5"
                                                                                                                aria-hidden="true" />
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
                                                            </span>
                                                            <span
                                                                :class="[active ? 'border' : 'border-2', checked ? 'border-indigo-600' : 'border-transparent', 'pointer-events-none absolute -inset-px rounded-lg']"
                                                                aria-hidden="true" />
                                                        </div>
                                                    </RadioGroupOption>
                                                    <RadioGroupOption as="template"
                                                        v-for="lead in oldLeads.sort((a, b) => new Date(b.created_at) - new Date(a.created_at))"
                                                        :key="lead.uid" :value="lead" :aria-label="lead.uid"
                                                        v-slot="{ active, checked }">
                                                        <div
                                                            :class="[active ? 'border-indigo-600 ring-2 ring-indigo-600' : 'border-gray-300', 'relative cursor-pointer rounded-lg border bg-white px-4 py-2 mx-2 shadow-sm focus:outline-none flex justify-between sm:items-center']">
                                                            <span class="flex items-center">
                                                                <span class="flex flex-col text-sm">
                                                                    <span class="font-medium text-gray-900">Lead# {{
                                                                        lead.uid }}, <span
                                                                            class="whitespace-nowrap font-normal text-sm text-gray-500">{{
                                                                                lead.source }}</span></span>
                                                                    <span class="text-gray-500">
                                                                        <p class="whitespace-nowrap text-sm text-gray-500 overflow-hidden text-ellipsis"
                                                                            style="max-width: 350px;">{{
                                                                                lead.lead_comment }}</p>
                                                                    </span>
                                                                </span>
                                                            </span>
                                                            <span
                                                                class=" flex text-sm sm:ml-4  sm:flex-col sm:text-right">
                                                                <Listbox as="div" :key="lead.id" v-model="lead.status">
                                                                    <ListboxLabel class="sr-only">Change published
                                                                        status</ListboxLabel>
                                                                    <div class="relative">
                                                                        <div
                                                                            class="inline-flex divide-x divide-white rounded-md shadow-sm">
                                                                            <div class="inline-flex items-center gap-x-1.5 rounded-md bg-indigo-600 px-3 py-1 text-white shadow-sm"
                                                                                :style="{ backgroundColor: lead.status?.status_group?.color }">
                                                                                <p
                                                                                    class="text-xs text-white font-semibold">
                                                                                    {{ lead.status?.name }}</p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </Listbox>
                                                            </span>
                                                            <span
                                                                :class="[active ? 'border' : 'border-2', checked ? 'border-indigo-600' : 'border-transparent', 'pointer-events-none absolute -inset-px rounded-lg']"
                                                                aria-hidden="true" />
                                                        </div>
                                                    </RadioGroupOption>
                                                </RadioGroup>
                                            </fieldset>
                                        </div>
                                    </div>
                                    <div class="flex-shrink-0 border-t border-gray-200 px-4 py-5 sm:px-6">
                                        <div class="flex justify-end space-x-3">
                                            <button type="button"
                                                class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                @click="closeDrawer">Cancel</button>
                                            <button type="submit" v-show="saveButtonRef" 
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
    <NewCustomerDrawer :open="customerDrawerOpen" @close="closeClientDrawer" :leadData="selectedClient" @clientCreated="selectCustomer" />
</template>

<script setup>
import { ref, computed, watch, reactive, inject, nextTick, toRaw, getCurrentInstance } from 'vue'
import {
    Dialog,
    DialogPanel,
    DialogTitle,
    RadioGroup,
    RadioGroupOption,
    TransitionChild,
    TransitionRoot
} from '@headlessui/vue'
import { XMarkIcon, EnvelopeIcon, TruckIcon, UserIcon } from '@heroicons/vue/24/outline'
import { Listbox, ListboxButton, ListboxLabel, ListboxOption, ListboxOptions } from '@headlessui/vue'
import store from "../../store/index.js"
import ValidatedInput from "../reuseable/form/inputs/ValidatedInput.vue"
import { email, helpers, required } from "@vuelidate/validators"
import { useVuelidate } from "@vuelidate/core"
import { Country } from 'country-state-city'
import MazPhoneNumberInput from "maz-ui/components/MazPhoneNumberInput"
import { ChevronUpDownIcon, MagnifyingGlassIcon, TrashIcon, PencilSquareIcon } from "@heroicons/vue/20/solid/index.js"
import { CheckIcon, ChevronDownIcon, ChevronRightIcon, NoSymbolIcon } from "@heroicons/vue/24/outline/index.js"
import Loader from "../reuseable/Loader.vue"
import {
    Combobox,
    ComboboxButton,
    ComboboxInput,
    ComboboxLabel,
    ComboboxOption,
    ComboboxOptions
} from '@headlessui/vue'
import debounce from "lodash/debounce.js"
import ClientSearchDropDown from "../reuseable/ClientSearchDropDown.vue"
import balance from '../../store/modules/balance.js'
import { won } from '@formkit/icons'
import NewCustomerDrawer from "./NewCustomerDrawer.vue"
import workOrderDetail from '../../store/modules/workOrderDetail.js'
const ErrorMsg = ref(false)
const props = defineProps(['open', 'leadData', 'apply', 'statusGroups'])
const emit = defineEmits(['close', 'customerCreated', 'reOpen'])
const country = computed(() => store.state.app.access)
const types = [
    { id: 'customer', title: 'Customer', icon: UserIcon },
    { id: 'supplier', title: 'Supplier', icon: TruckIcon }
]
const sources = ['phone', 'email', 'social media', 'website', 'carry-in', 'referral', 'other']
const checkPermission = inject('checkPermission')
const { appContext } = getCurrentInstance();
const customerDrawerOpen = ref(false);

function initialState() {
    const defaultStatus = store.state.statusGroup.data.find(item => item.groupable_type === 'leads')?.statuses[0] || {
        name: 'Loading...',
        status_group: { color: '#cccccc' }
    }
    return {
        id: null,
        uid: null,
        source: "phone",
        status: defaultStatus,
        employee: null,
        business_branch_id: null,
        lead_comment: '',
        client: {
            type: 'customer',
            id: null,
            business: {
                id: null,
                name: null,
            },
            leads: [],
            clientable: {
                id: null,
                type: 'individual',
                first_name: "",
                last_name: '',
                store_credits: false,
                business_name: null,
                email: null,
                phone: null,
                secondary_phone: null,
                address: null,
                city: '',
                state: '',
                country: country.value ? country.value?.countryCode : '',
                post_code: null,
                balance: 0
            }
        }
    }
}

let model = reactive(initialState())
const rules = computed(() => ({}))

const v$ = useVuelidate(rules, model)
const phoneInputResults = ref()
const secondaryPhoneInputResults = ref()
const query = ref('')
const businessSearchQuery = ref('')
const businessLoader = ref(false)
const nextBusinessLoader = ref(false)
const showDropdown = ref(false)
const isLoading = ref(false)
const isAPIInProgress = ref(false)
const dropdownRef = ref(null)
const saveButtonRef = ref(false)
const filteredBusiness = computed(() => store.state.customer.businesses)
const clients = computed(() => store.state.customer.customers)
const meta = computed(() => store.state.customer.meta)
const selected = ref(null)

watch(() => props.open, (newVal) => {
    if (newVal) {
       if(props.leadData)   Object.assign(model, props.leadData)
        model.client.clientable.country = country.value?.countryCode || ''
        loadSelectedLead()
        updateSaveButtonVisibility()
    }
}, { deep: true })

watch(() => props.leadData, (newVal) => {
    if (newVal && Object.keys(newVal).length > 0 && !customerDrawerOpen) {
        Object.assign(model, newVal)
    } else  {
    //     Object.assign(model, initialState())
    }
})

watch(()=>model.client.id, (newVal)=>{
if(newVal){
    ErrorMsg.value = false
}
})

watch(() => store.state.statusGroup.data, (newData) => {
    const defaultStatus = newData.find(item => item.groupable_type === 'leads')?.statuses[0] || {
        name: 'Loading...',
        status_group: { color: '#cccccc' }
    }
    model.status = defaultStatus
}, { immediate: true })

watch(query, (newVal, oldVal) => {
    const trimmed = newVal.trim()
    if (trimmed !== '' || oldVal.trim() !== '') {
        getCustomers()
    }
})

watch(showDropdown, (newVal) => {
    if (newVal) {
        getCustomers()
    }
})


watch(businessSearchQuery, (newQuery) => {
    if (newQuery) {
        debouncedSearch(newQuery)
    }
})


const validation_errors = ref({})

const debouncedSearch = debounce((query) => {
    businessLoader.value = true
    const url = `/client-businesses?query=${query}`
    store.dispatch('customer/getBusinesses', { url }).catch(() => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true })
    }).finally(() => {
        businessLoader.value = false
    })
}, 500)



function toggleDropdown() {
    showDropdown.value = !showDropdown.value
}

function handleBlur() {
    setTimeout(() => {
        showDropdown.value = false
        query.value = ''
    }, 250)
}


function handlePaginatedScroll() {
    const el = dropdownRef.value
    let pagination = meta.value
    if (el) {
        const scrollBottom = el.scrollTop + el.clientHeight
        const scrollHeight = el.scrollHeight
        const buffer = 20
        if (scrollHeight - scrollBottom <= buffer && pagination.next_cursor && !isAPIInProgress.value) {
            isAPIInProgress.value = true
            store.dispatch('customer/getCustomersWithCursor', { url: `/clients?paginate_type=cursor&cursor=${pagination.next_cursor}&query=${query.value}` }).finally(() => {
                isAPIInProgress.value = false
                scrollUpSlightly(dropdownRef.value)
            })
        }
    }
}

function scrollUpSlightly(el, offset = 55) {
    if (el && el.scrollTop > offset) {
        el.scrollTop -= offset
    }
}

function getCustomers() {
    isLoading.value = true
    store.dispatch('customer/getCustomers', { url: `/clients?paginate_type=cursor&query=${query.value}` }).finally(() => isLoading.value = false)
}

function updateSaveButtonVisibility() {
    const hasCreatePermission = checkPermission('create-customers')
    const hasEditPermission = checkPermission('edit-customers')
    const hasLeadData = props.leadData && Object.keys(props.leadData).length > 0
    saveButtonRef.value = (hasCreatePermission && !hasLeadData) || (hasEditPermission && hasLeadData) || (hasCreatePermission && hasEditPermission)
}

function findStatusById(statusId) {
    for (const group of store.state.statusGroup.data.filter(item => item.groupable_type === 'leads')) {
        const status = group.statuses.find(status => status.id === statusId)
        if (status) return status
    }
    return null
}
const oldLeads = computed(() => model?.client?.leads?.filter(l => l?.status?.status_group?.name?.toLowerCase() === 'new') || [])
async function selectCustomer(client) {
     loadSelectedLead()
    await nextTick()
    model.client = client
    showDropdown.value = false
    emit('reOpen')
}
function loadSelectedLead() {
   
    let lead
    if (props.apply === 'sale') {
        lead = store.state.sale.data.customer
    } else if (props.apply === 'booking') {
        lead = store.state.booking.values.lead
    } else if (props.apply === 'work_order') {
        lead = store.state.workOrderDetail.data.lead
    }
    lead = toRaw(lead)

    if (lead) {
        const customer = clients.value.find(c => c.id === (lead.client?.id || lead.id))
        if (customer) {
            model.client = customer
            customer.leads.forEach((l, index) => {
                if (!l.status) {
                    const status = findStatusById(l.status_id)
                    customer.leads[index].status = status
                }
            })
            nextTick(() => {
                const matchingLead = oldLeads.value.find(l => l.id === (lead.id || store.state.booking.values.id))
                if (matchingLead) {
                    selected.value = matchingLead || null
                    handleLeadSelection(matchingLead)
                } else {
                    selected.value = null
                    handleLeadSelection(lead || null)
                }
            })
        } else {
            selected.value = lead
            handleLeadSelection(lead)
        }
    } else {
        selected.value = null
        handleLeadSelection(null)
    }
}
const selectedClient = ref(null)
function openClientDrawer(client) {
    selectedClient.value = JSON.parse(JSON.stringify(client))
    customerDrawerOpen.value = true
}
function closeClientDrawer() {
    selectedClient.value = null
    customerDrawerOpen.value = false
}
async function saveLead() {
    if(!model.client.id){
        ErrorMsg.value = true
        return
    }
    const result = await v$.value.$validate()
    if (props.apply === 'sale') {
        const clone = appContext.config.globalProperties.$clone

    const leadDraft = clone(model)
        store.dispatch('sale/applyCustomerInSale', leadDraft)
    }
    if (props.apply === 'booking') {
        store.dispatch('booking/applyCustomerInBooking', model)
    }
    if ('work_order' === props.apply) {
        const workorder = computed(() => store.state.workOrderDetail?.data);
        if (!workorder.value.id) {

            const clone = appContext.config.globalProperties.$clone

            const leadDraft = clone(model)

            store.commit('workOrderDetail/updateDraft', { lead: leadDraft })
            closeDrawer();
            return
        }
    }
    if (!['work_order', 'sale', 'booking'].includes(props.apply)) {
        store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true })
    }
    
    closeDrawer()

}

function closeDrawer() {
    Object.assign(model, initialState())
    validation_errors.value = {}
    v$.value.$reset()
    businessSearchQuery.value = ''
    selected.value = null
    ErrorMsg.value = false
    emit('close')
}
function sideClickClose() {
    if(!customerDrawerOpen.value) {
        closeDrawer()
    }else{
         emit('close')
    }
}
watch(() => model.id, (newId) => {
    if (newId === null) {
        selected.value = null
    }
})

function handleLeadSelection(selectedLead) {
    if (selectedLead === null) {
        const currentClient = model.client
        Object.assign(model, initialState())
        model.client = currentClient
    } else {
        const currentClient = model.client
        Object.assign(model, {
            id: selectedLead.id,
            uid: selectedLead.uid,
            source: selectedLead.source,
            status: selectedLead.status,
            employee: selectedLead.employee,
            business_branch_id: selectedLead.business_branch_id,
            lead_comment: selectedLead.lead_comment,
            client: currentClient,
            created_at: selectedLead.created_at,
            updated_at: selectedLead.updated_at,
            deleted_at: selectedLead.deleted_at,
        })
    }
}
</script>
