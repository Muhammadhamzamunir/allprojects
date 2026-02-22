/* eslint-disable react/prop-types */
import MuiPagination from "@mui/material/Pagination";

const Pagination = ({
    count,
    page,
    variant,
    color,
    size,
    onChange,
    ...props
}) => {
    return (
        <MuiPagination
            page={page}
            count={count}
            variant={variant}
            color={color}
            size={size}
            onChange={onChange}
            {...props}
        />
    );
};

export { Pagination };
