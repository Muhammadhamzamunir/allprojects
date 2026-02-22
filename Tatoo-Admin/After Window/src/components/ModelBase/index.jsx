/* eslint-disable react/prop-types */
import { MdClose } from "react-icons/md";
import { Button } from "../Button";
import { useEffect, useState } from "react";
import classNames from "classnames";

const ModelBase = ({ open = false, children, className = "", onClose }) => {
    const [_open, _setOpen] = useState(open);

    useEffect(() => {
        document.body.classList.add("overflow-hidden");
        return () => document.body.classList.remove("overflow-hidden");
    }, []);

    useEffect(() => {
        if (_open === open) return;
        _setOpen(open);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [open]);

    const handleClickClose = (e) => {
        _setOpen(false);
        if (onClose) onClose(e);
    };

    return (
        <div
            className={classNames(
                "app_model_base f-center fixed top-0 left-0 right-0 bottom-0 p-4 z-10",
                className,
                {
                    hidden: !_open,
                }
            )}
        >
            <div
                className="fixed top-0 left-0 right-0 bottom-0 p-4 bg-model backdrop-blur-sm z-10"
                onClick={handleClickClose}
            ></div>

            <div className="close_model fixed top-2 right-2 z-50">
                <Button
                    size="sm"
                    variant="contained"
                    onClick={handleClickClose}
                >
                    <MdClose size="30" />
                </Button>
            </div>

            {_open && <div className="slide-top z-30">{children}</div>}
        </div>
    );
};

export { ModelBase };
