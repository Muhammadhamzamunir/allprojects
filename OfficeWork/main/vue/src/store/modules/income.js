import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
};

const mutations = {
    setIncomes: (state, data) => {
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
    getIncomes({commit},{url = null} = {}) {
        url = url || '/incomes'
        return axiosClient.get(url)
            .then( res => {
                commit('setIncomes', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    createORUpdate({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/incomes/${payload.id}`, payload)
                .then( res => {
                    commit('app/SetIsLoading', false, { root: true })
                    // commit('updatePurchaseOrders', res.data)
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/incomes', payload)
                .then( res => {
                    // commit('savePurchaseOrders', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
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
