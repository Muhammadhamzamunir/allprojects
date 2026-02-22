import store from "../store/index.js";
import {computed, ref, toRaw, watch} from "vue";
import {differenceInCalendarDays, differenceInDays, differenceInHours, differenceInMinutes} from "date-fns";

export default {
    install(app) {
        app.config.globalProperties.$clone = (obj) => {
            try {
                return structuredClone(toRaw(obj))
            } catch {
                return JSON.parse(JSON.stringify(toRaw(obj)))
            }
        }
        // Format Titlecase Letters or Words
        app.config.globalProperties.$titleCase = (string) => {
            if (!string) return '';
            return string.split(' ').map(word => {
                return word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
            }).join(' ');
        };

        app.config.globalProperties.$upperCase = (string) => {
            if (!string) return '';
            return string.toUpperCase();
        };

        // Format Amount
        const business_setting = computed(() => store.state.app.business_setting)
        const time_format = ref(business_setting.value?.time_format);
        const date_format = ref(business_setting.value?.date_format);
        const currency = ref(business_setting.value?.currency);
        const price_format = ref(business_setting.value?.price_format);
        const price_rounding = ref(business_setting.value?.price_rounding);

        watch(business_setting, (newSetting) => {
            currency.value = (newSetting?.currency || '$').split('-')[1] || '$';
            price_format.value = newSetting?.price_format || 2;
            price_rounding.value = newSetting?.price_rounding || 'normal';
            time_format.value = newSetting?.time_format || 'h:i A';
            date_format.value = newSetting?.date_format || 'd/m/Y';
        }, { immediate: true });

        app.config.globalProperties.$formatAmount = (amount, format = price_format.value) => {
            let roundedAmount;
            const factor = Math.pow(10, Number(format));
            const isNegative = Number(amount) < 0;
            const absoluteAmount = Math.abs(Number(amount));

            if (price_rounding.value === 'ceil') {
                roundedAmount = Math.floor(absoluteAmount * factor) / factor;
            } else if (price_rounding.value === 'floor') {
                roundedAmount = Math.ceil(absoluteAmount * factor) / factor;
            } else {
                roundedAmount = Math.round(absoluteAmount * factor) / factor;
            }

            const formatted = currency.value + roundedAmount.toFixed(Number(format));
            return isNegative ? `-${formatted}` : formatted;
        };


        app.config.globalProperties.$timeFormat = (dateString) => {
            if(!dateString) return '';

            const date = new Date(dateString);
            let options = {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
            };
            let locale = 'en-GB';

            switch (date_format.value) {
                case 'dd/MM/yyyy':
                    locale = 'en-GB';
                    break;
                case 'MM/dd/yyyy':
                    locale = 'en-US';
                    break;
                case 'Y-MM-dd':
                    locale = 'en-CA';
                    break;
            }

            switch (time_format.value) {
                case 'h:i A':
                    options.hour = '2-digit';
                    options.minute = '2-digit';
                    options.hour12 = true;
                    break;
                case 'H:i':
                    options.hour = '2-digit';
                    options.minute = '2-digit';
                    options.hour12 = false;
                    break;
            }

            const formatter = new Intl.DateTimeFormat(locale, options);

            let formattedDate =  formatter.format(date);
            return formattedDate.replace('am', 'AM').replace('pm', 'PM');

        };

        app.config.globalProperties.$equal = (str1, str2) => {
            if (typeof str1 !== 'string' || typeof str2 !== 'string') {
                return false; // Return false if either of the arguments is not a string
            }

            const lowerStr1 = str1.toLowerCase();
            const lowerStr2 = str2.toLowerCase();

            return lowerStr1 === lowerStr2;
        };

        app.config.globalProperties.$dateRangeFormat = ()=>{
            return date_format.value;
        };
        app.config.globalProperties.$dueDateAndTme = (futureDate) => {
            if (!futureDate) {
                return '';
            }
            const now = new Date();
            const targetDate = new Date(futureDate);
            const diffDays = differenceInCalendarDays(targetDate, now);
            const dayWord = Math.abs(diffDays) === 1 ? 'Day' : 'Days';

            if (diffDays > 0) {
                return `${diffDays} ${dayWord} left`;
            } else if (diffDays < 0) {
                return `Overdue by ${Math.abs(diffDays)} ${dayWord}`;
            } else {
                return 'Today';
            }
        }
        app.config.globalProperties.$updateTime = (futureDate) => {
            const now = new Date();
            const targetDate = new Date(futureDate);

            const diffMinutes = differenceInMinutes(targetDate, now);
            if (Math.abs(diffMinutes) < 60) {
                if (Math.abs(diffMinutes) === 0) {
                    return 'Now';
                }
                return `${Math.abs(diffMinutes)} min ago`;
            }

            const diffHours = differenceInHours(targetDate, now);
            if (Math.abs(diffHours) < 24) {
                return `${Math.abs(diffHours)}h ago`;
            }

            const diffDays = differenceInDays(targetDate, now);
            if (Math.abs(diffDays) === 0) {
                return 'Today';
            }
            return `${Math.abs(diffDays)}d ago`;
        }
    }
};
