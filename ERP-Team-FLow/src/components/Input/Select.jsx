/* eslint-disable react/prop-types */
const Select = ({ children, value, defaultValue, onChange, ...props }) => {
    return (
        <select
            className="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
            value={value}
            defaultValue={defaultValue}
            onChange={onChange}
            {...props}
        >
            {children}
        </select>
    );
};

export { Select };
