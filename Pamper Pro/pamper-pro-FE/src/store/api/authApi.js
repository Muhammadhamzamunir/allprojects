import { apiSlice } from './apiSlice';
import { setUser, logout } from '../slices/authSlice';

export const authApi = apiSlice.injectEndpoints({
  endpoints: builder => {
    return {
      login: builder.mutation({
        query: credentials => {
          return {
            url: '/auth/login',
            method: 'POST',
            body: credentials,
          };
        },
        invalidatesTags: ['User'],
      }),
      signup: builder.mutation({
        query: payload => {
          return {
            url: '/auth/signup',
            method: 'POST',
            body: payload,
          };
        },
      }),
      verifyRegisterOtp: builder.mutation({
        query: payload => {
          return {
            url: '/auth/verify-otp-register',
            method: 'POST',
            body: payload,
          };
        },
      }),
      resendRegisterOtp: builder.mutation({
        query: payload => {
          return {
            url: '/auth/signup',
            method: 'POST',
            body: payload,
          };
        },
      }),
      forgotPassword: builder.mutation({
        query: payload => {
          return {
            url: '/auth/forgot-password',
            method: 'POST',
            body: payload,
          };
        },
      }),
      verifyForgotPasswordOtp: builder.mutation({
        query: payload => {
          return {
            url: '/auth/verify-otp-forget-password',
            method: 'POST',
            body: payload,
          };
        },
      }),
      resetPassword: builder.mutation({
        query: payload => {
          return {
            url: '/auth/reset-password',
            method: 'POST',
            body: payload,
          };
        },
      }),
      getCurrentUser: builder.query({
        query: () => {
          return {
            url: '/auth/me',
            method: 'GET',
          };
        },
        providesTags: ['User'],
      }),
      getCurrentUserManually: builder.query({
        query: (params) => {
          const url = params?._t ? `/auth/me?_t=${params._t}` : '/auth/me';
          return {
            url,
            method: 'GET',
          };
        },     
        async onQueryStarted(arg, { dispatch, queryFulfilled }) {
          try {
            const { data } = await queryFulfilled;
      
            const userData = data?.data?.user || null;
      
            if (userData) {
              dispatch(setUser(userData));
            } else {
              dispatch(logout());
            }
          } catch (error) {
            dispatch(logout());
          }
        },
      }),
      verifyResetPasswordToken: builder.mutation({
        query: payload => {
          return {
            url: '/auth/validate-reset-password-token',
            method: 'POST',
            body: payload,
          };
        },
      }),
      resendVerifyRegisterOtp: builder.mutation({
        query: payload => {
          return {
            url: '/auth/resend-otp',
            method: 'POST',
            body: payload,
          };
        },
      }),
      logout: builder.mutation({
        query: () => {
          return {
            url: '/auth/logout',
            method: 'POST',
          };
        },
      }),
      updatePassword: builder.mutation({
        query: payload => {
          return {
            url: '/auth/update-password',
            method: 'POST',
            body: payload,
          };
        },
      }),
    };
  },
  overrideExisting: false,
});

export const {
  useLoginMutation,
  useSignupMutation,
  useVerifyRegisterOtpMutation,
  useResendRegisterOtpMutation,
  useForgotPasswordMutation,
  useVerifyForgotPasswordOtpMutation,
  useResetPasswordMutation,
  useVerifyResetPasswordTokenMutation,
  useGetCurrentUserQuery,
  useLogoutMutation,
  useRefreshTokenMutation,
  useLazyGetCurrentUserManuallyQuery,
  useResendVerifyRegisterOtpMutation,
  useUpdatePasswordMutation,
} = authApi;
