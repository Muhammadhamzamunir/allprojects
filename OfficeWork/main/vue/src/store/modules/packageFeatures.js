

const state = {
    data: [],
};

const mutations = {
    setPackageFeatures: (state, feature) => {
        state.data = feature;
    },
};

const actions = {
    setPackageFeatures({ commit }, feature) {
        commit('setPackageFeatures', feature);
    },
    hasPackageFeatures(state, feature) {
        return state.data.some(p => p.name === feature);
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
