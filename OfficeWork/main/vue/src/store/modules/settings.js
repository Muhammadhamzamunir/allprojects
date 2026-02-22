import axiosClient from "../../axios.js";
import store from "../index.js";

const state = {
    loading: false,
    data: [],
    business_branches: [],
};

const mutations = {
    setTaxes: (state, data) => {
        state.data = data;
    },
    saveQuote: (state, quote) => {
        const quotes = store.state.workorder.data.quotes;
        store.state.workorder.data.quotes = [...quotes, quote.data];
    },
    updateGeneralSettings: (state, settings) => {
        store.state.app.business_setting = settings.data
    },
    updateBusinessInformation: (state, business) => {
        store.state.app.business = business.data
    },
    setBranches: (state, branches) => {
        state.business_branches = branches.data;
    },
};

const actions = {
    updateGeneralSettings({commit}, payload){
        commit('app/SetIsLoading', true, { root: true })
        let business_settings_id = store.state.app.business_setting?.id ?? null;
        return axiosClient.put(`/business-settings/${business_settings_id}`, payload)
            .then( res => {
                commit('updateGeneralSettings', res.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    updateBusinessInformation({commit}, payload){
        commit('app/SetIsLoading', true, { root: true })
        let business_id = store.state.app.business.id ?? null;
        return axiosClient.put(`/business/${business_id}`, payload)
            .then( res => {
                commit('updateBusinessInformation', res.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    getBusinessInformation({commit}){
        commit('app/SetIsLoading', true, { root: true })
        let business = store.state.app.business ?? null;
        if(!business || !business.id){
         return commit('app/SetIsLoading', false, { root: true });
        }
        return axiosClient.get(`/business/${business.id}`)
            .then( res => {
                commit('updateBusinessInformation', res.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    getBranches({commit}) {
        return axiosClient.get('/business-branches')
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                commit('setBranches', res.data);
                return res.data;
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
