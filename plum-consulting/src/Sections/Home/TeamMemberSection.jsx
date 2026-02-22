// TeamSection.jsx
import React from "react";
import MemberCard from "../../Components/memberCard";
import Badge from "../../Components/Badge";
import Title from "../../Components/Title";
import { members } from "../../Components/data/membersData";
import { motion } from "framer-motion";

const gridVariants = {
    hidden: { opacity: 1 }, 
    visible: {
        opacity: 1,
        transition: {
            staggerChildren: 0.5, 
        },
    },
};

const cardVariants = {
    hidden: { opacity: 0 },
    visible: { opacity: 1, transition: { duration: 0.5, ease: "easeOut" } },
};

const TeamMemeberSection = ({
    id = "team",
}) => {
    return (
        <section id={id} aria-labelledby={`${id}-title`} className="px-4 py-12 md:p-[40px] lg:py-20 lg:px-[70px]">
            <div className="text-center mb-12 flex flex-col gap-6">
                <div>
                    <Badge textPart1={'Our Creative'} textPart2={'Talent'} shadow={`-10px 10px 15px 3px rgba(0, 0, 0, 0.1)`} />
                </div>
                <Title text={`Our Special Team Members`} />
                <p className="text-[#4A5565] max-w-6xl mx-auto ">
                    Get to know the committed professionals at Plum Consulting Agency who make creative ideas a reality. Our team is dedicated to using customized strategies to propel your company's success.
                </p>
            </div>

            <motion.div className="mt-12 grid mx-auto gap-x-6 gap-y-12 md:grid-cols-3 lg:grid-cols-3" 
                variants={gridVariants}
                initial="hidden"
                whileInView="visible"
                viewport={{ once: false, amount: 0.35 }}>
                {members.map((m, i) => (
                    <motion.div key={m.name + i} variants={cardVariants}>
                        <MemberCard {...m} />
                    </motion.div>
                ))}
            </motion.div>

        </section>
    );
};

export default TeamMemeberSection;



