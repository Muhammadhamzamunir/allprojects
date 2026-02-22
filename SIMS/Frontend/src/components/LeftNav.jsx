import React, { useState, useEffect } from 'react';
import { useLocation, Link, useNavigate } from 'react-router-dom';

const LeftNav = ({ collapsed }) => {
    const [role, setRole] = useState(null);
    const location = useLocation();
    const navigate = useNavigate();

    useEffect(() => {
        // Fetch role from localStorage
        const userRole = localStorage.getItem('role');
        setRole(userRole);
    }, []);

    const isActive = (path) => {
        return location.pathname.startsWith(path);
    };

    // Map of icons to use for each menu item
    const menuIcons = {
        dashboard: "fa-house",
        inventory: "fa-cart-flatbed",
        categories: "fa-table-list",
        orders: "fa-chart-line",
        transactions: "fa-money-bill-trend-up",
        user: "fa-user",
        settings: "fa-gear",
        reports: "fa-chart-pie"
    };

    const handleLogout = () => {
        localStorage.removeItem('token');
        localStorage.removeItem('role');
        localStorage.removeItem('userId');
        navigate('/');
    };

    // Menu items based on role
    const getMenuItems = () => {
        const commonItems = [
            {
                name: 'Dashboard',
                path: '/panel/dashboard',
                icon: menuIcons.dashboard,
                allowedRoles: ['Admin', 'Manager','Staff']
            },
            {
                name: 'Tasks',
                path: '/panel/tasks',
                icon: 'fa-tasks',
                allowedRoles: ['Admin', 'Manager', 'Staff']
            },
            {
                name: 'Attendance',
                path: '/panel/attendance',
                icon: 'fa-clock',
                allowedRoles: ['Admin', 'Manager', 'Staff']
            }
        ];

        const adminItems = [
            {
                name: 'Users',
                path: '/panel/users',
                icon: menuIcons.user,
                allowedRoles: ['Admin']
            },
            {
                name: 'Products',
                path: '/panel/inventory',
                icon: menuIcons.inventory,
                allowedRoles: ['Admin', 'Manager', 'Staff']
            },
            {
                name: 'Categories',
                path: '/panel/categories',
                icon: menuIcons.categories,
                allowedRoles: ['Admin']
            },
            {
                name: 'Orders',
                path: '/panel/orders',
                icon: menuIcons.orders,
                allowedRoles: ['Admin', 'Manager', 'Staff']
            },
            {
                name: 'Transactions',
                path: '/panel/transactions',
                icon: menuIcons.transactions,
                allowedRoles: ['Admin', 'Manager']
            },
            // {
            //     name: 'Reports',
            //     path: '/panel/reports',
            //     icon: menuIcons.reports,
            //     allowedRoles: ['Admin', 'Manager']
            // },
            // {
            //     name: 'Settings',
            //     path: '/panel/settings',
            //     icon: menuIcons.settings,
            //     allowedRoles: ['Admin']
            // }
        ];

        return [...commonItems, ...adminItems].filter(item => 
            item.allowedRoles.includes(role)
        );
    };

    return (
        <nav className={`bg-gray-800 text-white h-full transition-all duration-300 ${collapsed ? 'w-16' : 'w-64'} shadow-lg`}>
            <div className="flex items-center justify-between p-4 border-b border-gray-700">
                {!collapsed && <h1 className="text-lg font-bold text-blue-400">Your Panel</h1>}
                {collapsed && <span className="mx-auto text-blue-400"><i className="fa-solid fa-bolt"></i></span>}
            </div>

            <div className="py-2 overflow-y-auto h-[calc(100%-144px)]">
                <ul>
                    {getMenuItems().map((item, index) => (
                        <li key={index}>
                            <Link
                                to={item.path}
                                className={`flex items-center py-3 px-4 ${collapsed ? 'justify-center' : ''} hover:bg-blue-600 transition-colors duration-200 
                                ${isActive(item.path) ? 'bg-blue-700 border-l-4 border-blue-400' : ''}`}
                            >
                                <i className={`fa-solid ${item.icon} ${collapsed ? 'text-lg' : 'mr-3'}`}></i>
                                {!collapsed && <span className="text-sm">{item.name}</span>}
                            </Link>
                        </li>
                    ))}
                </ul>
            </div>

            {/* Footer with logout option */}
            <div className="mt-auto border-t border-gray-700 p-4">
                <button
                    onClick={handleLogout}
                    className={`flex w-full  cursor-pointer items-center text-red-400 hover:text-red-300 hover:bg-gray-700 py-2 px-3 rounded-md transition-colors ${collapsed ? 'justify-center' : ''}`}
                >
                    <i className={`fa-solid fa-right-from-bracket ${collapsed ? 'text-lg' : 'mr-3'}`}></i>
                    {!collapsed && <span className="text-sm">Logout</span>}
                </button>
            </div>
        </nav>
    );
};

export default LeftNav;