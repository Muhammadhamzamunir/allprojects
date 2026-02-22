import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
    purchase_order : null,
    tax: {},
    meta: [],
    grn: {},
    preferences: {}
};

const mutations = {
    setPurchaseOrders: (state, data) => {
        if(data.meta){
            state.data = data.data;
            state.meta = data.meta;
            state.preferences = data.preferences;
        }else{
            state.data = data.data;
        }
    },
    setPurchaseOrder: (state, data)=>{
        state.purchase_order = data.data;
    },
    setGRN: (state, data)=>{
        state.grn = data.data;
    },
    updatePurchaseOrders: (state, data) => {
        state.data = state.data.map( item => {
            if(item.id === data.data.id){
                return data.data
            }
            return item
        })
    },
    savePurchaseOrders: (state, order) => {
        state.data = [order.data, ...state.data];
    },
    updateGRNs: (state, data) => {
        state.purchase_order = {
            ...state.purchase_order,
            grn_purchase_order_items : [
                    ...state.purchase_order.grn_purchase_order_items,
                     ...data.data
            ]
        }
    },
    updateExpense: (state, data) => {
        state.purchase_order = {
            ...state.purchase_order,
            expenses : [
                ...state.purchase_order.expenses,
                data
            ]
        }
    }
};

const actions = {
    get({commit},{url = null} = {}) {
        url = url || '/purchase-orders'
        return axiosClient.get(url)
            .then( res => {
                commit('setPurchaseOrders', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    getPurchaseOrder({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(`/purchase-orders/${id}`)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                commit('setPurchaseOrder', res.data)
                return res;
            }).catch( (error) => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            })
    },
    getGRN({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(`/grns/${id}`)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                commit('setGRN', res.data)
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
            response = axiosClient.put(`/purchase-orders/${payload.id}`, payload)
                .then( res => {
                    commit('app/SetIsLoading', false, { root: true })
                    commit('updatePurchaseOrders', res.data)
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/purchase-orders', payload)
                .then( res => {
                    commit('savePurchaseOrders', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
    },
    createGroupOrder({commit}, payload){
        commit('app/SetIsLoading', true, { root: true })
        return  axiosClient.post('/group-order/purchase-orders', payload)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
            commit('app/SetIsLoading', false, { root: true })
            throw error;
        });
    },

    createPosting({commit}, payload){
        commit('app/SetIsLoading', true, { root: true })
        return  axiosClient.post('/group-order/purchase-orders', payload)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
            commit('app/SetIsLoading', false, { root: true })
            throw error;
        });
    },

    createGRN({commit}, payload){

        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.post('/grns', payload)
            .then( res => {
                commit('updateGRNs', res.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });

    },
    updateExpense({commit}, payload){
        commit('updateExpense', payload)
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
