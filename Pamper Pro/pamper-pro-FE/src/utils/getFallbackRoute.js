import { ROLE_DEFAULT_ROUTES, getUserRole } from '../middleware/protectedRoute';
import { adminNavItems } from '../data/navigation/adminNav';

/**
 * Check if user has permission to access a route
 * @param {object|string} permissions - User permissions object or "ALL"
 * @param {string} permissionName - Permission name to check
 * @returns {boolean} - Whether user has access
 */
const hasPermission = (permissions, permissionName) => {
  if (!permissionName) return true; // No permission required
  if (permissions === 'ALL') return true;
  if (!permissions || typeof permissions !== 'object') return false;
  const perm = permissions[permissionName];
  return Boolean(perm?.view || perm?.edit);
};

/**
 * Get the first accessible route for a user based on their role and permissions
 * @param {object} user - Current user object
 * @param {object|string} permissions - User permissions object or "ALL"
 * @returns {string} - First accessible route
 */
export const getFallbackRoute = (user, permissions) => {
  if (!user) return '/login';

  const role = getUserRole(user);

  // If user has a role, try their default route first
  if (role && ROLE_DEFAULT_ROUTES[role]) {
    const defaultRoute = ROLE_DEFAULT_ROUTES[role];

    // For admin/staff, check if they have access to any admin routes
    if (role === 'admin' || role === 'staff') {
      // If permissions is "ALL", they have access to everything
      if (permissions === 'ALL') {
        return defaultRoute;
      }

      // Check if they have access to the home/dashboard route
      if (hasPermission(permissions, 'home')) {
        return defaultRoute;
      }

      // Find first accessible route from admin navigation
      if (permissions && typeof permissions === 'object') {
        for (const navItem of adminNavItems) {
          if (hasPermission(permissions, navItem.permission)) {
            return navItem.link;
          }
        }
      }

      // If no specific permissions found, still allow access to admin dashboard
      // The dashboard will handle permission checks internally
      return defaultRoute;
    }

    // For client and professional, return their default route
    return defaultRoute;
  }

  // If no role or no default route, redirect to login
  return '/login';
};

/**
 * Get fallback route from Redux state
 * @param {object} state - Redux state
 * @returns {string} - Fallback route
 */
export const getFallbackRouteFromState = state => {
  const user = state?.auth?.user;
  const permissions = state?.auth?.permissions;
  return getFallbackRoute(user, permissions);
};
