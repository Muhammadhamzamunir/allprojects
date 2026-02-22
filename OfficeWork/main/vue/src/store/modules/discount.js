import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
    discount: {},
    meta: [],
};

const mutations = {
    setDiscounts: (state, data) => {
        if(data.meta){
            state.data = data.data;
            state.meta = data.meta;
        }else{
            state.data = data.data;
        }
    },
    updateDiscounts: (state, data) => {
        state.data = state.data.map((discount) => {
            if (data.data.id === discount.id) {
                return { ...discount, ...data.data };
            }
            return discount;
        });
    },

    setDiscount: (state, discount) => {
        state.discount = discount.data;
    },
    saveDiscount: (state, discount) => {
        state.data = [ ...state.data, discount.data];
    },
};

const actions = {
    getDiscounts({commit},{url = null} = {}) {
        url = url || '/discounts'
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(url)
            .then( res => {
                commit('setDiscounts', res.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    createDiscount({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/discounts/${payload.id}`, payload)
                .then( res => {
                    commit('updateDiscounts', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{

            response = axiosClient.post('/discounts', payload)
                .then( res => {
                    commit('saveDiscount', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
    },
    getDiscount({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(`/discounts/${id}`)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                commit('setDiscount', res.data)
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
