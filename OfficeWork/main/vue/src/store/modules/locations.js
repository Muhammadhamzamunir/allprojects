import axiosClient from "../../axios.js";
import store from "../index.js";

const state = {
    loading: false,
    data: [],
    branch: {},
    meta: [],
};

const mutations = {
    set: (state, data) => {
        state.data = data;
    },
    save: (state, branch) => {
        store.state.app.business_branches = [branch.data, ...store.state.app.business_branches];
        // state.data = [...state.data, data];
    },
    update: (state, branch) => {
        store.state.app.business_branches = store.state.app.business_branches.map( (c) => {
            if(c.id === branch.data.id){
                return branch.data;
            }
            return c;
        })
        if(store.state.app.current_branch?.id === branch.data.id){
            store.state.app.current_branch = branch.data;
        }

        // const index = state.data.findIndex(item => item.id === branch.data.id);
        // state.data[index] = branch.data;
        // state.user = data;
    },
    setApp: (state, data) => {
        store.state.user.data = data.user;
        store.state.business = data.business;
        store.state.branch = data.current_branch;
        store.state.register = data.register;
    }
};

const actions = {
    get({commit}) {
        return axiosClient.get('/business-branches')
            .then(({data}) => {
                commit('set', data.data);
                return data;
            }).catch( error => {
                throw error;
            })
    },
    updateOrCreate({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/business-branches/${payload.id}`, payload)
                .then( res => {
                    commit('update', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/business-branches', payload)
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

    switchBranch({commit}, payload) {
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get(`app?branch=${payload.id}`)
            .then( res => {
                commit('auth/setUser', res.data, { root: true });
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
