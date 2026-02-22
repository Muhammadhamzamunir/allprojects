import Hero from "../Sections/Home/Home"
import Services from "../Sections/Home/Services"
import HandShake from "../Sections/Home/HandShake";
import AboutUs from "../Sections/Home/AboutUs";
import OfferSection from "../Sections/Home/OfferSection";
import StepsSection from "../Sections/Home/StepSection";
import Plans from "../Sections/Home/Plans";
import TeamMemeberSection from "../Sections/Home/TeamMemberSection";
import Testimonial from "../Sections/Home/Testimonial";
import FeaturedIn from "../Sections/Home/FeaturedIn";
import JoinTeamSection from "../Sections/Home/JoinTeamSection";
import { ContactUs } from "../Sections/Home/ContactUs";
export default  function Home() {
    return (
        <>
        <Hero />
        <Services />
        <AboutUs />
        <StepsSection />
        <OfferSection />
        {/* <Plans /> */}
        <HandShake />
        {/* <TeamMemeberSection/> */}
        {/* <JoinTeamSection /> */}
        <Testimonial />
        <ContactUs />
        <FeaturedIn/>
        </>
    );
}


