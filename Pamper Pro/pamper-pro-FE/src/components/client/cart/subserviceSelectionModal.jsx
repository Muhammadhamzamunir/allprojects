import React, { useState } from 'react';
import Button from '../../../modules/atoms/button';
import ModalComponent from '../../../modules/atoms/modal';
import { formatPrice } from '../../../utils/currencyUtils';
import { formatDuration } from '../../../utils/durationUtils';

export default function SubserviceSelectionModal({
  service,
  onClose,
  onSelect,
  showAddButton = true,
}) {
  const [selectedSubServiceId, setSelectedSubServiceId] = useState(null);
  const subServices = service?.subServices || service?.subservices || service?.sub_services || [];

  const handleSubServiceSelect = subService => {
    setSelectedSubServiceId(subService._id || subService.id);
  };

  const handleAddToBooking = () => {
    if (selectedSubServiceId && onSelect && service) {
      const selectedSubService = subServices.find(
        sub => String(sub._id || sub.id) === String(selectedSubServiceId)
      );
      if (selectedSubService) {
        onSelect(service, selectedSubService);
      }
    }
  };

  if (!subServices || !Array.isArray(subServices) || subServices.length === 0) {
    return null;
  }

  return (
    <ModalComponent
      open={true}
      onClose={onClose}
      className="p-0 z-50"
      maxWidth="718px"
      hideDefaultHeader={true}
    >
      <div className="px-1 sm:px-6 md:px-[34px] py-5 sm:py-8 md:py-[40px]">
        {/* Header Section */}
        <div className="flex flex-col gap-3 sm:gap-4 md:gap-[15px] mb-5 sm:mb-6 md:mb-[27px]">
          <h2 className="text-[#172736] font-outfit font-medium text-xl sm:text-2xl md:text-[36px] leading-[1.26]">
            {service.title}
          </h2>
          {service.description && (
            <p className="text-[#424242] font-outfit font-normal text-sm sm:text-base leading-[1.75]">
              {service.description}
            </p>
          )}
        </div>

        {/* Subservices List */}
        <div className="flex flex-col gap-3 sm:gap-4 md:gap-5 mb-5 sm:mb-6 md:mb-[27px]">
          {subServices.map(subService => {
            const subServiceId = subService._id || subService.id;
            const isSelected = selectedSubServiceId === subServiceId;
            return (
              <label
                key={subServiceId}
                className="flex items-center justify-between gap-3 sm:gap-4 md:gap-[18px] py-2 sm:py-[9px] px-2 sm:px-3 rounded-[10px] sm:rounded-[14px] border cursor-pointer transition-all border-[#E4E4E4] bg-white"
              >
                <div className="flex items-center gap-3 sm:gap-4 md:gap-[18px] flex-1 min-w-0">
                  {/* Subservice Image */}
                  <div className="w-16 h-16 sm:w-20 sm:h-20 md:w-[89px] md:h-[89px] shrink-0">
                    <img
                      src={subService.featureImage || subService.image || '/dummyService.png'}
                      alt={subService.title || subService.name}
                      className="w-full h-full rounded-[6px] sm:rounded-[9px] object-cover"
                      onError={e => {
                        e.target.src = '/dummyService.png';
                      }}
                    />
                  </div>

                  {/* Subservice Info */}
                  <div className="flex flex-col gap-2 sm:gap-3 flex-1 min-w-0">
                    <div className="flex flex-col gap-1">
                      <p className="text-base sm:text-lg md:text-[22px] font-medium text-[#2E2E2E] font-outfit line-clamp-2 sm:truncate">
                        {subService.title}
                      </p>
                      {subService.duration && (
                        <p className="text-xs sm:text-sm font-medium text-[#888888] font-outfit">
                          {formatDuration(subService.duration)}
                        </p>
                      )}
                      {subService.price && (
                        <p className="text-sm sm:text-base md:text-lg text-[#004D4D] font-outfit font-semibold leading-[1.26] tracking-[-0.6px]">
                          {formatPrice(subService.price, subService.currency || 'NGN')}
                        </p>
                      )}
                    </div>
                  </div>
                </div>

                {/* Radio Button */}
                <div className="relative w-5 h-5 sm:w-[20px] sm:h-[20px] md:w-[22.5px] md:h-[22.5px] shrink-0 flex items-center justify-center">
                  <input
                    type="radio"
                    name="subService"
                    checked={isSelected}
                    onChange={() => handleSubServiceSelect(subService)}
                    className="absolute opacity-0 w-full h-full cursor-pointer z-10"
                  />
                  <div
                    className={`w-full h-full rounded-full flex items-center justify-center ${
                      isSelected ? 'bg-[#004D4D]' : 'bg-transparent border-2 border-[#49454F]'
                    }`}
                  >
                    {isSelected && <div className="w-2 h-2 sm:w-[7px] sm:h-[7px] md:w-[8.3px] md:h-[8.3px] rounded-full bg-white" />}
                  </div>
                </div>
              </label>
            );
          })}
        </div>

        {/* Footer Buttons */}
        <div className="flex flex-col sm:flex-row gap-3 sm:gap-4 md:gap-5">
          <Button 
            variant="outline" 
            size="xxl" 
            className="flex-1 w-full sm:w-auto text-sm sm:text-base md:mt-8" 
            onClick={onClose}
          >
            Close
          </Button>
          {showAddButton && (
          <Button
            variant="tertiary"
            size="xxl"
            className="text-white! flex-1 mt-0! md:mt-8!"
            onClick={handleAddToBooking}
            disabled={!selectedSubServiceId}
          >
            Add to Booking
          </Button>
          )}
        </div>
      </div>
    </ModalComponent>
  );
}
