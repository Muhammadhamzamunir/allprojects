import apiClient from '../../axios';

export const login = (data, params, headers) => {
  return apiClient.post(`/auth/login`, data, { params, headers, loadingTag: 'login' });
};

export const registerUser = (data, params, headers) => {
  return apiClient.post(`/auth/signup`, data, { params, headers, loadingTag: 'signupUser' });
};

export const verifyOtp = (data, params, headers) => {
  return apiClient.post(`/auth/verify-otp-register`, data, {
    params,
    headers,
    loadingTag: 'verifyOtp',
  });
};
export const registerProfessional = (data, params, headers) => {
  return apiClient.post(`/auth/signup`, data, {
    params,
    headers,
    loadingTag: 'signupProfessional',
  });
};
