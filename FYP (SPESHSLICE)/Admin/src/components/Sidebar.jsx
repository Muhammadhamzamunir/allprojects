import React, { useState, useEffect } from 'react';
import { Drawer, Button } from 'antd';
import { MdClose, MdMenu } from 'react-icons/md'; // Continue using these icons for consistency
import { useNavigate } from 'react-router-dom';
const Sidebar = ({ setActiveComponent }) => {
  const [isOpen, setIsOpen] = useState(false); // Default to closed for better initial UX on mobile
  const [user,setUser] = useState();


  const toggleSidebar = () => {
    setIsOpen(!isOpen);
  };


  useEffect(() => {
    let item = sessionStorage.getItem('isAuthenticated');
  setUser(item)
   
  },)

const navigate = useNavigate();

  return (
    <>
      {/* Drawer from antd for the sidebar */}
      <Drawer
        title="Menu"
        placement="left"
        closable={false}
        onClose={toggleSidebar}
        visible={isOpen}
        getContainer={false}
        style={{ position: 'absolute' }}
        headerStyle={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}
        extra={
          <Button onClick={toggleSidebar} style={{ border: 'none', padding: 0 }}>
            <MdClose size={24} />
          </Button>
        }
      >
        <div className="flex flex-col space-y-2">
          {/* Buttons are now direct children of Drawer content */}
          <Button block onClick={() => { navigate('/Dashboard'); toggleSidebar(); }}>
            Dashboard
          </Button>
          <Button block onClick={() => { navigate('/bakeries'); toggleSidebar(); }}>
            Bakeries
          </Button>
          <Button block onClick={() => { navigate('/Products'); toggleSidebar(); }}>
            Products
          </Button>
          <Button block onClick={() => { navigate('/payments'); toggleSidebar(); }}>
            Payments
          </Button>
        </div>
      </Drawer>

      {/* Toggle button to open the sidebar */}
      {user && <Button className="left-5 top-10 text-xl" onClick={toggleSidebar} style={{ zIndex: 1 }}>
        <MdMenu />
      </Button> }
      
    </>
  );
};

export default Sidebar;
