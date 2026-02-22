/**
 * Utility function to generate responsive grid column span classes
 * @param {number} span - The number of columns to span (1-12)
 * @returns {string} Tailwind CSS classes for responsive column spanning
 */
export const getColSpanClass = span => {
  const XL_MAP = {
    12: 'xl:col-span-12',
    10: 'xl:col-span-10',
    9: 'xl:col-span-9',
    8: 'xl:col-span-8',
    7: 'xl:col-span-7',
    6: 'xl:col-span-6',
    5: 'xl:col-span-5',
    4: 'xl:col-span-4',
    3: 'xl:col-span-3',
    2: 'xl:col-span-2',
  };
  return `col-span-12 sm:col-span-6 ${XL_MAP[span] || 'xl:col-span-3'}`;
};
