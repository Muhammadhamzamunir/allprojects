import axios from "axios";
import store from "./store/index.js";
import router from "./router/router.js";

let isRefreshing = false;
let refreshSubscribers = [];
const activeRequests = new Map();
const axiosClient = axios.create({
    // baseURL: `${import.meta.env.VITE_API_BASE_URL}/api`,
    // baseURL: `${window.location.origin}/api`,
    // baseURL: `https://demo.fixitize.com/api`,
    baseURL: `http://demo.localhost:8000/api`,
    // baseURL: `http://spa.localhost:8000/api`,
    headers: {
        'Content-Type': 'application/json'
    }
});

const onTokenRefreshed = (token) => {
    refreshSubscribers.forEach(callback => callback(token));
    refreshSubscribers = [];
};
const addRefreshSubscriber = (callback) => {
    refreshSubscribers.push(callback);
};

axiosClient.interceptors.request.use(config => {
    // const controller = new AbortController();
    // const requestKey = config.url;
    // if (activeRequests.has(requestKey)) {
    //     activeRequests.get(requestKey).abort();
    // }
    // activeRequests.set(requestKey, controller);
    // config.signal = controller.signal;
    config.headers.Authorization = `Bearer ${store.state.user.token}`;
    config.headers['X-BRANCH'] = store.state.branch;
    return config;
});

axiosClient.interceptors.response.use(
    response => {
        const requestKey = response.config.url;
        activeRequests.delete(requestKey);
        return response;
    },
    async error => {
        const requestKey = error.config?.url;
        if (requestKey) {
            activeRequests.delete(requestKey);
        }
        const originalRequest = error.config;
        if (error.response && error.response.status === 403 && error.response.data.message === 'Invalid or expired refresh token') {
            store.dispatch('auth/removeTokens').then(()=>{
                router.push({ name: 'Login' });
            });
        }
        if (error.code === 'ERR_CANCELED') {
            console.warn('Previous request canceled:', error.message);
        }
        // Check if the error is a 401 or 419 and if this request hasn't been retried
        if (error.response && [401, 419].includes(error.response.status) && !originalRequest._retry) {
            originalRequest._retry = true;

            if (!isRefreshing) {
                isRefreshing = true;

                const refreshToken = localStorage.getItem('REFRESH_TOKEN');

                if (!refreshToken) {
                    // debugger;
                    store.commit('auth/logout');
                    router.push({ name: 'Login' });
                    return Promise.reject(new Error("No refresh token available"));
                }

                try {
                    console.log("Attempting to refresh token");

                    const res = await axiosClient.post(`/refresh-token`, { refresh_token: refreshToken });
                    if (!res || !res.data) {
                        throw new Error("Invalid response from refresh token endpoint");
                    }

                    console.log("Token refreshed successfully");

                    const data = res.data;
                    store.state.user.token = data.access_token?.token ?? null;
                    store.state.user.refresh_token = data.refresh_token?.token ?? null;
                    store.state.user.token_expires_at = data.access_token?.expires_at ?? null;
                    store.state.user.refresh_token_expires_at = data.refresh_token?.expires_at ?? null;

                    localStorage.setItem("TOKEN", data.access_token.token ?? null);
                    localStorage.setItem("REFRESH_TOKEN", data.refresh_token.token ?? null);
                    localStorage.setItem("TOKEN_EXPIRES_AT", data.access_token.expires_at ?? null);
                    localStorage.setItem("REFRESH_TOKEN_EXPIRES_AT", data.refresh_token.expires_at ?? null);
                    onTokenRefreshed(data.access_token.token);

                    originalRequest.headers['Authorization'] = 'Bearer ' + data.access_token.token;
                    return axiosClient(originalRequest);

                } catch (err) {
                    if (!err.response || err.response.status === 403) {
                        store.dispatch('auth/removeTokens').then(()=>{
                            router.push({ name: 'Login' });
                        });
                    }
                    store.commit('app/SetIsLoading', false, { root: true })
                   setTimeout(() => {
                        store.dispatch('notification/showErrorNotification', { message: 'Your session has expired' }, { root: true });
                   }, 300)
                    return Promise.reject(err);
                } finally {
                    isRefreshing = false;
                }

            }

            return new Promise((resolve) => {
                addRefreshSubscriber(token => {
                    originalRequest.headers['Authorization'] = 'Bearer ' + token;
                    resolve(axiosClient(originalRequest));
                });
            });
        }

        if (error.response && error.response.status === 402) {
            store.commit('auth/logout');
            router.push({ name: 'Login' });
        }
        if (error.response && error.response.status === 503) {
            router.push({ name: 'ServiceDown' });
        }
        store.commit('app/SetIsLoading', false, { root: true })
        return Promise.reject(error);
    }
);


export default axiosClient;
