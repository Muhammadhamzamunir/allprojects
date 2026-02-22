import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
    meta: {},
    preferences: {},
    actions: []
};

const mutations = {
    set: (state, data) => {
        state.data = data.data;
        state.meta = data.meta;
        state.preferences = data.preferences;
    }
};

const actions = {

    getAll({commit},{url = null} = {}) {
        url = url || '/all/payrolls'
        return axiosClient.get(url)
            .then( res => {
                commit('set', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    accrues({commit}, payload) {
        return axiosClient.post('/accrues', payload)
            .then( res => {
                return res;
            }).catch( error => {
                throw error;
            });
    },
    calculatePayroll({commit}, payload) {
        return axiosClient.post('/calculate-payroll', payload)
            .then( res => {
                return res;
            }).catch( error => {
                throw error;
            });
    },
    get({commit},{url = null} = {}) {
        return axiosClient.get(url)
            .then( res => {
                commit('set', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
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
