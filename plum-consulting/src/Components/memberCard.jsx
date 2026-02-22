// memberCard.jsx
import React, { useState } from "react";
import { FacebookIcon } from "./svgIcons/FacebookIcon";
import { LinkedInIcon } from "./svgIcons/linkedInIcon";
import { motion } from "framer-motion";

const infoVariants = {
  hidden: { opacity: 0, y: 20 },
  visible: { opacity: 1, y: 0, transition: { duration: 1.5, ease: "easeOut" } },
};
const MemberCard = ({
  name,
  role,
  photo,
  fb,
  li,
  className = "",
  radius = 24,
  alt,
}) => {
  const [open, setOpen] = useState(false);


  return (
    <>
      <div className={`w-full ${className}`}>
        {/* Image frame with hover overlay */}
        <div
          className="group relative overflow-hidden cursor-pointer md:cursor-default"
          style={{ borderRadius: radius }}
          onClick={() => setOpen((v) => !v)} // NEW: tap to toggle on small screens
        >
          {/* Image */}
          <img
            src={photo}
            alt={alt || `${name} headshot`}
            className="block w-full h-auto object-cover aspect-[1/1]"
            loading="lazy"
          />

          <div
            className={`
              pointer-events-none
              absolute inset-x-0 bottom-0 h-0
              bg-black/60
              transition-all duration-400 ease-out
              ${open ? "h-full" : ""}           
              md:group-hover:h-full             
            `}
            style={{
              borderBottomLeftRadius: radius,
              borderBottomRightRadius: radius,
            }}
          />

          <div
            className={`
              absolute inset-0 z-10
              flex flex-col items-center justify-center text-center
              opacity-0 translate-y-6
              transition-all duration-400 ease-out
              ${open ? "opacity-100 translate-y-0" : ""}         
              md:group-hover:opacity-100 md:group-hover:translate-y-0
              px-4
            `}
          >
            <h3 className="text-white text-xl font-bold tracking-tight drop-shadow-sm">
              {name}
            </h3>
            <p className="text-white text-[10px]">{role}</p>

            <div
              className="mt-5 flex items-center gap-3"
              onClick={(e) => e.stopPropagation()} // NEW: don’t toggle when clicking icons
            >
              {fb && (
                <a
                  href={fb}
                  target="_blank"
                  rel="noreferrer"
                  className="
                    group/icon inline-flex h-6 w-6 items-center justify-center rounded-full
                    bg-[#a1a1a1] text-white overflow-hidden
                     transition-colors duration-200
                    hover:bg-[#3b5998]
                  "
                  aria-label="Facebook"
                >
                  <span className="block h-6 w-6 overflow-hidden">
                    <span className="flex flex-col h-12 w-6 motion-safe:group-hover/icon:animate-[scrollDrop_500ms_ease-out_forwards]">
                      <span className="h-6 w-6 grid place-items-center">
                        <FacebookIcon className="h-3.5 w-3.5" />
                      </span>
                      <span className="h-6 w-6 grid place-items-center">
                        <FacebookIcon className="h-3.5 w-3.5" />
                      </span>
                    </span>
                  </span>
                </a>
              )}
              {li && (
                <a
                  href={li}
                  target="_blank"
                  rel="noreferrer"
                  className="
                    group/icon inline-flex h-6 w-6 items-center justify-center rounded-full
                    bg-[#a1a1a1] text-white overflow-hidden
                    transition-colors duration-200
                    hover:bg-[#3b5998]
                  "
                  aria-label="LinkedIn"
                >
                  <span className="block h-6 w-6 overflow-hidden">
                    <span className="flex flex-col h-12 w-6 motion-safe:group-hover/icon:animate-[scrollDrop_500ms_ease-out_forwards]">
                      <span className="h-6 w-6 grid place-items-center">
                        <LinkedInIcon className="h-3.5 w-3.5" />
                      </span>
                      <span className="h-6 w-6 grid place-items-center">
                        <LinkedInIcon className="h-3.5 w-3.5" />
                      </span>
                    </span>
                  </span>
                </a>
              )}
            </div>
          </div>
        </div>

        {/* Name/role below image */}
        <motion.div className="mt-4 text-center"
          variants={infoVariants}
          initial="hidden"
          whileInView="visible"
          viewport={{ once: false, amount: 1 }}>
          <div className="text-xl font-bold text-slate-900">{name}</div>
          <div className="text-[13px] text-[#4A5565]">{role}</div>
        </motion.div>
      </div>

      {/* keyframes for the icon-only scroll effect */}
      <style>{`
        @keyframes scrollDrop {
          0%   { transform: translateY(0); }
          60%  { transform: translateY(100%); }
          60.1%{ transform: translateY(-100%); }
          100% { transform: translateY(0); }
        }
      `}</style>
    </>
  );
};

export default MemberCard;
