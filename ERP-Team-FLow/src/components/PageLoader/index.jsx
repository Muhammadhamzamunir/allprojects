import { Spinner } from "../Spinner";

const PageLoader = () => {
    return (
        <div className="flex justify-center items-center w-full">
            <Spinner />
        </div>
    );
};

export { PageLoader };
