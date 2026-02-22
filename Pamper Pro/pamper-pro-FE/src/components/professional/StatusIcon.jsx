import React from 'react';

const StatusIcon = ({ isCompleted }) => {
  if (isCompleted) {
    return (
      <svg
        width="20"
        height="20"
        viewBox="0 0 20 20"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
      >
        <circle cx="10" cy="10" r="9" stroke="#004C4C" strokeWidth="2" fill="white" />
        <path
          d="M6 10L9 13L14 7"
          stroke="#004C4C"
          strokeWidth="2"
          strokeLinecap="round"
          strokeLinejoin="round"
        />
      </svg>
    );
  }

  return <div className="w-5 h-5 rounded-full border-2 border-[#d3d3d3]" />;
};

export default StatusIcon;
