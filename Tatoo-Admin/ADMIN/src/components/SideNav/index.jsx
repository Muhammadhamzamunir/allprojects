
import { NavLink, useNavigate, Link } from "react-router-dom";
import { useState, useContext } from "react";
import AuthContext from "../../contexts/AuthContext";
import "./styles.css";

const SideNav = ({ className }) => {
  const { setAuthUser } = useContext(AuthContext);
  const navigate = useNavigate();
  const [openDropdown, setOpenDropdown] = useState(null);

  const handleLogoutButtonClick = () => {
    localStorage.removeItem("loggedIn_admin_id");
    setAuthUser({
      loading: true,
      auth: null,
      user: {},
    });
    navigate("/auth/login");
  };

  const toggleDropdown = (dropdown) => {
    setOpenDropdown(openDropdown === dropdown ? null : dropdown);
  };

  return (
    <nav className={`sidebar h-full my-auto overflow-auto bg-white-A700 pb-24 py-5 ${className} fixed z-20`}>
      <ul>
        <SidebarMenuItem
          to="/admin/dashboard"
          text="Dashboard"
          icon={
            <img
              className="sidebar-icon"
              src="https://cdn.builder.io/api/v1/image/assets/TEMP/fc2a835e120e2b5beb1605424f7992b7cc2c4c300fb7e9649f63682d53f2b38d?"
              alt=""
            />
          }
        />

        <SidebarMenuDropdown
          text="Business"
          icon={
            <img
              loading="lazy"
              src="https://cdn.builder.io/api/v1/image/assets/TEMP/f02cc95f6cd9e265776625fd95228cdfd4b5053832b153386fc960a85322731f?"
              alt=""
            />
          }
          children={[
            { name: "Add Business", to: "/admin/add-business" },
            { name: "View Business", to: "/admin/view-business" },

          ]}
          isOpen={openDropdown === "business"}
          toggleDropdown={() => toggleDropdown("business")}
        />

        <SidebarMenuDropdown
          text="Configuration"
          icon={
            <img
              loading="lazy"
              src="https://cdn.builder.io/api/v1/image/assets/TEMP/c3cc9091fb8900b10bfa987642d5897caee31d8eec3ba34016209f561a6acf33?"
              alt=""
            />
          }
          children={[
            { name: "Set Configuration", to: "/admin/set-configuration" },
            { name: "View Configuration", to: "/admin/configuration" },
            { name: "Create Coupon ", to: "/admin/coupon" },
          ]}
          isOpen={openDropdown === "configuration"}
          toggleDropdown={() => toggleDropdown("configuration")}
        />

        <SidebarMenuDropdown
          text="Expenses"
          icon={
            <img
              loading="lazy"
              src="https://cdn.builder.io/api/v1/image/assets/TEMP/08c7aeda3ec8b84e760f003935dcd9e7c4632ae8cf404f2f38867a82ed9ddbe2?"
              alt=""
            />
          }
          children={[
            { name: "Salary", to: "/admin/salary" },
            { name: "Generated Salary", to: "/admin/generate-salary" },
            { name: "Business Expense", to: "/admin/business-expense" },
          ]}
          isOpen={openDropdown === "expenses"}
          toggleDropdown={() => toggleDropdown("expenses")}
        />

        <SidebarMenuItem
          to="/admin/team-performance"
          text="Team Performance"
          icon={
            <img
              src="https://cdn.builder.io/api/v1/image/assets/TEMP/ec0ec601b30ed235921eecc310bd943e043eb7c7500d98487c0f2317b4df2418?"
              alt=""
            />
          }
        />
        <SidebarMenuItem
          to="/admin/subscription"
          text="My Subscriptions"
          icon={
            <img
              loading="lazy"
              src="https://cdn.builder.io/api/v1/image/assets/TEMP/9058f33eb62fe439fd56627976bb4b618eaea18b92980bd32738e76f8ba5a15b?"
              alt=""
            />
          }
        />
        <SidebarMenuItem
          to="/admin/reports"
          text="Reports"
          icon={
            <img
              loading="lazy"
              src="https://cdn.builder.io/api/v1/image/assets/TEMP/6a78ffc6238ad870e843dc551745a40c88fefe2d2c6ac834f5ea61fbaea2987a?"
              alt=""
            />
          }
        />
        <li className="sidebar_menu_item my-4" onClick={handleLogoutButtonClick}>
          <NavLink to="/auth/login" className="flex items-center ">
            <img
              loading="lazy"
              src="https://cdn.builder.io/api/v1/image/assets/TEMP/3cf9defc0621fa387705767e84866a8aae1f014eb9cbce6fa09e6994f0956bbd?"
              alt=""
            />
            <span className="font-ubuntu text-[#777777] text-[15px] leading-[17.24px] ">
              Logout
            </span>
          </NavLink>
        </li>
      </ul>
    </nav>
  );
};

const SidebarMenuItem = ({ to, icon, text }) => (
  <li className="sidebar_menu_item">
    <NavLink to={to} className={({ isActive }) => (isActive ? "active text-white-A700" : "")}>
      {icon && icon}
      <span className="font-ubuntu text-[#777777] text-[15px] leading-[17.24px]">
        {text}
      </span>
    </NavLink>
  </li>
);

const SidebarMenuDropdown = ({ icon, text, children, isOpen, toggleDropdown }) => (
  <li className="sidebar_menu_item my-4 relative">
    <div
      className={`flex items-center cursor-pointer justify-between px-[25px] p-[12px] hover:bg-[#1b3b36] ${isOpen ? "bg-[#1b3b36]" : ""}`}
      onClick={toggleDropdown}
    >
      <div className="flex items-center gap-3">
        {icon && icon}
        <span className="font-ubuntu text-[#777777] text-[15px] leading-[17.24px] font-semibold">
          {text}
        </span>
      </div>
      <img
        className={`mt-1 transition-transform ${isOpen && "rotate-90"}`}
        loading="lazy"
        src="https://cdn.builder.io/api/v1/image/assets/TEMP/8f460e59853eaed688069f490439e5e5eee2db641ff6fabe5922c44a09f90cc5?"
        alt="Arrow"
      />
    </div>
    {isOpen && children.map((child, index) => (
      <ul key={index} className="ml-8">
        <Link to={child.to} className="item_child">
          {index === 0 ? (
            <div className="border-l-2 relative border-b-2 -top-3 border-[#777777] w-3 h-6" />
          ) : index === 1 ? (
            <div className="border-l-2 relative border-b-2 -top-9 border-[#777777] w-3 h-12" />
          ) : (
            <div className="border-l-2 relative border-b-2 -top-16 border-[#777777] w-3 h-12" />
          )}
          <span className={`${index === 1 && "relative -top-3"
            } ${index === 2 && "relative -top-11"
            } font-ubuntu text-[#777777] text-[15px] leading-[17.24px] hover:text-black-900`}>
            {child.name}
          </span>
        </Link>
      </ul>
    ))}
  </li>
);

export { SideNav };
