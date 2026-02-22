
<template>
        <LoaderComponent></LoaderComponent>
    <div class="flex min-h-full ">
        <div class="flex flex-1  flex-col justify-center">
            <div class="mx-auto w-full p-8 lg:px-24 lg:py-6  2xl:px-44 2xl:py-10">
                    <h2 class="text-4xl font-bold tracking-tight text-gray-900">Welcome</h2>
                    <p class="mt-2 text-lg leading-8 text-gray-600">Fixitize, Gadget Repair Shop Software.</p>
                    <div class="mt-8 flex flex-col gap-16 sm:gap-y-20 lg:flex-row">
                        <form @submit.prevent="demo" method="POST" class="lg:flex-auto">
                            <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
                                <div>
                                    <ValidatedInput type="text"
                                                    name="first_name"
                                                    label="First Name"
                                                    v-model="model.first_name"
                                                    :validation-errors="validation_errors?.first_name"/>
                                </div>
                                <div>
                                    <ValidatedInput type="text"
                                                    name="last_name"
                                                    label="Last name"
                                                    v-model="model.last_name"
                                                    :validation-errors="validation_errors?.last_name"/>
                                </div>
                                <div class="sm:col-span-2">
                                    <ValidatedInput type="email"
                                                    name="email"
                                                    label="Email"
                                                    placeholder="abc@example.com"
                                                    v-model="model.email"
                                                    :validation-errors="validation_errors?.email"
                                                    :icon="EnvelopeIcon" />
                                </div>
                                <div class="sm:col-span-2">
                                    <fieldset>
                                        <legend class="block text-sm font-semibold leading-6 text-gray-900">What Items do you Repair?</legend>
                                        <div class="flex mt-4 flex-wrap gap-x-4">
                                            <div class="flex h-6 items-center">
                                                <input id="phone" aria-describedby="comments-description" name="items" type="checkbox" value="phone" v-model="model.items" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                                <label for="phone" class="font-medium text-gray-900 ml-2 text-sm">Phone</label>
                                            </div>
                                            <div class="flex h-6 items-center">
                                                <input id="computer" aria-describedby="comments-description" name="items" type="checkbox" value="computer" v-model="model.items" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                                <label for="computer" class="font-medium text-gray-900 ml-3 text-sm">Computer</label>
                                            </div>
                                            <div class="flex h-6 items-center">
                                                <input id="tablets" aria-describedby="comments-description" name="items" type="checkbox" value="tablets" v-model="model.items" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                                <label for="tablets" class="font-medium text-gray-900 ml-3 text-sm">Tablets</label>
                                            </div>
                                            <div class="flex h-6 items-center">
                                                <input id="cameras" aria-describedby="comments-description" name="items" type="checkbox" value="cameras" v-model="model.items" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                                <label for="cameras" class="font-medium text-gray-900 ml-3 text-sm">Cameras</label>
                                            </div>
                                            <div class="flex h-6 items-center">
                                                <input id="jewelry" aria-describedby="comments-description" name="items" type="checkbox" value="jewelry" v-model="model.items" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                                <label for="jewelry" class="font-medium text-gray-900 ml-3 text-sm">Jewelry</label>
                                            </div>
                                            <div class="flex h-6 items-center">
                                                <input id="watches" aria-describedby="comments-description" name="items" type="checkbox" value="watches" v-model="model.items" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                                <label for="watches" class="font-medium text-gray-900 ml-3 text-sm">Watches</label>
                                            </div>
                                            <div class="flex h-6 items-center">
                                                <input id="consoles" aria-describedby="comments-description" name="items" type="checkbox" value="consoles" v-model="model.items" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                                <label for="consoles" class="font-medium text-gray-900 ml-3 text-sm">Consoles</label>
                                            </div>
                                            <div class="flex h-6 items-center">
                                                <input id="other" aria-describedby="comments-description" name="items" type="checkbox" value="other" v-model="model.items" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                                                <label for="other" class="font-medium text-gray-900 ml-3 text-sm">Other</label>
                                            </div>
                                        </div>
                                    </fieldset>
                                </div>
                                <div class="sm:col-span-2">
                                    <label for="message" class="block text-sm font-semibold leading-6 text-gray-900"> Anything else you would like us to know?</label>
                                    <div class="mt-2.5">
                                        <textarea id="additional" name="additional" v-model="model.additional" rows="2" class="block w-full rounded-md border-0 px-3.5 py-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                    </div>
                                </div>
                            </div>
                            <div class="mt-10">
                                <button type="submit" class="block w-full rounded-md bg-indigo-600 px-3.5 py-2.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Request Demo</button>
                            </div>
<!--                            <p class="mt-4 text-sm leading-6 text-gray-500">-->
<!--                                <div class="flex h-6 items-center">-->
<!--                                    <input id="comments" aria-describedby="comments-description" name="comments" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />-->
<!--                                    <label for="comments" class="ml-3 text-sm"> By submitting this form, I agree to the <a href="#" class="font-semibold text-indigo-600">privacy&nbsp;policy</a></label>-->
<!--                                </div>-->
<!--                            </p>-->
                            <p class="mt-4 text-center text-sm text-gray-500">
                                Already have an account?
                                {{ ' ' }}
                                <router-link :to="{name: 'Login'}" class="font-semibold leading-6 text-indigo-600 hover:text-indigo-500">Login</router-link>
                            </p>
                        </form>


                </div>

            </div>
        </div>
        <div class="relative hidden w-0 min-h-screen flex-1 lg:block">
            <img class="absolute inset-0 h-full  w-full object-cover" src="https://images.unsplash.com/photo-1496917756835-20cb06e75b4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=1908&q=80" alt="" />
        </div>
    </div>
        <NotificationComponent></NotificationComponent>
</template>

<script setup>
import { ref} from "vue";
import store from "../../store";
import NotificationComponent from "../notifications/NotificationComponent.vue";
import ValidatedInput from "../reuseable/form/inputs/ValidatedInput.vue";
import {EnvelopeIcon} from "@heroicons/vue/24/solid/index.js";
import LoaderComponent from "../../layouts/LoaderComponent.vue";

function initialState() {
    return {
        first_name: '',
        last_name: '',
        email: '',
        items: [],
        additional: '',
    };
}

const model = ref(initialState());

const validation_errors = ref({});

function demo(){
    store.dispatch('auth/demo', model.value).then( ({data}) => {
        store.dispatch('notification/showSuccessNotification', { message: 'Your request has been sent successfully. We will contact you shortly' }, { root: true });
        model.value = initialState();
        validation_errors.value = {};
    }).catch(error => {
        if (error.response && error.response.status === 422 && error.response.data && error.response.data.errors) {
            let errors = error.response.data.errors;
            validation_errors.value = {
                ...JSON.parse(JSON.stringify(errors))
            }
        } else {
            console.error('Error:', error.message || 'Unknown error');
        }
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    });
}
</script>
