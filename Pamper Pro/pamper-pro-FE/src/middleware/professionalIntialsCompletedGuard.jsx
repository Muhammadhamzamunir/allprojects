import { useSelector, useDispatch } from 'react-redux';
import { selectCurrentUser } from '../store/slices/authSlice';
import Loader from '../modules/atoms/loader';
import { Outlet, useLocation } from 'react-router-dom';
import { useGetProfessionalDetailsQuery } from '../store/api/professional/professionalApi';
import { setProfessionalProfile } from '../store/slices/professionalProfileSlice';
import ProfileCompletion from '../pages/professional/initials/initialChecks';
import { useEffect, useMemo } from 'react';

export default function ProfessionalIntialsCompletedGuard() {
  const dispatch = useDispatch();
  const user = useSelector(selectCurrentUser);
  const location = useLocation();
  const isUserExistsAndProfessional = useMemo(() => {
    return user && user.role.toLowerCase() === 'professional';
  }, [user, user.role]);
  // If user is not a professional, directly render Outlet
  if (!isUserExistsAndProfessional) {
    return <Outlet />;
  }

  // Only make API call if user is a professional
  const { data: professionalIntials, isLoading } = useGetProfessionalDetailsQuery(
    { userId: user._id },
    { skip: !user?._id || !isUserExistsAndProfessional }
  );

  // Update Redux store when data is fetched
  useEffect(() => {
    if (professionalIntials?.data) {
      dispatch(setProfessionalProfile(professionalIntials.data));
    }
  }, [professionalIntials, dispatch]);

  if (isLoading) {
    return (
      <div className="flex items-center justify-center h-screen absolute top-0 left-0 w-full">
        <Loader size={48} color="#004C4C" />
      </div>
    );
  }

  const profileData = professionalIntials?.data || {};
  const profileComplete = profileData.profileComplete || false;
  const isProfileCompletionRoute = location.pathname.includes('/profile-completion/');

  if (!profileComplete && !isProfileCompletionRoute) {
    return <ProfileCompletion />;
  }

  return <Outlet />;
}
