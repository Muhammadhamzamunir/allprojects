import axiosClient from "../../axios.js";
import store from "../index.js";
const state = {
    isLoading: false,
    data: [],
    permissions: [],
};

const mutations = {
    setRoles: (state, roles) => {
        store.state.app.roles = roles.data;
    },
    updateRoles: (state, role) => {
       store.state.app.roles = store.state.app.roles.map( (c) => {
            if(c.id === role.data.id){
                return role.data;
            }
            return c;
        })
    },
    addRole: (state, role) => {
       store.state.app.roles = [...store.state.app.roles, role.data,]
    },
    deleteRole({commit}, role) {
        store.state.app.roles = store.state.app.roles.filter( (c) => c.id !== role.id);
    }
};
const actions = {
    getRoles({commit}){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get('/roles')
            .then( res => {
                commit('setRoles', res.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            })
    },
    getPermissions({commit}){
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get('/permissions')
            .then( res => {
                commit('setPermissions', res.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            })
    },
    updateOrCreate({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/roles/${payload.id}`, payload)
                .then( res => {
                    commit('updateRoles', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                })
        }else{
            response =  axiosClient.post('/roles', payload)
                .then( res => {
                    commit('addRole', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                })
        }
        return response;
    },
    deleteRole({commit}, role){
        let response
        commit('app/SetIsLoading', true, { root: true })
        response= axiosClient.delete(`/roles/${role.id}`)
            .then( res => {
                console.log(res.data)
                commit('deleteRole', role)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            })
        return response
    }
};
export default {
    namespaced: true,
    state,
    mutations,
    actions,
    getters: {},
}
