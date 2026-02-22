import { fetchBaseQuery } from '@reduxjs/toolkit/query/react';
import { toast } from 'sonner';
import { logout } from '../slices/authSlice';
const envBaseUrl =
  (typeof import.meta !== 'undefined' && import.meta.env && import.meta.env.VITE_API_BASE_URL) ||
  '';

const rawBaseQuery = fetchBaseQuery({
  baseUrl: envBaseUrl,
  credentials: 'include',
  paramsSerializer: (params) => {
    const searchParams = new URLSearchParams();
    Object.entries(params).forEach(([key, value]) => {
      if (Array.isArray(value)) {
        value.forEach(v => searchParams.append(key, v));
      } else if (value !== undefined && value !== null) {
        searchParams.append(key, String(value));
      }
    });
    return searchParams.toString();
  },
  prepareHeaders: (headers, { getState }) => {
    let token = null;

    try {
      token = localStorage.getItem('auth_token');
    } catch {
      token = null;
    }

    if (!token) {
      const state = getState?.();
      token = state?.auth?.token || null;
    }

    if (token) {
      headers.set('authorization', `Bearer ${token}`);
    }

    return headers;
  },
});

export const baseQueryWithErrorHandling = async (args, api, extraOptions) => {
  const result = await rawBaseQuery(args, api, extraOptions);

  // Get the HTTP method from args
  const method = typeof args === 'string' ? 'GET' : (args?.method || 'GET').toUpperCase();

  // Handle success responses for PUT, PATCH, DELETE
  if (
    !result.error &&
    (method === 'PUT' || method === 'PATCH' || method === 'DELETE' || method === 'POST')
  ) {
    const message = result.data?.message || result.data?.data?.message;
    if (message) {
      toast.success(message);
    }
    return result;
  }

  if (!result.error) {
    return result;
  }

  const { status, data, error } = result.error;

  // if (status === 503) {
  //   redirectTo('/maintenance');
  //   return result;
  // }

  // if (status === 502 || status === 500 || (status ?? 0) >= 504) {
  //   redirectTo('/server-down');
  //   return result;
  // }

  // if (!status) {
  //   redirectTo('/server-down');
  //   return result;
  // }

  if ((status === 400 || status === 422) && data?.errors && typeof data.errors === 'object') {
    return result;
  }

  if (status === 401) {
    api.dispatch(logout());
  }
  if (status !== 422 && status !== 401) {
    const message = data?.message || error || 'Something went wrong. Please try again.';
    toast.error(message);
  }

  return result;
};

const redirectTo = path => {
  if (typeof window === 'undefined') return;
  try {
    sessionStorage.setItem('apiRedirect', path.replace('/', '') || '');
  } catch {
    console.error('Failed to set sessionStorage for redirect:', error);
  }
  window.location.href = path;
};
export default baseQueryWithErrorHandling;
