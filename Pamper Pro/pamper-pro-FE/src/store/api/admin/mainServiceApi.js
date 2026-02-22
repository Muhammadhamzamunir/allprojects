import { apiSlice } from '../apiSlice';

export const mainServiceApi = apiSlice.injectEndpoints({
  endpoints: builder => ({
    getMainServices: builder.query({
      query: (params) => `/public/main-services?${new URLSearchParams(params).toString()}`,
      providesTags: ['MainServices'],
    }),
    getMainServiceById: builder.query({
      query: (id) => `/admin/main-services/${id}`,
      providesTags: (result, error, id) => [{ type: 'MainServices', id }],
    }),
    createMainService: builder.mutation({
      query: (formData) => ({
        url: '/admin/main-services',
        method: 'POST',
        body: formData,
      }),
      invalidatesTags: ['MainServices'],
    }),
    updateMainService: builder.mutation({
      query: ({ id, formData }) => ({
        url: `/admin/main-services/${id}`,
        method: 'PUT',
        body: formData,
      }),
      invalidatesTags: (result, error, { id }) => [{ type: 'MainServices', id }, 'MainServices'],
    }),
    getMainServicesCount: builder.query({
      query: () => '/admin/main-services/count',
      providesTags: ['MainServicesCount'],
    }),
  }),
});
export const { 
  useGetMainServicesQuery, 
  useGetMainServiceByIdQuery,
  useCreateMainServiceMutation, 
  useUpdateMainServiceMutation,
  useGetMainServicesCountQuery 
} = mainServiceApi;