/* eslint-disable react/prop-types */
import { useEffect } from "react";
import { Link,useNavigate } from "react-router-dom";
import { Img } from "../Img";
import { useState } from "react";
import { IoMdMenu } from "react-icons/io";
import { MdOutlineClose } from "react-icons/md";
import AuthContext from "../../contexts/AuthContext";
import { useContext } from "react";
import { getTodaysAttendenceDetail, markAttendence, deactivate } from "../../apis";
import toast from "react-hot-toast";
const Header = ({ onMenuToggle, handleSelectedMenu, CompleteProfile }) => {
  const { authUser,setAuthUser } = useContext(AuthContext);
  const [menuOpen, setMenuOpen] = useState(false);
  const navigate= useNavigate();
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


  const [attendanceStatus, setAttendanceStatus] = useState(null);

  useEffect(() => {
    checkTodaysAttendance();
  }, []);

  const checkTodaysAttendance = async () => {
    try {
      const { data } = await getTodaysAttendenceDetail(authUser.user.id);
      setAttendanceStatus(data);

    } catch (error) {
      setAttendanceStatus(error.response.data)

    }
  };
  const handleActiveButtonClick = async () => {
    const att = {
      "adminId": authUser.user.adminId,
      "teamId": authUser.user.id
    }
    const tr = toast.loading("Please Wait")
    const { data } = await markAttendence(att);
    toast.remove(tr)
    if (!data.status) return toast.error(data.message)
    toast.success(data.message)
    checkTodaysAttendance();
  }
  const handleDeactivateButtonClick = async () => {
    const tr = toast.loading("Please Wait")
    const { data } = await deactivate(authUser.user.id);
    toast.remove(tr)
    if (!data.status) return toast.error(data.message)
    toast.success(data.message)
    checkTodaysAttendance();
  }
const handlelogoutButtonClick =()=>{
   localStorage.removeItem('loggedIn_user_id');
   setAuthUser({
    loading: true,
    auth: null,
    user: {},
   })
   navigate('/auth/login');

}
  const menubar = [
    {
      item: "Dashboard",
      link: "/team/dashboard",
      logo: "/images/dashboard-logo.svg",
    },
    {
      item: "Appointments",
      link: "/team/appointment",
      logo: "/images/appointment-logo.svg",
    },
    {
      item: "Attendance",
      link: "/team/attendance",
      logo: "/images/attendance-logo.svg",
    },
    {
      item: "Earnings",
      link: "/team/earning",
      logo: "/images/earning-logo.svg",
    },
    {
      item: "Profile",
      link: "/team/profile/view-profile",
      logo: "/images/user-profile.svg",
    },
    {
      item: "Location",
      link: "",
      logo: "/images/location-pin.png",
    },
    {
      item: "Deactivated",
      link: "",
      logo: "/images/deactive-user.webp",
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
                <Link to={menu.link}>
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
      <div className=" flex flex-wrap items-center justify-start mx-4  md:justify-between gap-y-2  w-full lg:mx-10">
        <div className="flex flex-grow flex-wrap  items-center  md:w-[50vw] ">
          <Img
            src="/images/logo.png"
            alt="logo"
            className="w-16 aspect-square  object-cover"
          />
          {!CompleteProfile &&
            <div className="md:flex md:items-center hidden md:justify-between w-full md:max-w-[60%] md:w-[250px] h-[35px] border border-[#D9D9D9] md:mx-[80px]">
              <div className="flex items-center    justify-between mx-2">
                <img src="/images/location-pin.png" alt="location" />
                <p className="mx-4">Location</p>
              </div>
              <img src="/images/right-arrow.png" alt="right-arrow" />
            </div>
          }
        </div>

        <div className="   flex flex-wrap-reverse  items-center justify-between  gap-2 lg:gap-8">
          {!CompleteProfile &&
            <div className="hidden  md:flex md:flex-wrap  md:items-center md:justify-between md:gap-4">
              <div className="flex items-center justify-center shadow-xl w-[42px] h-[42px]">
                <img
                  className=" w-[18px] h-[18px]"
                  src="/images/refreshlogo.png"
                  alt="refresh"
                />
              </div>
              

              {
                !attendanceStatus?.isAttMarked ? (
                  <button onClick={handleActiveButtonClick} className="lg:max-w-[150px] h-[42px] border border-[#1B3B36] text-[16px] font-ubuntu">
                    Active
                  </button>
                ) : (
                  !attendanceStatus?.isLoggedOut ?

                    <button onClick={handlelogoutButtonClick} className="lg:max-w-[150px] h-[42px] border border-[#1B3B36] text-[16px] font-ubuntu">
                      Logout
                    </button> :
                    <button className="lg:max-w-[150px] h-[42px] border border-[#1B3B36] text-[16px] font-ubuntu">
                      Deactivated
                    </button>

                )
              }

            </div>
          }
          <div className="hidden md:block">
            <Link to={"/team/profile/view-profile"}>
              <Img
                src={`https://tattoo.shellcode.cloud${authUser.user.avatar}`}
                alt="play"
                className="h-[49px] w-[49px] object-cover rounded-full"
              />
            </Link>
          </div>
        </div>
      </div>
    </header>
    // </header>
  );
};

export { Header };
