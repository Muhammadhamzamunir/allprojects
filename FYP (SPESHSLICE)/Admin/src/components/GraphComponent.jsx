import React, { useState, useEffect } from 'react';
import axios from 'axios';
import { Line, Bar } from 'react-chartjs-2';
import Chart from 'chart.js/auto';

const GraphComponent = () => {
  const [userData, setUserData] = useState({});
  const [bakeryData, setBakeryData] = useState({});
  const [productData, setProductData] = useState({});
  const [orderData, setOrderData] = useState({});

  useEffect(() => {
    fetchData();
  }, []);

  const fetchData = async () => {
    try {
      const userResponse = await axios.get('http://127.0.0.1:8000/api/graph/user-registrations');
      const bakeryResponse = await axios.get('http://127.0.0.1:8000/api/graph/bakery-registrations');
      const productResponse = await axios.get('http://127.0.0.1:8000/api/graph/product-additions');
      const orderResponse = await axios.get('http://127.0.0.1:8000/api/graph/order-placements');

      setUserData(userResponse.data);
      setBakeryData(bakeryResponse.data);
      setProductData(productResponse.data);
      setOrderData(orderResponse.data);

    } catch (error) {
      console.error('Error fetching data:', error);
    }
  };

  const createChartData = (data) => ({
    labels: ['Today', 'This Month', 'Last Month'],
    datasets: [
      {
        label: data.label,
        data: [data.daily, data.monthly, data.last_month],
        backgroundColor: data.backgroundColor,
        borderColor: data.borderColor,
        borderWidth: 1,
        fill: true,
      },
    ],
  });

  // Creating chart data using predefined data shapes
  const userChartData = createChartData({
    label: 'User Registrations',
    daily: userData.daily_registrations,
    monthly: userData.monthly_registrations,
    last_month: userData.last_month_registrations,
    backgroundColor: 'rgba(75,192,192,0.2)',
    borderColor: 'rgba(75,192,192,1)'
  });

  const bakeryChartData = createChartData({
    label: 'Bakery Registrations',
    daily: bakeryData.daily_registrations,
    monthly: bakeryData.monthly_registrations,
    last_month: bakeryData.last_month_registrations,
    backgroundColor: 'rgba(255,99,132,0.2)',
    borderColor: 'rgba(255,99,132,1)'
  });

  const productChartData = createChartData({
    label: 'Product Additions',
    daily: productData.daily_additions,
    monthly: productData.monthly_additions,
    last_month: productData.last_month_additions,
    backgroundColor: 'rgba(153,102,255,0.2)',
    borderColor: 'rgba(153,102,255,1)'
  });

  const orderChartData = createChartData({
    label: 'Order Placements',
    daily: orderData.daily_orders,
    monthly: orderData.monthly_orders,
    last_month: orderData.last_month_orders,
    backgroundColor: 'rgba(255,206,86,0.2)',
    borderColor: 'rgba(255,206,86,1)'
  });

  return (
    <div className="p-6">
      {['User', 'Bakery', 'Product', 'Order'].map((type) => (
        <div key={type} className="flex flex-wrap justify-center gap-6 mb-8">
          <div className="w-full lg:w-1/2">
            <h2 className="text-2xl font-bold mb-4">{`${type} Registrations - Line Chart`}</h2>
            <Line data={eval(`${type.toLowerCase()}ChartData`)} />
          </div>
          <div className="w-full lg:w-1/2">
            <h2 className="text-2xl font-bold mb-4">{`${type} Registrations - Bar Chart`}</h2>
            <Bar data={eval(`${type.toLowerCase()}ChartData`)} />
          </div>
        </div>
      ))}
    </div>
  );
};

export default GraphComponent;
