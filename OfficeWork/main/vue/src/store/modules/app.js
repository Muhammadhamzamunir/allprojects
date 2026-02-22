
const state = {
    loading: false,
    showToastNotification: false,
    business : null,
    business_branches : [],
    current_branch : null   ,
    business_setting : null,
    roles:[],
    permissions:[],
    register: null,
    subscription: null,
    timezones: [],
    access:null,
    paymentMethods: [],
    appLock: localStorage.getItem("APP_LOCK")
};

const mutations = {
    SetIsLoading: (state, data) => {
        state.loading = data
    },
    showToastNotification: (state, data) => {
        state.showToastNotification = data;
    }
};

const actions = {
};

const getters = {};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
    getters
};
