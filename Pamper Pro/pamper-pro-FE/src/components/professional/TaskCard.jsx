import React from 'react';
import StatusIcon from './StatusIcon';
import Button from '../../modules/atoms/button';

const TaskCard = ({
  title,
  description,
  isCompleted,
  buttonText,
  onButtonClick,
  buttonVariant = 'outline',
  disabled = false,
}) => {
  return (
    <div className="bg-white border border-[#E0E0E2] rounded-[16px] p-5">
      <div className="flex flex-col gap-4 lg:flex-row items-start lg:items-center lg:justify-between">
        <div className="flex items-start lg:items-center gap-4">
          <div className="shrink-0 mt-2 lg:mt-0">
            <StatusIcon isCompleted={isCompleted} />
          </div>
          <div className="flex flex-col gap-1">
            <p className="text-[20px] font-normal text-black font-outfit leading-[27.923px] tracking-[-0.4px]">
              {title}
            </p>
            <p className="text-[14px] font-light text-black font-outfit leading-[26px]">
              {description}
            </p>
          </div>
        </div>
        {buttonVariant === 'primary' ? (
          <Button
            disabled={disabled}
            onClick={onButtonClick}
            variant="secondary"
            size="sm"
            className="whitespace-nowrap! w-full! lg:w-auto! rounded-xl!"
            // className="bg-[#004C4C] rounded-[10px] px-4 py-2.5 text-[14px] font-normal text-white font-outfit tracking-[-0.28px] hover:bg-[#003D3D] transition-colors"
          >
            {buttonText}
          </Button>
        ) : (
          <Button
            disabled={disabled}
            variant="outline"
            onClick={onButtonClick}
            size="sm"
            className="whitespace-nowrap! w-full! lg:w-auto! rounded-xl!"
            // className="bg-white border border-[#004C4C] rounded-[10px] px-4 py-2.5 text-[14px] font-normal text-[#004C4C] font-inter hover:bg-[#004C4C] hover:text-white transition-colors"
          >
            {buttonText}
          </Button>
        )}
      </div>
    </div>
  );
};

export default TaskCard;
