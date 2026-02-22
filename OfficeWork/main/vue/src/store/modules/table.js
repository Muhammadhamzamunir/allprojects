import axiosClient from "../../axios.js";
import store from "../index.js";

const state = {
    loading: false,
    data: [],
    status: {},
    meta: [],
};

const mutations = {
    set: (state, data) => {
    if(data.table_name === 'work_orders'){
        store.state.workorder.preferences = data;
    }
    },
    save: (state, status) => {

    },
    update: (state, status) => {

    },
    delete: (state, status) => {

    }
};

const actions = {
    get({commit, dispatch}, {url = null} = {}){
        url = url || '/table-preferences'
        return axiosClient.get(url)
            .then( res => {
                commit('set', res.data?.preferences)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    store({commit}, payload){
        let response;
        // commit('app/SetIsLoading', true, { root: true })
            response = axiosClient.post('/table-preferences', payload)
                .then( res => {
                    // commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    // commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });

        return response;
    },
    storeDisplaySetting({commit}, payload){
        let response;
        // commit('app/SetIsLoading', true, { root: true })
        response = axiosClient.post('/table-preferences-metadata', payload)
            .then( res => {
                // commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                // commit('app/SetIsLoading', false, { root: true })
                throw error;
            });

        return response;
    },
    delete({commit},payload) {
        commit('app/SetIsLoading', true, { root: true })
        return  axiosClient.delete(`/statuses/${payload.id}`, payload)
            .then( res => {
                commit('delete', payload)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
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
