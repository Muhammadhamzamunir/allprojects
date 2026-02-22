import { apiSlice } from './apiSlice';

export const personaApi = apiSlice.injectEndpoints({
  endpoints: builder => {
    return {
      recordPersonaInquiry: builder.mutation({
        query: function buildRecordPersonaInquiryQuery(payload) {
          return {
            url: '/persona/inquiries',
            method: 'POST',
            body: payload,
          };
        },
        invalidatesTags: ['User'],
      }),
    };
  },
});

export const { useRecordPersonaInquiryMutation } = personaApi;
