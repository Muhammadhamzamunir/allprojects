/* eslint-disable react/prop-types */
import { Text } from "./..";

// eslint-disable-next-line no-unused-vars
const DashboardRow = ({ adminname, ...props }) => {
    return (
        <div
            {...props}
            className={`${props.className} flex items-center pt-[15px] pl-[15px] bg-gray-200 flex-1 rounded-[5px]`}
        >
            <div className="flex w-full items-start gap-5">
                <div className="h-[28px] w-[28px] rounded-[14px] bg-white-A700 shadow-xs" />
                <Text
                    size="xl"
                    as="p"
                    className="w-[86%] !font-poppins leading-[156.5%] !text-black-900_01"
                >
                    <span className="font-ubuntu text-[15px] font-medium capitalize text-black-900_01">
                        <>
                            Admin name surname <br />
                        </>
                    </span>
                    <span className="font-ubuntu text-[11px] text-black-900_01">
                        number of shops/studios
                    </span>
                </Text>
            </div>
        </div>
    );
};

export { DashboardRow };
