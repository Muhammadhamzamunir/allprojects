import React, { useState, useEffect } from 'react';
import { Clock, CheckCircle, XCircle, Coffee, Calendar, BarChart3, User, Users, Filter, Download } from 'lucide-react';
import axios from 'axios';
import { Loader } from 'lucide-react';
const AttendancePage = () => {
    const [todayStatus, setTodayStatus] = useState(null);
    const [attendanceRecords, setAttendanceRecords] = useState([]);
    const [stats, setStats] = useState({});
    const [loading, setLoading] = useState(true);
    const [userRole, setUserRole] = useState('');
    const [attendanceSummary, setAttendanceSummary] = useState([]);
    const [users, setUsers] = useState([]);
    const [selectedUser, setSelectedUser] = useState('');
    const [showSummary, setShowSummary] = useState(false);
    const [filters, setFilters] = useState({
        month: new Date().getMonth() + 1,
        year: new Date().getFullYear(),
        role: '',
        userId: ''
    });

    useEffect(() => {
        const initializeData = async () => {
            await fetchTodayStatus();
            await fetchAttendanceRecords();
            await fetchStats();
            const role = localStorage.getItem('role');
            setUserRole(role);
            
            
            if (role === 'Manager' || role === 'Admin') {
                await fetchUsers();
                await fetchAttendanceSummary();
            }
        };
        
        initializeData();
        
    }, []);
 
    useEffect(() => {
        if (userRole === 'Manager' || userRole === 'Admin') {
            fetchStats();
            fetchAttendanceRecords();
            fetchAttendanceSummary();
        } else {
            fetchStats();
            fetchAttendanceRecords();
        }
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [filters, selectedUser, userRole]);

    const fetchTodayStatus = async () => {
        try {
            const token = localStorage.getItem('token');
            const response = await axios.get('http://localhost:5000/attendance/today', {
                headers: { Authorization: `Bearer ${token}` }
            });
            setTodayStatus(response.data);
        } catch (error) {
            console.error('Error fetching today status:', error);
        }
    };

    const fetchAttendanceRecords = async () => {
        try {
            const token = localStorage.getItem('token');
            const params = new URLSearchParams();
            
            const userId = selectedUser || filters.userId;
            if (userId) params.append('userId', userId);
            if (filters.role) params.append('role', filters.role);
            if (filters.month) params.append('month', filters.month);
            if (filters.year) params.append('year', filters.year);
            
            const response = await axios.get(`http://localhost:5000/attendance?${params}`, {
                headers: { Authorization: `Bearer ${token}` }
            });
            setAttendanceRecords(response.data);
        } catch (error) {
            console.error('Error fetching attendance records:', error);
        } finally {
            setLoading(false);
        }
    };

    const fetchStats = async () => {
        try {
            const token = localStorage.getItem('token');
            const params = new URLSearchParams();
            const userId = selectedUser || filters.userId;
            if (userId) params.append('userId', userId);
            if (filters.role) params.append('role', filters.role);
            if (filters.month) params.append('month', filters.month);
            if (filters.year) params.append('year', filters.year);
            
            const response = await axios.get(`http://localhost:5000/attendance/stats?${params}`, {
                headers: { Authorization: `Bearer ${token}` }
            });
            setStats(response.data);
        } catch (error) {
            console.error('Error fetching stats:', error);
        }
    };

    const fetchUsers = async (roleFilter = '') => {
        try {
            const token = localStorage.getItem('token');
            const params = new URLSearchParams();
            if (roleFilter) params.append('role', roleFilter);
            
            const response = await axios.get(`http://localhost:5000/attendance/users?${params}`, {
                headers: { Authorization: `Bearer ${token}` }
            });
            setUsers(response.data);
        } catch (error) {
            console.error('Error fetching users:', error);
        }
    };

    const fetchAttendanceSummary = async () => {
        try {
            const token = localStorage.getItem('token');
            const params = new URLSearchParams();
            if (filters.role) params.append('role', filters.role);
            if (filters.month) params.append('month', filters.month);
            if (filters.year) params.append('year', filters.year);
            
            const response = await axios.get(`http://localhost:5000/attendance/summary?${params}`, {
                headers: { Authorization: `Bearer ${token}` }
            });
            setAttendanceSummary(response.data);
        } catch (error) {
            console.error('Error fetching attendance summary:', error);
        }
    };

    const handleCheckIn = async () => {
        try {
            const token = localStorage.getItem('token');
            await axios.post('http://localhost:5000/attendance/checkin', {}, {
                headers: { Authorization: `Bearer ${token}` }
            });
            fetchTodayStatus();
            fetchAttendanceRecords();
        } catch (error) {
            alert(error.response?.data?.message || 'Error checking in');
        }
    };

    const handleCheckOut = async () => {
        try {
            const token = localStorage.getItem('token');
            await axios.post('http://localhost:5000/attendance/checkout', {}, {
                headers: { Authorization: `Bearer ${token}` }
            });
            fetchTodayStatus();
            fetchAttendanceRecords();
        } catch (error) {
            alert(error.response?.data?.message || 'Error checking out');
        }
    };

    const handleBreakStart = async () => {
        try {
            const token = localStorage.getItem('token');
            await axios.post('http://localhost:5000/attendance/break/start', {}, {
                headers: { Authorization: `Bearer ${token}` }
            });
            fetchTodayStatus();
        } catch (error) {
            alert(error.response?.data?.message || 'Error starting break');
        }
    };

    const handleBreakEnd = async () => {
        try {
            const token = localStorage.getItem('token');
            await axios.post('http://localhost:5000/attendance/break/end', {}, {
                headers: { Authorization: `Bearer ${token}` }
            });
            fetchTodayStatus();
        } catch (error) {
            alert(error.response?.data?.message || 'Error ending break');
        }
    };

    const formatTime = (dateString) => {
        if (!dateString) return 'N/A';
        return new Date(dateString).toLocaleTimeString();
    };

    const formatDate = (dateString) => {
        return new Date(dateString).toLocaleDateString();
    };

    const getStatusColor = (status) => {
        const colors = {
            'Present': 'bg-green-100 text-green-800',
            'Absent': 'bg-red-100 text-red-800',
            'Late': 'bg-yellow-100 text-yellow-800',
            'Half Day': 'bg-orange-100 text-orange-800',
            'Leave': 'bg-gray-100 text-gray-800'
        };
        return colors[status] || 'bg-gray-100 text-gray-800';
    };

    if (loading) {
        return (
           <div className="flex flex-col items-center justify-center py-12">
            <Loader className="h-8 w-8 text-blue-600 animate-spin" />
            <p className="mt-4 text-gray-500">Loading attendance...</p>
          </div>
        );
    }

    return (
        <div className="p-6">
            <h1 className="text-2xl font-bold text-gray-900 mb-6">Attendance & Time Tracking</h1>

          
            {(userRole === 'Staff' || userRole === 'Manager') && (
                <div className="bg-white rounded-lg shadow p-6 mb-6">
                    <h2 className="text-lg font-semibold mb-4 flex items-center gap-2">
                        <Calendar className="h-5 w-5" />
                        Today's Status
                    </h2>
                
                {todayStatus && todayStatus.checkIn ? (
                    <div className="space-y-4">
                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 items-center gap-4">
                            <div className="bg-green-50 p-4 rounded-lg">
                                <div className="flex items-center gap-2 mb-2">
                                    <CheckCircle className="h-5 w-5 text-green-600" />
                                    <span className="font-medium text-green-800">Check In</span>
                                </div>
                                <p className="text-green-600 font-mono">{formatTime(todayStatus.checkIn)}</p>
                            </div>
                            
                            <div className="bg-blue-50 p-4 rounded-lg">
                                <div className="flex items-center gap-2 mb-2">
                                    <Clock className="h-5 w-5 text-blue-600" />
                                    <span className="font-medium text-blue-800">Check Out</span>
                                </div>
                                <p className="text-blue-600 font-mono">
                                    {todayStatus.checkOut ? formatTime(todayStatus.checkOut) : 'Not checked out'}
                                </p>
                            </div>
                            
                            <div className="bg-purple-50 p-4 rounded-lg">
                                <div className="flex items-center gap-2 mb-2">
                                    <Coffee className="h-5 w-5 text-purple-600" />
                                    <span className="font-medium text-purple-800">Break Status</span>
                                </div>
                                <p className="text-purple-600 font-mono">
                                    {todayStatus.breakStart ? 
                                        (todayStatus.breakEnd ? 'Break Ended' : 'On Break') : 
                                        'No Break'
                                    }
                                </p>
                            </div>
                        </div>

                        <div className="flex gap-2 flex-wrap">
                            {!todayStatus.checkOut && (
                                <button
                                    onClick={handleCheckOut}
                                    className="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg flex items-center gap-2"
                                >
                                    <XCircle className="h-4 w-4" />
                                    Check Out
                                </button>
                            )}
                            
                            {todayStatus.checkIn && !todayStatus.checkOut && (
                                <>
                                    {!todayStatus.breakStart ? (
                                        <button
                                            onClick={handleBreakStart}
                                            className="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg flex items-center gap-2"
                                        >
                                            <Coffee className="h-4 w-4" />
                                            Start Break
                                        </button>
                                    ) : !todayStatus.breakEnd ? (
                                        <button
                                            onClick={handleBreakEnd}
                                            className="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center gap-2"
                                        >
                                            <Coffee className="h-4 w-4" />
                                            End Break
                                        </button>
                                    ) : null}
                                </>
                            )}
                        </div>
                    </div>
                ) : (
                    <div className="text-center py-8">
                        <Clock className="h-12 w-12 text-gray-400 mx-auto mb-4" />
                        <p className="text-gray-600 mb-4">You haven't checked in today</p>
                        <button
                            onClick={handleCheckIn}
                            className="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg flex items-center gap-2 mx-auto"
                        >
                            <CheckCircle className="h-5 w-5" />
                            Check In
                        </button>
                    </div>
                )}
                </div>
            )}

            
            {(userRole === 'Manager' || userRole === 'Admin') && (
                <div className="bg-white rounded-lg shadow p-6 mb-6">
                    <div className="flex justify-between items-center flex-wrap   mb-4">
                        <h2 className="text-lg font-semibold flex items-center gap-2">
                            <Users className="h-5 w-5" />
                            Attendance Management
                        </h2>
                        <div className="flex justify-end flex-1 gap-2">
                            <button
                                onClick={() => {
                                    const resetFilters = {
                                        month: new Date().getMonth() + 1,
                                        year: new Date().getFullYear(),
                                        role: '',
                                        userId: ''
                                    };
                                    setFilters(resetFilters);
                                    setSelectedUser('');
                                    fetchUsers(''); 
                                }}
                                className="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center gap-2"
                            >
                                <Filter className="h-4 w-4" />
                                Clear Filters
                            </button>
                            <button
                                onClick={() => setShowSummary(!showSummary)}
                                className="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2"
                            >
                                <BarChart3 className="h-4 w-4" />
                                {showSummary ? 'Hide Summary' : 'Show Summary'}
                            </button>
                        </div>
                    </div>
                    
                    <div className="grid grid-cols-1  md:grid-cols-2 lg:grid-cols-4 gap-4">
                        {userRole === 'Admin' && (
                            <div>
                                <label className="block text-sm font-medium text-gray-700 mb-1">
                                    Filter by Role
                                </label>
                                <select
                                    value={filters.role}
                                    onChange={(e) => {
                                        const selectedRole = e.target.value;
                                        setFilters({...filters, role: selectedRole, userId: ''});
                                        setSelectedUser(''); 
                                        fetchUsers(selectedRole); 
                                    }}
                                    className="w-full border border-gray-300 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                >
                                    <option value="">All Roles</option>
                                    <option value="Manager">Managers Only</option>
                                    <option value="Staff">Staff Only</option>
                                </select>
                            </div>
                        )}
                        
                        <div>
                            <label className="block text-sm font-medium text-gray-700 mb-1">
                                Filter by User
                            </label>
                            <select
                                value={selectedUser}
                                onChange={(e) => {
                                    const userId = e.target.value;
                                    setSelectedUser(userId);
                                    setFilters({...filters, userId: userId});
                                }}
                                className="w-full border border-gray-300 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            >
                                <option value="">All Users</option>
                                {users.map(user => (
                                    <option key={user._id} value={user._id}>
                                        {user.username} ({user.role})
                                    </option>
                                ))}
                            </select>
                        </div>
                        
                        <div>
                            <label className="block text-sm font-medium text-gray-700 mb-1">
                                Month
                            </label>
                            <select
                                value={filters.month}
                                onChange={(e) => {
                                    setFilters({...filters, month: e.target.value});
                                }}
                                className="w-full border border-gray-300 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            >
                                {Array.from({length: 12}, (_, i) => (
                                    <option key={i+1} value={i+1}>
                                        {new Date(0, i).toLocaleString('default', { month: 'long' })}
                                    </option>
                                ))}
                            </select>
                        </div>
                        
                        <div>
                            <label className="block text-sm font-medium text-gray-700 mb-1">
                                Year
                            </label>
                            <select
                                value={filters.year}
                                onChange={(e) => {
                                    setFilters({...filters, year: e.target.value});
                                }}
                                className="w-full border border-gray-300 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            >
                                {Array.from({length: 5}, (_, i) => {
                                    const year = new Date().getFullYear() - 2 + i;
                                    return <option key={year} value={year}>{year}</option>;
                                })}
                            </select>
                        </div>
                    </div>
                </div>
            )}

           
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div className="bg-white rounded-lg shadow p-4">
                    <div className="flex items-center gap-2 mb-2">
                        <Calendar className="h-5 w-5 text-blue-600" />
                        <span className="text-sm font-medium text-gray-600">
                            {userRole === 'Staff' ? 'My Total Days' : 
                             userRole === 'Manager' ? 'Staff Total Days' : 
                             'All Users Total Days'}
                        </span>
                    </div>
                    <p className="text-2xl font-bold text-gray-900">{stats.totalDays || 0}</p>
                </div>
                
                <div className="bg-white rounded-lg shadow p-4">
                    <div className="flex items-center gap-2 mb-2">
                        <Clock className="h-5 w-5 text-green-600" />
                        <span className="text-sm font-medium text-gray-600">
                            {userRole === 'Staff' ? 'My Total Hours' : 
                             userRole === 'Manager' ? 'Staff Total Hours' : 
                             'All Users Total Hours'}
                        </span>
                    </div>
                    <p className="text-2xl font-bold text-gray-900">{stats.totalHours || 0}</p>
                </div>
                
                <div className="bg-white rounded-lg shadow p-4">
                    <div className="flex items-center gap-2 mb-2">
                        <BarChart3 className="h-5 w-5 text-purple-600" />
                        <span className="text-sm font-medium text-gray-600">
                            {userRole === 'Staff' ? 'My Avg Hours/Day' : 
                             userRole === 'Manager' ? 'Staff Avg Hours/Day' : 
                             'All Users Avg Hours/Day'}
                        </span>
                    </div>
                    <p className="text-2xl font-bold text-gray-900">{stats.averageHours?.toFixed(1) || 0}</p>
                </div>
                
                <div className="bg-white rounded-lg shadow p-4">
                    <div className="flex items-center gap-2 mb-2">
                        <CheckCircle className="h-5 w-5 text-orange-600" />
                        <span className="text-sm font-medium text-gray-600">
                            {userRole === 'Staff' ? 'My Present Days' : 
                             userRole === 'Manager' ? 'Staff Present Days' : 
                             'All Users Present Days'}
                        </span>
                    </div>
                    <p className="text-2xl font-bold text-gray-900">{stats.presentDays || 0}</p>
                </div>
            </div>

    
            {showSummary && (userRole === 'Manager' || userRole === 'Admin') && (
                <div className="bg-white rounded-lg shadow mb-6">
                    <div className="p-6 border-b border-gray-200">
                        <h2 className="text-lg font-semibold flex items-center gap-2">
                            <BarChart3 className="h-5 w-5" />
                            Attendance Summary
                        </h2>
                    </div>
                    
                    <div className="overflow-x-auto">
                        <table className="min-w-full divide-y divide-gray-200">
                            <thead className="bg-gray-50">
                                <tr>
                                    <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        User
                                    </th>
                                    <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Role
                                    </th>
                                    <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Total Days
                                    </th>
                                    <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Present Days
                                    </th>
                                    <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Total Hours
                                    </th>
                                    <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Attendance Rate
                                    </th>
                                </tr>
                            </thead>
                            <tbody className="bg-white divide-y divide-gray-200">
                                {attendanceSummary.map((item, index) => (
                                    <tr key={index} className="hover:bg-gray-50">
                                        <td className="px-6 py-4 whitespace-nowrap">
                                            <div className="flex items-center">
                                                <div className="flex-shrink-0 h-8 w-8">
                                                    <div className="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center">
                                                        <User className="h-4 w-4 text-blue-600" />
                                                    </div>
                                                </div>
                                                <div className="ml-4">
                                                    <div className="text-sm font-medium text-gray-900">
                                                        {item.user.username}
                                                    </div>
                                                    <div className="text-sm text-gray-500">
                                                        {item.user.email}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td className="px-6 py-4 whitespace-nowrap">
                                            <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                {item.user.role}
                                            </span>
                                        </td>
                                        <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {item.stats.totalDays}
                                        </td>
                                        <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {item.stats.presentDays}
                                        </td>
                                        <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {item.stats.totalHours?.toFixed(1) || 0} hrs
                                        </td>
                                        <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {item.stats.totalDays > 0 ? 
                                                ((item.stats.presentDays / item.stats.totalDays) * 100).toFixed(1) + '%' : 
                                                '0%'
                                            }
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
            )}

            
            <div className="bg-white rounded-lg shadow">
                <div className="p-6 border-b border-gray-200">
                    <h2 className="text-lg font-semibold flex items-center gap-2">
                        <User className="h-5 w-5" />
                        {userRole === 'Staff' ? 'My Attendance Records' : 
                         userRole === 'Manager' ? 'Staff Attendance Records' : 
                         'All Attendance Records'}
                    </h2>
                </div>
                
                <div className="overflow-x-auto">
                    <table className="min-w-full divide-y divide-gray-200">
                        <thead className="bg-gray-50">
                            <tr>
                                {(userRole === 'Manager' || userRole === 'Admin') && (
                                    <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        User
                                    </th>
                                )}
                                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Date
                                </th>
                                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Check In
                                </th>
                                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Check Out
                                </th>
                                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Total Hours
                                </th>
                                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                            </tr>
                        </thead>
                        <tbody className="bg-white divide-y divide-gray-200">
                            {attendanceRecords.map((record) => (
                                <tr key={record._id} className="hover:bg-gray-50">
                                    {(userRole === 'Manager' || userRole === 'Admin') && (
                                        <td className="px-6 py-4 whitespace-nowrap">
                                            <div className="flex items-center">
                                                <div className="flex-shrink-0 h-8 w-8">
                                                    <div className="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center">
                                                        <User className="h-4 w-4 text-blue-600" />
                                                    </div>
                                                </div>
                                                <div className="ml-4">
                                                    <div className="text-sm font-medium text-gray-900">
                                                        {record.user?.username || 'Unknown'}
                                                    </div>
                                                    <div className="text-sm text-gray-500">
                                                        {record.user?.role || ''}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    )}
                                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {formatDate(record.date)}
                                    </td>
                                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {formatTime(record.checkIn)}
                                    </td>
                                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {formatTime(record.checkOut)}
                                    </td>
                                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {record.totalHours || 0} hrs
                                    </td>
                                    <td className="px-6 py-4 whitespace-nowrap">
                                        <span className={`inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getStatusColor(record.status)}`}>
                                            {record.status}
                                        </span>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
};

export default AttendancePage;
