import { useEffect } from 'react';
import { useDispatch, useSelector } from 'react-redux';
import { useNavigate, useLocation } from 'react-router-dom';
import { useLazyGetCurrentUserManuallyQuery } from '../../store/api/authApi';
import { setUser, logout, selectAuthToken, selectCurrentUser } from '../../store/slices/authSlice';
import { ROLE_DEFAULT_ROUTES, getUserRole } from '../../middleware/protectedRoute';

export default function AuthInitializer() {
  const dispatch = useDispatch();
  const navigate = useNavigate();
  const location = useLocation();
  const token = useSelector(selectAuthToken);
  const user = useSelector(selectCurrentUser);

  const shouldFetchUser = Boolean(token);
  const [forceRefetch, { data, error, isLoading }] = useLazyGetCurrentUserManuallyQuery(undefined, {
    skip: !shouldFetchUser,
  });

  useEffect(() => {
    if (shouldFetchUser) forceRefetch();
  }, [forceRefetch, shouldFetchUser]);

  useEffect(() => {
    if (shouldFetchUser && !isLoading) {
      if (data) {
        const userData = data?.data?.user || null;

        if (userData) {
          dispatch(setUser(userData));

          const role = getUserRole(userData);
          const defaultRoute = role ? ROLE_DEFAULT_ROUTES[role] : null;

          const isPublicRoute =
            !location.pathname.startsWith('/client') &&
            !location.pathname.startsWith('/professional') &&
            !location.pathname.startsWith('/admin');

          if (defaultRoute && isPublicRoute && location.pathname !== defaultRoute) {
            navigate(defaultRoute, { replace: true });
          }
        } else {
          dispatch(logout());
          navigate('/', { replace: true });
        }
      } else if (error) {
        console.error('Error fetching user:', error);
        dispatch(logout());
        navigate('/', { replace: true });
      }
    }
  }, [data, error, isLoading, shouldFetchUser, dispatch, navigate, location.pathname]);

  return null;
}
