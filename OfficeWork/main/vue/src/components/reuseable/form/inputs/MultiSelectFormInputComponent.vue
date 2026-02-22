<template>
    <div class="mt-2">
        <MultiSelectTagInputWithId title="" :dontShowtitle="true" :data="context.data" :activeItemsList="value" @selectedItems="selectedIssues" @removeItem="removeIssuesFromList"/>
    </div>
</template>

<script setup>
import { computed } from 'vue'
import MultiSelectTagInputWithId from "../../MultiSelectTagInputWithId.vue";
const props = defineProps({
    context: { type: Object, required: true }
})

function selectedIssues(issues){
    props.context.node.input(issues)
}
function removeIssuesFromList(updatedList){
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
