import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
    formFields: [],
    meta: [],
};

const mutations = {
    setFormFields: (state, data) => {
        if(data.meta){
            state.data = data.data;
            state.meta = data.meta;
        }else{
            state.data = data.data;
        }
    },
    updateFormFields: (state, data) => {
        state.data = state.data.map((discount) => {
            if (data.data.id === discount.id) {
                return { ...discount, ...data.data };
            }
            return discount;
        });
    },

    setFormField: (state, field) => {
        state.formFields = field.data;
    },
    saveFormFields: (state, discount) => {
        state.data = [ ...state.data, discount.data];
    },
};

const actions = {
    getFormField({commit},{url = null} = {}) {
        url = url || '/customer-forms'
        return axiosClient.get(url)
            .then( res => {
                commit('setFormField', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    createOrUpdateFormFields({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/customer-forms/${payload.id}`, payload)
                .then( res => {
                    commit('updateFormFields', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{

            response = axiosClient.post('/customer-forms', payload)
                .then( res => {
                    commit('saveFormFields', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
    },
    getFormFields({commit}, id){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(`/customer-forms/${id}`)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                commit('setFormField', res.data)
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
