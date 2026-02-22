/* eslint-disable react/prop-types */
import { useState } from "react";
import { BsCalendarFill, BsChevronDown } from "react-icons/bs";
import formatDate from "../../utils/formatDate";
import { Calendar } from "./Calendar";
import { Button } from "../Button";

const AppCalendar = ({
    startDate = new Date(),
    endDate = new Date(),
    onSave,
    onClose,
    onChange,
    onClear,
}) => {
    const [open, setOpen] = useState(false);

    const [date, setDate] = useState({
        startDate: new Date(startDate),
        endDate: new Date(endDate),
    });

    const handleToggleDateModel = () => {
        setOpen((prev) => !prev);
    };

    const handleChangeRangeDate = (date) => {
        setDate({
            startDate: date.selection.startDate,
            endDate: date.selection.endDate,
        });

        if (onChange) onChange(date);
    };

    const handleClickSave = () => {
        setOpen(false);
        if (onSave) onSave(date);
    };

    const handleClose = (e) => {
        setOpen(false);
        if (onClose) onClose(e);
    };

    return (
        <div className="relative">
            <Button
                className="font-semibold"
                variant="outlined"
                color="blue"
                size="sm"
                onClick={handleToggleDateModel}
            >
                <BsCalendarFill className="text-blue-500 text-base" />
                <span>
                    {date.startDate
                        ? `${formatDate(date.endDate)} / ${formatDate(
                              date.endDate
                          )}`
                        : "Select date"}
                </span>
                <BsChevronDown />
            </Button>

            {open && (
                <div className="absolute top-full right-0 mt-3 bg-white p-6 rounded-md shadow-md border border-gray-300 z-10">
                    <Calendar
                        sd={date.startDate}
                        ed={date.endDate}
                        onChange={handleChangeRangeDate}
                    />

                    <hr className="border border-gray-200 my-2" />

                    <div className="flex items-center justify-between gap-3">
                        <Button
                            variant="outlined"
                            color="gray"
                            size="sm"
                            onClick={onClear}
                        >
                            Clear
                        </Button>

                        <div className="flex items-center gap-3">
                            <Button
                                color="blue"
                                size="sm"
                                onClick={handleClose}
                            >
                                Close
                            </Button>

                            <Button
                                variant="contained"
                                color="blue"
                                size="sm"
                                onClick={handleClickSave}
                            >
                                Save
                            </Button>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export { AppCalendar };
