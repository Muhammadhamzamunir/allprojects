import { createSlice } from '@reduxjs/toolkit';

const initialState = {
  currentLocation: null, 
};

const locationSlice = createSlice({
  name: 'location',
  initialState,
  reducers: {
    setCurrentLocation(state, action) {
      state.currentLocation = action.payload;
    },
    clearLocation(state) {
      state.currentLocation = null;
    },
  },
});

export const { setCurrentLocation, clearLocation } = locationSlice.actions;

export const selectCurrentLocation = state => state.location.currentLocation;

export default locationSlice.reducer;

