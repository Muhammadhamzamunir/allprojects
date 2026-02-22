import axiosClient from "../../axios.js";
import store from "../index.js";

const state = {
    loading: false,
    checklistDevices: [],
    pre_checklist: false,
    postChecklist: false,
    data: [],
};

const mutations = {
    setChecklistDevices: (state, data) => {
        state.checklistDevices = data;
    },
    setChecklists: (state, data) => {
        store.state.workorder.data.pre_checklist.data = data;
    },
};

const actions = {
    getChecklistDevices({commit}) {
        return axiosClient.get('/checklists')
            .then( res => {
                commit('setChecklistDevices', res.data)
                return res;
            })
    },
    getChecklists({commit}, payload) {
        return axiosClient.get('/checklists/'+payload)
            .then(res => {
                const defaultValues = {
                    users: [], // Default users array
                    status: '', // Default status
                    remarks: '', // Default remarks
                    service: '' // Default service
                };

                const transformedData = res.data.pre_condition.map(item => ({
                    ...item,
                    ...defaultValues
                }));

                commit('setChecklists', transformedData)
                return transformedData;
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
