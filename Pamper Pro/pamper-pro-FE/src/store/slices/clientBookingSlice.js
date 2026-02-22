import { createSlice } from '@reduxjs/toolkit';

const initialState = {
  selectedServices: [], // Array of { service, subService }
  currentStep: 1, // 1: Services, 2: Availability, 3: Confirmation, 4: Payment
  selectedDate: null, // Selected date for booking (Date object or string)
  selectedTimeSlot: null, // Selected time slot { date, time, nextTime }
  selectedAddress: null, // Selected address { type, address }
  bookingData: null, // Full booking data when refilling from existing booking
};

const clientBookingSlice = createSlice({
  name: 'clientBooking',
  initialState,
  reducers: {
    addServiceToBooking(state, action) {
      const { service, subService } = action.payload;
      const serviceId = service._id || service.id;

      const existingServiceIndex = state.selectedServices.findIndex(item => {
        const itemServiceId = item.service._id || item.service.id;
        return itemServiceId === serviceId;
      });

      if (existingServiceIndex >= 0) {
        state.selectedServices[existingServiceIndex] = {
          service,
          subService: subService || null,
        };
      } else {
        state.selectedServices.push({
          service,
          subService: subService || null,
        });
      }
    },
    removeServiceFromBooking(state, action) {
      const { service } = action.payload;
      const serviceId = service._id || service.id;

      state.selectedServices = state.selectedServices.filter(item => {
        const itemServiceId = item.service._id || item.service.id;
        return itemServiceId !== serviceId;
      });
    },
    clearBookingCart(state) {
      state.selectedServices = [];
    },
    setBookingStep(state, action) {
      state.currentStep = action.payload;
    },
    resetBookingFlow(state) {
      state.selectedServices = [];
      state.currentStep = 1;
      state.selectedDate = null;
      state.selectedTimeSlot = null;
      state.selectedAddress = null;
      state.bookingData = null;
    },
    setSelectedAddress(state, action) {
      state.selectedAddress = action.payload;
    },
    setSelectedDate(state, action) {
      state.selectedDate = action.payload;
    },
    setSelectedTimeSlot(state, action) {
      state.selectedTimeSlot = action.payload;
    },
    populateCartFromBooking(state, action) {
      const { booking, step } = action.payload;
      
      // Clear existing cart
      state.selectedServices = [];
      state.selectedTimeSlot = null;
      state.selectedAddress = null;
      
      // Populate services and subservices
      const serviceMap = new Map();
      
      // Handle main services (if any)
      if (booking.services && Array.isArray(booking.services) && booking.services.length > 0) {
        booking.services.forEach(service => {
          const serviceId = service._id || service.id || service.serviceId;
          if (serviceId) {
            serviceMap.set(serviceId, {
              service: {
                _id: serviceId,
                id: serviceId,
                ...service,
              },
              subService: null,
            });
          }
        });
      }
      
      // Handle subservices
      if (booking.subServices && Array.isArray(booking.subServices) && booking.subServices.length > 0) {
        booking.subServices.forEach(subServiceData => {
          const subServiceId = subServiceData.subServiceId || subServiceData._id || subServiceData.id;
          const serviceId = subServiceData.serviceId;
          
          // Construct subService object from available data
          const subService = {
            _id: subServiceId,
            id: subServiceId,
            subServiceId: subServiceId,
            title: subServiceData.title,
            name: subServiceData.title,
            price: subServiceData.price,
            currency: subServiceData.currency,
            duration: subServiceData.duration,
            ...subServiceData,
          };
          
          // Construct or find parent service
          let parentService = null;
          
          // Try to find parent service from booking.services array
          if (booking.services && Array.isArray(booking.services) && booking.services.length > 0) {
            parentService = booking.services.find(
              s => (s._id || s.id || s.serviceId) === serviceId
            );
          }
          
          // If parent service not found, create a minimal service object
          if (!parentService && serviceId) {
            parentService = {
              _id: serviceId,
              id: serviceId,
              serviceId: serviceId,
              // We don't have service details, so we'll use minimal data
              // The cart modal should handle this gracefully
            };
          }
          
          if (parentService && serviceId) {
            if (serviceMap.has(serviceId)) {
              // Update existing service entry with subservice
              serviceMap.get(serviceId).subService = subService;
            } else {
              // Add new service entry with subservice
              serviceMap.set(serviceId, {
                service: {
                  _id: serviceId,
                  id: serviceId,
                  ...parentService,
                },
                subService,
              });
            }
          }
        });
      }
      
      // Convert map to array
      state.selectedServices = Array.from(serviceMap.values());
      
      // Populate time slot and date
      if (booking.date && booking.start_time) {
        state.selectedTimeSlot = {
          date: booking.date,
          time: booking.start_time,
          nextTime: booking.end_time || null,
        };
        // Also set selectedDate for the date swiper
        state.selectedDate = booking.date;
      }
      
      // Populate address
      if (booking.bookingLocation) {
        state.selectedAddress = {
          type: booking.bookingLocation.type || 'Point',
          address: booking.bookingLocation.address || '',
          location: {
            type: booking.bookingLocation.type || 'Point',
            coordinates: booking.bookingLocation.coordinates || null,
            address: booking.bookingLocation.address || '',
          },
        };
      }
      
      // Store the full booking data
      state.bookingData = booking;
      
      // Set step to confirmation (step 3) since we're refilling from existing booking
      state.currentStep = step;
    },
    setBookingData(state, action) {
      state.bookingData = action.payload;
    },
    resetTimeAndDate(state) {
      // Only reset time slot and date, keep services and other data
      state.selectedDate = null;
      state.selectedTimeSlot = null;
      // Navigate to step 2 (Availability) to allow reselecting time/date
      state.currentStep = 2;
    },
  },
});

export const {
  addServiceToBooking,
  removeServiceFromBooking,
  clearBookingCart,
  setBookingStep,
  resetBookingFlow,
  setSelectedDate,
  setSelectedTimeSlot,
  setSelectedAddress,
  populateCartFromBooking,
  setBookingData,
  resetTimeAndDate,
} = clientBookingSlice.actions;

export const selectSelectedServices = state => state.clientBooking.selectedServices;
export const selectCurrentBookingStep = state => state.clientBooking.currentStep;
export const selectSelectedDate = state => state.clientBooking.selectedDate;
export const selectSelectedTimeSlot = state => state.clientBooking.selectedTimeSlot;
export const selectSelectedAddress = state => state.clientBooking.selectedAddress;
export const selectBookingData = state => state.clientBooking.bookingData;

export default clientBookingSlice.reducer;
