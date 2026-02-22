import React, { useState } from 'react';
import { useGetAddressesQuery, useAddOrUpdateAddressMutation } from '../../../store/api/client/professionalApi';
import Loader from '../../../modules/atoms/loader';
import { useSelector } from 'react-redux';
import { selectCurrentUser } from '../../../store/slices/authSlice';
import AddAddressModal from '../../../modules/molecules/addAddressModal';
import { Home as HomeIcon } from '../../svgIcons/home';
import { Work as WorkIcon } from '../../svgIcons/work';
import Button from '../../../modules/atoms/button';

export default function AddressSection() {
  const user = useSelector(selectCurrentUser);
  const { data: addressesData, isLoading, refetch } = useGetAddressesQuery(user?._id, {
    skip: !user?._id,
  });
  const [addOrUpdateAddress, { isLoading: isSavingAddress }] = useAddOrUpdateAddressMutation();
  const [showAddAddressFormModal, setShowAddAddressFormModal] = useState(false);
  const [selectedAddressType, setSelectedAddressType] = useState(null);

  const hasAnyAddress =
    addressesData?.data?.homeAddress ||
    addressesData?.data?.workAddress ||
    addressesData?.data?.customAddresses?.length > 0;

  const handleSelect = type => {
    setSelectedAddressType(type);
    setShowAddAddressFormModal(true);
  };

  const handleSaveAddress = async addressData => {
    try {
      let updatePayload = {};
      if (selectedAddressType === 'home') {
        updatePayload.homeAddress = addressData;
      } else if (selectedAddressType === 'work') {
        updatePayload.workAddress = addressData;
      } else if (selectedAddressType === 'custom') {
        updatePayload.customAddresses = [...(addressesData?.data?.customAddresses || []), addressData];
      } else {
        updatePayload.customAddresses = [addressData];
      }
      await addOrUpdateAddress(updatePayload).unwrap();
      refetch();
      setShowAddAddressFormModal(false);
      setSelectedAddressType(null);
    } catch (error) {
      console.error('Error saving address:', error);
    }
  };

  return (
    <>
      <div className="bg-[#F3F3F3] rounded-[16px] sm:rounded-[20px] p-4 sm:p-5 md:p-6 w-full">
        <h2 className="text-lg sm:text-xl md:text-[22px] font-medium text-black font-outfit tracking-[-0.44px] mb-4 sm:mb-5 md:mb-6">
          My addresses
        </h2>

        {isLoading ? (
          <div className="w-full py-6 sm:py-8 md:py-10 text-center">
            <Loader size={40} color="#004D4C" />
          </div>
        ) : (
          <div className="flex flex-col gap-3 sm:gap-4 md:gap-[20px]">
            {hasAnyAddress ? (
              <>
                {addressesData?.data?.homeAddress && (
                  <div className="border rounded-[10px] sm:rounded-[14px] px-3 sm:px-4 md:px-[22px] py-3 sm:py-4 md:py-[16px] border-[rgba(2,2,2,0.15)] bg-white">
                    <div className="flex gap-3 sm:gap-4 md:gap-[16px] items-center">
                      <div className="flex items-center justify-center p-2 sm:p-3 md:p-[16px] rounded-[18px] sm:rounded-[22px] md:rounded-[26px] w-10 h-10 sm:w-12 sm:h-12 md:size-[52px] bg-[#E7EAEA] shrink-0">
                        <HomeIcon className="text-[#AD971F] w-4 h-4 sm:w-5 sm:h-5" />
                      </div>
                      <div className="flex flex-col gap-1 sm:gap-[4px] items-start text-left flex-1 min-w-0">
                        <p className="font-outfit font-medium text-base sm:text-lg md:text-[18px] tracking-[-0.54px] text-[#2E2E2E] truncate w-full">
                          Home
                        </p>
                        <p className="font-outfit font-normal text-xs sm:text-sm md:text-[14px] tracking-[-0.42px] text-[#565A73] line-clamp-2 break-words">
                          {addressesData?.data?.homeAddress?.address ||
                            addressesData?.data?.homeAddress?.location?.address}
                        </p>
                      </div>
                    </div>
                  </div>
                )}

                {addressesData?.data?.workAddress && (
                  <div className="border rounded-[10px] sm:rounded-[14px] px-3 sm:px-4 md:px-[22px] py-3 sm:py-4 md:py-[16px] border-[rgba(2,2,2,0.15)] bg-white">
                    <div className="flex gap-3 sm:gap-4 md:gap-[16px] items-center">
                      <div className="flex items-center justify-center p-2 sm:p-3 md:p-[16px] rounded-[18px] sm:rounded-[22px] md:rounded-[26px] w-10 h-10 sm:w-12 sm:h-12 md:size-[52px] bg-[#E7EAEA] shrink-0">
                        <WorkIcon className="text-[#AD971F] w-4 h-4 sm:w-5 sm:h-5" />
                      </div>
                      <div className="flex flex-col gap-1 sm:gap-[4px] items-start text-left flex-1 min-w-0">
                        <p className="font-outfit font-medium text-base sm:text-lg md:text-[18px] tracking-[-0.54px] text-[#2E2E2E] truncate w-full">
                          Work
                        </p>
                        <p className="font-outfit font-normal text-xs sm:text-sm md:text-[14px] tracking-[-0.42px] text-[#565A73] line-clamp-2 break-words">
                          {addressesData?.data?.workAddress?.address ||
                            addressesData?.data?.workAddress?.location?.address}
                        </p>
                      </div>
                    </div>
                  </div>
                )}

                {addressesData?.data?.customAddresses?.map((address, index) => (
                  <div
                    key={index}
                    className="border rounded-[10px] sm:rounded-[14px] px-3 sm:px-4 md:px-[22px] py-3 sm:py-4 md:py-[16px] border-[rgba(2,2,2,0.15)] bg-white"
                  >
                    <div className="flex gap-3 sm:gap-4 md:gap-[16px] items-center">
                      <div className="flex items-center justify-center p-2 sm:p-3 md:p-[16px] rounded-[18px] sm:rounded-[22px] md:rounded-[26px] w-10 h-10 sm:w-12 sm:h-12 md:size-[52px] bg-[#E7EAEA] shrink-0">
                        <HomeIcon className="text-[#AD971F] w-4 h-4 sm:w-5 sm:h-5" />
                      </div>
                      <div className="flex flex-col gap-1 sm:gap-[4px] items-start text-left flex-1 min-w-0">
                        <p className="font-outfit font-medium text-base sm:text-lg md:text-[18px] tracking-[-0.54px] text-[#2E2E2E] truncate w-full">
                          {address?.label || 'Custom Address'}
                        </p>
                        <p className="font-outfit font-normal text-xs sm:text-sm md:text-[14px] tracking-[-0.42px] text-[#565A73] line-clamp-2 break-words">
                          {address?.location?.address || address?.address}
                        </p>
                      </div>
                    </div>
                  </div>
                ))}
              </>
            ) : (
              <div className="flex flex-col gap-3 sm:gap-4 md:gap-[20px] min-h-32 sm:min-h-44">
                <button
                  type="button"
                  onClick={() => handleSelect('home')}
                  className="group border rounded-[10px] sm:rounded-[14px] px-3 sm:px-4 md:px-[22px] py-3 sm:py-4 md:py-[16px] transition-all border-[rgba(2,2,2,0.15)] bg-white hover:bg-[#004D4D] cursor-pointer"
                >
                  <div className="flex gap-3 sm:gap-4 md:gap-[16px] items-center">
                    <div className="flex items-center justify-center p-2 sm:p-3 md:p-[16px] rounded-[18px] sm:rounded-[22px] md:rounded-[26px] w-10 h-10 sm:w-12 sm:h-12 md:size-[52px] bg-[#E7EAEA] group-hover:bg-[rgba(231,234,234,0.14)] transition-all shrink-0">
                      <HomeIcon className="text-[#AD971F] group-hover:text-white transition-colors w-4 h-4 sm:w-5 sm:h-5" />
                    </div>
                    <div className="flex flex-col gap-1 sm:gap-[4px] items-start text-left flex-1">
                      <p className="font-outfit font-medium text-base sm:text-lg md:text-[18px] tracking-[-0.54px] text-[#2E2E2E] group-hover:text-white transition-colors">
                        Home
                      </p>
                      <p className="font-outfit font-normal text-xs sm:text-sm md:text-[14px] tracking-[-0.42px] text-[#565A73] group-hover:text-white transition-colors">
                        Add a home address
                      </p>
                    </div>
                  </div>
                </button>

                <button
                  type="button"
                  onClick={() => handleSelect('work')}
                  className="group border rounded-[10px] sm:rounded-[14px] px-3 sm:px-4 md:px-[22px] py-3 sm:py-4 md:py-[16px] transition-all border-[rgba(2,2,2,0.15)] bg-white hover:bg-[#004D4D] cursor-pointer"
                >
                  <div className="flex gap-3 sm:gap-4 md:gap-[16px] items-center">
                    <div className="flex items-center justify-center p-2 sm:p-3 md:p-[16px] rounded-[18px] sm:rounded-[22px] md:rounded-[26px] w-10 h-10 sm:w-12 sm:h-12 md:size-[52px] bg-[#E7EAEA] group-hover:bg-[rgba(231,234,234,0.14)] transition-all shrink-0">
                      <WorkIcon className="text-[#AD971F] group-hover:text-white transition-colors w-4 h-4 sm:w-5 sm:h-5" />
                    </div>
                    <div className="flex flex-col gap-1 sm:gap-[4px] items-start text-left flex-1">
                      <p className="font-outfit font-medium text-base sm:text-lg md:text-[18px] tracking-[-0.54px] text-[#2E2E2E] group-hover:text-white transition-colors">
                        Work
                      </p>
                      <p className="font-outfit font-normal text-xs sm:text-sm md:text-[14px] tracking-[-0.42px] text-[#565A73] group-hover:text-white transition-colors">
                        Add a work address
                      </p>
                    </div>
                  </div>
                </button>
              </div>
            )}

            {hasAnyAddress && (
              <Button
                type="button"
                variant="outline"
                size="xl"
                className="w-full sm:w-auto max-w-full sm:max-w-54! mt-2 sm:mt-4 text-sm sm:text-base"
                onClick={() => {
                  setSelectedAddressType('custom');
                  setShowAddAddressFormModal(true);
                }}
              >
                Add More Address
              </Button>
            )}
          </div>
        )}
      </div>

      <AddAddressModal
        open={showAddAddressFormModal}
        onClose={() => {
          if (isSavingAddress) {
            return;
          }
          setShowAddAddressFormModal(false);
          setSelectedAddressType(null);
        }}
        onSave={handleSaveAddress}
        addressType={selectedAddressType || 'custom'}
        isSaving={isSavingAddress}
      />
    </>
  );
}

