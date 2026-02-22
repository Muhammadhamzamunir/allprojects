
<template>
    <div>
        <label :for="name" class="block text-sm font-semibold leading-6 text-gray-900">{{ label }} <span v-if="isRequired===true" class="text-red-600 text-[15px]">*</span></label>
        <div class="mt-2.5">
            <div class="relative mt-2 rounded-md shadow-sm ">
                <input :required="!!isRequired"
                       :type="type"
                       :name="name"
                       :id="id"
                       :value="modelValue"
                       @input="$emit('update:modelValue', $event.target.value)"
                       :class="[validationError ? 'text-red-900 ring-red-300 placeholder:text-red-300 focus:ring-red-500' : 'text-gray-900 ring-gray-300 placeholder:text-gray-400 focus:ring-indigo-600', 'block w-full rounded-md border-0 py-1.5', icon ? 'pl-10' : 'pl-3', 'ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6']"
                       :placeholder="placeholder"
                       v-intl-tel-input
                />
                <div v-if="validationError" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                    <ExclamationCircleIcon class="h-5 w-5 text-red-500" aria-hidden="true" />
                </div>
            </div>
            <template v-if="validationError">
                <p class="mt-2 text-sm text-red-600">{{ validationError }}</p>
            </template>
        </div>
    </div>
</template>

<script setup>
import { ExclamationCircleIcon} from "@heroicons/vue/24/solid";
const props = defineProps({
    modelValue: {
        type: [String, Number, null],
        required: true
    },
    type: {
        type: String,
        default: 'text' // Default type is text
    },
    name: {
        type: String,
        required: true
    },
    id: {
        type: String,
        required: true
    },
    label: {
        type: String,
        required: true
    },
    placeholder: {
        type: String,
        default: ''
    },
    validationError: {
        type: String,
        default: ''
    },
    icon: {
        default: null
    },
    isRequired:{
        default:false
    }
});

defineEmits(['update:modelValue']);
</script>

