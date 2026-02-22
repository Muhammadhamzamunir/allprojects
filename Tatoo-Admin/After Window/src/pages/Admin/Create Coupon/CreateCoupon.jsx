
import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { getCoupon, createCoupon, deleteCoupon, updateCoupon } from '../../../apis';
import { PageLoader } from "../../../components";
import { useContext } from 'react';
import AuthContext from '../../../contexts/AuthContext';
import toast from 'react-hot-toast';

const CreateCoupon = () => {
    const [isModalOpen, setIsModalOpen] = useState(false);
    const { authUser } = useContext(AuthContext);
    const [coupons, setCoupons] = useState([]);
    const [loading, setLoading] = useState(true);
    const [editMode, setEditMode] = useState(false);
    const [editCouponId, setEditCouponId] = useState(null);

    const [couponType, setCouponType] = useState('customer');
    const [code, setCode] = useState('');
    const [description, setDescription] = useState('');
    const [service, setService] = useState('');
    const [discountType, setDiscountType] = useState('percentage');
    const [discount, setDiscount] = useState('');
    const [qty, setQty] = useState('');
    const [expireAt, setExpireAt] = useState('');
    useEffect(() => {
        window.scrollTo(0, 0);
    }, []);
    useEffect(() => {
        getData();
    }, []);

    const getData = async () => {
        const { data } = await getCoupon(authUser.user.id);
        setCoupons(data.coupons.sort((a, b) => b.id - a.id));
        setLoading(false);
    };

    const openModal = () => {
        setEditMode(false);
        setIsModalOpen(true);
    };

    const closeModal = () => setIsModalOpen(false);

    const loadCouponData = (coupon) => {
        setCouponType(coupon.couponType);
        setCode(coupon.code);
        setDescription(coupon.description);
        setService(coupon.service);
        setDiscountType(coupon.discountType);
        setDiscount(coupon.discount);
        setQty(coupon.qty);
        setExpireAt(coupon.expireAt);
        setEditCouponId(coupon.id);
        setEditMode(true);
        setIsModalOpen(true);
    };

    const validateForm = () => {
        return (
            code &&
            description &&
            service &&
            discount &&
            qty &&
            expireAt
        );
    };

    const handleSave = async () => {
        if (validateForm()) {
            const tr = toast.loading("Submitting...");
            try {
                const coupon = {
                    adminId: authUser.user.id,
                    couponType,
                    code,
                    description,
                    service,
                    discountType,
                    discount: parseFloat(discount),
                    qty: parseInt(qty, 10),
                    expireAt
                };
                console.log(coupon);
                if (editMode) {

                    const { data } = await updateCoupon(editCouponId, coupon);
                    toast.success(data.message);
                } else {
                    const { data } = await createCoupon(coupon);
                    toast.success(data.message);
                }

                closeModal();
                resetForm();
                getData();
            } catch (error) {
                toast.error(error.response?.data?.message || "Failed to create/update coupon. Please try again.");
            } finally {
                toast.dismiss(tr);
            }
        } else {
            toast.error("Please fill in all fields.");
        }
    };

    const resetForm = () => {
        setCouponType('customer');
        setCode('');
        setDescription('');
        setService('');
        setDiscountType('percentage');
        setDiscount('');
        setQty('');
        setExpireAt('');
        setEditCouponId(null);
        setEditMode(false);
    };

    const handleDelete = async (couponId) => {
        if (window.confirm("Are you sure you want to delete this coupon?")) {
            const tr = toast.loading("Deleting...");
            try {
                const { data } = await deleteCoupon(couponId);
                toast.success(data.message);
                getData();
            } catch (error) {
                toast.error("Failed to delete coupon. Please try again.");
            } finally {
                toast.dismiss(tr);
            }
        }
    };
    const copyToClipboard = (code) => {
        navigator.clipboard.writeText(code)
            .then(() => {
                toast.success("Coupon code copied to clipboard!");
            })
            .catch((error) => {
                toast.error("Failed to copy coupon code. Please try again.");
            });
    };

    return (
        <div className=' z-0 w-full min-h-[100vh] shadow-lg m-3 p-3 md:px-10 text-[#575757] bg-white-A700'>
            <div className="flex items-center w-full justify-between">
                <div className="flex gap-4 mt-10 px-2">
                    <span>
                        <Link to={"/admin/dashboard"}>
                            <img src="/images/back_arrow.png" alt="back" />
                        </Link>
                    </span>
                    <span>Coupons</span>
                </div>
            </div>
            <div className='flex justify-end'>
                <button onClick={openModal} className='text-[#1B3B36] border-[#1B3B36] border-[2px] p-2 md:w-[212px] uppercase'>Create Coupon</button>
            </div>

            {
                loading ? (
                    <div className='flex justify-center items-center min-h-96'><PageLoader /></div>
                ) : (
                    coupons.length > 0 ? (
                        <div className="my-10 overflow-x-auto m-2 shadow-xl rounded">
                            <table className="min-w-full mx-auto rounded-md overflow-x-auto">
                                <thead>
                                    <tr className="text-center text-[#575757] font-[200] text-[18px] font-ubuntu h-[85px]">
                                        <th scope="col" className="p-3 border-[2px] border-r-0 border-[#D9D9D9] font-[200] w-10">&nbsp;</th>
                                        <th scope="col" className="p-3 border-[2px] border-[#D9D9D9] uppercase border-l-0 w-60">Coupon Code</th>
                                        <th scope="col" className="p-3 border-[2px] border-[#D9D9D9] uppercase">Type</th>
                                        <th scope="col" className="p-3 border-[2px] border-[#D9D9D9] uppercase w-40">Description Services</th>
                                        <th scope="col" className="p-3 border-[2px] border-[#D9D9D9] uppercase">Discount Type</th>
                                        <th scope="col" className="p-3 border-[2px] border-[#D9D9D9] uppercase">Discount </th>
                                        <th scope="col" className="p-3 border-[2px] border-[#D9D9D9] uppercase">Redeem Before Date</th>
                                        <th scope="col" className="p-3 border-[2px] border-[#D9D9D9] uppercase">Total QTY</th>
                                        <th scope="col" className="p-3 border-[2px] border-[#D9D9D9] uppercase">Remaining QTY</th>
                                        <th scope="col" className="p-3 border-[2px] border-[#D9D9D9] uppercase">Service</th>
                                        <th scope="col" className="p-3 border-[2px] border-[#D9D9D9] uppercase">Edit</th>
                                        <th scope="col" className="p-3 border-[2px] border-[#D9D9D9] uppercase">Delete</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {coupons.map((coupon, index) => (
                                        <tr key={index} className="text-center border-[2px] border-[#D9D9D9] text-[#6B6B6B] font-ubuntu h-[85px]">
                                            <td className="p-3">
                                                <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                                                <img
                                                    src="/images/copy.png"
                                                    alt="copy"
                                                    className="cursor-pointer w-6"
                                                    onClick={() => copyToClipboard(coupon.code)}
                                                />
                                            </td>
                                            <td className="p-3 text-[#163ED4] border-[2px] whitespace-nowrap">
                                                {coupon.code}
                                            </td>
                                            <td className="p-3 border-[2px] whitespace-nowrap">{coupon.couponType}</td>
                                            <td className="p-3 border-[2px] whitespace-nowrap">{coupon.description}</td>
                                            <td className="p-3 border-[2px]">{coupon.discountType}</td>
                                            <td className="p-3 border-[2px]">{coupon.discount}</td>
                                            <td className="p-3 border-[2px] whitespace-nowrap">{coupon.expireAt}</td>
                                            <td className="p-3 border-[2px]">{coupon.qty}</td>
                                            <td className="p-3 border-[2px]">{coupon.leftQty}</td>
                                            <td className="p-3 border-[2px]">{coupon.service}</td>
                                            <td className="p-3 border-[2px]">
                                                <img className="cursor-pointer" src="/images/edit.png" alt="edit" onClick={() => loadCouponData(coupon)} />
                                            </td>
                                            <td className="p-3 border-[2px] whitespace-nowrap">
                                                <img className="cursor-pointer" src="/images/delete.png" alt="delete" onClick={() => handleDelete(coupon.id)} />
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    ) : (
                        <p className='text-red-500 text-[20px] font-ubuntu my-36 text-center'>No Coupon Found</p>
                    )
                )
            }

            {isModalOpen && (
                <div className="z-20 fixed inset-0 flex items-center bg-black-900 justify-center bg-black md:mt-16 bg-opacity-50">
                    <div className="bg-white-A700 rounded-lg shadow-lg p-6 w-full max-w-3xl relative m-4">
                        <button onClick={closeModal} className="absolute top-3 right-3 bg-white-A700 hover:border-white-A700">
                            <img src="/images/cross.png" alt="close" />
                        </button>
                        <h2 className="text-xl font-[400] font-ubuntu mb-4">{editMode ? 'Edit Coupon' : 'Create Coupon'}</h2>
                        <div className="flex gap-4 mb-4 mt-5">
                            <label className="flex items-center ml-4">
                                <input
                                    type="radio"
                                    name="couponType"
                                    value="customer"
                                    className="mr-2 shadow-lg rounded"
                                    checked={couponType === 'customer'}
                                    onChange={() => setCouponType('customer')}
                                />
                                Customer Coupon
                            </label>
                            <label className="flex items-center">
                                <input
                                    type="radio"
                                    name="couponType"
                                    value="marketing"
                                    className="mr-2 shadow-lg rounded"
                                    checked={couponType === 'marketing'}
                                    onChange={() => setCouponType('marketing')}
                                />
                                Marketing Coupon
                            </label>
                        </div>
                        <div className="flex flex-col gap-4 my-4 mt-9">
                            <div className="flex gap-5">
                                <span className="text-[16px] font-ubuntu text-[#575757] leading-10 uppercase whitespace-nowrap">Coupon Name / Code</span>
                                <input
                                    type="text"
                                    className="input-filed"
                                    value={code}
                                    onChange={(e) => setCode(e.target.value)}
                                />
                            </div>
                            <div className="grid grid-cols-2 md:grid-cols-4 gap-5 items-center">
                                <span className="text-[16px] font-ubuntu text-[#575757] leading-6 uppercase">Service</span>
                                <input
                                    type="text"
                                    className="input-filed"
                                    value={service}
                                    onChange={(e) => setService(e.target.value)}
                                />
                                <span className="text-[16px] font-ubuntu text-[#575757] leading-6 uppercase">Description</span>
                                <input
                                    type="text"
                                    className="input-filed"
                                    value={description}
                                    onChange={(e) => setDescription(e.target.value)}
                                />
                            </div>
                            <div className="grid grid-cols-2 md:grid-cols-4 gap-3 my-3 items-center">
                                <span className="text-[16px] font-ubuntu text-[#575757] leading-6 uppercase">Discount TYPE</span>
                                <select
                                    id="expenseType"
                                    className="input-filed w-full cursor-pointer"
                                    value={discountType}
                                    onChange={(e) => {
                                        setDiscountType(e.target.value);
                                    }}
                                >
                                    <option value="percentage">Percentage</option>
                                    <option value="amount">Amount</option>
                                </select>
                                <span className="text-[16px] font-ubuntu text-[#575757] leading-6 uppercase">Discount in {discountType === 'percentage' ? "%" : "amount"}</span>
                                <input
                                    type="number"
                                    className="input-filed"
                                    value={discount}
                                    onChange={(e) => {
                                        setDiscount(e.target.value);
                                    }}
                                />
                            </div>
                            <div className="grid grid-cols-2 md:grid-cols-4 gap-3 items-center mb-3">
                                <span className="text-[16px] font-ubuntu text-[#575757] leading-6 uppercase flex-1">Redeem Limit</span>
                                <input
                                    type="number"
                                    className="input-filed"
                                    value={qty}
                                    onChange={(e) => setQty(e.target.value)}
                                />
                                <span className="text-[16px] font-ubuntu text-[#575757] leading-6 uppercase flex">Redeem Till Date</span>
                                <input
                                    type="date"
                                    className="input-filed"
                                    value={expireAt}
                                    onChange={(e) => setExpireAt(e.target.value)}
                                />
                            </div>
                        </div>
                        <div className="flex justify-start mt-4">
                            <button className="bg-[#1B3B36] text-white-A700 w-[192px] p-2" onClick={handleSave}>{editMode ? 'Update' : 'Save'}</button>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export default CreateCoupon;
