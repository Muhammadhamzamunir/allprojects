import axiosClient from "../../axios.js";
import store from "../index.js";
import qz from 'qz-tray';
import {computed} from "vue";

const state = {
    loading: false,
    data: null,
};

const mutations = {

};

const actions = {
    async printReceipt({commit}) {
        if (!qz.websocket.isActive()) {
            await qz.websocket.connect({ retries: 2, delay: 1 });
        }

        const printer = await qz.printers.getDefault();
        const config = qz.configs.create(printer);
        // const config = qz.configs.create(printer, { htmlOptions: { encoding: 'UTF-8', pageWidth: '80mm' } });
        const receipt = formatReceipt();
        await qz.print(config, receipt);

        console.log('Receipt sent to printer.');
    },

    printPDFSummary({commit}, payload) {
        let response;
        console.log(payload);

        if (payload.id) {
            commit('app/SetIsLoading', true, { root: true })
            response = axiosClient.get(`/pdf/workorders/${payload.id}`)
                .then( res => {
                    console.log(res.data);
                    commit('app/SetIsLoading', false, { root: true })
                    return res;
                }).catch( error => {
                    commit('app/SetIsLoading', false, { root: true })
                    throw error;
                });
        }
        return response;
    },
};

async function urlToBase64Image(url) {
    const response = await fetch(url);
    const blob = await response.blob();

    return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.onloadend = () => {
            // remove "data:image/png;base64," prefix
            const rawBase64 = reader.result.split(',')[1];
            resolve(rawBase64);
        };
        reader.onerror = reject;
        reader.readAsDataURL(blob);
    });
}
function replacePlaceholders(templateHtml, data) {
    let output = templateHtml;

    // 1. Replace {Barcode} with <svg>
    if (data.Barcode) {
        output = output.replace(/\{Barcode\}/g, '<svg id="barcode"></svg>');
    }
    // 2. Replace {Tracker} with <svg>
    if (data.Tracker) {
        output = output.replace('{Tracker}', '<div id="qr-code"></div>');
    }
    // 3. Handle item rows inside <tbody> only
    if (data.Items && Array.isArray(data.Items)) {
        const tbodyMatch = output.match(/<tbody[^>]*>([\s\S]*?)<\/tbody>/);
        if (tbodyMatch) {
            const tbodyContent = tbodyMatch[1];

            // Find the first row containing {Item Name} (or any item field)
            const rowMatch = tbodyContent.match(/<tr[^>]*>[\s\S]*?\{Item Name\}[\s\S]*?<\/tr>/);
            if (rowMatch) {
                const itemRow = rowMatch[0];

                // Generate repeated rows
                const repeatedRows = data.Items.map(item => {
                    let rowHtml = itemRow;
                    Object.keys(item).forEach(key => {
                        const regex = new RegExp(`\\{${key}\\}`, 'g');
                        rowHtml = rowHtml.replace(regex, item[key]);
                    });
                    return rowHtml;
                }).join('');

                // Replace the original single row with the repeated rows inside tbody
                const newTbodyContent = tbodyContent.replace(itemRow, repeatedRows);
                output = output.replace(tbodyContent, newTbodyContent);
            }
        }
    }

    // 4. Replace normal placeholders
    Object.keys(data).forEach(key => {
        if (Array.isArray(data[key])) return; // already handled
        const regex = new RegExp(`\\{${key}\\}`, 'g');
        output = output.replace(regex, data[key]);
    });

    return output;
}

function calculateWarranty(item) {
    const warranty = item.inventory?.warranty;

    if (!warranty || !warranty.value || !warranty.type) {
        return 'No Warranty';
    }

    const typeTitleCase = warranty.type.charAt(0).toUpperCase() + warranty.type.slice(1);

    if (item.warranty_expiry && typeof item.id === 'string') {
        const expiryDate = new Date(item.warranty_expiry);
        const today = new Date();
        const formattedDate = expiryDate.toISOString().split('T')[0];

        return expiryDate < today
            ? `Warranty expired on ${formattedDate}`
            : `Warranty valid until ${formattedDate}`;
    } else {
        return `${warranty.value} ${typeTitleCase}`;
    }
}
async function formatReceipt() {
    const customer = computed(() => store.state.workorder.data.lead.customer);
    const businees_details = computed(()=> store.state.app.business)
    const storeFaultItem = computed(() => store.state.workorder.data.item_or_service)
    const assets_dynamic_attribute = computed(() => store.state.workorder.data.dynamic_attributes.assets)
    const workorder = computed(() => store.state.workorder.data);
    const quote = computed(() => store.state.workorder.data.quote);
    const business_setting = computed(() => store.state.app.business_setting)
    const catalogs = computed(()=>store.state.registery.data)
    const formFields = computed(() => store.state.formCustomization.formFields.dynamic_attributes)
    const data = store.state.printDocument.documentTypes.find((i) => i.name === 'Receipt');
    const findCatalog = (fieldLabel, type, id) => {
        if (!catalogs.value.length) return null;
        const catalogId = formFields.value?.[type]?.find(item => item.label === fieldLabel)?.catalog_id;
        if (!catalogId) return null;
        const catalog = catalogs.value.find(item => item.id === catalogId);
        return catalog?.children?.find(item => item.id === id)?.name || null;
    };
    const formatCurrency = (amount) => {
        const symbol =  business_setting.value?.currency || '$'
        const sign      = amount < 0 ? '- ' : '';
        const absolute  = Math.abs(amount).toFixed(2);
        return `${sign}${symbol}${absolute}`;
    };
    const variables = {
        "Customer Name": customer.value.full_name || 'Not Provided',
        "Customer Email": customer.value.email || 'Not Provided',
        "Customer Phone": customer.value.phone || 'Not Provided',
        "Customer Address": customer.value.address ? customer.value.address + ' ' + (customer.value.city || '') + ' ' + (customer.value.state || '') + ' ' + (customer.value.country || '') + ' ' + (customer.value.post_code || '') : 'Not Provided',
        "Business Name": businees_details.value.name || 'Not Provided',
        "Business Email": businees_details.value.email || 'Not Provided',
        "Business Phone": businees_details.value.phone || 'Not Provided',
        "Business Address": businees_details.value.address ? businees_details.value.address + ' ' + (businees_details.value.city || '') + ' ' + (businees_details.value.state || '') + ' ' + (businees_details.value.country || '') + ' ' + (businees_details.value.post_code || '') : 'Not Provided',
        "Workorder Number": workorder.value.uid,
        "Issue Date": new Date(workorder.value.created_at).toISOString().split('T')[0],
        "Due Date" :  'Not Provided',
        "Barcode": workorder.value.barcode_number,
        "Tracker": window.location.origin +'/'+ businees_details.value.application_key +'/tracker/'+ workorder.value.id,
        "Asset Name": storeFaultItem.value?.directories?.filter((_, key) => key > 0).map(item => item.name).join(' ') || 'Not Provided',
        "Asset Serial Number": storeFaultItem.value?.asset?.serial_number || 'Not Provided',
        "Asset Location" : assets_dynamic_attribute.value?.['Location']?.name || 'Not Provided',
        "Asset Model" :  'Not Provided',
        "Asset Issues" : assets_dynamic_attribute.value?.['Issues']?.map(issue => (findCatalog('Issues', 'assets', issue))).filter(Boolean).join(', ') || 'Not Provided',
        "Items": quote.value.items.map((item)=>{
            return {
                "Item Name": item.name,
                "Item Qty": item.quantity,
                "Item Unit Price": formatCurrency(item.price),
                "Item Amount": formatCurrency(item.subtotal),
                "Warranty": calculateWarranty(item)
            }
        }),
        "Total": formatCurrency(quote.value.total || 0),
        "Amount Due":  formatCurrency( 0),
        "Subtotal": formatCurrency(quote.value.subtotal || 0),
    };

    return  replacePlaceholders(data.html, variables);
}

// async function formatReceipt() {
//     const data = state.data;
//     const business = store.state.app.business;
//     const business_setting = store.state.app.business_setting;
//     const current_branch = store.state.app.current_branch;
//     const quote = data.sale ? data.sale.quote : data.workorder.quote;
//     console.log(business_setting.receipt_note);
//     const payment_amount = data.payment_amount ?? 0.00;
//     const balance_amount = data.balance_amount ?? 0.00;
//
//     let imageCommand = '';
//     // if (business.logo) {
//     //     try {
//     //         const base64Image = await  urlToBase64Image(business.logo.content);
//     //         imageCommand = {
//     //             type: 'raw',
//     //             format: 'image',
//     //             flavor: 'base64',
//     //             data: base64Image,
//     //             options: {
//     //                 language: 'ESCPOS',
//     //                 dotDensity: 'double',
//     //             },
//     //         };
//     //     } catch (e) {
//     //         console.error('Error loading image:', e);
//     //     }
//     // }
//     // Handy function for building control characters
//     const chr = (n) => String.fromCharCode(n);
//
//     // Example of using a CODE39 barcode with "ABC123"
//     // If your 'data' object has a code (e.g., data.code), you can use that instead
//     const code = data?.code || 'ABC123';
//     const barcode =
//         '\x1D' + 'h' + chr(80) +      // barcode height
//         '\x1D' + 'f' + chr(0) +       // font for the printed number
//         '\x1D' + 'k' + chr(69) +      // code39
//         chr(code.length) + code + chr(0);
//
//     // Build receipt array with ESC/POS commands and text
//     return [
//         '\x1B' + '\x61' + '\x31', // center align
//         imageCommand ? imageCommand : '',
//         '\x1B' + '\x40',          // init
//         '\x1B' + '\x61' + '\x31', // center align
//         '\x1B' + '\x21' + '\x30', // em mode on
//         business.name + '\x0A',
//         '\x1B' + '\x21' + '\x0A' + '\x1B' + '\x45' + '\x0A', // em mode off
//         '\x0A',                   // line break
//         `Store: ${current_branch.branch_name}` + '\x0A', // text and line break
//         // `Store Manager: ${receipt_data.store_manager}` + '\x0A', // text and line break
//         `Phone: ${business.phone ?? ''}` + '\x0A', // text and line break
//         `Date: ${ new Date().toLocaleString() }` + '\x0A',
//         '\x0A', // line break
//
//         '\x1B' + '\x45' + '\x0D', // bold on
//         'Invoice #INV00045\x0A',
//         '\x1B' + '\x45' + '\x00', // bold off
//         '\x0A',
//
//         '===============================================' + '\x0A',
//         'Description                           Amount($)', //print special char symbol after numeric
//         '\x0A',                   // line break
//         '-----------------------------------------------' + '\x0A',
//         ...quote.items.map(item => `${item.name.padEnd(40)} ${ item.price.toFixed(2) }` + '\x0A'),
//         '\x0A',
//         '-----------------------------------------------' + '\x0A',
//
//         `${'Subtotal:'.padEnd(40)}${ quote.subtotal.toFixed(2) }` + '\x0A',
//
//         `${'Discount'.padEnd(40)}${ parseFloat(quote.discount).toFixed(2) }` + '\x0A',
//
//         `${'TAX'.padEnd(40)}${ parseFloat(quote.tax).toFixed(2) }` + '\x0A',
//
//         '-----------------------------------------------' + '\x0A',
//         `${'Total:'.padEnd(40)}${ parseFloat(quote.total).toFixed(2) }` + '\x0A',
//         '-----------------------------------------------' + '\x0A',
//         `${'Payment Method:'.padEnd(40)} Cash` + '\x0A',
//         '\x1B' + '\x45' + '\x0D', // bold on
//         `${'Paid:'.padEnd(37)} ${ payment_amount }` + '\x0A',
//         '\x1B' + '\x45' + '\x0A', // bold off
//         `${'Balance Amount:'.padEnd(40)} ${ balance_amount }` + '\x0A',
//         '===============================================' + '\x0A' + '\x0A',
//         '\x1B' + '\x45' + '\x0A', // bold off
//         '\x1B' + '\x4D' + '\x31', // small text
//         `${ business_setting.receipt_note }` + '\x0A' + '\x0A',
//         '\x1B' + '\x61' + '\x31', // center align
//         'Thank you for shopping' + '\x0A',
//         'For Trading Hours please visit https://fixitize.com' + '\x0A',
//         '\x1B' + '\x4D' + '\x30', // normal text
//         '------------------------------------------' + '\x0A',
//
//         // Print the barcode
//         '\x1B' + '\x61' + '\x31', // center align
//         barcode,
//
//         // Feed and cut
//         '\x0A\x0A\x0A\x0A\x0A\x0A',
//         '\x1B' + '\x69', // cut paper (old syntax)
//
//         // Kick out cash drawer
//         '\x10' + '\x14' + '\x01' + '\x00' + '\x05',
//     ];
// }
const getters = {};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
    getters
};
