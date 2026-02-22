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
  icon,
  variant = 'primary',
  size = 'md',
  onClick,
  className = '',
  disabled = false,
  type = 'button',
  shape = 'square',
  ariaLabel = 'Icon button',
  ...props
}) => {
  // Base styles
  const baseStyles =
    'font-outfit transition-all duration-200 ease-in-out cursor-pointer inline-flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed';

  // Variant styles
  const variants = {
    primary: 'bg-[#004D4D] text-white hover:bg-[#003333] focus:ring-[#004D4D]/20',
    secondary: 'bg-[#FAFAFA] text-[#004D4D] hover:bg-gray-50 focus:ring-gray-300',
    outline:
      'bg-transparent border border-white text-white hover:bg-[#FAFAFA]/10 focus:ring-white/20',
    ghost: 'bg-transparent text-gray-600 hover:bg-gray-100 focus:ring-gray-300',
    danger: 'bg-red-500 text-white hover:bg-red-600 focus:ring-red-500/20',
    gold: 'bg-[#AD971F] text-white hover:bg-[#96820D] focus:ring-[#AD971F]/20',
  };

  // Size styles
  const sizes = {
    sm: 'w-8 h-8 text-sm',
    md: 'w-10 h-10 text-base',
    lg: 'w-12 h-12 text-lg',
    xl: 'w-14 h-14 text-xl',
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
      type={type}
      className={buttonClasses}
      onClick={onClick}
      disabled={disabled}
      aria-label={ariaLabel}
      {...props}
    >
      {icon}
    </button>
  );
};

export default IconButton;
