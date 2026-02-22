import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
    meta: [],
    preferences:{}
};

const mutations = {
    setBalances: (state, data) => {
        if(data.meta){
            state.data = data.data;
            state.meta = data.meta;
            state.preferences = data.preferences
        }else{
            state.data = data.data;
        }
    },

};

const actions = {
    getBalances({commit},{url = null} = {}) {
        url = url || '/balances'
        return axiosClient.get(url)
            .then( res => {
                commit('setBalances', res.data)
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
