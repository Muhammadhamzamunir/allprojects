import React, { useState, useEffect } from 'react';
import { countryCodes } from '../../data/countryCodes';
import { parsePhoneNumber } from '../../utils/phoneUtils';

/**
 * PhoneInput Component - A phone number input with country code selector
 * Can be used with React Hook Form: {...register('phone')}
 * @param {string} value - Full phone number value (e.g., '+2341234567890') - from register
 * @param {function} onChange - onChange handler from register
 * @param {string} variant - Input style variant: 'outline', 'filled', 'ghost'
 * @param {string} size - Input size: 'sm', 'md', 'lg'
 * @param {string} placeholder - Placeholder text for phone number
 * @param {string} className - Additional custom classes
 * @param {boolean} disabled - Disabled state
 * @param {boolean} error - Error state
 * @param {string} errorMessage - Error message to display
 * @param {string} label - Input label
 * @param {boolean} required - Required field indicator
 */
const PhoneInput = ({
  value = '',
  onChange,
  onBlur,
  name,
  ref,
  variant = 'filled',
  size = 'md',
  placeholder = '123 1112233',
  className = '',
  containerClassName = '',
  disabled = false,
  error = false,
  errorMessage = '',
  label = '',
  required = false,
  ...props
}) => {
  // Parse the phone number to extract country code and phone number
  const parsed = parsePhoneNumber(value);
  const [countryCode, setCountryCode] = useState(parsed.countryCode);
  const [mobile, setMobile] = useState(parsed.phoneNumber);

  // Get combined phone value helper function
  const getCombinedPhone = React.useCallback((code, mobileNumber) => {
    const cleanMobile = mobileNumber ? mobileNumber.replace(/\D/g, '') : '';
    return cleanMobile ? `${code}${cleanMobile}` : '';
  }, []);

  // Get combined phone value
  const combinedPhone = getCombinedPhone(countryCode, mobile);

  // Update when value prop changes (from form)
  useEffect(() => {
    if (value) {
      const parsed = parsePhoneNumber(value);
      setCountryCode(parsed.countryCode);
      // Clean phone number to only digits
      const cleanPhoneNumber = parsed.phoneNumber.replace(/\D/g, '');
      setMobile(cleanPhoneNumber);
    } else {
      setCountryCode('+234');
      setMobile('');
    }
  }, [value]);

  // Handle country code change
  const handleCountryCodeChange = newCountryCode => {
    setCountryCode(newCountryCode);
    // Clean mobile to only digits
    const cleanMobile = mobile ? mobile.replace(/\D/g, '') : '';
    setMobile(cleanMobile);
    // Combine country code and mobile
    const combinedPhone = getCombinedPhone(newCountryCode, cleanMobile);
    if (onChange) {
      onChange({ target: { value: combinedPhone, name } });
    }
  };

  // Handle phone number change
  const handlePhoneChange = newMobile => {
    // Clean input to only digits
    const cleanMobile = newMobile.replace(/\D/g, '');
    setMobile(cleanMobile);
    // Combine country code and mobile
    const combinedPhone = getCombinedPhone(countryCode, cleanMobile);
    if (onChange) {
      onChange({ target: { value: combinedPhone, name } });
    }
  };

  // Handle blur
  const handleBlur = e => {
    if (onBlur) {
      onBlur(e);
    }
  };
  // Size styles
  const sizes = {
    sm: 'h-9 text-sm',
    md: 'h-[54px] text-[15px]',
    lg: 'h-14 text-base',
  };

  // Variant styles
  const variants = {
    outline: 'bg-transparent border border-gray-300',
    filled: 'bg-white border-[0.5px] border-black/20',
    ghost: 'bg-transparent border border-gray-200',
  };

  // Error styles
  const errorStyles = error && errorMessage ? 'ring-1! ring-red-500! border-0!' : '';

  // Focus styles (only apply when not in error state)
  const focusStyles = !error
    ? 'focus-within:border-[#004D4D] focus-within:ring-[#004D4D] focus-within:ring-1'
    : '';

  const containerClasses = `${sizes[size]} ${variants[variant]} ${errorStyles} ${focusStyles} rounded-[6px] overflow-hidden flex items-center ${className}`;

  const inputClasses = `flex-1 h-full px-4 bg-transparent border-0 outline-none font-outfit ring-none tracking-normal text-black placeholder:text-[grey] focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed`;

  return (
    <div className="w-full">
      {/* Label */}
      {label && (
        <label className="block text-[15px] font-normal text-[#001B1B] font-outfit leading-[20px] mb-2">
          {label}
          {required && <span className="text-red-500 ml-1">*</span>}
        </label>
      )}

      {/* Phone Input Container */}
      <div className={`${containerClasses} ${containerClassName}`}>
        {/* Country Code Selector */}
        <div className="flex items-center gap-5 pl-4 pr-2 shrink-0">
          <div className="relative">
            <select
              value={countryCode}
              onChange={e => handleCountryCodeChange(e.target.value)}
              disabled={disabled}
              className="bg-transparent border-0 outline-none text-[15px] text-[#0A2E2E] font-outfit font-normal appearance-none cursor-pointer  pr-2 focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {countryCodes.map(code => (
                <option key={code.value} value={code.value}>
                  {code.label}
                </option>
              ))}
            </select>
            <div className="absolute right-0 top-1/2 -translate-y-1/2 pointer-events-none z-10">
              <svg
                width="6"
                height="11"
                viewBox="0 0 6 11"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
                className="rotate-270"
              >
                <path
                  d="M5.5 0.5L0.5 5.5L5.5 10.5"
                  stroke="#0A2E2E"
                  strokeWidth="1"
                  strokeLinecap="round"
                  strokeLinejoin="round"
                />
              </svg>
            </div>
          </div>
          <span className="text-[15px] text-[#0A2E2E] font-outfit">|</span>
        </div>

        {/* Phone Number Input */}
        <input
          type="tel"
          placeholder={placeholder}
          value={mobile}
          onChange={e => handlePhoneChange(e.target.value)}
          onBlur={handleBlur}
          disabled={disabled}
          className={inputClasses}
          {...props}
        />
      </div>

      {/* Hidden input for React Hook Form - holds the combined phone value */}
      <input
        type="hidden"
        name={name}
        ref={ref}
        value={combinedPhone}
        onChange={onChange}
        onBlur={onBlur}
      />

      {/* Error Message */}
      {error && errorMessage && <p className="mt-1.5 text-sm text-red-500">{errorMessage}</p>}
    </div>
  );
};

export default PhoneInput;
