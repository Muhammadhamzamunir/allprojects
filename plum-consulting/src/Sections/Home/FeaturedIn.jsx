import React from "react";
import { motion } from "framer-motion";
import { logos } from "../../Components/data/logosData";

export default function FeaturedIn() {

  const cardVariants = {
    hidden: { opacity: 0, y: 40 },
    visible: { opacity: 1, y: 0, transition: { duration: 0.6, ease: "easeOut" } },
  };

  return (
    <section className="px-4 py-12 md:p-10 lg:py-20 lg:px-[75px] flex flex-col gap-4 items-center">
      <h2 className="text-sm font-[500] text-[#6A7282] mb-6">FEATURED IN</h2>

      <motion.div
        className="flex justify-center items-center flex-col md:flex-row border border-dashed rounded-3xl p-8 mx-auto w-full"
        initial="hidden"
        whileInView="visible"
        viewport={{ once: false, amount: 0.3 }}
        variants={{
          hidden: {},
          visible: {
            transition: {
              staggerChildren: 0.2,
            },
          },
        }}
      >
        {logos.map((logo, index) => (
          <motion.div
            key={index}
            className="lg:min-w-40 md:min-w-24 flex justify-center items-center"
            variants={cardVariants}
          >
            <img
              src={logo.url || logo.src}
              alt={logo.alt}
              className="h-8 w-auto object-contain mx-auto grayscale hover:grayscale-0 transition duration-300"
              onError={(e) => {
                if (logo.src) {
                  e.target.src = logo.src;
                }
              }}
            />
          </motion.div>
        ))}
      </motion.div>
    </section>
  );
}
