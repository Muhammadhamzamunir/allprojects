import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
    meta: [],
    preferences: {},
    stats: [],
};

const mutations = {
    set: (state, data) => {
        if(data.meta){
            state.meta = data.meta;
        }

        if(data.stats){
            state.stats = data.stats;
        }

        state.preferences = data.preferences;
        state.data = data.data;
    },

};

const actions = {
    get({commit},{url = null} = {}) {
        url = url || '/transactions'
        return axiosClient.get(url)
            .then( res => {
                commit('set', res.data)
                return res;
            }).catch( error => {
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
