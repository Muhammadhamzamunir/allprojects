export default function Textarea({
  label,
  placeholder = '',
  variant = 'outline',
  size = 'md',
  error = false,
  errorMessage = '',
  className = '',
  disabled = false,
  required = false,
  rows = 4,
  ...props
}) {
  const baseStyles =
    'font-outfit font-normal transition-all duration-200 ease-in-out w-full focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed';

  const variants = {
    outline:
      'bg-[#808080]/10 border border-gray-300 placeholder:text-[#808080] text-gray-900 focus:border-[#004D4D] focus:ring-[#004D4D]/20',
    filled:
      'bg-white border border-transparent text-gray-900 placeholder:text-[#808080] focus:bg-white focus:border-[#004D4D] focus:ring-[#004D4D]/20',
    ghost:
      'bg-transparent border border-gray-200 text-gray-900 placeholder:text-[#808080] focus:bg-[#FAFAFA] focus:border-[#004D4D] focus:ring-[#004D4D]/20',
    primary: 'bg-transparent border-0 text-gray-900 placeholder:text-[#808080]',
  };

  const sizes = {
    sm: 'px-3 py-2 text-sm rounded-lg',
    md: 'px-4 py-2.5 text-[15px] rounded-lg',
    lg: 'px-5 py-4 text-base rounded-lg',
  };

  const errorStyles = error ? 'border-red-500 focus:border-red-500 focus:ring-red-500/20' : '';

  const textareaClasses = `${baseStyles} ${variants[variant] || variants.outline} ${
    sizes[size] || sizes.md
  } ${errorStyles} ${className}`;

  return (
    <div className="w-full">
      {label && (
        <label className="block text-sm font-medium text-[#0a2e2e] mb-1.5">
          {label}
          {required && <span className="text-red-500 ml-1">*</span>}
        </label>
      )}
      <textarea
        rows={rows}
        placeholder={placeholder}
        disabled={disabled}
        className={textareaClasses}
        {...props}
      />
      {error && errorMessage && <p className="mt-1.5 text-sm text-red-500">{errorMessage}</p>}
    </div>
  );
}
