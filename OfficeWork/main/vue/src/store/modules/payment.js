import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
    meta: {},
    preferences: {},
    stats: [],
    workorder_payments: []
};

const mutations = {
    setPayments: (state, data) => {
        if(data.meta){
            state.meta = data.meta;
        }

        if(data.stats){
            state.stats = data.stats;
        }

        state.preferences = data.preferences;
        state.data = data.data;
    },
    SET_LOADING(state, loading) {
        state.loading = loading;
    },
    setWorkOrderPayments: (state, data) => {
        state.workorder_payments = data.data;
    },

};

const actions = {
        getPayments({commit}, {url = null} = {}) {
        url = url || '/payment'
        return axiosClient.get(url)
            .then(res => {
                commit('setPayments', res.data)
                return res;
            }).catch(error => {
                throw error;
            })
    },
    getWorkOrderPayments({commit}, {url = null} = {}) {
        commit('SET_LOADING', true);
        url = url || '/workorder-payments'
        return axiosClient.get(url)
            .then(res => {
                commit('setWorkOrderPayments', res.data)
                return res;
            }).catch(error => {
                throw error;
            }).finally(() => {
                commit('SET_LOADING', false);
            })
    },

};

const getters = {
     isLoading: (state) => state.loading,
     workorder_payments: (state) => state.workorder_payments,
};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
    getters
};
