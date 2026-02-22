import { useStore } from 'vuex';

export function usePermissions() {
    const store = useStore();

    const can = (permission) => {
        return store.getters['hasPermission'](permission);
    };

    const hasRole = (roleName) => {
        return store.getters['hasRole'](roleName);
    };

    return { can, hasRole };
}
