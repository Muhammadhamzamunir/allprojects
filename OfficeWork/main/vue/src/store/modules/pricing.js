import axiosClient from "../../axios.js";

const state = {
    isLoading: false,
    data: [],
};

const mutations = {
    setPricing: (state, data) => {
        state.data = data;
    },
};

const actions = {
    getPricing({commit},{url = null} = {}) {
        url = url || '/subscription-packages'
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(url)
            .then( res => {
                commit('setPricing', res.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    subscriptionCheckout({commit}, payload){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.post(`/subscription-checkout`, payload)
            .then( res => {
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
