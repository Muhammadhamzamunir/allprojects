import React, { useEffect, useState, useRef } from 'react';
import { useDispatch, useSelector } from 'react-redux';
import {
  addServiceToBooking,
  removeServiceFromBooking,
  setBookingStep,
  selectSelectedServices,
  selectCurrentBookingStep,
  selectSelectedTimeSlot,
  selectSelectedAddress,
  selectBookingData,
  setSelectedAddress,
} from '../../../store/slices/clientBookingSlice';
import { selectCurrentUser } from '../../../store/slices/authSlice';
import { useGetClientProfessionalByIdQuery } from '../../../store/api/client/professionalApi';
import Services from '../professionalDetail/services';
import Availability from './availability/availability';
import AddressSelection from './addressSelection';
import Button from '../../../modules/atoms/button';
import BackArrow from '../../svgIcons/backArrow';
import Close from '../../svgIcons/close';
import Share from '../../svgIcons/share';
import SubserviceSelectionModal from './subserviceSelectionModal';
import { formatPrice } from '../../../utils/currencyUtils';
import { formatDuration } from '../../../utils/durationUtils';
import GoldStar from '../../svgIcons/goldStar';
import VerifiedIcon from '../../svgIcons/verifiedIccon';
import Confirmation from './confirmation';
import { useCreateClientBookingMutation, useUpdateClientBookingMutation } from '../../../store/api/client/bookingApi';
import { useCreateCheckoutSessionMutation } from '../../../store/api/client/paymentApi';
import Loader from '../../../modules/atoms/loader';

export default function CartModal({
  isOpen,
  onClose,
  initialService,
  professionalId: professionalIdProp,
}) {
  const dispatch = useDispatch();
  const user = useSelector(selectCurrentUser);
  const selectedServices = useSelector(selectSelectedServices);
  const currentStep = useSelector(selectCurrentBookingStep);
  const selectedTimeSlot = useSelector(selectSelectedTimeSlot);
  const selectedAddress = useSelector(selectSelectedAddress);
  const bookingData = useSelector(selectBookingData);
  const [showSubserviceModal, setShowSubserviceModal] = useState(false);
  const [serviceForSubserviceModal, setServiceForSubserviceModal] = useState(null);
  const processedServiceIdRef = useRef(null);
  const [error, setError] = useState('');
  const [showAddressModal, setShowAddressModal] = useState(false);
  const [createClientBooking, { isLoading: isCreatingBooking }] = useCreateClientBookingMutation();
  const [updateClientBooking, { isLoading: isUpdatingBooking }] = useUpdateClientBookingMutation();
  const [createCheckoutSession, { isLoading: isCreatingCheckoutSession }] = useCreateCheckoutSessionMutation();
  
  const { data: professionalDataResponse, isLoading: isLoadingProfessional } = useGetClientProfessionalByIdQuery(
    { id: professionalIdProp, userId: user?._id },
    { skip: !isOpen || !professionalIdProp || !user?._id }
  );
  
  const effectiveProfessionalData = professionalDataResponse?.data || bookingData?.professional;
  const effectiveCategories = professionalDataResponse?.data?.categories || [];
  const steps = [
    { id: 1, name: 'Services' },
    { id: 2, name: 'Availability & Address' },
    { id: 3, name: 'Confirmation' },
    { id: 4, name: 'Payment' },
  ];


  useEffect(() => {
    if (isOpen) {
      const originalOverflow = document.body.style.overflow;
      document.body.style.overflow = 'hidden';

      return () => {
        document.body.style.overflow = originalOverflow;
      };
    }
  }, [isOpen]);

  useEffect(() => {
    if (isOpen && initialService && !showSubserviceModal) {
      const serviceId = initialService._id;
      if (processedServiceIdRef.current === serviceId) {
        return;
      }
      processedServiceIdRef.current = serviceId;
      handleAddService(initialService);
    }
  }, [isOpen, initialService, bookingData, dispatch, showSubserviceModal]);


  // clear the error when the step changes
  useEffect(() => {
    setError('');
  }, [currentStep]);

  // show the error if the step is not valid
  useEffect(() => {
    if (!error) return;

    switch (currentStep) {
      case 1:
        if (selectedServices.length > 0) {
          setError('');
        }
        break;
      case 2:
        if (selectedTimeSlot) {
          setError('');
        }
        break;
      case 3:
        // Step 3 is confirmation, no validation needed
        break;
      default:
        break;
    }
  }, [currentStep, selectedServices, selectedTimeSlot, selectedAddress, error]);


  // handle the continue button click
  const handleContinue = () => {
    switch (currentStep) {
      case 1:
        if (selectedServices.length === 0) {
          setError('Please select at least one service to continue');
          return;
        }
        setError('');
        dispatch(setBookingStep(currentStep + 1));
        break;

      case 2:
        if (!selectedTimeSlot) {
          setError('Please select a date and time slot to continue');
          return;
        }
        setError('');
        // If address is already selected, go directly to step 3
        if (selectedAddress) {
          dispatch(setBookingStep(3));
        } else {
          setShowAddressModal(true);
        }
        break;

      case 3:
        setError('');
        const payload = createBookingPayload();
        console.log('payload', payload);

        if (bookingData?._id) {
          updateClientBooking({ bookingId: bookingData._id, ...payload }).unwrap().then((response) => {
            handlePayment(response?.data?._id);
          }).catch((error) => {
            console.log('error', error);
          });
        } else {
          createClientBooking(payload).unwrap().then((response) => {
            handlePayment(response?.data?._id);
          }).catch((error) => {
            console.log('error', error);
          });
        }

        break;

      case 4:
        console.log('selectedServices', selectedServices);
        console.log('selectedTimeSlot', selectedTimeSlot);
        console.log('selectedAddress', selectedAddress);
        console.log('currentStep', currentStep);
        console.log('Proceed to payment');
        break;

      default:
        break;
    }
  };

  function createBookingPayload() {
    const professionalId = effectiveProfessionalData?._id || effectiveProfessionalData?.id || null;

    const serviceId =
      selectedServices
        ?.filter(item => !item?.subService)
        ?.map(item => item?.service?._id || item?.service?.id)
        .filter(Boolean) || [];

    const subServiceId =
      selectedServices
        ?.filter(item => item?.subService)
        ?.map(item => item?.subService?._id || item?.subService?.id)
        .filter(Boolean) || [];

    const date = selectedTimeSlot?.date || null;
    const start_time = selectedTimeSlot?.time || null;

    const location = selectedAddress?.location;
    const bookingLocation = location
      ? {
        type: location.type || 'Point',
        coordinates: location.coordinates || null,
        address: location.address || '',
      }
      : null;

    return {
      professionalId,
      services: selectedServices.filter(item => !item?.subService),
      subServices: selectedServices.filter(item => item?.subService).map(item => item?.subService),
      serviceId,
      subServiceId,
      date,
      start_time,
      bookingLocation,
    };
  }

  async function handlePayment(data = {}) {
    createCheckoutSession({ bookingId: data }).unwrap().then(async (result) => {
      window.location.href = result.checkoutUrl;
    });
  }
  // handle the close button click
  const handleClose = () => {
    setShowSubserviceModal(false);
    setServiceForSubserviceModal(null);
    processedServiceIdRef.current = null;
    dispatch(setBookingStep(1));
    onClose();
  };

  // handle the add service button click
  const handleAddService = service => {
    const subServices = service?.subServices || [];
    const hasSubServices = subServices && Array.isArray(subServices) && subServices.length > 0;

    if (hasSubServices) {
      setServiceForSubserviceModal(service);
      setShowSubserviceModal(true);
    } else {
      dispatch(addServiceToBooking({ service: service, subService: null }));
    }
  };


  // handle the subservice selected button click
  const handleSubserviceSelected = (service, subService) => {
    setShowSubserviceModal(false);
    setServiceForSubserviceModal(null);
    dispatch(addServiceToBooking({ service, subService }));
  };

  // calculate the total price of the selected services
  const calculateTotal = () => {
    return selectedServices.reduce((total, item) => {
      const service = item.subService || item.service;
      const price =
        typeof service.price === 'number' ? service.price : parseFloat(service.price) || 0;
      return total + price;
    }, 0);
  };

  // Get currency from bookingData or first service
  const getCurrency = () => {
    if (bookingData?.currency) {
      return bookingData.currency;
    }
    if (selectedServices.length > 0) {
      const firstService = selectedServices[0].subService || selectedServices[0].service;
      return firstService?.currency || 'NGN';
    }
    return 'NGN';
  };

  // Get button text based on step and payment status
  const getButtonText = () => {
    if (isCreatingBooking || isCreatingCheckoutSession || isUpdatingBooking) {
      return <Loader size={18} color="#ffffff" />;
    }

    if (currentStep === 3 && bookingData?.paymentStatus !== 'successful') {
      const total = calculateTotal();
      const currency = getCurrency();
      return `Pay (${formatPrice(total, currency)})`;
    }

    if (currentStep === 4) {
      return 'Pay Now';
    }

    return 'Continue';
  };

  if (!isOpen) return null;

  return (
    <>
      <div className="fixed inset-0 z-50 min-h-screen bg-white overflow-y-auto">
        <div className="px-4 lg:px-8 py-3 sm:py-4">
          <div className="flex items-center justify-between">
            <button
              onClick={() => {
                if (currentStep > 1) {
                  dispatch(setBookingStep(currentStep - 1));
                } else {
                  handleClose();
                }
              }}
              className="w-12 h-8 sm:w-14 sm:h-9 lg:w-16 lg:h-10 flex items-center cursor-pointer justify-center bg-[#004D4D] hover:bg-[#003333] transition-colors rounded-lg"
              aria-label={currentStep > 1 ? 'Back' : 'Close'}
            >
              <BackArrow className="w-4 h-4 sm:w-5 sm:h-5 text-white rotate-270" />
            </button>
            <button
              onClick={handleClose}
              className="w-12 h-8 sm:w-14 sm:h-9 lg:w-16 lg:h-10 flex items-center cursor-pointer justify-center bg-[#004D4D] hover:bg-[#003333] transition-colors rounded-lg"
              aria-label="Close"
            >
              <Close className="w-4 h-4 sm:w-5 sm:h-5 text-white" />
            </button>
          </div>
          {/* Breadcrumbs */}
          <div className="flex mt-4 sm:mt-6 lg:mt-8 items-center gap-1 sm:gap-2 text-xs sm:text-sm text-[#7D7D7D] font-outfit overflow-x-auto pb-2">
            {steps.map((step, index) => (
              <React.Fragment key={step.id}>
                <button
                  onClick={() => {
                    // Allow navigation to previous steps or current step
                    if (currentStep === 4) {
                      return;
                    }
                    if (step.id <= currentStep) {
                      dispatch(setBookingStep(step.id));
                    }
                  }}
                  className={`font-normal whitespace-nowrap ${step.id <= currentStep ? 'text-[#1C1C1C] cursor-pointer hover:underline' : 'text-[#7D7D7D] cursor-default'} disabled:opacity-50 disabled:cursor-not-allowed`}
                  disabled={step.id > currentStep || currentStep === 4}
                >
                  {step.name}
                </button>
                {index < steps.length - 1 && <span className="mx-1">{'>'}</span>}
              </React.Fragment>
            ))}
          </div>
        </div>

        {/* Content */}
        <div className="px-4 lg:px-8 py-4 sm:py-6">
          <div className="flex flex-col lg:flex-row gap-4 sm:gap-6 lg:gap-8">
            <div className="w-full lg:w-[60%]">
              {currentStep === 1 && (
                isLoadingProfessional && !effectiveCategories.length ? (
                  <div className="flex justify-center items-center py-10">
                    <Loader size={40} color="#004C4C" />
                  </div>
                ) : (
                  <Services
                    categories={effectiveCategories}
                    onAddService={handleAddService}
                    onRemoveService={(service, subService) => {
                      dispatch(removeServiceFromBooking({ service, subService }));
                    }}
                  />
                )
              )}
              {currentStep === 2 && (
                isLoadingProfessional && !effectiveProfessionalData ? (
                  <div className="flex justify-center items-center py-10">
                    <Loader size={40} color="#004C4C" />
                  </div>
                ) : (
                  <Availability
                    professionalId={effectiveProfessionalData?._id || professionalIdProp}
                    workingHours={effectiveProfessionalData?.profile?.workingHours || []}
                    onValidationError={error => setError(error)}
                    professionalImage={effectiveProfessionalData?.profile?.profilePicture || '/dummyUser.png'}
                  />
                )
              )}
              {(currentStep === 3 || currentStep === 4) && (
                <Confirmation professionalData={effectiveProfessionalData} currentStep={currentStep} />
              )}
            </div>

            <div className="w-full lg:w-[40%]">
              <div className="bg-[#F3F3F3] rounded-[20px] sm:rounded-[28px] p-5 sm:p-6 lg:p-[34px] lg:sticky lg:top-24 flex flex-col justify-between min-h-0 lg:min-h-[509px]">
                <div className="flex flex-col gap-4 sm:gap-5 lg:gap-[21px]">
                  {/* Professional Info Section */}
                  {effectiveProfessionalData && (
                    <div className="relative">
                      <div className="flex items-start gap-3 sm:gap-[10px]">
                        <img
                          src={effectiveProfessionalData.profile?.profilePicture || '/dummyUser.png'}
                          alt={effectiveProfessionalData.name}
                          className="w-16 h-16 sm:w-20 sm:h-20 lg:w-[85px] lg:h-[85px] rounded-xl sm:rounded-2xl object-cover shrink-0"
                          onError={e => {
                            e.target.src = '/dummyUser.png';
                          }}
                        />
                        <div className="flex flex-col gap-2 sm:gap-3 flex-1 min-w-0">
                          <div className="flex flex-col gap-1 sm:gap-2">
                            <div className="flex items-center gap-1.5 sm:gap-2">
                              <p className="text-[#2E2E2E] font-outfit font-semibold text-base sm:text-lg lg:text-[20px] leading-[1.26] tracking-[-0.2px] truncate">
                                {effectiveProfessionalData.name}
                              </p>
                              {effectiveProfessionalData.kycVerified && <VerifiedIcon className="w-4 h-4 sm:w-5 sm:h-5 shrink-0" />}
                            </div>
                            {effectiveProfessionalData?.reviewStats && (
                              <div className="flex items-center gap-[3.57px]">
                                <div className="flex items-center gap-[0.6px]">
                                  <span className="text-black font-outfit font-normal text-[10px] sm:text-[11.9px] leading-[1.21] tracking-[-0.95px]">
                                    {Number(effectiveProfessionalData?.reviewStats?.averageRating).toFixed(
                                      1
                                    )}
                                  </span>
                                  <GoldStar className="w-[8px] h-[8px] sm:w-[10.12px] sm:h-[10.12px] text-[#EFBF00]" />
                                </div>
                                <span className="text-black font-outfit font-normal text-[10px] sm:text-[11.9px] leading-[1.21] tracking-[-0.95px]">
                                  ({effectiveProfessionalData?.reviewStats?.totalReviews})
                                </span>
                              </div>
                            )}
                          </div>
                        </div>
                      </div>
                      {/* Share Button - Positioned absolutely */}
                      <button className="absolute top-0 right-0 flex items-center gap-1 sm:gap-[6px] text-[#0A2E2E] hover:text-[#003333] transition-colors">
                        <Share className="w-4 h-4 sm:w-[17px] sm:h-[17px] text-[#0A2E2E]" />
                        <span className="hidden sm:inline text-[12px] sm:text-[14px] font-outfit font-normal leading-[1.26] tracking-[-0.56px]">
                          Share
                        </span>
                      </button>
                      {/* Divider Line */}
                      <div className="border-t border-black/20 mt-4 sm:mt-5 lg:mt-[21px]"></div>
                    </div>
                  )}

                  {/* Selected Services Section */}
                  <div className="flex flex-col gap-4 sm:gap-5 lg:gap-[21px]">
                    {selectedServices.length > 0 ? (
                      selectedServices.map((item, index) => {
                        // Use subservice if available, otherwise use main service
                        const service = item.subService || item.service;
                        const serviceName = item.subService
                          ? item.subService.title || item.subService.name
                          : item.service.title;
                        const serviceDuration = service.duration;
                        const servicePrice =
                          typeof service.price === 'number'
                            ? service.price
                            : parseFloat(service.price) || 0;

                        return (
                          <div key={`${item.service._id || item.service.id}-${index}`}>
                            <div className="flex flex-col gap-2 sm:gap-[9px]">
                              <div className="flex items-start sm:items-center justify-between gap-2 sm:gap-[10px]">
                                <p className="text-[#1C1C1C] font-outfit font-normal text-base sm:text-lg lg:text-[20px] leading-[1.26] flex-1 break-words">
                                  {serviceName}
                                </p>
                                <p className="text-[#1C1C1C] font-outfit font-bold text-base sm:text-lg lg:text-[20px] leading-[1.26] shrink-0">
                                  {formatPrice(servicePrice, service.currency)}
                                </p>
                              </div>
                              {serviceDuration && (
                                <p className="text-[#888888] font-outfit font-normal text-xs sm:text-sm lg:text-[14px] leading-[1.26]">
                                  {formatDuration(serviceDuration)}
                                </p>
                              )}
                            </div>
                            {/* Divider Line */}
                            {index < selectedServices.length - 1 && (
                              <div className="border-t border-black/20 mt-4 sm:mt-5 lg:mt-[21px]"></div>
                            )}
                          </div>
                        );
                      })
                    ) : (
                      <p className="text-[#888888] text-xs sm:text-sm lg:text-[14px] font-outfit text-center py-3 sm:py-4">
                        No service selected
                      </p>
                    )}
                  </div>

                  {/* Total Section */}
                  {selectedServices.length > 0 && (
                    <>
                      {/* Divider Line */}
                      <div className="border-t border-black/20"></div>
                      <div className="flex items-center justify-between gap-2 sm:gap-[10px]">
                        <p className="text-[#1C1C1C] font-outfit font-bold text-base sm:text-lg lg:text-[20px] leading-[1.26]">
                          Total
                        </p>
                        <p className="text-[#1C1C1C] font-outfit font-bold text-base sm:text-lg lg:text-[20px] leading-[1.26]">
                          {formatPrice(calculateTotal(), getCurrency())}
                        </p>
                      </div>
                    </>
                  )}
                </div>


                {currentStep !== 4 && <div className="flex flex-col gap-2 sm:gap-3 mt-6 sm:mt-8 lg:mt-[47px]">
                  <Button
                    variant="tertiary"
                    className="w-full py-3 sm:py-4 lg:py-5 px-4 sm:px-5 lg:px-6 rounded-[10.7px] bg-[#004D4D] text-white font-outfit font-medium text-sm sm:text-base leading-[1.26] hover:bg-[#003333]"
                    onClick={handleContinue}
                    disabled={isCreatingBooking}
                  >
                    {getButtonText()}
                  </Button>
                  {error && (
                    <div className="w-full">
                      <p className="text-red-600 font-outfit text-xs sm:text-sm text-left">{error}</p>
                    </div>
                  )}
                </div>}
              </div>
            </div>
          </div>
        </div>
      </div>

      {/* Subservice Selection Modal */}
      {showSubserviceModal && serviceForSubserviceModal && (
        <SubserviceSelectionModal
          service={serviceForSubserviceModal}
          onClose={() => {
            setShowSubserviceModal(false);
            setServiceForSubserviceModal(null);
          }}
          onSelect={(service, subService) => handleSubserviceSelected(service, subService)}
        />
      )}

      {/* Address Selection Modal */}
      {showAddressModal && (
        <AddressSelection
          isOpen={showAddressModal}
          selectedAddress={selectedAddress}
          onAddressSelect={address => {
            dispatch(setSelectedAddress(address));
          }}
          onContinue={() => {
            // Move to step 3 after clicking Continue
            setShowAddressModal(false);
            dispatch(setBookingStep(3));
          }}
          onClose={() => {
            // Allow closing - user can go back to select time slot
            setShowAddressModal(false);
          }}
        />
      )}
    </>
  );
}
