import { apiSlice } from '../apiSlice';

export const clientProfessionalApi = apiSlice.injectEndpoints({
  endpoints: builder => ({
    getProfessionals: builder.query({
      query: ({ ...args } = {}) => ({
        url: '/client/professionals',
        method: 'GET',
        headers: { 'Content-Type': 'application/json' },
        params: { ...args },
        credentials: 'include',
      }),
      providesTags: ['Professionals'],
    }),
    getRecommendedProfessionals: builder.query({
      query: ({ ...args } = {}) => ({
        url: '/client/professionals/recommended',
        method: 'GET',
        headers: { 'Content-Type': 'application/json' },
        params: { ...args },
        credentials: 'include',
      }),
      providesTags: ['Professionals'],
    }),
    getRecentlyViewedProfessionals: builder.query({
      query: ({ ...args } = {}) => ({
        url: '/client/professionals/recently-viewed',
        method: 'GET',
        headers: { 'Content-Type': 'application/json' },
        params: { ...args },
        credentials: 'include',
      }),
      providesTags: ['Professionals'],
    }),
    getTopRatedProfessionals: builder.query({
      query: ({ ...args } = {}) => ({
        url: '/client/professionals/top-rated',
        method: 'GET',
        headers: { 'Content-Type': 'application/json' },
        params: { ...args },
        credentials: 'include',
      }),
      providesTags: ['Professionals'],
    }),
    getClientProfessionalById: builder.query({
      query: ({id, userId = null}) => ({
        url: `/client/professionals/${id}?clientId=${userId}`,
        method: 'GET',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'include',
      }),
      providesTags: (result, error, { id, userId }) => [{ type: 'Professionals', id, userId }],
    }),
    getProfessionalAvailability: builder.query({
      query: ({ professionalId, date }) => ({
        url: `/client/professionals/${professionalId}/availability`,
        method: 'GET',
        headers: { 'Content-Type': 'application/json' },
        params: { date },
        credentials: 'include',
      }),
      providesTags: (result, error, { professionalId, date }) => [
        { type: 'Availability', id: `${professionalId}-${date}` },
      ],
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
  }),
});

export const {
  useGetProfessionalsQuery,
  useGetRecommendedProfessionalsQuery,
  useGetRecentlyViewedProfessionalsQuery,
  useGetTopRatedProfessionalsQuery,
  useGetClientProfessionalByIdQuery,
  useGetProfessionalAvailabilityQuery,
  useGetAddressesQuery,
  useAddOrUpdateAddressMutation,
} = clientProfessionalApi;
