<template>
    <div class="mt-2">
        <MultiSelectTagInputWithId title="Service Detail" :dontShowtitle="true" :data="services" :activeItemsList="value" @selectedItems="selectedServices" @removeItem="removeServicesFromList"/>
    </div>
</template>

<script setup>
import { computed } from 'vue'
import MultiSelectTagInputWithId from "../../MultiSelectTagInputWithId.vue";
import store from "../../../../store/index.js";
const services = computed(() => store.state.inventory.data.filter((item) => item.type === 'service'));
const props = defineProps({
    context: { type: Object, required: true }
})

function selectedServices(issues){
    props.context.node.input(issues)
}
function removeServicesFromList(updatedList){
    props.context.node.input(updatedList)
}

const value = computed({
    get() {
        return props.context._value || []
    },
    set(val) {
        props.context.node.input(val)
    }
})
</script>
