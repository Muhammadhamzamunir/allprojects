import React from 'react';

const DocumentDownload = ({ className = 'w-4 h-3.5' }) => {
  return (
    <svg className={className} viewBox="0 0 11 13" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path
        d="M5.4735 4.86759V8.39696M5.4735 8.39696L3.44914 6.63228M5.4735 8.39696L7.49786 6.63228M8.84743 11.3381H2.09957C1.35422 11.3381 0.75 10.8114 0.75 10.1616V1.92646C0.75 1.27672 1.35422 0.75 2.09957 0.75H5.86878C6.04774 0.75 6.21938 0.811974 6.34593 0.922288L9.99936 4.10708C10.1259 4.21739 10.197 4.36701 10.197 4.52302V10.1616C10.197 10.8114 9.59278 11.3381 8.84743 11.3381Z"
        stroke="#18181B"
        strokeWidth="1.5"
        strokeLinecap="round"
        strokeLinejoin="round"
      />
    </svg>
  );
};

export default DocumentDownload;
