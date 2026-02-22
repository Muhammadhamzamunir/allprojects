import React from 'react';

/**
 * Button Component - A modular and dynamic button component
 * @param {string} variant - Button style variant: 'primary', 'secondary', 'outline', 'ghost', 'accent'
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
    'font-medium transition-all duration-200 ease-in-out cursor-pointer inline-flex items-center justify-center rounded-[12px] outline-none focus:outline-none active:outline-none disabled:opacity-50 disabled:cursor-not-allowed';

  // Variant styles
  const variants = {
    primary:
      'bg-transparent text-black hover:bg-[#FAFAFA]/20 rounded-[14px] h-[40px] py-[3px] px-[40px] shadow-sm border-[1px] border-white',
    secondary:
      'bg-[#004D4D] text-white hover:bg-[#003333] shadow-sm rounded-[14px] h-[40px] py-[3px] px-[40px]',
    accent:
      'bg-[#AD971F] text-white hover:bg-[#9B861B] shadow-sm rounded-[14px] h-[40px] py-[3px] px-[40px]',
    tertiary:
      'w-full mt-8 text-base! outline-none h-[60px] bg-[#004C4C] hover:bg-[#003333] text-white font-outfit font-medium rounded-xl transition-colors flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed',
    outline:
      'bg-transparent text-base! text-[#004D4D]!  hover:bg-[#004D4D]/10 rounded-xl h-[40px] py-[3px] px-[40px]  border-[1px] border-[#004D4C]',

    light:
      'bg-[#004C4C]/20 hover:bg-[#004C4C]/30 text-base text-[#565656]  font-outfit rounded-xl  h-[40px] py-[3px] px-[40px]',
  };

  // Size styles
  const sizes = {
    sm: 'font-normal text-[15px]',
    md: 'font-normal text-[24px]',
    lg: 'font-normal text-[34px] ',
    xl: 'font-normal text-base py-5!',
    xxl: 'font-normal text-base py-5! h-[60px]!',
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
