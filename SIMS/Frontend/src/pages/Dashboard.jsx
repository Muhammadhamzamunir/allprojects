import React, { useEffect, useState } from 'react';
import { Line, PolarArea } from 'react-chartjs-2';
import { Chart, registerables, CategoryScale, LinearScale, PointElement, LineElement, Title, Tooltip, Legend, ArcElement } from 'chart.js';
import { Loader } from 'lucide-react';
import DashboardHeader from '../components/dashboardheader';
import { motion } from 'framer-motion';

// Register Chart.js components
Chart.register(...registerables, CategoryScale, LinearScale, PointElement, LineElement, Title, Tooltip, Legend, ArcElement);

const ForecastDashboard = () => {
    const [insightModalOpen, setInsightModalOpen] = useState(false);
    const [insightData, setInsightData] = useState({ summary: '', trend: 'neutral', forecast: '', recommendations: [] });
    const [insightLoading, setInsightLoading] = useState(false);
    const [data, setData] = useState(null);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);
    const [timeRange, setTimeRange] = useState('monthly');
    const [forecastDays, setForecastDays] = useState(7);
    const [chartTypes, setChartTypes] = useState({ orders: 'line', transactions: 'area', users: 'line' });
    const [role, setRole] = useState(''); // admin, manager, staff

    // Fetch role from localStorage
    useEffect(() => {
        const userRole = localStorage.getItem('role');
        setRole(userRole || '');
    }, []);

    // Fetch dashboard data
    useEffect(() => {
        setLoading(true);
        fetch(`http://localhost:5000/ai/all-forecasts?timeRange=${timeRange}&forecastDays=${forecastDays}`)
            .then(res => res.ok ? res.json() : Promise.reject('Network error'))
            .then(result => { setData(result); setError(null); })
            .catch(err => { console.error(err); setError('Failed to load forecast data'); })
            .finally(() => setLoading(false));
    }, [timeRange, forecastDays]);

    const toggleChartType = (metricName) => {
        setChartTypes(prev => {
            const nextType = prev[metricName] === 'line' ? 'area' : prev[metricName] === 'area' ? 'polarArea' : 'line';
            return { ...prev, [metricName]: nextType };
        });
    };

    const [speechUtterance, setSpeechUtterance] = useState(null);
    const [isSpeaking, setIsSpeaking] = useState(false);
    const [isLoadingSpeech, setIsLoadingSpeech] = useState(false);
    const [spokenWordIndex, setSpokenWordIndex] = useState(null);
    // Play / Pause functions
    // const speakInsight = () => {
    //     if (!insightData || !('speechSynthesis' in window)) return;

    //     // Stop any previous utterance
    //     window.speechSynthesis.cancel();

    //     const utterance = new SpeechSynthesisUtterance(
    //         `${insightData.summary}. Forecast: ${insightData.forecast}. Recommendations: ${insightData.recommendations?.join('. ')}.`
    //     );

    //     utterance.onstart = () => setIsSpeaking(true);
    //     utterance.onend = () => setIsSpeaking(false);
    //     utterance.onerror = () => setIsSpeaking(false);

    //     setSpeechUtterance(utterance);
    //     window.speechSynthesis.speak(utterance);
    // };
    const speakInsight = () => {
        if (!insightData || !('speechSynthesis' in window)) return;

        setIsLoadingSpeech(true);
        const synth = window.speechSynthesis;
        const fullText = `${insightData.summary}. Forecast: ${insightData.forecast}. Recommendations: ${insightData.recommendations?.join('. ')}`;

        const utterance = new SpeechSynthesisUtterance(fullText);

        utterance.onstart = () => {
            setIsSpeaking(true);
            setIsLoadingSpeech(false);
        };

        utterance.onend = () => {
            setIsSpeaking(false);
            setSpokenWordIndex(null);
        };

        utterance.onerror = () => {
            setIsSpeaking(false);
            setIsLoadingSpeech(false);
        };

        utterance.onboundary = (event) => {
            if (event.name === 'word') {
                const charIndex = event.charIndex;
                const words = fullText.split(' ');
                let total = 0;
                for (let i = 0; i < words.length; i++) {
                    total += words[i].length + 1;
                    if (charIndex < total) {
                        setSpokenWordIndex(i);
                        break;
                    }
                }
            }
        };

        synth.cancel();
        synth.speak(utterance);
    };


    const pauseSpeech = () => {
        const synth = window.speechSynthesis;
        if (synth.speaking && !synth.paused) {
            synth.pause();
            setIsSpeaking(false);
        }
    };


    const resumeSpeech = () => {
        if (!('speechSynthesis' in window)) return;
        const synth = window.speechSynthesis;
        if (synth.paused) {
            synth.resume();
            setIsSpeaking(true);
        }
    };

    useEffect(() => {
        return () => {
            if (window.speechSynthesis.speaking || window.speechSynthesis.paused) {
                window.speechSynthesis.cancel();
                setIsSpeaking(false);
                setSpokenWordIndex(-1);
            }
        };
    }, [insightModalOpen]);
    const handleAIInsight = async (metricName) => {
        setInsightLoading(true);
        setInsightModalOpen(true);

        try {
            const response = await fetch(`http://localhost:5000/gemini/analyze`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ metric: metricName, data: data[metricName] })
            });

            const result = await response.json();

            let rawText = '';
            let parsed = {};

            if (typeof result.insight === 'string') {
                // Clean up raw string
                rawText = result.insight.replace(/```json|```/g, '').trim();

                try {
                    parsed = JSON.parse(rawText);
                } catch (err) {
                    console.error('Failed to parse AI JSON:', err, rawText);
                    parsed = {
                        summary: rawText,
                        trend: 'neutral',
                        forecast: '',
                        recommendations: []
                    };
                }
            } else if (typeof result.insight === 'object') {
                parsed = result.insight;
            } else {
                parsed = {
                    summary: 'No valid insight received.',
                    trend: 'neutral',
                    forecast: '',
                    recommendations: []
                };
            }

            setInsightData({
                summary: parsed.summary || 'No summary available.',
                trend: parsed.trend || 'neutral',
                forecast: parsed.forecast || '',
                recommendations: Array.isArray(parsed.recommendations) ? parsed.recommendations : []
            });

        } catch (err) {
            console.error('Insight fetch failed:', err);
            setInsightData({
                summary: 'Failed to load AI insights.',
                trend: 'neutral',
                forecast: '',
                recommendations: []
            });
        } finally {
            setInsightLoading(false);
        }
    };



    const getGrowthIndicator = (metricName) => {
        if (!data?.[metricName]?.forecast?.length) return { trend: "neutral", percentage: "0%" };
        const lastHistorical = data[metricName].historical[data[metricName].historical.length - 1]?.value || 0;
        const firstForecast = data[metricName].forecast[0]?.value || 0;
        const change = lastHistorical === 0 ? 100 : ((firstForecast - lastHistorical) / lastHistorical * 100).toFixed(1);
        const trend = change > 0 ? "up" : change < 0 ? "down" : "neutral";
        return { trend, percentage: `${Math.abs(change)}%` };
    };

    const createChartData = (metricName, chartType) => {
        if (!data?.[metricName]?.historical) return { labels: [], datasets: [] };
        const historical = data[metricName].historical;
        const forecast = data[metricName].forecast;
        const baseColor = { orders: 'rgba(54, 162, 235, 1)', transactions: 'rgba(255, 99, 132, 1)', users: 'rgba(75, 192, 192, 1)' }[metricName] || 'rgba(54, 162, 235, 1)';
        if (chartType === 'polarArea') {
            return { labels: forecast.map(f => f.date), datasets: [{ label: metricName, data: forecast.map(f => f.value), backgroundColor: forecast.map((_, i) => baseColor.replace('1)', `${0.6 + 0.4 * (i / forecast.length)})`)) }] };
        }
        const histValues = historical.map(h => h.value);
        const forecastValues = forecast.map(f => f.value);
        return {
            labels: [...historical.map(h => h.date), ...forecast.map(f => f.date)],
            datasets: [
                { label: 'Historical', data: [...histValues, ...Array(forecast.length).fill(null)], borderColor: baseColor, fill: chartType === 'area', tension: 0.3 },
                { label: 'Forecast', data: [...Array(histValues.length).fill(null), ...forecastValues], borderColor: baseColor.replace('1)', '0.8)'), borderDash: [5, 5], fill: chartType === 'area', tension: 0.3 }
            ]
        };
    };

    const getChartOptions = (chartType) => ({
        responsive: true,
        maintainAspectRatio: false,
        plugins: { tooltip: { mode: 'index', intersect: false }, legend: { position: 'top' } },
        scales: chartType === 'line' || chartType === 'area' ? { y: { beginAtZero: true, ticks: { precision: 0 } } } : {}
    });

    const renderChart = (metricName, chartType) => chartType === 'polarArea' ? <PolarArea data={createChartData(metricName, chartType)} options={getChartOptions(chartType)} /> : <Line data={createChartData(metricName, chartType)} options={getChartOptions(chartType)} />;

    if (loading) return <div className="flex flex-col items-center justify-center py-12">
            <Loader className="h-8 w-8 text-blue-600 animate-spin" />
            <p className="mt-4 text-gray-500">Loading dashboard...</p>
          </div>;
    if (error) return <div className="text-red-500 text-center mt-8">{error}</div>;

    return (
        <>
            <DashboardHeader />
            <div className="p-4 md:p-8 bg-gray-50 min-h-screen">
                <div className="max-w-7xl mx-auto text-center mb-6">
                    <h1 className="text-2xl md:text-3xl font-bold">📊 AI-Powered Forecast Dashboard</h1>
                    <p className="text-gray-600 mt-2">Predictive analytics for your business metrics</p>

                    {/* Filters */}
                    <div className="mt-6 flex justify-center flex-wrap gap-4">
                        {/* Time Range Selection */}
                        <div className="inline-flex rounded-md shadow-sm bg-white" role="group">
                            {['daily', 'monthly'].map(range => (
                                <button
                                    key={range}
                                    type="button"
                                    className={`px-4 py-2 text-sm font-medium ${timeRange === range ? 'bg-blue-500 text-white' : 'bg-white text-gray-700 hover:bg-gray-100'} ${range === 'daily' ? 'rounded-l-lg' : 'rounded-r-lg'}`}
                                    onClick={() => setTimeRange(range)}
                                >
                                    {range.charAt(0).toUpperCase() + range.slice(1)}
                                </button>
                            ))}
                        </div>

                        {/* Forecast Days Selection */}
                        <div className="inline-flex rounded-md shadow-sm bg-white" role="group">
                            {[3, 7, 14, 30].map(days => (
                                <button
                                    key={days}
                                    type="button"
                                    className={`px-4 py-2 text-sm font-medium ${forecastDays === days ? 'bg-blue-500 text-white' : 'bg-white text-gray-700 hover:bg-gray-100'} ${days === 3 ? 'rounded-l-lg' : ''} ${days === 30 ? 'rounded-r-lg' : ''}`}
                                    onClick={() => setForecastDays(days)}
                                >
                                    {days} {days === 1 ? 'Day' : 'Days'}
                                </button>
                            ))}
                        </div>
                    </div>
                </div>

                <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {/* Orders card */}
                    {['Admin', 'Manager', 'Staff'].includes(role) && (
                        <div className="bg-white rounded-xl shadow-md overflow-hidden">
                            <div className="p-4 border-b border-gray-100">
                                <div className="flex justify-between items-center">
                                    <h2 className="text-lg font-semibold">Orders Forecast</h2>
                                    <button onClick={() => toggleChartType('orders')} className="text-xs bg-gray-100 px-2 py-1 rounded">{chartTypes.orders}</button>
                                </div>
                                <div className="mt-4 h-64">{renderChart('orders', chartTypes.orders)}</div>
                                <button onClick={() => handleAIInsight('orders')} className="mt-2 w-full bg-purple-600 hover:bg-purple-700 text-white py-2 rounded">Get AI Insight</button>
                            </div>
                        </div>
                    )}

                    {/* Transactions card */}
                    {['Admin', 'Manager'].includes(role) && (
                        <div className="bg-white rounded-xl shadow-md overflow-hidden">
                            <div className="p-4 border-b border-gray-100">
                                <div className="flex justify-between items-center">
                                    <h2 className="text-lg font-semibold">Transactions Forecast</h2>
                                    <button onClick={() => toggleChartType('transactions')} className="text-xs bg-gray-100 px-2 py-1 rounded">{chartTypes.transactions}</button>
                                </div>
                                <div className="mt-4 h-64">{renderChart('transactions', chartTypes.transactions)}</div>
                                <button onClick={() => handleAIInsight('transactions')} className="mt-2 w-full bg-purple-600 hover:bg-purple-700 text-white py-2 rounded">Get AI Insight</button>
                            </div>
                        </div>
                    )}

                    {/* Users card */}
                    {role === 'Admin' && (
                        <div className="bg-white rounded-xl shadow-md overflow-hidden">
                            <div className="p-4 border-b border-gray-100">
                                <div className="flex justify-between items-center">
                                    <h2 className="text-lg font-semibold">Users Forecast</h2>
                                    <button onClick={() => toggleChartType('users')} className="text-xs bg-gray-100 px-2 py-1 rounded">{chartTypes.users}</button>
                                </div>
                                <div className="mt-4 h-64">{renderChart('users', chartTypes.users)}</div>
                                <button onClick={() => handleAIInsight('users')} className="mt-2 w-full bg-purple-600 hover:bg-purple-700 text-white py-2 rounded">Get AI Insight</button>
                            </div>
                        </div>
                    )}
                </div>
            </div>


            {/* AI Insight Modal */}
            {insightModalOpen && (
                <div className={`fixed inset-0 bg-black/50 bg-opacity-50 flex items-center justify-center z-50 p-4 overflow-y-auto ${insightModalOpen ? 'opacity-100' : 'opacity-0 pointer-events-none'}`}>
                    <div className="fixed inset-0 " aria-hidden="true"></div>

                    <div className="relative bg-white rounded-xl shadow-2xl w-full max-w-3xl p-8 max-h-[90vh] overflow-y-auto">
                        
                        <button
                            onClick={() => setInsightModalOpen(false)}
                            className="absolute top-4 right-4 text-gray-500  text-2xl font-semibold transition-colors focus:outline-none "
                            aria-label="Close insight modal"
                        >
                            &times;
                        </button>

                       
                        <h3 className="text-2xl font-bold text-gray-800 mb-6 text-center flex items-center justify-center gap-2">
                            <span className="text-blue-600">🧠</span> AI-Powered Insights
                        </h3>

                        
                        {insightLoading ? (
                             <div className="flex flex-col items-center justify-center ">
                                    <Loader className="h-4 w-4 text-blue-600 animate-spin" />
                                     <p className="mt-4 text-gray-500">Generating insights...</p>
                            </div>
                        ) : (
                            <div className="space-y-8">
                               
                                <div>
                                    <h4 className="text-lg font-semibold text-gray-800 mb-3 flex items-center gap-2">
                                        <span>📊</span> Summary
                                    </h4>
                                    <div className="text-gray-700 leading-relaxed flex flex-wrap gap-1.5 bg-gray-50 p-4 rounded-lg">
                                        {insightData.summary}
                                    </div>
                                </div>

                               
                                {insightData.forecast && (
                                    <div>
                                        <h4 className="text-lg font-semibold text-gray-800 mb-3 flex items-center gap-2">
                                            <span>🔮</span> Forecast
                                        </h4>
                                        <p className="text-gray-600 italic bg-gray-50 p-4 rounded-lg">{insightData.forecast}</p>
                                    </div>
                                )}

                                
                                {insightData.recommendations?.length > 0 && (
                                    <div>
                                        <h4 className="text-lg font-semibold text-gray-800 mb-3 flex items-center gap-2">
                                            <span>🛠️</span> Recommendations
                                        </h4>
                                        <ul className="list-disc list-inside space-y-2 text-gray-700 bg-gray-50 p-4 rounded-lg">
                                            {insightData.recommendations.map((rec, i) => (
                                                <li key={i} className="leading-relaxed">{rec}</li>
                                            ))}
                                        </ul>
                                    </div>
                                )}

                                
                                <div className="flex flex-col sm:flex-row gap-4 mt-8">
                                    <button
                                        onClick={speakInsight}
                                        disabled={isSpeaking || isLoadingSpeech}
                                        className={`flex-1 py-3 px-4 rounded-lg font-semibold text-white transition-all duration-200 flex items-center justify-center gap-2 ${isSpeaking || isLoadingSpeech
                                            ? 'bg-blue-400 cursor-not-allowed'
                                            : 'bg-blue-600 hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2'
                                            }`}
                                        aria-label={isSpeaking ? 'Speaking insight' : 'Play insight'}
                                    >
                                        {isLoadingSpeech ? (
                                             <div className="flex flex-col items-center justify-center ">
                                                        <Loader className="h-4 w-4 text-white animate-spin" />
                                              </div>
                                        ) : isSpeaking ? (
                                            '🔊 Speaking...'
                                        ) : (
                                            '▶ Play Insight'
                                        )}
                                    </button>
                                    <button
                                        onClick={pauseSpeech}
                                        disabled={!isSpeaking}
                                        className={`flex-1 py-3 px-4 rounded-lg font-semibold text-white transition-all duration-200 flex items-center justify-center gap-2 ${!isSpeaking
                                            ? 'bg-yellow-400 cursor-not-allowed'
                                            : 'bg-yellow-600 hover:bg-yellow-700 focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2'
                                            }`}
                                        aria-label="Pause insight"
                                    >
                                        ⏸ Pause
                                    </button>
                                </div>
                            </div>
                        )}
                    </div>
                </div>
            )}




        </>
    );
};

export default ForecastDashboard;
