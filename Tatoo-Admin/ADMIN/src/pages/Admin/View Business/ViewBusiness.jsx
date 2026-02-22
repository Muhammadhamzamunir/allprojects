import React, { useEffect, useRef, useState } from "react";
import { IoCallOutline } from "react-icons/io5";
import { HiOutlineMailOpen } from "react-icons/hi";
import { FiUpload } from "react-icons/fi";
import { MdNavigateNext } from "react-icons/md";
import { IoMdAddCircle } from "react-icons/io";
import { Link } from "react-router-dom";
import "../../../assets/css/completeProfile.css";
import { Header } from "../../../components";
import { Helmet } from "react-helmet";
import DatePicker from "react-datepicker";
import "react-datepicker/dist/react-datepicker.css";
import AuthContext from "../../../contexts/AuthContext";
import { useContext } from "react";
import { PageLoader } from "../../../components";
// import BusinessCard from "../../../components/BusinessCard/BusinessCard";
import { getBusinesses, getTeamMembers } from "../../../apis";

export default function ViewBusiness() {
    const { authUser } = useContext(AuthContext)
    const [businesses, setBusinesses] = useState([])
    const [teamMembers, setTeamMembers] = useState([])
    const [loading, setLoading] = useState(true)
    useEffect(() => {
        const fetchData = async () => {
            const [getBusiness, getTeam] = await Promise.all([
                getBusinesses(authUser.user.id),
                getTeamMembers(authUser.user.id)
            ]);
            setBusinesses(getBusiness.data.businesses.sort((a, b) => b.id - a.id))
            setTeamMembers(getTeam.data.teams.sort((a, b) => b.id - a.id))
            setLoading(false)
        }
        fetchData();
    }, [])
    useEffect(() => {
        window.scrollTo(0, 0);
    }, []);
    return (
        <>
            <Helmet>
                <title>View Business | Team </title>
            </Helmet>

            <div className=" bg-white-A700 ">

                <div className="mt-[12px] flex flex-wrap justify-center gap-6 md:justify-end p-3">
                    <Link to="/admin/add-team">
                        <button className="border-[#1B3B36] w-[212px] h-[39px] font-ubuntu text-[14px] leading-[16px] font-[400px] bg-white-A700 text-[#1B3B36]">ADD TEAM</button>
                    </Link>
                    <Link to={'/admin/team-configuration'}>      <button className="border-[#1B3B36] w-[212px] h-[39px] font-ubuntu text-[14px] leading-[16px] font-[400px] bg-white-A700 text-[#1B3B36]">TEAM CONFIGURATION</button></Link>
                    <Link to={'/admin/service-configuration'}>    <button className="border-[#1B3B36] w-[212px] h-[39px] font-ubuntu text-[14px] leading-[16px] font-[400px] bg-white-A700 text-[#1B3B36]">SERVICE CONFIGURATION</button></Link>
                </div>

                <div className="mt-4 min-h-64 rounded shadow-lg my-auto max-h-[700px] py-3 m-2 overflow-auto">


                    {
                        loading ? (
                            <div className="min-h-96"><PageLoader /></div>
                        ) : (
                            businesses.length > 0 ? (
                                <div>
                                    {businesses.map((business, index) => (
                                        <Link to={`/admin/business/${business.id}`}>
                                            <div key={index} className="rounded shadow-xl min-h-[200px] flex flex-col md:flex-row gap-7 p-4 mb-4 m-4">
                                                <div>
                                                    <img src={`https://tattoo.shellcode.cloud${business.image}`} alt="Saloon Icon" className="rounded-full w-24 h-24 md:h-32 md:w-32" />
                                                </div>
                                                <div className="flex-1">
                                                    <div className="flex justify-between items-center">
                                                        <div className="flex-1">
                                                            <p className="text-sm font-ubuntu font-normal mb-2 ">{business.businessType}</p>
                                                            <h2 className="font-medium font-ubuntu text-lg">{business.businessName}</h2>
                                                        </div>
                                                        <Link to={`/admin/edit-business/${business.id}`}>
                                                            <img src="/images/edit.png" alt="Edit Icon" className="cursor-pointer" />
                                                        </Link>
                                                    </div>
                                                    <p className="md:w-1/2 my-3 font-light text-base leading-normal font-ubuntu">
                                                        {business.aboutBusiness.split(' ').slice(0, 25).join(' ') + "..."}
                                                    </p>

                                                    <div className="flex justify-start mt-10">
                                                        <a href="#"><img src="/images/web.png" alt="Website Icon" className="mr-4 w-4" /></a>
                                                        <a href="#"><img src="/images/insta.png" alt="Instagram Icon" className="mr-4 w-4" /></a>
                                                        <a href="#"><img src="/images/fb.png" alt="Facebook Icon" className="mr-4 w-4" /></a>
                                                        <a href="#"><img src="/images/whatsapp.png" alt="WhatsApp Icon" className="mr-4 w-4" /></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </Link>
                                    ))}
                                </div>
                            ) : (
                                <p className="text-red-700 text-center min-h-28 mt-20">NO BUSINESS FOUND</p>
                            )
                        )
                    }



                    <div className=" rounded shadow-lg p-4 m-2 mt-20">
                        <h2 className="font-ubuntu text-[20px] leading-[22.98px] font-[400] p-3">Team Members</h2>
                        <div className="mt-10 overflow-x-auto m-2 shadow-xl rounded">
                            <table className="table-auto min-w-full mx-auto rounded-md overflow-x-auto">
                                {teamMembers.length > 0 && <thead>
                                    <tr className=" text-center  text-[#6B6B6B]    text-[16px] font-ubuntu font-[800] h-[85px]">
                                        <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted"></th>
                                        <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted">Name</th>
                                        <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted">Designation</th>
                                        <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted">Branch</th>
                                        <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted">View</th>
                                        <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted">Edit</th>
                                    </tr>
                                </thead>}
                                <tbody>
                                    {
                                        loading ? (
                                            <div><PageLoader /></div>
                                        ) : (

                                            teamMembers.length > 0 ? (
                                                <>
                                                    {teamMembers.map((member, index) => (
                                                        <tr key={index} className="text-center border-b-[2px] border-[#D9D9D9] border-dotted text-[#6B6B6B] font-ubuntu h-[85px] ">
                                                            <td className="p-3 flex justify-center items-center relative">
                                                                <img src={`https://tattoo.shellcode.cloud${member.avatar}`} alt="" className="rounded-full w-[46px] aspect-square mt-2 " />
                                                            </td>
                                                            <td className="p-3 text-[#000000] ">{member.name}</td>
                                                            <td className="p-3 text-[#000000]">{member.designation}</td>
                                                            <td className="p-3  text-[#000000]">{member.bankDetails.branch}</td>
                                                            <td className="p-3  pl-20">
                                                                <Link to={`/admin/team/${member.id}`}><img
                                                                    className="cursor-pointer"
                                                                    src="/images/eye.png"
                                                                    alt=""
                                                                />
                                                                </Link>
                                                            </td>
                                                            <td className="p-3 pl-16">
                                                                <Link to={`/admin/edit-team/${member.id}`}>
                                                                    <img src="/images/edit.png" alt="" />
                                                                </Link>
                                                            </td>

                                                        </tr>
                                                    ))}

                                                </>
                                            ) : (
                                                <p className="text-red-700 text-center min-h-28 mt-20">NO TEAM MEMBER FOUND</p>
                                            )

                                        )
                                    }


                                </tbody>
                            </table>

                        </div>


                        <div className="mt-[12px] flex flex-wrap justify-center gap-6 md:justify-end p-3">
                            <Link to={'/admin/add-team'}>
                                <button className="border-[#1B3B36] w-[212px] h-[39px] font-ubuntu text-[14px] leading-[16px] font-[400px] bg-white-A700 text-[#1B3B36]">ADD TEAM</button>
                            </Link>
                        </div>
                    </div>

                </div>
            </div>
        </>
    )
}
