import React from 'react';
import { Link } from 'react-router-dom';

export default function PopUp() {
    return (
        <div className='fixed inset-0 flex items-center justify-center bg-white-A700 bg-opacity-50'>
            <div className='bg-white w-[400px] md:w-[550px]  min-h-60  p-4 shadow-xl text-center rounded-lg'>
                <h1 className='text-[40px] font-[400] mb-16'>Our executive will connect with you shortly</h1>
                <Link to="/auth/login" className='block mt-6'>
                    <button className='bg-[#1B3B36] text-white-A700 px-4 py-2 w-[182px]'>OK</button>
                </Link>
            </div>
        </div>
    );
}
