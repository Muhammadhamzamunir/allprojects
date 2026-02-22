import React, { useState, useEffect } from 'react';
import { useGetAddressesQuery, useAddOrUpdateAddressMutation } from '../../../store/api/client/professionalApi';
import Loader from '../../../modules/atoms/loader';
import { useSelector } from 'react-redux';
import { selectCurrentUser } from '../../../store/slices/authSlice';
import ModalComponent from '../../../modules/atoms/modal';
import AddAddressModal from '../../../modules/molecules/addAddressModal';
import { Home as HomeIcon } from '../../svgIcons/home';
import { Work as WorkIcon } from '../../svgIcons/work';
import Button from '../../../modules/atoms/button';


export default function AddressSelection({ selectedAddress, onAddressSelect, isOpen, onClose, onContinue }) {
    const user = useSelector(selectCurrentUser);
    const { data: addressesData, isLoading, error, refetch } = useGetAddressesQuery(user?._id, {
        skip: !user?._id || !isOpen,
    });
    const [addOrUpdateAddress, { isLoading: isSavingAddress }] = useAddOrUpdateAddressMutation();
    const [localSelected, setLocalSelected] = useState(selectedAddress);
    const [showAddAddressFormModal, setShowAddAddressFormModal] = useState(false);
    const [selectedAddressType, setSelectedAddressType] = useState(null);

    useEffect(() => {
        setLocalSelected(selectedAddress);
    }, [selectedAddress]);

    const hasAnyAddress = addressesData?.data?.homeAddress || addressesData?.data?.workAddress || addressesData?.data?.customAddresses?.length > 0;

    const handleSelect = (type, address) => {
        if (!address) {
            setSelectedAddressType(type);
            setShowAddAddressFormModal(true);
            return;
        }
        const addressData = {
            ...address, 
            type, 
        };
        setLocalSelected(addressData);
        if (onAddressSelect) {
            onAddressSelect(addressData);
        }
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
            }else{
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
            <ModalComponent
                open={isOpen}
                onClose={onClose}
                title="My addresses"
                maxWidth="600px"
                hideDefaultHeader={false}
                disableBackdropClick={true}
                disableEscapeKeyDown={true}
                className="px-4! md:px-[34px]!"
            >
                {isLoading ? (
                    <div className="w-full py-10 text-center">
                        <Loader size={48} color="#004D4C" />
                    </div>
                ) : (
                <div className="flex flex-col gap-4 sm:gap-6 md:gap-[30px]">
                    {hasAnyAddress ? (
                        <div className="flex flex-col gap-3 sm:gap-4 md:gap-[20px]">
                            {addressesData?.data?.homeAddress && (
                                <label
                                    onClick={() => handleSelect('home', addressesData?.data?.homeAddress)}
                                    className="border rounded-[10px] sm:rounded-[14px] px-3 sm:px-4 md:px-[22px] py-3 sm:py-4 md:py-[16px] transition-all cursor-pointer border-[rgba(2,2,2,0.15)] bg-white hover:bg-[#F3F3F3]"
                                >
                                    <div className="flex gap-3 sm:gap-4 md:gap-[16px] items-center">
                                        <div
                                            className={`flex items-center justify-center p-2 sm:p-3 md:p-[16px] rounded-[18px] sm:rounded-[22px] md:rounded-[26px] w-10 h-10 sm:w-12 sm:h-12 md:size-[52px] bg-[#E7EAEA] shrink-0`}
                                        >
                                            <div className="w-4 h-4 sm:w-5 sm:h-5">
                                                <HomeIcon />
                                            </div>
                                        </div>
                                        <div className="flex flex-col gap-1 sm:gap-[4px] items-start text-left flex-1 min-w-0">
                                            <p
                                                className={`font-outfit font-medium text-base sm:text-lg md:text-[18px] tracking-[-0.54px] truncate w-full`}
                                            >
                                                Home
                                            </p>
                                            <p
                                                className={`font-outfit font-normal text-xs sm:text-sm md:text-[14px] tracking-[-0.42px] line-clamp-2 break-words`}
                                            >
                                                {addressesData?.data?.homeAddress?.address}
                                            </p>
                                        </div>
                                        {/* Radio Button */}
                                        <div className="relative w-5 h-5 sm:w-[20px] sm:h-[20px] md:w-[22.5px] md:h-[22.5px] shrink-0 flex items-center justify-center">
                                            <input
                                                type="radio"
                                                name="address"
                                                value="home"
                                                checked={localSelected?.type === 'home'}
                                                onChange={() => handleSelect('home', addressesData?.data?.homeAddress)}
                                                className="absolute opacity-0 w-full h-full cursor-pointer z-10"
                                            />
                                            <div
                                                className={`w-full h-full rounded-full flex items-center justify-center ${localSelected?.type === 'home'
                                                    ? 'bg-[#004D4D]'
                                                    : 'bg-transparent border-2 border-[#49454F]'
                                                    }`}
                                            >
                                                {localSelected?.type === 'home' && (
                                                    <div className="w-2 h-2 sm:w-[7px] sm:h-[7px] md:w-[8.3px] md:h-[8.3px] rounded-full bg-white" />
                                                )}
                                            </div>
                                        </div>
                                    </div>
                                </label>
                            )}

                            {addressesData?.data?.workAddress && (
                                <label
                                    onClick={() => handleSelect('work', addressesData?.data?.workAddress)}
                                    className="border rounded-[10px] sm:rounded-[14px] px-3 sm:px-4 md:px-[22px] py-3 sm:py-4 md:py-[16px] transition-all cursor-pointer border-[rgba(2,2,2,0.15)] bg-white hover:bg-[#F3F3F3]"
                                >
                                    <div className="flex gap-3 sm:gap-4 md:gap-[16px] items-center">
                                        <div
                                            className={`flex items-center justify-center p-2 sm:p-3 md:p-[16px] rounded-[18px] sm:rounded-[22px] md:rounded-[26px] w-10 h-10 sm:w-12 sm:h-12 md:size-[52px] bg-[#E7EAEA] shrink-0`}
                                        >
                                            <div className="w-4 h-4 sm:w-5 sm:h-5">
                                                <WorkIcon />
                                            </div>
                                        </div>
                                        <div className="flex flex-col gap-1 sm:gap-[4px] items-start text-left flex-1 min-w-0">
                                            <p
                                                className={`font-outfit font-medium text-base sm:text-lg md:text-[18px] tracking-[-0.54px] truncate w-full`}
                                            >
                                                Work
                                            </p>
                                            <p
                                                className={`font-outfit font-normal text-xs sm:text-sm md:text-[14px] tracking-[-0.42px] line-clamp-2 break-words`}
                                            >
                                                {addressesData?.data?.workAddress?.address}
                                            </p>
                                        </div>
                                        {/* Radio Button */}
                                        <div className="relative w-5 h-5 sm:w-[20px] sm:h-[20px] md:w-[22.5px] md:h-[22.5px] shrink-0 flex items-center justify-center">
                                            <input
                                                type="radio"
                                                name="address"
                                                value="work"
                                                checked={localSelected?.type === 'work'}
                                                onChange={() => handleSelect('work', addressesData?.data?.workAddress)}
                                                className="absolute opacity-0 w-full h-full cursor-pointer z-10"
                                            />
                                            <div
                                                className={`w-full h-full rounded-full flex items-center justify-center ${
                                                    localSelected?.type === 'work'
                                                        ? 'bg-[#004D4D]'
                                                        : 'bg-transparent border-2 border-[#49454F]'
                                                }`}
                                            >
                                                {localSelected?.type === 'work' && (
                                                    <div className="w-2 h-2 sm:w-[7px] sm:h-[7px] md:w-[8.3px] md:h-[8.3px] rounded-full bg-white" />
                                                )}
                                            </div>
                                        </div>
                                    </div>
                                </label>
                            )}

                            {addressesData?.data?.customAddresses?.map((address, index) => {
                                const isSelected = localSelected?.type === 'custom' && localSelected?.label === address?.label && localSelected?.location?.address === address?.location?.address;
                                return (
                                <label
                                    key={index}
                                    onClick={() => handleSelect('custom', address)}
                                    className="border rounded-[10px] sm:rounded-[14px] px-3 sm:px-4 md:px-[22px] py-3 sm:py-4 md:py-[16px] transition-all cursor-pointer border-[rgba(2,2,2,0.15)] bg-white hover:bg-[#F3F3F3]"
                                >
                                    <div className="flex gap-3 sm:gap-4 md:gap-[16px] items-center">
                                        <div
                                            className={`flex items-center justify-center p-2 sm:p-3 md:p-[16px] rounded-[18px] sm:rounded-[22px] md:rounded-[26px] w-10 h-10 sm:w-12 sm:h-12 md:size-[52px] bg-[#E7EAEA] shrink-0`}
                                        >
                                            <div className="w-4 h-4 sm:w-5 sm:h-5">
                                                <HomeIcon />
                                            </div>
                                        </div>
                                        <div className="flex flex-col gap-1 sm:gap-[4px] items-start text-left flex-1 min-w-0">
                                            <p
                                                className={`font-outfit font-medium text-base sm:text-lg md:text-[18px] tracking-[-0.54px] truncate w-full`}
                                            >
                                                {address?.label}
                                            </p>
                                            <p
                                                className={`font-outfit font-normal text-xs sm:text-sm md:text-[14px] tracking-[-0.42px] line-clamp-2 break-words`}
                                            >
                                                {address?.location?.address}
                                            </p>
                                        </div>
                                        {/* Radio Button */}
                                        <div className="relative w-5 h-5 sm:w-[20px] sm:h-[20px] md:w-[22.5px] md:h-[22.5px] shrink-0 flex items-center justify-center">
                                            <input
                                                type="radio"
                                                name="address"
                                                value={`custom-${index}`}
                                                checked={isSelected}
                                                onChange={() => handleSelect('custom', address)}
                                                className="absolute opacity-0 w-full h-full cursor-pointer z-10"
                                            />
                                            <div
                                                className={`w-full h-full rounded-full flex items-center justify-center ${
                                                    isSelected
                                                        ? 'bg-[#004D4D]'
                                                        : 'bg-transparent border-2 border-[#49454F]'
                                                }`}
                                            >
                                                {isSelected && (
                                                    <div className="w-2 h-2 sm:w-[7px] sm:h-[7px] md:w-[8.3px] md:h-[8.3px] rounded-full bg-white" />
                                                )}
                                            </div>
                                        </div>
                                    </div>
                                </label>
                            );
                            })}
                        </div>
                    ) : (
                        <div className="flex flex-col gap-3 sm:gap-4 md:gap-[20px] min-h-32 sm:min-h-44">
                            <button
                                type="button"
                                onClick={() => handleSelect('home', null)}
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
                                onClick={() => handleSelect('work', null)}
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
                    <div className="flex flex-col sm:flex-row gap-3 sm:gap-4 md:gap-[20px] items-stretch sm:items-center justify-between">

                    {hasAnyAddress && (
                        <Button
                            type="button"
                            variant="outline"
                            size="xxl"
                            className="w-full sm:w-auto flex-1 sm:flex-none text-sm sm:text-base md:mt-8!"
                            onClick={() => {
                                setSelectedAddressType('custom');
                                setShowAddAddressFormModal(true);
                            }}
                        >
                            Add More Address
                        </Button>
                    )}

                    {/* Continue Button */}
                    <Button
                    variant="tertiary"
                        type="button"
                        size="xxl"
                        className="mt-0! md:mt-8!"
                        onClick={() => {
                            if (localSelected) {
                                if (onAddressSelect) {
                                    onAddressSelect(localSelected);
                                }
                                if (onContinue) {
                                    onContinue();
                                }
                            }
                        }}
                        disabled={!localSelected}
                    >
                        Continue
                    </Button>
                    </div>
                </div>)}
            </ModalComponent>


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
