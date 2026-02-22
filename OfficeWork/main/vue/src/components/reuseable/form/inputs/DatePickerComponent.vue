<template>
    <div class="mt-2">
        <VueDatePicker v-model="value" time-picker-inline />
    </div>
</template>

<script setup>
import { computed } from 'vue'
import VueDatePicker from '@vuepic/vue-datepicker'

const props = defineProps({
    context: { type: Object, required: true }
})

const value = computed({
    get() {
        return props.context._value
    },
    set(val) {
        props.context.node.input(val)
    }
})
</script>
