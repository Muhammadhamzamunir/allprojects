import { motion } from "framer-motion";
import background from "../../assets/images/background.webp";
import Button from "../../Components/Button";
export default function Hero() {
  return (
    <section
      className="min-h-screen px-5 sm:px-10 bg-fixed xl:px-[74px] mx-auto flex  items-center justify-center text-white bg-cover bg-center bg-no-repeat "
      style={{
        backgroundImage: `url(${background})`,
        backgroundColor: 'rgba(0, 0, 0, 0.55)',
        backgroundBlendMode: 'multiply',
      }}
    >
      <div className="flex w-full items-center gap-8">
        <div className="w-full flex items-center flex-col text-center mt-12 lg:mt-0">
          <motion.h2
            initial={{ opacity: 0, y: -50 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: false, amount: 0.4 }}
            transition={{ duration: 0.8, ease: "easeOut" }}
            className="text-4xl md:text-6xl font-extrabold font-sans max-w-[900px]"
          >
            Boost Your Businesses With Our Support And Finest Deal
          </motion.h2>
          <div className="mt-6">
            <Button
              text="Talk To Expert"
              className="bg-[#ffffff]! text-black!"
              showCircle={false}
            />
          </div>
        </div>

      
      </div>
    </section>
  );
}
