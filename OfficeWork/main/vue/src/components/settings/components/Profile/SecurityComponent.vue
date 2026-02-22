
<template>
    <div><div class=""><main><div class="">
        <div class="grid mt-6 grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
            <div class="sm:col-span-1">
                <h2 class="text-base font-semibold leading-7 text-gray-900">Change password</h2>
                <p class="mt-1 text-sm leading-6 text-gray-4600">Update your account password securely.</p>
            </div>

            <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">
                <div class="col-span-full">
                    <div>
                        <label for="name" class="block text-sm font-semibold leading-6 text-gray-900">Current Password <span class="text-red-600 text-[15px]">*</span></label>
                        <div class="mt-2.5">
                            <div class="relative mt-2 rounded-md shadow-sm">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <KeyIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                </div>
                                <input
                                    :type="showCurrentPassword ? 'text' : 'password'"
                                    name="password_confirmation"
                                    v-model="userPassword.current_password"
                                    :class="[vPassword$.current_password.$errors.length || validation_errors?.current_password ? 'text-red-900 ring-red-300 placeholder:text-red-300 focus:ring-red-500' : 'text-gray-900 ring-gray-300 placeholder:text-gray-400 focus:ring-indigo-600', 'block w-full rounded-md border-0 py-1.5', 'pl-10 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6']"
                                />
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer" @click="toggleCurrentPasswordVisibility">
                                    <EyeIcon v-if="showCurrentPassword" class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                    <EyeSlashIcon v-else class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                </div>
                            </div>
                            <template v-if="vPassword$.current_password.$errors.length || validation_errors?.current_password">
                                <p v-for="error in validation_errors?.current_password" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                <p v-for="error in vPassword$.current_password.$errors" :key="error" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="col-span-3">
                    <div>
                        <label for="name" class="block text-sm font-semibold leading-6 text-gray-900">New Password <span class="text-red-600 text-[15px]">*</span></label>
                        <div class="mt-2.5">
                            <div class="relative mt-2 rounded-md shadow-sm">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <KeyIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                </div>
                                <input
                                    :type="showPassword ? 'text' : 'password'"
                                    name="password"
                                    v-model="userPassword.password"
                                    :class="[vPassword$.password.$errors.length || validation_errors?.password ? 'text-red-900 ring-red-300 placeholder:text-red-300 focus:ring-red-500' : 'text-gray-900 ring-gray-300 placeholder:text-gray-400 focus:ring-indigo-600', 'block w-full rounded-md border-0 py-1.5', 'pl-10 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6']"
                                />
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer" @click="togglePasswordVisibility">
                                    <EyeIcon v-if="showPassword" class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                    <EyeSlashIcon v-else class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                </div>
                            </div>
                            <template v-if="vPassword$.password.$errors.length || validation_errors?.password">
                                <p v-for="error in validation_errors?.password" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                <p v-for="error in vPassword$.password.$errors" :key="error" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="col-span-3">
                    <div>
                        <label for="name" class="block text-sm font-semibold leading-6 text-gray-900">Confirm New Password <span class="text-red-600 text-[15px]">*</span></label>
                        <div class="mt-2.5">
                            <div class="relative mt-2 rounded-md shadow-sm">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <KeyIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                </div>
                                <input
                                    :type="showConfirmPassword ? 'text' : 'password'"
                                    name="password_confirmation"
                                    v-model="userPassword.password_confirmation"
                                    :class="[vPassword$.password_confirmation.$errors.length || validation_errors?.password_confirmation ? 'text-red-900 ring-red-300 placeholder:text-red-300 focus:ring-red-500' : 'text-gray-900 ring-gray-300 placeholder:text-gray-400 focus:ring-indigo-600', 'block w-full rounded-md border-0 py-1.5', 'pl-10 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6']"
                                />
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer" @click="toggleConfirmPasswordVisibility">
                                    <EyeIcon v-if="showConfirmPassword" class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                    <EyeSlashIcon v-else class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                </div>
                            </div>
                            <template v-if="vPassword$.password_confirmation.$errors.length || validation_errors?.password_confirmation">
                                <p v-for="error in validation_errors?.password_confirmation" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                <p v-for="error in vPassword$.password_confirmation.$errors" :key="error" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="grid mt-6 grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
            <div>
                <h2 class="text-base font-semibold leading-7 text-gray-900">Change in-app pin code</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">Modify your in-app security pin code.</p>
            </div>
            <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">
                <div class="col-span-full">
                    <div>
                        <label for="name" class="block text-sm font-semibold leading-6 text-gray-900">Current Pin <span class="text-red-600 text-[15px]">*</span></label>
                        <div class="mt-2.5">
                            <div class="relative mt-2 rounded-md shadow-sm">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <KeyIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                </div>
                                <input
                                    :type="showCurrentPin ? 'text' : 'password'"
                                    name="password_confirmation"
                                    v-model="userPin.current_pin"
                                    :class="[vPin$.current_pin.$errors.length || validation_errors?.current_pin ? 'text-red-900 ring-red-300 placeholder:text-red-300 focus:ring-red-500' : 'text-gray-900 ring-gray-300 placeholder:text-gray-400 focus:ring-indigo-600', 'block w-full rounded-md border-0 py-1.5', 'pl-10 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6']"
                                />
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer" @click="toggleCurrentPinVisibility">
                                    <EyeIcon v-if="showCurrentPin" class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                    <EyeSlashIcon v-else class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                </div>
                            </div>
                            <template v-if="vPin$.current_pin.$errors.length || validation_errors?.current_pin">
                                <p v-for="error in validation_errors?.current_pin" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                <p v-for="error in vPin$.current_pin.$errors" :key="error" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="col-span-3">
                    <div>
                        <label for="name" class="block text-sm font-semibold leading-6 text-gray-900">New Pin <span class="text-red-600 text-[15px]">*</span></label>
                        <div class="mt-2.5">
                            <div class="relative mt-2 rounded-md shadow-sm">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <KeyIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                </div>
                                <input
                                    :type="showPin ? 'text' : 'password'"
                                    name="password_confirmation"
                                    v-model="userPin.pin"
                                    :class="[vPin$.pin.$errors.length || validation_errors?.pin ? 'text-red-900 ring-red-300 placeholder:text-red-300 focus:ring-red-500' : 'text-gray-900 ring-gray-300 placeholder:text-gray-400 focus:ring-indigo-600', 'block w-full rounded-md border-0 py-1.5', 'pl-10 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6']"
                                />
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer" @click="togglePinVisibility">
                                    <EyeIcon v-if="showPin" class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                    <EyeSlashIcon v-else class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                </div>
                            </div>
                            <template v-if="vPin$.pin.$errors.length || validation_errors?.pin">
                                <p v-for="error in validation_errors?.pin" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                <p v-for="error in vPin$.pin.$errors" :key="error" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="col-span-3">
                    <div>
                        <label for="name" class="block text-sm font-semibold leading-6 text-gray-900">Confirm New Pin <span class="text-red-600 text-[15px]">*</span></label>
                        <div class="mt-2.5">
                            <div class="relative mt-2 rounded-md shadow-sm">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <KeyIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                </div>
                                <input
                                    :type="showConfirmPin ? 'text' : 'password'"
                                    name="password_confirmation"
                                    v-model="userPin.pin_confirmation"
                                    :class="[vPin$.pin_confirmation.$errors.length || validation_errors?.pin_confirmation ? 'text-red-900 ring-red-300 placeholder:text-red-300 focus:ring-red-500' : 'text-gray-900 ring-gray-300 placeholder:text-gray-400 focus:ring-indigo-600', 'block w-full rounded-md border-0 py-1.5', 'pl-10 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6']"
                                />
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer" @click="toggleConfirmPinVisibility">
                                    <EyeIcon v-if="showConfirmPin" class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                    <EyeSlashIcon v-else class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                </div>
                            </div>
                            <template v-if="vPin$.pin_confirmation.$errors.length || validation_errors?.pin_confirmation">
                                <p v-for="error in validation_errors?.pin_confirmation" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                                <p v-for="error in vPin$.pin_confirmation.$errors" :key="error" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="grid mt-6 grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-900/10 pb-12 md:grid-cols-3">
            <div class="sm:col-span-1">
                <h2 class="text-base font-semibold leading-7 text-gray-900"> Quick Login with QR Code</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">Easily access your account by scanning your unique QR code! No need to remember a PIN or password – just scan and you’re in. Download your QR code now to enable faster, secure login.</p>
            </div>
            <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">
                <div class="col-span-full flex justify-start code">

                    <QRCodeVue3 v-if="model.email"
                                :value="encodedValue"
                                :width="150"
                                :height="150"
                                :qrOptions="{ typeNumber: 0, mode: 'Byte', errorCorrectionLevel: 'H' }"
                                :dotsOptions="{
                                                        type: 'square',
                                                        color: '#000000',
                                                      }"
                                :backgroundOptions="{ color: '#ffffff' }"
                                :key="model.email"
                                :qr-options="{
                                                      errorCorrectionLevel: 'H'
                                                    }"
                                :image-options="{ hideBackgroundDots: true, imageSize: 0.4, margin: 10 }"
                                :corners-square-options="{ type: 'square', color: '#000000' }"
                                :corners-dot-options="{
                                                  type: 'square',
                                                  color: '#000000'
                                                }"
                                :download="true"
                                myclass="flex"
                                :downloadOptions="{ name: 'Fixitize_user_QR', extension: 'png' }"
                                downloadButton="ml-4 rounded-md align-items-center mt-5 rounded-md bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-200"
                    />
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
import {email, helpers, minLength, required} from "@vuelidate/validators";
import {useVuelidate} from "@vuelidate/core";
import { EyeIcon, EyeSlashIcon, KeyIcon} from "@heroicons/vue/24/solid/index.js";
import QRCodeVue3 from 'qrcode-vue3';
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
        { name: 'Profile', to: { name: 'Profile' }, current: false },
        { name: 'Security', to: { name:  'ProfileSecurity'}, current: true },
    ]);
    Object.assign(model, { ...user.value, role: user.value?.role?.name });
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


    if (result && passwordValidationResult && pinValidationResult) {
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
