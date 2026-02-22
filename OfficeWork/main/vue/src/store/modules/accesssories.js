import axiosClient from "../../axios.js";
const state = {
    loading: false,
    data: [],

};

const mutations = {

    set: (state, data) => {
        state.data = data.data;
    },
};

const actions = {
    getAccessories: async ({commit}) => {
        commit('app/SetIsLoading', true, {root: true})
        const url = '/accessories';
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
};

const getters = {};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
    getters
};
