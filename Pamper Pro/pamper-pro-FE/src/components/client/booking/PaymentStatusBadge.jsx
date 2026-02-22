import React from 'react';
import { getPaymentStatusBadge } from '../../../utils/paymentStatusUtils';

/**
 * PaymentStatusBadge Component
 * Displays a badge for payment status with appropriate styling
 * @param {string} status - The payment status
 * @param {string} className - Additional CSS classes
 * @param {string} size - Badge size: 'sm', 'md', 'lg'
 * @param {object} style - Additional inline styles
 */
export default function PaymentStatusBadge({ 
  status, 
  className = '', 
  size = 'sm',
  style = {},
  ...props 
}) {
  const badgeConfig = getPaymentStatusBadge(status);
  
  const sizeClasses = {
    sm: 'px-3 sm:px-4 py-1.5 sm:py-2',
    md: 'px-4 sm:px-5 md:px-6 py-2 sm:py-2.5 md:py-3',
    lg: 'px-5 sm:px-6 md:px-8 py-2.5 sm:py-3 md:py-4',
  };

  const textSizeClasses = {
    sm: 'text-[10px] sm:text-xs md:text-[13.939px]',
    md: 'text-xs sm:text-sm md:text-[14px]',
    lg: 'text-sm sm:text-base md:text-[16px]',
  };

  const baseClasses = 'rounded-[63.043px] flex items-center justify-center font-outfit font-normal leading-normal text-center whitespace-nowrap';

  return (
    <div
      className={`${baseClasses} ${sizeClasses[size]} ${className}`}
      style={{ backgroundColor: badgeConfig.bgColor, color: badgeConfig.textColor, ...style }}
      {...props}
    >
      <p className={`${textSizeClasses[size]} text-[#fafafa]`}>
        {badgeConfig.label}
      </p>
    </div>
  );
}

