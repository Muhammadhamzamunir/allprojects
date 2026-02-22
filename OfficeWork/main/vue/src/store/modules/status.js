import axiosClient from "../../axios.js";
import store from "../index.js";

const state = {
    loading: false,
    data: [],
    status: {},
    meta: [],
};

const mutations = {
    set: (state, status) => {
        state.status = status.data;
    },
    save: (state, status) => {
        store.state.statusGroup.data = store.state.statusGroup.data.map(group =>
            group.id === status.data.status_group_id ? {
                ...group,
                statuses: [...group.statuses, status.data]
            } : group
        );
    },
    update: (state, status) => {
        store.state.statusGroup.data = store.state.statusGroup.data.map(group =>
            group.id === status.data.status_group_id ? {
                ...group,
                statuses: group.statuses.map(s =>
                    s.id === status.data.id ? {...s, ...status.data} : s
                )
            } : group
        );
    },
    delete: (state, status) => {
        store.state.statusGroup.data = store.state.statusGroup.data.map(group => {
            const index = group.statuses.findIndex(s => s.id === status.id);
            if (index !== -1) {
                return {
                    ...group,
                    statuses: [
                        ...group.statuses.slice(0, index),
                        ...group.statuses.slice(index + 1)
                    ]
                };
            }
            return group;
        });
    }
};

const actions = {
    get({commit},{url = null} = {}) {
        url = url || '/statuses'
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(url)
            .then( res => {
                commit('set', res.data)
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
            response = axiosClient.put(`/statuses/${payload.id}`, payload)
                .then( res => {
                    commit('update', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/statuses', payload)
                .then( res => {
                    commit('save', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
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
