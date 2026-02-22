import React from 'react';

/**
 * Button Component - A modular and dynamic button component
 * @param {string} variant - Button style variant: 'primary', 'secondary', 'outline', 'ghost'
 * @param {string} size - Button size: 'sm', 'md', 'lg'
 * @param {string} children - Button text or content
 * @param {function} onClick - Click handler function
 * @param {string} className - Additional custom classes
 * @param {boolean} disabled - Disabled state
 * @param {string} type - Button type: 'button', 'submit', 'reset'
 */
const Button = ({
  variant = 'primary',
  size = 'md',
  children,
  onClick,
  className = '',
  disabled = false,
  type = 'button',
  ...props
}) => {
  // Base styles
  const baseStyles =
    'font-medium transition-all duration-200 ease-in-out cursor-pointer inline-flex items-center justify-center rounded-[12px] focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed';

  // Variant styles
  const variants = {
    primary:
      'bg-transparent text-white hover:bg-[#FAFAFA]/20 rounded-[14px] h-[40px] py-[3px] px-[40px] shadow-sm border-[1px] border-white',
    secondary:
      'bg-[#004D4D] text-white hover:bg-[#003333] shadow-sm rounded-[14px] h-[40px] py-[3px] px-[40px]',
  };

  // Size styles
  const sizes = {
    sm: 'font-normal text-[15px]',
    md: 'font-normal text-[24px]',
    lg: 'font-normal text-[34px]',
  };

  // Combine all styles
  const buttonClasses = `${baseStyles} ${variants[variant]} ${sizes[size]} ${className}`;

  return (
    <button type={type} className={buttonClasses} onClick={onClick} disabled={disabled} {...props}>
      {children}
    </button>
  );
};

export default Button;
