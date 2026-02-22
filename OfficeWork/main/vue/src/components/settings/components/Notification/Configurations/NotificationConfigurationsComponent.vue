<template>
    <div class="py-4">
        <div class="grid grid-cols-1 gap-x-8 gap-y-10 border-b border-gray-300 pb-12 md:grid-cols-3">
            <div>
                <h2 class="text-base font-semibold leading-7 text-gray-900">Email Settings</h2>
                <p class="mt-1 text-sm leading-6 text-gray-600">Enter the email configuration details below.</p>
            </div>

            <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6 md:col-span-2">
                <div class="sm:col-span-3">
                    <ValidatedInput type="text" name="host" label="Host"
                                    v-model="emailSettingModal.host"
                                    :isRequired="true" :client-validation-errors="v$.host.$errors"
                                    :validation-errors="validation_errors?.host" />
                </div>
                <div class="sm:col-span-3">
                    <ValidatedInput type="text" name="port" label="Port"
                                    v-model="emailSettingModal.port"
                                    :isRequired="true" :client-validation-errors="v$.port.$errors"
                                    :validation-errors="validation_errors?.port" />
                </div>
                <div class="sm:col-span-3">
                    <ValidatedInput type="text" name="username" label="Username"
                                    v-model="emailSettingModal.username"
                                    :isRequired="true" :client-validation-errors="v$.username.$errors"
                                    :validation-errors="validation_errors?.username" />
                </div>
                <div class="sm:col-span-3">
                    <label for="password" class="block text-sm font-semibold leading-6 text-gray-900">
                        Password <span class="text-red-600 text-[15px]">*</span>
                    </label>
                    <div class="mt-2.5">
                        <div class="relative rounded-md shadow-sm">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <KeyIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                            </div>
                            <input
                                :type="showPassword ? 'text' : 'password'"
                                name="password"
                                v-model="emailSettingModal.password"
                                :class="[v$.password.$errors.length || validation_errors?.password
                                ? 'text-red-900 ring-red-300 placeholder:text-red-300 focus:ring-red-500'
                                : 'text-gray-900 ring-gray-300 placeholder:text-gray-400 focus:ring-indigo-600',
                                'block w-full rounded-md border-0 py-1.5 pl-10 pr-10 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6']"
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

                <div class="sm:col-span-3">
                    <label class="block text-sm font-medium text-gray-900">Encryption</label>
                    <select
                        v-model="emailSettingModal.encryption"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    >
                        <option value="ssl">SSL</option>
                        <option value="tls">TLS</option>
                    </select>
                    <p v-for="error in v$.encryption.$errors" :key="error.$uid" class="mt-2 text-sm text-red-600">
                        {{ error.$message }}
                    </p>
                    <p v-for="error in validation_errors.encryption" :key="error" class="mt-2 text-sm text-red-600">
                        {{ error }}
                    </p>
                </div>

            </div>
        </div>
        <div class="mt-6 flex items-center justify-end gap-x-6">
            <button
                type="button"
                @click="handleSubmit"
                class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
            >
                Save
            </button>
        </div>
    </div>
</template>

<script setup>
import ValidatedInput from "../../../../reuseable/form/inputs/ValidatedInput.vue";
import { EyeIcon, EyeSlashIcon, KeyIcon} from "@heroicons/vue/24/solid/index.js";
import {computed, onMounted, reactive, ref, watch} from "vue";
import { helpers, required } from "@vuelidate/validators";
import { useVuelidate } from "@vuelidate/core";
import store from "../../../../../store/index.js";
const emailSetting = computed(()=> store.state.printDocument.emailSetting);
const showPassword = ref(false);
function initialState() {
    return {
        id: null,
        host: '',
        port: '',
        username: '',
        password: '',
        encryption: 'ssl',
    };
}

const emailSettingModal = reactive(initialState());

const rules = computed(() => ({
    host: { required: helpers.withMessage('Host is required', required) },
    port: { required: helpers.withMessage('Port is required', required) },
    username: { required: helpers.withMessage('Username is required', required) },
    password: { required: helpers.withMessage('Password is required', required) },
    encryption: { required: helpers.withMessage('Encryption is required', required) },
}));

const v$ = useVuelidate(rules, emailSettingModal);
const validation_errors = ref({});

async function handleSubmit(){
    const result = await v$.value.$validate();
    if (result) {
        store.dispatch('printDocument/createOrUpdateEmailSetting', emailSettingModal)
            .then((res) => {
                store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });

            })
            .catch(error => {
                if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
                    validation_errors.value = error.response.data.errors;
                } else {
                    console.error('Error:', error.message || 'Unknown error');
                }
                store.dispatch('notification/showErrorNotification', { message: 'Error Processing' }, { root: true });
            });
    }
}
onMounted(()=>{
    getEmailSetting()
})
function getEmailSetting(){
    store.dispatch('printDocument/getEmailSetting').then((res)=>{
    }).catch(()=>{
        store.dispatch('notification/showErrorNotification', { message: 'Error getting Registery' }, { root: true });
    });

}
watch(emailSetting,(newVal)=>{
    if(newVal){
        Object.assign(emailSettingModal,newVal)
    }
})


function togglePasswordVisibility() {
    showPassword.value = !showPassword.value;
}
</script>

