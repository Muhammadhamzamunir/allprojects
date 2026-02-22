// directives/hasGroupPermission.js

import store from "../store/index.js";
import { watch } from "vue";

export default {
    mounted(el, binding) {
        checkPermissions(el, binding);
        watch(() => store.state.permissions.data, (newPermissions) => {
                checkPermissions(el, binding);
            }
        );
    }
};


function checkPermissions(el, binding) {
    if (!binding.value) {
        return;
    }
    const permissions = store.state.permissions.data;
    if (permissions && permissions.length > 0) {
        const hasPermission = permissions.some(p => p.group_name === binding.value);
        el.style.display = hasPermission ? '' : 'none';
    } else {
        el.style.display = 'none';
    }
}
