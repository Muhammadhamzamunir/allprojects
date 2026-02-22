// src/components/auth/Can.jsx
import React from 'react';
import { useSelector } from 'react-redux';
import { can } from '../../selectors/permissionSelectors';

export default function Can({ permission, action = 'view', fallback = null, children }) {
  // use the selector factory
  const allowed = useSelector(can(permission, action));

  if (allowed) return <>{children}</>;
  if (fallback) return typeof fallback === 'function' ? fallback() : fallback;
  return null;
}
