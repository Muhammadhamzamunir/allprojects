import React, { useEffect, useRef, useState } from 'react';

const MultiSelect = ({
  label,
  options = [], // array of strings or {label, value}
  value = [], // array of values
  onChange,
  placeholder = 'Select...',
  error = false,
  errorMessage = '',
  className = '',
  inputClassName = '',
}) => {
  const [open, setOpen] = useState(false);
  const containerRef = useRef(null);

  useEffect(() => {
    const onDocClick = e => {
      if (!containerRef.current) return;
      if (!containerRef.current.contains(e.target)) setOpen(false);
    };
    document.addEventListener('mousedown', onDocClick);
    return () => document.removeEventListener('mousedown', onDocClick);
  }, []);

  const normalized = options.map(opt =>
    typeof opt === 'string' ? { label: opt, value: opt } : opt
  );

  const selectedItems = Array.isArray(value)
    ? value.map(v => normalized.find(opt => opt.value === v)).filter(Boolean)
    : [];

  const toggleValue = v => {
    const set = new Set(value);
    if (set.has(v)) set.delete(v);
    else set.add(v);
    onChange && onChange(Array.from(set));
  };

  const removeValue = v => {
    onChange && onChange(value.filter(x => x !== v));
  };

  return (
    <div className={`w-full ${className}`} ref={containerRef}>
      {label && <label className="block text-sm font-medium text-[#0a2e2e] mb-1.5">{label}</label>}
      <div
        className={`relative bg-[#808080]/10 border ${
          error ? 'border-red-500!' : 'border-gray-300'
        } rounded-lg px-5 py-3.5 cursor-pointer focus:outline-none ${inputClassName} ${
          error
            ? 'focus:ring-red-500! focus:ring-1! focus:ring-offset-1! focus:border-red-500!'
            : ''
        }`}
        onClick={() => setOpen(o => !o)}
        role="button"
        tabIndex={0}
        onKeyDown={e => {
          if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            setOpen(o => !o);
          }
        }}
      >
        <div className="flex flex-wrap items-center gap-2 min-h-[28px]">
          {selectedItems.length === 0 && (
            <span className="text-[#808080] text-base text-center text-nowrap whitespace-nowrap overflow-hidden text-ellipsis max-w-[calc(100%-32px)]">
              {placeholder}
            </span>
          )}
          {selectedItems.map(item => (
            <span
              key={item.value}
              className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-sm bg-[#ad971f] text-white cursor-default!"
              onClick={e => e.stopPropagation()}
            >
              {item.label}
              <button
                type="button"
                className="hover:opacity-80 cursor-pointer"
                aria-label={`Remove ${item.label}`}
                onClick={() => removeValue(item.value)}
              >
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  viewBox="0 0 20 20"
                  fill="currentColor"
                  className="w-4 h-4 cursor-pointer"
                >
                  <path
                    fillRule="evenodd"
                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                    clipRule="evenodd"
                  />
                </svg>
              </button>
            </span>
          ))}
        </div>

        <span className="absolute right-4 top-1/2 -translate-y-1/2 flex flex-col items-center justify-center gap-0.5 pointer-events-none">
          {/* Up arrow */}
          <svg
            width="12"
            height="10"
            viewBox="0 0 12 11"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
            className="text-[#1C1C1C]"
          >
            <path
              d="M0.21967 6.05377C-0.0732233 5.76087 -0.0732233 5.28514 0.21967 4.99224L4.99311 0.219783C5.286 -0.0731103 5.76076 -0.0731103 6.05365 0.219783L10.8271 4.99224C11.12 5.28514 11.12 5.76087 10.8271 6.05377C10.5342 6.34666 10.0585 6.34666 9.76557 6.05377L5.52338 1.8106L1.28119 6.05377C0.9883 6.34666 0.512563 6.34666 0.21967 6.05377Z"
              fill="#1C1C1C"
            />
          </svg>
          {/* Down arrow */}
          <svg
            width="12"
            height="10"
            viewBox="0 0 12 11"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
            className="text-[#1C1C1C]"
          >
            <path
              d="M10.8272 4.49309C11.1201 4.78599 11.1201 5.26172 10.8272 5.55462L6.05377 10.3271C5.76087 10.62 5.28611 10.62 4.99322 10.3271L0.219783 5.55462C-0.0731106 5.26172 -0.0731106 4.78599 0.219783 4.49309C0.512676 4.2002 0.988413 4.2002 1.28131 4.49309L5.52349 8.73627L9.76568 4.49309C10.0586 4.2002 10.5343 4.2002 10.8272 4.49309Z"
              fill="#1C1C1C"
            />
          </svg>
        </span>

        {open && (
          <div className="absolute z-20 mt-2 left-0 right-0 bg-white border border-gray-200 rounded-lg shadow-lg max-h-56 overflow-auto">
            {normalized.map(opt => {
              const checked = value.includes(opt.value);
              return (
                <button
                  type="button"
                  key={opt.value}
                  onClick={() => toggleValue(opt.value)}
                  className={`w-full text-left px-3 py-2 text-sm flex items-center justify-between hover:bg-gray-50 ${
                    checked ? 'bg-gray-100' : ''
                  }`}
                >
                  <span>{opt.label}</span>
                  {checked && (
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      viewBox="0 0 20 20"
                      fill="currentColor"
                      className="w-4 h-4 text-[#004C4C]"
                    >
                      <path
                        fillRule="evenodd"
                        d="M16.704 5.29a1 1 0 010 1.42l-7.5 7.5a1 1 0 01-1.414 0l-3-3a1 1 0 111.414-1.42L8.5 12.086l6.793-6.793a1 1 0 011.41-.002z"
                        clipRule="evenodd"
                      />
                    </svg>
                  )}
                </button>
              );
            })}
          </div>
        )}
      </div>

      {error && errorMessage && <p className="mt-1.5 text-sm text-red-500">{errorMessage}</p>}
    </div>
  );
};

export default MultiSelect;
