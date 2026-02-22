import axiosClient from "../../axios.js";
import store from "../index.js";

const state = {
    loading: false,
    data: [],
    meta: {},
    isCleared: false,
};

const mutations = {
    setActivity: (state, data) => {
        state.data.push(data);
        if(data.type === 'comment' && data?.metadata?.label  !== 'Comment'){
            store.state.workorder.data.notes.push({...data, type: data.metadata?.label});
        }
    },
    set: (state, data) => {
        if(state.isCleared){
            state.data = [];
            state.isCleared = false;
        }
        // To avoid duplication of timeline entries when fetching new data
        if (Array.isArray(data.data) && data.data.length > 0) {
            if (state.data && state.data.length > 0) {
                const existingIds = new Set(state.data.map(item => item.id));
                const newItems = data.data.filter(item => !existingIds.has(item.id));
                state.data.unshift(...newItems);
            } else {
                state.data = data.data;
            }
        }
        state.meta = data.meta
    },
    clear: (state) => {
        state.isCleared = true;
    },
    isCleared: (state, payload) => {
        state.isCleared = payload;
    },
    clearInstantly: (state, payload) => {
        state.data = payload.data;
        state.meta = payload.meta;
        state.isCleared = false;
    }
};

const actions = {
    faultItemTimeline({commit}, {url = null} = {}) {
        let response;
        response = axiosClient.get( url || `/timeline`)
            .then( res => {
                commit('set', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
        return response;
    },
    get({commit}, { url = null} = {}) {
        let response;
        if(!url){
            const relationships = ['roles','commissions_rules', 'base_salary' , 'business_branch_users'];
            const encodedRelationships = encodeURIComponent(JSON.stringify(relationships));
            url=`/timeline?with=${encodedRelationships}`
        }
        url = url || '/timeline'
        response = axiosClient.get(url)
            .then(({data}) => {
                commit('set', data);
                return data;
            }).catch( error => {
                throw error;
            })
        return response
    },
    createActivity({commit}, payload) {
        commit('app/showToastNotification', true, { root: true })
        payload =  {...payload, work_order_id: store.state.workOrderDetail.data?.id || null}
        if(payload.work_order_id){
            return axiosClient.post(`/timeline?fault_item_id=${payload.fault_item_id || ''}&work_order_id=${payload.work_order_id}`, payload)
                .then(({data}) => {
                    commit('setActivity', data.data);
                    commit('app/showToastNotification', false, { root: true });
                    return data;
                }).catch( error => {
                    commit('isCleared', false);
                    commit('app/showToastNotification', false, { root: true })
                    throw error;
                })
        }else{
            commit('setActivity', payload);
            commit('app/showToastNotification', false, { root: true });
        }

    },
    removeFile({commit}, payload) {
        commit('app/showToastNotification', true, { root: true })
        if(payload.id){
            return axiosClient.delete(`/timeline/${payload.id}`, {data: payload})
                .then(({data}) => {
                    commit('app/showToastNotification', false, {root: true});
                    return data;
                }).catch(error => {
                    commit('app/showToastNotification', false, {root: true})
                    throw error;
                })
        }else{
            commit('setActivity', payload);
            commit('app/SetIsLoading', false, { root: true });
        }

    },
    clearTimeLineData({commit}) {
        commit('clear');
    },
    clearTimelineInstantly({commit}) {
        commit('clearInstantly', {data: [], meta: {}});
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
