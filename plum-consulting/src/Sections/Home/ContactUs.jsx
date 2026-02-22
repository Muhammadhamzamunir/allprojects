import { useState } from "react";
import { motion } from "framer-motion";
import Button from "../../Components/Button";
import useEmail from "../../Hooks/useEmail";
import Title from "../../Components/Title";

export const ContactUs = () => {
      const { sendEmail, loading } = useEmail();
      const [formData, setFormData] = useState({
        name: "",
        email: "",
        phone: "",
        city: "",
        message: "",
      });
    
      const [errors, setErrors] = useState({});
    
      const handleChange = (e) => {
        setFormData({ ...formData, [e.target.name]: e.target.value });
        setErrors({ ...errors, [e.target.name]: "" });
      };
    
      const validate = () => {
        let tempErrors = {};
        if (!formData.name.trim()) tempErrors.name = "Name is required";
        if (!formData.email.trim()) tempErrors.email = "Email is required";
        else if (!/\S+@\S+\.\S+/.test(formData.email)) tempErrors.email = "Invalid email";
        if (!formData.phone.trim()) tempErrors.phone = "Phone is required";
        else if (!/^[0-9\-()\s]+$/.test(formData.phone)) tempErrors.phone = "Invalid phone";
        if (!formData.message.trim()) tempErrors.message = "Message is required";
    
        setErrors(tempErrors);
        return Object.keys(tempErrors).length === 0;
      };
    
      const handleSubmit = async (e) => {
        e.preventDefault();
        if (validate()) {
          const success = await sendEmail(formData);
          if (success) {
            setFormData({ name: "", email: "", phone: "", city: "", message: "" });
          }
        }
      };
    
      const inputClasses = `
        p-3 rounded-full bg-transparent border border-white/70 
        text-white placeholder-white/70 
        focus:outline-none focus:ring-2 focus:ring-[#A500B3] transition focus:border-none duration-300 ease-in-out
      `;
    
      const textareaClasses = `
        p-3 rounded-3xl bg-transparent border border-white/70 
        text-white placeholder-white/70 
        focus:outline-none focus:ring-2 focus:ring-[#A500B3] focus:border-none resize-none transition duration-300 ease-in-out
      `;
  return (
    <section id="contact" className="py-12 px-5 md:px-[70px] bg-[#000] flex justify-center flex-col items-center backdrop-blur-3xl">
      <div className="text-center mb-12 flex flex-col gap-6">
              
                <Title text="Contact Us" className="text-white!" />

                <p className="text-white max-w-6xl mx-auto">
                    Reach out to Plum Consulting Agency for personalized support and solutions.
                </p>
            </div>
          <div className="lg:w-1/2 w-full mb-12 lg:mb-0">
          <motion.form

            initial={{ opacity: 0, y: 50 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: false, amount: 0.4 }}
            transition={{ duration: 0.8, delay: 0.3, ease: "easeOut" }}
            className="flex flex-col gap-4   md:p-6"
            onSubmit={handleSubmit}
          >
            <input
              name="name"
              value={formData.name}
              onChange={handleChange}
              type="text"
              placeholder="Name"
              className={inputClasses}
            />
            {errors.name && <span className="text-red-500 text-sm">{errors.name}</span>}

            <div className="flex flex-col md:flex-row gap-4">
              <div className="md:w-[49%] flex flex-col ">
                <input
                  name="email"
                  value={formData.email}
                  onChange={handleChange}
                  type="email"
                  placeholder="Email"
                  className={inputClasses}
                />
                {errors.email && <span className="text-red-500 text-sm">{errors.email}</span>}
              </div>
              <div className="md:w-[49%] flex flex-col ">
                <input
                  name="phone"
                  value={formData.phone}
                  onChange={handleChange}
                  type="tel"
                  placeholder="(789)-123-5678"
                  className={inputClasses}
                />
                {errors.phone && <span className="text-red-500 text-sm">{errors.phone}</span>}
              </div>
            </div>

            <input
              name="city"
              value={formData.city}
              onChange={handleChange}
              type="text"
              placeholder="City, State"
              className={inputClasses}
            />
            {errors.city && <span className="text-red-500 text-sm">{errors.city}</span>}

            <textarea
              name="message"
              value={formData.message}
              onChange={handleChange}
              rows="6"
              placeholder="Write your message here"
              className={textareaClasses}
            />
            {errors.message && <span className="text-red-500 text-sm">{errors.message}</span>}

            <Button
              text={loading ? "Sending..." : "Send"}
              className={`text-black! bg-[#ffffff]! px-[21px]! py-[12px]! ${loading ? "cursor-not-allowed! opacity-50!" : ""}`}
              disabled={loading}
              showCircle={false}
              onClick={handleSubmit}
            />
          </motion.form>
        </div>
        </section>
  );
}