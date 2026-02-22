// TeamSection.jsx
import React from "react";
import MemberCard from "../../Components/memberCard";
import Button from "../../Components/Button";
import { member2 } from "../../Components/data/membersData";
import { motion } from "framer-motion";

const imageVariants = {
    hidden: { opacity: 1, x: -40 },
    visible: { opacity: 1, x: 0, transition: { duration: 1, ease: "easeOut" } },
};

const buttonVariants = {
    hidden: { opacity: 1, x: 100 },
    visible: { opacity: 1, x: 0, transition: { duration: 1, ease: "easeOut" } },
};
const JoinTeamSection = ({
    id = "team",
}) => {
    return (
        <section id={id} aria-labelledby={`${id}-title`} className="px-4 py-12 md:p-[40px] lg:py-20 lg:px-[70px] flex justify-center items-center ">
            <div className="max-w-5xl w-full flex gap-10 items-center md:flex-row flex-col justify-center">
                <div className="w-full">
                    {member2.map((m, i) => (
                        <motion.div key={m.name + i} variants={imageVariants} className="overflow-hidden"
                            initial="hidden"
                            whileInView="visible"
                            viewport={{ once: false, amount: 0.3 }}>
                            <MemberCard key={m.name + i} {...m} />
                        </motion.div>
                    ))}

                </div>

                <motion.div className="w-full flex justify-center lg:justify-start overflow-hidden" 
                    variants={buttonVariants}
                    initial="hidden"
                    whileInView="visible"
                    viewport={{ once: false, amount: 0.3 }}>
                    <Button
                        text="Join Our Team"
                        showCircle={true}
                        padding="16px 40px"
                    />
                </motion.div>
            </div>

        </section>
    );
};

export default JoinTeamSection;
