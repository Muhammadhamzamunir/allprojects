import axiosClient from "../../axios.js";

const state = {
    loading: false,
    data: [],
    statusKeys: {
        NEW: "estimate - new",
        AWAITING_APPROVAL: "estimate - awaiting approval",
        APPROVED: "estimate - approved",
        REJECTED: "estimate - rejected",
        CONVERTED: "estimate - converted",
    },
};

const getters = {
    quotes: (state) => state.data,

    quoteById: (state) => (id) => state.data.find((q) => q.id === id),

    isLoading: (state) => state.loading,

    statusKeys: (state) => state.statusKeys,

    findStatusByName: (state) => (groups = [], statusName) => {
    if (!Array.isArray(groups) || !statusName) return null;

    const target = statusName.toLowerCase().trim();

    for (const group of groups) {
        const statuses = group.statuses || [];
        const found = statuses.find(
        (s) => s.name?.toLowerCase().trim() === target
        );
        if (found) {
        return { ...found, status_group: group };
        }
    }

    return null;
    },


};

const mutations = {
    SET_LOADING(state, loading) {
        state.loading = loading;
    },
    SET_QUOTES(state, data) {
        state.data = Array.isArray(data) ? data : [data];
    },
    ADD_QUOTE(state, quote) {
        if (!state.data.find((q) => q.id === quote.id)) {
            state.data = [...state.data, quote];
        }
    },
    UPDATE_QUOTE(state, updatedQuote) {
        state.data = state.data.map((q) =>
            q.id === updatedQuote.id ? updatedQuote : q
        );
    },
    DELETE_QUOTE(state, id) {
        state.data = state.data.filter((q) => q.id !== id);
    },
    CLEAR_QUOTES(state) {
        state.data = [];
    },
};

const actions = {
    getQuote({ commit, dispatch }, id) {
        commit("SET_LOADING", true);
        return axiosClient
            .get(`/customer-quotes/${id}`)
            .then((res) => {
                commit("SET_QUOTES", res.data.data);
                return res;
            })
            .catch((error) => {
                dispatch(
                    "notification/showErrorNotification",
                    { message: "Error processing Quote" },
                    { root: true }
                );
                throw error;
            })
            .finally(() => {
                commit("SET_LOADING", false);
            });
    },

    get({ commit, dispatch }, payload) {
        commit("SET_LOADING", true);
        return axiosClient
            .get(payload.url)
            .then((res) => {
                commit("SET_QUOTES", res.data.data);
                return res;
            })
            .catch((error) => {
                dispatch(
                    "notification/showErrorNotification",
                    { message: "Error processing Quote" },
                    { root: true }
                );
                throw error;
            })
            .finally(() => {
                commit("SET_LOADING", false);
            });
    },

    createQuote({ commit }, payload) {
        commit("app/SetIsLoading", true, { root: true });
        let request;

        if (payload.id) {
            request = axiosClient.put(`/customer-quotes/${payload.id}`, payload);
        } else {
            request = axiosClient.post("/customer-quotes", payload);
        }

        return request
            .then((res) => {
                if (payload.id) {
                    commit("UPDATE_QUOTE", res.data.data);
                } else {
                    commit("ADD_QUOTE", res.data.data);
                }
                return res;
            })
            .catch((error) => {
                throw error;
            })
            .finally(() => {
                commit("app/SetIsLoading", false, { root: true });
            });
    },

    deleteQuote({ commit }, payload) {
        commit("app/SetIsLoading", true, { root: true });
        return axiosClient
            .delete(`/customer-quotes/${payload.id}`, payload)
            .then(() => {
                commit("DELETE_QUOTE", payload.id);
            })
            .catch((error) => {
                throw error;
            })
            .finally(() => {
                commit("app/SetIsLoading", false, { root: true });
            });
    },

    convertQuote({ commit }, payload) {
        commit("app/SetIsLoading", true, { root: true });
        return axiosClient
            .put(`/convert-customer-quote/${payload.id}`)
            .then((res) => {
                commit("UPDATE_QUOTE", res.data.data);
                return res;
            })
            .catch((error) => {
                throw error;
            })
            .finally(() => {
                commit("app/SetIsLoading", false, { root: true });
            });
    },

    approveOrReject({ commit }, payload) {
        commit("app/SetIsLoading", true, { root: true });
        return axiosClient
            .post(`/approve-or-reject/quotes/${payload.id}`, payload)
            .then((res) => {
                commit("UPDATE_QUOTE", res.data.data);
                return res;
            })
            .catch((error) => {
                throw error;
            })
            .finally(() => {
                commit("app/SetIsLoading", false, { root: true });
            });
    },

    clearEstimate({ commit }) {
        commit("CLEAR_QUOTES");
    },
};

export default {
    namespaced: true,
    state,
    getters,
    mutations,
    actions,
};
