import axiosClient from "../../axios.js";
import store from "../index.js";
const state = {
    loading: false,
    data: [],

};

const mutations = {
    set: (state, data) => {
        state.data = data;
    },
    removeUsedLocation : (state, data) => {
        state.data = state.data.filter(item => item.id !== data.id);
    },
};

const actions = {
    get: async ({commit}) => {
        commit('app/SetIsLoading', true, {root: true})
        const url = '/asset-locations';
        return axiosClient.get(url)
            .then(res => {
                commit('set', res.data)
                commit('app/SetIsLoading', false, {root: true})
                return res;
            }).catch(error => {
                commit('app/SetIsLoading', false, {root: true})
                throw error;
            })
    },
    removeUsedLocation : ({commit},data) => {
        store.commit('asset_locations/removeUsedLocation', data)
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
