import { set } from "lodash";
import axiosClient from "../../axios.js";
import store from "../index.js";

const state = {
    loading: false,
    data: [],
    branch: {},
    meta: [],
    preferences: {},
    faultItems: [],
    faultItemNextPage: null,
};

const mutations = {
    set:(state,data)=>{
        if(data.meta){
            state.data = data.data;
            state.meta = data.meta;
            state.preferences = data.preferences
        }else{
            state.data = data.data;
        }
    },
    setFaultItems: (state, data) => {
        if(data.links?.prev){
            const combined = [...state.faultItems, ...data.data];
        state.faultItems = combined.filter(
            (item, index, self) =>
                index === self.findIndex(t => t.id === item.id)
        );
        }else{
            state.faultItems = data.data;
        }
        
         state.faultItemNextPage = data.links?.next || null;
    },
    save: (state, branch) => {
        state.data = [branch.data, ...state.data];
    },
    update: (state, branch) => {
        state.data =  state.data.map( (c) => {
            if(c.id === branch.data.id){
                return branch.data;
            }
            return c;
        })
    },
    setApp: (state, data) => {
        store.state.user.data = data.user;
        store.state.business = data.business;
        store.state.branch = data.current_branch;
        store.state.register = data.register;

    }
};

const actions = {
    getAssets({commit},{url = null} = {}) {
        url = url || '/assets'
        return axiosClient.get(url)
            .then( res => {
                commit('set', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
     getFaultItems({commit},{url = null} = {}) {
        url = url || '/fault-items'
        return axiosClient.get(url)
            .then( res => {
                commit('setFaultItems', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    CreateOrUpdate({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/assets/${payload.id}`, payload)
                .then( res => {
                    commit('update', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                })
        }else {
            response = axiosClient.post('/assets', payload)
                .then( res => {
                    commit('save', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                })
        }
        return response;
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
