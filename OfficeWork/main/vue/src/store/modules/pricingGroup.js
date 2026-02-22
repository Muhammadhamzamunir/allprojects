import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
    tax: {},
    meta: [],
};

const mutations = {
    setPricingGroups: (state, data) => {
        if(data.meta){
            state.data = data.data;
            state.meta = data.meta;
        }else{
            state.data = data.data;
        }
    },
    setPricingGroup: (state, tax) => {
        state.tax = tax.data;
    },
    savePricingGroup: (state, discount) => {
        // state.data = [...state.data, discount.data];
    },
    updatePricingGroup: (state, tax) => {
        state.data = state.data.map( item => {
            if(item.id === tax.data.id){
                return tax.data
            }
            return item
        })
    },
    deleteGroup: (state, id) => {
        state.data = state.data.filter(item => item.id !== id);
    }
};

const actions = {
    getPricingGroups({commit},{url = null} = {}) {
        url = url || '/pricing-groups'
        return axiosClient.get(url)
            .then( res => {
                commit('setPricingGroups', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    createORUpdatePricingGroup({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/pricing-groups/${payload.id}`, payload)
                .then( res => {
                    commit('updatePricingGroup', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/pricing-groups', payload)
                .then( res => {
                    commit('savePricingGroup', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
    },
    getPricingGroup({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(`/pricing-groups/${id}`)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                commit('setPricingGroup', res.data)
                return res;
            }).catch( (error) => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            })
    },

    deletePricingGroup({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.delete(`/pricing-groups/${id}`)
            .then( res => {
                commit('deleteGroup', id);
                commit('app/SetIsLoading', false, { root: true })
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
