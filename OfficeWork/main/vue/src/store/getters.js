export default {
    getStatusClass: (state) => (inventory) => {
        const status = inventory.inventory_item[0].branch_inventory[0].status;
        return [
            'inline-block h-2 w-2 flex-shrink-0 rounded-full',
            status === 'in stock' ? 'bg-green-400' : (status === 'out of stock' ? 'bg-red-200' : 'bg-gray-200')
        ];
    },
    hasPermission: (state) => (permissionName) => {
        console.log(state.user.data.role.permissions, permissionName)
        return state.user.data.role.permissions.some(
            (permission) => permission.name === permissionName
        );
    },
    hasRole: (state) => (roleName) => {
        return state.app.roles.some((role) => role.name === roleName);
    },
};
