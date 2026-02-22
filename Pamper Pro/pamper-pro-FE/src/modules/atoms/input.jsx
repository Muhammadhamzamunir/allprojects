import React from 'react';

/**
 * Input Component - A modular and dynamic input component
 * @param {string} variant - Input style variant: 'outline', 'filled', 'ghost', 'primary'
 * @param {string} size - Input size: 'sm', 'md', 'lg'
 * @param {string} type - Input type: 'text', 'email', 'password', 'number', etc.
 * @param {string} placeholder - Placeholder text
 * @param {string} value - Input value
 * @param {function} onChange - Change handler function
 * @param {string} className - Additional custom classes
 * @param {string} containerClassName - Additional classes for the container (for 'primary' variant)
 * @param {boolean} disabled - Disabled state
 * @param {boolean} error - Error state
 * @param {string} errorMessage - Error message to display
 * @param {ReactNode} leftIcon - Icon component to display on the left
 * @param {ReactNode} rightIcon - Icon component to display on the right (for 'primary' variant, pass button/iconButton)
 * @param {string} label - Input label
 * @param {boolean} required - Required field indicator
 */
const Input = ({
  variant = 'outline',
  size = 'md',
  type = 'text',
  placeholder = '',
  value,
  onChange,
  className = '',
  containerClassName = '',
  disabled = false,
  error = false,
  errorMessage = '',
  leftIcon = null,
  rightIcon = null,
  label = '',
  required = false,
  step = 'any',
  ...props
}) => {
  // Base styles - conditional for primary variant
  const baseStyles =
    'font-outfit font-normal transition-all duration-200 ease-in-out w-full focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed';

  // Variant styles
  const variants = {
    outline:
      'bg-[#808080]/10 border border-gray-300 placeholder:text-[#808080] text-gray-900 focus:border-[#004D4D] focus:ring-[#004D4D]/20',
    filled:
      'bg-white border border-transparent text-gray-900 placeholder:text-[#808080] focus:bg-white focus:border-[#004D4D] focus:ring-[#004D4D]/20',
    ghost:
      'bg-transparent border border-gray-200 text-gray-900 placeholder:text-[#808080] focus:bg-[#FAFAFA] focus:border-[#004D4D] focus:ring-[#004D4D]/20',
    primary: 'bg-transparent border-0 text-gray-900 placeholder:text-[#808080]', // For custom container-based styling
  };

  // Error styles
  const errorStyles = error ? 'border-red-500 focus:border-red-500 focus:ring-red-500/20' : '';

  // Size styles
  const sizes = {
    sm: 'px-3 py-2 text-sm rounded-lg',
    md: 'px-4 py-2.5 text-[15px] rounded-lg',
    lg: 'px-5 py-4 text-base rounded-lg',
  };
  const hasCustomPadding = className.includes('pr-') || className.includes('pl-');
  const iconPadding = hasCustomPadding
    ? {
        left: '',
        right: '',
      }
    : {
        left: leftIcon ? 'pl-10' : '',
        right: rightIcon ? 'pr-10' : '',
      };

  // Combine all styles
  const inputClasses = `${baseStyles} ${variants[variant]} ${sizes[size]} ${errorStyles} ${iconPadding.left} ${iconPadding.right} ${className}`;

  // Primary variant renders differently with rightIcon as a button
  if (variant === 'primary') {
    return (
      <div className="w-full">
        {/* Label */}
        {label && (
          <label className="block text-sm font-medium text-[#0a2e2e] mb-1.5">
            {label}
            {required && <span className="text-red-500 ml-1">*</span>}
          </label>
        )}

        {/* Primary Input Container with Button */}
        <div className={`flex justify-between items-center ${containerClassName}`}>
          {/* Left Icon */}
          {leftIcon && <div className="flex items-center">{leftIcon}</div>}

          {/* Input Field */}
          <input
            type={type}
            className={inputClasses}
            placeholder={placeholder}
            value={value}
            onChange={onChange}
            disabled={disabled}
            step={step}
            {...props}
          />

          {/* Right Icon/Button */}
          {rightIcon && <div className="flex items-center">{rightIcon}</div>}
        </div>

        {/* Error Message */}
        {error && errorMessage && <p className="mt-1.5 text-sm text-red-500">{errorMessage}</p>}
      </div>
    );
  }

  // Default variants (outline, filled, ghost)
  return (
    <div className="w-full">
      {/* Label */}
      {label && (
        <label className="block text-sm font-medium text-[#0a2e2e] mb-1.5">
          {label}
          {required && <span className="text-red-500 ml-1">*</span>}
        </label>
      )}

      {/* Input Container */}
      <div className="relative">
        {/* Left Icon */}
        {leftIcon && (
          <div className="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">{leftIcon}</div>
        )}

        {/* Input Field */}
        <input
          type={type}
          className={inputClasses}
          placeholder={placeholder}
          value={value}
          onChange={onChange}
          disabled={disabled}
          step={step}
          {...props}
        />

        {/* Right Icon */}
        {rightIcon && (
          <div className="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400">{rightIcon}</div>
        )}
      </div>

      {/* Error Message */}
      {error && errorMessage && <p className="mt-1.5 text-sm text-red-500">{errorMessage}</p>}
    </div>
  );
};

export default Input;
