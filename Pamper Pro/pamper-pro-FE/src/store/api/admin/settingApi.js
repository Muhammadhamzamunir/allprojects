import { apiSlice } from '../apiSlice';
import baseQueryWithErrorHandling from '../baseQuery';

const settingApi = apiSlice.injectEndpoints({
  endpoints: builder => ({
    getContactInfo: builder.query({
      query: () => ({
        url: '/admin/contact-info',
        method: 'GET',
      }),
      providesTags: ['ContactInfo'],
    }),
    updateContactInfo: builder.mutation({
      query: payload => ({
        url: '/admin/contact-info',
        method: 'POST',
        body: payload,
      }),
      invalidatesTags: ['PlatformConfiguration'],
    }),
    updatePlatformConfiguration: builder.mutation({
      query: payload => ({
        url: '/admin/platform-configuration',
        method: 'POST',
        body: payload,
      }),
      invalidatesTags: ['PlatformConfiguration'],
    }),
    updateDefaultTimeZone: builder.mutation({
      query: payload => ({
        url: '/admin/default-time-zone',
        method: 'POST',
        body: payload,
      }),
      invalidatesTags: ['PlatformConfiguration'],
    }),
    getPlatformConfiguration: builder.query({
      query: () => ({
        url: '/admin/platform-configuration',
        method: 'GET',
      }),
      providesTags: ['PlatformConfiguration'],
    }),
    getAllAdmins: builder.query({
      query: () => ({
        url: '/admin/admin',
        method: 'GET',
      }),
      providesTags: ['Admins'],
    }),
    getAllStaff: builder.query({
      query: () => ({
        url: '/admin/staff',
        method: 'GET',
      }),
      providesTags: ['Staff'],
    }),
    addAdmin: builder.mutation({
      query: payload => ({
        url: '/admin/admin',
        method: 'POST',
        body: payload,
      }),
      invalidatesTags: ['Admins'],
    }),
    addStaff: builder.mutation({
      query: payload => ({
        url: '/admin/staff',
        method: 'POST',
        body: payload,
      }),
      invalidatesTags: ['Staff'],
    }),
    updateAdmin: builder.mutation({
      query: payload => ({
        url: `/admin/admin/${payload.id}`,
        method: 'PUT',
        body: payload,
      }),
      invalidatesTags: ['Admins'],
    }),
    updateStaff: builder.mutation({
      query: payload => ({
        url: `/admin/staff/${payload.id}`,
        method: 'PUT',
        body: payload,
      }),
      invalidatesTags: ['Staff'],
    }),
    deleteAdmin: builder.mutation({
      query: id => ({
        url: `/admin/admin/${id}`,
        method: 'DELETE',
      }),
      invalidatesTags: ['Admins'],
    }),
    deleteStaff: builder.mutation({
      query: id => ({
        url: `/admin/staff/${id}`,
        method: 'DELETE',
      }),
      invalidatesTags: ['Staff'],
    }),
    getAdminById: builder.query({
      query: id => ({
        url: `/admin/admin/${id}`,
        method: 'GET',
      }),
      invalidatesTags: ['Admins'],
    }),
    getStaffById: builder.query({
      query: id => ({
        url: `/admin/staff/${id}`,
        method: 'GET',
      }),
      invalidatesTags: ['Staff'],
    }),
    updateDefaultBookingDuration: builder.mutation({
      query: payload => ({
        url: '/admin/default-booking-hours',
        method: 'POST',
        body: payload,
      }),
      invalidatesTags: ['PlatformConfiguration'],
    }),
    getDefaultBookingDuration: builder.query({
      query: () => ({
        url: '/admin/default-booking-hours',
        method: 'GET',
      }),
      providesTags: ['DefaultBookingDuration'],
    }),
    updateCancellationRules: builder.mutation({
      query: payload => ({
        url: '/admin/cancellation-time-before-booking',
        method: 'POST',
        body: payload,
      }),
      invalidatesTags: ['PlatformConfiguration'],
    }),
    getCancellationRules: builder.query({
      query: () => ({
        url: '/admin/cancellation-time-before-booking',
        method: 'GET',
      }),
      providesTags: ['CancellationRules'],
    }),
    updateReschedulePolicy: builder.mutation({
      query: payload => ({
        url: '/admin/reschedule-policy',
        method: 'POST',
        body: payload,
      }),
      invalidatesTags: ['PlatformConfiguration'],
    }),
    getReschedulePolicy: builder.query({
      query: () => ({
        url: '/admin/reschedule-policy',
        method: 'GET',
      }),
      providesTags: ['ReschedulePolicy'],
    }),
    updateMaintenanceMode: builder.mutation({
      query: payload => ({
        url: '/admin/maintenance-mode',
        method: 'POST',
        body: payload,
      }),
      invalidatesTags: ['MaintenanceMode'],
    }),
    getMaintenanceMode: builder.query({
      query: () => ({
        url: '/admin/maintenance-mode',
        method: 'GET',
      }),
      providesTags: ['MaintenanceMode'],
    }),
    updateCommissionPlatformFee: builder.mutation({
      query: payload => ({
        url: '/admin/platform-fee',
        method: 'POST',
        body: payload,
      }),
      invalidatesTags: ['PlatformConfiguration'],
    }),
    getCommissionPlatformFee: builder.query({
      query: () => ({
        url: '/admin/platform-fee',
        method: 'GET',
      }),
      providesTags: ['CommissionPlatformFee'],
    }),
    updateSubscriptionPlanPrices: builder.mutation({
      query: payload => ({
        url: '/admin/stripe/plans',
        method: 'POST',
        body: payload,
      }),
      invalidatesTags: ['SubscriptionPlanPrices'],
    }),
    getSubscriptionPlanPrices: builder.query({
      query: () => ({
        url: '/admin/stripe/plans',
        method: 'GET',
      }),
      providesTags: ['SubscriptionPlanPrices'],
    }),
    updateSubscriptionPlan: builder.mutation({
      query: payload => ({
        url: `/admin/stripe/plans/${payload.planId}`,
        method: 'PUT',
        body: payload,
      }),
      invalidatesTags: ['SubscriptionPlanPrices'],
    }),
    updateSetupPaymentGateway: builder.mutation({
      query: payload => ({
        url: '/admin/setup-payment-gateway',
        method: 'POST',
        body: payload,
      }),
      invalidatesTags: ['SetupPaymentGateway'],
    }),
    getSetupPaymentGateway: builder.query({
      query: () => ({
        url: '/admin/stripe/payment-config',
        method: 'GET',
      }),
      providesTags: ['SetupPaymentGateway'],
    }),
    updateOnBoardingURL: builder.mutation({
      query: () => ({
        url: '/admin/stripe/connect-account',
        method: 'POST',
      }),
      invalidatesTags: ['SetupPaymentGateway'],
    }),
    removeSetupPaymentGateway: builder.mutation({
      query: payload => ({
        url: '/admin/stripe/remove-bank-account',
        method: 'DELETE',
        body: payload,
      }),
      invalidatesTags: ['SetupPaymentGateway'],
    }),
  }),
});

export const {
  useUpdatePlatformConfigurationMutation,
  useGetPlatformConfigurationQuery,
  useGetAllAdminsQuery,
  useGetAllStaffQuery,
  useAddAdminMutation,
  useAddStaffMutation,
  useUpdateAdminMutation,
  useUpdateStaffMutation,
  useDeleteAdminMutation,
  useDeleteStaffMutation,
  useGetAdminByIdQuery,
  useGetStaffByIdQuery,
  useUpdateDefaultBookingDurationMutation,
  useGetDefaultBookingDurationQuery,
  useUpdateCancellationRulesMutation,
  useGetCancellationRulesQuery,
  useUpdateReschedulePolicyMutation,
  useGetReschedulePolicyQuery,
  useUpdateMaintenanceModeMutation,
  useGetMaintenanceModeQuery,
  useUpdateCommissionPlatformFeeMutation,
  useGetCommissionPlatformFeeQuery,
  useUpdateSubscriptionPlanPricesMutation,
  useGetSubscriptionPlanPricesQuery,
  useUpdateSubscriptionPlanMutation,
  useUpdateSetupPaymentGatewayMutation,
  useGetSetupPaymentGatewayQuery,
  useUpdateOnBoardingURLMutation,
  useRemoveSetupPaymentGatewayMutation,
  useGetContactInfoQuery,
  useUpdateContactInfoMutation,
  useUpdateDefaultTimeZoneMutation,
} = settingApi;
