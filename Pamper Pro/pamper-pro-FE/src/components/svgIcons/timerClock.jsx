export const TimerClock = ({ className = 'h-4 w-4 text-[#8B8B8B]' }) => (
  <svg viewBox="0 0 16 16" className={className} fill="none">
    <path
      d="M8 4v4l2.5 1.5M8 14.667a6.667 6.667 0 1 0 0-13.334 6.667 6.667 0 0 0 0 13.334Z"
      stroke="currentColor"
      strokeWidth="1.3"
      strokeLinecap="round"
      strokeLinejoin="round"
    />
  </svg>
);
export default TimerClock;
