import formatDate from "./formatDate";
// import config from "../config/config";
import { getExcelLoanApplications } from "../apis";
// import { fatch } from "node-fetch";

// Function to create a new Google Sheets spreadsheet
const createGoogleSheet = async (data, status, loanType, formattedDate) => {
    try {
        const token =
            "ya29.c.c0AY_VpZh17njBbBOwEC3UF4w4OTBmgBrGQ09Pg4kG84DKVbwBBJBYWpOlNFBbRj4Z4-IrPYuUKLM2i5eifcuKWA3ySCjy-5dboRr_JRIJpMShPcvzQM1Pgzqyvx-6NdJyfk6_DDELnJH6rY8h326sa5kE9T3nj4MfefxsiX5Fk_QU2jgRbl27iOJp8vVEA9MHejBYkzrqgvVrP5J7bmor0-TTTi6NN4EfCkgIev63UKGF88XS2T9h8sx06XMjpojmA6HAuenIxToIt9UHrd8xMYOGhk00jujoJtvs67xY2AXpr5KedIp1PllASNuLHQ1jgyG2u7jrqf1GggjWvgTGRQadcHaj7EceXzikg0iZ6WFqWiiMuXHxY9ccqQG387K8VRMFMStsd2Ydxv69nVrvSOSRt3lkaZcW_qZkl-5wzp0c5c-b3Yn9cV1jk3_XQtxW8qJJoRnF3dUOOf_JYFnhiphiaY3fUhzd0Ipxpw3egzwnhl-93fByWOoi5SgMQiZZ71U7w0SY5_BSS82usqvvk6QYynwmminjt9njfk_c4bQqdISBwicaUVmRuBdYaRulwsFj8Z-auhfXS2zm1OJlpffUzyv-JfFlsZqyu7ceYuOydcRqj_7Q6gSRMyj6cu1aqgYUWx9d8OvW-lrMWOqMbdunMfj7-yOdivsZhQW6vavUc1_Mzii41-ISU8sQmR2WMmYXI1rMhX4agnMdo3dukUOhV1I-2OO4XIog5vSBqWc02tM4RWMo73k7-hYR_vV08ekQiuJ6wyv5vtlg0WaBu2suzal0JmfYa37OBzt1_Jteg4tpQuYjB97tz41sBMRual0wX5ZXUvv6j47rqjoMkhXaz92ffitXpsUR54nn7Zusyhp-o91-SwO1zdXOvje5oSybBecvYMj9XoO-_SdSf726batFgB9ck0hdY9bihV2VYXXw1gXVRhzyXJvbxRVqj6UYReRsgwt5-q3riv1qqqxXVbedahB9YabQ-VX4BbFf4rxOMusZui5";

        const response = await fetch("https://sheets.googleapis.com/v4/spreadsheets", {
            method: "POST",
            headers: {
                Authorization: `Bearer ${token}`,
                "Content-Type": "application/json",
            },
            body: JSON.stringify({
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
                                rowData: data.map((application) => {
                                    return {
                                        values: [
                                            application?.applicationId,
                                            formatDate(application?.createdAt, "dd-mm-yyyy"),
                                        ],
                                    };
                                }),
                            },
                        ],
                    },
                ],
            }),
        });

        const responseData = await response.json();

        window.open(responseData.spreadsheetUrl, "_blank");
    } catch (error) {
        console.error("Error creating spreadsheet:", error);
    }
};

const Download = async (status = "Filled", loanType = "Loan") => {
    const today = new Date();
    const formattedDate = `${today.getDate()}.${today.getMonth() + 1}.${today.getFullYear()}`;

    try {
        const { data } = await getExcelLoanApplications();

        await createGoogleSheet(data, status, loanType, formattedDate);
    } catch (error) {
        console.error("Error:", error);
    }
};

export default Download;
