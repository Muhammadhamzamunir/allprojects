import React, { useState, useRef, useEffect } from 'react';
import Button from './button';
import ChevronDown from '../../components/svgIcons/chevronDown';
import ChevronUp from '../../components/svgIcons/chevronUp';

/**
 * DropdownButton - A reusable dropdown button component
 * @param {string} title - Button text
 * @param {array} items - Array of dropdown items: [{ label: string, onClick: function, ...props }]
 * @param {string} buttonClassName - Additional classes for the button
 * @param {string} dropdownClassName - Additional classes for the dropdown menu
 * @param {string} itemClassName - Additional classes for each dropdown item
 * @param {string} variant - Button variant (default: 'secondary')
 * @param {string} size - Button size (default: 'sm')
 * @param {ReactNode} icon - Optional icon to show after title
 * @param {string} placement - Dropdown placement: 'left', 'right', 'center' (default: 'right')
 * @param {boolean} showChevron - Show chevron icon (default: true)
 */
const DropdownButton = ({
  title,
  items = [],
  buttonClassName = '',
  dropdownClassName = '',
  itemClassName = '',
  variant = 'secondary',
  size = 'sm',
  icon = null,
  placement = 'right',
  showChevron = true,
  ...buttonProps
}) => {
  const [isOpen, setIsOpen] = useState(false);
  const dropdownRef = useRef(null);

  useEffect(() => {
    const handleClickOutside = event => {
      if (dropdownRef.current && !dropdownRef.current.contains(event.target)) {
        setIsOpen(false);
      }
    };

    if (isOpen) {
      document.addEventListener('mousedown', handleClickOutside);
    }

    return () => {
      document.removeEventListener('mousedown', handleClickOutside);
    };
  }, [isOpen]);

  const handleItemClick = (item, event) => {
    if (item.onClick) {
      item.onClick(event);
    }
    setIsOpen(false);
  };

  const placementClasses = {
    left: 'left-0',
    right: 'right-0',
    center: 'left-1/2 -translate-x-1/2',
  };

  return (
    <div className="relative h-full w-full" ref={dropdownRef}>
      <Button
        variant={variant}
        size={size}
        onClick={() => setIsOpen(!isOpen)}
        className={`flex items-center gap-2 ${buttonClassName}`}
        {...buttonProps}
      >
        {title}
        {icon ||
          (showChevron ? (
            <ChevronDown
              className={`w-5 h-5 text-white transition-transform ${isOpen ? 'rotate-180' : ''}`}
            />
          ) : (
            <ChevronUp
              className={`w-5 h-5 text-white transition-transform ${isOpen ? 'rotate-180' : ''}`}
            />
          ))}
      </Button>

      {isOpen && items.length > 0 && (
        <div
          className={`absolute ${placementClasses[placement]} mt-2 w-56 bg-white rounded-lg shadow-lg border border-gray-200 z-50 ${dropdownClassName}`}
        >
          <div className="py-1">
            {items.map((item, index) => (
              <button
                key={item.id || item.label || index}
                onClick={e => handleItemClick(item, e)}
                className={`w-full cursor-pointer text-left px-4 py-2 text-sm text-[#0A2E2E] hover:bg-gray-50 transition-colors ${itemClassName} ${item.className || ''}`}
                disabled={item.disabled}
                {...(item.props || {})}
              >
                {item.label}
              </button>
            ))}
          </div>
        </div>
      )}
    </div>
  );
};

export default DropdownButton;
