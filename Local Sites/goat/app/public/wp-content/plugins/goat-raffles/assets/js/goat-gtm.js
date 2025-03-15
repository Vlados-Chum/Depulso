window.userInfo = goatInfo.user_info
window.customData = goatInfo.custom_data
window.raffleInfo = goatInfo.raffle_info
window.isSignup = goatInfo.is_sign_up

// Attach generateUniqueEventId to the global scope
window.generateUniqueEventId = () => {
    return 'event_' + Math.random().toString(36).substring(2) + Date.now()
};

// Attach addCustomDataLayer to the global scope
window.addCustomDataLayer = (eventInfo, customData = {}) => {

    const dataObject = {
        ...eventInfo,
    }


	window.customDataCurrent = {
	...window.customData,
	...customData
	}

    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push(dataObject)
}

// Attach triggerEPVEvents to the global scope
window.triggerEPVEvents = () => {
    setTimeout(() => {
        window.addCustomDataLayer({
            event: 'EPV 15s',
            event_name: 'EPV 15s',
        })
    }, 15000)

    setTimeout(() => {
        window.addCustomDataLayer({
            event: 'EPV 30s',
            event_name: 'EPV 30s',
        });
    }, 30000)

    setTimeout(() => {
        window.addCustomDataLayer({
            event: 'EPV 1m',
            event_name: 'EPV 1m',
        })
    }, 60000)
}

// Ensure DOM is loaded before running initial scripts
document.addEventListener('DOMContentLoaded', () => {
    window.addCustomDataLayer({
        event: 'Page view',
        event_name: 'Page view',
    })
    window.triggerEPVEvents();

    if(window.raffleInfo.content_name) {
        window.addCustomDataLayer({
            event: 'View Content',
            event_name: 'View Content',
        }, window.raffleInfo)
    }

    // if(window.isSignup) {
        // window.addCustomDataLayer({
            // event: 'Add to Cart',
            // event_name: 'Add to Cart',
        // })
    // }
})