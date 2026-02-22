<template>
    <LoaderComponent></LoaderComponent>
    <div class="flex min-h-full ">
        <div class="flex flex-1  flex-col justify-center">
            <div class="mx-auto w-full p-8 lg:px-24 lg:py-6  2xl:px-44 2xl:py-10">


        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <img class="mx-auto h-10 w-auto" :src="fixitizeLogo" alt="Your Company" />
            <h2 class="mt-6 text-center text-2xl font-bold leading-9 tracking-tight text-gray-900">Sign in to your business</h2>
            <h3 class="mt-6 text-center text-1xl font-bold leading-9 tracking-tight text-gray-900">{{ businessName }}</h3>
            <p class="mt-2 text-sm/6 text-gray-500 text-center">
                <a href="https://app.fixitize.com" class="font-semibold text-indigo-600 hover:text-indigo-500">Not your business?</a>
            </p>
        </div>

        <div class="mt-4 sm:mx-auto sm:w-full sm:max-w-[480px]">
            <div class="bg-white px-6 py-6  sm:rounded-lg sm:px-12">
                <form class="space-y-6" @submit.prevent="login">
                    <div v-if="errorMsg !== ''" class="rounded-md bg-red-50 p-4">
                        <div class="flex">
                            <div class="shrink-0">
                                <XCircleIcon class="h-5 w-5 text-red-400" aria-hidden="true" />
                            </div>
                            <div class="ml-3">
                                <h3 id="error-msg-text" class="text-sm font-medium text-red-800">{{ errorMsg }}</h3>
                            </div>
                            <div class="ml-auto pl-3">
                                <div class="-mx-1.5 -my-1.5">
                                    <button @click="errorMsg = ''" type="button" class="inline-flex rounded-md bg-red-50 p-1.5 text-red-500 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-offset-2 focus:ring-offset-red-50">
                                        <span class="sr-only">Dismiss</span>
                                        <XMarkIcon class="h-5 w-5" aria-hidden="true" />
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <ValidatedInput type="email"
                                        name="email"
                                        label="Email"
                                        placeholder=""
                                        v-model="user.email"
                                        :validation-errors="validation_errors?.email"
                                        :client-validation-errors="v$.email.$errors"
                                        :isRequired="true"
                                        :icon="EnvelopeIcon" />
                    </div>

                    <div>
                        <div>
                            <label for="name" class="block text-sm font-medium leading-6 text-gray-900">Password <span class="text-red-600 text-[15px]">*</span></label>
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

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember-me" name="remember-me" type="checkbox" v-model="user.remember_me" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                            <label for="remember-me" class="ml-3 block text-sm leading-6 text-gray-900">Remember me</label>
                        </div>

                        <div class="text-sm leading-6">
                            <router-link :to="{name:'ForgotPassword'}" href="#" class="font-semibold text-indigo-600 hover:text-indigo-500">Forgot password?</router-link>
                        </div>
                    </div>

                    <div>
                        <button type="submit" class="flex w-full justify-center rounded-md bg-indigo-600 px-3 py-1.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Sign in</button>
                    </div>
                </form>
            </div>

            <p class="mt-10 text-center text-sm text-gray-500">
                Not a member?
                {{ ' ' }}
                <a href="https://app.fixitize.com/request-demo" class="font-semibold leading-6 text-indigo-600 hover:text-indigo-500">
                    Request Demo
                </a>

            </p>
        </div>
    </div>
        </div>
        <div class="relative hidden w-0 min-h-screen flex-1 lg:block">
            <img class="absolute inset-0 h-full  w-full object-cover" src="https://images.unsplash.com/photo-1496917756835-20cb06e75b4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=1908&q=80" alt="" />
        </div>
    </div>
    <notification-component></notification-component>
</template>
<script setup>
    import {XMarkIcon} from "@heroicons/vue/24/outline/index.js";

    const fixitizeLogo = new URL('../../assets/fixitize-logo-master.svg', import.meta.url).href;
    import {useRouter} from "vue-router";
    import store from "../../store/index.js";
    import {reactive, ref, computed, onMounted} from "vue";
    import NotificationComponent from "../notifications/NotificationComponent.vue";
    import {EnvelopeIcon, EyeIcon, EyeSlashIcon, KeyIcon, XCircleIcon} from "@heroicons/vue/24/solid/index.js";
    import ValidatedInput from "../reuseable/form/inputs/ValidatedInput.vue";
    import LoaderComponent from "../../layouts/LoaderComponent.vue";
    import { useVuelidate } from '@vuelidate/core'
    import { required,helpers,email  } from '@vuelidate/validators'
    import {useReCaptcha} from "vue-recaptcha-v3";
    const { executeRecaptcha, recaptchaLoaded } = useReCaptcha()
    const router = useRouter();
    const v3Token = ref('');
    const businessName = ref('');
    onMounted( () => getBusiness());
    function getBusiness(){
        store.dispatch('auth/business').then( response => {
            businessName.value = response.data.business_name;
        }).catch( error => {
            store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
        });
    }
    function initialState() {
        return {
            email: '',
            password: '',
            remember_me: false,
            recaptchaToken:null,
            time_zone: Intl.DateTimeFormat().resolvedOptions().timeZone
        }
    }
    const user =  reactive(initialState());
    const rules = computed (() => ({
        password: {required: helpers.withMessage('Password is required', required)},
            email: {
                required: helpers.withMessage('Email is required', required),
                email: helpers.withMessage('Email must be valid', email)
            },
        })
    );
    const v$ = useVuelidate(rules, user)
    const validation_errors = ref({});
    const errorMsg = ref('');
    async function login(){
        const result = await v$.value.$validate();
        if (result) {
            await recaptchaLoaded()
            v3Token.value = await executeRecaptcha('login');
            user.recaptchaToken = v3Token;
            store.dispatch('auth/login', user).then( ({data}) => {
                v$.value.$reset();
                const redirectUrl = router.currentRoute.value.query.redirect || '/dashboard';  // Fallback to /dashboard
                router.push(redirectUrl);
            }).catch(error => {
                validation_errors.value = {};
                errorMsg.value = '';
                v$.value.$reset();
                if (error.response && error.response.data && error.response.data.errors) {
                    let errors = error.response.data.errors;
                    if(error.response.status === 422){
                        validation_errors.value = {
                            ...JSON.parse(JSON.stringify(errors))
                        }
                    }
                }else if(error.response && [402, 429].includes(error.response.status)){
                    errorMsg.value = error.response.data.message;
                    // store.dispatch('notification/showErrorNotification', { message: errorMsg.value }, { root: true });
                } else {
                    console.error('Error:', error.message || 'Unknown error');
                    errorMsg.value = error.response?.data?.error;
                    // store.dispatch('notification/showErrorNotification', { message: errorMsg.value }, { root: true });
                }
            });
        }

    }

    const showPassword = ref(false);
    const togglePasswordVisibility = () => {
        showPassword.value = !showPassword.value;
    };
</script>
