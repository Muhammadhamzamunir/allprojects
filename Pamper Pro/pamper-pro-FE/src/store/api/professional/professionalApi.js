import { apiSlice } from '../apiSlice';

export const professionalApi = apiSlice.injectEndpoints({
  endpoints: builder => ({
    getProfessionalDetails: builder.query({
      query: ({ ...args } = {}) => ({
        url: '/professional/details',
        method: 'GET',
        headers: {
          'Content-Type': 'application/json',
        },
        params: {
          ...args,
        },
        credentials: 'include',
      }),
      providesTags: ['ProfessionalDetails'],
    }),
    updateProfessionalProfile: builder.mutation({
      query: body => ({
        url: '/professional/profile',
        method: 'PATCH',
        body,
      }),
      invalidatesTags: ['ProfessionalDetails'],
    }),
  }),
});

export const {
  useGetProfessionalDetailsQuery,
  useLazyGetProfessionalDetailsQuery,
  useUpdateProfessionalProfileMutation,
} = professionalApi;
