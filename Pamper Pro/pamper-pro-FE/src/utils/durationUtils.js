/**
 * Format duration in minutes to a human-readable string
 * @param {number|string} minutes - The duration in minutes
 * @returns {string} Formatted duration string (e.g., "30 minutes", "1hr", "1hr 30 minutes")
 */
export const formatDuration = minutes => {
  if (minutes === null || minutes === undefined || minutes === '') {
    return '-';
  }

  const numMinutes = typeof minutes === 'string' ? parseInt(minutes, 10) : minutes;

  if (isNaN(numMinutes) || numMinutes <= 0) {
    return '-';
  }

  const hours = Math.floor(numMinutes / 60);
  const remainingMinutes = numMinutes % 60;

  if (hours === 0) {
    return `${remainingMinutes} ${remainingMinutes === 1 ? 'minute' : 'minutes'}`;
  }

  if (remainingMinutes === 0) {
    return `${hours}${hours === 1 ? 'hr' : 'hrs'}`;
  }

  return `${hours}${hours === 1 ? 'hr' : 'hrs'} ${remainingMinutes} ${remainingMinutes === 1 ? 'minute' : 'minutes'}`;
};
