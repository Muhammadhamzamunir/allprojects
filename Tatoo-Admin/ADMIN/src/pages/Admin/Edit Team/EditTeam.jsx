import React, { useState, useRef, useEffect } from 'react'
import { Link, useParams } from 'react-router-dom';
import { FiUpload } from "react-icons/fi";
import toast from 'react-hot-toast';
import { add } from 'lodash';
import { addTeam, UploadFile } from '../../../apis';
import { getBusinesses, getTeamMemberDetail, editTeamMemberDetail } from '../../../apis';
import AuthContext from '../../../contexts/AuthContext';
import { useContext } from 'react';
import { useNavigate } from 'react-router-dom';
export default function EditTeam() {
    const { id } = useParams();
    const { authUser } = useContext(AuthContext)
    const navigate = useNavigate();
    const ProfileInputRef = useRef(null);
    const [Profile, setProfile] = useState(null);
    const [name, setName] = useState("");
    const [email, setEmail] = useState("");
    const [phone, setPhone] = useState('');
    const [designation, setDesignation] = useState('');
    const [address, setAddress] = useState('');
    const [basicSalary, setBasicSalary] = useState('');
    const [advance, setAdvance] = useState('')
    const [upi, setupi] = useState('');
    const [ifsc, setifsc] = useState('');
    const [branch, setBranch] = useState('');
    const [accountNumber, setaccountNumber] = useState('');
    const [businessID, setBusinessID] = useState(null);
    const [allBusiness, setAllBusiness] = useState([])
    const handleIconClick = () => {
        ProfileInputRef.current.click();
    };
    const [newUploadImage, setNewUplaloadimage] = useState(false)

    useEffect(() => {

        const getBusinessesData = async () => {
            const [business, teamMember] = await Promise.all([
                getBusinesses(authUser.user.id)
                , getTeamMemberDetail(id)
            ])
            const { data } = teamMember;

            setBusinessID(data.team.businessId)
            setAllBusiness(business.data.businesses);
            setAddress(data.team.address)
            setEmail(data.team.email);
            setName(data.team.name);
            setPhone(data.team.phone)
            setDesignation(data.team.designation)
            setAdvance(data.team.advance)
            setBasicSalary(data.team.basicSalary)

            setaccountNumber(data.team.bankDetails.accountNumber);
            setifsc(data.team.bankDetails.ifsc);
            setBranch(data.team.bankDetails.branch);
            setupi(data.team.bankDetails.upi);

            setProfile(data.team.avatar)

        }
        getBusinessesData()
    }, [])
    const handleProfileChange = (event) => {
        const file = event.target.files[0];
        setNewUplaloadimage(true);
        setProfile(file);
    };

    const handleSave = async () => {
        if (!Profile || !name || !email || !phone || !designation || !address || !businessID || !basicSalary || !advance || !accountNumber || !ifsc || !branch || !upi) {
            toast.error("Please fill out all fields and Upload Images.");
            return;
        }

        const tr = toast.loading("Submitting....")
        var avatarUpload;
        if (newUploadImage) {
            const avatarFormData = new FormData();
            avatarFormData.append('file', Profile);

            avatarUpload = await UploadFile(avatarFormData);
        }


        const obj = {
            adminId: authUser.user.id,
            avatar: !newUploadImage ? Profile : avatarUpload.data.fileUrl,
            name: name,
            email: email,
            phone: phone,
            designation: designation,
            address: address,
            businessId: businessID,
            basicSalary: parseFloat(basicSalary),
            advance: parseFloat(advance),
            bankDetails: {
                accountNumber: accountNumber,
                ifsc: ifsc,
                branch: branch,
                upi: upi
            }
        };

        const { data } = await editTeamMemberDetail(id, obj);

        if (!data.status) {
            toast.error(data.message);
        }

        if (data.status) {
            toast.success(data.message);
            navigate('/admin/view-business')
        }
        toast.remove(tr)
    };



    return (
        <div className='w-full min-h-[100vh] shadow-lg m-3 p-3 md:px-10 text-[#575757] bg-white-A700'>
            <div className='rounded shadow-lg px-5 py-3 md:px-10'>
                <div className="flex items-center  w-full justify-between">
                    <div className="flex gap-4 my-10 px-5">
                        <span>
                            <Link to={"/admin/dashboard"}>
                                <img
                                    src="/images/back_arrow.png"
                                    alt="back"
                                />
                            </Link>
                        </span>
                        <span>Add New Team Member</span>
                    </div>
                </div>
                <div className='flex flex-col gap-y-6  md:flex-row md:justify-between md:gap-16 justify-center'>
                    <div className='flex justify-center'>
                        <div className='flex flex-col justify-center w-[97px]'>
                            <div
                                className="h-[97px] w-[97px] rounded-full mt-5 flex justify-center items-center shadow-xl cursor-pointer bg-[#D9D9D9]"
                                onClick={handleIconClick}
                            >
                                <span>
                                    <FiUpload />
                                </span>
                                <input
                                    type="file"
                                    name="Profile"
                                    multiple={false}
                                    ref={ProfileInputRef}
                                    style={{ display: "none" }}
                                    onChange={handleProfileChange}
                                    required
                                />
                            </div>
                            <p className='text-center text-[12px] font-ubuntu mt-1 text-[#575757]'>
                                {!Profile ? "Upload Profile" : !Profile.name ? Profile : Profile.name}
                            </p>
                        </div>
                    </div>

                    <div className='flex flex-col flex-1 gap-y-5 '>
                        <input
                            type="text"
                            name="name"
                            placeholder='NAME SURNAME'
                            className='input-filed shadow-lg mt-2'
                            value={name}
                            onChange={(e) => setName(e.target.value)}
                            required
                        />
                        <div className='flex gap-5 flex-col md:flex-row'>
                            <input
                                type="text"
                                name="email"
                                placeholder='Email'
                                className='input-filed shadow-lg'
                                value={email}
                                onChange={(e) => setEmail(e.target.value)}
                                required
                            />
                            <input
                                type="text"
                                name="phone"
                                placeholder='CONTACT'
                                className='input-filed shadow-lg'
                                value={phone}
                                onChange={(e) => setPhone(e.target.value)}
                                required
                            />
                        </div>
                    </div>
                </div>

                <div className='flex gap-5 mt-9 flex-col md:flex-row'>
                    <input
                        type="text"
                        name="designation"
                        placeholder='DESIGNATION'
                        className='input-filed shadow-lg'
                        value={designation}
                        onChange={(e) => setDesignation(e.target.value)}
                        required
                    />
                    <input
                        type="text"
                        name="address"
                        placeholder='ADDRESS'
                        className='input-filed shadow-lg'
                        value={address}
                        onChange={(e) => setAddress(e.target.value)}
                        required
                    />
                </div>
                <div className='flex gap-5 mt-5 flex-col md:flex-row'>
                    <select
                        id="expenseType"
                        className=" input-filed   w-full   cursor-pointer"
                        value={businessID}
                        onChange={(e) => setBusinessID(e.target.value)}
                        style={{ textAlignLast: 'left' }}
                    >
                        <option value="" disabled>BUSINESS</option>
                        

                        {
                            allBusiness.length > 0 && businessID && allBusiness.map((business) => (<>
                                <option
                                    key={business.id}
                                    value={business.id}
                                    selected={businessID === business.id ? true : false}
                                >
                                    {business.businessName}
                                </option>
                            </>
                            ))
                        }
                  </select>



                </div>
                <div className='flex gap-5 my-24 flex-col md:flex-row'>
                    <input
                        type="number"
                        name="basicSalary"
                        placeholder='BASIC SALARY'
                        className='input-filed shadow-lg'
                        value={basicSalary}
                        onChange={(e) => setBasicSalary(e.target.value)}
                        required
                    />
                    <input
                        type="number"
                        name="advance"
                        placeholder='ADVANCE'
                        className='input-filed shadow-lg'
                        value={advance}
                        onChange={(e) => setAdvance(e.target.value)}
                        required
                    />
                </div>
                <div className="font-ubuntu font-medium text-[18px] uppercase ">
                    <p>bank account details</p>
                </div>
                <div className='flex gap-5 mt-9 flex-col md:flex-row'>
                    <input
                        type="text"
                        name="account"
                        placeholder='ACCOUNT NUMBER'
                        className='input-filed shadow-lg'
                        value={accountNumber}
                        onChange={(e) => setaccountNumber(e.target.value)}
                        required
                    />
                    <input
                        type="text"
                        name="ifsc"
                        placeholder='IFSC'
                        className='input-filed shadow-lg'
                        value={ifsc}
                        onChange={(e) => setifsc(e.target.value)}
                        required
                    />
                </div><div className='flex gap-5 mt-9 flex-col md:flex-row'>
                    <input
                        type="text"
                        name="branch"
                        placeholder='BRANCH'
                        className='input-filed shadow-lg'
                        value={branch}
                        onChange={(e) => setBranch(e.target.value)}
                        required
                    />
                    <input
                        type="text"
                        name="upi"
                        placeholder='UP ID'
                        className='input-filed shadow-lg'
                        value={upi}
                        onChange={(e) => setupi(e.target.value)}
                        required
                    />
                </div>
                <button onClick={handleSave} className='mt-16  w-[200px]  bg-[#1B3B36] p-2  my-8 text-white-A700 text-[16px] font-ubuntu font-[400]'>
                    SAVE
                </button>
            </div>
        </div>
    )
}
