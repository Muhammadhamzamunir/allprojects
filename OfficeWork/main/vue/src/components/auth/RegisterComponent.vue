
<template>
        <LoaderComponent></LoaderComponent>

    <div class="flex min-h-full ">
        <div class="flex flex-1  flex-col justify-center">
            <div class="mx-auto w-full p-8 lg:px-24 lg:py-6  2xl:px-44 2xl:py-10">
                    <div class="mx-auto lg:mx-0 ">
                        <h2 class="text-4xl font-bold tracking-tight text-gray-900">Welcome</h2>
                        <p class="mt-2 text-lg leading-8 text-gray-600">Fixitize, Gadget Repair Shop Software.</p>
                        <form @submit.prevent="register" method="POST" class="mt-4">
                            <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
                                <div>
                                    <ValidatedInput type="text"
                                                    name="first_name"
                                                    label="First Name" :isRequired=true
                                                    v-model="model.first_name"  :client-validation-errors="v$.first_name.$errors"
                                                    :validation-errors="validation_errors?.first_name"/>
                                </div>
                                <div>
                                    <ValidatedInput type="text"
                                                    name="last_name"
                                                    label="Last Name"
                                                    v-model="model.last_name"
                                                    :validation-errors="validation_errors?.last_name"/>
                                </div>
                                <div class="sm:col-span-2">
                                    <ValidatedInput type="email"
                                                    name="email"
                                                    label="Login Email" :isRequired=true
                                                    placeholder=""
                                                    v-model="model.email" :client-validation-errors="v$.email.$errors"
                                                    :validation-errors="validation_errors?.email"
                                                    :icon="EnvelopeIcon" />
                                </div>

                                <div class="sm:col-span-2">
                                    <label class="block text-sm font-medium leading-6 text-gray-900">Phone </label>
                                    <MazPhoneNumberInput
                                        v-model="model.phone" size="sm" fetchCountry class="mt-2.5"
                                        show-code-on-list block
                                        :preferred-countries="['AU', 'FR', 'BE', 'DE', 'US', 'GB']"
                                        :ignored-countries="['AC']" @update="phoneInputResults = $event" />
                                    <template v-if="validation_errors?.phone">
                                        <p  class="mt-2 text-sm text-red-600">{{ validation_errors?.phone }}</p>
                                    </template>
                                </div>
                                <div class="sm:col-span-1">
                                    <div>
                                        <label for="name" class="block text-sm font-semibold leading-6 text-gray-900">Password <span class="text-red-600 text-[15px]">*</span></label>
                                        <div class="mt-2.5">
                                            <div class="relative mt-2 rounded-md shadow-sm">
                                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                                    <KeyIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                </div>
                                                <input
                                                    :type="showPassword ? 'text' : 'password'"
                                                    name="password"
                                                    v-model="model.password"
                                                    :class="[v$.password.$errors.length || validation_errors?.password ? 'text-red-900 ring-red-300 placeholder:text-red-300 focus:ring-red-500' : 'text-gray-900 ring-gray-300 placeholder:text-gray-400 focus:ring-indigo-600', 'block w-full rounded-md border-0 py-1.5', 'pl-10 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6']"
                                                />
                                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer" @click="togglePasswordVisibility">
                                                    <EyeIcon v-if="showPassword" class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                    <EyeSlashIcon v-else class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                </div>
                                            </div>
                                            <template v-if="v$.password.$errors.length || validation_errors?.password">
                                                <p v-for="error in validation_errors?.password" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                <p v-for="error in v$.password.$errors" :key="error" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                            </template>
                                        </div>
                                    </div>

                                </div>
                                <div class="sm:col-span-1">
                                    <div>
                                        <label for="name" class="block text-sm font-semibold leading-6 text-gray-900">Confirm Password <span class="text-red-600 text-[15px]">*</span></label>
                                        <div class="mt-2.5">
                                            <div class="relative mt-2 rounded-md shadow-sm">
                                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                                    <KeyIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                </div>
                                                <input
                                                    :type="showConfirmPassword ? 'text' : 'password'"
                                                    name="password_confirmation"
                                                    v-model="model.password_confirmation"
                                                    :class="[v$.password_confirmation.$errors.length || validation_errors?.password_confirmation ? 'text-red-900 ring-red-300 placeholder:text-red-300 focus:ring-red-500' : 'text-gray-900 ring-gray-300 placeholder:text-gray-400 focus:ring-indigo-600', 'block w-full rounded-md border-0 py-1.5', 'pl-10 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6']"
                                                />
                                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer" @click="toggleConfirmPasswordVisibility">
                                                    <EyeIcon v-if="showConfirmPassword" class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                    <EyeSlashIcon v-else class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                </div>
                                            </div>
                                            <template v-if="v$.password_confirmation.$errors.length || validation_errors?.password_confirmation">
                                                <p v-for="error in validation_errors?.password_confirmation" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                                <p v-for="error in v$.password_confirmation.$errors" :key="error" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                            </template>
                                        </div>
                                    </div>

                                </div>

                            </div>
                            <div class="mt-10 flex justify-end border-t border-gray-900/10 pt-8"></div>
                            <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
                                <div class="sm:col-span-2 ">
                                        <label for="company-website" class="block text-sm/6 font-medium text-gray-900">Store URL <span class="text-red-600 text-[15px]">*</span></label>
                                        <div class="mt-2.5">
                                            <div
                                                :class="[v$.domain.$errors.length > 0 ? 'text-red-900 ring-red-300 placeholder:text-red-300 focus:ring-red-500 focus-within:ring-red-500' : 'text-gray-900 focus-within:ring-indigo-600 ring-gray-300 placeholder:text-gray-400 focus:ring-indigo-600', 'flex rounded-md shadow-sm']"
                                                class="flex rounded-md w-full shadow-sm ring-1 ring-inset ring-gray-300 focus-within:ring-2 focus-within:ring-inset ">
                                                <input type="text"  v-model="model.domain" name="company-website" id="company-website" class="block flex-1 border-0 bg-transparent py-1.5  text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm/6" placeholder="www.example" />
                                                <span class="flex select-none items-center pr-3 text-gray-500 sm:text-sm">.fixitize.com</span>
                                            </div>
                                            <template v-if="validation_errors?.domain">
                                                <p  class="mt-2 text-sm text-red-600">{{ validation_errors?.domain }}</p>
                                            </template>
                                            <template v-if="v$.domain.$errors.length > 0">
                                                <p v-for="error in v$.domain.$errors" :key="error" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                            </template>
                                        </div>

                                </div>
                                <div class="sm:col-span-1">
                                    <ValidatedInput type="text" :isRequired=true
                                                    name="business_name"
                                                    label="Business Name"
                                                    v-model="model.business_name"
                                                    :client-validation-errors="v$.business_name.$errors"
                                                    :validation-errors="validation_errors?.business_name"/>
                                </div>
                                <div class="sm:col-span-1">
                                    <ValidatedInput type="text"
                                                    name="branch_name"
                                                    label="Location Name"
                                                    v-model="model.branch_name"
                                                    :validation-errors="validation_errors?.branch_name"/>
                                </div>
                                <div class="sm:col-span-2">
                                    <ValidatedInput type="email"
                                                    name="business_email"
                                                    label="Business Email"
                                                    placeholder=""
                                                    :isRequired=true
                                                    v-model="model.business_email"
                                                    :validation-errors="validation_errors?.business_email"
                                                    :client-validation-errors="v$.business_email.$errors"
                                                    :icon="EnvelopeIcon" />
                                </div>

                                <div class="sm:col-span-2">
                                    <label class="block text-sm font-medium leading-6 text-gray-900">Business Phone </label>
                                    <MazPhoneNumberInput
                                        v-model="model.business_phone" size="sm" fetchCountry class="mt-2.5"
                                        show-code-on-list block
                                        :preferred-countries="['AU', 'FR', 'BE', 'DE', 'US', 'GB']"
                                        :ignored-countries="['AC']" @update="businessPhoneInputResults = $event" />
                                    <template v-if="validation_errors?.business_phone">
                                        <p  class="mt-2 text-sm text-red-600">{{ validation_errors?.business_phone }}</p>
                                    </template>
                                </div>
                                <div class="sm:col-span-2">
                                    <ValidatedInput type="text"
                                                    name="address"
                                                    label="Address"
                                                    :isRequired=true
                                                    :client-validation-errors="v$.address.$errors"
                                                    v-model="model.address"
                                                    :validation-errors="validation_errors?.address"/>
                                </div>
                                <div class="sm:col-span-1">
                                    <div>
                                        <label for="country" class="block text-sm font-semibold leading-6 text-gray-900">Country</label>
                                        <select id="country" name="country" v-model="model.country" @change="getState($event.target.value)" class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                            <option v-for="(country, key) in Country.getAllCountries()" :key="key" :value="country.isoCode">{{  country.name }} {{  country.flag }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="sm:col-span-1">
                                    <div>
                                        <label for="state" class="block text-sm font-semibold leading-6 text-gray-900">State /
                                            Province</label>
                                        <select id="state" name="state" v-model="model.state" @change="getCity($event.target.value)" key="state" class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                            <option v-for="(state, key) in statesOfCountry" :key="key" :value="state.isoCode">{{  state.name }}</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="sm:col-span-1">
                                    <div>
                                        <label for="city" class="block text-sm font-semibold leading-6 text-gray-900">City</label>
                                        <select id="city" name="city" v-model="model.city" key="city" class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                            <option v-for="(city, key) in citiesOfState" :key="key" :value="city.name">{{  city.name }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="sm:col-span-1">
                                    <ValidatedInput type="text"
                                                    name="postcode"
                                                    label="ZIP / Postal Code"
                                                    v-model="model.postcode"
                                                    :validation-errors="validation_errors?.postcode"/>
                                </div>
                            </div>

                            <div v-if="showRecaptchaV2">
                                <VueRecaptcha @verify="onVerifyRecaptchaV2" sitekey="6LeyX24qAAAAAHiY6Ybr46AHj7L8Wxv_LFWMRJ_r" />
                            </div>

                            <div class=" flex pt-6">
                                <button type="submit" class=" flex-1 rounded-md bg-indigo-600 px-3.5 py-2.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Register</button>
                            </div>
                        </form>
                    </div>
                <p class="mt-10 text-center text-sm text-gray-500">
                    Already Registered?
                    {{ ' ' }}
                    <router-link :to="{name: 'Login'}" class="font-semibold leading-6 text-indigo-600 hover:text-indigo-500">Login</router-link>
                </p>
                </div>

           </div>

        <div class="relative hidden w-0 min-h-screen flex-1 lg:block">
            <img class="absolute inset-0 h-full  w-full object-cover" src="https://images.unsplash.com/photo-1496917756835-20cb06e75b4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=1908&q=80" alt="" />
        </div>
    </div>
    <notification-component></notification-component>
</template>
<script setup>
import VueRecaptcha from 'vue-recaptcha';
import { ref, watch, computed, reactive} from "vue";
import {EnvelopeIcon,} from "@heroicons/vue/24/solid";
import store from "../../store/index.js";
import NotificationComponent from "../notifications/NotificationComponent.vue";
import ValidatedInput from "../reuseable/form/inputs/ValidatedInput.vue";
import LoaderComponent from "../../layouts/LoaderComponent.vue";
import {email, helpers, required,minLength} from "@vuelidate/validators";
import {useVuelidate} from "@vuelidate/core";
import { Country, State, City }  from 'country-state-city';
import {EyeIcon, EyeSlashIcon, KeyIcon} from "@heroicons/vue/24/solid/index.js";
import MazPhoneNumberInput from 'maz-ui/components/MazPhoneNumberInput'
import { useReCaptcha } from 'vue-recaptcha-v3'
const { executeRecaptcha, recaptchaLoaded } = useReCaptcha()
const showRecaptchaV2 = ref(false);
const v3Token = ref('');
const v2Token = ref('');

function initialState() {
    return {
        first_name: null,
        last_name: null,
        email: null,
        phone: '',
        countryCode: '',
        password: null,
        password_confirmation: null,
        business_name: null,
        branch_name: null,
        business_email: null,
        business_phone: null,
        address: null,
        country: null,
        city: null,
        state: null,
        postcode: null,
        domain: null,
    };
}

const model =  reactive(initialState());
const rules = computed (() => (
    {
        first_name: { required: helpers.withMessage('First name is required', required) },
        email: {
            required: helpers.withMessage('Email is required', required),
            email: helpers.withMessage('Email must be valid', email)
        },
        business_email: {
            required: helpers.withMessage('Email is required', required),
            email: helpers.withMessage('Email must be valid', email)
        },
        business_name: { required: helpers.withMessage('Business name is required', required) },
        password: {
            required: helpers.withMessage('Password is required', required),
            minLength: helpers.withMessage('Password must be at least 8 characters long', minLength(8)),
            hasLowercase: helpers.withMessage('Password must include at least one lowercase letter', value => /[a-z]/.test(value)),
            hasUppercase: helpers.withMessage('Password must include at least one uppercase letter', value => /[A-Z]/.test(value)),
            hasNumber: helpers.withMessage('Password must include at least one number', value => /[0-9]/.test(value)),
            hasSpecialChar: helpers.withMessage('Password must include at least one special character', value => /[@$!%*?&]/.test(value)),
        },
        password_confirmation: {
            required: helpers.withMessage('Confirm password is required', required),
            sameAsPassword: helpers.withMessage('Passwords do not match', ()=> model.password === model.password_confirmation),
        },
        address: { required: helpers.withMessage('Address is required', required) },
        domain: { required: helpers.withMessage('Domain is required', required) },

    }
))

const v$ = useVuelidate(rules, model)
const validation_errors = ref({
    phone: null,
    business_phone: null
});
const phoneInputResults  =ref()
const businessPhoneInputResults = ref()
watch(
    [phoneInputResults, model],
    (newValues, oldValues) => {
        const [newPhoneInputResults, newModel] = newValues;
        if (
            (validation_errors.value?.phone &&
            newPhoneInputResults.isValid) ||
            newModel?.phone?.length === 0

        ) {
            validation_errors.value = {...validation_errors.value, phone: null };

        }
    }
);
watch(
    [businessPhoneInputResults, model],
    (newValues, oldValues) => {

        const [newBusinessPhoneInputResults, newModel] = newValues;
        if (
            (validation_errors.value?.business_phone &&
            newBusinessPhoneInputResults.isValid) ||
            newModel?.business_phone?.length === 0
        ) {
            validation_errors.value = {...validation_errors.value, business_phone: null };

        }
    }
);
async function register(){
    const result = await v$.value.$validate();
    const errors = {
        phone: null,
        business_phone: null
    };
    const isPhoneValid = model?.phone.length > 0 ? phoneInputResults.value.isValid: true;
    if(!isPhoneValid && model?.phone.length > 0) {
        errors.phone = 'Invalid phone number';
    }
    const isSecondaryPhoneValid = model?.business_phone.length > 0 ? businessPhoneInputResults.value.isValid: true;
    if(!isSecondaryPhoneValid && model?.business_phone.length > 0) {
        errors.business_phone = 'Invalid business phone number';
    }

    validation_errors.value = { ...validation_errors.value, ...errors };
    if(result && isPhoneValid && isSecondaryPhoneValid) {

        await recaptchaLoaded()
        v3Token.value = await executeRecaptcha('register');
        model.recaptchaToken = v3Token;

        store.dispatch('auth/register', model).then( ({data}) => {
            store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
           Object.assign(model, initialState());
            v$.value.$reset();
             validation_errors.value = {
                 phone: null,
                 business_phone: null
             };
        }).catch(error => {
            showRecaptchaV2.value = true;
            if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
                let errors = error.response.data.errors;
                console.log(errors);
                validation_errors.value = {
                    ...JSON.parse(JSON.stringify(errors))
                }
            } else {
                console.error('Error:', error || 'Unknown error');
            }
            store.dispatch('notification/showErrorNotification', { message: 'Registration Error' }, { root: true });
        })
    }
}

const onVerifyRecaptchaV2 = async (token) => {
    v2Token.value = token;

    // Send v2 token to the backend for verification
    try {
        const response = await fetch('/api/verify-recaptcha-v2', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ recaptchaTokenV2: v2Token.value }),
        });

        const result = await response.json();

        if (result.success) {
            // Handle successful verification and proceed with registration
            console.log('reCAPTCHA v2 verified, proceed with registration.');
        } else {
            // Handle failure case
            console.error('reCAPTCHA v2 verification failed:', result.error);
        }
    } catch (error) {
        console.error('Error verifying reCAPTCHA v2:', error);
    }
};


const statesOfCountry = ref([]);
const citiesOfState = ref([]);
const getState = (val) => {
    statesOfCountry.value = State.getStatesOfCountry(val)
}
const getCity = (stateIsoCode) => {
    citiesOfState.value = City.getCitiesOfState(model.country, stateIsoCode);
    if (!citiesOfState.value.some(city => city.name === model.city)) {
        model.city = '';
    }
};
const showPassword = ref(false);
const showConfirmPassword = ref(false)
const toggleConfirmPasswordVisibility = () => {
    showConfirmPassword.value = !showConfirmPassword.value;
};
const togglePasswordVisibility = () => {
    showPassword.value = !showPassword.value;
};

</script>
