export const ShieldCheck = ({ className = 'h-5 w-5', color }) => {
  return (
    <svg
      className={className}
      viewBox="0 0 24 24"
      fill="currentColor"
      xmlns="http://www.w3.org/2000/svg"
    >
      <path d="M12 0L1 6V22L12 24L23 22V6L12 0ZM12 15.5L7 10L8.5 8.5L12 12L16.5 7.5L18 9L12 15.5Z" />
    </svg>
  );
};
