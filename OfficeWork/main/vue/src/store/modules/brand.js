import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
    tax: {},
    meta: [],
    preferences: {}
};

const mutations = {
    setBrands: (state, data) => {
        if(data.meta){
            state.data = data.data;
            state.meta = data.meta;
            state.preferences = data.preferences
        }else{
            state.data = data.data;
        }
    },
    updateBrand: (state, data) => {
        state.data = state.data.map( item => {
            if(item.id === data.data.id){
                return data.data
            }
            return item
        })
    },
    saveBrand: (state, discount) => {
        state.data = [discount.data, ...state.data];
    },
    deleteBrand: (state, id) => {
        state.data = state.data.filter(item => item.id !== id);
    }
};

const actions = {
    getBrands({commit},{url = null} = {}) {
        url = url || '/brands'
        return axiosClient.get(url)
            .then( res => {
                commit('setBrands', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    createBrand({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/brands/${payload.id}`, payload)
                .then( res => {
                    commit('app/SetIsLoading', false, { root: true })
                    commit('updateBrand', res.data)
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/brands', payload)
                .then( res => {
                    commit('saveBrand', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
    },
    deleteBrand({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.delete(`/brands/${id}`)
            .then( res => {
                commit('deleteBrand', id);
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
