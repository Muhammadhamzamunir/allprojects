<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30" @close="closeDrawer">
            <div class="fixed inset-0" />
            <div class="fixed inset-0 overflow-hidden">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                        <TransitionChild as="template"
                            enter="transform transition ease-in-out duration-500 sm:duration-700"
                            enter-from="translate-x-full" enter-to="translate-x-0"
                            leave="transform transition ease-in-out duration-500 sm:duration-700"
                            leave-from="translate-x-0" leave-to="translate-x-full">
                            <DialogPanel class="pointer-events-auto w-screen max-w-md">
                                <div class="flex h-full flex-col divide-y divide-gray-200 bg-white shadow-xl">
                                    <div class="h-0 flex-1 overflow-y-auto">
                                        <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                            <div class="flex items-center justify-between">
                                                <DialogTitle class="text-base font-semibold leading-6 text-gray-900">
                                                    Registery</DialogTitle>
                                                <div class="ml-3 flex h-7 items-center">
                                                    <button type="button"
                                                        class="relative text-gray-400 hover:text-gray-500"
                                                        @click="closeDrawer">
                                                        <span class="absolute -inset-2.5" />
                                                        <span class="sr-only">Close panel</span>
                                                        <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="mt-1">
                                                <p class="text-sm text-gray-500">Add and manage asset or service
                                                    details.</p>
                                            </div>
                                        </div>
                                        <div class="flex flex-1 flex-col justify-between">
                                            <div class="divide-y divide-gray-200 px-4 sm:px-6">
                                                <div class="mt-8 mb-6 w-full flex gap-3">
                                                    <div class="flex flex-col rounded-md w-full">
                                                        <!-- GROUP FORM -->
                                                        <div v-if="registeryType === 'group'">
                                                            <ValidatedInput type="text" name="groupName" label="Name"
                                                                v-model="model.name" :isRequired="true"
                                                                :client-validation-errors="v$.name.$errors"
                                                                :validation-errors="validation_errors?.name" />
                                                        </div>

                                                        <!-- VALUE FORM -->
                                                        <div v-else-if="registeryType === 'value'">
                                                            <div class="sm:col-span-3">
                                                                <label for="group_name"
                                                                    class="block text-sm font-medium leading-6 text-gray-900">Group</label>
                                                                <!-- debug (optional) -->
                                                                <!-- {{ model }} -->
                                                                <select id="group_name"
                                                                    :key="`select-${model.parent_id}-${registeries.length}`"
                                                                    v-model="model.parent_id" name="group_name"
                                                                    @focus="refreshGroups" :class="[
                                                                        !v$.parent_id.$pending && v$.parent_id.$error
                                                                            ? 'text-red-900 ring-red-300 placeholder:text-red-300 focus:ring-red-500'
                                                                            : 'text-gray-900 ring-gray-300 placeholder:text-gray-400 focus:ring-indigo-600',
                                                                        'block w-full rounded-md border-0 py-1.5 pl-3 text-gray-900 ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6'
                                                                    ]">
                                                                    <option value="" disabled>Select a group</option>
                                                                    <option v-for="r in registeries" :key="r.id"
                                                                        :value="String(r.id)">
                                                                        {{ r.name }}
                                                                    </option>
                                                                </select>

                                                                <template v-if="validation_errors?.parent_id">
                                                                    <p v-for="error in validation_errors?.parent_id"
                                                                        :key="error" class="mt-2 text-sm text-red-600">
                                                                        {{ error }}
                                                                    </p>
                                                                </template>
                                                                <span class="mt-2 text-sm text-red-600"
                                                                    v-if="!v$.parent_id.$pending && v$.parent_id.$error">
                                                                    {{ v$.parent_id.required.$message }}
                                                                </span>
                                                            </div>

                                                            <div class="sm:col-span-3 mt-6">
                                                                <ValidatedInput type="text" name="valueName"
                                                                    label="Name" v-model="model.name" :isRequired="true"
                                                                    :client-validation-errors="v$.name.$errors"
                                                                    :validation-errors="validation_errors?.name" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex flex-shrink-0 justify-between px-4 py-4">
                                        <button type="button" v-if="model.id" @click="deleteRegistry"
                                            class="rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm ring-1 ring-inset ring-red-300 hover:bg-red-500">
                                            Delete
                                        </button>
                                        <div class="flex flex-1 items-center justify-end">
                                            <button type="button"
                                                class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                @click="closeDrawer">
                                                Cancel
                                            </button>
                                            <button @click="handleSave" type="button"
                                                class="ml-4 inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                                Save
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </DialogPanel>
                        </TransitionChild>
                    </div>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template>

<script setup>
import { reactive, ref, watch, computed, nextTick } from 'vue'
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue'
import { XMarkIcon } from '@heroicons/vue/24/outline'
import store from '../../../../store/index.js'
import ValidatedInput from '../../../reuseable/form/inputs/ValidatedInput.vue'
import { helpers, required } from '@vuelidate/validators'
import { useVuelidate } from '@vuelidate/core'

const props = defineProps([
    'open',
    'registeryType',
    'selectedRegisteryParentIDs',
    'selectedRegistryForUpdate'
])
const emit = defineEmits([
    'close',
    'updateData',
    'updateStatusGroup',
    'createdCustomCatalog',
    'updatedItem',
    'deleteRegistry',
    'refreshRegistryCatalog'
])

/** ---- Store data (safe default) ---- */
const registeries = computed(() => store.state.registery.data || [])

/** ---- API loader ---- */
const getRegistery = async (registry_type = 'asset', parentId = null, type = 'group') => {
    await store.dispatch(
        'registery/getRegistery',
        `/registories?parent_id=${parentId ?? ''}&registry_type=${registry_type}&type=${type}`
    )
}

/** ---- State ---- */
function emptyState() {
    return {
        name: null,
        image: null,
        parent_id: '',           // keep as string for reliable matching
        type: 'group',
        registry_type: 'custom',
        id: null
    }
}
const model = reactive(emptyState())

/** If options come later, we keep the desired id here and bind when it exists */
const pendingParentId = ref('')

/** ---- Validation ---- */
const rules = computed(() => ({
    name: { required: helpers.withMessage('This field is required', required) },
    parent_id: props.registeryType !== 'group'
        ? { required: helpers.withMessage('This field is required', required) }
        : {}
}))
const v$ = useVuelidate(rules, model)
const validation_errors = ref({})

/** ---- Helpers ---- */
async function tryBindParent() {
    const pid = pendingParentId.value
    if (!pid) return
    const exists = registeries.value.some(r => String(r.id) === pid)
    if (!exists) return
    model.parent_id = pid
    pendingParentId.value = ''
    await nextTick()
}

async function refreshGroups() {
    await getRegistery('custom', null, 'group')
    await tryBindParent()
}

/** ---- Watchers ---- */
// Open → fetch options so select is fresh
watch(
    () => props.open,
    async (isOpen) => {
        if (!isOpen) return
        await refreshGroups()
    },
    { immediate: false }
)

// Incoming edit payload
watch(
    () => props.selectedRegistryForUpdate,
    async (nv) => {
        if (!nv) return
        Object.assign(model, nv)
        pendingParentId.value = nv.parent_id != null ? String(nv.parent_id) : ''
        await tryBindParent()
    },
    { immediate: true }
)

// Mode switch (group/value)
watch(
    () => props.registeryType,
    (t) => {
        if (t === 'value') {
            const p = props.selectedRegisteryParentIDs?.selectGroupParent
            pendingParentId.value = p != null ? String(p) : ''
            model.type = 'value'
            model.parent_id = p
            
            // do not set model.parent_id directly; wait for options
            tryBindParent()
        } else {
            model.type = 'group'
            // for group type, no parent required
            model.parent_id = ''
            pendingParentId.value = ''
        }
    },
    { immediate: true }
)

// When options list changes after API, try to bind pending id
watch(registeries, () => {
    tryBindParent()
})

/** ---- Actions ---- */
const closeDrawer = () => {
    Object.assign(model, emptyState())
    pendingParentId.value = ''
    v$.value.$reset()
    emit('close')
}

const handleSave = async () => {
    const valid = await v$.value.$validate()
    if (!valid) return

    store.dispatch('registery/updateOrCreate', model)
        .then(() => {
            store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true })
            emit('refreshRegistryCatalog', model.registry_type, model.parent_id, model.type)
            closeDrawer()
        })
        .catch((error) => {
            if (error?.response?.status === 422 && error.response.data?.errors) {
                validation_errors.value = JSON.parse(JSON.stringify(error.response.data.errors))
            } else {
                console.error('Error:', error.message || 'Unknown error')
            }
            store.dispatch('notification/showErrorNotification', { message: 'Error creating catalog' }, { root: true })
        })
}

function deleteRegistry() {
    store.dispatch('registery/deleteRegistry', model.id)
        .then(() => {
            closeDrawer()
            emit('refreshRegistryCatalog', model.registry_type, model.parent_id, model.type)
            store.dispatch('notification/showSuccessNotification', { message: 'Deleted Successfully' }, { root: true })
        })
        .catch(() => {
            store.dispatch('notification/showErrorNotification', { message: 'Error deleting Registery' }, { root: true })
        })
}
</script>
