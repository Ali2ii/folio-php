(function() {
    // 1. تولید یا خواندن شناسه کاربر (بدون کوکی مزاحم)
    let visitorUUID = localStorage.getItem('visitor_uuid');
    if (!visitorUUID) {
        visitorUUID = 'v-' + Math.random().toString(36).substr(2, 9) + '-' + Date.now();
        localStorage.setItem('visitor_uuid', visitorUUID);
    }

    let visitId = 0;
    let secondsSpent = 0;
    let isActive = true;

    // تشخیص فعال بودن تب (برای اینکه اگر کاربر تب را عوض کرد، زمان نشمارد)
    document.addEventListener("visibilitychange", function() {
        isActive = document.visibilityState === 'visible';
    });

    // 2. تابع ارسال داده به سرور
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
            return await response.json();
        } catch (e) {
            console.error('Analytics Error:', e);
        }
    }

    // 3. شروع: ثبت بازدید صفحه
    sendData('view').then(res => {
        if (res && res.visit_id) {
            visitId = res.visit_id;
            startHeartbeat();
        }
    });

    // 4. تایمر (Heartbeat)
    function startHeartbeat() {
        setInterval(() => {
            if (isActive && visitId > 0) {
                secondsSpent += 5; // هر 5 ثانیه
                // هر 10 ثانیه به سرور خبر بده (برای کاهش ریکوئست)
                if (secondsSpent % 10 === 0) {
                    sendData('heartbeat', { 
                        visit_id: visitId, 
                        duration: secondsSpent 
                    });
                }
            }
        }, 5000); // تیک هر 5 ثانیه
    }

    // 5. هنگام بستن صفحه (تلاش برای ثبت آخرین لحظه)
    window.addEventListener('beforeunload', () => {
        if (visitId > 0) {
            // استفاده از sendBeacon برای اطمینان از ارسال در لحظه مرگ صفحه
            const data = JSON.stringify({
                type: 'heartbeat',
                visit_id: visitId,
                duration: secondsSpent
            });
            navigator.sendBeacon('/api/analytics', data);
        }
    });

})();