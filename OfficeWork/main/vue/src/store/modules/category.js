import axiosClient from "../../axios.js";
const state = {
    loading: false,
    data: [],
    category: {},
    meta: [],
};

const mutations = {
    setCategories: (state, data) => {
        if(data.meta){
            state.data = data.data;
            state.meta = data.meta;
        }else{
            state.data = data.data;
        }
    },
    setTax: (state, tax) => {
        state.tax = tax.data;
    },
    saveTax: (state, discount) => {
        state.data = [...state.data, discount.data];
    },
};

const actions = {
    getCategories({commit},{url = null} = {}) {
        url = url || '/inventory-categories'
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(url)
            .then( res => {
                commit('setCategories', res.data)
                commit('inventory/setCategories', res.data.data, { root: true })
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    deleteCategory({ commit }, id) {
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.delete(`/inventory-categories/${id}`)
            .then( res => {
                commit('setCategories', res.data)
                commit('inventory/setCategories', res.data.data, { root: true })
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
