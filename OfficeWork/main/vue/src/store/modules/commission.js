import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
    meta: [],
    actions: []
};

const mutations = {
    setCommissions: (state, data) => {
        if(data.meta){
            state.data = data.data;
            state.meta = data.meta;
        }else{
            state.data = data.data;
        }
    },
   setActions: (state, data) => {
       state.actions = data.data
   },
    saveCommission: (state, data) => {
        state.data = [ ...state.data, data.data];
    },
    deleteCommission: (state, id) => {
        state.data = state.data.filter(item => item.id !== id);
    },
    updateCommission : (state, updatedData) => {
        state.data = state.data.map((data) => {
            if (data.id === updatedData.data.id) {
                return { ...data, ...updatedData.data };
            }
            return data;
        });
    }
};

const actions = {

    getActions({commit},{url = null} = {}) {
        url = url || '/actions'
        return axiosClient.get(url)
            .then( res => {
                commit('setActions', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    getCommissions({commit},{url = null} = {}) {
        url = url || '/commission-rules'
        return axiosClient.get(url)
            .then( res => {
                commit('setCommissions', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    createORUpdate({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/commission-rules/${payload.id}`, payload)
                .then( res => {
                    commit('updateCommission', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/commission-rules', payload)
                .then( res => {
                    commit('saveCommission', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
    },
    deleteCommission({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.delete(`/commission-rules/${id}`)
            .then( res => {
                commit('deleteCommission', id);
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( (error) => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            })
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
