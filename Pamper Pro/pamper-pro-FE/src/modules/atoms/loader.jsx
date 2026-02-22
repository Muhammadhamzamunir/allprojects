import React from 'react';

/**
 * Reusable Loader component
 * @param {number} size - Size of the spinner (default: 20)
 * @param {string} color - Color of the spinner (default: '#ffffff')
 * @param {string} className - Additional CSS classes
 * @param {boolean} fullPage - If true, renders as full-page centered loader (default: false)
 * @param {string} containerClassName - Additional classes for the container (when fullPage is true)
 */
const Loader = ({
  size = 20,
  color = '#004C4C',
  className = '',
  fullPage = false,
  containerClassName = '',
}) => {
  const border = Math.max(2, Math.round(size / 10));
  const style = {
    width: size,
    height: size,
    borderWidth: border,
    borderColor: `${color}33`,
    borderTopColor: color,
  };

  const spinner = (
    <span
      className={`inline-block rounded-full border-solid animate-spin ${className}`}
      style={style}
      aria-label="loading"
      role="status"
    />
  );

  if (fullPage) {
    return (
      <div className={`flex items-center justify-center min-h-screen ${containerClassName}`}>
        {spinner}
      </div>
    );
  }

  return spinner;
};

export default Loader;
