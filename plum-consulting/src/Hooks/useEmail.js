import { useState } from "react";
import emailjs from "@emailjs/browser";
import toast from "react-hot-toast";
import { time } from "framer-motion";
export default function useEmail() {
  const [loading, setLoading] = useState(false);

  const sendEmail = async (formData) => {
    setLoading(true);
    

    try {
      const result = await emailjs.send(
        import.meta.env.VITE_EMAILJS_SERVICE_ID,   
        import.meta.env.VITE_EMAILJS_TEMPLATE_ID, 
        {
          name: formData.name,
          email: formData.email,
          phone: formData.phone,
          city: formData.city,
          message: formData.message,
          time: new Date().toLocaleTimeString(),
        },
        import.meta.env.VITE_EMAILJS_PUBLIC_KEY
      );

      toast.success("Message sent successfully!");
      return true;
    } catch (error) {
      console.log(error);
      
      toast.error("Failed to send message. Try again!");
      return false;
    } finally {
      setLoading(false);
    }
  };

  return { sendEmail, loading };
}
