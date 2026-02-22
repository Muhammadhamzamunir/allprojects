import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
    meta: [],
};

const mutations = {
    setBaseSalaries: (state, data) => {
        if(data.meta){
            state.data = data.data;
            state.meta = data.meta;
        }else{
            state.data = data.data;
        }
    },

    saveBaseSalary: (state, data) => {
        state.data = [data.data, ...state.data];
    },
    updateBaseSalary : (state, updatedData) => {
        state.data = state.data.map((data) => {
            if (data.id === updatedData.data.id) {
                return { ...data, ...updatedData.data };
            }
            return data;
        });
    }
};

const actions = {

    getBaseSalaries({commit},{url = null} = {}) {
        url = url || '/base-salaries'
        return axiosClient.get(url)
            .then( res => {
                commit('setBaseSalaries', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    createORUpdate({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/base-salaries/${payload.id}`, payload)
                .then( res => {
                    commit('updateBaseSalary', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/base-salaries', payload)
                .then( res => {
                    commit('saveBaseSalary', res.data)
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
