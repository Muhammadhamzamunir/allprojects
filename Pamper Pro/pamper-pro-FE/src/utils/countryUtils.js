import { getData } from 'country-list';

/**
 * Clean country name by removing parentheses content (e.g., "United Arab Emirates (the)" -> "United Arab Emirates")
 * @param {string} name - Country name
 * @returns {string} Cleaned country name
 */
const cleanCountryName = name => {
  return name.replace(/\s*\([^)]*\)\s*/g, '').trim();
};

/**
 * Get list of all countries as options for dropdown
 * @returns {Array} Array of {label: string, value: string} objects
 */
export const getCountryOptions = () => {
  try {
    const countries = getData();    
    return countries
      .map(country => ({
        label: cleanCountryName(country.name),
        value: country.code, // ISO 3166-1 alpha-2 code (e.g., 'US', 'GB', 'NG')
        currency: country.currency,
        currencyCode: country.currencyCode,
        currencySymbol: country.currencySymbol,
        currencyName: country.currencyName
      }))
      .sort((a, b) => a.label.localeCompare(b.label));
  } catch (error) {
    console.error('Error getting country list:', error);
    // Fallback list of common countries
    return [
      { label: 'United States', value: 'US' },
      { label: 'United Kingdom', value: 'GB' },
      { label: 'Nigeria', value: 'NG' },
      { label: 'Pakistan', value: 'PK' },
      { label: 'India', value: 'IN' },
      { label: 'Canada', value: 'CA' },
      { label: 'Australia', value: 'AU' },
    ].sort((a, b) => a.label.localeCompare(b.label));
  }
};

/**
 * Get country name by country code
 * @param {string} code - ISO 3166-1 alpha-2 country code
 * @returns {string} Country name or empty string if not found
 */
export const getCountryNameByCode = code => {
  if (!code) return '';
  try {
    const countries = getData();
    const country = countries.find(c => c.code === code.toUpperCase());
    return country ? country.name : '';
  } catch (error) {
    console.error('Error getting country name:', error);
    return '';
  }
};

/**
 * Get country code by country name
 * @param {string} name - Country name
 * @returns {string} ISO 3166-1 alpha-2 country code or empty string if not found
 */
export const getCountryCodeByName = name => {
  if (!name) return '';
  try {
    const countries = getData();
    const country = countries.find(
      c => c.name.toLowerCase() === name.toLowerCase()
    );
    return country ? country.code : '';
  } catch (error) {
    console.error('Error getting country code:', error);
    return '';
  }
};

/**
 * Get currency code by country code
 * Maps country codes to currency codes
 * @param {string} countryCode - ISO 3166-1 alpha-2 country code (e.g., 'US', 'NG', 'GB')
 * @returns {string} Currency code (e.g., 'USD', 'NGN', 'GBP', 'EUR') or 'NGN' as default
 */
export const getCurrencyByCountryCode = countryCode => {
  if (!countryCode) return 'NGN';
  
  // Comprehensive country code to currency code mapping
  const countryCurrencyMap = {
    // North America
    US: 'USD', // United States
    CA: 'CAD', // Canada
    MX: 'MXN', // Mexico
    
    // Central America & Caribbean
    GT: 'GTQ', // Guatemala
    BZ: 'BZD', // Belize - map to USD
    SV: 'USD', // El Salvador
    HN: 'HNL', // Honduras - map to USD
    NI: 'NIO', // Nicaragua - map to USD
    CR: 'CRC', // Costa Rica - map to USD
    PA: 'PAB', // Panama - map to USD
    CU: 'CUP', // Cuba - map to USD
    JM: 'USD', // Jamaica
    HT: 'USD', // Haiti
    DO: 'DOP', // Dominican Republic
    PR: 'USD', // Puerto Rico
    TT: 'TTD', // Trinidad and Tobago - map to USD
    DM: 'XCD', // Dominica
    GD: 'XCD', // Grenada
    MS: 'XCD', // Montserrat
    LC: 'XCD', // Saint Lucia
    
    // South America
    BR: 'BRL', // Brazil
    AR: 'ARS', // Argentina
    CL: 'CLP', // Chile
    CO: 'COP', // Colombia
    PE: 'PEN', // Peru
    VE: 'VES', // Venezuela - map to USD
    EC: 'USD', // Ecuador
    BO: 'BOB', // Bolivia
    PY: 'PYG', // Paraguay
    UY: 'USD', // Uruguay
    GY: 'GYD', // Guyana - map to USD
    SR: 'SRD', // Suriname
    
    // Europe - Eurozone
    AT: 'EUR', BE: 'EUR', CY: 'EUR', EE: 'EUR', FI: 'EUR', FR: 'EUR',
    DE: 'EUR', GR: 'EUR', IE: 'EUR', IT: 'EUR', LV: 'EUR', LT: 'EUR',
    LU: 'EUR', MT: 'EUR', NL: 'EUR', PT: 'EUR', SK: 'EUR', SI: 'EUR', ES: 'EUR',
    
    // Europe - Non-Euro
    GB: 'GBP', // United Kingdom
    CH: 'CHF', // Switzerland
    SE: 'SEK', // Sweden
    NO: 'NOK', // Norway
    DK: 'DKK', // Denmark
    PL: 'PLN', // Poland
    CZ: 'CZK', // Czech Republic
    HU: 'HUF', // Hungary
    RO: 'RON', // Romania
    BG: 'BGN', // Bulgaria
    HR: 'EUR', // Croatia
    RS: 'RSD', // Serbia - map to EUR
    ME: 'EUR', // Montenegro
    AL: 'ALL', // Albania - map to EUR
    MK: 'MKD', // North Macedonia - map to EUR
    BA: 'BAM', // Bosnia and Herzegovina - map to EUR
    IS: 'ISK', // Iceland
    RU: 'RUB', // Russia
    UA: 'UAH', // Ukraine
    BY: 'BYN', // Belarus - map to RUB
    MD: 'MDL', // Moldova - map to EUR
    
    // Middle East
    SA: 'SAR', // Saudi Arabia
    AE: 'AED', // UAE
    QA: 'QAR', // Qatar
    KW: 'KWD', // Kuwait
    BH: 'BHD', // Bahrain
    OM: 'OMR', // Oman
    IL: 'ILS', // Israel
    TR: 'TRY', // Turkey
    IR: 'IRR', // Iran
    IQ: 'IQD', // Iraq - map to USD
    JO: 'JOD', // Jordan
    LB: 'LBP', // Lebanon - map to USD
    SY: 'SYP', // Syria - map to USD
    YE: 'YER', // Yemen - map to USD
    PS: 'ILS', // Palestine
    EG: 'EGP', // Egypt
    
    // Africa
    NG: 'NGN', // Nigeria
    ZA: 'ZAR', // South Africa
    KE: 'KES', // Kenya
    GH: 'GHS', // Ghana
    ET: 'ETB', // Ethiopia
    TZ: 'TZS', // Tanzania
    UG: 'UGX', // Uganda
    RW: 'RWF', // Rwanda
    CM: 'XAF', // Cameroon
    CI: 'XOF', // Ivory Coast
    SN: 'XOF', // Senegal
    MA: 'MAD', // Morocco
    DZ: 'DZD', // Algeria - map to EUR
    TN: 'TND', // Tunisia
    LY: 'LYD', // Libya - map to USD
    SD: 'SDG', // Sudan - map to USD
    ZW: 'ZWL', // Zimbabwe - map to USD
    MZ: 'MZN', // Mozambique
    AO: 'AOA', // Angola - map to USD
    ZM: 'ZMW', // Zambia
    MW: 'MWK', // Malawi
    MG: 'MGA', // Madagascar
    SL: 'SLE', // Sierra Leone
    BI: 'BIF', // Burundi
    BW: 'BWP', // Botswana
    CV: 'CVE', // Cape Verde
    GI: 'GIP', // Gibraltar
    GM: 'GMD', // Gambia
    GN: 'GNF', // Guinea
    
    // Asia
    CN: 'CNY', // China
    JP: 'JPY', // Japan
    IN: 'INR', // India
    PK: 'PKR', // Pakistan
    BD: 'BDT', // Bangladesh
    LK: 'LKR', // Sri Lanka
    NP: 'NPR', // Nepal
    SG: 'SGD', // Singapore
    MY: 'MYR', // Malaysia
    TH: 'THB', // Thailand
    ID: 'IDR', // Indonesia
    PH: 'PHP', // Philippines
    VN: 'VND', // Vietnam
    KR: 'KRW', // South Korea
    HK: 'HKD', // Hong Kong
    TW: 'TWD', // Taiwan
    MM: 'MMK', // Myanmar - map to USD
    KH: 'KHR', // Cambodia - map to USD
    LA: 'LAK', // Laos
    BN: 'BND', // Brunei - map to SGD
    MN: 'MNT', // Mongolia - map to USD
    KZ: 'KZT', // Kazakhstan - map to USD
    UZ: 'UZS', // Uzbekistan - map to USD
    KG: 'KGS', // Kyrgyzstan - map to USD
    TJ: 'TJS', // Tajikistan - map to USD
    TM: 'TMT', // Turkmenistan - map to USD
    AF: 'AFN', // Afghanistan - map to USD
    GE: 'GEL', // Georgia - map to USD
    AM: 'AMD', // Armenia - map to USD
    AZ: 'AZN', // Azerbaijan - map to USD
    
    // Oceania
    AU: 'AUD', // Australia
    NZ: 'NZD', // New Zealand
    FJ: 'FJD', // Fiji
    PG: 'PGK', // Papua New Guinea - map to USD
    SB: 'SBD', // Solomon Islands - map to USD
    VU: 'VUV', // Vanuatu - map to USD
    NC: 'XPF', // New Caledonia - map to EUR
    PF: 'XPF', // French Polynesia - map to EUR
    WS: 'WST', // Samoa - map to USD
    TO: 'TOP', // Tonga - map to USD
    FM: 'USD', // Micronesia
    PW: 'USD', // Palau
    MH: 'USD', // Marshall Islands
    KI: 'AUD', // Kiribati
    TV: 'AUD', // Tuvalu
    NR: 'AUD', // Nauru
    
    // Other
    BT: 'BTN', // Bhutan - map to INR
    MV: 'MVR', // Maldives - map to USD
  };

  // Available currencies in our dropdown
  const availableCurrencies = [
    'USD', 'EUR', 'GBP', 'JPY', 'CNY', 'CHF', 'CAD', 'AUD', 'NZD',
    'NGN', 'ZAR', 'GHS', 'KES', 'EGP',
    'INR', 'PKR', 'BDT', 'LKR', 'NPR', 'SGD', 'MYR', 'THB', 'IDR',
    'PHP', 'VND', 'KRW', 'HKD', 'TWD',
    'SAR', 'AED', 'QAR', 'KWD', 'BHD', 'OMR', 'ILS', 'TRY', 'IRR',
    'SEK', 'NOK', 'DKK', 'PLN', 'CZK', 'HUF', 'RON', 'BGN', 'RUB', 'UAH',
    'BRL', 'ARS', 'CLP', 'COP', 'MXN', 'PEN',
    'FJD', 'ALL', 'BIF', 'BOB', 'BWP', 'CVE', 'DOP', 'ETB', 'GIP', 'GMD',
    'GNF', 'GTQ', 'ISK', 'JOD', 'LAK', 'MAD', 'MGA', 'MWK', 'MZN', 'PYG',
    'RWF', 'SLE', 'SRD', 'TND', 'TZS', 'UGX', 'XAF', 'XCD', 'XOF', 'ZMW',
    'BTC'
  ];

  const code = countryCode.toUpperCase();
  const currency = countryCurrencyMap[code];
  
  // If country not found in map, default to USD
  if (!currency) {
    return 'USD';
  }
  
  // If currency is available in our dropdown, return it directly
  if (availableCurrencies.includes(currency)) {
    return currency;
  }
  
  // Map currencies not in our dropdown to closest available
  const currencyMapping = {
    // Map to USD (currencies not in our dropdown)
    'BZD': 'USD', 'HNL': 'USD', 'NIO': 'USD', 'CRC': 'USD',
    'PAB': 'USD', 'CUP': 'USD', 'TTD': 'USD', 'VES': 'USD', 'UYU': 'USD',
    'GYD': 'USD', 'IQD': 'USD', 'LBP': 'USD',
    'SYP': 'USD', 'YER': 'USD', 'LYD': 'USD', 'SDG': 'USD', 'ZWL': 'USD',
    'AOA': 'USD', 'MMK': 'USD', 'KHR': 'USD',
    'MNT': 'USD', 'KZT': 'USD', 'UZS': 'USD', 'KGS': 'USD',
    'TJS': 'USD', 'TMT': 'USD', 'AFN': 'USD', 'GEL': 'USD', 'AMD': 'USD',
    'AZN': 'USD', 'PGK': 'USD', 'SBD': 'USD', 'VUV': 'USD', 'WST': 'USD',
    'TOP': 'USD', 'MVR': 'USD',
    // Map to EUR (currencies not in our dropdown)
    'DZD': 'EUR', 'XPF': 'EUR', 'RSD': 'EUR', 'MKD': 'EUR',
    'BAM': 'EUR', 'MDL': 'EUR',
    // Map to other available currencies
    'BTN': 'INR', 'BND': 'SGD', 'BYN': 'RUB',
  };
  
  return currencyMapping[currency] || 'USD';
};

export const getCountryName = countryCode => {
  return getCountryNameByCode(countryCode);
};