import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
    meta: [],
    preferences: {}
};

const mutations = {
    setBuyBacks: (state, data) => {
        if(data.meta){
            state.data = data.data;
            state.meta = data.meta;
            state.preferences = data.preferences
        }else{
            state.data = data.data;
        }
    },
    updateBuyBack: (state, data) => {
        state.data = state.data.map( item => {
            if(item.id === data.data.id){
                return data.data
            }
            return item
        })
    },
    saveBuyBack: (state, order) => {
        state.data = [order.data, ...state.data];
    },
    
    deleteBuyBack: (state, id) => {
        state.data = state.data.filter( item => item.id !== id)
    }
};

const actions = {
    getBuyBacks({commit},{url = null} = {}) {
        url = url || '/refurbishes'
        return axiosClient.get(url)
            .then( res => {
                commit('setBuyBacks', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    getGRN({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(`/buy-back/${id}`)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                commit('saveBuyBack', res.data)
                return res;
            }).catch( (error) => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            })
    },
    createORUpdate({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/buy-back/${payload.id}`, payload)
                .then( res => {
                    commit('app/SetIsLoading', false, { root: true })
                    commit('updateBuyBack', res.data)
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/buy-back', payload)
                .then( res => {
                    commit('saveBuyBack', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
    },
    deleteBuyBack({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.delete(`/buy-back/${id}`)
            .then( res => {
                commit('deleteBuyBack', id)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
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
