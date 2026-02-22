import { set } from "lodash";
import store from "../store/index.js";
import { watch } from "vue";

export default {
    mounted(el, binding) {
        checkPermissions(el, binding);
        watch(() => store.state.app.business_setting, (newPermissions) => {
                checkPermissions(el, binding);
            }
        );
         watch(() => store.state.permissions.data, (newPermissions) => {
                setTimeout(() => {
                    checkPermissions(el, binding);
                }, 100);
            }
        );
    }
};


function checkPermissions(el, binding) {
    if (!binding.value.feature) return;
    const UserPermissions = store.state.permissions.data;
    const businessSetting = store.state.app.business_setting;
    const hasGroupPermission = UserPermissions.some(p => p.group_name === binding.value.group_permission);
    const attrValue = businessSetting?.[binding.value.feature];

    if (binding.value.feature === 'repair_only_mode' && binding.value.group_permission) {
        // Show element if attrValue is false and hasGroupPermission is true
        el.style.display = (!attrValue && hasGroupPermission) ? '' : 'none';
    } else {
        // For other binding values, show if attrValue is false, hide if true
        el.style.display = !attrValue ? '' : 'none';
    }
}
