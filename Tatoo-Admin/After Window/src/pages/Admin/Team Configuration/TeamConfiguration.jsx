import React, { useState, useEffect } from 'react'
import { Link } from 'react-router-dom'
import { useContext } from 'react';
import AuthContext from "../../../contexts/AuthContext";
import toast from 'react-hot-toast';
import { getBusinesses } from '../../../apis';
import { getTeamConfiguration } from '../../../apis';
import { createTeamConfiguration } from '../../../apis';
import { updateTeamConfiguration } from '../../../apis';
import { getTeamOfBusiness } from '../../../apis';
export default function TeamConfiguration() {
    const { authUser } = useContext(AuthContext)
    const [forTeam, setForteam] = useState('all');
    const [businessID, setBusinessID] = useState();
    const [teamIds, setTeamIds] = useState([]);
    const [workingDays, setworkingDays] = useState(null);
    const [workingHours, setworkingHours] = useState(null);
    const [totalPaidLeaves, settotalPaidLeaves] = useState(null);
    const [totalSickLeaves, settotalSickLeaves] = useState(null);
    const [totalEarnedLeaves, settotalEarnedLeaves] = useState(null);
    const [businessConfigurations, setBusinessConfigurations] = useState([]);
    const [allBusiness, setAllBusiness] = useState([]);
    const [teams, setTeams] = useState([]);
    const [updateID, setUpdateID] = useState(null)
    const [filteredConfiguration, setfilteredConfiguration] = useState([])
    const onForTeamChangeValue = (e) => {
        setTeamIds([])
        setForteam(e.target.value);

    }
    useEffect(() => {
        
        getData();
    }, [authUser])
    const getData = async () => {
        const { data } = await getBusinesses(authUser.user.id)
        setAllBusiness(data.businesses)
        const configurationPromises = data.businesses.map(async (business) => {
            const response = await getTeamConfiguration(authUser.user.id, business.id);
            return { businessId: business.id, businessName: business.businessName, teamConfiguration: response.data.teamConfigurations };
        });
        const configurations = await Promise.all(configurationPromises);
        const validConfigurations = configurations.filter(config => config.teamConfiguration.length > 0);
       
        setBusinessConfigurations(validConfigurations);
        setfilteredConfiguration(validConfigurations)
    }
    useEffect(() => {
        window.scrollTo(0, 0);
    }, []);
    useEffect(() => {
        const fetchTeamConfigBYBusiness = async () => {
            const { data } = await getTeamConfiguration(authUser.user.id, businessID)
            const filtered = data?.teamConfigurations.find((config) => config.forTeam === forTeam)
            if (filtered) {
                setUpdateID(filtered.id)
                setTeamIds(filtered.teamIds);
                setworkingDays(filtered.workingDays);
                setworkingHours(filtered.workingHours);
                settotalPaidLeaves(filtered.totalPaidLeaves);
                settotalSickLeaves(filtered.totalSickLeaves);
                settotalEarnedLeaves(filtered.totalEarnedLeaves)
            } else {
                setUpdateID(null)
                setTeamIds([]);
                setworkingDays(0);
                setworkingHours("0");
                settotalPaidLeaves(0);
                settotalSickLeaves(0);
                settotalEarnedLeaves(0)
                setTeams([])
            }

            if (forTeam === 'specific') {
                const { data } = await getTeamOfBusiness(businessID);
                setTeams(data.teams)
            }
        }

        fetchTeamConfigBYBusiness();
    }, [businessID, forTeam])


    const saveConfig = async () => {
        if (!businessID) {
            return toast.error("Please Select Business")
        } else if (parseInt(workingDays) <= 0 || parseInt(totalPaidLeaves) <= 0 || parseInt(totalSickLeaves) <= 0 || parseInt(totalEarnedLeaves) <= 0) {
            return toast.error('All fileds must greater then 0')

        }
        const obj = {
            "adminId": authUser.user.id,
            "forTeam": forTeam,
            "teamIds": teamIds,
            "businessId": parseInt(businessID),
            "workingDays": parseInt(workingDays) || 0,
            "workingHours": workingHours || "0",
            "totalPaidLeaves": parseInt(totalPaidLeaves) || 0,
            "totalSickLeaves": parseInt(totalSickLeaves) || 0,
            "totalEarnedLeaves": parseInt(totalEarnedLeaves) || 0
        }
        console.log(obj);
        try {
            if (updateID) {
                const { data: update } = await updateTeamConfiguration(updateID, obj)
                if (!update.status) return toast.error(update.message)
                toast.success(update.message)
               
                getData();
            } else {

                const { data: add } = await createTeamConfiguration(obj)
                if (!add.status) return toast.error(add.message)
                toast.success(add.message)
                setworkingDays(0);
                setworkingHours("0");
                settotalPaidLeaves(0);
                settotalSickLeaves(0);
                settotalEarnedLeaves(0)
                getData();

            }
        } catch (error) {

            toast.error(error?.response?.data?.message);
        }
    }
    const handleSpecificTeamSelect = (id) => {
        setTeamIds(prevIds => {
            if (prevIds.includes(id)) {

                return prevIds.filter(teamId => teamId !== id);
            } else {

                return [...prevIds, id];
            }
        });
    };
    const handleSearch = (e) => {
        
        if (e.target.value == '') {
            setfilteredConfiguration(businessConfigurations)
        } else {
            const filtered = businessConfigurations.filter(business => business.businessName.toLowerCase().includes(e.target.value.toLowerCase()));
            setfilteredConfiguration(filtered)

        }
    }
    return (
        <div className='w-full min-h-[100vh] shadow-lg m-3 p-3 md:px-10 text-[#575757] bg-white-A700'>

            <div className="flex items-center w-full justify-between">
                <div className="flex gap-4 my-10 px-2">
                    <span>
                        <Link to={"/admin/view-business"}>
                            <img
                                src="/images/back_arrow.png"
                                alt="back"
                            />
                        </Link>
                    </span>
                    <span>Add business details</span>
                </div>
            </div>



            <p className="font-ubuntu px-5 font-medium text-[18px] uppercase mb-2">set attendance preferences</p>

            <div className='bg-[#F7F7F7] p-6 min-h-64'>
                <div onChange={onForTeamChangeValue}>
                    <input checked={forTeam === "all"} type="radio" className='p-2  md:ml-4 rounded shadow-lg ' name="forteam" value="all" /><span className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400] mr-4 ml-1'>FOR ALL TEAM</span>
                    <input type="radio" className='p-2  rounded shadow-lg' name="forteam" value="freelancers" /><span className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400] mr-4 ml-1'>For Freelancers</span>
                    <input type="radio" className='p-2 rounded shadow-lg' name="forteam" value="specific" /> <span className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400] mr-4 ml-1'>For Specific team</span>
                </div>

                {
                    forTeam === "specific" && (
                        <div className='flex flex-wrap gap-3 my-4 mt-8' >
                            {teams.length > 0 ?
                                teams.map((team, index) => (

                                    <div>
                                        <input key={index} type="checkbox" className='p-2  md:ml-4 rounded shadow-lg ' value={team.id} checked={teamIds.includes(team.id)} onChange={() => handleSpecificTeamSelect(team.id)} /><span className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400] mr-4 ml-1'>{team.name}</span>

                                    </div>
                                ))
                                :
                                <p className='text-red-700 ml-4 '>NO TEAM MEMBER</p>
                            }

                        </div>

                    )
                }


                {
                    forTeam === 'specific' && teams.length <= 0 ? ("") : (<>


                        <div className='flex gap-5 flex-col p-3 mt-6 md:flex-row'>
                            <div className='flex flex-1 flex-col gap-2'>
                                <p className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400] mr-4 ml-1'>select busines</p>
                                <select
                                    id="expenseType"
                                    className=" input-filed w-full   cursor-pointer"
                                    value={businessID}
                                    onChange={(e) => {

                                        setBusinessID(e.target.value)
                                    }}
                                    style={{ textAlignLast: 'left' }}
                                >
                                    <option disabled selected> Select Business</option>



                                    {
                                        allBusiness.length > 0 && allBusiness.map((business, index) => (

                                            <option key={index} value={business.id}>{business.businessName}</option>
                                        ))
                                    }
                                </select>
                            </div>



                            <div className='flex flex-1 flex-col gap-2'>
                                <p className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400] mr-4 ml-1'>Total number of working days</p>
                                <input type="number" className='input-filed' value={workingDays} onChange={(e) => setworkingDays((e.target.value))} />
                            </div>
                            <div className='flex flex-1 flex-col gap-2'>
                                <p className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400] mr-4 ml-1'>Total number of working Hours</p>
                                <input type="number" className='input-filed' value={workingHours} onChange={(e) => setworkingHours((e.target.value))} />
                            </div>


                        </div>
                        <div className='flex gap-5 flex-col p-3 mt-4 md:flex-row'>
                            <div className='flex flex-1 flex-col gap-2'>
                                <p className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400] mr-4 ml-1'>Total number of Paid Leaves</p>
                                <input type="number" className='input-filed' value={totalPaidLeaves} onChange={(e) => settotalPaidLeaves((e.target.value))} />
                            </div>
                            <div className='flex flex-1 flex-col gap-2'>
                                <p className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400] mr-4 ml-1'>Total number of Sick Leaves</p>
                                <input type="number" className='input-filed' value={totalSickLeaves} onChange={(e) => settotalSickLeaves((e.target.value))} />
                            </div>
                            <div className='flex flex-1 flex-col gap-2'>
                                <p className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400] mr-4 ml-1'>Total number of Earned Leaves</p>
                                <input type="number" className='input-filed' value={totalEarnedLeaves} onChange={(e) => settotalEarnedLeaves((e.target.value))} />
                            </div>

                        </div>
                        <div className='flex justify-end mt-6 mr-3'>
                            <button onClick={saveConfig} className='   bg-[#1B3B36] p-2 px-16  mb-3 text-white-A700 uppercase text-[16px] font-ubuntu font-[400]'>
                                Save
                            </button>
                        </div></>)
                }
            </div>

            {/* <div className='p-2 mt-8 gap-8 gap-y-8 flex flex-col md:flex-row'>
                <div>
                    <p className="font-ubuntu  font-medium text-[14px] uppercase mb-2">attendance preferences for all team</p>
                    <table className='mt-2 border px-5'>
                        <tr className=''>
                            <td className='border-[3px] p-3'>
                                <p className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400] '>Total number of working days</p>
                            </td>
                            <td className='border-[3px] p-3'>
                                1000
                            </td>
                        </tr>
                        <tr className=''>
                            <td className='border-[3px] p-3'>
                                <p className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400] '>Total working hours</p>
                            </td>
                            <td className='border-[3px] p-3'>
                                10 HOURS 00 MIN
                            </td>
                        </tr>
                        <tr className=''>
                            <td className='border-[3px] p-3'>
                                <p className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400]  '>Total number of  Paid leaves</p>
                            </td>
                            <td className='border-[3px] p-3'>
                                1000
                            </td>
                        </tr>
                        <tr className=''>
                            <td className='border-[3px] p-3'>
                                <p className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400] '>Total number of sick leaves</p>
                            </td>
                            <td className='border-[3px] p-3'>
                                1000
                            </td>
                        </tr>
                        <tr className=''>
                            <td className='border-[3px] p-3'>
                                <p className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400] '>Total number of Earned leaves</p>
                            </td>
                            <td className='border-[3px] p-3'>
                                1000
                            </td>
                        </tr>
                    </table>
                </div>
                <div>
                    <p className="font-ubuntu  font-medium text-[14px] uppercase mb-2">attendance preferences for all team</p>
                    <table className='mt-2 border px-5'>
                        <tr className=''>
                            <td className='border-[3px] p-3'>
                                <p className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400] '>Total number of working days</p>
                            </td>
                            <td className='border-[3px] p-3'>
                                1000
                            </td>
                        </tr>
                        <tr className=''>
                            <td className='border-[3px] p-3'>
                                <p className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400] '>Total working hours</p>
                            </td>
                            <td className='border-[3px] p-3'>
                                10 HOURS 00 MIN
                            </td>
                        </tr>
                        <tr className=''>
                            <td className='border-[3px] p-3'>
                                <p className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400] '>Total number of  Paid leaves</p>
                            </td>
                            <td className='border-[3px] p-3'>
                                1000
                            </td>
                        </tr>
                        <tr className=''>
                            <td className='border-[3px] p-3'>
                                <p className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400] '>Total number of sick leaves</p>
                            </td>
                            <td className='border-[3px] p-3'>
                                1000
                            </td>
                        </tr>
                        <tr className=''>
                            <td className='border-[3px] p-3'>
                                <p className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400] '>Total number of Earned leaves</p>
                            </td>
                            <td className='border-[3px] p-3'>
                                1000
                            </td>
                        </tr>
                    </table>
                </div>

            </div> */}
            <div className='mt-16'>
                <p className="font-ubuntu  font-medium text-[14px] uppercase mb-2">attendance preferences for business</p>

                <div className="relative flex items-center mb-12  mx-1 w-3/4">
                    <input
                        type="search"
                        name="search"
                        placeholder="Search By Business"
                        onChange={handleSearch}
                        className=" w-full lg:min-w-[450px]  placeholder:text-[#575757]  rounded-md px-12 py-2 border border-gray-300 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500"
                    />
                    <img
                        src="/images/serach-icon.png"
                        alt="Search icon"
                        className="absolute left-4  h-5 w-5 text-gray-400"
                    />
                </div>
                <div className='grid md:grid-cols-2 grid-cols-1 gap-4 mb-16'>
                    {filteredConfiguration.length>0 ?
                    
                        filteredConfiguration.map((config, index) => (
                            <div className=' ' key={index}>
                                <p className="font-ubuntu mt-6  font-medium text-[16px] leading-4 uppercase mb-8 ">{config.businessName}</p>

                                {
                                    config.teamConfiguration.map((item, index) => (
                                        <div key={index} >
                                            <p className="font-ubuntu  font-medium text-[14px] uppercase mb-2">attendance preferences for {item.forTeam}</p>
                                            <table className='mt-2 border px-5  '>
                                                <tr className=''>
                                                    <td className='border-[3px] p-3  py-5 md:w-[70%]'>
                                                        <p className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400]  '>Total number of working days</p>
                                                    </td>
                                                    <td className='border-[3px] p-3  py-5'>
                                                        {item.workingDays}
                                                    </td>
                                                </tr>
                                                <tr className=''>
                                                    <td className='border-[3px] p-3  py-5'>
                                                        <p className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400] '>Total working hours</p>
                                                    </td>
                                                    <td className='border-[3px] p-3  py-5'>
                                                       {item.workingHours}  
                                                    </td>
                                                </tr>
                                                <tr className=''>
                                                    <td className='border-[3px] p-3  py-5'>
                                                        <p className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400]  '>Total number of  Paid leaves</p>
                                                    </td>
                                                    <td className='border-[3px] p-3  py-5'>
                                                        {item.totalPaidLeaves}
                                                    </td>
                                                </tr>
                                                <tr className=''>
                                                    <td className='border-[3px] p-3  py-5'>
                                                        <p className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400] '>Total number of sick leaves</p>
                                                    </td>
                                                    <td className='border-[3px] p-3  py-5'>
                                                        {item.totalSickLeaves}
                                                    </td>
                                                </tr>
                                                <tr className=''>
                                                    <td className='border-[3px] p-3  py-5'>
                                                        <p className='font-ubuntu uppercase text-[14px] leading-[16.09px] text-[#575757] font-[400] '>Total number of Earned leaves</p>
                                                    </td>
                                                    <td className='border-[3px] p-3  py-5'>
                                                        {item.totalEarnedLeaves}
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    ))
                                }
                            </div>
                        )):(<p className='text-red-500 text-center text-[20px]'>NO RECORD FOUND</p>)
                    }
                </div>
            </div>

        </div>
    )
}
