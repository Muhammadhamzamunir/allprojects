// src/utils/normalizePermissions.js
export default function normalizePermissions(user) {
  if (user.role !== 'staff') {
    return 'ALL';
  }
  if (!user) return {};

  // If the server explicitly grants all access:
  if (user.hasAllAccess === true) {
    return 'ALL';
  }

  const normalized = {};
  (user.permissions || []).forEach(p => {
    // p expected shape: { name: "booking", isEdit: true }
    normalized[p.name] = {
      view: true, // presence in array means view access
      edit: !!p.isEdit,
    };
  });

  return normalized;
}
