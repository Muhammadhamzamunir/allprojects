
import React from 'react';
import { Link } from 'react-router-dom';

const ErrorPage = () => {
  return (
    <div className="flex flex-col justify-center items-center h-screen bg-gray-100 min-w-[100vw]">
      <div className="text-center bg-white p-8 rounded-lg shadow-lg max-w-md w-full ">
        <h1 className="text-5xl font-bold text-green-700 mb-4">Oops!</h1>
        <p className="text-lg text-gray-700 mb-6">
          It seems like something went wrong. The page you’re looking for doesn’t exist.
        </p>
        <Link to="/" className="inline-block px-6 py-3 bg-green-700 text-white font-semibold rounded-lg shadow-md text-white-A700 hover:bg-green-800 transition duration-300">
          Go to Home
        </Link>
      </div>
    </div>
  );
};

export default ErrorPage;
