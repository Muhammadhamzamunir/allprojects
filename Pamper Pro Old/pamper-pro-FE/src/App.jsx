import './App.css';
import { BrowserRouter as Router, Routes, Route } from 'react-router-dom';
import Layout from './layout/layout';
import Landing from './pages/landing';
import Login from './pages/login';
import HowItWorks from './pages/howItWorks';
import AboutUs from './pages/aboutUs';
import Banter from './pages/banter';
import SignUp from './pages/signUp';
import ForgotPassword from './pages/forgotPassword';
import ForgotPasswordOtp from './pages/forgotPasswordOtp';
import ResetPassword from './pages/resetPassword';
import ResetSuccess from './pages/resetSuccess';
import PrivacyPolicy from './pages/privacyPolicy';
import Faqs from './pages/faqs';
import RegisterationVerification from './pages/registerationVerification';
import UploadFront from './pages/uploadFront';
import UploadBack from './pages/uploadBack';
import WaitingApproval from './pages/waitingApproval';
import VerifyOtp from './pages/verifyOtp';
import NotFound from './pages/status/notFound';
import Maintenance from './pages/status/maintenance';
import ServerDown from './pages/status/serverDown';
function App() {
  return (
    <Router>
      <Routes>
        <Route path="maintenance" element={<Maintenance />} />
        <Route path="server-down" element={<ServerDown />} />
        <Route path="*" element={<NotFound />} />

        <Route path="/" element={<Layout />}>
          <Route index element={<Landing />} />
          <Route path="login" element={<Login />} />
          <Route path="how-it-works" element={<HowItWorks />} />
          <Route path="about-us" element={<AboutUs />} />
          <Route path="pamperpro-banter" element={<Banter />} />
          <Route path="signup" element={<SignUp />} />
          <Route path="forgot-password" element={<ForgotPassword />} />
          <Route path="forgot-password/verify" element={<ForgotPasswordOtp />} />
          <Route path="forgot-password/reset" element={<ResetPassword />} />
          <Route path="forgot-password/success" element={<ResetSuccess />} />
          <Route path="privacy-policy" element={<PrivacyPolicy />} />
          <Route path="faqs" element={<Faqs />} />
          <Route path="registeration-verification" element={<RegisterationVerification />} />
          <Route path="upload-front" element={<UploadFront />} />
          <Route path="upload-back" element={<UploadBack />} />
          <Route path="waiting-approval" element={<WaitingApproval />} />
          <Route path="verify-otp" element={<VerifyOtp />} />
        </Route>
      </Routes>
    </Router>
  );
}

export default App;
