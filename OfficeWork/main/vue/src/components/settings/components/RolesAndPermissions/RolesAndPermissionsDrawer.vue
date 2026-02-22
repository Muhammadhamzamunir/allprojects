<template>
    <TransitionRoot as="template" :show="open">
        <Dialog class="relative z-30" @close="closeDrawer">
            <div class="fixed inset-0" />

            <div class="fixed inset-0 overflow-hidden">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
                        <TransitionChild
                            as="template"
                            enter="transform transition ease-in-out duration-500 sm:duration-700"
                            enter-from="translate-x-full"
                            enter-to="translate-x-0"
                            leave="transform transition ease-in-out duration-500 sm:duration-700"
                            leave-from="translate-x-0"
                            leave-to="translate-x-full"
                        >
                            <DialogPanel class="pointer-events-auto w-screen max-w-2xl ">
                                <div class="flex flex-col h-full  shadow-xl relative overflow-y-scroll bg-white">
                                    <div class="bg-gray-50 px-4 py-6 sm:px-6">
                                        <div class="flex items-center justify-between">
                                            <DialogTitle class="text-base font-semibold leading-6 text-gray-900">
                                                Role & Permission
                                            </DialogTitle>
                                            <div class="ml-3 flex h-7 items-center">
                                                <button
                                                    type="button"
                                                    class="relative text-gray-400 hover:text-gray-500"
                                                    @click="closeDrawer"
                                                >
                                                    <span class="absolute -inset-2.5" />
                                                    <span class="sr-only">Close panel</span>
                                                    <XMarkIcon class="h-6 w-6" aria-hidden="true" />
                                                </button>
                                            </div>
                                        </div>
                                        <div class="mt-1">
                                            <p class="text-sm text-gray-500">
                                                Define user roles and set permission levels.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex-grow px-6 py-6">
                                        <div class="grid grid-cols-1 gap-x-6 gap-y-6 sm:max-w-full sm:grid-cols-6">
                                            <div class="sm:col-span-3">
                                                <ValidatedInput
                                                    type="text"
                                                    name="name"
                                                    label="Role"
                                                    placeholder=""
                                                    :isRequired="true"
                                                    :client-validation-errors="v$.name.$errors"
                                                    v-model="model.name"
                                                    :validation-errors="validation_errors?.name"
                                                />
                                            </div>
                                            <div v-if="groupedPermissions.length > 0" class="sm:col-span-full">
                                                <label class="block text-sm font-medium leading-6 text-gray-900 mb-2.5">Permissions</label>

                                                <Disclosure v-for="(group, index) in groupedPermissions" :key="group.group_name" as="div" class="border-b border-gray-200 py-6" v-slot="{ open }">
                                                    <h3 class="-my-3 flow-root">
                                                        <DisclosureButton class="flex w-full items-center justify-between bg-white py-3 text-sm text-gray-400 hover:text-gray-500" @click="toggleGroupExpansion(index)">
                                                            <div class="flex items-center">
                                                                <input
                                                                    type="checkbox"
                                                                    :id="`select-all-${group.group_name}`"
                                                                    :checked="group.permissions.some(permission => permission.value)"
                                                                    @change="toggleSelectAll(group)"
                                                                    class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                                                />
                                                                <label  class="ml-2 font-medium cursor-pointer text-gray-900">
                                                                    {{ $titleCase(group.group_name) }}
                                                                </label>
                                                                <span class="font-medium  text-gray-900">
                                                                    <span v-if="group.permissions.filter(permission => permission.value).length > 0" class="ml-1.5 rounded bg-gray-200 px-1.5 py-0.5 text-xs font-semibold tabular-nums text-gray-700">
                                                                      <template v-if="group.permissions.every(permission => permission.value)">
                                                                        All
                                                                      </template>
                                                                      <template v-else>
                                                                        {{ group.permissions.filter(permission => permission.value).length }}
                                                                      </template>
                                                                    </span>
                                                                </span>
                                                            </div>

                                                                <span class="ml-6 flex items-center">
                                                                <PlusIcon v-if="!open" class="h-5 w-5" aria-hidden="true" />
                                                                <MinusIcon v-else class="h-5 w-5" aria-hidden="true" />
                                                              </span>
                                                        </DisclosureButton>

                                                    </h3>

                                                    <DisclosurePanel class="pt-6">
                                                        <div class="space-y-4">
                                                            <div v-for="(permission, permissionIndex) in group.permissions" :key="permission.id" class="flex items-center">
                                                                <input
                                                                    :id="`permission-${group.group_name}-${permissionIndex}`"
                                                                    :name="permission.name"
                                                                    type="checkbox"
                                                                    :checked="permission.value"
                                                                    @change="updatePermission(permission, permissionIndex)"
                                                                    class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                                                />
                                                                <label :for="`permission-${group.group_name}-${permissionIndex}`" class="ml-3 text-sm text-gray-600">
                                                                    {{ $titleCase(permission.name.replace(/-/g, ' ')) }}
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </DisclosurePanel>
                                                </Disclosure>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                                        <div class="flex justify-end space-x-3">
                                            <button
                                                type="button"
                                                class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                                                @click="closeDrawer"
                                            >Cancel</button
                                            >

                                            <button v-show="saveButtonRef"
                                                type="submit"
                                                class="inline-flex justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                                                @click="handleSubmit"
                                            >Save</button
                                            >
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
import {computed, inject, reactive, ref, watch} from 'vue';
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue';
import { XMarkIcon } from '@heroicons/vue/24/outline';
import ValidatedInput from "../../../reuseable/form/inputs/ValidatedInput.vue";
import { helpers, required } from "@vuelidate/validators";
import { useVuelidate } from "@vuelidate/core";
import store from "../../../../store/index.js";
import {
    Disclosure,
    DisclosureButton,
    DisclosurePanel,

} from '@headlessui/vue'
import { MinusIcon, PlusIcon } from '@heroicons/vue/20/solid'
const props = defineProps(['open', 'selectedRole']);
const emit = defineEmits(['close']);
const isExpanded = ref(false);
const allPermissions = computed(()=> store.state.app.permissions);
const permissions = reactive([]);

watch(() => store.state.app.permissions, (newPermissions) => {
    permissions.splice(0, permissions.length);
    newPermissions.forEach((permission) => {
        permissions.push({
            id: permission.id,
            group_name: permission.group_name?.replace(/-/g, ' '),
            name: permission.name,
            value: false,
        });
    });
});

watch(()=>props.open,(newVal,oldValue)=>{
    if(newVal){
        permissions.splice(0, permissions.length);
        allPermissions.value.forEach((permission) => {
            permissions.push({
                id: permission.id,
                group_name: permission.group_name?.replace(/-/g, ' '),
                name: permission.name,
                value: false,
            });
        });
    }
})

const initialStates = () => {
    return {
        id: null,
        name: '',
        permissions:[]
    }
};

const model = reactive(initialStates());

const validation_errors = ref({});

const rules = computed(() => ({
    name: { required: helpers.withMessage('Role is required', required) },
}));

const v$ = useVuelidate(rules, model);


const closeDrawer = () => {
    Object.assign(model,initialStates())
    v$.value.$reset();
    validation_errors.value = {}
    emit('close',false);
};

const handleSubmit = async () => {
    const result = await v$.value.$validate();

if(result){
    store.dispatch('role/updateOrCreate', model).then(() => {
        store.dispatch('notification/showSuccessNotification', { message: 'Saved Successfully' }, { root: true });
        store.dispatch('getApp')
        closeDrawer()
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

};
watch(() => props.selectedRole, (newVal) => {
        if (newVal?.id) {
            Object.assign(model, {...newVal,
                permissions: newVal?.permissions.map((permission,key) => ({
                   ...permission,
                    value: true
                }))
            });
            permissions?.map((permission) => {
                permission.value = newVal?.permissions.some((p) => p.name === permission.name)
            })
        }
    }, { immediate: true });

const groupedPermissions = computed(() => {
    const groups = permissions.reduce((acc, permission) => {
        if (!acc[permission.group_name]) {
            acc[permission.group_name] = {
                group_name: permission.group_name,
                permissions: [],
                isChecked: false,
            };
        }
        acc[permission.group_name].permissions.push(permission);
        return acc;
    }, {});

    return Object.values(groups);
});

const toggleGroupExpansion = (index) => {
    isExpanded.value = isExpanded.value === index ? null : index;
};


const toggleGroupPermission = (index) => {
    const group = groupedPermissions.value[index];
    group.isChecked = !group.isChecked;

    group.permissions.forEach((permission) => {
        permission.value = group.isChecked;
    });
};


const updatePermission = (permission, permissionIndex) => {
    permission.value = !permission.value;
    if (permission.value) {
        model.permissions.push(permission);
    } else {
        model.permissions = model.permissions.filter((p) => p.name !== permission.name);
    }
};

function toggleSelectAll(group) {
    const allSelected = group.permissions.every(permission => permission.value);
    group.permissions.forEach(permission => {
        permission.value = !allSelected;
        if (permission.value) {
            if (!model.permissions.some(p => p.name === permission.name)) {
                model.permissions.push(permission);
            }
        } else {
            model.permissions = model.permissions.filter(p => p.name !== permission.name);
        }
    });
}
const checkPermission = inject('checkPermission')
const saveButtonRef = ref();

watch(()=>props.open,  (newVal,oldVal)=>{
    const hasCreatePermission = checkPermission('create-roles');
    const hasEditPermission = checkPermission('edit-roles');
    const hasRole = props.selectedRole;
    if (newVal) {
        if (hasCreatePermission && hasEditPermission) {
            saveButtonRef.value = true;
        }
        else if (hasCreatePermission && (typeof hasRole ==='object' ? Object.keys(hasRole).length === 0 : !hasRole)  ) {
            saveButtonRef.value = true;
        }
        else if (hasEditPermission && (typeof hasRole ==='object' ? Object.keys(hasRole).length > 0 : hasRole)) {
            saveButtonRef.value = true;
        }
        else {
            saveButtonRef.value = false;
        }
    }

})
</script>
