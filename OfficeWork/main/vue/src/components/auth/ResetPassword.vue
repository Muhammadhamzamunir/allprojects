<template>
    <LoaderComponent></LoaderComponent>
    <div class="flex min-h-full " v-if="isValidLink">
        <div class="relative hidden w-0 min-h-screen flex-1 lg:block">
            <img class="absolute inset-0 h-full  w-full object-cover" src="https://images.unsplash.com/photo-1496917756835-20cb06e75b4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=1908&q=80" alt="" />
        </div>
        <div class="flex flex-1  flex-col justify-center">
            <div class="mx-auto w-full p-8 lg:px-24 lg:py-6  2xl:px-44 2xl:py-10">


                <div class="sm:mx-auto sm:w-full sm:max-w-md">
                    <img class="mx-auto h-10 w-auto" :src="fixitizeLogo" alt="Your Company" />
                    <h2 class="mt-6 text-center text-2xl font-bold leading-9 tracking-tight text-gray-900">Reset password</h2>
                </div>

                <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-[480px]">
                    <div class="bg-white px-6 py-6  sm:rounded-lg sm:px-12">
                        <div class="mb-4 rounded-md bg-red-50 p-4 " v-if="showError" id="error-msg">
                          <div class="flex items-start">
                                <div class="shrink-0">
                                    <XCircleIcon class="h-5 w-5 text-red-400" aria-hidden="true" />
                                </div>
                                <div class="ml-3">
                                    <h3 id="error-msg-text" class="text-sm font-medium text-red-800 leading-6">{{ errorText }}</h3>
                                </div>
                                <div class="ml-auto pl-3">
                                    <div class="-mx-1.5 -my-1.5">
                                        <button @click="showError = false" type="button" class="inline-flex rounded-md bg-red-50 p-1.5 text-red-500 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-offset-2 focus:ring-offset-red-50">
                                            <span class="sr-only">Dismiss</span>
                                            <XMarkIcon class="h-5 w-5" aria-hidden="true" />
                                        </button>
                                    </div>
                                </div>
                          </div>
                        </div>
                        <div v-if="showSuccess" class="rounded-md bg-green-50 p-4 " id="success-msg">
                            <div class="flex items-start">
                                <div class="shrink-0">
                                    <CheckCircleIcon class="h-5 w-5 text-green-400" aria-hidden="true" />
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-green-800 leading-6">{{ successText }}  <a :href="loginUrl" class="underline">Login Now</a></h3>
                                </div>
                                <div class="ml-auto pl-3">
                                    <div class="-mx-1.5 -my-1.5">
                                        <button @click="showSuccess = false" type="button" class="inline-flex rounded-md bg-green-50 p-1.5 text-green-500 hover:bg-green-100 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2 focus:ring-offset-green-50">
                                            <span class="sr-only">Dismiss</span>
                                            <XMarkIcon class="h-5 w-5" aria-hidden="true" />
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <form class="space-y-6" @submit.prevent="submit">
                            <div>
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
                                                v-model="user.password"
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
                            <div>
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
                                                v-model="user.password_confirmation"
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


                            <div>
                                <button type="submit" class="flex w-full justify-center rounded-md bg-indigo-600 px-3 py-1.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Reset Password</button>
                            </div>
                        </form>
                    </div>

                    <p class="mt-10 text-center text-sm text-gray-500">
                        Sign in to your account
                        {{ ' ' }}
                        <a :href="loginUrl" class="font-semibold leading-6 text-indigo-600 hover:text-indigo-500">
                            Login
                        </a>

                    </p>
                </div>
            </div>
        </div>

    </div>
    <notification-component></notification-component>
</template>
<script setup>
import {useRoute, useRouter} from "vue-router";
import store from "../../store/index.js";
import {reactive, ref, computed, watch, onMounted} from "vue";
import NotificationComponent from "../notifications/NotificationComponent.vue";
import { EyeIcon, EyeSlashIcon, KeyIcon} from "@heroicons/vue/24/solid/index.js";
import LoaderComponent from "../../layouts/LoaderComponent.vue";
import { useVuelidate } from '@vuelidate/core'
import { minLength, required,helpers  } from '@vuelidate/validators'
import {XMarkIcon } from '@heroicons/vue/24/outline'
import { CheckCircleIcon, XCircleIcon } from '@heroicons/vue/24/solid'
const fixitizeLogo = new URL('../../assets/fixitize-logo-master.svg', import.meta.url).href;
const showError = ref(false)
const showSuccess = ref(false)
const errorText = ref('')
const successText = ref('')
const router = useRouter();
const route = useRoute();
const loginUrl = computed(() => {
    return window.location.origin + '/login';
});
const isValidLink = ref(false);
function initialState() {
    return {
        email: '',
        token: '',
        password: '',
        password_confirmation:'',
    }
}
const user =  reactive(initialState());

const rules = computed (() => ({
        password: {
            required: helpers.withMessage('Password is required', required),
            minLength: helpers.withMessage('Password must be at least 8 characters long', minLength(8)),
            hasLowercase: helpers.withMessage('Password must include at least one lowercase letter', value => /[a-z]/.test(value)),
            hasUppercase: helpers.withMessage('Password must include at least one uppercase letter', value => /[A-Z]/.test(value)),
            hasNumber: helpers.withMessage('Password must include at least one number', value => /[0-9]/.test(value)),
            hasSpecialChar: helpers.withMessage('Password must include at least one special character', value => /[@$!%*?&]/.test(value)),
        },
        password_confirmation: {
            sameAsPassword: helpers.withMessage('Passwords do not match', () => user.password === user.password_confirmation),
        }
    })
);
const v$ = useVuelidate(rules, user)
const validation_errors = ref({});
const errorMsg = ref('');

watch(() => route.query, (newParams) => {
    user.email = newParams.email;
    user.token = newParams.token;
    if (!user.email || !user.token) {
        router.push({ name: 'ExpiredLink' });
        return;
    }
}, { immediate: true });
onMounted(() => {
    store.dispatch('auth/validateResetPasswordLink', { email: user.email, token: user.token}).then(response => {
        if (!response.data.valid) {
            router.push({ name: 'ExpiredLink' });
        }
        isValidLink.value = true;
    }).catch(error => {
        console.error('Error validating reset password link:', error);
        router.push({ name: 'ExpiredLink' });
        isValidLink.value = false;
    });
})

async function submit(){
    const result = await v$.value.$validate();
    if (result) {
        store.dispatch('auth/resetPassword', user).then( response => {
            successText.value = 'Password reset Successfully! ';
            showSuccess.value = true;
            v$.value.$reset();
            Object.assign(user, initialState());
        }).catch( error => {
            v$.value.$reset();
             showError.value = true;
             showSuccess.value = false;
            errorText.value = error.response?.data?.error ?? 'Something went wrong';
            if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
                let errors = error.response.data.errors;
                validation_errors.value = {
                    ...JSON.parse(JSON.stringify(errors))
                }
            } else {
                console.error('Error:', error.message || 'Unknown error');
                errorMsg.value = error.response?.data?.error;
            }
           
        })
    }

}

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
</script>
