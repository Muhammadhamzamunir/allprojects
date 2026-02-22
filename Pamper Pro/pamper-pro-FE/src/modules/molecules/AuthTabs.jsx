import React from 'react';

const AuthTabs = ({
  options = [
    { value: 'user', label: 'User' },
    { value: 'professional', label: 'Professional' },
  ],
  value,
  onChange,
  className = '',
}) => {
  return (
    <div className={`w-full flex items-end justify-end ${className}`}>
      <div className="inline-flex bg-[#b9b9b92b] rounded-xl p-1.5 overflow-hidden backdrop-blur-sm">
        {options.map(option => (
          <button
            key={option.value}
            type="button"
            onClick={() => onChange && onChange(option.value)}
            className={`px-3 py-1.5 text-sm font-outfit font-normal cursor-pointer transition-all ${
              value === option.value ? 'bg-[#ad971f] text-white rounded-lg' : 'text-[#1c1c1c]'
            }`}
          >
            {option.label}
          </button>
        ))}
      </div>
    </div>
  );
};

export default AuthTabs;
