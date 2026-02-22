import React, { useState, useEffect } from 'react';
import { Outlet } from 'react-router-dom';
import Header from '../components/Header';
import LeftNav from '../components/LeftNav';

const Adminpanel = () => {
    const [sidebarOpen, setSidebarOpen] = useState(true);
    const [isMobile, setIsMobile] = useState(false);
    
    // Check if screen is mobile on initial render and when resized
    useEffect(() => {
        const checkIfMobile = () => {
            setIsMobile(window.innerWidth < 768);
            // Auto-close sidebar on mobile
            if (window.innerWidth < 768) {
                setSidebarOpen(false);
            } else {
                setSidebarOpen(true);
            }
        };
        
        // Initial check
        checkIfMobile();
        
        // Add resize listener
        window.addEventListener('resize', checkIfMobile);
        
        // Cleanup
        return () => window.removeEventListener('resize', checkIfMobile);
    }, []);
    
    const toggleSidebar = () => {
        setSidebarOpen(!sidebarOpen);
    };

    return (
        <div className="flex flex-col h-screen bg-gray-50">
            <Header toggleSidebar={toggleSidebar} sidebarOpen={sidebarOpen} />
            
            <div className="flex flex-1 overflow-hidden">
                {/* Sidebar */}
                <div 
                    className={`${
                        sidebarOpen ? 'translate-x-0' : '-translate-x-full'
                    } md:translate-x-0 transition-transform duration-300 ease-in-out fixed md:static z-30 h-[calc(100vh-64px)] top-16`}
                >
                    <LeftNav collapsed={isMobile ? false : sidebarOpen === false} />
                </div>
                
                {/* Main Content Area with backdrop overlay on mobile when sidebar is open */}
                <main className="flex-1 overflow-auto pb-6 transition-all duration-300 ease-in-out">
                    {/* Backdrop overlay for mobile */}
                    {sidebarOpen && isMobile && (
                        <div 
                            className="fixed inset-0 bg-black bg-opacity-50 z-20"
                            onClick={toggleSidebar}
                        />
                    )}
                    
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 md:px-8 py-6">
                        <div className="">
                            {/* Rendering child routes */}
                            <Outlet />
                        </div>
                    </div>
                </main>
            </div>
        </div>
    );
};

export default Adminpanel;