import React, { useRef, useState, useEffect } from "react";
import { Header } from "../../../components";
import { Helmet } from "react-helmet";
import { Link } from "react-router-dom";
import { useContext } from "react";
import AuthContext from "../../../contexts/AuthContext";
import { useNavigate } from "react-router-dom";
import { FiUpload } from "react-icons/fi";
import toast from "react-hot-toast";
import { Toaster } from "react-hot-toast";
import { editTeamMemberDetail, UploadFile, getUserDetail } from "../../../apis";
const EditProfile = () => {

    const { authUser, setAuthUser } = useContext(AuthContext)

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
        if (!authUser.auth) {
            navigate('/auth/login')
        }

    }, [])
    useEffect(() => {

        setBusinessID(authUser.user.adminId)
        setAddress(authUser.user.address)
        setEmail(authUser.user.email);
        setName(authUser.user.name);
        setPhone(authUser.user.phone)
        setDesignation(authUser.user.designation)
        setAdvance(authUser.user.advance)
        setBasicSalary(authUser.user.basicSalary)
        setaccountNumber(authUser.user.bankDetails?.accountNumber);
        setifsc(authUser.user.bankDetails?.ifsc);
        setBranch(authUser.user.bankDetails?.branch);
        setupi(authUser.user.bankDetails?.upi);
        setProfile(authUser.user.avatar)
    }, [authUser])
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
            adminId: authUser.user.adminId,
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
        console.log(obj);

        const { data } = await editTeamMemberDetail(authUser.user.id, obj);

        if (!data.status) {
            toast.error(data.message);
        }

        if (data.status) {
            toast.success(data.message);
            const { data: user } = await getUserDetail(authUser.user.id);
            if (!user.status) throw new Error(user.message);

            setAuthUser({
                ...authUser,
                loading: false,
                auth: true,
                user: user.team,
            });
            navigate('/team/profile/view-profile')
        }
        toast.remove(tr)
    };












    return (
        <>
            <Helmet>
                <title>Edit Profile | Team</title>
            </Helmet>
            <Header />
            <Toaster />
            <div className="w-[100vw] mx-auto p-5 min-h-screen bg-[#efefef]">
                <div className="w-full mx-auto max-w-[90vw] bg-[#1b3b36] min-h-[250px] -z-10"></div>
                <div className="flex md:p-10 flex-col max-w-[80vw] mx-auto justify-between mt-[-200px] md:mt-[-150px] z-10 p-5 bg-white-A700 shadow-lg my-4">
                    <div className="flex flex-col min-h-screen w-full">
                        <div className="p-4">
                            <div className="flex items-center gap-4">
                                <Link to={"/team/profile/view-profile"}>
                                    <img
                                        src="/images/back_arrow.png"
                                        alt="back"
                                    />
                                </Link>
                                <p>Edit Team Member</p>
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
                        {/* <div className="p-4">
                            <div className="w-full">
                                <div className="flex flex-wrap lg:mx-8 items-center w-full">
                                    <div className="flex flex-col gap-3 items-center justify-center">
                                        <div>
                                            <div
                                                className="w-[100px] h-[100px] rounded-full bg-gray-500 flex items-center justify-center cursor-pointer"
                                                onClick={handleUploadImageClick}
                                            >
                                                {!selectedImage ? (
                                                    <img
                                                        src="/images/uploadlogo.png"
                                                        alt="upload profile"
                                                        className="w-[22px] h-[22px] rounded-full"
                                                    />
                                                ) : (
                                                    <img
                                                        src={selectedImage}
                                                        alt="upload profile"
                                                        className="w-full h-full object-cover rounded-full"
                                                    />
                                                )}
                                            </div>
                                            <input
                                                type="file"
                                                ref={fileInputRef}
                                                style={{ display: "none" }}
                                                onChange={handleFileChange}
                                                accept="image/*"
                                            />
                                        </div>
                                        <div>
                                            <p>Upload Profile</p>
                                        </div>
                                    </div>
                                    <div className="w-full lg:max-w-[45vw] mx-auto">
                                        <div className="my-4">
                                            <input
                                                type="text"
                                                className="shadow-xl font-ubuntu border-0 focus:ring-0"
                                                value={name}
                                                onChange={handleInputChange(
                                                    setName
                                                )}
                                                placeholder="Suraj Mahadik"
                                            />
                                        </div>
                                        <div className="lg:flex gap-3 my-4">
                                            <input
                                                placeholder="dummyemail@gmail.com"
                                                type="text"
                                                className="shadow-xl my-4 font-ubuntu border-0 focus:ring-0"
                                                value={email}
                                                onChange={handleInputChange(
                                                    setEmail
                                                )}
                                            />
                                            <input
                                                placeholder="+91 0987654321"
                                                type="text"
                                                className="shadow-xl my-4 font-ubuntu border-0 focus:ring-0"
                                                value={phone}
                                                onChange={handleInputChange(
                                                    setPhone
                                                )}
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div className="my-10">
                                    <div className="grid grid-cols-1 lg:grid-cols-2 w-full gap-4 mx-2">
                                        <p
                                            contentEditable="true"
                                            className="flex items-center shadow-xl font-ubuntu border-0 focus:ring-0 p-2 h-[50px]"
                                            onBlur={(e) =>
                                                setDesignation(
                                                    e.target.innerText
                                                )
                                            }
                                        >
                                            {designation}
                                        </p>
                                        <p
                                            contentEditable="true"
                                            className="flex items-center shadow-xl font-ubuntu border-0 focus:ring-0 p-2 h-[50px]"
                                            onBlur={(e) =>
                                                setAddress(e.target.innerText)
                                            }
                                        >
                                            {address}
                                        </p>
                                    </div>
                                    <div className="grid grid-cols-1 lg:grid-cols-2 w-full gap-4 mx-2 my-4">
                                        <div className="flex items-center justify-between font-ubuntu border-0 focus:ring-0 p-2 h-[50px] shadow-xl">
                                            <p>Rilax salon - pimpri</p>
                                            <img
                                                src="/images/downarrow.png"
                                                alt="downarrow"
                                            />
                                        </div>
                                    </div>
                                     <div className="grid grid-cols-1 lg:grid-cols-2 w-full gap-4 mx-2">
                                        <p
                                            contentEditable="true"
                                            className="flex items-center shadow-xl font-ubuntu border-0 focus:ring-0 p-2 h-[50px]"
                                            onBlur={(e) =>
                                                setDesignation(
                                                    e.target.innerText
                                                )
                                            }
                                        >
                                            Hair Cut
                                        </p>
                                        <p
                                            contentEditable="true"
                                            className="flex items-center shadow-xl font-ubuntu border-0 focus:ring-0 p-2 h-[50px]"
                                            onBlur={(e) =>
                                                setDesignation(
                                                    e.target.innerText
                                                )
                                            }
                                        >
                                            Hair Spa
                                        </p>
                                        <p
                                            contentEditable="true"
                                            className="flex items-center shadow-xl font-ubuntu border-0 focus:ring-0 p-2 h-[50px]"
                                            onBlur={(e) =>
                                                setDesignation(
                                                    e.target.innerText
                                                )
                                            }
                                        >
                                            Hair Cut
                                        </p>
                                        <p
                                            contentEditable="true"
                                            className="flex items-center shadow-xl font-ubuntu border-0 focus:ring-0 p-2 h-[50px]"
                                            onBlur={(e) =>
                                                setDesignation(
                                                    e.target.innerText
                                                )
                                            }
                                        >
                                            Hair Spa
                                        </p>
                                        { (
                                            <p
                                                contentEditable="true"
                                                className="flex items-center shadow-xl font-ubuntu border-0 focus:ring-0 p-2 h-[50px]"
                                                onBlur={(e) =>
                                                    setDesignation(
                                                        e.target.innerText
                                                    )
                                                }
                                            >
                                                Hair Spa
                                            </p>
                                        )}
                                    </div>
                                    <div
                                        onClick={handleAddService}
                                        className="mx-2 flex justify-end my-4"
                                    >
                                        <p className="font-ubuntu text-[#407BFF] hover:underline cursor-pointer">
                                            ADD MORE SERVICE
                                        </p>
                                    </div> 
                                    <div className="grid grid-cols-1 lg:grid-cols-2 w-full gap-4 mx-2">
                                        {services.map((service, index) => (
                                            <p
                                                key={index}
                                                contentEditable="true"
                                                className="flex items-center shadow-xl font-ubuntu border-0 focus:ring-0 p-2 h-[50px]"
                                                onBlur={(e) =>
                                                    updateService(
                                                        index,
                                                        e.target.innerText
                                                    )
                                                }
                                            >
                                                {service}
                                            </p>
                                        ))}
                                         
                                    </div> 
                                    <div
                                        onClick={addService}
                                        className="mx-2 flex justify-end my-4"
                                    >
                                        <p className="font-ubuntu text-[#407BFF] hover:underline cursor-pointer">
                                            ADD MORE SERVICE
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div className="my-10">
                                <div className="grid grid-cols-1 lg:grid-cols-2 w-full gap-4 mx-2">
                                    <p
                                        contentEditable="true"
                                        className="flex items-center shadow-xl font-ubuntu border-0 focus:ring-0 p-2 h-[50px]"
                                        onBlur={(e) =>
                                            setSalary(e.target.innerText)
                                        }
                                    >
                                        {salary}
                                    </p>
                                    <p
                                        contentEditable="true"
                                        className="flex items-center shadow-xl font-ubuntu border-0 focus:ring-0 p-2 h-[50px]"
                                        onBlur={(e) =>
                                            setRate(e.target.innerText)
                                        }
                                    >
                                        {rate}
                                    </p>
                                </div>
                            </div>
                            <BankDetailsSection
                                accountNumber={accountNumber}
                                confirmAccountNumber={confirmAccountNumber}
                                branch={branch}
                                upiId={upiId}
                                onAccountNumberChange={handleInputChange(
                                    setAccountNumber
                                )}
                                onConfirmAccountNumberChange={handleInputChange(
                                    setConfirmAccountNumber
                                )}
                                onBranchChange={handleInputChange(setBranch)}
                                onUpiIdChange={handleInputChange(setUpiId)}
                            />
                            <div className="my-4 mx-2">
                                <button
                                    className="bg-[#1b3b36] text-white-A700 w-[192px]"
                                    onClick={handleSave}
                                >
                                    Save
                                </button>
                            </div>
                        </div> */}
                    </div>
                </div>
            </div>
        </>
    );
};

export default EditProfile;

function BankDetailsSection({
    accountNumber,
    confirmAccountNumber,
    branch,
    upiId,
    onAccountNumberChange,
    onConfirmAccountNumberChange,
    onBranchChange,
    onUpiIdChange,
}) {
    return (
        <div className="flex flex-col p-4 border-t border-gray-200">
            <h3 className=" my-4">Bank Account Details</h3>
            <div>
                <div className="grid grid-cols-1 lg:grid-cols-2 w-full gap-6 ">
                    <input
                        type="text"
                        className="flex items-center shadow-xl font-ubuntu border-0 focus:ring-0 p-2 h-[50px]"
                        value={accountNumber}
                        onChange={onAccountNumberChange}
                    />
                    <input
                        type="text"
                        className="flex items-center shadow-xl font-ubuntu border-0 focus:ring-0 p-2 h-[50px]"
                        value={confirmAccountNumber}
                        onChange={onConfirmAccountNumberChange}
                    />
                    <input
                        type="text"
                        className="flex items-center shadow-xl font-ubuntu border-0 focus:ring-0 p-2 h-[50px]"
                        value={branch}
                        onChange={onBranchChange}
                    />
                    <input
                        type="text"
                        className="flex items-center shadow-xl font-ubuntu border-0 focus:ring-0 p-2 h-[50px]"
                        value={upiId}
                        onChange={onUpiIdChange}
                    />
                </div>
            </div>
        </div>
    );
}
