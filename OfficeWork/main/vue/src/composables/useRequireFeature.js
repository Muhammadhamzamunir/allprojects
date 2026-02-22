// src/composables/useRequireFeature.js
import { computed, watch } from 'vue'
import { useStore } from 'vuex'
import { useRouter, useRoute } from 'vue-router'

export function useRequireFeature(feature) {
    const store  = useStore()
    const router = useRouter()
    const route  = useRoute()

    // reactive reference to your packageFeatures array
    const features = computed(() => store.state.packageFeatures.data)

    // check fn
    function check() {
        if (!features.value.includes(feature)) {
            // only redirect if we're actually on a route that needs this feature
            // (optional; if you want it always to fire, drop the meta-check)
            const req = route.meta.requiredFeature
            if (!req || req === feature) {
                router.push({ name: 'Dashboard' })
            }
        }
    }

    watch(
        features,
        () => { check() },
        { immediate: true, deep: true }
    )
}
