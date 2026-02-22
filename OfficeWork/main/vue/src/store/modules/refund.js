import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
    tax: {},
    meta: [],
    preferences: {}
};

const mutations = {
    setRefunds: (state, data) => {
        if(data.meta){
            state.data = data.data;
            state.meta = data.meta;
            state.preferences = data.preferences
        }else{
            state.data = data.data;
        }
    },
    updateRefund: (state, data) => {
        state.data = state.data.map( item => {
            if(item.id === data.data.id){
                return data.data
            }
            return item
        })
    },
    saveRefund: (state, discount) => {
        state.data = [discount.data, ...state.data];
    },
    deleteRefund: (state, id) => {
        state.data = state.data.filter(item => item.id !== id);
    }
};

const actions = {
    getRefunds({commit},{url = null} = {}) {
        url = url || '/refunds'
        return axiosClient.get(url)
            .then( res => {
                commit('setRefunds', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    createRefund({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/refunds/${payload.id}`, payload)
                .then( res => {
                    commit('app/SetIsLoading', false, { root: true })
                    commit('updateRefund', res.data)
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/refunds', payload)
                .then( res => {
                    commit('saveRefund', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
    },
    deleteRefund({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.delete(`/refunds/${id}`)
            .then( res => {
                commit('deleteRefund', id);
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
