import axiosClient from "../../axios.js";
import store from "../index.js";
const state = {
    loading: false,
    data: [],
    method: {},
    meta: [],
};

const mutations = {
    setAll: (state, data) => {
        if(data.meta){
            state.data = data.data;
            state.meta = data.meta;
        }else{
            state.data = data.data;
        }
    },
    set: (state, method) => {
        state.data = [ ...state.data, method.data];
        store.state.app.paymentMethods = [ ... store.state.app.paymentMethods, method.data];

    },
    update: (state, method) => {
        state.data = state.data.map(item => {
            if (item.id === method.data.id) {
                return { ...item, ...method.data };
            }
            return item;
        });
        store.state.app.paymentMethods = store.state.app.paymentMethods.map(item => {
            if (item.id === method.data.id) {
                return { ...item, ...method.data };
            }
            return item;
        });
    },
    remove: (state, id) => {
        state.data = state.data.filter(item => item.id !== id);
        store.state.app.paymentMethods =  store.state.app.paymentMethods.filter(item => item.id !== id);
    },
};

const actions = {
    getAll({commit},{url = null} = {}) {
        url = url || '/payment-methods'
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(url)
            .then( res => {
                commit('setAll', res.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    updateOrCreate({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/payment-methods/${payload.id}`, payload)
                .then( res => {
                    commit('update', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/payment-methods', payload)
                .then( res => {
                    commit('set', res.data)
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
        return axiosClient.get(`/payment-methods/${id}`)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                commit('setTax', res.data)
                return res;
            }).catch( (error) => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            })
    },

    delete({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.delete(`/payment-methods/${id}`)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                commit('remove', id)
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
