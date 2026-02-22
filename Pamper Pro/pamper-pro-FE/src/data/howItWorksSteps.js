// Client Steps Data (Dark Variant)
import ArrowRight from '../components/svgIcons/arrowRight';
import NavigationCompassDiscover from '../components/svgIcons/navigationCompassDiscover';
import MaterialSymbolBook from '../components/svgIcons/materialSymbolBook';
import SecurePaymentLarge from '../components/svgIcons/securePaymentLarge';
import RateReview from '../components/svgIcons/rateReview';

export const clientSteps = [
  {
    stepNumber: '01',
    description: 'Sign up and create your profile.',
    icon: ArrowRight,
  },
  {
    stepNumber: '02',
    description: 'Discover professionals through search and filters.',
    icon: NavigationCompassDiscover,
  },
  {
    stepNumber: '03',
    description: 'Book services with transparent pricing.',
    icon: MaterialSymbolBook,
  },
  {
    stepNumber: '04',
    description: 'Pay securely and track your bookings in your dashboard.',
    icon: SecurePaymentLarge,
  },
  {
    stepNumber: '05',
    description: 'Review your experience to help others.',
    icon: RateReview,
  },
];

// Professional Steps Data (Light Variant)
import PersonDocument from '../components/svgIcons/personDocument';
import Portfolio from '../components/svgIcons/portfolio';
import Clock from '../components/svgIcons/clock';
import ReputationStar from '../components/svgIcons/reputationStar';

export const professionalSteps = [
  {
    stepNumber: '01',
    description: 'Sign up as a professional and complete KYC verification.',
    icon: PersonDocument,
  },
  {
    stepNumber: '02',
    description: 'Create a profile with portfolio, services, & availability calendar.',
    icon: Portfolio,
  },
  {
    stepNumber: '03',
    description: 'Accept, manage, or reschedule bookings easily.',
    icon: Clock,
  },
  {
    stepNumber: '04',
    description: 'Receive secure payments directly to your account.',
    icon: SecurePaymentLarge,
  },
  {
    stepNumber: '05',
    description: 'Build your reputation with reviews and repeat clients.',
    icon: ReputationStar,
  },
];
