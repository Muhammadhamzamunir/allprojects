import React from 'react';

/**
 * IconButton Component - A modular icon button component
 * @param {ReactNode} icon - SVG icon component to display
 * @param {string} variant - Button style variant: 'primary', 'secondary', 'outline', 'ghost', 'danger'
 * @param {string} size - Button size: 'sm', 'md', 'lg'
 * @param {function} onClick - Click handler function
 * @param {string} className - Additional custom classes
 * @param {boolean} disabled - Disabled state
 * @param {string} type - Button type: 'button', 'submit', 'reset'
 * @param {string} shape - Button shape: 'square', 'circle'
 * @param {string} ariaLabel - Accessibility label for screen readers
 */
const IconButton = ({
  loading = false,
  icon,
  variant = 'primary',
  size = 'md',
  onClick,
  className = '',
  disabled = false,
  type = 'button',
  shape = 'square',
  ariaLabel = 'Icon button',
  textClassName = '',
  iconClassName = '',
  text = '',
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
    tertiary:
      'w-full mt-8 text-base! outline-none h-[60px] bg-[#004C4C]! hover:bg-[#003333]! text-white font-outfit font-medium rounded-xl transition-colors flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed',
    outline:
      'bg-transparent text-base! text-[#004D4D]!  rounded-xl h-[40px] py-[3px] px-[40px]  border-[1px] border-[#004D4C]',
    gold: 'bg-[#AD971F] text-white hover:bg-[#96820D] shadow-sm rounded-[14px]',
  };

  // Size styles
  const sizes = {
    sm: 'font-normal text-[15px]',
    md: 'font-normal text-[24px]',
    lg: 'font-normal text-[34px]',
  };

  // Shape styles
  const shapes = {
    square: 'rounded-lg',
    circle: 'rounded-full',
    none: '',
  };

  // Combine all styles
  const buttonClasses = `${baseStyles} ${variants[variant]} ${sizes[size]} ${shapes[shape]} ${className}`;

  return (
    <button
      className={`flex items-center justify-center gap-2 ${buttonClasses}`}
      type={type}
      onClick={onClick}
      disabled={disabled}
      aria-label={ariaLabel}
      {...props}
    >
      <span className={`${iconClassName}`}>
        {loading ? <Loader size="sm" color="#004D4D" /> : icon}
      </span>{' '}
      {text && <span className={` ${textClassName}`}>{text}</span>}
    </button>
  );
};

export default IconButton;
