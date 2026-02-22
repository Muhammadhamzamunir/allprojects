// plugins/intlTelInput.js
import intlTelInput from 'intl-tel-input';
import 'intl-tel-input/build/css/intlTelInput.css';
export default {
    install(app, options) {
        app.directive('intl-tel-input', {
            mounted(el, binding) {
                const iti = intlTelInput(el, {
                    separateDialCode: true,
                    preferredCountries:["au"],
                    initialCountry: "auto",
                    nationalMode: false,
                    fixDropdownWidth: true,
                    autoPlaceholder: "aggressive",
                    customPlaceholder: function(selectedCountryPlaceholder, selectedCountryData) {
                        var maskPattern = selectedCountryPlaceholder.replace(/\d/g, '9');

                        if (maskPattern.match(/^[\d9\s\-\(\)]+$/)) {
                            $(el).mask(maskPattern.trim());
                        } else {
                            $(el).mask("999 999 9999");
                        }

                        return selectedCountryPlaceholder;
                    },
                    geoIpLookup: callback => {
                        fetch("https://ipapi.co/json")
                            .then(res => res.json())
                            .then(data => callback(data.country_code))
                            .catch(() => callback("pk"));
                    },
                    utilsScript: "intl-tel-input/build/js/utils.js",
                    containerClass: "rounded-md shadow-sm",
                    ...binding.value
                });

                el.__intlTelInputInstance__ = iti;

                if (iti.promise) {
                    iti.promise.then(() => {
                        console.log("Utils loaded successfully");
                    }).catch(error => {
                        console.error("Error loading utils:", error);
                    });
                }
                // console.log("intlTelInput instance created:", iti);

            },
            unmounted(el) {
                if (el.__intlTelInputInstance__) {
                    el.__intlTelInputInstance__.destroy();
                }
            }
        });
    }
};
