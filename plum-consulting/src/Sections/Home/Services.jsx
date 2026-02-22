import { motion } from "framer-motion";
import { Code, GraduationCap, Globe, Megaphone } from "lucide-react";
import Title from "../../Components/Title";
import { avatars } from "../../Components/data/services";
import { services } from "../../Components/data/services";

export default function Services() {

  const IconComponent = ({ iconName }) => {
    const iconMap = {
      Code: <Code className="w-7 h-7 text-gray-500" />,
      Megaphone: <Megaphone className="w-7 h-7 text-white" />,
      Globe: <Globe className="w-7 h-7 text-gray-500" />,
    };

    const Icon = iconMap[iconName] || <Code className="w-6 h-6 text-gray-500" />;
    return <div >{Icon}</div>;
  };

  const cardVariants = {
    hidden: { opacity: 0, y: 40 },
    visible: { opacity: 1, y: 0, transition: { duration: 0.6, ease: "easeOut" } },
  };
  const badgeVariants = {
    hidden: { opacity: 0, y: -40 },
    visible: { opacity: 1, y: 0, transition: { duration: 0.6, ease: "easeOut" } },
    exit: { opacity: 0, y: -40, transition: { duration: 0.4, ease: "easeIn" } },
  };
  return (
    <section id="services" className="py-20 px-5 bg-white text-center relative">
      <motion.div
        variants={badgeVariants}
        initial="hidden"
        whileInView="visible"
        viewport={{ amount: 0.5 }}
        className="inline-flex items-center justify-center bg-white   rounded-full shadow-xl py-3 px-6 mb-8  mx-auto"
      >
        <div className="flex items-center gap-3 md:flex-row flex-col">
          <div className="flex -space-x-2 ">
            {avatars.map((avatar) => (
              <img
                key={avatar.id}
                src={avatar.src}
                alt={avatar.alt}
                className="md:w-10 md:h-10 size-8 rounded-full border-2 border-white object-cover"
              />
            ))}
          </div>
          <p className="text-[16px] font-medium text-[[#D33AE0]] whitespace-nowrap">
            <span className="font-semibold  bg-clip-text  text-[#D33AE0]">
              2,000+
            </span>{" "}
            Global Clients Worldwide
          </p>
        </div>
      </motion.div>

      <div>
        <Title text={`Professional Services, Designed for You`} className="text-center mb-20" />
      </div>

      <motion.div
        initial="hidden"
        whileInView="visible"
        viewport={{ once: false, amount: 0.1 }}
        variants={{
          hidden: {},
          visible: {
            transition: {
              staggerChildren: 0.2,
            },
          },
        }}
        className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 max-w-6xl mx-auto">
        {services.map((service, index) => (
          <motion.div
            key={index}
            variants={cardVariants}
            className={`bg-white p-8 min-h-64 rounded-2xl shadow-xl hover:shadow-3xl gap-y-8  flex flex-col
              ${service.isPurple ? "bg-[#D33AE0]" : ""} 
              ${index === 2 ? "md:col-span-2 md:justify-self-center lg:col-span-1 lg:justify-self-auto" : ""}
            `}
            style={service.isPurple ? { backgroundColor: "#BB00C9" } : {}}
          >
            <div className={`rounded-2xl w-[56px] h-[56px] flex items-center justify-center ${service.isPurple ? "bg-[#D33AE0]" : "bg-[#F3F4F6]"}`}>
              <IconComponent iconName={service.iconName} />
            </div>
            <div>
              <h2 className={`text-2xl text-left leading-7 font-extrabold ${service.isPurple ? "text-white" : "text-black"}`}>
                {service.title}
              </h2>
            </div>
          </motion.div>
        ))}
      </motion.div>

    </section>
  );
}

