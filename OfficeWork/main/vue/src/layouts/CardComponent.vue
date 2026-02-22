<template>
    <div class="rounded-lg bg-gray-50 shadow-sm ring-1 ring-gray-900/5">
        <dl class="flex flex-wrap">
            <slot></slot>
        </dl>
    </div>
</template>

<script>
import {defineComponent} from "vue";
import {
} from "@heroicons/vue/20/solid/index.js";

export default defineComponent({
    components: {}
})
</script>
