<template>
    <div class="mt-2">
        <MultiSelectTagInput title="issues" :dontShowtitle="true" :data="accessories" :activeItemsList="value" @selectedItems="selectedAccessories" @removeItem="removeAccessoriesFromList"/>
    </div>
</template>

<script setup>
import { computed } from 'vue'
import MultiSelectTagInput from "../../MultiSelectTagInput.vue";
import store from "../../../../store/index.js";
const accessories = computed(() => store.state.accesssories.data)
const props = defineProps({
    context: { type: Object, required: true }
})

function selectedAccessories(item){
    props.context.node.input(item)
}
function removeAccessoriesFromList(updatedList){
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
