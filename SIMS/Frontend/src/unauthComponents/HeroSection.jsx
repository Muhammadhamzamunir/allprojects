import React from 'react';
import { ArrowRight, CheckCircle } from 'lucide-react';
import { Link } from 'react-router-dom';

const HeroSection = () => {
  return (
    <section className="bg-gradient-to-br from-blue-700 to-indigo-900 text-white py-24 relative overflow-hidden">
      {/* Background pattern */}
      <div className="absolute inset-0 opacity-10">
        <div className="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-blue-400"></div>
        <div className="absolute top-1/2 -left-12 w-64 h-64 rounded-full bg-indigo-500"></div>
        <div className="absolute -bottom-12 right-1/4 w-72 h-72 rounded-full bg-blue-500"></div>
      </div>

      <div className="container mx-auto px-6 relative z-10">
        <div className="grid md:grid-cols-2 gap-12 items-center">
          {/* Left content */}
          <div className="space-y-8">
            <div className="inline-block px-4 py-2 bg-blue-800 bg-opacity-50 rounded-full mb-4">
              <span className="text-blue-200 font-medium">Inventory Management Simplified</span>
            </div>
            
            <h1 className="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight">
              Streamline Your <span className="text-blue-300">Inventory</span> Management
            </h1>
            
            <p className="text-lg text-blue-100 max-w-lg">
              Take control of your inventory with our powerful and intuitive system. Simplify operations, optimize stock levels, and boost productivity.
            </p>
            
            <div className="flex flex-col sm:flex-row gap-4 mt-8">
                <Link to="/login">
              <button className="bg-white text-blue-900 hover:bg-blue-50 font-bold py-4 px-8 rounded-lg transition-all shadow-lg shadow-blue-900/20 flex items-center justify-center gap-2">
                Get Started
                <ArrowRight size={18} />
              </button>
                </Link>
            </div>
          </div>
          
          {/* Right content */}
          <div className="bg-blue-800 bg-opacity-30 rounded-2xl p-8 shadow-xl shadow-blue-900/20 backdrop-blur-sm border border-blue-700/50">
            <h2 className="text-2xl font-semibold mb-6 flex items-center">
              <span className="bg-blue-500 rounded-full p-1 mr-3">
                <CheckCircle size={20} />
              </span>
              Why Choose Us?
            </h2>
            
            <div className="space-y-4">
              {[
                "Efficient inventory tracking",
                "Real-time updates and notifications",
                "Intuitive user interface",
                "Customizable reporting tools",
                "Seamless integration with e-commerce platforms"
              ].map((feature, index) => (
                <div key={index} className="flex items-center gap-3 group">
                  <div className="bg-blue-600 group-hover:bg-blue-500 p-1 rounded-full transition-colors">
                    <CheckCircle size={16} />
                  </div>
                  <p className="text-lg">{feature}</p>
                </div>
              ))}
            </div>
            
            <div className="mt-8 flex items-center justify-between bg-blue-900 bg-opacity-50 p-4 rounded-lg">
              <div>
                <p className="text-blue-300 text-sm">Getting started is easy</p>
                <p className="font-semibold">Free 14-day trial, no credit card required</p>
              </div>
              <ArrowRight size={20} className="text-blue-300" />
            </div>
          </div>
        </div>
      </div>
    </section>
  );
};

export default HeroSection;