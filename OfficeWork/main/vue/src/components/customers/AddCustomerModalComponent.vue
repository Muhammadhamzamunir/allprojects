<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-40" @close="cancel">
            <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0" enter-to="opacity-100" leave="ease-in duration-200" leave-from="opacity-100" leave-to="opacity-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" />
            </TransitionChild>

            <div class="fixed inset-0 z-40 w-screen overflow-y-auto" style="z-index: 100">
                <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                    <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" enter-to="opacity-100 translate-y-0 sm:scale-100" leave="ease-in duration-200" leave-from="opacity-100 translate-y-0 sm:scale-100" leave-to="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                        <DialogPanel class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all w-full max-w-5xl">
                            <div class="absolute right-0 top-0 hidden pr-4 pt-4 sm:block">
                                <button type="button" class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" @click="cancel">
                                    <span class="sr-only">Close</span>
                                    <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                </button>
                            </div>
                            <div class="sm:flex sm:items-start p-4">
                                <form @submit.prevent="saveCustomer" class="w-full">
                                    <div class="space-y-4 mt-4">
                                        <div class="border-b border-gray-900/10 pb-4">
                                            <fieldset>
                                                <legend class="text-sm font-semibold leading-6 text-gray-900">Select Type</legend>
                                                <RadioGroup v-model="model.type" class="mt-2 grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-4">
                                                    <RadioGroupOption as="template" v-for="mailingList in mailingLists" :key="mailingList.id" :value="mailingList.title" :aria-label="mailingList.title" :aria-description="`${mailingList.description} to ${mailingList.users}`" v-slot="{ active, checked }">
                                                        <div :class="[active ? 'border-indigo-600 ring-2 ring-indigo-600' : 'border-gray-300', 'relative flex cursor-pointer rounded-lg border bg-white p-4 shadow-sm focus:outline-none']">
                                                              <span class="flex flex-1">
                                                                <span class="flex flex-col">
                                                                  <span class="block text-sm font-medium text-gray-900">{{ (mailingList.title) }}</span>
                                                                  <span class="mt-1 flex items-center text-sm text-gray-500">{{ mailingList.description }}</span>
                                                                </span>
                                                              </span>
                                                            <CheckCircleIcon :class="[!checked ? 'invisible' : '', 'h-5 w-5 text-indigo-600']" aria-hidden="true" />
                                                            <span :class="[active ? 'border' : 'border-2', checked ? 'border-indigo-600' : 'border-transparent', 'pointer-events-none absolute -inset-px rounded-lg']" aria-hidden="true" />
                                                        </div>
                                                    </RadioGroupOption>
                                                </RadioGroup>
                                            </fieldset>
                                        </div>
                                        <div v-if="model.type === 'lead'" class="border-b border-gray-900/10 pb-4">
                                            <h2 class="text-base font-semibold leading-7 text-gray-900">Lead Information</h2>
                                            <p class="mt-1 text-sm leading-6 text-gray-600">Include any relevant source, employee interactions, and Comment.</p>

                                            <div class="mt-4 grid grid-cols-1 gap-x-6 gap-y-2 sm:grid-cols-8">
                                                <div class="sm:col-span-3">
                                                    <label for="country" class="block text-sm font-medium leading-6 text-gray-900">Source</label>
                                                    <div class="mt-2">
                                                        <select v-model="model.source" name="source" autocomplete="source" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                            <option value="phone">Phone</option>
                                                            <option value="email">Email</option>
                                                            <option value="webForm">WebForm</option>
                                                            <option value="online">Online</option>
                                                            <option value="other">Other</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="sm:col-span-3">
                                                    <label for="employee" class="block text-sm font-medium leading-6 text-gray-900">Employee</label>
                                                    <div class="mt-2">
                                                        <Listbox class="pr-2 pb-2" as="div" v-model="model.employee">
                                                            <div class="relative mt-2">
                                                                <ListboxButton class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                    <span class="block truncate">{{ (model.employee?.full_name||'none') }}</span>
                                                                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                                      <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                                    </span>
                                                                </ListboxButton>

                                                                <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                                                                    <ListboxOptions class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                                        <ListboxOption as="template" :value="null" v-slot="{ active, selected }">
                                                                            <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                                <div class="flex items-center">
                                                                                    <span :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{ ('none') }}</span>
                                                                                </div>
                                                                                <span v-if="selected" :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                            <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                        </span>
                                                                            </li>
                                                                        </ListboxOption>
                                                                        <ListboxOption as="template" v-for="(employee, key) in employees" :key="key" :value="employee" v-slot="{ active, selected }">
                                                                            <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                                                <span :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{ (employee.full_name) }}</span>

                                                                                <span v-if="selected" :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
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
                                                <div class="sm:col-span-6 sm:col-start-1">
                                                    <label for="about" class="block text-sm font-medium leading-6 text-gray-900">Comment</label>
                                                    <div class="mt-2">
                                                        <textarea v-model="model.lead_comment" name="lead_comment" rows="3" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                    </div>
                                                    <p class="mt-3 text-sm leading-6 text-gray-600">Write a few sentences about Work or Inquiry.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="border-b border-gray-900/10 pb-4">
                                            <h2 class="text-base font-semibold leading-7 text-gray-900">Personal Information</h2>
                                            <p class="mt-1 text-sm leading-6 text-gray-600">Use a permanent address where you can receive mail.</p>

                                            <div class="mt-4 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-9">
                                                <div class="sm:col-span-3">
                                                    <label for="country" class="block text-sm font-medium leading-6 text-gray-900">Customer Type</label>
                                                    <div class="mt-2">
                                                        <select v-model="model.customer_type" name="customer_type" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                            <option value="individual">Individual</option>
                                                            <option value="business">Business</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="sm:col-span-3 sm:col-start-1">
                                                    <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900">First name</label>
                                                    <div class="mt-2">
                                                        <input type="text" name="first_name" v-model="model.first_name" autocomplete="given-name" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                    </div>
                                                </div>
                                                <div class="sm:col-span-3">
                                                    <label for="last-name" class="block text-sm font-medium leading-6 text-gray-900">Last name</label>
                                                    <div class="mt-2">
                                                        <input type="text" name="last_name" v-model="model.last_name" autocomplete="family-name" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                    </div>
                                                </div>
                                                <div class="sm:col-span-3">
                                                    <div class="relative flex gap-x-3">
                                                        <div class="flex h-6 items-center">
                                                            <input v-model="model.store_credits" name="store_credits" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                                        </div>
                                                        <div class="text-sm leading-6">
                                                            <label for="comments" class="font-medium text-gray-900">Allow Store Credits</label>
                                                            <p class="text-gray-500">Get Credits for every work order.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="sm:col-span-3 sm:col-start-1">
                                                    <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900">Business name</label>
                                                    <div class="mt-2">
                                                        <input type="text" name="business_name" v-model="model.business_name" autocomplete="given-name" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                    </div>
                                                </div>

                                                <div class="sm:col-span-3 sm:col-start-1">
                                                    <label for="email" class="block text-sm font-medium leading-6 text-gray-900">Email address</label>
                                                    <div class="relative mt-2 rounded-md shadow-sm">
                                                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                                            <EnvelopeIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                        </div>
                                                        <input type="email" name="email" v-model="model.email" class="block w-full rounded-md border-0 py-1.5 pl-10 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="abc@example.com" />
                                                    </div>
                                                </div>
                                                <div class="sm:col-span-3">
                                                    <label for="email" class="block text-sm font-medium leading-6 text-gray-900">Phone</label>
                                                    <div class="relative mt-2 rounded-md shadow-sm">
                                                        <div class="absolute inset-y-0 left-0 flex items-center">
                                                            <label for="country" class="sr-only">Country</label>
                                                            <select id="country" name="country" autocomplete="country" class="h-full rounded-md border-0 bg-transparent py-0 pl-3 pr-7 text-gray-500 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm">
                                                                <option>US</option>
                                                                <option>CA</option>
                                                                <option>EU</option>
                                                            </select>
                                                        </div>
                                                        <input type="text" name="phone-number" v-model="model.phone" class="block w-full rounded-md border-0 py-1.5 pl-16 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="+1 (555) 987-6543" />
                                                    </div>
                                                </div>
                                                <div class="sm:col-span-3">
                                                    <label for="email" class="block text-sm font-medium leading-6 text-gray-900">Secondary Phone</label>
                                                    <div class="relative mt-2 rounded-md shadow-sm">
                                                        <div class="absolute inset-y-0 left-0 flex items-center">
                                                            <label for="country" class="sr-only">Country</label>
                                                            <select id="country" name="country" autocomplete="country" class="h-full rounded-md border-0 bg-transparent py-0 pl-3 pr-7 text-gray-500 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm">
                                                                <option>US</option>
                                                                <option>CA</option>
                                                                <option>EU</option>
                                                            </select>
                                                        </div>
                                                        <input type="text" name="phone-number" v-model="model.secondary_phone" class="block w-full rounded-md border-0 py-1.5 pl-16 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="+1 (555) 987-6543" />
                                                    </div>
                                                </div>

                                                <div class="sm:col-span-6">
                                                    <label for="street-address" class="block text-sm font-medium leading-6 text-gray-900">Street address</label>
                                                    <div class="mt-2">
                                                        <input type="text" name="street-address" v-model="model.address" autocomplete="street-address" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                    </div>
                                                </div>
                                                <div class="sm:col-span-3">
                                                    <label for="region" class="block text-sm font-medium leading-6 text-gray-900">State / Province</label>
                                                    <div class="mt-2">
                                                        <input type="text" name="region" v-model="model.state" autocomplete="address-level1" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                    </div>
                                                </div>

                                                <div class="sm:col-span-3 sm:col-start-1">
                                                    <label for="city" class="block text-sm font-medium leading-6 text-gray-900">City</label>
                                                    <div class="mt-2">
                                                        <input type="text" name="city" v-model="model.city" autocomplete="address-level2" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                    </div>
                                                </div>

                                                <div class="sm:col-span-3">
                                                    <label for="postal-code" class="block text-sm font-medium leading-6 text-gray-900">ZIP / Postal code</label>
                                                    <div class="mt-2">
                                                        <input type="text" name="postal-code" v-model="model.post_code" autocomplete="postal-code" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                                    </div>
                                                </div>
                                                <div class="sm:col-span-3">
                                                    <label for="country" class="block text-sm font-medium leading-6 text-gray-900">Country</label>
                                                    <div class="mt-2">
                                                        <select v-model="model.country" name="country" autocomplete="country-name" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                                                            <option>United States</option>
                                                            <option>Canada</option>
                                                            <option>Mexico</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-6 flex items-center justify-end gap-x-6">
                                        <button type="button" @click="cancel" class="text-sm font-semibold leading-6 text-gray-900">Cancel</button>
                                        <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
                                    </div>
                                </form>
                            </div>

                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>
<script setup>
import {
    Dialog,
    DialogPanel,
    Listbox,
    ListboxButton,
    ListboxOption,
    ListboxOptions, RadioGroup, RadioGroupOption, TransitionChild,
    TransitionRoot
} from "@headlessui/vue";
import {
    CheckIcon,
    ChevronUpDownIcon,
    XMarkIcon
} from "@heroicons/vue/24/outline/index.js";
import {CheckCircleIcon, EnvelopeIcon} from "@heroicons/vue/24/solid/index.js";
import store from "../../store/index.js";
import {computed, ref, watch} from "vue";

const props = defineProps(['open', 'query', 'customer'])

const emit = defineEmits(['close', 'cancel'])

const cancel = () => {
    emit('cancel')
}
const close = () => {
    emit('close')
}

const mailingLists = [
    { id: 1, title: 'customer', description: 'Engaged customer with ongoing or completed work orders' },
    { id: 2, title: 'lead', description: 'Potential customer without active work orders' },
]

store.dispatch('employee/getEmployees')

let employees = computed(() => store.state.employee.data)

let model = ref({
    id: null,
    uid: null,
    type : mailingLists[0].title,
    source : null,
    lead_comment : '',
    customer_type : 'individual',
    first_name: null,
    last_name: null,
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
    employee: null,
});



watch(() => store.state.customer.customer, (newVal, oldVal) => {
    model.value = {
        ...JSON.parse(JSON.stringify(newVal))
    }
})

watch(() => props.query, (newVal, oldVal) => {
    if(newVal !== ''){
        model.value.first_name = newVal;
    }
})


watch(() => props.customer, (newVal, oldVal) => {
    if(newVal){
        model.value = {
            ...JSON.parse(JSON.stringify(newVal))
        }
    }else{
        model.value = {
            id: null,
            uid: null,
            type : mailingLists[0].title,
            source : null,
            lead_comment : '',
            customer_type : 'individual',
            first_name: null,
            last_name: null,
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
            employee: null,
        };
    }
})

function saveCustomer(){
    store.dispatch('customer/createCustomer', model.value).then( ({data}) => {
        store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
        store.dispatch('workorder/applyCustomer', data.data);
        close();
    }).catch(error => {
        store.dispatch('notification/showErrorNotification', { message: 'Error Creating Customer' }, { root: true });
    });
}
</script>
