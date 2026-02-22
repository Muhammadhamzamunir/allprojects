import { createSlice } from '@reduxjs/toolkit';
import normalizePermissions from '../../utils/normalizePermissions';

const initialToken = (() => {
  try {
    return localStorage.getItem('auth_token');
  } catch {
    return null;
  }
})();

const initialState = {
  token: initialToken,
  user: null,
  isAuthenticated: false,
  permissions: {},
};

const persist = token => {
  try {
    if (token) {
      localStorage.setItem('auth_token', token);
    } else {
      localStorage.removeItem('auth_token');
    }
  } catch (error) {
    console.error('Failed to persist token:', error);
  }
};

const authSlice = createSlice({
  name: 'auth',
  initialState,
  reducers: {
    setCredentials(state, action) {
      const { token } = action.payload || {};
      state.token = token || null;
      persist(token);
    },
    setUser(state, action) {
      state.user = action.payload || null;
      state.isAuthenticated = Boolean(state.token && state.user);
      state.permissions = normalizePermissions(action.payload || null);
      state.personaInquiryId = action.payload?.personaInquiryId || null;
      
    },
    logout(state) {
      state.token = null;
      state.user = null;
      state.isAuthenticated = false;
      state.permissions = {};
      persist(null);
    },
    clearAuth(state) {
      state.token = null;
      state.user = null;
      state.isAuthenticated = false;
      state.permissions = {};
      persist(null);
    },
  },
});

export const { setCredentials, setUser, logout } = authSlice.actions;

export const selectAuthState = state => state.auth;
export const selectAuthToken = state => state.auth.token;
export const selectCurrentUser = state => state.auth.user;
export const selectIsAuthenticated = state => state.auth.isAuthenticated;
export const selectPermissions = state => state.auth.permissions;

export default authSlice.reducer;
