import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
};

const mutations = {
    setEmployees: (state, data) => {
        state.data = data;
    },
};

const actions = {
    getEmployees({commit}, {url = null} = {}) {
        url = url || '/employees'
        return axiosClient.get(url)
            .then( res => {
                commit('setEmployees', res?.data)
                return res;
            })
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
