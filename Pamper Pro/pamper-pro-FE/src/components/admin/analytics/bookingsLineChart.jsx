import React, { useState } from 'react';
import {
  ResponsiveContainer,
  LineChart,
  ComposedChart,
  Line,
  XAxis,
  YAxis,
  Tooltip,
  CartesianGrid,
  Area,
} from 'recharts';
import BackArrow from '../../svgIcons/backArrow';
import DocumentDownload from '../../svgIcons/documentDownload';
import { useGetAdminBookingLineChartDataQuery } from '../../../store/api/admin/bookingApi';
import { DateTime } from 'luxon';
import { useMemo } from 'react';
import * as XLSX from 'xlsx';
const CustomTooltip = ({ active, payload, label }) => {
  if (!active || !payload?.length) return null;
  const data = payload[0]?.payload;

  // Format label as date (e.g., "Dec 2025")
  // The label could be a day number (02, 03), day name (Mon, Tue), or month (Jan, Feb)
  // We need to get the actual date from the payload to format it properly
  const formatDate = () => {
    if (!data?.date) return 'Dec 2025';
    try {
      const dt = DateTime.fromISO(data.date);
      // Format as "MMM yyyy" (e.g., "Dec 2025")
      return dt.toFormat('dd MMM yyyy');
    } catch (error) {
      return 'Dec 2025';
    }
  };

  return (
    <div className="bg-white rounded-lg shadow-lg p-3 border border-[#E4E4E7] relative">
      <div className="absolute -top-2 left-1/2 transform -translate-x-1/2 w-4 h-4 bg-white border-l border-t border-[#E4E4E7] rotate-45"></div>
      <p className="text-[12px] font-medium text-[#71717A] mb-2 text-center font-['Plus_Jakarta_Sans']">
        {formatDate()}
      </p>
      <div className="text-center">
        <p className="text-[13px] font-bold text-[#18181B] leading-[16px] font-['Outfit']">
          {payload[0]?.value || 0}
        </p>
        <p className="text-[13px] font-bold text-[#18181B] leading-[16px] font-['Outfit']">
          Bookings
        </p>
      </div>
    </div>
  );
};

export default function DailyBookingsLineChart() {
  const [activeFilter, setActiveFilter] = useState('7days');
  const { data: bookingLineChartData, isLoading: isBookingLineChartDataLoading } =
    useGetAdminBookingLineChartDataQuery({
      range: activeFilter,
    });
  const formattedChartData = useMemo(() => {
    if (!bookingLineChartData?.data?.timeSeries) return [];
    return bookingLineChartData.data.timeSeries.map(item => {
      const currentBookingData = formatChartData(item, activeFilter);
      return {
        ...currentBookingData,
      };
    });
  }, [bookingLineChartData?.data, activeFilter]);

  const rangerFilters = [
    {
      id: '7 Days',
      label: '07 Days',
      value: '7days',
    },
    {
      id: '30 Days',
      label: '30 Days',
      value: '30days',
    },
    {
      id: '6 Months',
      label: '6 Months',
      value: '6months',
    },
  ];

  function formatChartData(item, range) {
    const dt = DateTime.fromISO(item.date);
    let label = '';
    if (range === '7days') {
      label = dt.toFormat('ccc'); // Mon, Tue
    } else if (range === '30days') {
      // Format as "02", "03", "04" etc. with leading zeros
      // This handles any month length (28, 30, 31 days) automatically
      label = dt.toFormat('dd'); // 02, 03, 04, etc.
    } else if (range === '6months') {
      label = dt.toFormat('LLL'); // Jan, Feb
    }
    return {
      ...item,
      label,
    };
  }

  const handleExportToExcel = () => {
    if (!formattedChartData || formattedChartData.length === 0) {
      return;
    }

    // Prepare data for Excel export
    const excelData = formattedChartData.map(item => {
      const dt = DateTime.fromISO(item.date);
      return {
        Date: dt.toFormat('dd MMM yyyy'),
        Label: item.label,
        Bookings: item.bookings || 0,
      };
    });

    // Add categories data if available
    let categoriesData = [];
    if (bookingLineChartData?.data?.categories) {
      categoriesData = bookingLineChartData.data.categories.map(category => ({
        Category: category.name,
        'Total Bookings': category.total,
        'Increase (%)': category.increase,
      }));
    }

    // Create a new workbook
    const wb = XLSX.utils.book_new();

    // Add chart data sheet
    const ws1 = XLSX.utils.json_to_sheet(excelData);
    XLSX.utils.book_append_sheet(wb, ws1, 'Bookings Data');

    // Add categories sheet if data exists
    if (categoriesData.length > 0) {
      const ws2 = XLSX.utils.json_to_sheet(categoriesData);
      XLSX.utils.book_append_sheet(wb, ws2, 'Categories');
    }

    // Generate filename with current date
    const currentDate = DateTime.now().toFormat('yyyy-MM-dd');
    const filterLabel = rangerFilters.find(f => f.value === activeFilter)?.label || 'Data';
    const filename = `Bookings_Report_${filterLabel}_${currentDate}.xlsx`;

    // Write and download the file
    XLSX.writeFile(wb, filename);
  };

  return (
    <div className="bg-[#E6EDED] rounded-[28px] p-6 lg:p-8  relative">
      <div className="flex flex-wrap justify-evenly gap-4  mb-6">
        {bookingLineChartData?.data?.categories?.map((category, index) => (
          <div key={index} className="flex flex-col gap-2">
            <p className="font-['Outfit'] font-semibold text-base leading-[18px] text-[#71717A] tracking-[0.0714em]">
              {category.name}
            </p>
            <div className="flex flex-col ">
              <p className="font-['Outfit'] font-semibold text-[21px] leading-[32px] text-[#18181B]">
                {category.total}
              </p>
              <div className="flex items-center ">
                <p
                  className={`font-['Outfit'] font-medium text-[13px] leading-[21px] ${category.difference > 0 ? 'text-[#22C55E]' : 'text-[#EF4444]'}`}
                >
                  {Math.abs(category.previousTotal)}
                </p>
                <BackArrow
                  className={`w-3 h-3 ${category.difference > 0 ? 'text-[#22C55E]' : '-rotate-180 text-[#EF4444]'}`}
                />
              </div>
            </div>
          </div>
        ))}
      </div>

      {/* Line Chart */}
      <div className="bg-transparent rounded-2xl p-4 px-0 h-80 mb-6">
        <ResponsiveContainer width="100%" height="100%">
          <ComposedChart
            data={formattedChartData}
            margin={{ top: 0, right: 0, left: 0, bottom: 0 }}
          >
            <CartesianGrid vertical={false} horizontal={true} stroke="#f7f7f7" />

            <XAxis
              dataKey="label"
              tick={{ fill: '#9E9E9E', fontSize: 13, fontFamily: 'Outfit', fontWeight: 500 }}
              axisLine={{ stroke: '#E6EDED' }}
              tickLine={false}
            />

            <YAxis
              tickFormatter={value => Math.round(value)}
              dataKey="bookings"
              orientation="right"
              tick={{ fill: '#9E9E9E', fontSize: 13, fontFamily: 'Outfit', fontWeight: 500 }}
              axisLine={{ stroke: '#E6EDED' }}
              tickLine={false}
            />

            <Tooltip content={<CustomTooltip />} orientation="bottom" />

            {/* AREA UNDER LINE */}
            <Area
              type="monotone"
              dataKey="bookings"
              stroke="none"
              fill="#004D4D"
              fillOpacity={0.1}
            />

            {/* LINE WITHOUT DOTS */}
            <Line
              type="monotone"
              dataKey="bookings"
              stroke="#004D4D"
              strokeWidth={2}
              dot={false}
              activeDot={false}
            />
          </ComposedChart>
        </ResponsiveContainer>
      </div>

      {/* Title and Controls */}
      <div className="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
        <h3 className="text-[22px] font-medium tracking-[-0.03em]">Views Report</h3>
        <div className="flex items-center gap-2 flex-wrap">
          {/* Filter Buttons */}
          <div className="flex items-center gap-2">
            {rangerFilters.map((filterOption, index) => (
              <button
                key={filterOption.id}
                onClick={() => setActiveFilter(filterOption.value)}
                className={`px-4 cursor-pointer py-2 rounded-[5px] text-[11px] font-medium hover:bg-gray-50 leading-[18px] font-['Outfit'] transition-colors ${
                  activeFilter === filterOption.value
                    ? 'bg-white border border-[#A1A1AA] text-[#18181B]'
                    : 'bg-white text-[#71717A]'
                } ${index > 0 ? 'ml-0' : ''}`}
              >
                {filterOption.label}
              </button>
            ))}
          </div>
        </div>
        {/* Export Excel Button */}
        <button
          onClick={handleExportToExcel}
          disabled={!formattedChartData || formattedChartData.length === 0}
          className="bg-white border cursor-pointer border-[#D4D4D8] rounded-[5px] px-4 py-2 flex items-center gap-2 hover:bg-gray-50 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <DocumentDownload className="w-4 h-3.5" />
          <span className="text-[11px] font-medium leading-[18px] font-['Outfit'] text-[#18181B]">
            Export Excel
          </span>
        </button>
      </div>
    </div>
  );
}
