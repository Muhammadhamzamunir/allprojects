
<template>
    <div>
        <label :for="name" class="block text-sm font-medium leading-6 text-gray-900">{{ label }} <span v-if="isRequired===true" class="text-red-600 text-[15px]">*</span></label>
        <div class="mt-2.5">
            <div class="relative mt-2 rounded-md shadow-sm">
                <!-- Render icon if provided -->
                <div v-if="icon" class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                    <component :is="icon" class="h-5 w-5 text-gray-400" aria-hidden="true" />
                </div>
                <input :disabled="isDisabled"
                       :type="type"
                       :name="name"
                       :value="modelValue"
                       @input="$emit('update:modelValue', $event.target.value)"
                       :class="[clientHasErrors || hasErrors ? 'text-red-900 ring-red-300 placeholder:text-red-300 focus:ring-red-500' : 'text-gray-900 ring-gray-300 placeholder:text-gray-400 focus:ring-indigo-600', 'block w-full rounded-md border-0 py-1.5', icon ? 'pl-10' : 'pl-3', 'ring-1 ring-inset focus:ring-2 focus:ring-inset sm:text-sm sm:leading-6', isDisabled ? 'bg-gray-100' : '']"
                       :placeholder="placeholder" />
                <div v-if="clientHasErrors || hasErrors" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                    <ExclamationCircleIcon class="h-5 w-5 text-red-500" aria-hidden="true" />
                </div>
            </div>
            <template v-if="clientHasErrors || hasErrors">
                <p v-for="error in validationErrors" :key="error" class="mt-2 text-sm text-red-600">{{ error }}</p>
                <p v-for="error in clientValidationErrors" :key="error" class="mt-2 text-sm text-red-600">{{ error.$message }}</p>
            </template>
        </div>
    </div>
</template>

<script setup>
import { computed} from 'vue';
import { ExclamationCircleIcon} from "@heroicons/vue/24/solid";

const props = defineProps({
    modelValue: {
        type: [String, Number, null],
        required: true
    },
    type: {
        type: String,
        default: 'text'
    },
    name: {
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
    icon: {
        default: null
    },
    isRequired:{
        default:false
    },
    isDisabled:{
        default:false
    },
    validationErrors: {
        type: Array,
        default: () => []
    },
    clientValidationErrors: {
        type: Array,
        default: () => []
    }
});

const hasErrors = computed(() => props.validationErrors && props.validationErrors.length > 0);
const clientHasErrors = computed(() => props.clientValidationErrors && props.clientValidationErrors.length > 0);

defineEmits(['update:modelValue']);
</script>

