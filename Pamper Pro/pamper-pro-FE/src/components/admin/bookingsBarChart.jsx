import { ResponsiveContainer, BarChart, Bar, XAxis, YAxis, Tooltip, CartesianGrid } from 'recharts';

const CustomTooltip = ({ active, payload, label }) => {
  if (!active || !payload?.length) return null;
  const bookingsPayload = payload.find(item => item.dataKey === 'bookings');
  const revenue = bookingsPayload?.payload?.revenue ?? 0;
  const bookings = bookingsPayload?.value ?? 0;

  return (
    <div className="relative" style={{ width: 132, height: 95 }}>
      <div className="absolute inset-0 rounded-[20px] bg-[rgba(0,0,0,0.5)] backdrop-blur-[18px] px-4 py-3 text-white">
        <p className="text-xs font-semibold ">Month Of {label}</p>
        <p className="text-3xl font-normal leading-tight tracking-[-0.02em]">${revenue} </p>
        <p className="text-xs font-normal leading-tight tracking-[-0.02em] text-white/70">
          {bookings} bookings
        </p>
      </div>
    </div>
  );
};

export default function BookingsBarChart({ data = [], highlightIndex = 4, average = 0 }) {
  const maxBookings = Math.max(...data.map(item => item.bookings), 0);
  const chartData = data.map((item, index) => ({
    label: item.month,
    bookings: item.bookings,
    revenue: item.revenue,
    remaining: Math.max(maxBookings - item.bookings, 0),
    isHighlight: index === highlightIndex,
  }));

  return (
    <article className="bg-[#004D4D] text-white rounded-[28px] font-outfit p-6 sm:p-8 shadow-sm flex flex-col gap-6 h-full">
      <header>
        <p className="text-[22px] font-normal text-[#FAFAFA]">Bookings Revenue Per Month</p>
        <p className="text-base text-[#838685] font-normal">
          Your average per week is {average?.percentage || 0}%
        </p>
      </header>

      <div className="relative lg:h-96 md:h-80 h-64 min-[300px]:h-44 min-[370px]:h-64">
        <div className="absolute inset-x-6 top-4 border-t-2 border-dashed border-white/40" />
        <div className="absolute inset-x-6 bottom-10 border-t-2 border-dashed border-white/40" />

        <ResponsiveContainer width="100%" height="100%">
          <BarChart
            data={chartData}
            margin={{ top: 20, right: 16, left: 16, bottom: 12 }}
            barCategoryGap="10%"
          >
            <CartesianGrid vertical={false} strokeDasharray="2 4" stroke="rgba(255,255,255,0.08)" />
            <XAxis
              dataKey="label"
              axisLine={false}
              tickLine={false}
              tick={{ fill: '#FAFAFA', fontSize: 12 }}
              dy={6}
            />
            <YAxis
              axisLine={false}
              tickLine={false}
              tick={{ fill: '#FAFAFA', fontSize: 12 }}
              width={32}
              allowDecimals={false}
            />
            <Tooltip content={<CustomTooltip />} cursor={{ fill: 'rgba(255,255,255,0.02)' }} />
            <Bar
              dataKey="bookings"
              stackId="bookings"
              fill="#FFFFFF"
              radius={[32, 32, 32, 32]}
              isAnimationActive={false}
              barSize={60}
            />
            <Bar
              dataKey="remaining"
              stackId="bookings"
              fill="#0A2E2E"
              radius={[32, 32, 32, 32]}
              isAnimationActive={false}
              barSize={40}
            />
          </BarChart>
        </ResponsiveContainer>
      </div>
    </article>
  );
}
