import React from "react";
import { motion } from "framer-motion";
import Title from "../../Components/Title";
import Button from "../../Components/Button";
import Badge from "../../Components/Badge";
import { plans } from "../../Components/data/plansData";

const cardVariants = {
    hidden: { opacity: 0, y: 40 },
    visible: { opacity: 1, y: 0, transition: { duration: 0.6, ease: "easeOut" } },
};

export default function PricingTable() {
    const handleClick = (planName) => {
        console.log(`Clicked: ${planName}`);
    };

    return (
        <section className="bg-[#F9FAFB] px-4 py-12 md:p-10 lg:py-20 lg:px-[75px] " id="pricing">
            <div className="text-center mb-12 flex flex-col gap-6">
                <div> <Badge textPart1={'Top'} textPart2={'Pricing Options'} shadow={`-10px 10px 15px 3px rgba(0, 0, 0, 0.1)`} /> </div>

                <Title text="Best Of Our Price Table" />

                <p className="text-[#4A5565] max-w-6xl mx-auto">
                    Plum Consulting Agency provides customized pricing schemes to meet your company's requirements. From corporate to personal solutions, pick the best plan for your objectives.
                </p>
            </div>

            <motion.div
                className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5"
                initial="hidden"
                whileInView="visible"
                viewport={{ once: false, amount: 0.1 }}
                variants={{
                    hidden: {},
                    visible: {
                        transition: {
                            staggerChildren: 0.6,
                        },
                    },
                }}
            >
                {plans.map((plan, index) => (
                    <motion.div key={index} variants={cardVariants} className="bg-white rounded-3xl shadow-md flex flex-col justify-between">
                        <div className={`p-4 rounded-t-3xl flex items-center justify-between text-white ${plan.best ? "bg-[#BB00C9]" : "bg-black"}`}>
                            <h3 className="text-lg leading-5 font-bold uppercase">{plan.name}</h3>
                            {plan.best && (
                                <span className="bg-white text-xs font-bold text-[#BB00C9] px-2 py-1 rounded-full">
                                    Most Popular
                                </span>
                            )}
                        </div>

                        <div className="p-6 border-b border-gray-300">
                            <p className="text-4xl font-bold text-gray-900">
                                <span className="text-base font-normal text-gray-400">$</span>
                                {plan.price}
                                <span className="text-base font-normal text-gray-400">/mth</span>
                            </p>
                        </div>

                        <ul className="p-6 space-y-4 text-sm text-gray-700">
                            {plan.features.map((feature, i) => (
                                <li key={i} className="flex items-center gap-2">
                                    <svg
                                        className="text-[#BB00C9] w-5 h-5"
                                        fill="none"
                                        stroke="currentColor"
                                        strokeWidth="2"
                                        viewBox="0 0 24 24"
                                    >
                                        <path d="M5 13l4 4L19 7" />
                                    </svg>
                                    {feature}
                                </li>
                            ))}
                        </ul>

                        <div className="w-full p-6">
                            <Button
                                onClick={() => handleClick(plan.name)}
                                text="Sign Up For Free"
                                showCircle={true}
                                circleClass={`${plan.best ? "bg-white!" : "bg-[#BB00C9]!"}`}
                                className={`w-full px-[16px] py-[30px] ${plan.best ? "bg-[#BB00C9]!" : "bg-white! border-1! border-[#BB00C9]! text-[#BB00C9]!"} `}
                            />
                        </div>
                    </motion.div>
                ))}
            </motion.div>
        </section>
    );
}
