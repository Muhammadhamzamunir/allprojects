import { apiSlice } from '../apiSlice';

export const favoritesApi = apiSlice.injectEndpoints({
  endpoints: (builder) => ({
    getFavorites: builder.query({
      query: (id) => ({
        url: `/client/favorites?user_id=${id}`,
        method: 'GET',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'include',
      }),
      providesTags: ['Favorites'],
    }),
    addFavorite: builder.mutation({
      query: ({id, professionalId }) => ({
        url: `/client/favorites?user_id=${id}`,
        method: 'POST',
        body: { professionalId },
        headers: { 'Content-Type': 'application/json' },
        credentials: 'include',
      }),
      invalidatesTags: ['Favorites'],
    }),
    removeFavorite: builder.mutation({
      query: ({id, professionalId }) => ({
        url: `/client/favorites?user_id=${id}`,
        body: { professionalId },
        method: 'DELETE',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'include',
      }),
      invalidatesTags: ['Favorites'],
    }),
  }),
});

export const { useGetFavoritesQuery, useAddFavoriteMutation, useRemoveFavoriteMutation } = favoritesApi;