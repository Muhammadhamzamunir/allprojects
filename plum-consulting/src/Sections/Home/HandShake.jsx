import React from "react";
import background from "../../assets/images/handshake.webp";
import Badge from "../../Components/Badge";
import Button from "../../Components/Button";
import { motion } from "framer-motion";
export default function HandShake() {
    return (
        <section
            id="home"
            className="h-screen px-5 sm:px-10 md:px-[74px] bg-fixed mx-auto flex flex-col md:flex-row items-center justify-center text-white bg-cover bg-center bg-no-repeat"
            style={{
                backgroundImage: `url(${background})`,
                backgroundColor: 'rgba(0, 0, 0, 0.35)',
                backgroundBlendMode: 'multiply',
            }}
        >
            <div className="flex flex-col items-center justify-center gap-y-4">
                <Badge textPart1="We're for Brands" textPart2="Ready to" color1="#BB00C9" color2="#000000" />
                <h2 className="text-4xl md:text-7xl text-center font-extrabold text-white">Capitalize Website</h2>
                <a href="#contact">
                    <Button
                        text="Contct Expert"
                        showCircle={true}
                    />
                </a>
            </div>

        </section>
    );
}