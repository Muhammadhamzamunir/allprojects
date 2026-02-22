<template>
    <!-- Settings forms -->
    <div class="">
        <form class="md:col-span-2" @submit.prevent="handleSubmit">
        <div class="grid  grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
            <div>
                <h2 class="text-base font-semibold leading-7 text-gray-900">Business Information</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">Enter and manage your business contact details.</p>
            </div>

                <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">
                    <div class="col-span-full flex items-center gap-x-8">
                        <img  :src="businessDetail.logo?.content ?? placeholderBusinessLogo" alt="Image" class="h-24 w-24 flex-none rounded-lg ring-1 p-1 shadow ring-gray-50  object-contain"
                             :class="[businessDetail.logo?.content?'p-0 object-cover':'']"
                        />
                        <div class="">
                            <button @click="handleChangeLogoClick" type="button" class="rounded-md bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-200">{{ businessDetail.logo ? 'Change Logo' : 'Add Logo' }}</button>
                            <p v-if="businessDetail.logo?.content" class="mt-2 text-xs leading-5 text-gray-500 flex flex-wrap max-w-64">
                                <span @click="removeBusinessImage " class="ml-2 cursor-pointer text-sm font-medium leading-6 text-indigo-600 hover:text-indigo-500"> Remove</span>
                            </p>
                            <p v-else class="mt-2 text-xs leading-5 text-gray-500">JPG, JPEG, GIF, PNG or WebP. Max 1MB.</p>
                            <template v-if="businessImageError.length > 0">
                                <p v-for="error in businessImageError" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                            </template>
                            <input type="file" ref="businessLogo" class="hidden" @change="handleFileChange" accept="image/png, image/jpeg, image/gif, image/webp"/>
                        </div>
                    </div>
                    <div class="sm:col-span-3">
                        <ValidatedInput type="text"
                                        name="name"
                                        label="Business Name"
                                        placeholder="Dante Gallagher"
                                        v-model="businessDetail.name"
                                        :isRequired="true"
                                        :client-validation-errors="v$.name.$errors"
                                        :validation-errors="validation_errors?.name"
                        />
                    </div>

                    <div class="sm:col-span-3">
                        <ValidatedInput type="email"
                                        name="email"
                                        label="Business Email "
                                        placeholder="abc@example.com"
                                        v-model="businessDetail.email"
                                        :client-validation-errors="v$.email.$errors"
                                        :validation-errors="validation_errors?.email"
                        />
                    </div>
                    <div class="col-span-full ">
                        <label :for="name" class="block text-sm font-medium leading-6 text-gray-900">Phone </label>
                        <MazPhoneNumberInput
                            v-model="businessDetail.phone" size="sm" fetchCountry class="mt-2.5" :default-country-code="defaultCountryCode"
                            show-code-on-list block
                            :preferred-countries="['AU', 'FR', 'BE', 'DE', 'US', 'GB']"
                            :ignored-countries="['AC']" @update="phoneInputResults = $event" />
                        <template v-if="validation_errors?.phone">
                            <p v-for="error in validation_errors?.phone" class="mt-2 text-sm text-red-600">{{ error }}</p>
                        </template>
                    </div>
                    <div class="col-span-full">
                        <ValidatedInput type="text"
                                        name="address"
                                        label="Address "
                                        placeholder="House No. 2"
                                        v-model="businessDetail.address"
                                        :validation-errors="validation_errors?.address"
                        />
                    </div>
                    <div class="sm:col-span-3">
                        <ValidatedInput type="text"
                                        name="city"
                                        label="City"
                                        placeholder=""
                                        v-model="businessDetail.city"
                                        :validation-errors="validation_errors?.city"
                        />
                    </div>
                    <div class="sm:col-span-3">
                        <ValidatedInput type="text"
                                        name="state"
                                        label="State / Province "
                                        placeholder=""
                                        v-model="businessDetail.state"
                                        :validation-errors="validation_errors?.state"
                        />
                    </div>
                    <div class="sm:col-span-3">
                        <ValidatedInput type="text"
                                        name="postCode"
                                        label="Post Code"
                                        placeholder=""
                                        v-model="businessDetail.postcode"
                                        :validation-errors="validation_errors?.postcode"
                        />
                    </div>
                    <div class="sm:col-span-3">
                        <div>
                            <label for="country" class="block text-sm font-semibold leading-6 text-gray-900">Country</label>
                            <select id="country" name="country" v-model="businessDetail.country"  class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                <option v-for="(country, key) in Country.getAllCountries()" :key="key" :value="country.isoCode">{{  country.name }} {{  country.flag }}</option>
                            </select>
                        </div>
                    </div>

                </div>
        </div>
            <div className="grid mt-6 grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
                <div>
                    <h2 className="text-base font-semibold leading-7 text-gray-900">Other</h2>
                    <p className="mt-1 text-sm leading-6 text-gray-600">Enter your official business registration details.</p>
                </div>

                <div className="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">

                    <div className="sm:col-span-6">
                        <div class="col-span-full  ">
                            <ValidatedInput type="text"
                                            name="reg_no"
                                            label="Business Registration Number "
                                            placeholder="i.e ABN XX XXX XXX XXX"
                                            v-model="businessDetail.registration_number"
                                            :validation-errors="validation_errors?.registration_number"
                            />
                        </div>
                    </div>

                </div>
            </div>
            <div class=" col-span-full flex  justify-end  py-6">
                <button type="submit" class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Save</button>
            </div>
        </form>
    </div>

</template>

<script setup>
import {computed, inject, onMounted, reactive, ref, watch} from 'vue';
import MazPhoneNumberInput from "maz-ui/components/MazPhoneNumberInput";
import ValidatedInput from '../../../reuseable/form/inputs/ValidatedInput.vue'
import store from "../../../../store/index.js";
const placeholderBusinessLogo = new URL('../../../../assets/businessLogo.jpg', import.meta.url).href;
import { Country }  from 'country-state-city';
import {email, helpers, required} from "@vuelidate/validators";
import {useVuelidate} from "@vuelidate/core";
const validation_errors = ref({});
const country = computed(()=>store.state.app.access);
onMounted(( )=>{
    if(!store.state.app.business?.country){
        businessDetail.country = country.value?.countryCode
    }
})
watch(country,(newVal)=>{
    if(!store.state.app.business?.country){
    businessDetail.country = newVal?.countryCode
    }
},{deep:true})
function initialState() {
    return {
        name:'',
        email: '',
        phone: '',
        address: '',
        country: '',
        state:'',
        city:'',
        postcode:'',
        logo: null,
        registration_number:''
    }
}
const businessDetail = reactive(initialState());
const phoneInputResults = ref()
const rules = computed(() => (
    {
        name: { required:helpers.withMessage('Business Name is required', required) },
        email: {
            email: helpers.withMessage('Email must be valid', email),
        },
    }
))
const v$ = useVuelidate(rules, businessDetail)
const businessLogo = ref(null);
const phone_number_errors = ref({
    phone: '',
});
const defaultCountryCode = ref('') 
onMounted(() => {
    setBreadcrumbs([
        { name: 'Settings', to: { name: 'Settings' }, current: false },
        { name: 'Business', to: { name: 'BusinessSetting' }, current: true },
    ]);
    getBusiness();
})

const setBreadcrumbs = inject('setBreadcrumbs');

watch(() =>  store.state.app.business, (newVal, oldVal) => {
   Object.assign(businessDetail,newVal)
    setTimeout(() => {
            businessDetail.phone = newVal?.phone ?? ''
        }, 300)
})

function getBusiness(){
     store.commit('app/SetIsLoading', true, { root: true })
    setTimeout(() => {
    store.dispatch('settings/getBusinessInformation').then( (res) => {
         Object.assign(businessDetail,res?.data?.data)
        
    }).catch(error => {
        console.error('Error:', error.message || 'Unknown error');
        store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
    });
    store.commit('app/SetIsLoading', false, { root: true })
}, 500)
}

function handleChangeLogoClick() {
    businessLogo.value.click();
}
const businessImageError  = ref([]);
function handleFileChange(event) {
    const file = event.target.files[0];

    businessImageError .value = [];
    const allowedTypes = ['image/jpeg','image/png', 'image/gif', 'image/webp'];
    if (!allowedTypes.includes(file.type)) {
        businessImageError .value.push('Only JPG, PNG, GIF, or WebP files are allowed.');
    }

    const maxSizeInBytes = 1 * 1024 * 1024;
    if (file.size > maxSizeInBytes) {
        businessImageError .value.push('File size must not exceed 1MB.');
    }

    if(businessImageError .value.length > 0){
        return false;
    }

    const reader = new FileReader();
    reader.onload = () => {

        const sizeInKB = file.size / 1024;
        const sizeInMB = sizeInKB / 1024;

        const formattedSize = sizeInMB > 1 ? `${sizeInMB.toFixed(2)} MB` : `${sizeInKB.toFixed(2)} KB`;

        businessDetail.logo = {
            name: new Date().getTime()+`.${file.type.split('/')[1]}`,
            type: file.type,
            size: formattedSize,
            content: reader.result
        }
    }

    reader.readAsDataURL(file);
}
function removeBusinessImage (){
    businessDetail.logo = null;
}
watch(
    [phoneInputResults, businessDetail],
    (newValues, oldValues) => {
        const [newPhoneInputResults, newBusinessDetail] = newValues;
        if (
            validation_errors.value?.phone &&
            newPhoneInputResults.isValid ||
            newBusinessDetail?.phone?.length === 0
        ) {
            validation_errors.value = { phone: null };
        }
    }
);
async function handleSubmit() {
    const result = await v$.value.$validate();
    const isPhoneValid = businessDetail?.phone?.length > 0? phoneInputResults.value.isValid :true;
    if(!isPhoneValid && businessDetail?.phone?.length > 0) {
        validation_errors.value = {
            ...JSON.parse(JSON.stringify({phone: 'Invalid Phone Number'}))
        }
    }
    if (result && isPhoneValid) {

    store.dispatch('settings/updateBusinessInformation', businessDetail).then( ({data}) => {
        store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
        validation_errors.value = {}
    }).catch(error => {
        if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
            let errors = error.response.data.errors;
            validation_errors.value = {
                ...JSON.parse(JSON.stringify(errors))
            }
        } else {
            console.error('Error:', error.message || 'Unknown error');
        }
        store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
    });}
}





</script>
