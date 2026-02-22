import axiosClient from "../../axios.js";
import store from "../index.js";
import {computed} from "vue";
import bellSound from "../../assets/bell.wav";

const state = {
    loading: false,
    data: {
        show: false,
        title: '',
        message: '',
        icon: '',
        iconColor: ''
    },
    notifications: [],
    only_show_unread : true,
    next_cursor : null
};

const mutations = {
    showNotification : (state, data) => {
        state.data.show = data.show
        state.data.title = data.title
        state.data.message = data.message
        state.data.icon = data.icon
        state.data.iconColor = data.iconColor
    },
    hideNotification(state) {
        state.data.show = false;
    },
    SET_NOTIFICATIONS(state, data) {
        if(!state.next_cursor){
            state.notifications = data.data;
        }else{
            state.notifications = [...state.notifications, ...data.data];
        }
        state.next_cursor = data.meta?.next_cursor || null;
    },
    ADD_NOTIFICATION(state, notification) {
        state.notifications.unshift(notification);
    },
    MARK_AS_READ(state, notificationId) {
        const notification = state.notifications.find(n => n.id === notificationId);
        if (notification) {
            notification.is_read = true;
        }
    }
}

const actions = {
    showSuccessNotification({commit}, payload) {
        payload.show = true
        payload.title = 'Success'
        payload.icon = 'success'
        payload.iconColor = 'green'
        commit('showNotification', payload);
        setTimeout(() => {
            commit('hideNotification');
        }, 3000);
    },
    addNotification({commit}, notifications) {
        const current_user = computed(() => store.state.user.data)
        notifications.forEach( notification => {
            if (notification.recipients && notification.recipients.includes(current_user.value?.id)) {
                const audio = new Audio(bellSound);
                audio.play().catch((error) => console.error("Audio playback failed:", error));
                commit('ADD_NOTIFICATION', notification);
            }
            store.dispatch('notification/showSuccessNotification', { message: notifications[0].message?.title?.replace(/<br\s*\/?>/gi, '').replace(/<[^>]+>/g, '') }, { root: true });
        });
    },
    showErrorNotification({commit}, payload) {
        payload.show = true
        payload.title = payload.title?? 'Something Happened!';
        payload.icon = 'error'
        payload.iconColor = 'red'
        commit('showNotification', payload);
        setTimeout(() => {
            commit('hideNotification');
        }, 3000);
    },
    fetchNotifications({ commit }, { url = null}) {
        let URL = url || '/notifications'
        return axiosClient.get(URL)
            .then(res => {
                commit('SET_NOTIFICATIONS', res.data);
                return res.data;
            }).catch( error => {
                throw error;
            })
    },
    markAsRead({ commit }, payload) {
        let URL = payload.url || '/notifications/mark-as-read';
      return axiosClient.post(URL, { notifications: payload.data})
            .then((res) => {
                commit('MARK_AS_READ', payload.data[0])
                return res
            })
            .catch(error => console.error("Error marking notification as read:", error));
    },
    sendAsEmailOrSMS({ commit }, payload) {
        commit('app/SetIsLoading', true, { root: true })
      return axiosClient.post('message-notifications/send', payload)
            .then(res => {
                // commit('saveQuote', res.data)
                commit('app/SetIsLoading', false, { root: true })
                return res;
            }).catch( error => {
                commit('app/SetIsLoading', false, { root: true })
                throw error;
        });
    }
};

const getters = {
    unreadNotifications: state => state.notifications.filter(n => !n.is_read)
};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
    getters
};
