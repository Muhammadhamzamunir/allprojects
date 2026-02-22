<template>
    <div class="py-4">
        <ItemOrServiceComponent :statusGroups="statusGroups"></ItemOrServiceComponent>
    </div>
     
</template>
<script setup>
import ItemOrServiceComponent from './ItemOrServiceComponent.vue';
const props = defineProps({
    statusGroups: Array
})
</script>