import React, { useState, useEffect, useRef } from 'react';
import ChevronDown from '../../components/svgIcons/chevronDown';

/**
 * Select Component - A dropdown select component
 * @param {string} variant - Select style variant: 'outline', 'filled', 'ghost'
 * @param {string} size - Select size: 'sm', 'md', 'lg'
 * @param {Array} options - Array of options: [{label, value}] or array of strings
 * @param {string|number} value - Selected value
 * @param {function} onChange - Change handler function
 * @param {string} placeholder - Placeholder text
 * @param {string} className - Additional custom classes
 * @param {boolean} disabled - Disabled state
 * @param {boolean} error - Error state
 * @param {string} errorMessage - Error message to display
 * @param {string} label - Select label
 * @param {boolean} required - Required field indicator
 */
const Select = ({
  variant = 'outline',
  size = 'md',
  options = [],
  value = '',
  onChange,
  placeholder = 'Select...',
  className = '',
  disabled = false,
  error = false,
  errorMessage = '',
  label = '',
  required = false,
  ...props
}) => {
  const [isOpen, setIsOpen] = useState(false);
  const selectRef = useRef(null);

  // Normalize options
  const normalizedOptions = options.map(opt =>
    typeof opt === 'string' ? { label: opt, value: opt } : opt
  );

  // Find selected option
  const selectedOption = normalizedOptions.find(opt => opt.value === value);

  // Close dropdown when clicking outside
  useEffect(() => {
    const handleClickOutside = event => {
      if (selectRef.current && !selectRef.current.contains(event.target)) {
        setIsOpen(false);
      }
    };

    if (isOpen) {
      document.addEventListener('mousedown', handleClickOutside);
    }

    return () => {
      document.removeEventListener('mousedown', handleClickOutside);
    };
  }, [isOpen]);

  // Base styles
  const baseStyles =
    'font-outfit font-normal transition-all duration-200 ease-in-out w-full focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer';

  // Variant styles
  const variants = {
    outline:
      'bg-white border border-[#E0E0E0] text-gray-900 focus:border-[#004D4D] focus:ring-[#004D4D]/20 placeholder:text-[#808080]',
    filled:
      'bg-white border border-transparent text-gray-900 placeholder:text-[#808080] focus:bg-[#FAFAFA] focus:border-[#004D4D] focus:ring-[#004D4D]/20',
    ghost:
      'bg-transparent border border-gray-200 text-gray-900 focus:bg-[#FAFAFA] placeholder:text-[#808080] focus:border-[#004D4D] focus:ring-[#004D4D]/20',
  };

  // Error styles
  const errorStyles = error ? 'border-red-500 focus:border-red-500 focus:ring-red-500/20' : '';

  // Size styles
  const sizes = {
    sm: 'px-3 py-2 text-sm rounded-lg',
    md: 'px-4 py-3 text-[15px] rounded-lg',
    lg: 'px-5 py-4 text-base rounded-lg',
  };

  // Combine all styles
  const selectClasses = `${baseStyles} ${variants[variant]} ${sizes[size]} ${errorStyles} ${className}`;

  const handleSelect = optionValue => {
    onChange && onChange(optionValue);
    setIsOpen(false);
  };

  return (
    <div className="w-full" ref={selectRef}>
      {/* Label */}
      {label && (
        <label className="block text-sm font-medium text-[#0a2e2e] mb-1.5">
          {label}
          {required && <span className="text-red-500 ml-1">*</span>}
        </label>
      )}

      {/* Select Container */}
      <div className="relative">
        <button
          type="button"
          onClick={() => !disabled && setIsOpen(!isOpen)}
          className={selectClasses}
          disabled={disabled}
          {...props}
        >
          <div className="flex items-center justify-between">
            <span className={selectedOption ? 'text-[#0A2E2E]' : 'text-[#6F6F6F]'}>
              {selectedOption ? selectedOption.label : placeholder}
            </span>
            <ChevronDown
              className={`w-5 h-5 text-[#6F6F6F] transition-transform ${
                isOpen ? 'rotate-180' : ''
              }`}
            />
          </div>
        </button>

        {/* Dropdown */}
        {isOpen && (
          <div className="absolute z-10 w-full mt-2 bg-white border border-[#E0E0E0] rounded-lg shadow-lg max-h-60 overflow-auto">
            {normalizedOptions.length === 0 ? (
              <div className="px-4 py-2 text-sm text-[#6F6F6F]">No options available</div>
            ) : (
              normalizedOptions.map(option => (
                <button
                  key={option.value}
                  type="button"
                  onClick={() => handleSelect(option.value)}
                  className={`w-full px-4 py-2 text-left text-sm hover:bg-[#F3F3F3] cursor-pointer  transition-colors ${
                    value === option.value ? 'bg-[#F3F3F3] text-[#004D4D]' : 'text-[#1C1C1C]'
                  }`}
                >
                  {option.label}
                </button>
              ))
            )}
          </div>
        )}
      </div>

      {/* Error Message */}
      {error && errorMessage && <p className="mt-1.5 text-sm text-red-500">{errorMessage}</p>}
    </div>
  );
};

export default Select;
