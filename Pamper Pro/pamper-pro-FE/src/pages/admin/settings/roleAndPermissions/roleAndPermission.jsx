import React, { useState } from 'react';
import OwnerDetailCard from '../../../../components/admin/setting/roleAndPermission/ownerDetailCard';
import OtherStaffCard from '../../../../components/admin/setting/roleAndPermission/otherStaffCard';
import AddAdminModal from '../../../../components/admin/setting/roleAndPermission/addAdminModal';
import AddStaffForm from '../../../../components/admin/setting/roleAndPermission/addStaffForm';
import {
  useGetAllAdminsQuery,
  useGetAllStaffQuery,
  useAddAdminMutation,
  useAddStaffMutation,
} from '../../../../store/api/admin/settingApi';
export default function UserRoleAndPermissions() {
  const [showAddAdminModal, setShowAddAdminModal] = useState(false);
  const [showAddStaffForm, setShowAddStaffForm] = useState(false);
  const [editingAdmin, setEditingAdmin] = useState(null);
  const [editingStaff, setEditingStaff] = useState(null);

  const { data: admins, isLoading: isLoadingAdmins } = useGetAllAdminsQuery();
  const { data: staff, isLoading: isLoadingStaff } = useGetAllStaffQuery();
  const [addAdmin, { isLoading: isLoadingAddAdmin }] = useAddAdminMutation();
  const [addStaff, { isLoading: isLoadingAddStaff }] = useAddStaffMutation();

  const handleAddAdmin = adminData => {
    addAdmin(adminData)
      .unwrap()
      .then(res => {
        if (res.data) {
          setShowAddAdminModal(false);
          setEditingAdmin(null);
        }
      });
  };

  const handleAddStaff = staffData => {
    addStaff(staffData)
      .unwrap()
      .then(res => {
        if (res.data) {
          setShowAddStaffForm(false);
          setEditingStaff(null);
        }
      });
  };

  if (showAddStaffForm) {
    return (
      <AddStaffForm
        isLoading={isLoadingAddStaff}
        onCancel={() => {
          setShowAddStaffForm(false);
          setEditingStaff(null);
        }}
        onSave={handleAddStaff}
        initialData={editingStaff}
      />
    );
  }

  return (
    <div className="">
      <div className="bg-[#E6EDED] rounded-2xl p-6 lg:max-w-2xl overflow-visible">
        <div className="space-y-6">
          <OwnerDetailCard
            isLoading={isLoadingAdmins}
            admins={admins ? admins.data : []}
            onAddAdmin={() => setShowAddAdminModal(true)}
            onEditAdmin={admin => {
              setEditingAdmin(admin);
              setShowAddAdminModal(true);
            }}
          />
        </div>
      </div>
      <div className="bg-[#E6EDED] rounded-2xl mt-6 p-6 lg:max-w-2xl overflow-visible">
        <div className="space-y-6">
          <OtherStaffCard
            isLoading={isLoadingStaff}
            staff={staff ? staff.data : []}
            onAddStaff={() => setShowAddStaffForm(true)}
            onEditPermissions={staffMember => {
              setEditingStaff(staffMember);
              setShowAddStaffForm(true);
            }}
          />
        </div>
      </div>
      <AddAdminModal
        open={showAddAdminModal}
        onClose={() => {
          setShowAddAdminModal(false);
          setEditingAdmin(null);
        }}
        onAdd={handleAddAdmin}
        isLoading={isLoadingAddAdmin}
        initialData={editingAdmin}
      />
    </div>
  );
}
