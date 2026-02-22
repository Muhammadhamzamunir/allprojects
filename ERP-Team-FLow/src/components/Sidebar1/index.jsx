/* eslint-disable react/prop-types */
import { useState } from "react";
import { MenuItem, Menu, Sidebar } from "react-pro-sidebar";
import { NavLink } from "react-router-dom";
import { Img } from "../Img";
export default function Sidebar1({ ...props }) {
    const [collapsed, setCollapsed] = useState(false);

    //use this function to collapse/expand the sidebar
    // function collapseSidebar() {
    //     setCollapsed(!collapsed);
    // }

    return (
        <Sidebar
            {...props}
            width="185px !important"
            collapsedWidth="80px !important"
            collapsed={collapsed}
            className={`${props.className} flex flex-col h-screen pt-[21px] top-0 md:p-5 sm:pt-5 border-blue_gray-100_4c border border-solid bg-white-A700 !sticky overflow-auto md:hidden`}
        >
            {" "}
            <Menu
                menuItemStyles={{
                    button: {
                        padding: "7px",
                        color: "#777777",
                        fontWeight: 400,
                        fontSize: "16px",
                        gap: "14px",
                        [`&:hover, &.ps-active`]: {
                            color: "#ffffff",
                            backgroundColor: "#1b3b36 !important",
                        },
                    },
                }}
                rootStyles={{ ["&>ul"]: { gap: "45px" } }}
                className="flex w-full flex-col self-stretch"
            >
                <MenuItem
                    icon={
                        <Img
                            src="images/img_grid_gray_600.svg"
                            alt="grid"
                            className="h-[18px] w-[18px]"
                        />
                    }
                >
                    <NavLink to="/dashboard">dashboard</NavLink>
                </MenuItem>
                <MenuItem
                    icon={
                        <Img
                            src="images/img_people_svgrepo_com_white_a700.svg"
                            alt="peoplesvgrepo"
                            className="h-[18px] w-[18px]"
                        />
                    }
                >
                    <NavLink to="/subscribers">Subscribers</NavLink>
                </MenuItem>
                <MenuItem
                    icon={
                        <Img
                            src="images/img_plan_svgrepo_com.svg"
                            alt="plansvgrepo"
                            className="h-[18px] w-[18px]"
                        />
                    }
                >
                    <NavLink to="/setplans">Set Plan</NavLink>
                </MenuItem>
                <MenuItem
                    icon={
                        <Img
                            src="images/img_plus.svg"
                            alt="plus"
                            className="h-[18px] w-[18px]"
                        />
                    }
                >
                    <NavLink to="/newrequest">New Request</NavLink>
                </MenuItem>
                <MenuItem
                    icon={
                        <Img
                            src="images/img_salary_wage_svgrepo_com.svg"
                            alt="salarywage"
                            className="h-[18px] w-[18px]"
                        />
                    }
                >
                    <NavLink to="/earnings">Earnings</NavLink>
                </MenuItem>
                <MenuItem
                    icon={
                        <Img
                            src="images/img_logout_svgrepo_com.svg"
                            alt="logoutsvgrepo"
                            className="h-[18px] w-[18px]"
                        />
                    }
                >
                    Logout
                </MenuItem>
            </Menu>{" "}
        </Sidebar>
    );
}
