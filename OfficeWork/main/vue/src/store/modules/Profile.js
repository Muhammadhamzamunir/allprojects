import { get } from "lodash";
import axiosClient from "../../axios.js";
import store from "../index.js";
import { url } from "@vuelidate/validators";
const state = {
    loading: false,
    data: [],
    payroll: []

};

const mutations = {
    setUser: (state, data) => {
        store.state.user.data = data.user ?? null;
        store.state.user.token = data.token ?? null;

        localStorage.removeItem("TOKEN");
        localStorage.removeItem("REFRESH_TOKEN");
        localStorage.removeItem("TOKEN_EXPIRES_AT");
        localStorage.removeItem("REFRESH_TOKEN_EXPIRES_AT");
        store.state.user.token =  data?.access_token?.token;
        localStorage.setItem("TOKEN", data?.access_token?.token ?? null);
        localStorage.setItem("REFRESH_TOKEN", data.refresh_token?.token ?? null);
        localStorage.setItem("TOKEN_EXPIRES_AT", data.refresh_token?.expires_at ?? null);
        localStorage.setItem("REFRESH_TOKEN_EXPIRES_AT", data.refresh_token?.expires_at ?? null);
    },
    setPayroll: (state, data) =>{
        state.payroll = data;
    },
    setUserOnly: (state, data) => {
        store.state.user.data = data.data;
    },
};

const actions = {

    updatePasswordOrPinOrUser({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/profile/${payload.id}`, payload)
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
    getPayroll({commit},{url = null} = {}) {
        url = url || `/payrolls?employee_id=${store.state.user.data?.id}`
        return axiosClient.get(url)
            .then( res => {
                commit('setPayroll', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    getProfile({commit}){
        if(!store.state.user.data?.id){
            return;
        }
        commit('app/SetIsLoading', true, { root: true })
        const relationships = ['roles', 'commissions_rules', 'base_salary' ,'business_branch_users'];
            const encodedRelationships = encodeURIComponent(JSON.stringify(relationships));
          let  url=`/users/${store.state.user.data?.id}?with=${encodedRelationships}`
        return axiosClient.get(url)
            .then( res => {
                commit('setUserOnly', res.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {                
                commit('app/SetIsLoading', false, { root: true })                
                throw error;                
            });
    },  
   lockProfile({commit}, payload){
        let response;
       if (payload.id) {
           commit('app/SetIsLoading', true, { root: true })
           response = axiosClient.post(`/lock-screen/${payload.id}`)
               .then( res => {
                   if(res.data){
                       store.state.app.appLock = res.data?.is_locked
                       localStorage.setItem('APP_LOCK', res.data?.is_locked)
                   }
                   commit('app/SetIsLoading', false, { root: true })
                   return res;
               }).catch( error => {
                   commit('app/SetIsLoading', false, { root: true })
                   throw error;
               });
           return response;
       }
    },

    unlockProfile({commit}, {id, data}){
        let response;

       if (id) {
           commit('app/SetIsLoading', true, { root: true })
           response = axiosClient.post(`/unlock-screen/${id}`, data)
               .then( res => {
                   if(res.data){
                       store.state.app.appLock = res.data?.is_locked
                       localStorage.setItem('APP_LOCK', res.data?.is_locked)
                       commit('setUser', res.data.data);
                   }
                   commit('app/SetIsLoading', false, { root: true })
                   return res;
               }).catch( error => {
                   commit('app/SetIsLoading', false, { root: true })
                   throw error;
               });
           return response;}
    },
    clockAndBreak({commit},  {id, data}){
        let response;
        if (id) {
            commit('app/SetIsLoading', true, { root: true })
            response = axiosClient.post(`/timesheet/${id}` ,data)
                .then( res => {
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
            return response;}
    },

    switchUser({commit}, {id, data}){
        let response;
        if (id) {
            commit('app/SetIsLoading', true, { root: true })
            response = axiosClient.post(`/switch-user/${id}` ,data)
                .then( res => {
                    commit('setUser', res.data.data);
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
            return response;}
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
