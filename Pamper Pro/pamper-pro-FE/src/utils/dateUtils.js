import { DateTime } from 'luxon';

/**
 * Parse date of birth from backend format (ISO string) to day, month, year
 * @param {string} dob - Date string in format "2023-02-03T00:00:00.000Z"
 * @returns {Object} - Object with day, month, year as strings
 */
export const parseDateOfBirth = dob => {
  if (!dob) {
    return { day: '', month: '', year: '' };
  }

  try {
    const date = DateTime.fromISO(dob, { zone: 'utc' });
    if (!date.isValid) {
      return { day: '', month: '', year: '' };
    }

    return {
      day: String(date.day).padStart(2, '0'),
      month: String(date.month).padStart(2, '0'),
      year: String(date.year),
    };
  } catch (error) {
    console.error('Error parsing date of birth:', error);
    return { day: '', month: '', year: '' };
  }
};

/**
 * Format day, month, year to backend format (ISO string)
 * @param {string} day - Day as string (e.g., "03")
 * @param {string} month - Month as string (e.g., "02")
 * @param {string} year - Year as string (e.g., "2023")
 * @returns {string} - ISO date string in format "2023-02-03T00:00:00.000Z"
 */
export const formatDateOfBirth = (day, month, year) => {
  if (!day || !month || !year) {
    return null;
  }

  try {
    const date = DateTime.fromObject(
      {
        year: Number(year),
        month: Number(month),
        day: Number(day),
      },
      { zone: 'utc' }
    );

    if (!date.isValid) {
      return null;
    }

    return date.toISO();
  } catch (error) {
    console.error('Error formatting date of birth:', error);
    return null;
  }
};

export const displayDateOfBirth = date => {
  if (!date) {
    return '';
  }

  try {
    const { day, month, year } = parseDateOfBirth(date);
    return `${day}-${month}-${year}`;
  } catch (error) {
    console.error('Error displaying date of birth:', error);
    return '';
  }
};

/**
 * Format a date string to a readable format (e.g., "Jan 15, 2024")
 * @param {string} dateString - Date string in any valid date format
 * @returns {string} - Formatted date string or '-' if invalid, or original string if parsing fails
 */
export const formatDate = dateString => {
  if (!dateString) return '-';
  try {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
      year: 'numeric',
      month: 'short',
      day: 'numeric',
    });
  } catch {
    return dateString;
  }
};

/**
 * Format a time string to 12-hour format (e.g., "14:30" -> "2:30PM")
 * @param {string} time - Time string in format "HH:MM" or "HH:MM:SS", or already formatted time
 * @returns {string} - Formatted time string in 12-hour format (e.g., "2:30PM") or empty string if invalid
 */
export const formatTime = time => {
  if (!time) return '';
  // If already formatted with AM/PM, return as is
  if (time.includes('AM') || time.includes('PM')) return time;

  try {
    const [hours, minutes] = time.split(':');
    const hour = parseInt(hours, 10);
    if (isNaN(hour)) return time;

    const ampm = hour >= 12 ? 'PM' : 'AM';
    const displayHour = hour % 12 || 12;
    return `${displayHour}:${minutes || '00'}${ampm}`;
  } catch {
    return time;
  }
};
