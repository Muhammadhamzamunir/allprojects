import React, { useEffect, useRef, useState } from "react";
import { motion, animate, useInView } from "framer-motion";
import Button from "../../Components/Button";
import Title from "../../Components/Title";
import aboutUs from "../../assets/images/about-us.webp";
import { useMediaQuery } from "../../Hooks/useMediaQuery";

function CountUp({ from = 0, to = 100, duration = 2, className = "", suffix = "+" }) {
    const [value, setValue] = useState(from);

    useEffect(() => {
        const controls = animate(from, to, {
            duration,
            ease: "easeOut",
            onUpdate: (v) => setValue(Math.floor(v)),
        });
        return () => controls.stop();
    }, [from, to, duration]);

    return (
        <span className={className}>
            {value}
            {suffix}
        </span>
    );
}

const sectionVariants = {
    hidden: { opacity: 0, y: 20 },
    visible: (i = 0) => ({
        opacity: 1,
        y: 0,
        transition: { delay: i * 0.08, duration: 0.5, ease: "easeOut" },
    }),
};

const slideLeftToRightTitle = {
    // hidden: { opacity: 0, x: -40 },
    // visible: { opacity: 1, x: 0, transition: { duration: 0.6, ease: "easeOut" } },
};

const slideLeftToRightHeading = {
    // hidden: { opacity: 1, x: -40 },
    // visible: { opacity: 1, x: 0, transition: { duration: 2, ease: "easeOut" } },
};

const slideRightToLeft = {

};

export default function AboutUs() {
    // NEW: observe section visibility to replay animations & restart counters
    const sectionRef = useRef(null);
    const inView = useInView(sectionRef, { amount: 0.3 });
    const [countKey, setCountKey] = useState(0);
    const isMobile = useMediaQuery("(max-width: 768px)");
    useEffect(() => {
        if (inView) setCountKey((k) => k + 1); // remount CountUp on each enter
    }, [inView]);

    return (
        <section className="" id="about" ref={sectionRef}>
            <div className=" bg-[#F9FAFB] px-4 py-12 sm:p-10 lg:px-[75px] lg:py-[75px]">
                <div className="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-10 items-center">
                    {/* Left: Text */}
                    <div className="flex flex-col gap-5 lg:gap-8">
                        {/* Heading: left -> right */}
                        <motion.div
                            variants={slideLeftToRightTitle}
                            initial="hidden"
                            whileInView="visible"
                            viewport={{ once: false, amount: 0.3 }}  
                        >
                            <Title text={`Plum Consulting, The Greatest Business Solution`} />
                        </motion.div>

                        {/* Description: left -> right */}
                        <motion.p
                            className="text-[#4A5565] mb-5"
                            variants={slideLeftToRightHeading}
                            initial="hidden"
                            whileInView="visible"
                            viewport={{ once: false, amount: 0.3 }}  
                        >
                            We provide customized strategies to help businesses expand. Our professionals value quantifiable impact, sustainable growth, and real results.
                        </motion.p>

                        {/* Stats (kept your layout), but counters restart via key when inView flips true */}
                        <motion.div
                            className=" grid grid-cols-2 md:gap-18 md:max-w-xl max-w-full"
                            variants={sectionVariants}
                            initial="hidden"
                            whileInView="visible"
                            viewport={{ once: false, amount: 0.3 }}  // replay on re-enter
                            custom={2}
                        >
                            <div>
                                <div className="text-3xl sm:text-3xl font-bold text-[#000]">
                                    <CountUp key={`projects-${countKey}`} to={500} duration={2.2} />
                                </div>
                                <div className=" text-[#4A5565]">Projects Completed</div>
                            </div>

                            <div>
                                <div className="text-3xl sm:text-3xl font-bold text-[#000]">
                                    <CountUp key={`team-${countKey}`} to={40} duration={2} />
                                </div>
                                <div className="text-[#4A5565]">Expert Team Members</div>
                            </div>
                        </motion.div>

                        <motion.div
                            className="mt-1"
                            variants={sectionVariants}
                            initial="hidden"
                            whileInView="visible"
                            viewport={{ once: false, amount: 0.3 }}  // replay on re-enter
                            custom={3}
                        >
                            <Button padding={"16px 30px"} text="Learn More" showCircle={true} />
                        </motion.div>
                    </div>

                    {/* Image: right -> left */}
                    <motion.div
                        variants={{
                            hidden: { opacity: 0, x: "50%" },
                            visible: { opacity: 1, x: 0, transition: { duration: 1, ease: "easeOut" } },
                        }}
                        initial="hidden"
                        whileInView="visible"
                        viewport={{ once: false, amount: 0.3 }}  // replay on re-enter
                        className="relative overflow-hidden"
                    >
                        <img
                            src={aboutUs}
                            alt="Team collaborating"
                            className="w-full h-[262px] sm:h-[420px] lg:h-[578px] object-cover rounded-[28px]"
                        />
                    </motion.div>
                </div>
            </div>
        </section>
    );
}
