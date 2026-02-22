import React, { useState } from 'react';
import Sidebar from './Sidebar';
import Dashboard from './Dashboard';
import Bakeries from './Bakeries';
import Products from './Products';
import Navbar from './Navbar';

const Home = () => {
  const [activeComponent, setActiveComponent] = useState('Dashboard');

  const renderContent = () => {
    switch (activeComponent) {
      case 'Dashboard':
        return <Dashboard />;
      case 'Bakeries':
        return <Bakeries />;
      case 'Products':
        return <Products />;
      default:
        return <Dashboard />;
    }
  };

  return (
    // <div className="">
    //    {/* <Navbar/> */}
   
    // </div>
     <div className="flex">
     <div className="w-1/6">
       <Sidebar setActiveComponent={setActiveComponent} />
     </div>
     <div className="w-5/6 p-6 px-16">
  
       {renderContent()}
     </div>
     </div>
  );
};

export default Home;
