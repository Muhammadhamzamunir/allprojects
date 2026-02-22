<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-50" @close="closeDrawer">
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
                                     >
                                    <div class="flex-1">
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle class="text-base font-semibold leading-6 text-gray-900">
                                                        {{ model?.id ? 'View Client ' : 'Add Client' }}
                                                    </DialogTitle>
                                                    <p class="text-sm text-gray-500"> {{ model?.id ? 'View ' : 'Add' }} client details for ongoing or completed work orders.</p>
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
                                        <div class="my-6 grid grid-cols-1 gap-x-6 gap-y-7 sm:grid-cols-6 px-6">
                                            <div v-if="!model?.id">
                                                <label for="customer_type" class="block text-sm font-medium leading-6 text-gray-900">Client Type</label>
                                                <div class="mt-2 sm:col-span-full sm:col-start-1 space-y-6 sm:flex sm:items-center sm:space-y-0 sm:space-x-10">
                                                    <div v-for="type in types" :key="type.id" class="flex items-center">
                                                        <input v-model="model.type" :id="type.id" name="notification-method" type="radio" class="relative size-4 rounded-full border-gray-300 text-indigo-600 focus:ring-indigo-600" :value="type.id">
                                                        <label :for="type.id" class="ml-3 block text-sm/6 font-medium text-gray-900 flex items-center gap-2">{{ type.title }}
                                                            <component :is="type.icon" :class="['mr-2 -ml-0.5 size-5']" aria-hidden="true"/>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="sm:col-span-3 sm:col-start-1">
                                                <ValidatedInput
                                                    type="text" name="first_name" label="First Name"
                                                    :client-validation-errors="v$?.clientable?.first_name?.$errors"
                                                    :isRequired="true" placeholder="" v-model="model.clientable.first_name"
                                                    :validation-errors="validation_errors?.['clientable.first_name']" />
                                            </div>
                                            <div class="sm:col-span-3">
                                                <ValidatedInput
                                                    type="text" name="last_name" label="Last Name"
                                                    placeholder="" v-model="model.clientable.last_name"
                                                    :validation-errors="validation_errors?.['clientable.last_name']" />
                                            </div>
                                            <div class="sm:col-span-3 sm:col-start-1">
                                                <label for="customer_type" class="block text-sm font-medium leading-6 text-gray-900">Type</label>
                                                <div class="mt-2">
                                                    <select v-model="model.clientable.type" name="customer_type"
                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                        <option value="individual">Individual</option>
                                                        <option value="business">Business</option>
                                                    </select>
                                                </div>
                                            </div>
                                          <div class="sm:col-span-3">
                                             <Combobox as="div" v-model="model.business" @update:modelValue="handleBusinessSelect">
                                            <ComboboxLabel class="block text-sm/6 font-medium text-gray-900">Business Name</ComboboxLabel>
                                            <div class="relative mt-2">
                                                <ComboboxButton class="w-full">
                                                <ComboboxInput
                                                    :display-value="(business) => business?.name || ''"
                                                    :class="[v$?.business?.$errors?.length || validation_errors?.business ? 'ring-red-600' : 'ring-gray-300']"
                                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 ring-1 ring-inset focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                                    @input="onBusinessInputChange"
                                                    @focus="fetchDefaultBusinesses"
                                                    @blur="handleBusinessInputBlur"
                                                />
                                                <div class="absolute inset-y-0 right-0 flex items-center rounded-r-md px-2 focus:outline-none">
                                                    <ChevronDownIcon class="size-5 text-gray-400" aria-hidden="true" />
                                                </div>
                                                </ComboboxButton>

                                                <!-- Dropdown List -->
                                                <transition
                                                leave-active-class="transition ease-in duration-100"
                                                leave-from-class="opacity-100"
                                                leave-to-class="opacity-0"
                                                >
                                                <ComboboxOptions
                                                    @scroll="onBusinessScroll"
                                                    v-if="businessLoader || filteredBusiness.filter(a => a.name).length > 0"
                                                    class="absolute z-10 mt-1 max-h-44 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black/5 focus:outline-none sm:text-sm"
                                                >
                                                    <!-- Dropdown Options -->
                                                    <ComboboxOption
                                                    v-if="!businessLoader"
                                                    v-for="business in filteredBusiness.filter(a => a.name)"
                                                    :key="business.id"
                                                    :value="business"
                                                    as="template"
                                                    >
                                                    <li
                                                        class="relative cursor-default px-3 py-2 select-none hover:bg-indigo-600 hover:text-white hover:outline-none"
                                                    >
                                                        <span class="block truncate">{{ business.name }}</span>
                                                    </li>
                                                    </ComboboxOption>

                                                    <!-- Loader -->
                                                    <ComboboxOption as="template">
                                                    <li>
                                                        <div
                                                        v-if="businessLoader || nextBusinessLoader"
                                                        class="py-3 w-full flex justify-center items-center flex-col"
                                                        >
                                                        <Loader :isLoading="true" />
                                                        </div>
                                                    </li>
                                                    </ComboboxOption>
                                                </ComboboxOptions>
                                                </transition>
                                            </div>

                                            <!-- Validation Errors -->
                                            <template v-if="validation_errors?.business">
                                                <p v-for="error in validation_errors?.business" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                            </template>
                                            <template v-if="v$?.business?.$errors?.length">
                                                <p
                                                v-for="error in v$?.business?.$errors"
                                                :key="error.$uid"
                                                class="mt-2 text-sm text-red-600"
                                                >
                                                {{ error.$message }}
                                                </p>
                                            </template>
                                            </Combobox>
                                          </div>

                                            <div class="sm:col-span-3 sm:col-start-1">
                                                <ValidatedInput
                                                    type="email" name="email" label="Email Address"
                                                    placeholder="" v-model="model.clientable.email"
                                                    :client-validation-errors="v$?.clientable?.email?.$errors"
                                                    :validation-errors="validation_errors?.['clientable.email']" :icon="EnvelopeIcon"/>
                                            </div>
                                            <div class="sm:col-span-3">
                                                <label class="block text-sm font-medium leading-6 text-gray-900">Phone</label>
                                                <MazPhoneNumberInput
                                                    v-model="model.clientable.phone" size="sm" fetchCountry class="mt-2.5"
                                                    show-code-on-list block
                                                    :preferred-countries="['AU', 'FR', 'BE', 'DE', 'US', 'GB']"
                                                    :ignored-countries="['AC']" @update="phoneInputResults = $event" />
                                                <template v-if="validation_errors?.['clientable.phone']">
                                                    <p v-for="error in validation_errors?.['clientable.phone']" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                </template>
                                            </div>
                                            <div class="sm:col-span-3">
                                                <label class="block text-sm font-medium leading-6 text-gray-900">Secondary Phone</label>
                                                <MazPhoneNumberInput
                                                    v-model="model.clientable.secondary_phone" size="sm" fetchCountry class="mt-2.5"
                                                    show-code-on-list block
                                                    :preferred-countries="['AU', 'FR', 'BE', 'DE', 'US', 'GB']"
                                                    :ignored-countries="['AC']" @update="secondaryPhoneInputResults = $event" />
                                                <template v-if="validation_errors?.['clientable.secondary_phone']">
                                                    <p v-for="error in validation_errors?.['clientable.secondary_phone']" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                </template>
                                            </div>
                                            <div class="sm:col-span-4">
                                                <ValidatedInput type="text" name="address" label="Street Address"
                                                                placeholder="" v-model="model.clientable.address"
                                                                :validation-errors="validation_errors?.['clientable.address']" />
                                            </div>
                                            <div class="sm:col-span-2">
                                                <ValidatedInput type="text" name="city" label="City"
                                                                v-model="model.clientable.city"
                                                                :validation-errors="validation_errors?.['clientable.city']"/>
                                            </div>
                                            <div class="sm:col-span-2 sm:col-start-1">
                                                <ValidatedInput type="text" name="state" label="State / Province"
                                                                v-model="model.clientable.state"
                                                                :validation-errors="validation_errors?.['clientable.state']"/>
                                            </div>
                                            <div class="sm:col-span-2">
                                                <ValidatedInput type="text" name="postcode" label="ZIP / Postal code"
                                                                v-model="model.clientable.post_code"
                                                                :validation-errors="validation_errors?.['clientable.post_code']"/>
                                            </div>
                                            <div class="sm:col-span-2">
                                                <label for="country" class="block text-sm font-semibold leading-6 text-gray-900">Country</label>
                                                <select id="country" name="country" v-model="model.clientable.country" class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                    <option v-for="(country, key) in Country.getAllCountries()" :key="key" :value="country.isoCode">{{ country.name }} {{ country.flag }}</option>
                                                </select>
                                            </div>
                                            <div class="sm:col-span-6 sm:col-start-1">
                                                <label for="lead_comment"
                                                       class="block text-sm font-medium leading-6 text-gray-900">Note(s)</label>
                                                <div class="mt-2">
                                                    <textarea v-model="model.clientable.note" name="lead_comment" rows="3"
                                                              class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex-shrink-0 border-t border-gray-200 px-4 py-5 sm:px-6">
                                        <div class="flex justify-end space-x-3">
                                            <button type="button"
                                                    class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                    @click="closeDrawer">Cancel</button>
                                            <button type="submit" v-show="saveButtonRef" @click="saveLead"
                                                    class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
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
import { ref, computed, watch, reactive, inject, nextTick } from 'vue'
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

const props = defineProps(['open', 'leadData', 'apply', 'statusGroups', 'from'])
const emit = defineEmits(['close', 'clientCreated'])

const country = computed(() => store.state.app.access)
const types = [
    { id: 'customer', title: 'Customer', icon: UserIcon },
    { id: 'supplier', title: 'Supplier', icon: TruckIcon }
]
const checkPermission = inject('checkPermission')

function initialState() {
    return {
        
        id: null,
        type: 'customer',
        business: {
            id: null,
            name: null,
        },
        clientable: {
            id: null,
            uid: null,
            type: 'individual',
            first_name: '',
            last_name: '',
            full_name: '',
            name_prefix: '',
            store_credits: 0,
            email: '',
            phone: '',
            secondary_phone: '',
            receive_texts: 0,
            address: '',
            city: '',
            state: '',
            country: country.value?.countryCode || '',
            post_code: '',
            balance: 0,
            balances: [],
            note: '',
            business_name: null,
            created_at: null,
            updated_at: null
        },
        created_at: null,
        updated_at: null,
    }
}

let model = reactive(initialState())
const rules = computed(() => {
    if(!props.open) return {}
    return {
    business: {
        name: {
            required: helpers.withMessage('Business name is required', (val) => {
                if (model.clientable.type === 'business' && (!model.business?.name  || model.business?.name?.trim().length === 0) ) {
                    return required(val)
                }
                return true
            })
        }
    },
    clientable: {
        first_name: {
            required: helpers.withMessage('First name is required', required)
        },
        email: {
            email: helpers.withMessage('Email must be valid', email)
        },
        secondary_phone: {
            notSameAsPhone: helpers.withMessage(
                'Secondary Phone Number should not be same as Phone Number',
                (val) => !val || val !== model.clientable.phone
            )
        }
    }
}})

const v$ = useVuelidate(rules, model)
const phoneInputResults = ref()
const secondaryPhoneInputResults = ref()
const businessSearchQuery = ref('')
const businessLoader = ref(false)
const nextBusinessLoader = ref(false)
const saveButtonRef = ref(false)
const filteredBusiness = computed(() => store.state.customer.businesses)
const clients = computed(() => store.state.customer.customers)
const selected = ref(null)


watch(() => props.leadData, (newVal) => {
    if (newVal) {
        Object.assign(model, newVal)
    } else {
        Object.assign(model, initialState())
    }
})


watch([phoneInputResults, model], ([newPhoneInputResults, newModel]) => {
    if (validation_errors.value.phone && (newPhoneInputResults.isValid || newModel.clientable.phone?.length === 0)) {
        validation_errors.value.phone = null
    }
})

watch([secondaryPhoneInputResults, model], ([newSecondaryPhoneInputResults, newModel]) => {
    if (validation_errors.value.secondary_phone && (newSecondaryPhoneInputResults.isValid || newModel.clientable.secondary_phone?.length === 0)) {
        validation_errors.value.secondary_phone = null
    }
})

watch(() => props.open, (newVal) => {
    if (newVal && props.from && props.from === 'inventory') {
        model.type = 'supplier'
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

watch(businessSearchQuery, (newQuery) => {
    if (newQuery) {
        debouncedSearch(newQuery)
    }
})
watch(() => props.open, (newVal) => {
    if (newVal) {
        updateSaveButtonVisibility()
    } 
})


function handleBusinessInputBlur() {
  if (!businessSearchQuery.value) {
    model.business.name = null
  }
}
function handleBusinessSelect(selectedBusiness) {
  if (selectedBusiness?.id) {
    model.business = {
      id: selectedBusiness.id,
      name: selectedBusiness.name,
    }
  } else {
    model.business = {
      id: null,
      name: selectedBusiness?.name || '',
    }
  }
  businessSearchQuery.value = selectedBusiness?.name
}
function onBusinessInputChange(event) {
  const value = event.target.value
  businessSearchQuery.value = value
  model.business = {
    id: null,
    name: value,
  }
}
async function fetchDefaultBusinesses() {
    businessLoader.value = true
    const url = `/client-businesses?query=${businessSearchQuery.value || ''}`
    await store.dispatch('customer/getBusinesses', { url }).catch(() => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true })
    }).finally(() => {
        businessLoader.value = false
    })
}

function onBusinessScroll(e) {
    const element = e.target
    if (element.scrollTop + element.clientHeight >= element.scrollHeight - 10) {
        loadNextBusinesses()
    }
}

async function loadNextBusinesses() {
    if (nextBusinessLoader.value || !store.state.customer.business_meta?.next_cursor) return
    nextBusinessLoader.value = true
    try {
        const url = `/client-businesses?query=${businessSearchQuery.value}&cursor=${store.state.customer.business_meta.next_cursor}`
        await store.dispatch('customer/getBusinesses', { url })
    } catch (error) {
        console.error('Failed to load more businesses:', error)
    } finally {
        nextBusinessLoader.value = false
    }
}

function updateSaveButtonVisibility() {
    const hasCreatePermission = checkPermission('create-customers')
    const hasEditPermission = checkPermission('edit-customers')
    const hasLeadData = props.leadData && Object.keys(props.leadData).length > 0
    saveButtonRef.value = (hasCreatePermission && !hasLeadData) || (hasEditPermission && hasLeadData) || (hasCreatePermission && hasEditPermission)
}

async function saveLead() {
    const result = await v$.value.$validate()
    let errors = {clientable:{ phone: [], secondary_phone: [] }}
    const isPhoneValid = model.clientable.phone?.length > 0 ? phoneInputResults.value.isValid : true
    if (!isPhoneValid && model.clientable.phone?.length > 0) {
        errors.clientable.phone.push('Invalid Phone Number')
    }
    const isSecondaryPhoneValid = model.clientable.secondary_phone?.length > 0 ? secondaryPhoneInputResults.value.isValid : true
    if (!isSecondaryPhoneValid && model.clientable.secondary_phone?.length > 0) {
        errors.clientable.secondary_phone.push('Invalid Secondary Phone Number')
    }
    const samePhone = model.clientable.phone === model.clientable.secondary_phone && model.clientable.phone !== '' && model.clientable.secondary_phone !== ''
    if (samePhone) {
        errors.clientable.secondary_phone.push('Secondary Phone Number should not be same as Phone Number')
    }
    validation_errors.value = { ...validation_errors.value, ...errors }


    if (result && isPhoneValid && isSecondaryPhoneValid && !samePhone) {
        store.dispatch('customer/createCustomer', model).then(res => {
            store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true })
            emit('clientCreated', res.data.data)
            closeDrawer()
        }).catch(error => {
            if (error.response && (error.response.status === 422 || error.response.status === 403) && error.response?.data?.errors) {
                validation_errors.value = { ...error.response.data.errors }
            } else {
                console.error('Error:', error.message || 'Unknown error')
            }
            store.dispatch('notification/showErrorNotification', { message: 'Error Processing Customer' }, { root: true })
        })
    }
}

function closeDrawer() {
    Object.assign(model, initialState())
    validation_errors.value = {}
    v$.value.$reset()
    businessSearchQuery.value = ''
    selected.value = null
    emit('close')
}
</script>
