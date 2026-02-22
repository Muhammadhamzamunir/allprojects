import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
    status_group: {},
    meta: [],
};

const mutations = {
    set: (state, status_group) => {
        state.data = status_group.data;
        state.meta = status_group.meta;
    },
    save: (state, status_group) => {
        state.data = [...state.data, status_group.data];
    },
    update: (state, status_group) => {
        state.data = state.data.map( (c) => {
            if(c.id === status_group.data.id){
                return status_group.data;
            }
            return c;
        })
    },
    delete: (state, status_group) => {
        const index = state.data.findIndex(s => s.id === status_group.id);
        if (index !== -1) {
            state.data = state.data.slice(0, index);
        }
    },
    appendData: (state, data) => {
        const groupIndex = state.data.findIndex(group => group.id === data.trackers.group);
        if (groupIndex === -1) return;

        const group = state.data[groupIndex];
        const statusIndex = group.statuses.findIndex(status => status.id === data.trackers.status);
        if (statusIndex === -1) return;

        const status = group.statuses[statusIndex];

        // Replace the workorders array reference to trigger reactivity
        const newWorkorders = [...status.fault_items, ...data.data.fault_items];
        // Replace the entire status object (optional but more reliable)
        const updatedStatus = {
            ...status,
            fault_items: newWorkorders,
            fault_items_pagination: data.data.fault_items_pagination
        };

        // Replace the status in the group (replaces reference)
        const newStatuses = [...group.statuses];
        newStatuses.splice(statusIndex, 1, updatedStatus);

        // Replace the group in the root data
        const updatedGroup = {
            ...group,
            statuses: newStatuses
        };

        const newData = [...state.data];
        newData.splice(groupIndex, 1, updatedGroup);

        state.data = newData; // ✅ TRIGGERS WATCH
    }

};

const actions = {
    get({commit},{url = null} = {}) {
        url = url || '/status-groups'
        return axiosClient.get(url)
            .then( res => {
                commit('set', res.data)
                return res;
            }).catch( error => {
                throw error;
            });
    },
    getNextRecords({commit},{url = null, trackers = null} = {}) {
        url = url || '/next/status-workorders'
        return axiosClient.get(url)
            .then( res => {
                commit('appendData', {data: res.data, trackers: trackers})
                return res;
            }).catch( error => {
                throw error;
            });
    },

    updateOrCreate({commit}, payload){
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if(payload.id){
            response = axiosClient.put(`/status-groups/${payload.id}`, payload)
                .then( res => {
                    commit('update', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }else{
            response = axiosClient.post('/status-groups', payload)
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
    delete({commit},payload) {
        commit('app/SetIsLoading', true, { root: true })
        return  axiosClient.delete(`/status-groups/${payload.id}`, payload)
            .then( res => {
                commit('delete', payload)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
            });
    },
};

const getters = {
    groupedStatusGroups: (state) => {
        const groups = {};
        state.data.forEach((item) => {
            const key = item.groupable_type;
            if (!groups[key]) {
                groups[key] = [];
            }
            groups[key].push(item);
        });
        return groups;
    }
};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
    getters
};
