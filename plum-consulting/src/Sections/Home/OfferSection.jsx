import React, { useEffect, useState } from "react";
import { motion, animate } from "framer-motion";
import Button from "../../Components/Button";
import Title from "../../Components/Title";
import offerImage from "../../assets/images/offer_image.webp";
import { Lightbulb } from "../../Components/svgIcons/lightBulbIcon";
import { GlobeIcon as Globe } from "../../Components/svgIcons/globeIcon";
import { BarIcon } from "../../Components/svgIcons/barIcon";
import Badge from "../../Components/Badge";
import { useMediaQuery } from "../../Hooks/useMediaQuery";


export const sectionVariants = {
    hidden: { opacity: 1, y: 40 },
    visible: (i = 0) => ({
        opacity: 1,
        y: 0,
        transition: { delay: i * 0.08, duration: 0.5, ease: "easeOut" },
    }),
};

const imgVariants = {
    hidden: { opacity: 0, x: 70 },
    visible: { opacity: 1, x: 0, transition: { duration: 1, ease: "easeOut" } },
};

const titleVariants = {
    hidden: { opacity: 1, x: 100 },
    visible: { opacity: 1, x: 0, transition: { duration: 2 } },
};

const buttonVariants = {
    hidden: { opacity: 1, x: 500 },
    visible: { opacity: 1, x: 0, transition: { duration: 2 } },
};

const features = [
    {
        icon: Lightbulb,
        text: "Innovative Solutions",
    },
    {
        icon: Globe,
        text: "Global Expertise",
    },
    {
        icon: BarIcon,
        text: "Tailored Strategies",
    },
];

export default function OfferSection() {
    const isMobile = useMediaQuery("(max-width: 768px)");
    return (
        <section className=" ">
            <div className=" px-4 py-12 sm:p-10 lg:px-[75px] lg:py-[75px]">
                <div className="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-10 items-center">
                    {/* Left: Text */}
                    <div className="flex flex-col gap-5 lg:gap-8">
                        <div className="max-w-sm mb-1">

                            <Badge textPart1={'Helping'} textPart2={'businesses'} shadow={`-10px 10px 15px 3px rgba(0, 0, 0, 0.1)`} />
                        </div>
                        <div>
                            <Title
                                text={`We're Sharing Our Unique Business Concept`}
                                className="text-3xl! sm:text-4xl! lg:text-5xl!"
                            />
                        </div>


                        <motion.p
                            className="text-[#4A5565] mb-5"
                            variants={sectionVariants}
                            initial="hidden"
                            whileInView="visible"
                            viewport={{ once: false, amount: 0.3 }}
                            custom={1}
                        >
                            Our specialty at Plum Consulting Agency is providing creative business plans that promote expansion and achievement. Our knowledgeable staff offers solutions that are specifically designed to address your particular problems, guaranteeing long-lasting outcomes in a cutthroat industry.
                        </motion.p>

                        {/* Stats */}
                        <motion.div
                            className=" space-y-4"
                            variants={sectionVariants}
                            initial="hidden"
                            whileInView="visible"
                            viewport={{ once: false, amount: 0.3 }}
                            custom={2}
                        >
                            {features.map((item, idx) => {
                                const Icon = item.icon;
                                return (
                                    <div key={idx} className="flex items-center gap-3">
                                        <Icon className="w-5 h-5 text-gray-500" />
                                        <span className="text-gray-800 font-medium">{item.text}</span>
                                    </div>
                                );
                            })}
                        </motion.div>

                        <motion.div
                            className=""
                            variants={sectionVariants}
                            initial="hidden"
                            whileInView="visible"
                            viewport={{ once: false, amount: 0.3 }}
                        >
                            <Button
                                padding={"16px 30px"}
                                text="Learn More"
                                showCircle={true}
                            />
                        </motion.div>
                    </div>

                    <motion.div
                        variants={{
                            hidden: { opacity: 0, x: "50%" },
                            visible: { opacity: 1, x: 0, transition: { duration: 1, ease: "easeOut" } },
                        }}
                        initial="hidden"
                        whileInView="visible"
                        viewport={{ once: false, amount: 0.3 }}
                        custom={1}
                        className="relative"
                    >
                        <img
                            src={offerImage}
                            alt="Team collaborating"
                            className="w-full h-[550px] sm:h-[420px] lg:h-[550px] object-cover rounded-[28px]"
                        />
                    </motion.div>
                </div>
            </div>
        </section>
    );
}
