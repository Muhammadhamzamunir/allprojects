
const url =  'https://app.fixitize.com/files/widget.js';
const state = {
    booking_script : null
};

const mutations = {
    setBookingScript(state, key) {
        state.booking_script = `
<div id="booking-widget-container"></div>
<script src="${url}"
        data-key="${key}"
        async>
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const widget = document.querySelector('.booking-widget-container');
    const targetContainer = document.getElementById('booking-widget-container');
    if (widget && targetContainer) {
        targetContainer.appendChild(widget);
    }
});
</script>`
    }
};

const actions = {
    setBookingScript({commit}, key) {
        commit('setBookingScript', key)
    }
};

const getters = {};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
    getters
};
