import { useSelector } from 'react-redux';
import { Outlet } from 'react-router-dom';
import { selectCurrentUser } from '../store/slices/authSlice';
import PersonaVerification from '../pages/personaVerification';
import Loader from '../modules/atoms/loader';

export default function KycGuard() {
  const user = useSelector(selectCurrentUser);

  if (!user) {
    return <Loader fullPage size={48} color="#004C4C" />;
  }

  if (!user.kycVerified) {
    return <PersonaVerification />;
  }

  return <Outlet />;
}
