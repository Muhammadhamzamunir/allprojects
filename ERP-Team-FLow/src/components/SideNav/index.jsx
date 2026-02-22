/* eslint-disable react/prop-types */
import { NavLink } from "react-router-dom";
import { AiFillDashboard } from "react-icons/ai";
import { FaRegListAlt, FaUsers } from "react-icons/fa";
import { GiTakeMyMoney } from "react-icons/gi";
import { TbLogout } from "react-icons/tb";
import appointmentlogo from "../../../public/images/appointment-logo.svg";
import { BiMessageAdd } from "react-icons/bi";
import { useNavigate } from "react-router-dom";
import AuthContext from "../../contexts/AuthContext";
import "./styles.css";
import { useContext } from "react";
const SideNav = ({ classname }) => {
  const {setAuthUser } =useContext(AuthContext)
  const navigate = useNavigate();
  const handlelogoutButtonClick =()=>{
    localStorage.removeItem('loggedIn_user_id');
    setAuthUser({
     loading: true,
     auth: null,
     user: {},
    })
    navigate('/auth/login');
 
 }
  return (
    <nav className={`sidebar bg-white-A700 py-5 ${classname} fixed z-20`}>
      <ul>
        <SidebarMenuItem
          to="/team/dashboard"
          text="Dashboard"
          icon={
            <img className="sidebar-icon" src="/images/dashboard-logo.svg" />
          }
        />
        <SidebarMenuItem
          to="/team/appointment"
          text="Appointments"
          icon={
            <img className="sidebar-icon" src="/images/appointment-logo.svg" />
          }
        />

        <SidebarMenuItem
          to="/team/attendance"
          text="Attendance"
          icon={
            <img className="sidebar-icon" src="/images/attendance-logo.svg" />
          }
        />

        <SidebarMenuItem
          to="/team/earning"
          text="Earnings"
          icon={<img className="sidebar-icon" src="/images/earning-logo.svg" />}
        />

        <span onClick={handlelogoutButtonClick}><SidebarMenuItem to="/auth/login" text="Logout" icon={<TbLogout />} /></span>
      </ul>
    </nav>
  );
};

const SidebarMenuItem = ({ to, icon, text }) => {
  return (
    <li className="sidebar_menu_item my-4">
      <NavLink to={to} className={({ isActive }) => (isActive ? "active bg-white-A700" : "")}>
        {icon && icon}
        <span>{text}</span>
      </NavLink>
    </li>
  );
};

export { SideNav };
