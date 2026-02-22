// const express = require('express');
// const cors = require('cors');
// const bodyParser = require('body-parser');

// // DB connection imports
// const { connectToDatabase } = require('./config/dbConnection');

// // Custom routes imports
// const productRoutes = require('./routes/ProductRoutes');
// const userRoutes = require('./routes/UserRoutes');
// const orderRoutes = require('./routes/OrderRoutes');
// const categoryRoutes = require('./routes/CategoryRoutes'); 
// const transactionRoutes = require('./routes/TransactionRoutes'); 
// const authRoutes = require('./routes/authRoutes');
// const forecastRoutes = require('./routes/forecastRoutes');


// const app = express();
// const PORT = process.env.PORT || 5000;

// // Middleware
// app.use(cors());
// app.use(bodyParser.json());

// connectToDatabase();

// // Custom Routes
// app.use('/products', productRoutes);
// app.use('/users', userRoutes);
// app.use('/auth', authRoutes);

// app.use('/orders', orderRoutes);
// app.use('/categories', categoryRoutes); 
// app.use('/transactions', transactionRoutes); 
// app.use('/ai', forecastRoutes); 


// // Default route
// app.get('/', (req, res) => {
//     res.send('Hello, Express!');
// });

// // Error handling middleware
// app.use((err, req, res, next) => {
//     console.error(err.stack);
//     res.status(500).send('Something went wrong!');
// });

// // Start the server
// app.listen(PORT, () => {
//     console.log(`Server is running on port ${PORT}`);
// });
const express = require('express');
const cors = require('cors');
const bodyParser = require('body-parser');

const { GoogleGenAI } = require("@google/genai");

// DB connection imports
const { connectToDatabase } = require('./config/dbConnection');

// Custom routes imports
const productRoutes = require('./routes/ProductRoutes');
const userRoutes = require('./routes/UserRoutes');
const orderRoutes = require('./routes/OrderRoutes');
const categoryRoutes = require('./routes/CategoryRoutes');
const transactionRoutes = require('./routes/TransactionRoutes');
const authRoutes = require('./routes/authRoutes');
const forecastRoutes = require('./routes/forecastRoutes');
const taskRoutes = require('./routes/TaskRoutes');
const attendanceRoutes = require('./routes/AttendanceRoutes');

const app = express();
const PORT = process.env.PORT || 5000;

// Middleware
app.use(cors());
app.use(bodyParser.json());

connectToDatabase();

// Custom Routes
app.use('/products', productRoutes);
app.use('/users', userRoutes);
app.use('/auth', authRoutes);
app.use('/orders', orderRoutes);
app.use('/categories', categoryRoutes);
app.use('/transactions', transactionRoutes);
app.use('/ai', forecastRoutes);
app.use('/tasks', taskRoutes);
app.use('/attendance', attendanceRoutes);

const GEMINI_API_KEY = 'AIzaSyBP_KcQfAkekUCVqRv5E2W1HMEvsgvlT40';
const PROJECT_ID = '776367455509';

// -------------------- GEMINI API ROUTE --------------------
// Initialize Gemini AI client with API key from environment variable
const ai = new GoogleGenAI({ apiKey: GEMINI_API_KEY });
app.post('/gemini/analyze', async (req, res) => {
  try {
    const { metric, data } = req.body;

    const prompt = `
You are an AI analytics assistant. Analyze the metric "${metric}" using the following data: ${JSON.stringify(data)}.

Return a concise, actionable insight in this exact JSON format:
{
  "summary": "<one-sentence overview>",
  "trend": "<up, down, neutral>",
  "forecast": "<brief forecast>",
  "recommendations": ["<recommendation 1>", "<recommendation 2>", "..."]
}

⚠️ Important: Do NOT wrap the response in markdown, code blocks, or quotes. Only return raw JSON.
`;

    const response = await ai.models.generateContent({
      model: "gemini-2.5-flash",
      contents: prompt
    });

    let rawText = response.text.trim();

    // Remove markdown code blocks if present
    rawText = rawText.replace(/```json|```/g, '').trim();

    let insight = {};
    try {
      // Try parsing directly
      insight = JSON.parse(rawText);
    } catch (err1) {
      console.warn("First parse failed, trying double parse...");

      try {
        // Try double parsing if AI wrapped JSON inside a string
        const outer = JSON.parse(rawText);
        insight = typeof outer === 'string' ? JSON.parse(outer) : outer;
      } catch (err2) {
        console.error("Double parse failed:", err2, rawText);
        insight = {
          summary: rawText,
          trend: 'neutral',
          forecast: '',
          recommendations: []
        };
      }
    }

    res.json({ insight });
  } catch (err) {
    console.error("Gemini API error:", err);
    res.status(500).json({ error: "Failed to fetch Gemini AI insights" });
  }
});

// -----------------------------------------------------------

// Default route
app.get('/', (req, res) => {
    res.send('Hello, Express!');
});

// Error handling middleware
app.use((err, req, res, next) => {
    console.error(err.stack);
    res.status(500).send('Something went wrong!');
});

// Start the server
app.listen(PORT, () => {
    console.log(`Server is running on port ${PORT}`);
});
