<template>
  <teleport to="body">
    <transition
      enter-active-class="duration-200 ease-out"
      enter-from-class="opacity-0 -translate-y-4 scale-95"
      enter-to-class="opacity-100 translate-y-0 scale-100"
      leave-active-class="duration-150 ease-in"
      leave-from-class="opacity-100 translate-y-0 scale-100"
      leave-to-class="opacity-0 -translate-y-4 scale-95"
    >
      <div
        v-if="internalShow"
        class="fixed top-20 inset-x-0 z-[9999] flex justify-center pointer-events-none"
      >
        <div class="pointer-events-auto">
          <div class="flex items-center gap-3 rounded-xl bg-white px-5 py-3 shadow-lg ring-1 ring-black/10">
            <!-- indigo spinner -->
            <svg class="h-5 w-5 animate-spin text-indigo-600" viewBox="0 0 24 24" fill="none">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
              <path class="opacity-75" fill="currentColor"
                d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
            </svg>
            <span class="text-sm font-medium text-gray-900">
              {{ text }}
            </span>
          </div>
        </div>
      </div>
    </transition>
  </teleport>
</template>

<script setup>
import {computed, ref, watch} from 'vue'
import notification from "../../store/modules/notification.js";
import store from "../../store/index.js";

const show = computed(() => store.state.app.showToastNotification);
const props = defineProps({
  show: { type: Boolean, default: false },
  text: { type: String, default: 'Saving…' },
  minVisible: { type: Number, default: 500 } // Minimum time (ms) the toast should be visible
})

const internalShow = ref(false)
let visibleSince = 0
let hideTimeout = null

watch(
  () => show.value,
  (val) => {
    if (val) {
      internalShow.value = true
      visibleSince = Date.now()
      if (hideTimeout) {
        clearTimeout(hideTimeout)
        hideTimeout = null
      }
    } else {
      const elapsed = Date.now() - visibleSince
      const remaining = props.minVisible - elapsed
      if (remaining > 0) {
        hideTimeout = setTimeout(() => {
          internalShow.value = false
          hideTimeout = null
        }, remaining)
      } else {
        internalShow.value = false
      }
    }
  },
  { immediate: true }
)
</script>
