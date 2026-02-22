import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
    tax: {},
    meta: [],
};

const mutations = {
    setTaxes: (state, data) => {
        if(data.meta){
            state.data = data.data;
            state.meta = data.meta;
        }else{
            state.data = data.data;
        }
    },
    setTax: (state, tax) => {
        state.tax = tax.data;
    },
    saveTax: (state, discount) => {
        state.data = [...state.data, discount.data];
    },
    updateTax: (state, tax) => {
        state.data = state.data.map( item => {
            if(item.id === tax.data.id){
                return tax.data
            }
            return item
        })
    }
};

const actions = {
    getTaxes({commit},{url = null} = {}) {
        url = url || '/taxes'
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(url)
            .then( res => {
                commit('setTaxes', res.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    createTax({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/taxes/${payload.id}`, payload)
                .then( res => {
                    commit('updateTax', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/taxes', payload)
                .then( res => {
                    commit('saveTax', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
    },
    getTax({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(`/taxes/${id}`)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                commit('setTax', res.data)
                return res;
            }).catch( (error) => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            })
    },

    deleteTax({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.delete(`/taxes/${id}`)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( (error) => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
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
