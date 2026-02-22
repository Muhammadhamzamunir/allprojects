/* eslint-disable react/prop-types */
import { Chart as ChartJS, ArcElement, Tooltip, Legend } from "chart.js";
import { Pie } from "react-chartjs-2";
import ChartDataLabels from "chartjs-plugin-datalabels";

ChartJS.register(ArcElement, Tooltip, Legend, ChartDataLabels);

const PieChart = ({
    // labels = ["Cash", "Card", "UPI", "Other"],
    chartData = [12, 19, 3, 6],
}) => {
    const data = {
        // labels,
        datasets: [
            {
                label: "Payments",
                data: chartData,
                backgroundColor: ["#00704A", "#407BFF", "#E58A7B", "#FFE45F"],
                borderColor: ["#00704A", "#407BFF", "#E58A7B", "#FFE45F"],
                borderWidth: 1,
                PerformanceEntry: true,
            },
        ],
        PerformanceMeasure: true,
    };

    const options = {
        plugins: {
            datalabels: {
                formatter: (value, context) => {
                    const total = context.chart.data.datasets[0].data.reduce(
                        (sum, val) => sum + val,
                        0
                    );
                    const percentage = ((value / total) * 100).toFixed(2) + "%";
                    return percentage;
                },
                color: "#fff",
                font: {
                    weight: "bold",
                    size: 18,
                },
            },
        },
    };

    return <Pie data={data} options={options} />;
};

export { PieChart };
