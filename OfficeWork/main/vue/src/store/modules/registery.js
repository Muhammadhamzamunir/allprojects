import axiosClient from "../../axios.js";
const state = {
    loading: false,
    data: [],
    registeriesByParentId: [],

};

const mutations = {
    set: (state, data) => {
        state.data = data.data;
    },
    setRegistryByParentId: (state, data) => {
        state.registeriesByParentId = data.data;
    },
    save: (state, registry) => {
        state.data = [registry.data, ...state.data];
    },
    update: (state, registry) => {
        state.data = state.data.map( (c) => {
            if(c.id === registry.data.id){
                return registry.data;
            }
            return c;
        })
    }
};

const actions = {
    getRegistery: async ({commit},  url = null) => {
        const URL = url ||'/registories';
        return axiosClient.get(URL)
            .then(res => {
                commit('set', res.data)
                return res;
            }).catch(error => {
                throw error;
            })
    },
    getRegisteryByParentId: async ({commit}, url = null) => {
         const URL = url ||'/registories';
        return axiosClient.get(URL)
            .then(res => {
                commit('setRegistryByParentId', res.data)
                commit('app/SetIsLoading', false, {root: true})
                return res;
            }).catch(error => {
                commit('app/SetIsLoading', false, {root: true})
                throw error;
            })
    },
    updateOrCreate({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/registories/${payload.id}`, payload)
                .then( res => {
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/registories', payload)
                .then( res => {

                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
    },
    deleteRegistry({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.delete(`/registories/${id}`)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                return res;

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
