<template>
    <div v-if="isLoading" class="  bg-white bg-opacity-60 z-30 h-full w-full flex items-center justify-center">
        <div class="flex items-center" >
            <svg class="h-8 w-8 animate-spin text-indigo-600" viewBox="0 0 24 24" fill="none">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
              <path class="opacity-75" fill="currentColor"
                d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
            </svg>
        </div>
    </div>
</template>
<script setup>

const props = defineProps(['isLoading'])

</script>
