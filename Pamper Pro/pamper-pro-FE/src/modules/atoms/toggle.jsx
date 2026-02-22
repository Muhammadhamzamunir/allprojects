import React from 'react';

/**
 * Toggle Component - A switch toggle component
 * @param {boolean} checked - Whether the toggle is checked/on
 * @param {function} onChange - Change handler: (checked) => void
 * @param {boolean} disabled - Disabled state
 * @param {string} className - Additional custom classes
 * @param {string} size - Toggle size: 'sm', 'md' (default: 'md')
 */
const Toggle = ({ checked = false, onChange, disabled = false, className = '', size = 'md' }) => {
  // Size styles - matching Figma design (36px width, 20px height for md)
  const sizes = {
    sm: 'h-4 w-8',
    md: 'h-5 w-9', // 20px height, 36px width (h-5 = 20px, w-9 = 36px)
  };

  const circleSizes = {
    sm: 'h-3 w-3',
    md: 'h-4 w-4', // 16px circle (h-4 = 16px)
  };

  const translateSizes = {
    sm: checked ? 'translate-x-4' : 'translate-x-0.5',
    md: checked ? 'translate-x-[18px]' : 'translate-x-[2px]', // 18px translate when checked (36px - 16px - 2px), 2px when off
  };

  const sizeClass = sizes[size];
  const circleClass = circleSizes[size];
  const translateClass = translateSizes[size];

  return (
    <button
      type="button"
      role="switch"
      aria-checked={checked}
      onClick={() => !disabled && onChange?.(!checked)}
      disabled={disabled}
      className={`
        relative inline-flex items-center rounded-full transition-colors duration-200
        focus:outline-none focus:ring-2 focus:ring-[#004C4C] focus:ring-offset-2
        ${checked ? 'bg-[#004D4D]' : 'bg-[#D2D5DA]'}
        ${disabled ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer'}
        ${sizeClass}
        ${className}
      `}
    >
      <span
        className={`
          inline-block rounded-full bg-white transition-transform duration-200
          shadow-[0px_2px_4px_0px_rgba(39,39,39,0.1)]
          ${circleClass}
          ${translateClass}
        `}
      />
    </button>
  );
};

export default Toggle;
