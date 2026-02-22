
<template>
    <div><div class=""><main><div class="">
                    <div class="grid grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3 ">
                        <div>
                            <h2 class="text-base font-semibold leading-7 text-gray-900">Personal Information</h2>
                            <p class="mt-1 text-sm leading-6 text-gray-600">Manage your personal details and contact information.</p>
                        </div>


                            <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">
                                <div class="col-span-full flex items-center gap-x-8">
                                    <img  :src="model.image?.content ?? placeholderBusinessLogo" alt="Image" class="h-24 w-24 flex-none rounded-lg ring-1 p-1 shadow ring-gray-50  object-contain"
                                          :class="[model.image?.content?'p-0 object-cover':'']"
                                    />
                                    <div class="">
                                        <button @click="handleChangeLogoClick" type="button" class="rounded-md bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-200">{{ model.image ? 'Change Image' : 'Add Image' }}</button>
                                        <p v-if="model.image?.content" class="mt-2 text-xs leading-5 text-gray-500 flex flex-wrap max-w-64">
                                            <span @click="removeBusinessImage " class="ml-2 cursor-pointer text-sm font-medium leading-6 text-indigo-600 hover:text-indigo-500"> Remove</span>
                                        </p>
                                        <p v-else class="mt-2 text-xs leading-5 text-gray-500">JPG, GIF, PNG or WebP. Max 1MB.</p>
                                        <template v-if="businessImageError.length > 0">
                                            <p v-for="error in businessImageError" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                        </template>
                                        <input type="file" ref="businessLogo" class="hidden" @change="handleFileChange" accept="image/png, image/jpeg, image/gif, image/webp"/>
                                    </div>
                                </div>

                                <div class="sm:col-span-3">
                                    <ValidatedInput type="text"
                                                    name="first_name"
                                                    label="First Name" :isRequired=true
                                                    v-model="model.first_name"  :client-validation-errors="v$.first_name.$errors"
                                                    :validation-errors="validation_errors?.first_name"/>
                                </div>

                                <div class="sm:col-span-3">
                                    <ValidatedInput type="text"
                                                    name="last_name"
                                                    label="Last Name"
                                                    v-model="model.last_name"
                                                    :validation-errors="validation_errors?.last_name"/>
                                </div>

                                <div class="col-span-full">
                                    <ValidatedInput type="email"
                                                    name="email"
                                                    label="Email" :isRequired=true
                                                    placeholder=""
                                                    v-model="model.email" :client-validation-errors="v$.email.$errors"
                                                    :validation-errors="validation_errors?.email"
                                                    :icon="EnvelopeIcon" />
                                </div>
                                <div class="col-span-full">
                                    <label class="block text-sm font-medium leading-6 text-gray-900">Phone </label>
                                    <MazPhoneNumberInput
                                        v-model="model.phone" size="sm" fetch-country="true" class="mt-2.5" 
                                        show-code-on-list block
                                        :preferred-countries="['AU', 'FR', 'BE', 'DE', 'US', 'GB']"
                                        :ignored-countries="['AC']" @update="phoneInputResults = $event" />
                                    <template v-if="validation_errors?.phone">
                                        <p v-for="error in validation_errors?.phone" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                    </template>
                                </div>
                                <div class="col-span-3">
                                    <label for="Joining Date" class="block text-sm font-medium leading-6 text-gray-900 mb-2">Joining Date</label>
                                    <VueDatePicker time-picker-inline  v-model="model.joining_date" :format="format" disabled  placeholder="" ></VueDatePicker>
                                </div>
                                <div class="col-span-3">
                                    <label for="role" class="block text-sm font-medium leading-6 text-gray-900">Role</label>
                                    <input id="role" disabled  :value="(model.role.name)" name="role" class="mt-2.5 block w-full bg-gray-100 rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6"/>
                                </div>
                            </div>


                    </div>

                    <div class=" mt-6 grid grid-cols-1 gap-x-6 gap-y-8 sm:max-w-full sm:grid-cols-6 ">
                        <div class="col-start-6 col-end-7 flex justify-end">
                            <button @click="saveProfile" type="submit" class="rounded-md  bg-indigo-500 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Save</button>
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>
</template>

<script setup>
import {computed, inject, onMounted, reactive, ref, watch} from 'vue'


const fixitizeLogo = new URL('../../assets/fixitize-logo-master.svg', import.meta.url).href;
const placeholderBusinessLogo = new URL('../../../../assets/businessLogo.jpg', import.meta.url).href;
import store from "../../../../store/index.js";
import ValidatedInput from "../../../reuseable/form/inputs/ValidatedInput.vue";
import {email, helpers, minLength, required} from "@vuelidate/validators";
import {useVuelidate} from "@vuelidate/core";
import {EnvelopeIcon} from "@heroicons/vue/24/solid/index.js";
import VueDatePicker from "@vuepic/vue-datepicker";
import MazPhoneNumberInput from "maz-ui/components/MazPhoneNumberInput";
const user = computed(() => store.state.user.data)
const roles = computed(() => store.state.app.roles.filter(role => role.guard_name === 'web'));
function initialState() {
    return {first_name: '', last_name: '', email: '', phone: '', role: '', joining_date: '' , id:null , image:null}
}

const model = reactive({
    ...initialState()
})
watch(user, (newVal, oldVal) => {
    Object.assign(model, { ...newVal, role: newVal?.role?.name });
    setTimeout(() => {
        model.phone = newVal?.phone ?? ''
    }, 300)
})
const rules = computed (() => (
    {
        first_name: { required: helpers.withMessage('First name is required', required) },
        email: {
            required: helpers.withMessage('Email is required', required),
            email: helpers.withMessage('Email must be valid', email)
        },

    }
))

const v$ = useVuelidate(rules, model)
const validation_errors = ref({});
const date = ref(new Date());
const phoneInputResults = ref()
const format = (date) => {
    const day = date.getDate();
    const month = date.getMonth() + 1;
    const year = date.getFullYear();
    model.joining_date = `${year}-${month}-${day}`
    return `${day}/${month}/${year}`;
}
const setBreadcrumbs = inject('setBreadcrumbs');
onMounted(() => {
    setBreadcrumbs([
        { name: 'Settings', to: { name: 'Settings' }, current: false },
        { name: 'Profile', to: { name: 'Profile' }, current: true },
    ]);
    getProfileData()
});
watch(
    [phoneInputResults, model],
    (newValues, oldValues) => {
        const [newPhoneInputResults, newUserData] = newValues;
        if (
            validation_errors.value?.phone &&
            newPhoneInputResults.isValid ||
            newUserData?.phone?.length === 0
        ) {
            validation_errors.value = { phone: null };
        }
    }
);
const encodedValue = computed(() => {
    if (typeof window !== 'undefined' && model.email && model.id) {
        return window.btoa(JSON.stringify({ email: model.email, id: model.id }));
    }
    return '';
});

function getProfileData() {
   store.commit('app/SetIsLoading', true, { root: true })
   setTimeout(() => {
        store.dispatch('Profile/getProfile').then((res) => {
        Object.assign(model, { ...res?.data?.data  });
    }).catch(error => {
        console.error('Error:', error.message || 'Unknown error');
        store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
    });
     store.commit('app/SetIsLoading', false, { root: true })
   }, 500)
}
// password
function passwordInitialState() {
    return {
        type:'password',
        password: null,
        password_confirmation:null,
        current_password:null
    }
}

const rulesForPassword = computed (() => ({
        password: {
            required: helpers.withMessage('Password is required', required),
            minLength: helpers.withMessage('Password must be at least 8 characters long', minLength(8)),
            hasLowercase: helpers.withMessage('Password must include at least one lowercase letter', value => /[a-z]/.test(value)),
            hasUppercase: helpers.withMessage('Password must include at least one uppercase letter', value => /[A-Z]/.test(value)),
            hasNumber: helpers.withMessage('Password must include at least one number', value => /[0-9]/.test(value)),
            hasSpecialChar: helpers.withMessage('Password must include at least one special character', value => /[@$!%*?&]/.test(value)),            minLength: helpers.withMessage('Password must be at least 8 characters long', minLength(8))
        },
        current_password: {
            required: helpers.withMessage('Current Password is required', required),
            minLength: helpers.withMessage('Password must be at least 8 characters long', minLength(8))
        },
        password_confirmation: {

            sameAsPassword: helpers.withMessage('Passwords do not match', ()=> userPassword.password=== userPassword.password_confirmation? true: false),
        },

    })
);
const userPassword =  reactive(passwordInitialState());
const vPassword$ = useVuelidate(rulesForPassword, userPassword)

const showPassword = ref(false);
const togglePasswordVisibility = () => {
    showPassword.value = !showPassword.value;
};
const showConfirmPassword = ref(false);
const toggleConfirmPasswordVisibility = () => {
    showConfirmPassword.value = !showConfirmPassword.value;
};
const showCurrentPassword = ref(false);
const toggleCurrentPasswordVisibility = () => {
    showCurrentPassword.value = !showCurrentPassword.value;
};
const businessLogo = ref(null);
function handleChangeLogoClick() {
    businessLogo.value.click();
}
function removeBusinessImage (){
    model.image = null;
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

        model.image = {
            name: new Date().getTime(),
            type: file.type,
            size: formattedSize,
            content: reader.result
        }
    }

    reader.readAsDataURL(file);
}


//Pin
function PinInitialState() {
    return {
        type:'pin',
        pin: null,
        pin_confirmation:null,
        current_pin:null
    }
}

const rulesForPIn = computed (() => ({
    pin: {
            required: helpers.withMessage('Pin is required', required),
            minLength: helpers.withMessage('Pin must be at least 4 characters long', minLength(4))
        },
    current_pin: {
            required: helpers.withMessage('Current Pin is required', required),
            minLength: helpers.withMessage('Pin must be at least 4 characters long', minLength(4))
        },
      pin_confirmation: {

            sameAsPassword: helpers.withMessage('Pin do not match', ()=> userPin.pin=== userPin.pin_confirmation? true: false),
        },

    })
);
const userPin =  reactive(PinInitialState());
const vPin$ = useVuelidate(rulesForPIn, userPin)

const showPin = ref(false);
const togglePinVisibility = () => {
    showPin.value = !showPin.value;
};
const showConfirmPin = ref(false);
const toggleConfirmPinVisibility = () => {
    showConfirmPin.value = !showConfirmPin.value;
};
const showCurrentPin = ref(false);
const toggleCurrentPinVisibility = () => {
    showCurrentPin.value = !showCurrentPin.value;
};





async function saveProfile(){
    let passwordValidationResult = true;
    let pinValidationResult = true
    const result = await v$.value.$validate();
    const isPhoneValid = model?.phone.length > 0 ? phoneInputResults.value.isValid: true;
    if(!isPhoneValid && model?.phone.length > 0) {
        validation_errors.value = {
            ...JSON.parse(JSON.stringify({phone: 'Invalid Phone Number'}))
        }
    }
    if(userPin.pin_confirmation || userPin.pin || userPin.current_pin){
         pinValidationResult = await vPin$.value.$validate();
        if (pinValidationResult) {
            Object.assign(model, {...model,userPin})
        }
    }
    if(userPassword.password || userPassword.current_password || userPassword.password_confirmation) {
        passwordValidationResult = await vPassword$.value.$validate();
        if (passwordValidationResult) {
            Object.assign(model, {...model, userPassword})
        }
    }


        if (result && isPhoneValid && passwordValidationResult && pinValidationResult) {
            store.dispatch('Profile/updatePasswordOrPinOrUser', model).then((res) => {
                store.dispatch('notification/showSuccessNotification', {message: 'Saved Successfully'}, {root: true});
                Object.assign(userPassword, passwordInitialState())
                Object.assign(userPin, PinInitialState())
                Object.assign(model, { ...user?.value, role: user?.value?.role[0]?.name });
                if ('userPassword' in model) {
                    delete model.userPassword;
                }
                if ('userPin' in model) {
                    delete model.userPin;
                }
                vPassword$.value.$reset();
                vPin$.value.$reset();
                v$.value.$reset();
                store.dispatch('updateUser', res.data.data)
                store.dispatch('users/updateLoggedInUserInUsers', res.data.data)
                validation_errors.value = {}
            }).catch(error => {
                store.dispatch('notification/showErrorNotification', {message: 'Error Processing'}, {root: true});
                // Object.assign(model, { ...user?.value, role: user?.value?.roles[0]?.name });
                if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
                    let errors = error.response.data.errors;
                    validation_errors.value = {
                        ...JSON.parse(JSON.stringify(errors))
                    }

                } else {
                    console.error('Error:', error.message || 'Unknown error');
                }

            });
        } else {
            return
        }



}
</script>
<style>
.code > div:first-child {
    display: flex;

}
</style>
