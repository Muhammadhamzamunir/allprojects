import React from 'react';

const Badge = ({ variant = 'primary', className = '', children, ...props }) => {
  const baseStyles =
    'inline-flex items-center gap-1 px-2 py-1.5 rounded-full font-outfit text-[12px] leading-none whitespace-nowrap';

  const variants = {
    primary:
      'bg-[#AD971F] text-[#FAFAFA] font-normal text-[11.98px] leading-[121%] rounded-[99.85px] px-[3.99px] py-[7.99px]',
    secondary:
      'bg-white text-[#000000] font-normal text-[11.98px] leading-[121%] rounded-[99.85px] p-[10px]  w-auto',
  };

  const classes = `${baseStyles} ${variants[variant]} ${className}`;

  return (
    <span className={classes} {...props}>
      {children}
    </span>
  );
};

export default Badge;
