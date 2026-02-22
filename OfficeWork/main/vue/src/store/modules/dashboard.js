import axiosClient from "../../axios.js";
const state = {
    isLoading: false,
    data: [],
};

const mutations = {
    setStatistics: (state, data) => {
        state.data = data
    }
};

const actions = {
    getStatistics({commit},{url = null} = {}) {
        url = url || '/statistics'
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(url)
            .then( res => {
                commit('setStatistics', res.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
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
