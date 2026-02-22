import React, { useEffect, useState } from 'react'
import { Helmet } from 'react-helmet'
import AuthContext from '../../../contexts/AuthContext'
import { useContext } from 'react'
import { Link, useParams } from 'react-router-dom'
import { getBusinessDetail, getTeamOfBusiness } from '../../../apis'
import { PageLoader } from '../../../components'
export default function BusinessDetail() {
    const { authUser } = useContext(AuthContext);
    const [loading, setLoading] = useState(true);
    const [businsesDetail, setBusinessDetail] = useState(null)
    const [team, setTeam] = useState([]);
    const { id } = useParams();
    useEffect(() => {
        const getData = async () => {
            const { data } = await getBusinessDetail(id);
            setBusinessDetail(data.business);
            const { data: team } = await getTeamOfBusiness(id);
            setTeam(team.teams)
            
        }
        getData();

    }, [])

    return (
        <>
            <Helmet>
                <title>Business Detail </title>
            </Helmet>
            <div className="w-full  mx-auto p-5 py-3 px-5 text-[#575757] bg-white-A700">

                <div className="flex flex-col max-w-[80vw] mx-auto justify-between z-10 md:px-5 bg-white-A700  my-4">
                    <div className=" flex items-center w-full justify-between">
                        <div className="flex  gap-4 my-10 px-5">
                            <span>
                                <Link to={"/admin/view-business"}>
                                    <img
                                        src="/images/back_arrow.png"
                                        alt="back"
                                    />
                                </Link>
                            </span>
                            <span>Business Detail</span>
                        </div>

                    </div>
                </div>


                {
                    businsesDetail && (<>

                        <div className="flex flex-wrap items-start gap-6 w-full justify-between lg:mx-8">
                            <div className="flex flex-wrap items-center gap-6">
                                <div className="mr-[3rem]">
                                    <img src={`https://tattoo.shellcode.cloud${businsesDetail.image}`} alt="" className="w-44 rounded-full aspect-square" />
                                </div>
                                <div className="space-y-3 font-ubuntu uppercase">
                                    <p className="">{businsesDetail.businessType}</p>
                                    <p className="text-[20px] font-medium">
                                        {businsesDetail.businessName}
                                    </p>
                                    {/* <p>{authUser.user.designation}</p> */}
                                </div>
                            </div>
                            <div className="lg:mx-8 text-[#575757]">
                                <p>OPENING DATE : {businsesDetail.dateOfOpening}</p>
                            </div>
                        </div>

                        <div className="Details flex flex-col my-8 lg:mx-8 ">
                            <div className="font-ubuntu font-medium text-[18px] uppercase mb-4">
                                <p>Personal Details</p>
                            </div>

                            <div className="space-y-4">
                                <div className="flex flex-wrap font-ubuntu lg:gap-12 gap-y-2 gap-x-2 ">
                                    <p className="lg:min-w-[130px] text-[#575757]">
                                        Contact Number
                                    </p>
                                    <p>{businsesDetail.studioContactDetails}</p>
                                </div>
                                <div className="flex flex-wrap font-ubuntu   lg:gap-12  gap-y-2 gap-x-2">
                                    <p className="lg:min-w-[130px] text-[#575757]">
                                        Email Address
                                    </p>
                                    <p>{businsesDetail.email}</p>
                                </div>
                                <div className="flex flex-wrap font-ubuntu  lg:gap-12 gap-y-2 gap-x-2 ">
                                    <p className=" lg:min-w-[130px] text-[#575757]">
                                        About
                                    </p>
                                    <p>
                                        {businsesDetail.aboutBusiness}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div className="service mt-6 lg:mx-8">
                            <div className="font-ubuntu">
                                <p className="text-[18px] font-ubuntu font-medium uppercase">
                                    Social Media Links
                                </p>
                            </div>
                            <div className="font-ubuntu my-10 grid grid-cols-1  lg:grid-cols-2 gap-5">
                                {
                                    businsesDetail?.socialMediaLink.map((link) => (
                                        <div className=" h-[45px] shadow-xl flex justify-start items-center">
                                            <a href={link} className=" font-ubuntu border-0 w-full mx-2 ">

                                                {link}
                                            </a>
                                        </div>
                                    ))
                                }



                            </div>
                        </div>










                        <div className="mt-4  my-auto  py-3 m-2  bg-white-A700">
                            <div className="font-ubuntu font-medium text-[18px] uppercase mb-9">
                                <p>Services</p>
                            </div>
                            {businsesDetail.services.map((service, index) => (
                                <div className=" flex flex-col md:flex-row gap-7 md:p-4 mb-16 md:m-4 m-2">
                                    <div>
                                        <img src={`https://tattoo.shellcode.cloud${service.image}`} alt="" className="rounded-full w-[122px] aspect-square" />
                                    </div>
                                    <div className='flex-1'>

                                        <div>
                                            <p className="text-[14px] font-ubuntu font-[400] mb-2">{service.serviceType}</p>
                                            <h2 className="font-[500] font-ubuntu text-[20px]">{service.serviceName}</h2>
                                        </div>

                                        <p className="p-2 mt-8 mb-4 font-[300] shadow-lg text-[18px] leading-[26.1px] font-ubuntu">
                                            {service.description}                                        </p>
                                        <div className=" flex justify-start ">
                                            <p className=" w-1/2 mr-3 p-2 my-3 font-[300] shadow-lg text-[18px] leading-[26.1px] font-ubuntu">
                                                price / units :   {service.price}$
                                            </p>
                                            <p className=" w-1/2 p-2 my-3 font-[300] shadow-lg text-[18px] leading-[26.1px] font-ubuntu">
                                                Available From {service.time.from} Till {service.time.till}
                                            </p>


                                        </div>
                                    </div>
                                </div>

                            ))}

                        </div>



                        <div className=" rounded shadow-lg p-4 m-2 bg-white-A700">
                            <h2 className="font-ubuntu text-[20px] leading-[22.98px] font-[400] p-3">Team Members</h2>
                            <div className="mt-10 overflow-x-auto m-2 shadow-xl rounded">
                                <table className="table-auto min-w-full mx-auto rounded-md overflow-x-auto">
                                    <thead>
                                        <tr className=" text-center  text-[#6B6B6B]    text-[16px] font-ubuntu font-medium h-[85px]">
                                            <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted"></th>
                                            <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted">Name</th>
                                            <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted">Designation</th>
                                            <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted">Branch</th>
                                            <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted">View</th>
                                            <th className="p-3 border-b-[2px] border-[#D9D9D9] border-dotted">Edit</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {
                                            team.length > 0 && team.map((member, index) => (
                                                <tr key={index} className="text-center border-b-[2px] border-[#D9D9D9] border-dotted text-[#6B6B6B] font-ubuntu h-[85px] ">
                                                    <td className="p-3 top-3 flex justify-center items-center relative ">
                                                        <img src={`https://tattoo.shellcode.cloud${member.avatar}`} alt="" className="rounded-full w-[46px] aspect-square mt-2 " />
                                                    </td>
                                                    <td className="p-3 whitespace-normal ">{member.name}</td>
                                                    <td className="p-3 whitespace-normal">{member.designation}</td>
                                                    <td className="p-3 whitespace-normal">{member.bankDetails.branch}</td>

                                                    <Link to={`/admin/team/${member.id}`}>

                                                        <td className="flex items-center justify-center mb-10  ">
                                                            <img
                                                                className="cursor-pointer"
                                                                src="/images/eye.png"
                                                                alt=""
                                                            />

                                                        </td>
                                                    </Link>
                                                    <td className="p-3 pl-16">
                                                        <Link to={`/admin/edit-team/${member.id}`}>
                                                            <img src="/images/edit.png" alt="" />

                                                        </Link>
                                                    </td>

                                                </tr>
                                            ))
                                        }

                                    </tbody>
                                </table>

                            </div>


                            <div className="mt-[12px] flex flex-wrap justify-center gap-6 md:justify-end p-3">

                                <Link to={'/admin/add-team'}>                                <button className="border-[#1B3B36] w-[212px] h-[39px] font-ubuntu text-[14px] leading-[16px] font-[400px] bg-white-A700 text-[#1B3B36]">ADD TEAM</button>
                                </Link>                            </div>
                        </div>
                    </>)
                }




            </div>

        </>

    )
}
