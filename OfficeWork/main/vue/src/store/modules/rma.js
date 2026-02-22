import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
    tax: {},
    meta: [],
    preferences: {}
};

const mutations = {
    setRMAs: (state, data) => {
        if(data.meta){
            state.data = data.data;
            state.meta = data.meta;
            state.preferences = data.preferences
        }else{
            state.data = data.data;
        }
    },
    updateRMA: (state, data) => {
        state.data = state.data.map( item => {
            if(item.id === data.data.id){
                return data.data
            }
            return item
        })
    },
    saveRMA: (state, discount) => {
        state.data = [discount.data, ...state.data];
    },
    deleteRMA: (state, id) => {
        state.data = state.data.filter(item => item.id !== id);
    }
};

const actions = {
    getRMAs({commit},{url = null} = {}) {
        url = url || '/rmas'
        return axiosClient.get(url)
            .then( res => {
                commit('setRMAs', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    createRMA({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/rmas/${payload.id}`, payload)
                .then( res => {
                    commit('app/SetIsLoading', false, { root: true })
                    commit('updateRMA', res.data)
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/rmas', payload)
                .then( res => {
                    commit('saveRMA', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
    },
    deleteRMA({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.delete(`/rmas/${id}`)
            .then( res => {
                commit('deleteRMA', id);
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
