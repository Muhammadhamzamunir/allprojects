const GoldenCircle = ({ width = 413, height = 413, className = '' }) => {
  return (
    <svg
      width={width}
      height={height}
      viewBox="0 0 413 413"
      fill="none"
      xmlns="http://www.w3.org/2000/svg"
      className={className}
    >
      <circle cx="206.5" cy="206.5" r="205" stroke="url(#paint0_linear_15_6245)" strokeWidth="3" />
      <defs>
        <linearGradient
          id="paint0_linear_15_6245"
          x1="206.5"
          y1="0"
          x2="206.5"
          y2="413"
          gradientUnits="userSpaceOnUse"
        >
          <stop stopColor="#AD981F" />
          <stop offset="1" stopColor="#1C1C1C" />
        </linearGradient>
      </defs>
    </svg>
  );
};

export default GoldenCircle;
