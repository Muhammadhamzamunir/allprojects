import React from 'react';

const Loader = ({ size = 20, color = '#ffffff', className = '' }) => {
  const border = Math.max(2, Math.round(size / 10));
  const style = {
    width: size,
    height: size,
    borderWidth: border,
    borderColor: `${color}33`,
    borderTopColor: color,
  };
  return (
    <span
      className={`inline-block rounded-full border-solid animate-spin ${className}`}
      style={style}
      aria-label="loading"
      role="status"
    />
  );
};

export default Loader;
