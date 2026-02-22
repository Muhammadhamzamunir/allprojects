import HeroSection from '../components/banter/hero';
import MissionSection from '../components/aboutUs/mission';
import AboutUsSection from '../components/aboutUs/aboutUs';
import BanterCards from '../components/banter/banterCards';
export default function BanterPage() {
  return (
    <div>
      <HeroSection />
      <BanterCards />
      <MissionSection />
      <AboutUsSection />
    </div>
  );
}
