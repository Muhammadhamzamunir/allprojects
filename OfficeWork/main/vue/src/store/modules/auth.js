import axiosClient from "../../axios.js";
import store from "../index.js";

const state = {
    loading: false,
    data: [],
};

const mutations = {
    setUser: (state, data) => {
        store.state.user.data = data.user ?? null;
        store.state.user.token = data.access_token.token ?? null;
        store.state.user.refresh_token = data.refresh_token.token ?? null;
        store.state.user.token_expires_at = data.access_token.expires_at ?? null;
        store.state.user.refresh_token_expires_at = data.refresh_token.expires_at ?? null;
        store.state.branch = data.business_branch?.id ?? null;
        store.state.register = data.register?.id ?? null;

        localStorage.setItem("TOKEN", data.access_token.token ?? null);
        localStorage.setItem("REFRESH_TOKEN", data.refresh_token.token ?? null);
        localStorage.setItem("TOKEN_EXPIRES_AT", data.access_token.expires_at ?? null);
        localStorage.setItem("REFRESH_TOKEN_EXPIRES_AT", data.refresh_token.expires_at ?? null);
        localStorage.setItem("BRANCH", data.business_branch?.id ?? null);
        localStorage.setItem("REGISTER", data.register?.id ?? null);
    },
    logout: (state) => {
        store.state.user.data = null;
        store.state.user.token = null;
        store.state.user.branch = null;
        store.state.user.register = null;
        store.state.user.register = null;
        store.state.user.refresh_token_expires_at = null;
        store.state.user.refresh_token = null;
        store.state.user.token_expires_at = null;
        store.state.branch = null;
        store.state.register = null;

        localStorage.removeItem("TOKEN");
        localStorage.removeItem("REFRESH_TOKEN");
        localStorage.removeItem("BRANCH");
        localStorage.removeItem("REGISTER");
        localStorage.removeItem("APP_LOCK");
        localStorage.removeItem("TOKEN_EXPIRES_AT");
        localStorage.removeItem("REFRESH_TOKEN_EXPIRES_AT")
    }
};

const actions = {
    login({commit}, payload) {
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.post('/login', payload)
            .then(res => {
                commit('setUser', res.data);
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch(error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    removeTokens({commit}) {
        commit('logout')
    },
    register({commit}, payload) {
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.post('/register', payload)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    validateResetPasswordLink({commit}, payload) {
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.post('/reset-password/validate-token', payload)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    business({commit}) {
        return axiosClient.get('/tenant')
            .then( res => {
                return res;
            }).catch( error => {
                throw error;
            });
    },
    demo({commit}, payload) {
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.post('/demo', payload)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    logout({commit}) {
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.post('/logout')
            .then( res => {
                commit('logout')
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    forgotPassword({commit}, payload) {
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.post('/forgot-password', payload)
            .then( res => {
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
    resetPassword({commit}, payload) {
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.post('/reset-password', payload)
            .then( res => {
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
