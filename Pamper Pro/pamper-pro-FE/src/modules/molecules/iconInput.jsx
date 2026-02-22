import React from 'react';

/**
 * IconInput Component - An input field with icon support
 * @param {ReactNode} leftIcon - SVG icon component to display on the left
 * @param {ReactNode} rightIcon - SVG icon component to display on the right
 * @param {function} onRightIconClick - Click handler for right icon
 * @param {function} onLeftIconClick - Click handler for left icon
 * @param {string} variant - Input style variant: 'outline', 'filled', 'ghost', 'rounded'
 * @param {string} size - Input size: 'sm', 'md', 'lg'
 * @param {string} type - Input type: 'text', 'email', 'password', 'number', etc.
 * @param {string} placeholder - Placeholder text
 * @param {string} value - Input value
 * @param {function} onChange - Change handler function
 * @param {string} className - Additional custom classes
 * @param {boolean} disabled - Disabled state
 * @param {boolean} error - Error state
 * @param {string} errorMessage - Error message to display
 * @param {string} label - Input label
 * @param {boolean} required - Required field indicator
 * @param {string} iconSize - Icon size: 'sm', 'md', 'lg'
 */
const IconInput = ({
  leftIcon = null,
  rightIcon = null,
  onRightIconClick = null,
  onLeftIconClick = null,
  variant = 'outline',
  size = 'md',
  type = 'text',
  placeholder = '',
  value,
  onChange,
  className = '',
  disabled = false,
  error = false,
  errorMessage = '',
  label = '',
  required = false,
  iconSize = 'md',
  ...props
}) => {
  // Base styles
  const baseStyles =
    'font-outfit font-normal transition-all duration-200 ease-in-out w-full focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed';

  // Variant styles
  const variants = {
    outline:
      'bg-[#808080]/10 border border-gray-300 placeholder:text-[#808080] text-gray-900 focus:border-[#004D4D] focus:ring-1 focus:ring-[#004D4D]/20',
    filled:
      'bg-gray-100 placeholder:text-[#808080] border border-transparent text-gray-900 focus:bg-[#FAFAFA] focus:border-[#004D4D] focus:ring-1 focus:ring-[#004D4D]/20',
    ghost:
      'bg-transparent placeholder:text-[#808080] border border-gray-200 text-gray-900 focus:bg-[#FAFAFA] focus:border-[#004D4D] focus:ring-1 focus:ring-[#004D4D]/20',
    rounded:
      'bg-[#FAFAFA] placeholder:text-[#808080] border-0 text-gray-900 focus:ring-1 focus:ring-[#004D4D]/20 rounded-full',
  };

  // Error styles
  const errorStyles = error
    ? 'border-red-500 focus:border-red-500 focus:ring-1 focus:ring-red-500/20'
    : '';

  // Size styles
  const sizes = {
    sm: 'px-3 py-2 text-sm rounded-lg h-9',
    md: 'px-4 py-2.5 text-[15px] rounded-lg h-10',
    lg: 'px-5 py-4 text-base rounded-lg ',
  };

  // Rounded variant size overrides
  const roundedSizes = {
    sm: 'px-4 py-2 text-sm h-9',
    md: 'px-5 py-2.5 text-[15px] h-10',
    lg: 'px-6 py-4 text-base ',
  };

  // Icon sizes
  const iconSizes = {
    sm: 'w-4 h-4',
    md: 'w-5 h-5',
    lg: 'w-6 h-6',
  };

  // Icon padding adjustments
  const iconPadding = {
    left: leftIcon ? (size === 'sm' ? 'pl-9' : size === 'md' ? 'pl-10' : 'pl-12') : '',
    right: rightIcon ? (size === 'sm' ? 'pr-9' : size === 'md' ? 'pr-10' : 'pr-12') : '',
  };

  // Combine all styles
  const sizeStyle = variant === 'rounded' ? roundedSizes[size] : sizes[size];
  const inputClasses = `${baseStyles} ${variants[variant]} ${sizeStyle} ${errorStyles} ${iconPadding.left} ${iconPadding.right} ${className}`;

  return (
    <div className="w-full">
      {/* Label */}
      {label && (
        <label className="block text-sm font-medium text-gray-700 mb-1.5">
          {label}
          {required && <span className="text-red-500 ml-1">*</span>}
        </label>
      )}

      {/* Input Container */}
      <div className="relative">
        {/* Left Icon */}
        {leftIcon && (
          <div
            className={`absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 ${iconSizes[iconSize]} ${
              onLeftIconClick ? 'cursor-pointer hover:text-gray-600' : ''
            }`}
            onClick={onLeftIconClick}
          >
            {leftIcon}
          </div>
        )}

        {/* Input Field */}
        <input
          type={type}
          className={inputClasses}
          placeholder={placeholder}
          value={value}
          onChange={onChange}
          disabled={disabled}
          {...props}
        />

        {/* Right Icon */}
        {rightIcon && (
          <div
            className={`absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 ${iconSizes[iconSize]} ${
              onRightIconClick ? 'cursor-pointer hover:text-gray-600' : ''
            }`}
            onClick={onRightIconClick}
          >
            {rightIcon}
          </div>
        )}
      </div>

      {/* Error Message */}
      {error && errorMessage && <p className="mt-1.5 text-sm text-red-500">{errorMessage}</p>}
    </div>
  );
};

export default IconInput;
