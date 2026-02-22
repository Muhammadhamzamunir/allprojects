
import axiosClient from "../../axios.js";


const state = {
    isLoading: false,
    data: [],
};

const mutations = {
    setOrderTypes: (state, data) => {
       state.data = data.data
    }

};

const actions = {
    getOrderTypes({commit, dispatch}, {url = null} = {}){
        url = url || '/order-types'
        return axiosClient.get(url)
            .then( res => {
                commit('setOrderTypes', res.data)
                return res;
            }).catch( error => {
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
