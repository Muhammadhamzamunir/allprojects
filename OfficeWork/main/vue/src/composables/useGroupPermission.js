import { computed, watch } from 'vue';
import { useStore } from 'vuex';
import { useRouter, useRoute } from 'vue-router';

export async function useGroupPermission(group) {
    const store = useStore();
    const router = useRouter();
    const route = useRoute();

    const user = computed(() => store.state?.user?.data || null);
    const permissions = computed(() => store.state.permissions.data || []);

    // If user data not loaded yet, fetch it
    if (!user.value) {
        try {
            await store.dispatch('getApp'); // fetch user + app data

            await new Promise(resolve => {
                watch(
                    user,
                    (val, oldVal, onInvalidate) => {
                        if (val) {
                            resolve();
                            // cleanup watcher safely
                            onInvalidate(() => {});
                        }
                    },
                    { immediate: true }
                );
            });
        } catch (err) {
            console.error('Failed to load app/user data:', err);
            router.push({ name: 'Login' });
            return false;
        }
    }

    // Check permissions
    const hasPermission = permissions.value.some(p => p.group_name === group);

    if (!hasPermission) {
        const req = route.meta.requiredGroup;
        if (!req || req === group) {
            router.push({ name: 'NotFound' });
        }
        return false;
    }

    return true;
}
