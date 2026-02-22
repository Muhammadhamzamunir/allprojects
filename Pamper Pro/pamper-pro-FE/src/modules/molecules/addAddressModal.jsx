import React, { useState, useEffect } from 'react';
import ModalComponent from '../atoms/modal';
import Input from '../atoms/input';
import LocationInput from '../atoms/locationInput';
import Button from '../atoms/button';
import Loader from '../atoms/loader';

/**
 * AddAddressModal Component - Modal for adding addresses
 * @param {boolean} open - Whether the modal is open
 * @param {function} onClose - Function to close the modal
 * @param {function} onSave - Function called when address is saved, receives { name, address, type }
 * @param {string} addressType - Type of address: 'home', 'work', or 'custom'
 * @param {string} title - Modal title (defaults based on addressType)
 * @param {string} addressNameLabel - Label for address name field (defaults based on addressType)
 * @param {string} addressLabel - Label for address field
 * @param {boolean} isSaving - Whether the address is currently being saved
 */
const AddAddressModal = ({
  open,
  onClose,
  onSave,
  addressType = 'custom',
  title,
  addressNameLabel,
  addressLabel = 'Address',
  isSaving = false,
}) => {
  const [addressName, setAddressName] = useState('');
  const [address, setAddress] = useState(null); // Will be { type: "Point", coordinates: [lng, lat], address: "..." }
  const [addressDisplay, setAddressDisplay] = useState(''); // Display value for the input
  const [errors, setErrors] = useState({});

  // Generate default title and labels based on addressType
  const getDefaultTitle = () => {
    if (title) return title;
    switch (addressType) {
      case 'home':
        return 'Add home address';
      case 'work':
        return 'Add work address';
      default:
        return 'Add custom address';
    }
  };

  const getDefaultAddressNameLabel = () => {
    if (addressNameLabel) return addressNameLabel;
    return addressType === 'custom' ? 'Address Name' : 'Address Name';
  };

  useEffect(() => {
    if (!open) {
      // Reset form when modal closes
      setAddressName('');
      setAddress(null);
      setAddressDisplay('');
      setErrors({});
    }
  }, [open]);

  const handleSave = () => {
    // Prevent saving if already saving
    if (isSaving) {
      return;
    }

    const newErrors = {};
    
    if (addressType === 'custom' && !addressName.trim()) {
      newErrors.addressName = 'Address name is required';
    }
    
    if (!address || !address.address || !address.coordinates) {
      newErrors.address = 'Please select an address from the suggestions';
    }

    if (Object.keys(newErrors).length > 0) {
      setErrors(newErrors);
      return;
    }
    
    // Call onSave - parent will handle closing after successful save
    if(addressType === 'custom'){
      onSave({
        label: addressName,
        location: address,
      });
    }else{
      onSave(address);
    }
    
    // Don't close here - let parent handle closing after successful save
    // Reset form only after successful save (handled by parent)
  };

  const handleClose = () => {
    // Prevent closing while saving
    if (isSaving) {
      return;
    }
    setAddressName('');
    setAddress(null);
    setAddressDisplay('');
    setErrors({});
    onClose();
  };

  return (
    <ModalComponent 
      mainContainerClassName='overflow-visible!' 
      open={open} 
      onClose={handleClose} 
      title={getDefaultTitle()} 
      maxWidth="480px"
      disableBackdropClick={isSaving}
      disableEscapeKeyDown={isSaving}
      className="px-4! md:px-[34px]!"
    >
      <div className="flex flex-col gap-6">
        {addressType === 'custom' && (
          <div className="flex flex-col gap-2">
            <Input
              label={getDefaultAddressNameLabel()}
              placeholder="Type Name"
              variant="outline"
              size="lg"
              value={addressName}
              onChange={e => {
                setAddressName(e.target.value);
                if (errors.addressName) {
                  setErrors(prev => ({ ...prev, addressName: '' }));
                }
              }}
              error={!!errors.addressName}
              errorMessage={errors.addressName}
              disabled={isSaving}
            />
          </div>
        )}

        <div className="flex flex-col gap-2" style={{ position: 'relative', zIndex: 1000, overflow: 'visible' }}>
          <LocationInput
            label={addressLabel}
            placeholder="Type Address"
            value={address}
            onChange={e => {
              const locationValue = e.target.value;
              setAddress(locationValue);
              setAddressDisplay(locationValue?.address || '');
              if (errors.address) {
                setErrors(prev => ({ ...prev, address: '' }));
              }
            }}
            error={!!errors.address}
            errorMessage={errors.address}
            disabled={isSaving}
          />
        </div>

        <div className="flex gap-5 mt-4">
          <Button 
            variant="outline" 
            size="xxl" 
            className="flex-1 mt-8" 
            onClick={handleClose}
            disabled={isSaving}
          >
            Close
          </Button>
          <Button 
            variant="tertiary" 
            className="text-white! flex-1" 
            onClick={handleSave}
            disabled={isSaving}
          >
            {isSaving ? <Loader size={18} color="#ffffff" /> : 'Save'}
          </Button>
        </div>
      </div>
    </ModalComponent>
  );
};

export default AddAddressModal;

