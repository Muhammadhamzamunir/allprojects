export default function Location({ className = 'h-6 w-6 text-[#1F2333]' }) {
  return (
    <svg
      aria-hidden="true"
      className={className}
      fill="none"
      stroke="currentColor"
      strokeWidth="1.5"
      viewBox="0 0 24 24"
    >
      <path
        strokeLinecap="round"
        strokeLinejoin="round"
        d="M12 11.5a2.25 2.25 0 100-4.5 2.25 2.25 0 000 4.5z"
      />
      <path
        strokeLinecap="round"
        strokeLinejoin="round"
        d="M19.5 9.25c0 5.25-7.5 10.5-7.5 10.5S4.5 14.5 4.5 9.25a7.5 7.5 0 1115 0z"
      />
    </svg>
  );
}
