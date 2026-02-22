
import React from "react";
import AwesomeSlider from 'react-awesome-slider';
import 'react-awesome-slider/dist/styles.css';

const HeroSectionSlider = ({ slides }) => {
    return (
        <AwesomeSlider
            className="my-slider w-full lg:h-[80vh] md:h-[350px] h-[250px] object-fill"
            bullets={true}
            autoplay={false}
            play={false}
        >
            {slides.map((slide, index) => (
                <div key={index} data-src={slide.url} />
            ))}
        </AwesomeSlider>
    );
};

export default HeroSectionSlider;
