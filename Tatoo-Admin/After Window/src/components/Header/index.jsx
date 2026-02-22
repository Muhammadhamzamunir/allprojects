/* eslint-disable react/prop-types */
import { useEffect } from "react";
import { Link, useNavigate, useLocation } from "react-router-dom";
import { Img } from "../Img";
import { useState } from "react";
import { IoMdMenu } from "react-icons/io";
import { MdOutlineClose } from "react-icons/md";
import AuthContext from "../../contexts/AuthContext";
import { useContext } from "react";

import toast from "react-hot-toast";
const Header = ({ onMenuToggle, handleSelectedMenu, CompleteProfile, Plans }) => {
  const { authUser, setAuthUser } = useContext(AuthContext);


  const [menuOpen, setMenuOpen] = useState(false);
  const navigate = useNavigate();
  const handleMenuToggle = () => {
    setMenuOpen(!menuOpen);
    onMenuToggle(!menuOpen);
  };

  const [selectedMenu, setSelectedMenu] = useState("");

  const handleSetSelectedMenu = (menu) => {
    setSelectedMenu(menu);
    setMenuOpen(!menuOpen);
    handleSelectedMenu(!menuOpen);
  };




  const menubar = [
    {
      item: "Dashboard",
      link: "/admin/dashboard",
      logo: "/images/dashboard-logo.svg",
    },
    {
      item: "Add Business",
      link: "/admin/add-business",
      logo: "/images/appointment-logo.svg",
    },
    {
      item: "View Business",
      link: "/admin/view-business",
      logo: "/images/appointment-logo.svg",
    },
    {
      item: "Configuration",
      link: "/admin/set-configuration",
      logo: "/images/attendance-logo.svg",
    },
    {
      item: "View Configuration",
      link: "/admin/view-configuration",
      logo: "/images/attendance-logo.svg",
    },
    {
      item: "Salary",
      link: "/admin/salary",
      logo: "/images/earning-logo.svg",
    },
    {
      item: "Generated Salary",
      link: "/admin/generate-salary",
      logo: "/images/earning-logo.svg",
    },
    {
      item: "Coupon",
      link: "/admin/coupon",
      logo: "/images/deactive-user.webp",
    },
    {
      item: "Profile",
      link: "/admin/profile",
      logo: "/images/user-profile.svg",
    },
    {
      item: "My Subscription",
      link: "/admin/subscription",
      logo: "https://cdn.builder.io/api/v1/image/assets/TEMP/9058f33eb62fe439fd56627976bb4b618eaea18b92980bd32738e76f8ba5a15b?",
    },
    {
      item: "Team Performance",
      link: "/admin/team-performance",
      logo: "https://cdn.builder.io/api/v1/image/assets/TEMP/ec0ec601b30ed235921eecc310bd943e043eb7c7500d98487c0f2317b4df2418?",
    },
    {
      item: "Reports",
      link: "/admin/reports",
      logo: "https://cdn.builder.io/api/v1/image/assets/TEMP/6a78ffc6238ad870e843dc551745a40c88fefe2d2c6ac834f5ea61fbaea2987a?",
    },
    {
      item: "Location",
      link: "",
      logo: "/images/location-pin.png",
    },
    
    {
      item: "Log Out",
      link: "/auth/login",
      logo: "/images/log-out.svg",
    },
  ];

  return (
    // <header
    //   {...props}
    //   className={`${props.className} flex justify-center items-center pt-[22px] pb-[9px] px-[22px] sm:pt-5 sm:px-5 bg-white-A700 border-b-2 border-b-[#ededed] z-50  `}
    // >
    <header
      className="flex relative justify-center h-[80px] items-center bg-white-A700 border-b-2  lg:px-[22px]  border-b-[#ededed] z-50
    "
    >
      <div className="flex float-start item-start   md:hidden absolute right-6 top-6 ">
        {menuOpen ? (
          <MdOutlineClose
            className="h-[24px] w-[24px]"
            onClick={handleMenuToggle}
          />
        ) : (
          <IoMdMenu className="h-[24px] w-[24px]" onClick={handleMenuToggle} />
        )}

        {menuOpen && (
          <div className="absolute -right-4 top-16 border-[#1b3b36] bg-gray-100 ">
            {menubar.map((menu, index) => {
              return (
                <Link to={menu.link} key={index}>
                  <div
                    key={index}
                    className="flex border-b-2 border-gray-300 items-center justify-start ml-4  p-4 hover:bg-[#1b3b36] hover:text-white-A700 text-[#1b3b36]  w-[340px] max-w-[340px] h-[60px]"
                    onClick={() => handleSetSelectedMenu(menu.item)}
                  >
                    <img
                      src={menu.logo}
                      alt="logo"
                      className="h-[20px] w-[20px]"
                    />
                    <p className="mx-4">{menu.item}</p>
                  </div>
                </Link>
              );
            })}
          </div>
        )}
      </div>
      <div className=" flex flex-wrap items-center justify-start mx-4  md:justify-between gap-y-2  w-full ">
        <div className="flex flex-grow flex-wrap  items-center   md:w-[50vw] ">
          <Img
            src="/images/logo.png"
            alt="logo"
            className="w-[65px] h-[65px] object-cover"
          />
          {
            Plans && (<div className="hidden flex-1 md:flex items-center justify-center ">

              <p className="font-ubuntu font-semibold ">Enroll Below Subscription and get approved by Super Admin</p>
            </div>)
          }

        </div>

        <div className="flex flex-wrap-reverse  items-center justify-between  gap-2 lg:gap-8">
          {(!CompleteProfile && !Plans) &&
            <div className="md:flex md:items-center hidden md:justify-between w-full md:max-w-[60%] md:w-[250px] h-[35px] border border-[#D9D9D9] md:mx-[80px]">
              <div className="flex items-center    justify-between mx-2">
                <img src="/images/location-pin.png" alt="location" />
                <p className="mx-4">Location</p>
              </div>
              <img src="/images/right-arrow.png" alt="right-arrow" />
            </div>
          }
          {
            authUser.auth && <div className="hidden md:block">
              <Link to={"/admin/profile"}>
                <Img
                  src={`https://tattoo.shellcode.cloud${authUser.user.avatar}`}
                  alt="play"
                  className="h-[49px] w-[49px] object-cover rounded-full"
                />
              </Link>
            </div>
          }
        </div>
      </div>
    </header>
    // </header>
  );
};

export { Header };
