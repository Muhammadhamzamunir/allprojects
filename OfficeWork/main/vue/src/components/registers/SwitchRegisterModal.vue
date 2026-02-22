<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-40" @close="close">
            <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0" enter-to="opacity-100" leave="ease-in duration-200" leave-from="opacity-100" leave-to="opacity-0">
                <div class="fixed inset-0 bg-gray-500/75 transition-opacity" />
            </TransitionChild>

            <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" enter-to="opacity-100 translate-y-0 sm:scale-100" leave="ease-in duration-200" leave-from="opacity-100 translate-y-0 sm:scale-100" leave-to="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                        <DialogPanel class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-4xl sm:min-h-92 sm:p-6">
                            <div class="absolute right-0 top-0 hidden pr-4 pt-4 sm:block">
                                <button type="button" class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" @click="close">
                                    <span class="sr-only">Close</span>
                                    <XMarkIcon class="size-6" aria-hidden="true" />
                                </button>
                            </div>
                                <div  class="grid grid-cols-2 min-h-64 space-x-6 w-full  ">
                                    <div class="border-r border-gray-300 flex flex-col  items-center justify-center ">
                                    </div>
                                    <div class="flex flex-col ">
                                        <h1 class="text-lg font-semibold text-gray-900 text-center ">Switch Register</h1>
                                        <div class="flex-1 flex flex-col items-center justify-center">
                                            <div class="flex flex-col  space-y-2 ">
                                                <label  class="block text-sm font-medium leading-6 text-gray-900">
                                                    Location
                                                </label>
                                                <div className="mt-2.5 mb-4">
                                                    <select id="currency" name="currency" v-model="selectedLocation" class="block sm:min-w-52 w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                                                        <option v-for="branch in branches" :value="branch" :key="branch.id">{{ branch?.branch_name }}</option>
                                                    </select>
                                                </div>
                                                <label  class="block text-sm font-medium leading-6 text-gray-900">
                                                    Register
                                                </label>
                                                <div className="mt-2.5 mb-4">
                                                    <select id="currency" name="currency" v-model="selectedRegister" class="block sm:min-w-52 w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                                                        <option v-if="selectedLocation && selectedLocation.transaction_registers?.length" v-for="register in selectedLocation.transaction_registers" :value="register">{{ register?.name }}</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            <div class="mt-5 sm:mt-4 gap-x-3 sm:flex sm:flex-row-reverse">
                                <button type="button" class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600" @click="handleSave">Save</button>
                                <button type="button" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto" @click="close">Cancel</button>
                            </div>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

<script setup>
import {computed, ref, watch} from 'vue'
import { Dialog, DialogPanel, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
const props = defineProps(['open'])
const emit = defineEmits(['close'])
const route = useRoute();
const router = useRouter();
import store from "../../store/index.js";
import {useRoute, useRouter} from "vue-router";
const current_branch = computed(() =>  store.state.app.current_branch);
const register = computed(() =>  store.state.app.register);

const selectedLocation = ref(null);
const selectedRegister = ref(null);


const branches = computed(() => store.state.app.business_branches);
watch(() => props.open, (newVal) => {
    if (newVal) {
        selectedLocation.value = branches.value.find(
            (item) => item.id === current_branch.value.id
        );
    }
});
watch(selectedLocation, (newVal) => {
    selectedRegister.value = null;
    if (newVal && count.value >  0) {
        selectedRegister.value = selectedLocation.value?.transaction_registers[0];
    }else{
        selectedRegister.value = selectedLocation.value?.transaction_registers.find(
            (item) => item.id === register.value.id
        );
    }
    if (newVal){
        count.value++;
    }

});
const count = ref(0);

function close () {
    emit('close')
    count.value = 0;
    selectedLocation.value = null;
    selectedRegister.value = null;
}
function handleSave(){
    let registerId = selectedRegister.value?.id;
    store.dispatch('transactionRegister/switch', {
        id: registerId,
        business_branch_id: selectedLocation.value?.id,
    }).then((res) => {
        close();
        if(route.params.id !== registerId){
            store.state.register = registerId ?? null;
            localStorage.setItem("REGISTER", registerId ?? null);
            if(route.name === 'RegisterHistory'){
                router.push({ name: 'RegisterHistory' , params: { id: registerId } });
            }
            if(route.name === 'CloseRegister' && res.data.register.status === 'open'){
                router.push({ name: 'CloseRegister' , params: { id: registerId } });
            }else{
                router.push({ name: 'Dashboard' });
            }
        }
        store.dispatch('users/getUsers')
        // location.reload();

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
    });
}
</script>
