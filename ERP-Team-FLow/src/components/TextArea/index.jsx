/* eslint-disable react/display-name */
/* eslint-disable react/prop-types */
import React from "react";

const shapes = { round: "rounded-[5px]" };

const variants = { tarOutlineBlack90033: "bg-white-A700 shadow-md" };

const sizes = { xs: "h-[100px] p-[17px] text-sm" };

const TextArea = React.forwardRef(
    (
        {
            className = "",
            name = "",
            placeholder = "",
            shape,
            size = "xs",
            variant = "tarOutlineBlack90033",
            onChange,
            ...restProps
        },
        ref
    ) => {
        const handleChange = (e) => {
            if (onChange) onChange(e?.target?.value);
        };
        return (
            <textarea
                ref={ref}
                className={`${className} ${(shape && shapes[shape]) || ""} ${
                    sizes[size] || ""
                } ${variants[variant] || ""}`}
                name={name}
                onChange={handleChange}
                placeholder={placeholder}
                {...restProps}
            />
        );
    }
);

export { TextArea };
