<template>
    <LoaderComponent></LoaderComponent>
    <div class="flex min-h-full ">
        <div class="relative hidden w-0 min-h-screen flex-1 lg:block">
            <img class="absolute inset-0 h-full  w-full object-cover" src="https://images.unsplash.com/photo-1496917756835-20cb06e75b4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=1908&q=80" alt="" />
        </div>
        <div class="flex flex-1  flex-col justify-center">
            <div class="mx-auto w-full p-8 lg:px-24 lg:py-6  2xl:px-44 2xl:py-10">


                <div class="sm:mx-auto sm:w-full sm:max-w-md">
                    <img class="mx-auto h-10 w-auto" :src="fixitizeLogo" alt="Your Company" />
                    <h2 class="mt-6 text-center text-2xl font-bold leading-9 tracking-tight text-gray-900">Forgot password</h2>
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
                                    <h3 class="text-sm font-medium text-green-800 leading-6">{{ successText }}</h3>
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
                        <form class="space-y-6" @submit.prevent="login">
                            <p class="text-medium text-red-600">{{ errorMsg }}</p>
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
                            <div></div>
                            <div>
                                <button type="submit" class="flex w-full justify-center rounded-md bg-indigo-600 px-3 py-1.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Send Reset Link</button>
                            </div>
                        </form>
                    </div>

                    <p class="mt-10 text-center text-sm text-gray-500">
                        Not a member?
                        {{ ' ' }}
                        <a href="https://app.fixitize.com/request-demo/" class="font-semibold leading-6 text-indigo-600 hover:text-indigo-500">
                            Request Demo
                        </a>
                    </p>
                </div>
            </div>
        </div>

    </div>
    <notification-component></notification-component>
</template>
<script setup>
import {useRouter} from "vue-router";
import store from "../../store/index.js";
import {XMarkIcon } from '@heroicons/vue/24/outline'
import { CheckCircleIcon, XCircleIcon } from '@heroicons/vue/24/solid'
const fixitizeLogo = new URL('../../assets/fixitize-logo-master.svg', import.meta.url).href;
import {reactive, ref,computed} from "vue";
import NotificationComponent from "../notifications/NotificationComponent.vue";
import {EnvelopeIcon} from "@heroicons/vue/24/solid/index.js";
import ValidatedInput from "../reuseable/form/inputs/ValidatedInput.vue";
import LoaderComponent from "../../layouts/LoaderComponent.vue";
import { useVuelidate } from '@vuelidate/core'
import { required,helpers,email  } from '@vuelidate/validators'
import {useReCaptcha} from "vue-recaptcha-v3";
const { executeRecaptcha, recaptchaLoaded } = useReCaptcha()
const v3Token = ref('');
const router = useRouter();
const showError = ref(false)
const showSuccess = ref(false)
const errorText = ref('')
const successText = ref('')
function initialState() {
    return {
        email: '',
        recaptchaToken:null
    }
}
const user =  reactive(initialState());

const rules = computed (() => ({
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
        v3Token.value = await executeRecaptcha('forgotPassword');
        user.recaptchaToken = v3Token;
      store.dispatch('auth/forgotPassword', user).then( response => {
          successText.value = 'Email has been sent successfully!';
          showSuccess.value = true;
          v$.value.$reset();
          Object.assign(user, initialState());
      }).catch( error => {
          v$.value.$reset();
          showError.value = true;
          showSuccess.value = false;
          if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
              let errors = error.response.data.errors;
              validation_errors.value = {
                  ...JSON.parse(JSON.stringify(errors))
              }
          } else {
              console.error('Error:', error.message || 'Unknown error');
              errorMsg.value = error.response?.data?.error;
          }
          errorText.value = 'Something went wrong';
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
</script>
