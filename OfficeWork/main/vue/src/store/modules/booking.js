import axiosClient from "../../axios.js";
import store from "../index.js";
import status from "./status.js";

const state = {
    loading: false,
    data: [],
    booking: {},
    values: {
        id: null,
        lead: {
            client:{}
        },
        schedule_date: null,
        duration: {
            hours: '',
            minutes: '',
        },
        employee: null,
        booking_type: 'Standard',
        fault_item_id: null,
        note: null,
        quote: {
            items: [],
            subtotal: 0,
            discount: 0,
            tax: 0,
            total: 0
        }
    }
};

const mutations = {
    set: (state, data) => {
        state.data = data.data?.filter((item) => item.schedule_date !== null && item.schedule_date !== undefined && item.schedule_date !== '');
    },
    save: (state, lead) => {
        state.data = [lead.data, ...state.data];
    },
    update: (state, lead) => {
        state.data = state.data.map((c) => {
            if (c.id === lead.data.id) {
                return lead.data;
            }
            return c;
        })
    },
    delete: (state, status) => {

    },
    setBooking: (state, booking) => {
        const duration = booking.duration || {};
        let hours = 0;
        let minutes = 0;
        
        // Handle duration as object or string for backwards compatibility
        if (typeof duration === 'object' && duration !== null) {
            hours = parseInt(duration.hours) || 0;
            minutes = parseInt(duration.minutes) || 0;
        } else if (typeof duration === 'string') {
            const hourMatch = duration.match(/(\d+)\s*h/);
            const minuteMatch = duration.match(/(\d+)\s*m/);
            hours = hourMatch ? parseInt(hourMatch[1]) : 0;
            minutes = minuteMatch ? parseInt(minuteMatch[1]) : 0;
        }
        
        state.values = { ...booking, duration: { hours, minutes }, is_saved: true };
    },
    applyCustomer: (state, customer) => {
        state.values.lead = customer;
    },
    removeCustomer: (state) => {
        state.values.lead = null;
        state.values.id = null;
        state.values.source = null;
        state.values.status = null;
        state.values.created_at = null;
        state.values.uid = null;
    },
    convertBooking: (state) => {
        const workorder_store = store.state.workOrderDetail.data
        const fault_item_store = store.state.fault_item
        const quote_store = store.state.quote
        workorder_store.lead = state.values.lead;
        fault_item_store.data = [
            {
                id: Math.floor(Math.random() * 1000000),
                serial_number: null,
                booking_id: state.values.id,
                registry_id: state.values?.registry_id || null,
                other_breadcrumbs: state.values?.other_breadcrumbs || [],
                registry_breadcrumbs: state.values?.registry_breadcrumbs || [],
                schedule_date: state.values.schedule_date,
                employee_id: state.values.employee?.id || null,
                duration: `${state.values.duration.hours}h : ${state.values.duration.minutes}m`,
                quote: state.values.quote || null,
                dynamic_attributes: {
                    asset: {},
                    order_details: {}
                },
                status: store.state.statusGroup.data.filter(item => item.groupable_type === 'work_order')[0]?.statuses[0],
                timer: {
                    "timer": 0,
                    "timer_history": [],
                    "timer_status": "stop"
                }
            }
        ]
        quote_store.data = state.values.quote;
        workorder_store.fault_items = fault_item_store.data;
    },
    resetBooking: state => {
        state.booking = {};
        state.values = {
            id: null,
            lead: {
                source: "phone",
                status: { name: 'Loading...', status_group: { color: '#cccccc' } },
                business_branch_id: null,
                lead_comment: '',
                customer: null,

            },
            type: null,
            schedule_date: null,
            duration: {
                hours: '',
                minutes: '',
            },
            employee: null,
            fault_item_id: null,
            booking_type: 'Standard',
            note: null,
            quote: {
                items: [],
                subtotal: 0,
                discount: 0,
                tax: 0,
                total: 0
            }
        }
        delete state.values.created_at;
        delete state.values.uid;
        delete state.values.is_saved;
    }
};

const actions = {
    get({ commit, dispatch }, { url = null } = {}) {
        url = url || '/bookings'
        return axiosClient.get(url)
            .then(res => {
                commit('set', res.data)
                return res;
            }).catch(error => {
                throw error;
            });
    },
    getBooking({ commit, dispatch }, id) {
        commit('app/SetIsLoading', true, { root: true })
        return axiosClient.get('/bookings/' + id)
            .then(res => {
                commit('setBooking', res.data.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch(error => {
                dispatch('notification/showErrorNotification', { message: 'Error Processing Work Order' }, { root: true });
                commit('app/SetIsLoading', false, { root: true })
            });
    },
    applyCustomerInBooking({ commit }, data) {
        commit('applyCustomer', data)
    },
    resetBooking({ commit }) {
        commit('resetBooking')
    },
    removeCustomer({ commit }) {
        commit('removeCustomer')
    },
    convertBooking({ commit }) {
        commit('convertBooking')
    },
    addBooking({ commit }, data) {
        commit('save', data)
    },
    createORUpdateBooking({ commit }, payload) {
        let response;
        commit('app/SetIsLoading', true, { root: true })
        if (payload.id) {
            response = axiosClient.put(`/bookings/${payload.id}`, payload)
                .then(res => {
                    commit('update', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch(error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        } else {
            response = axiosClient.post('/bookings', payload)
                .then(res => {
                    commit('save', res.data)
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch(error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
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
