/* eslint-disable react/prop-types */
/* eslint-disable react/display-name */
import React from "react";
import Select from "react-select";

const shapes = { round: "rounded-md" };
const variants = {
    outline: {
        blue_gray_100: "border-blue_gray-100 border border-solid text-gray-700",
    },
};
const sizes = { xs: "h-[40px] pl-[17px] pr-[35px] text-[15px]" };
const SelectBox = React.forwardRef(
    (
        {
            children,
            className = "",
            options = [],
            isSearchable = false,
            isMulti = false,
            indicator,
            shape,
            variant = "outline",
            size = "xs",
            color = "blue_gray_100",
            ...restProps
        },
        ref
    ) => {
        return (
            <>
                {" "}
                <Select
                    ref={ref}
                    options={options}
                    className={`${className} flex ${
                        (shape && shapes[shape]) || ""
                    } ${(size && sizes[size]) || ""} ${
                        (variant && variants[variant]?.[color]) || ""
                    }`}
                    isSearchable={isSearchable}
                    isMulti={isMulti}
                    components={{
                        IndicatorSeparator: () => null,
                        ...(indicator && {
                            DropdownIndicator: () => indicator,
                        }),
                    }}
                    styles={{
                        container: (provided) => ({
                            ...provided,
                            zIndex: 0,
                        }),
                        control: (provided) => ({
                            ...provided,
                            backgroundColor: "transparent",
                            border: "0 !important",
                            boxShadow: "0 !important",
                            minHeight: "auto",
                            width: "100%",
                            "&:hover": { border: "0 !important" },
                        }),
                        input: (provided) => ({
                            ...provided,
                            color: "inherit",
                        }),
                        option: (provided) => ({
                            ...provided,
                            color: "#000",
                        }),
                        valueContainer: (provided) => ({
                            ...provided,
                            padding: 0,
                        }),
                        placeholder: (provided) => ({ ...provided, margin: 0 }),
                        menuPortal: (base) => ({ ...base, zIndex: 999999 }),
                    }}
                    menuPortalTarget={document.body}
                    closeMenuOnScroll={(event) => {
                        return event.target.id === "scrollContainer";
                    }}
                    {...restProps}
                />{" "}
                {children}{" "}
            </>
        );
    }
);

export { SelectBox };
