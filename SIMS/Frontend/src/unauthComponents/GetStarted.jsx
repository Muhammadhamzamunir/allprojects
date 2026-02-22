import React from 'react';
import { ArrowRight, Check } from 'lucide-react';
import { Link } from 'react-router-dom';
const GetStarted = () => {
  const benefits = [
    "Streamline your inventory management process",
    "Reduce errors and save valuable time",
    "Get real-time insights into your stock levels",
    "Improve customer satisfaction with better order fulfillment"
  ];

  return (
    <section className="py-24 bg-gradient-to-br from-blue-600 to-indigo-800 text-white overflow-hidden relative">
      {/* Background decorative elements */}
      <div className="absolute inset-0 overflow-hidden opacity-10">
        <div className="absolute -right-64 -top-64 w-96 h-96 rounded-full bg-white blur-xl"></div>
        <div className="absolute -left-20 top-1/2 w-72 h-72 rounded-full bg-white blur-xl"></div>
        <div className="absolute right-1/4 -bottom-20 w-80 h-80 rounded-full bg-white blur-xl"></div>
      </div>
      
      <div className="container mx-auto px-6 relative z-10">
        <div className="grid md:grid-cols-2 gap-12 items-center">
          <div className="max-w-xl">
            <span className="inline-block px-4 py-2 rounded-full bg-blue-700 bg-opacity-50 text-blue-100 font-medium text-sm mb-4">
              Take Action Now
            </span>
            
            <h2 className="text-4xl md:text-5xl font-bold mb-6 leading-tight">
              Ready to Transform Your Inventory Management?
            </h2>
            
            <p className="text-lg text-blue-100 mb-8">
              Sign up now to experience the power of our Inventory Management System. Take control of your inventory, streamline your operations, and boost productivity!
            </p>
            
            <ul className="space-y-3 mb-8">
              {benefits.map((benefit, index) => (
                <li key={index} className="flex items-center">
                  <div className="bg-blue-500 rounded-full p-1 mr-3">
                    <Check size={16} className="text-white" />
                  </div>
                  <span>{benefit}</span>
                </li>
              ))}
            </ul>
            
            <div className="flex flex-col sm:flex-row gap-4">
               <Link to="/register">
              <button className="bg-white text-blue-700 hover:bg-blue-50 font-bold py-4 px-8 rounded-lg transition-all shadow-lg shadow-blue-900/20 flex items-center justify-center">
                Sign Up Now
                <ArrowRight size={18} className="ml-2" />
              </button>
              </Link>
              {/* <button className="border border-blue-300 hover:bg-blue-700 hover:border-blue-200 text-white font-medium py-4 px-8 rounded-lg transition-all flex items-center justify-center">
                Schedule a Demo
              </button> */}
            </div>
          </div>
          
          <div className="bg-blue-700 bg-opacity-30 rounded-2xl p-8 border border-blue-500/20 shadow-xl backdrop-blur-sm">
            <h3 className="text-2xl font-bold mb-6">Start Your Free Trial</h3>
            <form className="space-y-4">
              <div>
                <label className="block text-blue-100 mb-2 text-sm">Full Name</label>
                <input 
                  type="text" 
                  className="w-full px-4 py-3 rounded-lg bg-white bg-opacity-10 border border-blue-400/30 text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-white"
                  placeholder="Enter your name"
                />
              </div>
              
              <div>
                <label className="block text-blue-100 mb-2 text-sm">Email Address</label>
                <input 
                  type="email" 
                  className="w-full px-4 py-3 rounded-lg bg-white bg-opacity-10 border border-blue-400/30 text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-white"
                  placeholder="name@company.com"
                />
              </div>
              
              <div>
                <label className="block text-blue-100 mb-2 text-sm">Company Size</label>
                <select className="w-full px-4 py-3 rounded-lg bg-white bg-opacity-10 border border-blue-400/30 text-white focus:outline-none focus:ring-2 focus:ring-white">
                  <option value="" className="text-gray-900">Select company size</option>
                  <option value="1-10" className="text-gray-900">1-10 employees</option>
                  <option value="11-50" className="text-gray-900">11-50 employees</option>
                  <option value="51-200" className="text-gray-900">51-200 employees</option>
                  <option value="201+" className="text-gray-900">201+ employees</option>
                </select>
              </div>
              
              <button type="submit" className="w-full bg-white hover:bg-blue-50 text-blue-700 font-bold py-3 px-6 rounded-lg transition-all mt-4">
                Start Free Trial
              </button>
              
              <p className="text-sm text-center text-blue-200 mt-4">
                No credit card required. 14-day free trial.
              </p>
            </form>
          </div>
        </div>
      </div>
    </section>
  );
};

export default GetStarted;