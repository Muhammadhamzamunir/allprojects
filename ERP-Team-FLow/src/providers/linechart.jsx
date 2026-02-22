import React from "react";
import { Line } from "react-chartjs-2";

const LineChart = ({
  chartData,
  options = {},
  width = "100%",
  height = 300,
}) => {
  // Handle potential missing options object
  const mergedOptions = {
    ...options, // Use provided options if any
    scales: {
      yAxes: [
        {
          ticks: {
            beginAtZero: true, // Ensure y-axis starts at 0
          },
          ...options.scales?.yAxes?.[0], // Merge custom y-axis options
        },
      ],
      // Merge custom options for other axes (x-axis, etc.) if needed
    },
  };

  return (
    <div className="chart-container" style={{ width }}>
      <Line data={chartData} options={mergedOptions} height={height} />
    </div>
  );
};

export default LineChart;
