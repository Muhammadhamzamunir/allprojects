

const state = {
    data: [],
};

const mutations = {
    setPermissions: (state, permission) => {
        state.data = permission;
    },
};

const actions = {
    setPermissions({ commit }, permission) {
        commit('setPermissions', permission);
    },
    hasPermission(state, permission) {
        return state.data.some(p => p.name === permission);
    }
};

const getters = {};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
    getters
};
