import axios from "axios";
import formatDate from "./formatDate";
import config from "../config/config";
import credentials from "./vartikproject-47fcb410b678.json";

const http = axios.create({
    baseURL: config.apiUrl,
});

http.interceptors.request.use((config) => {
    config.headers["Authorization"] = localStorage.getItem("tcn");
    return config;
});

const createGoogleSheet = async (data, status, loanType, formattedDate) => {
    const headers = [
        "APPLICATION ID",
        "DATE",
        "CAR NAME",
        "MO. NUMBER",
        "CUSTOMER NAME",
        "CAR NUMBER",
        "CAR MODAL",
        "CAR OWNER NAME",
        "DSA NAME",
        "COMPANY NAME",
        "BANK NAME",
        "LOCATION",
    ];

    const csvRows = [
        headers.join(","),
        ...data.map((application) =>
            [
                application?.applicationId,
                formatDate(application?.createdAt, "dd-mm-yyyy"),
                application?.additionalDetails?.nameValuePairs?.variant,
                application?.mobile,
                `${application?.fname} ${application?.lname}`,
                application?.additionalDetails?.nameValuePairs?.regNo,
                application?.additionalDetails?.nameValuePairs?.model,
                application?.additionalDetails?.nameValuePairs?.rcOwnerName,
                `${application?.fname} ${application?.lname}`,
                application?.additionalDetails?.nameValuePairs?.make,
                application?.additionalDetails?.nameValuePairs?.incomeCreditedBankName,
                application?.address.details,
            ].join(",")
        ),
    ];

    try {
        const auth = new google.auth.JWT(credentials.client_email, null, credentials.private_key, [
            "https://www.googleapis.com/auth/spreadsheets",
        ]);

        const sheets = google.sheets({ version: "v4", auth });

        const response = await sheets.spreadsheets.create({
            resource: {
                properties: {
                    title: `${status}_${loanType}_Applications_${formattedDate}`,
                },
                sheets: [
                    {
                        properties: {
                            title: "Sheet1",
                        },
                        data: [
                            {
                                rowData: csvRows.map((row) => {
                                    return {
                                        values: row.split(",").map((cell) => ({
                                            userEnteredValue: { stringValue: cell },
                                        })),
                                    };
                                }),
                            },
                        ],
                    },
                ],
            },
        });

        return response.data.spreadsheetUrl;
    } catch (error) {
        console.error("Error creating spreadsheet:", error);
        console.error("Error response data:", error.response?.data);
        throw error;
    }
};

// Function to download data and create a Google Sheets spreadsheet
const downloadAndCreateSheet = async (status = "Filled", loanType = "Loan") => {
    const today = new Date();
    const formattedDate = `${today.getDate()}.${today.getMonth() + 1}.${today.getFullYear()}`;

    try {
        // Get loan application data from your API
        const { data } = await http.get("/api/v1/loan-application/all");

        // Create a new Google Sheets spreadsheet
        const spreadsheetUrl = await createGoogleSheet(data?.data?.applications, status, loanType, formattedDate);

        // Open the spreadsheet URL in a new tab
        window.open(spreadsheetUrl, "_blank");
    } catch (error) {
        console.error("Error:", error);
    }
};

// Export the function for use in other parts of your application
export default downloadAndCreateSheet;
