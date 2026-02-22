// src/store/selectors/permissionSelectors.js
import { createSelector } from '@reduxjs/toolkit';
import { selectPermissions, selectCurrentUser } from '../store/slices/authSlice';
const NO_NEED_TO_CHECK_PERMISSIONS = ['professional', 'admin', 'client'];

const hasBypassRole = user => {
  const role = user?.role?.toLowerCase?.();
  if (!role) return false;
  return NO_NEED_TO_CHECK_PERMISSIONS.includes(role);
};

// selector factories return a selector to be used with useSelector
export const canView = permName =>
  createSelector(selectCurrentUser, selectPermissions, (user, permissions) => {
    if (hasBypassRole(user)) return true;
    if (!permName) return false;
    if (!permissions) return false;
    if (permissions === 'ALL') return true;
    return Boolean(permissions?.[permName]?.view);
  });

export const canEdit = permName =>
  createSelector(selectCurrentUser, selectPermissions, (user, permissions) => {
    if (hasBypassRole(user)) return true;
    if (!permName) return false;
    if (!permissions) return false;
    if (permissions === 'ALL') return true;
    return Boolean(permissions?.[permName]?.edit);
  });

// convenience single selector to check either action
export const can = (permName, action = 'view') =>
  action === 'edit' ? canEdit(permName) : canView(permName);
