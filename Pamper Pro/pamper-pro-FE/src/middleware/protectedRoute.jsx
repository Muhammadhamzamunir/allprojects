import { Navigate, Outlet, useLocation } from 'react-router-dom';
import { useSelector } from 'react-redux';
import { selectCurrentUser, selectAuthToken, selectPermissions } from '../store/slices/authSlice';
import Loader from '../modules/atoms/loader';
import { getFallbackRoute } from '../utils/getFallbackRoute';

export const ROLE_DEFAULT_ROUTES = {
  client: '/client',
  professional: '/professional',
  admin: '/admin',
  staff: '/admin',
};

export const getUserRole = user => {
  if (!user) return null;
  if (typeof user === 'string') return user;
  return user.role || (Array.isArray(user.roles) ? user.roles[0] : null) || null;
};

const resolveDefaultRoute = (role, fallback) => {
  if (role && ROLE_DEFAULT_ROUTES[role]) {
    return ROLE_DEFAULT_ROUTES[role];
  }
  return fallback || null;
};

export default function ProtectedRoute({ allowedRoles = null, fallback = null }) {
  const token = useSelector(selectAuthToken);
  const user = useSelector(selectCurrentUser);
  const permissions = useSelector(selectPermissions);
  const location = useLocation();

  const isPublicRoute = allowedRoles == null;
  const hasRoleRestriction = Array.isArray(allowedRoles) && allowedRoles.length > 0;

  // If token exists but user is not loaded yet, assume it's loading
  const isLoadingUser = Boolean(token && !user);
  const isAuthenticated = Boolean(token && user);

  // For public routes, allow access while loading
  if (isPublicRoute) {
    if (isLoadingUser) {
      return <Outlet />;
    }

    // Allow clients to access public pages even when authenticated
    // Only redirect non-client authenticated users to their default route
    if (isAuthenticated) {
      const role = getUserRole(user);
      // Don't redirect clients - they can access public pages
      if (role !== 'client') {
        const target = resolveDefaultRoute(role, fallback);
        if (target && target !== location.pathname) {
          return <Navigate to={target} replace />;
        }
      }
    }
    return <Outlet />;
  }

  // For protected routes, wait for user to load if token exists
  if (isLoadingUser) {
    return <Loader fullPage size={48} color="#004C4C" />;
  }

  if (!isAuthenticated) {
    return <Navigate to={'/login'} replace state={{ from: location }} />;
  }

  if (hasRoleRestriction) {
    const role = getUserRole(user);
    if (!role || !allowedRoles.includes(role)) {
      // If user doesn't have access, redirect to their fallback route instead of "/"
      const fallbackRoute = fallback || getFallbackRoute(user, permissions) || '/login';
      return <Navigate to={fallbackRoute} replace />;
    }
  }

  return <Outlet />;
}
