import React from "react";
import { motion } from "framer-motion";
import Button from "../../Components/Button";
import { StepCard } from "../../Components/StepCard";
import Badge from "../../Components/Badge";
import { sectionVariants } from "./OfferSection";
import { steps } from "../../Components/data/taskStepsData";

export default function StepsSection() {
    return (
        <section className="">
            <div className=" grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-14 items-start px-4 py-12 sm:p-10 lg:px-[75px] lg:py-[75px]">
                <div className="flex flex-col gap-6 lg:gap-8">
                    <div className="max-w-sm">

                        <Badge textPart1={'Success'} textPart2={'in Action'} shadow={`-10px 10px 15px 3px rgba(0, 0, 0, 0.1)`} />
                    </div>

                    <motion.h2
                        // initial={{ opacity: 0, x: -40 }}
                        whileInView={{ opacity: 1, x: 0 }}
                        viewport={{ once: false, amount: 0.3 }}
                        transition={{ duration: 0.45, ease: "easeOut", delay: 0.05 }}
                        className="text-4xl sm:text-5xl font-extrabold tracking-tight text-gray-900"
                    >
                        3 Easy Step To Task System
                    </motion.h2>

                    <motion.div
                        className=""
                        variants={sectionVariants}
                        initial="hidden"
                        whileInView="visible"
                        viewport={{ once: false, amount: 0.3 }}
                    >
                        <Button
                            padding={"16px 30px"}
                            text="Contact Expert"
                            showCircle={true}
                        />
                    </motion.div>
                </div>
                <div className="flex flex-col gap-6">
                    {steps.map((s, i) => (
                        <StepCard
                            key={s.number}
                            number={s.number}
                            title={s.title}
                            description={s.description}
                            delay={0.05 * (i + 4)}
                        />
                    ))}
                </div>
            </div>
        </section>
    );
}