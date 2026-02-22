import React, { useState, useRef, useEffect } from 'react';

/**
 * Tooltip Component - A reusable tooltip that appears on hover
 * @param {ReactNode} children - The element that triggers the tooltip
 * @param {string} content - The tooltip text content
 * @param {string} position - Tooltip position: 'top', 'bottom', 'left', 'right' (default: 'top')
 * @param {string} className - Additional custom classes for the trigger element
 */
const Tooltip = ({ children, content, position = 'top', className = '' }) => {
  const [isVisible, setIsVisible] = useState(false);
  const [resolvedPosition, setResolvedPosition] = useState(position);
  const tooltipRef = useRef(null);
  const triggerRef = useRef(null);

  useEffect(() => {
    const handleClickOutside = event => {
      if (
        tooltipRef.current &&
        !tooltipRef.current.contains(event.target) &&
        triggerRef.current &&
        !triggerRef.current.contains(event.target)
      ) {
        setIsVisible(false);
      }
    };

    if (isVisible) {
      document.addEventListener('mousedown', handleClickOutside);
    }

    return () => {
      document.removeEventListener('mousedown', handleClickOutside);
    };
  }, [isVisible]);

  const positionClasses = {
    top: 'bottom-full left-1/2 -translate-x-1/2 mb-2',
    bottom: 'top-full left-1/2 -translate-x-1/2 mt-2',
    left: 'right-full top-1/2 -translate-y-1/2 mr-2',
    right: 'left-full top-1/2 -translate-y-1/2 ml-2',
  };

  const arrowClasses = {
    top: 'top-full left-1/2 -translate-x-1/2 border-t-[#2E2E2E] border-l-transparent border-r-transparent border-b-transparent',
    bottom:
      'bottom-full left-1/2 -translate-x-1/2 border-b-[#2E2E2E] border-l-transparent border-r-transparent border-t-transparent',
    left: 'left-full top-1/2 -translate-y-1/2 border-l-[#2E2E2E] border-t-transparent border-r-transparent border-b-transparent',
    right:
      'right-full top-1/2 -translate-y-1/2 border-r-[#2E2E2E] border-t-transparent border-l-transparent border-b-transparent',
  };

  const pickPosition = preferred => {
    const triggerRect = triggerRef.current?.getBoundingClientRect();
    if (!triggerRect) return preferred;

    const viewport = {
      width: window.innerWidth,
      height: window.innerHeight,
    };

    // Approx tooltip size (matches width below and typical height)
    const tooltipWidth = 260;
    const tooltipHeight = 80;

    const spaces = {
      top: triggerRect.top,
      bottom: viewport.height - triggerRect.bottom,
      left: triggerRect.left,
      right: viewport.width - triggerRect.right,
    };

    const fits = {
      top: spaces.top >= tooltipHeight,
      bottom: spaces.bottom >= tooltipHeight,
      left: spaces.left >= tooltipWidth,
      right: spaces.right >= tooltipWidth,
    };

    // If preferred fits, use it; otherwise pick the side with most space
    if (preferred !== 'auto' && fits[preferred]) return preferred;

    const order = ['top', 'bottom', 'right', 'left'];
    if (preferred === 'auto') {
      return order.find(pos => fits[pos]) || 'top';
    }

    return order.find(pos => fits[pos]) || preferred || 'top';
  };

  // Resolve best position whenever visible or on resize
  useEffect(() => {
    if (!isVisible) return;
    const updatePosition = () => setResolvedPosition(pickPosition(position));
    updatePosition();
    window.addEventListener('resize', updatePosition);
    return () => window.removeEventListener('resize', updatePosition);
  }, [isVisible, position]);

  return (
    <div className={`relative inline-block ${className}`}>
      <div
        ref={triggerRef}
        onMouseEnter={() => setIsVisible(true)}
        onMouseLeave={() => setIsVisible(false)}
        onClick={() => setIsVisible(!isVisible)}
        className="cursor-pointer"
      >
        {children}
      </div>

      {isVisible && content && (
        <div
          ref={tooltipRef}
          className={`absolute z-50 max-w-[260px] min-w-[200px] ${positionClasses[resolvedPosition]}`}
        >
          <div className="bg-[#2E2E2E]/70 text-white text-xs font-outfit px-3 py-2 rounded-lg shadow-lg relative">
            {content}
            <div className={`absolute w-0 h-0 border-4 ${arrowClasses[resolvedPosition]}`} />
          </div>
        </div>
      )}
    </div>
  );
};

export default Tooltip;
