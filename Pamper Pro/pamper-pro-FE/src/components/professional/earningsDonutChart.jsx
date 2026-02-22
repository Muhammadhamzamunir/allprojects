import React, { useState, useEffect } from 'react';
import { PieChart, Pie, Cell, ResponsiveContainer } from 'recharts';

export default function EarningsDonutChart({ data = {} }) {
  const [isSmallScreen, setIsSmallScreen] = useState(false);

  useEffect(() => {
    const checkScreenSize = () => {
      setIsSmallScreen(window.innerWidth < 768); // md breakpoint
    };

    checkScreenSize();
    window.addEventListener('resize', checkScreenSize);
    return () => window.removeEventListener('resize', checkScreenSize);
  }, []);

  const totalEarnings = data.totalEarnings || 55000;
  const servicesEarnings = data.servicesEarnings || 44000; // 80%
  const subscriptionDeduction = data.subscriptionDeduction || 5500; // 10%
  const cancellationFee = data.cancellationFee || 2750; // 5%
  const platformFee = data.platformFee || 2750; // 5%

  // Use provided percentages or calculate from amounts
  const servicesPercentage =
    data.servicesPercentage || Math.round((servicesEarnings / totalEarnings) * 100);
  const subscriptionPercentage =
    data.subscriptionPercentage || Math.round((subscriptionDeduction / totalEarnings) * 100);
  const cancellationPercentage =
    data.cancellationPercentage || Math.round((cancellationFee / totalEarnings) * 100);
  const platformPercentage =
    data.platformPercentage || Math.round((platformFee / totalEarnings) * 100);

  const chartData = [
    {
      name: 'Services Earnings',
      value: servicesEarnings,
      color: '#AD971F', // Gold/Yellow
      percentage: servicesPercentage,
      amount: servicesEarnings,
    },
    {
      name: 'Subscription Deduction',
      value: subscriptionDeduction,
      color: '#DC2626', // Red
      percentage: subscriptionPercentage,
      amount: subscriptionDeduction,
    },
    {
      name: 'Cancellation Fee',
      value: cancellationFee,
      color: '#654321', // Dark brown
      percentage: cancellationPercentage,
      amount: cancellationFee,
    },
    {
      name: 'Platform Fee',
      value: platformFee,
      color: '#A0522D', // Light brown
      percentage: platformPercentage,
      amount: platformFee,
    },
  ];

  // Responsive radius values
  const outerRadius = isSmallScreen ? 130 : 150;
  const innerRadius = isSmallScreen ? 100 : 110;

  return (
    <div className="bg-[#E6EDED] relative rounded-[28px] md:p-6 p-0 font-outfit">
      <div className="mb-6 md:p-0 p-6">
        <h3 className="text-[22px] font-medium tracking-[-0.03em] mb-2">All time earnings</h3>
        <p className="text-6xl font-medium whitespace-nowrap tracking-[-2px] leading-[1.2] text-[#1C1C1C]">
          ₦ {totalEarnings.toLocaleString()}
        </p>
      </div>

      <div className="relative h-96 flex items-center justify-center">
        <div className="w-full h-full md:-translate-x-[50px] -translate-x-[20px] min-[300px]:translate-x-0">
          <ResponsiveContainer width="100%" height="100%">
            <PieChart>
              <Pie
                data={chartData}
                labelLine={false}
                outerRadius={outerRadius}
                innerRadius={innerRadius}
                fill="#8884d8"
                dataKey="value"
                startAngle={90}
                endAngle={-270}
                paddingAngle={3}
              >
                {chartData.map((entry, index) => (
                  <Cell key={`cell-${index}`} fill={entry.color} cornerRadius={10} />
                ))}
              </Pie>
            </PieChart>
          </ResponsiveContainer>
        </div>
      </div>

      <div className="absolute max-w-48 bottom-5 right-3 w-full space-y-3">
        {chartData.map((item, index) => (
          <div
            key={index}
            className="flex items-center justify-between bg-white rounded-[12px] p-3"
          >
            <div className="flex items-start flex-col gap-1">
              <div className="flex items-center gap-2">
                <div className="w-3 h-3 rounded-full" style={{ backgroundColor: item.color }} />
                <span className="text-sm font-medium text-[#1C1C1C]">{item.name}</span>
              </div>
              <span className="text-base font-medium text-[#1C1C1C]">{item.percentage}%</span>
              <span className="text-xs text-[#6F6F6F]">₦ {item.amount.toLocaleString()}</span>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
}
