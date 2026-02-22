<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30" @close="closeDrawer">
            <div class="fixed inset-0" />
            <div class="fixed inset-0 overflow-hidden">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                        <TransitionChild as="template" enter="transform transition ease-in-out duration-500 sm:duration-700" enter-from="translate-x-full" enter-to="translate-x-0" leave="transform transition ease-in-out duration-500 sm:duration-700" leave-from="translate-x-0" leave-to="translate-x-full">
                            <DialogPanel class="pointer-events-auto w-screen max-w-2xl">
                                <form @submit.prevent="handleSubmit" class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl">
                                    <div class="flex-1">
                                        <!-- Header -->
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-start justify-between space-x-3">
                                                <div class="space-y-1">
                                                    <DialogTitle class="text-base font-semibold leading-6 text-gray-900">Location</DialogTitle>
                                                    <p class="text-sm text-gray-500">Enter details to add a new branch/store.</p>
                                                </div>
                                                <div class="flex h-7 items-center">
                                                    <button type="button" class="relative text-gray-400 hover:text-gray-500" @click="closeDrawer">
                                                        <span class="absolute -inset-2.5" />
                                                        <span class="sr-only">Close panel</span>
                                                        <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 gap-x-6 gap-y-8 sm:max-w-full px-6 py-6 sm:grid-cols-6  ">

                                            <div class="sm:col-span-3">
                                                <ValidatedInput type="text"
                                                                name="branch_name"
                                                                label="Location Name"
                                                                placeholder=""
                                                                :isRequired="true"
                                                                :client-validation-errors="v$.branch_name.$errors"
                                                                v-model="locationData.branch_name"
                                                                :validation-errors="validation_errors?.branch_name"
                                                />
                                            </div>
<!--                                            <div class="flex gap-2 mt-7 items-center">-->
<!--                                                <input-->
<!--                                                    type="checkbox"-->
<!--                                                    name="main"-->
<!--                                                    id="main"-->
<!--                                                    v-model="locationData.main"-->
<!--                                                    :true-value="1"-->
<!--                                                    :false-value="0"-->
<!--                                                    class="h-4 w-4 rounded border-gray-600 shadow-lg text-indigo-600 focus:ring-indigo-600"-->
<!--                                                />-->
<!--                                                <label class="whitespace-nowrap font-medium text-[14px]">Main Branch</label>-->
<!--                                            </div>-->

                                            <br>
                                            <div class="sm:col-span-3">
                                                <ValidatedInput type="text"
                                                                name="branch_email"
                                                                label="Location Email"
                                                                placeholder=""
                                                                v-model="locationData.branch_email"
                                                                :client-validation-errors="v$.branch_email.$errors"
                                                                :validation-errors="validation_errors?.branch_email"
                                                />
                                            </div>
                                            <div class="col-span-3">
                                                <label  class="block text-sm font-medium leading-6 text-gray-900">Business Phone</label>
                                                <MazPhoneNumberInput
                                                    v-model="locationData.branch_phone" size="sm" fetchCountry class="mt-2.5"
                                                    show-code-on-list block
                                                    :preferred-countries="['AU', 'FR', 'BE', 'DE', 'US', 'GB']"
                                                    :ignored-countries="['AC']" @update="phoneInputResults = $event" />
                                                <template v-if="validation_errors?.branch_phone">
                                                    <p v-for="error in validation_errors?.branch_phone" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                </template>
                                            </div>
                                            <div class="col-span-full">
                                                <ValidatedInput type="text"
                                                                name="address"
                                                                label="Address "
                                                                placeholder=""
                                                                v-model="locationData.address"
                                                                :validation-errors="validation_errors?.address"
                                                />
                                            </div>
                                            <div class="sm:col-span-3">
                                                <div>
                                                    <label for="country" class="block text-sm font-semibold leading-6 text-gray-900">Country </label>
                                                    <select id="country" name="country" v-model="locationData.country"  @change="getState($event.target.value)" class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6   placeholder:text-gray-400 ">
                                                        <option v-for="(country, key) in Country.getAllCountries()" :key="key" :value="country.isoCode">{{  country.name }} {{  country.flag }}</option>
                                                    </select>
                                                </div>

                                            </div>
                                            <div class="sm:col-span-3">
                                                <div>
                                                    <label for="state" class="block text-sm font-semibold leading-6 text-gray-900">State </label>
                                                    <select id="state" name="state" v-model="locationData.state" @change="getCity($event.target.value)" key="state"  class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6   placeholder:text-gray-400 ">
                                                        <option v-for="(state, key) in statesOfCountry" :key="key" :value="state.isoCode">{{  state.name }} </option>
                                                    </select>

                                                </div>
                                         </div>
                                            <div class="sm:col-span-3">
                                            <div>
                                                <label for="city" class="block text-sm font-semibold leading-6 text-gray-900">City </label>
                                                <select id="city" name="city" v-model="locationData.city" key="city" class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6   placeholder:text-gray-400 ">
                                                    <option v-for="(city, key) in citiesOfState" :key="key" :value="city.name">{{  city.name }} </option>
                                                </select>

                                            </div>
                                         </div>
                                            <div class="sm:col-span-3">
                                                <ValidatedInput type="text"
                                                                name="postCode"
                                                                label="Post Code"
                                                                placeholder=""
                                                                v-model="locationData.postcode"
                                                                :validation-errors="validation_errors?.postcode"
                                                />
                                            </div>

                                        </div>
                                    </div>

                                    <!-- Action buttons -->
                                    <div class="flex-shrink-0 border-t border-gray-200 px-4 py-5 sm:px-6">
                                        <div class="flex justify-end space-x-3">
                                            <button type="button" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50" @click="closeDrawer">Cancel</button>
                                            <button type="submit" class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Save</button>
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
</template>

<script setup>
import { ref, watch, computed, reactive} from 'vue'
import { Country, State, City }  from 'country-state-city';
import MazPhoneNumberInput from "maz-ui/components/MazPhoneNumberInput";
const props = defineProps(['open', 'branchData',])
const emit = defineEmits(['close','createOrUpdate']);
const closeDrawer = () => {
    Object.assign(locationData,initialStates())
    validation_errors.value = {};
    v$.value.$reset();
    emit('close');

}
import ValidatedInput from '../../../reuseable/form/inputs/ValidatedInput.vue'
    import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue'
    import { XMarkIcon } from '@heroicons/vue/24/outline'
    import store from "../../../../store/index.js";
import { useVuelidate } from '@vuelidate/core'
import { required,helpers,email  } from '@vuelidate/validators'
const country = computed(()=>store.state.app.access);
watch(()=>props.open,( newVal)=>{
    if((!props.branchData || Object.keys(props.branchData ?? {}).length === 0) && newVal){
        locationData.country = country.value?.countryCode
        getState(country.value?.countryCode)
    }
},{deep:true})
watch(country,(newVal)=>{
    locationData.country = newVal?.countryCode
    getState(newVal?.countryCode)
},{deep:true})
function initialStates(){
      return {
          id:null,
          uid: "",
          branch_name: "",
          main: false,
          branch_email: "",
          branch_phone: "",
          address: "",
          country: "",
          state: "",
          city: "",
          postcode: "",
          business_id: "",

      }
}
const statesOfCountry = ref([]);
const citiesOfState = ref([]);
const getState = (val) => {
    statesOfCountry.value = State.getStatesOfCountry(val)
}
const getCity = (stateIsoCode) => {
    citiesOfState.value = City.getCitiesOfState(locationData.country, stateIsoCode);

    if (!citiesOfState.value.some(city => city.name === locationData.city)) {
        locationData.city = '';
    }
}
const locationData = reactive(initialStates())
const validation_errors = ref({});
const phoneInputResults = ref()
const rules =computed(() => ({

       branch_name: {required:helpers.withMessage('Location name is required', required)},
        branch_email: {
            branch_email: helpers.withMessage('Email must be valid', email)
           },
       })
);
const v$ = useVuelidate(rules, locationData)
watch(
    () => props.branchData,
    (newVal, oldVal) => {
        if (newVal?.id) {
            Object.assign(locationData,newVal)
            getState(newVal.country)
            getCity(newVal.state)
        }
    },
    { immediate: true }
);

watch(
    [phoneInputResults, locationData],
    (newValues, oldValues) => {
        const [newPhoneInputResults, newLocationData] = newValues;
        if (
            validation_errors.value?.phone &&
            newPhoneInputResults.isValid ||
            newLocationData?.branch_phone?.length === 0
        ) {
            validation_errors.value = { phone: null };
        }
    }
);
const handleSubmit = async() => {
    const result = await v$.value.$validate()
    const isPhoneValid = locationData?.branch_phone?.length > 0? phoneInputResults.value.isValid : true;
    if(!isPhoneValid && locationData?.branch_phone?.length > 0) {
        validation_errors.value = {
            ...JSON.parse(JSON.stringify({phone: 'Invalid Phone Number'}))
        }
    }
    if (result && isPhoneValid) { {
    store.dispatch('locations/updateOrCreate', locationData).then((res) => {
        store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
        v$.value.$reset();
        emit('createOrUpdate');
        closeDrawer()
        store.dispatch('getPostApp')
    }).catch(error => {
        console.log(error)
        if (error.response && error.response.status === 422 && error.response.data && error.response?.data.errors) {
            let errors = error.response?.data.errors;
            validation_errors.value = {
                ...JSON.parse(JSON.stringify(errors))
            }
        } else {
            console.error('Error:', error.message || 'Unknown error');
        }
        store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
    });}
}



}
</script>
