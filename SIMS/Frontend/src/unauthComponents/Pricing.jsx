import React, { useState } from 'react';
import { Check, X, Crown } from 'lucide-react';

const Pricing = () => {
  const [annual, setAnnual] = useState(false);
  
  const plans = [
  {
    name: "Starter Plan",
    description: "Essential tools for individuals and small teams managing basic inventory",
    price: {
      monthly: "Free",
      annually: "Free"
    },
    features: [
      { name: "Up to 100 inventory items", included: true },
      { name: "Basic stock tracking", included: true },
      { name: "Manual stock updates", included: true },
      { name: "CSV export/import", included: true },
      { name: "Single user access", included: true },
      { name: "Basic reporting", included: false },
      { name: "API access", included: false },
      { name: "Priority support", included: false }
    ],
    buttonText: "Get Started for Free",
    color: "bg-gray-100",
    highlight: false
  },
  {
    name: "Business Plan",
    description: "Advanced features for growing businesses with multiple locations",
    price: {
      monthly: "$29",
      annually: "$290"
    },
    features: [
      { name: "Up to 1,000 inventory items", included: true },
      { name: "Real-time stock tracking", included: true },
      { name: "Automated stock updates", included: true },
      { name: "CSV and Excel export/import", included: true },
      { name: "Up to 5 users", included: true },
      { name: "Advanced analytics dashboard", included: true },
      { name: "API access", included: false },
      { name: "Priority support", included: true }
    ],
    buttonText: "Select Business Plan",
    color: "bg-blue-100",
    highlight: false
  },
  {
    name: "Enterprise Plan",
    description: "Comprehensive solution for large-scale inventory management",
    price: {
      monthly: "$99",
      annually: "$990"
    },
    features: [
      { name: "Unlimited inventory items", included: true },
      { name: "Real-time stock tracking", included: true },
      { name: "Automated stock updates", included: true },
      { name: "CSV, Excel, and API integrations", included: true },
      { name: "Unlimited users", included: true },
      { name: "Advanced analytics and forecasting", included: true },
      { name: "Full API access", included: true },
      { name: "24/7 priority support", included: true }
    ],
    buttonText: "Select Enterprise Plan",
    color: "bg-blue-600",
    highlight: true
  }
];
  return (
    <section id="pricing" className="py-24 bg-gray-50">
      <div className="container mx-auto px-6">
        <div className="max-w-3xl mx-auto text-center mb-16">
          <span className="inline-block px-4 py-2 rounded-full bg-blue-100 text-blue-800 font-medium text-sm mb-4">
            Simple Pricing
          </span>
          <h2 className="text-4xl md:text-5xl font-bold mb-6 text-gray-900">
            Choose Your Plan
          </h2>
          <p className="text-lg text-gray-600 mb-8">
            Select the perfect plan for your needs. Upgrade or downgrade at any time.
          </p>
          
          {/* Billing toggle */}
          <div className="flex items-center justify-center mb-8">
            <span className={`mr-4 text-lg ${annual ? 'text-gray-500' : 'text-gray-900 font-medium'}`}>
              Monthly
            </span>
            <button
              onClick={() => setAnnual(!annual)}
              className="relative inline-flex h-8 w-16 items-center rounded-full"
            >
              <div className={`w-14 h-7 flex items-center rounded-full p-1 duration-300 ease-in-out ${annual ? 'bg-blue-600' : 'bg-gray-300'}`}>
                <div className={`bg-white w-5 h-5 rounded-full shadow-md transform duration-300 ease-in-out ${annual ? 'translate-x-7' : 'translate-x-0'}`}> .</div>
              </div>
            </button>
            <span className={`ml-4 text-lg ${annual ? 'text-gray-900 font-medium' : 'text-gray-500'}`}>
              Annually
            </span>
            <span className="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
              Save 20%
            </span>
          </div>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
          {plans.map((plan, index) => (
            <div key={index} className={`relative rounded-2xl shadow-lg overflow-hidden transition-all duration-300 ${plan.highlight ? 'ring-4 ring-blue-500 ring-opacity-50 transform md:-translate-y-4' : 'bg-white'}`}>
              {plan.highlight && (
                <div className="absolute top-0 right-0 bg-blue-600 text-white py-1 px-4 rounded-bl-lg font-medium flex items-center">
                  <Crown size={16} className="mr-1" />
                  Most Popular
                </div>
              )}
              
              <div className={`p-2 ${plan.highlight ? 'bg-blue-600 text-white' : 'bg-white'}`}>
                <div className="p-6">
                  <h3 className={`text-2xl font-bold mb-2 ${plan.highlight ? 'text-white' : 'text-gray-900'}`}>
                    {plan.name}
                  </h3>
                  <p className={`mb-4 ${plan.highlight ? 'text-blue-100' : 'text-gray-600'}`}>
                    {plan.description}
                  </p>
                  <div className="flex items-baseline mb-6">
                    <span className={`text-4xl font-extrabold ${plan.highlight ? 'text-white' : 'text-gray-900'}`}>
                      {annual ? plan.price.annually : plan.price.monthly}
                    </span>
                    {plan.name !== "Free Plan" && (
                      <span className={`ml-2 ${plan.highlight ? 'text-blue-200' : 'text-gray-500'}`}>
                        {annual ? '/year' : '/month'}
                      </span>
                    )}
                  </div>
                  
                  <button className={`w-full rounded-lg py-3 px-6 font-medium transition-all duration-300 ${
                    plan.highlight 
                      ? 'bg-white text-blue-600 hover:bg-blue-50' 
                      : 'bg-blue-600 text-white hover:bg-blue-700'
                  }`}>
                    {plan.buttonText}
                  </button>
                </div>
              </div>
              
              <div className="bg-white p-6 border-t border-gray-100">
                <p className={`font-medium mb-4 ${plan.highlight ? 'text-blue-600' : 'text-gray-900'}`}>
                  Plan includes:
                </p>
                <ul className="space-y-3">
                  {plan.features.map((feature, idx) => (
                    <li key={idx} className="flex items-start">
                      <span className={`flex-shrink-0 mr-2 p-1 rounded-full ${
                        feature.included 
                          ? 'bg-green-100 text-green-600' 
                          : 'bg-red-100 text-red-500'
                      }`}>
                        {feature.included ? <Check size={16} /> : <X size={16} />}
                      </span>
                      <span className="text-gray-600">
                        {feature.name}
                      </span>
                    </li>
                  ))}
                </ul>
              </div>
            </div>
          ))}
        </div>
        
        <div className="mt-16 text-center">
          <p className="text-gray-600 mb-4">
            Need a custom plan for your enterprise?
          </p>
          <button className="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium">
            Contact our sales team
            <svg className="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
            </svg>
          </button>
        </div>
      </div>
    </section>
  );
};

export default Pricing;