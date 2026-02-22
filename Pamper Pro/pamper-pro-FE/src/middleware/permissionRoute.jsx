import { Navigate } from 'react-router-dom';
import { useSelector } from 'react-redux';
import { canView } from '../selectors/permissionSelectors';
import { selectCurrentUser, selectPermissions } from '../store/slices/authSlice';
import { getFallbackRoute } from '../utils/getFallbackRoute';

export default function PermissionRoute({
  permission,
  action = 'view',
  fallback = null,
  children,
}) {
  const allowed = useSelector(canView(permission, action));
  const user = useSelector(selectCurrentUser);
  const permissions = useSelector(selectPermissions);

  if (allowed) {
    return <>{children}</>;
  }

  const fallbackRoute = fallback || getFallbackRoute(user, permissions) || '/login';
  return <Navigate to={fallbackRoute} replace />;
}
