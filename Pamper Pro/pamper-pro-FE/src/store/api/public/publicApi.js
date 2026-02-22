import { apiSlice } from '../apiSlice';

export const publicApi = apiSlice.injectEndpoints({
  endpoints: (builder) => ({
    getMainServices: builder.query({
      query: () => '/public/main-services',
      providesTags: ['MainServices'],
    }),
  }),
});

export const { useGetMainServicesQuery } = publicApi;