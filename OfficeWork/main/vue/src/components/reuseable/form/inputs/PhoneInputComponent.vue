<template>
    <div class="mt-2">
        <MazPhoneNumberInput
            v-model="value"
             size="sm" fetchCountry orientation="responsive" block
            :preferred-countries="['AU', 'FR', 'BE', 'DE', 'US', 'GB']"
            :ignored-countries="['AC']"
            class="w-full"
        />
    </div>
</template>

<script setup>
import {computed} from 'vue'
import MazPhoneNumberInput from 'maz-ui/components/MazPhoneNumberInput'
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
