import { createSlice } from '@reduxjs/toolkit';

const initialState = {
  profileData: null,
  profileComplete: false,
  hasProfile: false,
  hasPortfolio: false,
  hasService: false,
  firstService: null,
  profile: {},
};

const professionalProfileSlice = createSlice({
  name: 'professionalProfile',
  initialState,
  reducers: {
    setProfessionalProfile(state, action) {
      const data = action.payload || {};
      state.profileData = data;
      state.profileComplete = data.profileComplete || false;
      state.hasProfile = data.hasProfile || false;
      state.hasPortfolio = data.hasPortfolio || false;
      state.hasService = data.hasService || false;
      state.firstService = data.firstService || null;
      state.profile = data.profile || {};
    },
    clearProfessionalProfile(state) {
      state.profileData = null;
      state.profileComplete = false;
      state.hasProfile = false;
      state.hasPortfolio = false;
      state.hasService = false;
      state.firstService = null;
      state.profile = {};
    },
  },
});

export const { setProfessionalProfile, clearProfessionalProfile } =
  professionalProfileSlice.actions;

export const selectProfessionalProfileData = state => state.professionalProfile.profileData;
export const selectProfileComplete = state => state.professionalProfile.profileComplete;
export const selectHasProfile = state => state.professionalProfile.hasProfile;
export const selectHasPortfolio = state => state.professionalProfile.hasPortfolio;
export const selectHasService = state => state.professionalProfile.hasService;
export const selectFirstService = state => state.professionalProfile.firstService;
export const selectProfile = state => state.professionalProfile.profile;

export default professionalProfileSlice.reducer;
