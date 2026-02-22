// import axios from 'axios';
import { toast } from 'sonner';
import { beginRequest, endRequest, createAbortable, finalizeAbortable } from '../state/apiState';

const envBaseUrl =
  (typeof import.meta !== 'undefined' && import.meta.env && import.meta.env.VITE_API_URL) || '';

const apiClient = axios.create({
  baseURL: envBaseUrl,
  withCredentials: true,
});

apiClient.interceptors.request.use(config => {
  config.headers.Authorization = `Bearer ${localStorage.getItem('auth_token')}`;

  // Set up AbortController automatically if not provided
  const { id, controller } = createAbortable();
  const tag =
    (config.metadata && config.metadata.tag) || config.loadingTag || config.tag || undefined;
  config.metadata = { ...(config.metadata || {}), __abortId: id, __tag: tag };
  if (!config.signal) config.signal = controller.signal;

  beginRequest(tag);
  return config;
});

apiClient.interceptors.response.use(
  response => {
    const md = response.config && response.config.metadata;
    if (md && md.__abortId) finalizeAbortable(md.__abortId);
    sessionStorage.removeItem('apiRedirect');
    endRequest(md && md.__tag);
    return response;
  },
  error => {
    const md = error.config && error.config.metadata;
    if (md && md.__abortId) finalizeAbortable(md.__abortId);
    endRequest(md && md.__tag);

    try {
      const status = error?.response?.status;
      const serverErrors = error?.response?.data?.errors;

      if (status === 503) {
        sessionStorage.setItem('apiRedirect', 'maintenance');
        window.location.href = '/maintenance';
        return Promise.reject(error);
      }

      if (status === 502 || status === 500 || status >= 504) {
        sessionStorage.setItem('apiRedirect', 'server-down');
        window.location.href = '/server-down';
        return Promise.reject(error);
      }

      if (!error.response) {
        sessionStorage.setItem('apiRedirect', 'server-down');
        window.location.href = '/server-down';
        return Promise.reject(error);
      }

      const isValidation =
        status &&
        (status === 400 || status === 422) &&
        serverErrors &&
        typeof serverErrors === 'object';
      if (!isValidation) {
        const msg = error?.response?.data?.message || error?.message || 'Something went wrong';
        toast.error(msg);
      }
    } catch (err) {
      console.error(err);
    }
    return Promise.reject(error);
  }
);

export default apiClient;
