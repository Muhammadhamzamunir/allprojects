/* eslint-disable react/prop-types */
import { Text, Button } from "./..";

export default function SetPlansColumnbasic({
    basicplanbutton = "Basic Plan",
    pricetext = "1500 /-",
    text1 = "Lorem ipsum dolor sit amet, consectetur ",
    text2 = "Lorem ipsum dolor sit amet, consectetur ",
    text3 = "Lorem ipsum dolor sit amet, consectetur ",
    text4 = "Lorem ipsum dolor sit amet, consectetur ",
    text5 = "Lorem ipsum dolor sit amet, consectetur ",
    text6 = "Lorem ipsum dolor sit amet, consectetur ",
    ...props
}) {
    return (
        <div
            {...props}
            className={`${props.className} flex flex-col items-center w-full pt-[31px] pb-[39px] gap-[66px] sm:gap-[33px] sm:p-5 bg-white-A700 shadow-xs`}
        >
            {" "}
            <Button
                color="blue_gray_900_01"
                size="2xl"
                shape="square"
                className="min-w-[252px] sm:px-5"
            >
                {" "}
                {basicplanbutton}{" "}
            </Button>{" "}
            <Text size="6xl" as="p" className="!text-black-900_01">
                {" "}
                {pricetext}{" "}
            </Text>{" "}
            <div className="flex flex-col gap-[29px] self-stretch">
                {" "}
                <div className="flex items-start gap-[25px]">
                    {" "}
                    <div className="h-[8px] w-[8px] rounded bg-blue_gray-900_01" />{" "}
                    <Text size="md" as="p" className="!text-black-900_01">
                        {" "}
                        {text1}{" "}
                    </Text>{" "}
                </div>{" "}
                <div className="flex items-start gap-[25px]">
                    {" "}
                    <div className="h-[8px] w-[8px] rounded bg-blue_gray-900_01" />{" "}
                    <Text size="md" as="p" className="!text-black-900_01">
                        {" "}
                        {text2}{" "}
                    </Text>{" "}
                </div>{" "}
                <div className="flex items-start gap-[25px]">
                    {" "}
                    <div className="h-[8px] w-[8px] rounded bg-blue_gray-900_01" />{" "}
                    <Text size="md" as="p" className="!text-black-900_01">
                        {" "}
                        {text3}{" "}
                    </Text>{" "}
                </div>
                <div className="flex items-start gap-[25px]">
                    {" "}
                    <div className="h-[8px] w-[8px] rounded bg-blue_gray-900_01" />{" "}
                    <Text size="md" as="p" className="!text-black-900_01">
                        {" "}
                        {text4}{" "}
                    </Text>{" "}
                </div>{" "}
                <div className="flex items-start gap-[25px]">
                    {" "}
                    <div className="h-[8px] w-[8px] rounded bg-blue_gray-900_01" />{" "}
                    <Text size="md" as="p" className="!text-black-900_01">
                        {" "}
                        {text5}{" "}
                    </Text>{" "}
                </div>{" "}
                <div className="flex items-start gap-[25px]">
                    {" "}
                    <div className="h-[8px] w-[8px] rounded bg-blue_gray-900_01" />{" "}
                    <Text size="md" as="p" className="!text-black-900_01">
                        {" "}
                        {text6}{" "}
                    </Text>{" "}
                </div>{" "}
            </div>{" "}
        </div>
    );
}
