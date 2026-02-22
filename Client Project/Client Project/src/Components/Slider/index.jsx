
import React from "react";
import AwesomeSlider from 'react-awesome-slider';
import withAutoplay from 'react-awesome-slider/dist/autoplay';
import 'react-awesome-slider/dist/styles.css';

const AutoplaySlider = withAutoplay(AwesomeSlider);

const HeroSectionSlider = ({ slides }) => {
    return (
        <AutoplaySlider
            className="my-slider w-full lg:h-[85vh] md:h-[350px] h-[220px] object-fill mt-3 lg:mt-0"
            bullets={true}
            buttons={false}
            play={true}
            interval={2000}
        >
            {slides.map((slide, index) => (
                <div key={index} data-src={slide.url} className="h-[100%]" />
            ))}
        </AutoplaySlider>
    );
};

export default HeroSectionSlider;

