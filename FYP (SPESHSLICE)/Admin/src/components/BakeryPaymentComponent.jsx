
import React, { useState, useEffect } from 'react';
import { Modal, Input, Button, message } from 'antd';
import { Squares } from 'react-activity';
import Skeleton from 'react-loading-skeleton';
import 'react-loading-skeleton/dist/skeleton.css';

const BakeryPaymentComponent = () => {
    const [bakeries, setBakeries] = useState([]);
    const [visible, setVisible] = useState(false);
    const [selectedBakery, setSelectedBakery] = useState(null);
    const [amount, setAmount] = useState('');
    const [loading, setLoading] = useState(true); // State to manage loading indicator
    const [searchTerm, setSearchTerm] = useState('');
    const [filteredBakeries, setFilteredBakeries] = useState([]);

    useEffect(() => {
        fetchData();
    }, []);

    useEffect(() => {
        if (searchTerm.trim() === '') {
            setFilteredBakeries(bakeries); // Show all bakeries if search term is empty
        } else {
            const filtered = bakeries.filter(bakery =>
                bakery.bakery.business_name.toLowerCase().includes(searchTerm.toLowerCase())
            );
            setFilteredBakeries(filtered);
        }
    }, [searchTerm, bakeries]);

    const fetchData = () => {
        fetch('http://127.0.0.1:8000/api/getBakeryPaymentInfo')
            .then((response) => response.json())
            .then((data) => {
                setBakeries(data.data);
                setLoading(false);
            })
            .catch((error) => {
                console.error('Error fetching bakery data:', error);
                setLoading(false);
            });
    };

    const showModal = (bakery) => {
        setSelectedBakery(bakery);
        setVisible(true);
    };

    const handleOk = async () => {
        try {
            
            if (parseFloat(amount) < 0 || parseFloat(amount) > parseFloat(selectedBakery.payment)) {
                message.error('Amount must be between 0 and the current payment amount');
                return;
            }

            const response = await fetch(`http://127.0.0.1:8000/api/deductAmount/${selectedBakery.bakery_id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ amount: parseFloat(amount) }),
            });

            if (response.ok) {
                message.success('Amount deducted successfully');
                fetchData();
                setVisible(false);
            } else {
                const data = await response.json();
                message.error(data.error || 'Failed to deduct amount');
            }
        } catch (error) {
            console.error('Error deducting amount:', error);
            message.error('Failed to deduct amount');
        }
    };

    const handleCancel = () => {
        setVisible(false);
        setSelectedBakery(null);
        setAmount('');
    };

    return (
        <div className="bg-gray-200 min-h-screen p-8 mx-20 shadow-xl rounded-xl">
            <h1 className="text-3xl font-bold text-center mb-8">Bakery Payment Information</h1>
            <div className="mb-4">
                <Input
                    placeholder="Search by Bakery Name"
                    value={searchTerm}
                    onChange={(e) => setSearchTerm(e.target.value)}
                />
            </div>
            {loading ? (
                <div className="flex justify-center items-center h-screen">
                    <Squares size={60} color="#4F46E5" />
                </div>
            ) : (
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    {filteredBakeries.map((bakery) => (
                        <div key={bakery.id} className="max-w-md mx-auto min-w-[100%] bg-white shadow-lg rounded-lg overflow-hidden m-4">
                            <div className="p-4">
                                <img
                                    src={bakery.bakery.logo_url}
                                    alt="Bakery Logo"
                                    className="w-32 h-32 object-cover rounded-full mx-auto"
                                />
                                <h1 className="text-center font-bold text-xl text-gray-900 mt-2">{bakery.bakery.business_name}</h1>
                                <div className="mt-4">
                                    <p className="text-center text-lg text-gray-500">Payment Amount: ${bakery.payment}</p>
                                    <div className="flex justify-center mt-4">
                                        <Button type="primary" onClick={() => showModal(bakery)}>
                                            Pay
                                        </Button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    ))}
                </div>
            )}

            <Modal
                title={`Deduct Amount for ${selectedBakery ? selectedBakery.bakery?.business_name : ''}`}
                visible={visible}
                onOk={handleOk}
                onCancel={handleCancel}
            >
                <p>Please enter the amount to deduct:</p>
                <Input
                    type="number"
                    placeholder="Enter Amount"
                    value={amount}
                    onChange={(e) => setAmount(e.target.value)}
                    autoFocus
                    min={0}
                    max={selectedBakery ? selectedBakery.payment : undefined}
                />
            </Modal>
        </div>
    );
};

export default BakeryPaymentComponent;
