<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30" @close="closeModal">
            <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0" enter-to="opacity-100" leave="ease-in duration-200" leave-from="opacity-100" leave-to="opacity-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" />
            </TransitionChild>

            <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center    ">
                    <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" enter-to="opacity-100 translate-y-0 sm:scale-100" leave="ease-in duration-200" leave-from="opacity-100 translate-y-0 sm:scale-100" leave-to="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                        <DialogPanel class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
                            <div class="absolute right-0 top-0 hidden pr-4 pt-4 sm:block">
                                <button type="button" class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" @click="closeModal">
                                    <span class="sr-only">Close</span>
                                    <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                </button>
                            </div>
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                    <ExclamationTriangleIcon class="h-6 w-6 text-red-600" aria-hidden="true" />
                                </div>
                                <div v-if="modalFor === 'status'" class="mt-3 text-center ml-4 sm:mt-0 sm:text-left">
                                    <DialogTitle as="h3" class="text-base font-semibold leading-6 text-gray-700">Confirm Status Change</DialogTitle>
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-500">
                                            Are you sure you want to change the work order status to
                                            <span class="font-semibold text-gray-700">{{ statusName || 'the selected status' }}</span>?
                                        </p>
                                        <p v-if="enabledActions.length" class="text-sm text-gray-500 mt-2">This will automatically:</p>
                                        <ul v-if="enabledActions.length" class="list-disc text-sm text-gray-500 mt-2 ml-5 space-y-1 text-left">
                                            <li v-for="action in enabledActions" :key="action.key">{{ action.label }}</li>
                                        </ul>
                                        <p v-else class="text-sm text-gray-500 mt-2">No automated actions are configured for this status.</p>
                                    </div>
                                </div>
                                <div v-else-if="modalFor === 'Close Register'" class="mt-3 text-center ml-4 sm:mt-0 sm:text-left">
                                    <DialogTitle as="h3" class="text-base font-semibold leading-6 text-gray-700">Close Register</DialogTitle>
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-500">Are you sure you want to close this register? </p>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                                <button type="button" class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto" @click="proceed">Proceed</button>
                                <button type="button" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto" @click="closeModal">Cancel</button>
                            </div>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

<script setup>
import { computed } from 'vue'
import { useStore } from 'vuex'
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { ExclamationTriangleIcon, XMarkIcon } from '@heroicons/vue/24/outline'

const props = defineProps(['open','modalFor'])
const emit = defineEmits(['close', 'confirm'])
const store = useStore()

const closeModal = () => {
    emit('close')
}
function proceed() {
    emit('confirm', props.modalFor)
    emit('close')
}

const business_settings = computed(() => store.state.app.business_setting)
const statusesForConfirmation = computed(() => business_settings.value?.work_order_completion_status_id)
const actionsForConfirmation = computed(() => business_settings.value?.work_order_completion_actions)
const statusName = computed(() => {
    const statuses = store.state.statusGroup?.data || []
    return statuses.find((status) => status.id === statusesForConfirmation.value)?.name || ''
})

const actionMessages = {
    clear_location: 'Clear the assigned location from the work order.',
    mark_items_sold: 'Mark all items in the work order as sold.',
    deduct_inventory: 'Deduct inventory for the items linked to the work order.',
    set_warranty_expiry: 'Set the warranty expiry date for applicable items.',
    pay_exceptional_commissions: 'Pay any exceptional commissions tied to this work order.',
    calculate_commission: 'Calculate commissions for assigned staff.'
}

const enabledActions = computed(() => {
    const actions = actionsForConfirmation.value || {}
    return Object.entries(actions)
        .filter(([, isEnabled]) => isEnabled)
        .map(([key]) => ({
            key,
            label: actionMessages[key] || ''
        }))
        .filter((action) => action.label)
})
</script>
