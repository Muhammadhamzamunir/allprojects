import React from 'react';
import { 
  Package, 
  BarChart2, 
  RefreshCw, 
  LayoutDashboard, 
  ShoppingCart, 
  CreditCard
} from 'lucide-react';

const FeaturesHighlights = () => {
  const features = [
    {
      icon: <Package size={24} />,
      title: "Inventory Management",
      description: "Efficiently track and manage your inventory levels in real-time.",
      color: "bg-blue-50 text-blue-600"
    },
    {
      icon: <BarChart2 size={24} />,
      title: "Analytics & Reporting",
      description: "Gain valuable insights into sales trends and performance metrics.",
      color: "bg-purple-50 text-purple-600"
    },
    {
      icon: <RefreshCw size={24} />,
      title: "Integration",
      description: "Seamlessly integrate with other business systems for enhanced efficiency.",
      color: "bg-green-50 text-green-600"
    },
    {
      icon: <LayoutDashboard size={24} />,
      title: "Dashboard",
      description: "Get an overview of key metrics and insights at a glance.",
      color: "bg-amber-50 text-amber-600"
    },
    {
      icon: <ShoppingCart size={24} />,
      title: "Order Tracking",
      description: "Track orders from placement to delivery for better customer service.",
      color: "bg-rose-50 text-rose-600"
    },
    {
      icon: <CreditCard size={24} />,
      title: "Transaction Management",
      description: "Monitor and manage financial transactions seamlessly within the system.",
      color: "bg-teal-50 text-teal-600"
    }
  ];

  return (
    <section className="py-24 bg-gray-50" id="FeaturesHighlights">
      <div className="container mx-auto px-6">
        <div className="max-w-3xl mx-auto text-center mb-16">
          <span className="inline-block px-4 py-2 rounded-full bg-blue-100 text-blue-800 font-medium text-sm mb-4">
            Powerful Features
          </span>
          <h2 className="text-4xl md:text-5xl font-bold mb-6 text-gray-900">
            Everything You Need
          </h2>
          <p className="text-lg text-gray-600 max-w-2xl mx-auto">
            Our comprehensive inventory management system offers all the tools you need to streamline operations and boost productivity.
          </p>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          {features.map((feature, index) => (
            <div 
              key={index} 
              className="bg-white rounded-xl p-8 shadow-lg hover:shadow-xl transition duration-300 border border-gray-100 relative overflow-hidden group"
            >
              <div className={`absolute top-0 left-0 w-2 h-full ${feature.color.split(' ')[0]}`}></div>
              <div className={`inline-flex items-center justify-center p-3 rounded-lg ${feature.color} mb-5`}>
                {feature.icon}
              </div>
              <h3 className="text-xl font-bold mb-3 text-gray-900">{feature.title}</h3>
              <p className="text-gray-600">{feature.description}</p>
              <div className="absolute bottom-0 left-0 h-1 w-0 bg-blue-600 group-hover:w-full transition-all duration-300"></div>
            </div>
          ))}
        </div>

        <div className="mt-16 text-center">
          <button className="bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-8 rounded-lg transition-all shadow-lg shadow-blue-200 hover:shadow-xl hover:shadow-blue-300">
            Explore All Features
          </button>
        </div>
      </div>
    </section>
  );
};

export default FeaturesHighlights;