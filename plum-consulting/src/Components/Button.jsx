import { motion } from "framer-motion";
import React from "react";

const Button = ({ text, color, padding, showCircle, onClick, textColor, className  = "", circleClass, disabled =  false}) => {
  return (
    <motion.button
      className={`flex items-center justify-center rounded-full text-sm leading-4 text-center duration-300 ease-linear font-medium shadow-md transition hover:opacity-80 cursor-pointer ${className}`}
      style={{
        backgroundColor: color || "#BB00C9", 
        padding: padding || "16px 24px",
        color: textColor || "white",
      }}
      onClick={onClick}
      initial={{ opacity: 0, scale: 0.95 }}
      whileInView={{ opacity: 1, scale: 1 }}
      viewport={{ once: false, amount: 0.5 }}
      transition={{ duration: 2.2, ease: "easeOut" }} 
      disabled={disabled}
    >
      {showCircle && (
        <span className={`w-3.5 h-3.5 bg-white rounded-full mr-2 ${circleClass}`}></span>
      )}
      {text}
    </motion.button>
  );
};

  export default Button;
