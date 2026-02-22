import { configureStore, createListenerMiddleware } from '@reduxjs/toolkit';
import { setupListeners } from '@reduxjs/toolkit/query';
import { apiSlice } from './api/apiSlice';
import authReducer, { logout } from './slices/authSlice';
import tableReducer from './slices/tableSlice';
import professionalProfileReducer from './slices/professionalProfileSlice';
import clientBookingReducer from './slices/clientBookingSlice';
import locationReducer from './slices/locationSlice';


const listenerMiddleware = createListenerMiddleware();

listenerMiddleware.startListening({
  actionCreator: logout,
  effect: async (action, listenerApi) => {
    listenerApi.dispatch(apiSlice.util.resetApiState());
  },
});

export const store = configureStore({
  reducer: {
    [apiSlice.reducerPath]: apiSlice.reducer,
    auth: authReducer,
    table: tableReducer,
    professionalProfile: professionalProfileReducer,
    clientBooking: clientBookingReducer,
    location: locationReducer,
  },
  middleware: function (getDefaultMiddleware) {
    return getDefaultMiddleware({
      serializableCheck: {
        ignoredActions: ['persist/PERSIST', 'persist/REHYDRATE'],
        ignoredPaths: ['api'],
      },
    })
      .concat(apiSlice.middleware)
      .prepend(listenerMiddleware.middleware);
  },
});

setupListeners(store.dispatch);

export const createStore = () => store;

export default store;
