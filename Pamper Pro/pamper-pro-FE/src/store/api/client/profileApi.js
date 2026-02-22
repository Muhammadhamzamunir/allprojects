import { apiSlice } from '../apiSlice';

export const clientProfileApi = apiSlice.injectEndpoints({
  endpoints: builder => ({
    updateProfile: builder.mutation({
      query: formData => ({
        url: '/client/profile/update',
        method: 'PATCH',
        body: formData,
        credentials: 'include',
      }),
    }),
    getAddresses: builder.query({
      query: userId => ({
        url: `/client/addresses?user_id=${userId}`,
        method: 'GET',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'include',
      }),
      providesTags: ['Addresses'],
    }),
    addOrUpdateAddress: builder.mutation({
      query: ({ homeAddress, workAddress, customAddresses }) => ({
        url: '/client/addresses/add',
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json' },
        body: {
          ...(homeAddress && { homeAddress }),
          ...(workAddress && { workAddress }),
          ...(customAddresses && { customAddresses }),
        },
        credentials: 'include',
      }),
      invalidatesTags: ['Addresses'],
    }),
    deleteAccount: builder.mutation({
      query: ({ reason }) => ({
        url: '/client/delete-account',
        method: 'DELETE',
        credentials: 'include',
        body: { reason },
      }),
    }),
  }),
});

export const {
  useUpdateProfileMutation,
  useGetAddressesQuery,
  useAddOrUpdateAddressMutation,
  useDeleteAccountMutation,
} = clientProfileApi;

