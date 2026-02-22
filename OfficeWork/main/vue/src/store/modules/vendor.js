import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
    vendor: {},
    meta: [],
    balances: [],
    preferences: {}
};

const mutations = {
    setVendors: (state, data) => {
        if(data.meta){
            state.data = data.data;
            state.meta = data.meta;
            state.preferences = data.preferences;
        }else{
            state.data = data.data;
        }
    },
    setVendor: (state, data) => {
        state.vendor = data.data;
    },
    saveVendor: (state, data) => {
        state.data = [data.data, ...state.data];
    },
    updateVendor : (state, updatedData) => {
        state.data = state.data.map((data) => {
            if (data.id === updatedData.data.id) {
                return { ...data, ...updatedData.data };
            }
            return data;
        });
        state.vendor = updatedData.data
    },
    setBalances: (state, data) => {
        state.balances = data;
    },
    deleteVendor: (state, id) => {
        state.data = state.data.filter(item => item.id !== id);
    },
};

const actions = {
    getVendors({commit},{url = null} = {}) {
        url = url || '/vendors'
        return axiosClient.get(url)
            .then( res => {
                commit('setVendors', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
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
    setBalances: ({commit}, data) => {
        commit('setBalances', data)
    },
    createORUpdate({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/vendors/${payload.id}`, payload)
                .then( res => {
                    commit('updateVendor', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/vendors', payload)
                .then( res => {
                    commit('saveVendor', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
    },
    getVendor({commit}, id){
        return axiosClient.get(`/vendors/${id}`)
            .then( res => {
                commit('setVendor', res.data)
                return res;
            }).catch( (error) => {
                throw error;
            })
    },

    deleteVendor({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.delete(`/vendors/${id}`)
            .then( res => {
                commit('deleteVendor', id);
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
