<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30" @close="close">
            <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0" enter-to="opacity-100" leave="ease-in duration-200" leave-from="opacity-100" leave-to="opacity-0">
                <div class="fixed inset-0 hidden bg-gray-500 bg-opacity-75 transition-opacity md:block" />
            </TransitionChild>

            <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                <div class="flex min-h-full items-stretch justify-center text-center md:items-center md:px-2 lg:px-4">
                    <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0 translate-y-4 md:translate-y-0 md:scale-95" enter-to="opacity-100 translate-y-0 md:scale-100" leave="ease-in duration-200" leave-from="opacity-100 translate-y-0 md:scale-100" leave-to="opacity-0 translate-y-4 md:translate-y-0 md:scale-95">
                        <DialogPanel class="flex w-full transform text-left text-base transition md:my-8 md:max-w-2xl md:px-4 lg:max-w-4xl">
                            <div class="relative rounded-lg min-h-80  w-full items-center overflow-hidden bg-white shadow-lg  " :class="[!showResponse ? 'px-8 pt-9 pb-7' : 'sm:px-6 md:p-6 lg:p-8 lg:py-10']">
                                <button type="button" class="absolute right-4 top-4 rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" @click="close" aria-label="Close modal">
                                    <XMarkIcon class="h-6 w-6" />
                                </button>
                                <div v-if="!showResponse" class="grid grid-cols-2 min-h-64 space-x-6 w-full  ">
                                    <div class="border-r border-gray-300 flex flex-col  items-center justify-center ">
                                        <h3 class="text-sm  text-gray-800 text-center mb-2"> Scan QR Code</h3>
                                        <qrcode-stream  v-if="!error"   @error="onError" @detect="onDetect" :track="trackFunctionSelected.value" :formats="selectedBarcodeFormats" class="pb-6 max-h-56 max-w-56 mx-auto"></qrcode-stream>
                                        <p v-if="error" class="mt-10  text-center text-red-600">{{ error }}</p>
                                    </div>
                                   <div class="flex flex-col ">
                                       <h1 class="text-lg font-semibold text-gray-900 text-center ">{{action==='clock'?'Clock In/Out':action==='break'?'Start/End Break': action==='switchUser'?'Switch User' : action=== 'unlock'? 'Unlock Profile' : ''}}</h1>
                                       <div class="flex-1 flex flex-col items-center justify-center">
                                       <div class="flex flex-col  space-y-2 ">
                                           <label  className="block text-sm font-medium leading-6 text-gray-900">
                                               User
                                           </label>
                                           <div class="mt-2.5 mb-4">
                                               <Listbox class=" pb-2" as="div" v-model="selectedUser">
                                                   <div class="relative mt-2">
                                                       <ListboxButton
                                                           class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                                <span class="block truncate">{{
                                                                        (selectedUser?.full_name || 'none')
                                                                    }}</span>
                                                           <span
                                                               class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                                    <ChevronUpDownIcon class="h-5 w-5 text-gray-400"
                                                                                       aria-hidden="true" />
                                                                </span>
                                                       </ListboxButton>

                                                       <transition
                                                           leave-active-class="transition ease-in duration-100"
                                                           leave-from-class="opacity-100"
                                                           leave-to-class="opacity-0">
                                                           <ListboxOptions
                                                               class="absolute z-10 mt-1 max-h-44 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                                                               <ListboxOption as="template"
                                                                              v-for="(employee, key) in users.filter((u)=>u.is_active)" :key="key"
                                                                              :value="employee" v-slot="{ active, selected }">
                                                                   <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default group select-none py-2 pl-3 pr-9']">
                                                                       <div class="flex items-center gap-2">
                                                                           <img v-if="employee?.image?.content " :src="employee?.image?.content " alt="" class="inline-flex object-cover h-7 w-7 items-center justify-center rounded-full bg-gray-500">
                                                                           <span v-if="!employee?.image?.content " class="inline-flex min-h-7 min-w-7 max-h-7 max-w-7 items-center justify-center rounded-full bg-gray-500">
                                                                                 <span class="text-xs font-medium leading-none text-white p-1">{{employee?.name_prefix ?? 'WC' }}</span>
                                                                                </span>
                                                                           <div>
                                                                                     <span :class="[selected ? 'font-semibold' : 'font-medium', 'block truncate font-medium']">
                                                                                  {{(employee.full_name) }}
                                                                              </span>
                                                                               <p class=" text-xs text-gray-600  " :class="[active ? 'text-white': '']" aria-hidden="true">{{ (employee?.role?.name)}}</p>

                                                                           </div>
                                                                       </div>

                                                                       <span v-if="selected" :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                                                <CheckIcon class="h-5 w-5" aria-hidden="true" />
                                                                            </span>
                                                                   </li>
                                                               </ListboxOption>
                                                           </ListboxOptions>
                                                       </transition>
                                                   </div>
                                               </Listbox>
                                           </div>
                                           <label for="pinCode" class="block text-sm font-medium leading-6 mt-4 text-gray-900">Pin Code</label>
                                           <div class="mt-2.5">
                                               <div class="relative  rounded-md shadow-sm">
                                                   <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                                       <KeyIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                   </div>
                                                   <input
                                                       :type="showCurrentPin ? 'text' : 'password'"
                                                       name="password_confirmation"
                                                       v-model="userPin.current_pin"
                                                       id="pinCode"
                                                       :class="[vPin$.current_pin.$errors.length || validation_errors?.current_pin ? 'text-red-900 ring-red-300 placeholder:text-red-300 focus:ring-red-500' : 'text-gray-900 ring-gray-300 placeholder:text-gray-400 focus:ring-indigo-600', 'block w-full rounded-md border-0 py-1.5', 'pl-10 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6']"
                                                   />
                                                   <div class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer" @click="toggleCurrentPinVisibility">
                                                       <EyeIcon v-if="showCurrentPin" class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                       <EyeSlashIcon v-else class="h-5 w-5 text-gray-400" aria-hidden="true" />
                                                   </div>
                                               </div>
                                               <template v-if="vPin$.current_pin.$errors.length || validation_errors?.current_pin">
                                                   <p v-if="validation_errors?.current_pin" :key="validation_errors?.current_pin" class="mt-2 text-sm text-red-600">{{ validation_errors?.current_pin }}</p>
                                                   <p v-for="error in vPin$.current_pin.$errors" :key="error" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
                                               </template>
                                           </div>
                                       </div>
                                       </div>

                                   </div>
                                </div>
                                <div v-if="!showResponse" class="mt-5 sm:flex gap-3 sm:flex-row-reverse">
                                    <button @click="unlockProfile" type="submit" class="rounded-md  bg-indigo-500 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Submit</button>
                                    <button type="button" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto" @click="close()">Cancel</button>
                                </div>
                                <div v-if="showResponse" class="grid grid-cols-12  w-full " >
                                    <div class="col-span-6 flex flex-col items-center justify-center h-full">
                                        <div class="flex flex-col items-center space-y-2 mt-4   ">
                                            <img v-if="responseData?.user?.image?.content" :src="responseData?.user?.image?.content" alt="User Profile" class="w-16 h-16 rounded-full  object-cover" />
                                            <span v-else class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-gray-500">
                                            <span class="text-sm font-medium leading-none text-white">{{responseData?.user?.name_prefix ?? 'WC' }}</span>
                                         </span>
                                            <h3 class="text-lg font-semibold text-gray-800"> {{responseData?.user?.full_name}}</h3>
                                            <p class="text-sm text-gray-500">{{responseData?.user?.email}}</p>
                                            <p class="text-sm text-gray-500">{{responseData?.user?.phone}}</p>
                                        </div>

                                    </div>
                                    <div class="col-span-6 border-l border-gray-300">
                                        <div>
                                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-green-100">
                                                <CheckIcon class="h-6 w-6 text-green-600" aria-hidden="true" />
                                            </div>
                                            <div class="mt-3 text-center sm:mt-5">
                                                <h3 as="h3" class="text-base font-semibold leading-6 text-gray-900">{{(responseData?.action)}}</h3>
                                            </div>
                                            <div class="w-3/4 mx-auto mt-5 flex flex-col gap-y-2" v-if=" responseData.action === 'clocked in' || responseData.action === 'clocked out'">
                                                <div  class="grid grid-cols-2 gap-x-6 pb-2  border-b border-gray-300">
                                                            <h3   class=" whitespace-nowrap font-medium text-gray-800">Clocked In</h3>
                                                            <p class="text-xs flex items-center justify-end text-right text-gray-500">{{responseData?.timesheet?.clock_in ? $timeFormat(responseData?.timesheet?.clock_in) : '------'}}</p>
                                                </div>
                                                <div class="grid grid-cols-2 gap-x-6 pb-2  border-b border-gray-300">
                                                            <h3   class=" whitespace-nowrap font-medium text-gray-800">Clocked Out</h3>
                                                            <p class="text-xs flex items-center justify-end   text-gray-500">{{responseData?.timesheet?.clock_out ? $timeFormat(responseData?.timesheet?.clock_out) : '------'}}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-2 gap-x-6 gap-y-4 mt-16 px-10">
                                            <div>
                                                <div class="text-center">
                                                    <p class="text-md text-gray-700"> Day Total</p>
                                                    <p class="text-xs text-gray-500">{{ responseData?.daily?.work }}</p>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="text-center">
                                                    <p class="text-md text-gray-700"> Week Total</p>
                                                    <p class="text-xs text-gray-500">{{ responseData?.weekly?.work }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

<script setup>
import {computed, ref, reactive, watch, onMounted} from 'vue';
import {
    Dialog,
    DialogPanel, Listbox, ListboxButton, ListboxOption, ListboxOptions,
    TransitionChild,
    TransitionRoot
} from '@headlessui/vue';
import { XMarkIcon } from '@heroicons/vue/20/solid';
import { QrcodeStream } from 'vue-qrcode-reader';
import store from "../../store/index.js";
import {EyeIcon, EyeSlashIcon, KeyIcon} from "@heroicons/vue/24/solid/index.js";
import {useVuelidate} from "@vuelidate/core";
import {helpers, required} from "@vuelidate/validators";
import {ChevronUpDownIcon} from "@heroicons/vue/20/solid/index.js";
import {CheckIcon} from "@heroicons/vue/24/outline/index.js";
import {useRouter} from "vue-router";
const router = useRouter();
const user = computed(() => store.state.user.data)
const  users = computed(()=> store.state.users.data)
const props = defineProps(['open','action', 'selectedUserForSwitch']);
const emit = defineEmits(['close']);
const validation_errors = ref({});
const cameraError = ref('');
const close = () => {
    emit('close')
    selectedUser.value = loggedInUser.value
    userPin.current_pin = ''
    responseData.value = null
    showResponse.value = false
    validation_errors.value = {current_pin: null}
    vPin$.value.$reset();
};

watch(()=>props.open,(newVal,oldValue)=>{
    if(newVal){
        if(props.selectedUserForSwitch !== 'undefined'){
            selectedUser.value = props.selectedUserForSwitch
        }
        if(!props.selectedUserForSwitch){
            selectedUser.value = store.state.users?.data?.find((user)=>user.id=== store.state.user?.data?.id)
        }

    }
})
onMounted(()=>{
    vPin$.value.$reset();
})
watch(() => props.open, () => {
    if (props.open) {
        vPin$.value.$reset();
    }
})
const userPin = reactive({
    current_pin: '',
});
const showPassword = ref(false);
const showResponse = ref(false);
const rulesForPIn = computed (() => ({
        current_pin: {
            required: helpers.withMessage('Pin is required', required),
        },
    })
);
const vPin$ = useVuelidate(rulesForPIn, userPin)
const showCurrentPin = ref(false);
const toggleCurrentPinVisibility = () => {
    showCurrentPin.value = !showCurrentPin.value;
};
const result = ref('')
const onDetect = (detectedCodes) => {
    result.value = detectedCodes.map((code) => code.rawValue)
};

const loggedInUser = computed(() => store.state.user.data)
watch(loggedInUser, (newVal) => {
   if(!props.selectedUser) selectedUser.value = newVal
    else  selectedUser.value = props.selectedUser
})
const selectedUser = ref(store.state.user.data);
const error = ref('');

function onError(err) {
    error.value = `[${err.name}]: `;

    if (err.name === 'NotAllowedError') {
        error.value += 'You need to grant camera access permission.';
    } else if (err.name === 'NotFoundError') {
        error.value += 'No camera on this device.';
    } else if (err.name === 'NotSupportedError') {
        error.value += 'Secure context required (HTTPS, localhost).';
    } else if (err.name === 'NotReadableError') {
        error.value += 'Is the camera already in use?';
    } else if (err.name === 'OverconstrainedError') {
        error.value += 'Installed cameras are not suitable.';
    } else if (err.name === 'StreamApiNotSupportedError') {
        error.value += 'Stream API is not supported in this browser.';
    } else if (err.name === 'InsecureContextError') {
        error.value += 'Camera access is only permitted in secure context. Use HTTPS or localhost.';
    } else {
        error.value += err.message;
    }
}

function paintOutline(detectedCodes, ctx) {
    for (const detectedCode of detectedCodes) {
        const [firstPoint, ...otherPoints] = detectedCode.cornerPoints

        ctx.strokeStyle = 'red'

        ctx.beginPath()
        ctx.moveTo(firstPoint.x, firstPoint.y)
        for (const { x, y } of otherPoints) {
            ctx.lineTo(x, y)
        }
        ctx.lineTo(firstPoint.x, firstPoint.y)
        ctx.closePath()
        ctx.stroke()
    }
}
function paintBoundingBox(detectedCodes, ctx) {
    for (const detectedCode of detectedCodes) {
        const {
            boundingBox: { x, y, width, height }
        } = detectedCode

        ctx.lineWidth = 2
        ctx.strokeStyle = '#007bff'
        ctx.strokeRect(x, y, width, height)
    }
}
function paintCenterText(detectedCodes, ctx) {
    for (const detectedCode of detectedCodes) {
        const { boundingBox, rawValue } = detectedCode

        const centerX = boundingBox.x + boundingBox.width / 2
        const centerY = boundingBox.y + boundingBox.height / 2

        const fontSize = Math.max(12, (50 * boundingBox.width) / ctx.canvas.width)

        ctx.font = `bold ${fontSize}px sans-serif`
        ctx.textAlign = 'center'

        ctx.lineWidth = 3
        ctx.strokeStyle = '#35495e'
        ctx.strokeText(detectedCode.rawValue, centerX, centerY)

        ctx.fillStyle = '#5cb984'
        ctx.fillText(rawValue, centerX, centerY)
    }
}
const trackFunctionOptions = [
    { text: 'nothing (default)', value: undefined },
    { text: 'outline', value: paintOutline },
    { text: 'centered text', value: paintCenterText },
    { text: 'bounding box', value: paintBoundingBox }
]
const trackFunctionSelected = ref(trackFunctionOptions[1])
const barcodeFormats = ref({
    aztec: false,
    code_128: false,
    code_39: false,
    code_93: false,
    codabar: false,
    databar: false,
    databar_expanded: false,
    data_matrix: false,
    dx_film_edge: false,
    ean_13: false,
    ean_8: false,
    itf: false,
    maxi_code: false,
    micro_qr_code: false,
    pdf417: false,
    qr_code: true,
    rm_qr_code: false,
    upc_a: false,
    upc_e: false,
    linear_codes: false,
    matrix_codes: false
})
const selectedBarcodeFormats = computed(() => {
    return Object.keys(barcodeFormats.value).filter((format) => barcodeFormats.value[format])
})
const current_user = computed(() => store.state.user.data)
onMounted(() => {
    getUsers()
})
function getUsers(){
    store.dispatch('users/getUsers')
}
function selectUser(user){
    selectedUser.value = user;
}
const responseData = ref(null);

watch(result, (newVal) => {
    if (newVal) {
        const data ={
            pin: null,
            email: JSON.parse(window.atob(newVal[0])).email,
            action: props.action
        }
        if (props.action === 'unlock') {
            const previous_current_user = current_user.value
            store.dispatch(`Profile/unlockProfile`, { id: JSON.parse(window.atob(newVal[0])).id, data }).then((res) => {
                store.dispatch('notification/showSuccessNotification', {message: 'Unlocked Successfully'}, {root: true});
                if(res.data.data.user?.id !== previous_current_user?.id){
                    router.push({ name: 'Dashboard', path: '/dashboard' });
                }
                Promise.all([
                    store.dispatch('getApp'),
                    store.dispatch('users/getUsers'),
                    store.dispatch('getPostApp')
                ])
                close();
            }).catch((error) => {
                validation_errors.value = {...validation_errors.value, current_pin: 'Incorrect Pin Code'};
                store.dispatch('notification/showErrorNotification', {message: 'Something went wrong'}, {root: true});
            });

        }
        if ( props.action === 'clock' || props.action === 'break') {
            store.dispatch(`Profile/clockAndBreak`, { id: JSON.parse(window.atob(newVal[0])).id, data }).then((res) => {
                store.dispatch('notification/showSuccessNotification', {message: res.data.message}, {root: true});
                showResponse.value = true;
                responseData.value = res.data
                Promise.all([
                    store.dispatch('users/getUsers'),
                    store.dispatch('getPostApp')
                ])
            }).catch((error) => {
                validation_errors.value = {...validation_errors.value, current_pin: 'Incorrect Pin Code'};
                store.dispatch('notification/showErrorNotification', {message: 'Something went wrong'}, {root: true});
            });
        }

        if (props.action === 'switchUser') {
            if(selectedUser.value?.id === store.state.user.data.id){
                store.dispatch('notification/showErrorNotification', {message: 'You cannot switch to yourself'}, {root: true});
                return
            }
            store.dispatch(`Profile/switchUser`, { id: JSON.parse(window.atob(newVal[0])).id, data }).then(() => {
                store.dispatch('notification/showSuccessNotification', {message: 'Locked Successfully'}, {root: true});
                Promise.all([
                    store.dispatch('getApp'),
                    store.dispatch('users/getUsers'),
                    store.dispatch('getPostApp'),
                    getNotifications()
                ])
                close();
                router.push({ name: 'Dashboard', path: '/dashboard' });
            }).catch((error) => {
                validation_errors.value = {...validation_errors.value, current_pin: 'Incorrect Pin Code'};
                store.dispatch('notification/showErrorNotification', {message: 'Something went wrong'}, {root: true});
            });
        }

    }
})
const unlockProfile = async () => {
    const result = await vPin$.value.$validate();
    const data ={
        pin: userPin.current_pin,
        email: null,
        action: props.action
    }

    if (result && props.action === 'unlock') {
        const previous_current_user = current_user.value
        store.dispatch(`Profile/unlockProfile`, { id: selectedUser.value?.id, data }).then((res) => {
            store.dispatch('notification/showSuccessNotification', {message: 'Unlocked Successfully'}, {root: true});
            if(res.data.data.user?.id !== previous_current_user?.id){
                router.push({ name: 'Dashboard', path: '/dashboard' });
            }
            Promise.all([
                store.dispatch('getApp'),
                store.dispatch('users/getUsers'),
                store.dispatch('getPostApp')
            ])
            close();
        }).catch((error) => {

            validation_errors.value = {...validation_errors.value, current_pin: 'Incorrect Pin Code'};
            store.dispatch('notification/showErrorNotification', {message: 'Something went wrong'}, {root: true});
        });

    }
    if (result && (props.action === 'clock' || props.action === 'break')) {
        store.dispatch(`Profile/clockAndBreak`, { id: selectedUser.value?.id, data }).then((res) => {
            store.dispatch('notification/showSuccessNotification', {message: res.data?.message}, {root: true});
            showResponse.value = true;
            responseData.value = res.data
            Promise.all([
                store.dispatch('users/getUsers'),
                store.dispatch('getPostApp')
            ])
        }).catch((error) => {
            validation_errors.value = {...validation_errors.value, current_pin: 'Incorrect Pin Code'};
            store.dispatch('notification/showErrorNotification', {message: 'Something went wrong'}, {root: true});
        });
    }

    if (result && props.action === 'switchUser') {
        if(selectedUser.value?.id === store.state.user.data.id){
            store.dispatch('notification/showErrorNotification', {message: 'You cannot switch to yourself'}, {root: true});
            return
        }
        store.dispatch(`Profile/switchUser`, { id: selectedUser.value?.id, data }).then((res) => {
            store.dispatch('notification/showSuccessNotification', {message: res.data?.message}, {root: true});
            Promise.all([
                store.dispatch('getApp'),
                store.dispatch('users/getUsers'),
                store.dispatch('getPostApp'),
                getNotifications()
            ])
            close();
            router.push({ name: 'Dashboard', path: '/dashboard' });
        }).catch((error) => {
            validation_errors.value = {...validation_errors.value, current_pin: 'Incorrect Pin Code'};
            store.dispatch('notification/showErrorNotification', {message: 'Something went wrong'}, {root: true});
        });
    }

};

function getNotifications(){
    store.state.notification.next_cursor = null
    store.dispatch('notification/fetchNotifications', {url: `/notifications?show_only_unread=${store.state.notification.only_show_unread}&cursor=${store.state.notification.next_cursor}`}).catch(() => {
        store.dispatch('notification/showErrorNotification', { message: 'Something went wrong' }, { root: true });
    })
}
</script>


