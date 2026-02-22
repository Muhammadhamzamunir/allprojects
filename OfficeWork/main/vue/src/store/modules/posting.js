import axiosClient from "../../axios.js";
import store from "../index.js";

const state = {
    loading: false,
    data: [],
    meta: [],
    grn: {},
    preferences: {}
};

const mutations = {
    setPostings: (state, data) => {
        if(data.meta){
            state.data = data.data;
            state.meta = data.meta;
            state.preferences = data.preferences
        }else{
            state.data = data.data;
        }
    },

    updatePurchaseOrder: (state, data) => {
        store.state.purchaseOrder.purchase_order = {
            ...store.state.purchaseOrder.purchase_order,
            grn_purchase_order_items: store.state.purchaseOrder.purchase_order.grn_purchase_order_items.map( item => {

                if(item.grn.id === data.grn_id){
                    return {
                        ...item,
                        grn: {
                            ...item.grn,
                            status: 'posted'
                        }
                    }
                }else{
                    return item
                }
            })
        }
    },
    updatePosting: (state, data) => {
        state.data = state.data.map( item => {
            if(item.id === data.data.id){
                return data.data
            }
            return item
        })
    },
    savePosting: (state, order) => {
        state.data = [order.data, ...state.data];
    },

};

const actions = {
    get({commit},{url = null} = {}) {
        url = url || '/postings'
        return axiosClient.get(url)
            .then( res => {
                commit('setPostings', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    getPosting({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(`/postings/${id}`)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                commit('setPostings', res.data)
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
            response = axiosClient.put(`/postings/${payload.id}`, payload)
                .then( res => {
                    commit('app/SetIsLoading', false, { root: true })
                    commit('updatePosting', res.data)
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/postings', payload)
                .then( res => {
                    commit('savePosting', res.data)
                    if(payload.grn_id){
                        commit('updatePurchaseOrder',payload)
                    }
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
