import React from 'react';
import { useNavigate } from 'react-router-dom';
import DropdownButton from '../../../modules/atoms/dropdownButton';

export default function AddNewDropdown({ dropdownItems = [], variant = 'accent' }) {
  return (
    <div className="h-full w-full">
      <DropdownButton
        title="Add New"
        items={dropdownItems}
        variant={variant}
        size="lg"
        buttonClassName="h-full w-full py-2 px-4 rounded-[28px] text-[40px]!"
        placement="right"
      />
    </div>
  );
}
