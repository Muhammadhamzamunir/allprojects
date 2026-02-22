import axiosClient from "../../axios.js";
import store from "../index.js";

const state = {
    loading: false,
    data: [],
    meta: {},
    preferences: {},
    workorder_invoices: []
};


const mutations = {
   setInvoices: (state, data) => {
       if(data.meta){
           state.data = data.data;
           state.meta = data.meta;
           state.preferences = data.preferences
       }else{
           state.data = data.data;
       }
   },

    saveInvoice: (state, invoice) => {
        state.data = [...state.data, invoice.data];
        state.workorder_invoices = [...state.workorder_invoices, invoice.data];
    },
    updateInvoice: (state, invoice) => {
        state.data = state.data.map(i => {
            if(i.id === invoice.data.id){
                return invoice.data
            }
            return i;
        });
        state.workorder_invoices = state.workorder_invoices.map(i => {
            if(i.id === invoice.data.id){
                return invoice.data
            }
            return i;
        });
    },
    setWorkorderInvoices: (state, data) => {
        state.workorder_invoices = data.data;
    },
    SET_LOADING(state, loading) {
        state.loading = loading;
    },
    clearInvoices(state) {
        state.data = [];
        state.meta = {};
        state.preferences = {};
        state.workorder_invoices = [];
    }
};

const actions = {
    getInvoices({commit}, {url = null} = {}) {
        url = url || '/invoices'
        return axiosClient.get(url)
            .then(res => {
                commit('setInvoices', res.data)
                return res;
            }).catch(error => {
                throw error;
            })
    },
    getWorkorderInvoices({commit}, {url}){
        commit('SET_LOADING', true);
        return axiosClient.get(url)
            .then(res => {
                commit('setWorkorderInvoices', res.data)
                return res;
            }).catch(error => {
                throw error;
            }).finally(() => {
                commit('SET_LOADING', false);
            })
    },
    createInvoice({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/invoices/${payload.id}`, payload)
                .then( res => {
                    commit('updateInvoice', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/invoices', payload)
                .then( res => {
                    commit('saveInvoice', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
    },
    clearInvoices({commit}){
        commit('clearInvoices');
    }
};

const getters = {
    isLoading: (state) => state.loading,
    invoices: (state) => state.data,
    invoiceMeta: (state) => state.meta,
    invoicePreferences: (state) => state.preferences,
    workorder_invoices: (state) => state.workorder_invoices,
};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
    getters
};
