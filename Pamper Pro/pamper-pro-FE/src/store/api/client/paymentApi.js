import { apiSlice } from "../apiSlice";

export const paymentApi = apiSlice.injectEndpoints({
  endpoints: (builder) => ({
    createCheckoutSession: builder.mutation({
      query: (data) => ({
        url: '/payment/create-checkout-session',
        method: 'POST',
        body: data,
      }),
    }),
  }),
});

export const { useCreateCheckoutSessionMutation } = paymentApi;