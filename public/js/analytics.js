(function() {
    let visitorUUID = localStorage.getItem('visitor_uuid');
    if (!visitorUUID) {
        visitorUUID = 'v-' + Math.random().toString(36).substr(2, 9) + '-' + Date.now();
        localStorage.setItem('visitor_uuid', visitorUUID);
    }

    let visitId = 0;
    let secondsSpent = 0;
    let isActive = true;

    document.addEventListener("visibilitychange", function() {
        isActive = document.visibilityState === 'visible';
    });

    async function sendData(type, data = {}) {
        try {
            const response = await fetch('/api/analytics', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    type: type,
                    uuid: visitorUUID,
                    url: window.location.pathname,
                    referrer: document.referrer,
                    ...data
                })
            });
            const result = await response.json();
            return result;
        } catch (e) {
            console.error('Analytics Error:', e);
        }
    }

    sendData('view').then(res => {
        if (res && res.visit_id) {
            visitId = res.visit_id;
            startHeartbeat();
        }
    });

    function startHeartbeat() {
        setInterval(() => {
            if (isActive && visitId > 0) {
                secondsSpent += 5;
                
                if (secondsSpent % 10 === 0) {
                    sendData('heartbeat', { 
                        visit_id: visitId, 
                        duration: secondsSpent 
                    });
                }
            }
        }, 5000);
    }

    window.addEventListener('beforeunload', () => {
        if (visitId > 0) {
            const data = JSON.stringify({
                type: 'heartbeat',
                visit_id: visitId,
                duration: secondsSpent
            });
            navigator.sendBeacon('/api/analytics', data);
        }
    });

})();