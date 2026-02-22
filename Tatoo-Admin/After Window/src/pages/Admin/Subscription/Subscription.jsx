import React, { useEffect } from "react";
import { useState, useRef } from "react";
import { Helmet } from 'react-helmet';
import AuthContext from "../../../contexts/AuthContext";
import { useContext } from "react";
import { FiDownload } from "react-icons/fi";
import { getAdminDetail, getPlans, upgradePlan } from "../../../apis";
import { Link } from "react-router-dom";
import toast from "react-hot-toast";

export default function Subscription() {
    const { authUser } = useContext(AuthContext)
    const [businesses, setBusiness] = useState([]);
    const [plan, setplan] = useState(null)
    const [plans, setPlans] = useState([])
    const [subscriptions, setsubscriptions] = useState(null)
    useEffect(() => {
        const getadminDetails = async () => {
            const { data } = await getAdminDetail(authUser.user.id)
            setBusiness(data.businesses);
            setplan(data.plan)
            setsubscriptions(data.subscriptions);
            const response = await getPlans();
            if (response.data?.status) {
                setPlans(response.data.plans);
            }
        }
        getadminDetails()
    }, [])

    const scrollToPercentage = (percentage) => {
        const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrollAmount = scrollHeight * (percentage / 100);
        window.scrollTo({
            top: scrollAmount,
            behavior: 'smooth'
        });
    };

    const handleSelectPlanButtonCLicked = async (id) => {
        const tr = toast.loading("Requesting....")
        const obj = {
            "planId": id,
            "adminId": authUser.user.id
        }
        const { data } = await upgradePlan(obj);
        if (!data.status) return toast.error(data.message)
        toast.remove(tr)
        toast.success(data.message);

    }
    useEffect(() => {
        window.scrollTo(0, 0);
    }, []);
    return (
        <>
            <Helmet>
                <title>Subscription</title>
            </Helmet>
            {/* <Header Plans={Plans} /> */}

            <div className="  bg-white-A700 pb-4">
                <div className='flex gap-5 p-1 justify-center  flex-col md:flex-row'>
                    <div className="md:w-[57%] p-1 space-y-6 mt-3">
                        <div className="flex justify-between items-center">
                            <h1 className="text-2xl font-ubuntu  ">Business Added</h1>
                            <Link to={'/admin/add-business'}> <button className=" text-white px-4 py-2 rounded  font-ubuntu shadow-lg border-[#1B3B36] ">ADD NEW BUSINESS</button></Link>
                        </div>

                        <div>
                            <ul className="space-y-4">
                                {
                                    businesses.length > 0 ? (
                                        businesses.map((business) => (
                                            <li className="flex justify-between  items-center py-2 font-ubuntu ">
                                                <span>{business.businessName}</span>
                                                <Link to={`/admin/business/${business.id}`}>
                                                    <button className="bg-[#1a3a36] text-white py-2 px-4 text-white-A700 w-[140px] font-ubuntu  font-[400]">
                                                        VIEW DETAILS
                                                    </button></Link>
                                            </li>

                                        ))
                                    ) : (<p class="mt-10 text-red-900">NO BUSINESS FOUND</p>)
                                }

                            </ul>

                        </div>
                    </div>
                    {plan &&
                        <div className="profile w-[80%] md:w-[42%] h-[600px] lg:w-[31%] my-3  bg-white-A700 z-10 border-[1px] ">
                            <div className="md:p-2 md:py-12 py-10 shadow-lg">
                                <div className="text-center font-[500] text-lg bg-[#1a3a36] p-2 md:p-5 mx-6 text-white-A700">{plan.name} {plan.price} /-</div>

                                <ul className="list-disc list-inside text-left pl-6 mt-4">
                                    {
                                        plan.benefits.map((benefit, index) => (
                                            <li key={index} className='py-3'>{benefit.message} </li>
                                        ))
                                    }
                                </ul>
                                <div className=" flex justify-between mt-6 px-3 text-center font-[400] text-sm bg-[#1a3a36] p-3  text-white-A700 mb-3">
                                    <span className="text-white-A700">Start Date</span>
                                    <span className="text-white-A700">{new Date(subscriptions?.startDate).toLocaleDateString()}</span>
                                </div>
                                <div className=" flex px-3  justify-between text-center font-[400] text-sm bg-[#1a3a36] p-3 text-white-A700">
                                    <span className="text-white-A700">End Date</span>
                                    <span className="text-white-A700">{new Date(subscriptions?.endDate).toLocaleDateString()}</span>
                                </div>
                                <div className='flex px-3  justify-around mt-6 m-4 font-ubuntu'>
                                    <img src="/images/pdf.png" alt="" className=" w-[19px]" />
                                    <span>INVOICE</span>
                                    <a href={`https://tattoo.shellcode.cloud/${subscriptions?.invoice}`} target="blank" download> <span><FiDownload /></span></a>
                                </div>
                                <div className="flex justify-center mt-16 md:mt-20">
                                    <button className=" text-white py-2 px-4 rounded shadow-xl w-[200px] font-ubuntu font-[400]" onClick={() => scrollToPercentage(70)}>UPGRADE PLANS</button>
                                </div>
                            </div>
                        </div>}
                </div>

                <div className="flex justify-center">
                    <div className=" h-[251px] z-0 mt-[38px]"></div>
                </div>
                <div className="flex flex-wrap justify-center gap-5 md:px-0 lg:px-0  mt-[-200px]">
                    {
                        plans.length > 0 ? (
                            plans.map((plan, index) =>

                            (
                                <div key={index} className="profile w-[80%] md:w-[40%] lg:w-[31%] my-3  bg-white-A700 z-10 border-[1px] shadow-lg">
                                    <div className="md:p-2 md:py-12 py-10">
                                        <div className="text-center font-[500] text-lg bg-[#1a3a36] p-4 md:p-5 mx-12 text-white-A700">{plan.name}</div>
                                        <div className="text-center text-4xl my-12 md:my-12 font-semibold">{plan.price} /-</div>
                                        <ul className="list-disc list-inside text-left pl-6">
                                            {
                                                plan.benefits.map((benefit, index) => (
                                                    <li key={index} className='py-3'>{benefit.message} </li>
                                                ))
                                            }

                                        </ul>
                                        <div className="flex justify-center mt-16 md:mt-20" onClick={() => { handleSelectPlanButtonCLicked(plan.id) }}>
                                            <button className="bg-[#1a3a36] text-white py-2 px-4 rounded text-white-A700 w-[150px] font-[500]">BUY NOW</button>
                                        </div>
                                    </div>
                                </div>
                            )

                            )
                        ) : (<h2 className="text-center"> We Are Loading Plans</h2>

                        )
                    }



                </div>
            </div>
        </>
    );
}