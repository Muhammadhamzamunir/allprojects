// directives/hasPermission.js

import store from "../store/index.js";
import { watch } from "vue";

export default {
    mounted(el, binding) {
        checkPermissions(el, binding);
        watch(() => store.state.packageFeatures.data, (newPermissions) => {
                checkPermissions(el, binding);
            }
        );
        watch(() => store.state.permissions.data, (newPermissions) => {
                checkPermissions(el, binding);
            }
        );
    }
};


function checkPermissions(el, binding) {
    if (!binding.value || !binding.value?.is_feature_check) return ;
    const permissions = store.state.packageFeatures.data;
    const UserPermissions = store.state.permissions.data;
    if (permissions && permissions.length > 0) {
        const hasPermission = permissions.some(p => p === binding.value.feature);
        let hasGroupPermission = true;
        if(binding.value.group_permission) {
             hasGroupPermission = UserPermissions.some(p => p.group_name === binding.value.group_permission);
        }
        el.style.display = hasPermission && hasGroupPermission ? '' : 'none';
    } else {
        el.style.display = 'none';
    }
}
