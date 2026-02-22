import React, { useState, useEffect } from 'react';
import axios from 'axios';
import { CheckCircle, XCircle, Loader, X, Plus, Search, Filter, Download } from 'lucide-react';

import { toast } from 'react-toastify';
function AdminUserPage() {
  const [users, setUsers] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);
  const [showDeleteModal, setShowDeleteModal] = useState(false);
  const [userToDelete, setUserToDelete] = useState(null);
  const [showUserModal, setShowUserModal] = useState(false);
  const [currentUser, setCurrentUser] = useState({
    username: '',
    email: '',
    password: '',
    role: 'Staff'
  });
  const [isEditing, setIsEditing] = useState(false);
  const [searchTerm, setSearchTerm] = useState('');
  const [roleFilter, setRoleFilter] = useState('');
  const [formError, setFormError] = useState('');
  const [pendingUsers, setPendingUsers] = useState([]);
  const [loadingPending, setLoadingPending] = useState(false);


  useEffect(() => {
    fetchUsers();
  }, []);

  const fetchUsers = () => {
    setLoading(true);
    axios.get('http://localhost:5000/users')
      .then(response => {
        setUsers(response.data);
        setLoading(false);
      })
      .catch(error => {
        console.error('There was an error fetching the users!', error);
        setError('Failed to load users. Please try again.');
        setLoading(false);
      });
  };

  const confirmDelete = (user) => {
    setUserToDelete(user);
    setShowDeleteModal(true);
  };

  const handleDelete = () => {
    if (!userToDelete) return;

    axios.delete(`http://localhost:5000/users/${userToDelete._id}`)
      .then(response => {
        setUsers(users.filter(user => user._id !== userToDelete._id));
        setShowDeleteModal(false);
        setUserToDelete(null);
      })
      .catch(error => {
        console.error('There was an error deleting the user!', error);
        setError('Failed to delete user. Please try again.');
        setShowDeleteModal(false);
      });
  };

  const openAddUserModal = () => {
    setCurrentUser({
      username: '',
      email: '',
      password: '',
      role: 'Staff'
    });
    setIsEditing(false);
    setShowUserModal(true);
    setFormError('');
  };

  const openEditUserModal = (user) => {
    setCurrentUser({
      _id: user._id,
      username: user.username,
      email: user.email,
      role: user.role,
      password: '' // Leave password empty when editing
    });
    setIsEditing(true);
    setShowUserModal(true);
    setFormError('');
  };

  const handleInputChange = (e) => {
    const { name, value } = e.target;
    setCurrentUser({
      ...currentUser,
      [name]: value
    });
  };

  // const handleSubmitUser = (e) => {
  //   e.preventDefault();

  //   // Simple validation
  //   if (!currentUser.username || !currentUser.email || (!isEditing && !currentUser.password)) {
  //     setFormError('Please fill in all required fields');
  //     return;
  //   }

  //   // Email validation
  //   const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  //   if (!emailRegex.test(currentUser.email)) {
  //     setFormError('Please enter a valid email address');
  //     return;
  //   }

  //   if (isEditing) {
  //     // Update existing user
  //     const updateData = {
  //       username: currentUser.username,
  //       email: currentUser.email,
  //       role: currentUser.role
  //     };

  //     // Only include password if it's been changed
  //     if (currentUser.password) {
  //       updateData.password = currentUser.password;
  //     }

  //     axios.put(`http://localhost:5000/users/${currentUser._id}`, updateData)
  //       .then(response => {
  //         setUsers(users.map(user =>
  //           user._id === currentUser._id ? response.data : user
  //         ));
  //         setShowUserModal(false);
  //       })
  //       .catch(error => {
  //         console.error('There was an error updating the user!', error);
  //         setFormError(error.response?.data?.message || 'Failed to update user. Please try again.');
  //       });
  //   } else {
  //     // Create new user
  //     axios.post('http://localhost:5000/auth/register', currentUser)
  //       .then(response => {
  //         setUsers([...users, response.data]);
  //         setShowUserModal(false);
  //       })
  //       .catch(error => {
  //         console.error('There was an error creating the user!', error);
  //         setFormError(error.response?.data?.message || 'Failed to create user. Please try again.');
  //       });
  //   }
  // };
  const handleSubmitUser = (e) => {
  e.preventDefault();

  // Simple validation
  if (!currentUser.username || !currentUser.email || (!isEditing && !currentUser.password)) {
    setFormError('Please fill in all required fields');
    return;
  }

  // Email validation
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailRegex.test(currentUser.email)) {
    setFormError('Please enter a valid email address');
    return;
  }

  // Prepare data to send
  const userData = {
    username: currentUser.username,
    email: currentUser.email,
    role: currentUser.role,
    isApproved: currentUser.isApproved || false,
    isRejected: currentUser.isRejected || false,
  };

  if (currentUser.password) {
    userData.password = currentUser.password; // Include password if changed or new
  }

  if (isEditing) {
    // Update existing user
    axios.put(`http://localhost:5000/users/${currentUser._id}`, userData)
      .then(response => {
        setUsers(users.map(user =>
          user._id === currentUser._id ? response.data : user
        ));
        setShowUserModal(false);
        alert(`User ${userData.isApproved ? 'approved' : userData.isRejected ? 'rejected' : 'updated'} successfully`);
      })
      .catch(error => {
        console.error('There was an error updating the user!', error);
        setFormError(error.response?.data?.message || 'Failed to update user. Please try again.');
      });
  } else {
    // Create new user
    axios.post('http://localhost:5000/auth/register', userData)
      .then(response => {
        setUsers([...users, response.data]);
        setShowUserModal(false);
        alert('User created successfully (Pending approval)');
      })
      .catch(error => {
        console.error('There was an error creating the user!', error);
        setFormError(error.response?.data?.message || 'Failed to create user. Please try again.');
      });
  }
};


  //  Fetch Pending Requests
  const fetchPendingRequests = () => {
    setLoadingPending(true);
    axios.get('http://localhost:5000/auth/pending-users')
      .then(response => {
        setPendingUsers(response.data);
        setLoadingPending(false);
      })
      .catch(error => {
        console.error('Error fetching pending requests:', error);
        setLoadingPending(false);
      });
  };

  //  Approve pending user
  const handleApproveUser = (userId) => {
    axios.put(`http://localhost:5000/auth/approve/${userId}`)
      .then(() => {
        setPendingUsers(pendingUsers.filter(u => u._id !== userId));
        fetchUsers();
      })
      .catch(error => {
        console.error('Error approving user:', error);
        alert('Failed to approve user. Please try again.');
      });
  };
  const handleRejectUser = (userId) => {
    axios.put(`http://localhost:5000/auth/reject/${userId}`)
      .then((response) => {
        toast.info(response.data.message || 'User rejected successfully');
        setPendingUsers(pendingUsers.filter(u => u._id !== userId));
      })
      .catch(error => {
        console.error('Error rejecting user:', error);
        toast.error('Failed to reject user. Please try again.');
      });
  };

  // Function to filter users based on search and role filter
  const filteredUsers = users.filter(user => {
    const matchesSearch = searchTerm === '' ||
      user.username.toLowerCase().includes(searchTerm.toLowerCase()) ||
      user.email.toLowerCase().includes(searchTerm.toLowerCase());

    const matchesRole = roleFilter === '' || user.role === roleFilter;

    return matchesSearch && matchesRole;
  });

  // Function to render role badge with appropriate color
  const getRoleBadge = (role) => {
    const roleColors = {
      Admin: 'bg-red-100 text-red-800 border-red-300',
      Manager: 'bg-blue-100 text-blue-800 border-blue-300',
      Staff: 'bg-green-100 text-green-800 border-green-300'
    };

    return (
      <span className={`px-3 py-1 rounded-full text-xs font-medium border ${roleColors[role] || 'bg-gray-100 text-gray-800 border-gray-300'}`}>
        {role}
      </span>
    );
  };

  // CSV Export Function
  const exportToCSV = () => {
    // Define which fields to include in the CSV
    const fields = ['username', 'email', 'role', '_id'];

    // Create CSV header row
    const csvHeader = fields.join(',') + '\n';

    // Create CSV rows from user data
    const csvRows = filteredUsers.map(user => {
      return fields.map(field => {
        // Wrap values in quotes to handle commas in the data
        const value = user[field] ? user[field].toString() : '';
        return `"${value}"`;
      }).join(',');
    }).join('\n');

    // Combine header and rows
    const csvString = csvHeader + csvRows;

    // Create a blob and download link
    const blob = new Blob([csvString], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');

    // Set up download attributes
    const date = new Date().toISOString().split('T')[0]; // YYYY-MM-DD format
    link.setAttribute('href', url);
    link.setAttribute('download', `user-data-${date}.csv`);
    link.style.visibility = 'hidden';

    // Append to document, trigger download, and clean up
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
  };

  return (
    <div className="w-full">
      {/*  Pending Requests Section */}
      <div className="bg-white rounded-lg shadow mb-8 p-6">
        <div className="flex justify-between items-center mb-4">
          <h2 className="text-xl font-semibold text-gray-800 flex items-center">
            <i className="fa-solid fa-user-clock mr-2 text-blue-600"></i> Pending Requests
          </h2>
          <button
            onClick={fetchPendingRequests}
            className="text-sm bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-md"
          >
            Refresh
          </button>
        </div>

        {loadingPending ? (
          <div className="flex items-center justify-center py-4 text-gray-500">
            <Loader className="h-5 w-5 animate-spin mr-2" /> Loading pending requests...
          </div>
        ) : pendingUsers.length === 0 ? (
          <p className="text-gray-500 text-sm">No pending requests found.</p>
        ) : (
          <table className="min-w-full divide-y divide-gray-200">
            <thead className="bg-gray-50">
              <tr>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Username</th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Requested Role</th>
                <th className="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
              </tr>
            </thead>
            <tbody className="bg-white divide-y divide-gray-200">
              {pendingUsers.map(user => (
                <tr key={user._id}>
                  <td className="px-6 py-4 text-sm text-gray-800">{user.username}</td>
                  <td className="px-6 py-4 text-sm text-gray-600">{user.email}</td>
                  <td className="px-6 py-4">{getRoleBadge(user.role || 'Staff')}</td>
                  <td className="px-6 py-4 text-right space-x-3 flex justify-end">
                    <button
                      onClick={() => handleApproveUser(user._id)}
                      className="text-green-600 hover:text-green-800 font-medium flex items-center"
                    >
                      <CheckCircle className="h-4 w-4 mr-1" /> Approve
                    </button>

                    <button
                      onClick={() => handleRejectUser(user._id)}
                      className="text-red-600 hover:text-red-800 font-medium flex items-center"
                    >
                      <XCircle className="h-4 w-4 mr-1" /> Reject
                    </button>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        )}
      </div>
      <div className="flex justify-between items-center mb-6">
        <h1 className="text-2xl font-bold text-gray-800">User Management</h1>
        <div className="flex space-x-2">
          <button
            onClick={exportToCSV}
            className="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center"
          >
            <Download size={18} className="mr-1" />
            Export CSV
          </button>
          <button
            onClick={openAddUserModal}
            className="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center"
          >
            <Plus size={18} className="mr-1" />
            Add User
          </button>
        </div>
      </div>

      {/* User Stats Summary */}
      <div className="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div className="bg-blue-600 text-white rounded-lg shadow p-4 flex items-center">
          <div className="rounded-full bg-blue-800 p-3 mr-4">
            <i className="fa-solid fa-users text-xl"></i>
          </div>
          <div>
            <h3 className="text-sm opacity-80">Total Users</h3>
            <p className="text-2xl font-bold">{users.length}</p>
          </div>
        </div>

        <div className="bg-green-500 text-white rounded-lg shadow p-4 flex items-center">
          <div className="rounded-full bg-green-700 p-3 mr-4">
            <i className="fa-solid fa-user-shield text-xl"></i>
          </div>
          <div>
            <h3 className="text-sm opacity-80">Admin Users</h3>
            <p className="text-2xl font-bold">{users.filter(user => user.role === 'Admin').length}</p>
          </div>
        </div>

        <div className="bg-orange-500 text-white rounded-lg shadow p-4 flex items-center">
          <div className="rounded-full bg-orange-700 p-3 mr-4">
            <i className="fa-solid fa-user-tie text-xl"></i>
          </div>
          <div>
            <h3 className="text-sm opacity-80">Manager Users</h3>
            <p className="text-2xl font-bold">{users.filter(user => user.role === 'Manager').length}</p>
          </div>
        </div>
        <div className="bg-purple-500 text-white rounded-lg shadow p-4 flex items-center">
          <div className="rounded-full bg-purple-700 p-3 mr-4">
            <i className="fa-solid fa-user-tie text-xl"></i>
          </div>
          <div>
            <h3 className="text-sm opacity-80">Staff Users</h3>
            <p className="text-2xl font-bold">{users.filter(user => user.role === 'Staff').length}</p>
          </div>
        </div>
      </div>

      {/* Search and Filter Section */}
      <div className="bg-white p-4 rounded-lg shadow-sm mb-6">
        <div className="flex flex-col md:flex-row md:items-center md:justify-between">
          <div className="relative mb-4 md:mb-0 md:w-64">
            <input
              type="text"
              placeholder="Search users..."
              value={searchTerm}
              onChange={(e) => setSearchTerm(e.target.value)}
              className="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent"
            />
            <Search className="absolute left-3 top-3 text-gray-400 h-4 w-4" />
          </div>

          <div className="flex items-center space-x-4">
            <select
              className="border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600"
              value={roleFilter}
              onChange={(e) => setRoleFilter(e.target.value)}
            >
              <option value="">All Roles</option>
              <option value="Admin">Admin</option>
              <option value="Manager">Manager</option>
              <option value="Staff">Staff</option>
            </select>

            <button
              className="text-blue-600 hover:text-blue-800"
              onClick={() => {
                setSearchTerm('');
                setRoleFilter('');
              }}
            >
              <Filter className="h-4 w-4 inline mr-1" /> Reset
            </button>
          </div>
        </div>
      </div>

      {/* Users Table */}
      {loading ? (
        <div className="flex flex-col items-center justify-center py-12">
          <Loader className="h-8 w-8 text-blue-600 animate-spin" />
          <p className="mt-4 text-gray-500">Loading users...</p>
        </div>
      ) : error ? (
        <div className="bg-red-100 text-red-800 p-4 rounded-lg">
          <p>{error}</p>
          <button
            onClick={fetchUsers}
            className="mt-2 text-blue-600 hover:text-blue-800"
          >
            Try again
          </button>
        </div>
      ) : (
        <div className="bg-white rounded-lg shadow overflow-hidden">
          <table className="min-w-full divide-y divide-gray-200">
            <thead className="bg-gray-50">
              <tr>
                <th scope="col" className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Avatar
                </th>
                <th scope="col" className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Username
                </th>
                <th scope="col" className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Email
                </th>
                <th scope="col" className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Role
                </th>
                <th scope="col" className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Status
                </th>
                <th scope="col" className="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Actions
                </th>
              </tr>
            </thead>
            <tbody className="bg-white divide-y divide-gray-200">
              {filteredUsers.length > 0 ? (
                filteredUsers.map(user => (
                  <tr key={user._id} className="hover:bg-gray-50">
                    <td className="px-6 py-4 whitespace-nowrap">
                      <div className="flex items-center">
                        <div className="flex-shrink-0 h-10 w-10">
                          <div className="h-10 w-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-medium">
                            {user.username?.charAt(0) || ''}
                          </div>
                        </div>
                      </div>
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                      {user.username}
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                      {user.email}
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap">
                      {getRoleBadge(user.role)}
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap">
                      {user.isApproved ? (
                        <span className="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                          Approved
                        </span>
                      ) : (
                        <span className="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                          Pending
                        </span>
                      )}
                    </td>
                    <td className="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                      <button
                        onClick={() => openEditUserModal(user)}
                        className="text-blue-600 hover:text-blue-900 mr-3"
                      >
                        <i className="fa-solid fa-pen-to-square mr-1"></i>
                        Edit
                      </button>
                      <button
                        onClick={() => confirmDelete(user)}
                        className="text-red-600 hover:text-red-900"
                      >
                        <i className="fa-solid fa-trash mr-1"></i>
                        Delete
                      </button>
                    </td>
                  </tr>
                ))
              ) : (
                <tr>
                  <td colSpan="6" className="px-6 py-4 text-center text-sm text-gray-500">
                    No users found.
                  </td>
                </tr>
              )}
            </tbody>
          </table>

          {/* Pagination */}
          <div className="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
            <div className="flex-1 flex justify-between sm:hidden">
              <button className="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                Previous
              </button>
              <button className="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                Next
              </button>
            </div>
            <div className="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
              <div>
                <p className="text-sm text-gray-700">
                  Showing <span className="font-medium">1</span> to <span className="font-medium">{filteredUsers.length}</span> of{" "}
                  <span className="font-medium">{filteredUsers.length}</span> results
                </p>
              </div>
              <div>
                <nav className="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                  <button className="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                    <span className="sr-only">Previous</span>
                    <i className="fa-solid fa-chevron-left text-xs"></i>
                  </button>
                  <button className="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                    1
                  </button>
                  <button className="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                    <span className="sr-only">Next</span>
                    <i className="fa-solid fa-chevron-right text-xs"></i>
                  </button>
                </nav>
              </div>
            </div>
          </div>
        </div>
      )}

      {/* Delete Confirmation Modal */}
      {showDeleteModal && (
        <div className="fixed inset-0 bg-black/50 bg-opacity-50 flex items-center justify-center z-50">
          <div className="bg-white rounded-lg p-6 w-full max-w-md">
            <h3 className="text-lg font-bold mb-4 text-gray-900">Confirm Delete</h3>
            <p className="mb-6 text-gray-600">
              Are you sure you want to delete user <span className="font-medium">{userToDelete?.username}</span>? This action cannot be undone.
            </p>
            <div className="flex justify-end space-x-3">
              <button
                onClick={() => setShowDeleteModal(false)}
                className="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50"
              >
                Cancel
              </button>
              <button
                onClick={handleDelete}
                className="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700"
              >
                Delete
              </button>
            </div>
          </div>
        </div>
      )}

      {/* Add/Edit User Modal */}
      {/* Add/Edit User Modal */}
{showUserModal && (
  <div className="fixed inset-0 bg-black/50 bg-opacity-50 flex items-center justify-center z-50">
    <div className="bg-white rounded-lg p-6 w-full max-w-md">
      <div className="flex justify-between items-center mb-4">
        <h3 className="text-lg font-bold text-gray-900">
          {isEditing ? 'Edit User' : 'Add New User'}
        </h3>
        <button
          onClick={() => setShowUserModal(false)}
          className="text-gray-500 hover:text-gray-700"
        >
          <X size={20} />
        </button>
      </div>

      {formError && (
        <div className="mb-4 p-3 bg-red-100 text-red-700 rounded-lg">
          {formError}
        </div>
      )}

      <form onSubmit={handleSubmitUser}>
        <div className="mb-4">
          <label className="block text-gray-700 text-sm font-bold mb-2" htmlFor="username">
            Username*
          </label>
          <input
            type="text"
            id="username"
            name="username"
            value={currentUser.username}
            onChange={handleInputChange}
            className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600"
            required
          />
        </div>

        <div className="mb-4">
          <label className="block text-gray-700 text-sm font-bold mb-2" htmlFor="email">
            Email*
          </label>
          <input
            type="email"
            id="email"
            name="email"
            value={currentUser.email}
            onChange={handleInputChange}
            className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600"
            required
          />
        </div>

        <div className="mb-4">
          <label className="block text-gray-700 text-sm font-bold mb-2" htmlFor="password">
            Password{isEditing ? ' (Leave blank to keep current)' : '*'}
          </label>
          <input
            type="password"
            id="password"
            name="password"
            value={currentUser.password}
            onChange={handleInputChange}
            className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600"
            required={!isEditing}
          />
        </div>

        <div className="mb-4">
          <label className="block text-gray-700 text-sm font-bold mb-2" htmlFor="role">
            Role
          </label>
          <select
            id="role"
            name="role"
            value={currentUser.role}
            onChange={handleInputChange}
            className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600"
          >
            <option value="Admin">Admin</option>
            <option value="Manager">Manager</option>
            <option value="Staff">Staff</option>
          </select>
        </div>

        {/* Approval Status Selector */}
        {isEditing && (
          <div className="mb-6">
            <label className="block text-gray-700 text-sm font-bold mb-2" htmlFor="isApproved">
              Status
            </label>
            <select
              id="isApproved"
              name="isApproved"
              value={currentUser.isApproved ? 'Approved' : currentUser.isRejected ? 'Rejected' : 'Pending'}
              onChange={(e) => {
                const value = e.target.value;
                setCurrentUser({
                  ...currentUser,
                  isApproved: value === 'Approved',
                  isRejected: value === 'Rejected'
                });
              }}
              className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600"
            >
              <option value="Pending">Pending</option>
              <option value="Approved">Approved</option>
              <option value="Rejected">Rejected</option>
            </select>
          </div>
        )}

        <div className="flex justify-end space-x-3">
          <button
            type="button"
            onClick={() => setShowUserModal(false)}
            className="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50"
          >
            Cancel
          </button>
          <button
            type="submit"
            className="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
          >
            {isEditing ? 'Update User' : 'Add User'}
          </button>
        </div>
      </form>
    </div>
  </div>
)}

    </div>
  );
}

export default AdminUserPage;
