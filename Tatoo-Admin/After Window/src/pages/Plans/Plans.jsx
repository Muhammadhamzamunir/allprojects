import React, { useState, useEffect } from 'react';
import { Helmet } from 'react-helmet';
import { Header } from '../../components';
import { getPlans } from '../../apis';
import { useNavigate } from 'react-router-dom';

export default function Plans() {
    const [plans, setPlans] = useState([])
    const navigate = useNavigate()
    useEffect(() => {
        const getData = async () => {
            const user = JSON.parse(localStorage.getItem('unregistered_user'))
            if(!user){
                navigate('/auth/login');
            }
            const { data } = await getPlans();
            if (data?.status) {
                setPlans(data.plans);
            }
        }
        getData();
    }, [])

    const handleSelectPlanButtonCLicked=(id)=>{
         const data = JSON.parse(localStorage.getItem('unregistered_user'))
         let newData = {...data, selectedPlan:id}
          localStorage.setItem('unregistered_user', JSON.stringify(newData));
          navigate('/auth/complete-profile')
         

    }
    return (
        <>
            <Helmet>
                <title>Plans</title>
            </Helmet>
            <Header Plans={Plans} />
            <div className="w-[100vw] min-h-[100vh] bg-[#efefef] pb-4">
                <div className="flex justify-center">
                    <div className="w-[90vw] h-[251px] bg-[#1a3a36] z-0 mt-[38px]"></div>
                </div>
                <div className="flex flex-wrap justify-center gap-5 md:px-0 lg:px-20  mt-[-200px]">

                    {
                        plans.length > 0 ? (
                            plans.map((plan, index) =>

                            (
                                <div key={index} className="profile w-[80%] md:w-[40%] lg:w-[31%] my-3  bg-white-A700 z-10 border-[1px] shadow-lg">
                                    <div  className="md:p-4 md:py-12 py-10">
                                        <div className="text-center font-[500] text-lg bg-[#1a3a36] p-4 md:p-5 mx-12 text-white-A700">{plan.name}</div>
                                        <div className="text-center text-4xl my-12 md:my-16 font-semibold">{plan.price} /-</div>
                                        <ul className="list-disc list-inside text-left pl-6">
                                            {
                                                plan.benefits.map((benefit, index) => (
                                                    <li key={index} className='py-3'>{benefit.message} </li>
                                                ))
                                            }

                                        </ul>
                                        <div className="flex justify-center mt-16 md:mt-20" onClick={()=>{handleSelectPlanButtonCLicked(plan.id)}}>
                                            <button className="bg-[#1a3a36] text-white py-2 px-4 rounded text-white-A700 w-[150px] font-[500]">BUY NOW</button>
                                        </div>
                                    </div>
                                </div>
                            )

                            )
                        ) : (<h1 className="text-center"> We Are Loading Data</h1>

                        )
                    }



                </div>
            </div>
        </>
    );
}
