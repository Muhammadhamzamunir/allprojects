import toast from "react-hot-toast";

const handleError = (err, toastId) => {
    if (toastId) toast.remove(toastId);

    if (err.name === "Error") return toast.error(err.message);
    if (err.name === "AxiosError" && err.code === "ERR_NETWORK") return toast.error(err.message);

    if (err.response) {
        // The client was given an error response (5xx, 4xx)
        return toast.error(err.response.data.message);
    } else if (err.request) {
        // The client never received a response, and the request was never left
        return toast.error(err.message);
    } else {
        // Anything else
        return toast.error(err.message || "Unknow error occur. Please try again.");
    }
};

export default handleError;
