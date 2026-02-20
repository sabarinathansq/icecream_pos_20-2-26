// sw.js

self.addEventListener('push', function (event) {
    const data = event.data.json();
    console.log("Push received:", data);
    
    const options = {
        body: data.body,
        icon: data.icon || '/assets/images/users/avatar-4.jpg',
        badge: data.badge || '/assets/images/badge_noti.png',
        image: data.image || '/assets/images/icecream_bg_600x400.jpg', // banner image
        vibrate: data.vibrate || [200, 100, 200], // vibration pattern
        data: { url: data.url }
    };

    event.waitUntil(
        self.registration.showNotification(data.title, options)
    );
});

self.addEventListener('notificationclick', function (event) {
    event.notification.close();

    // ✅ Try to play sound AFTER user clicks (autoplay-safe)
    const audio = new Audio('/assets/sound/bell_sound.mp3');
    audio.play().catch(err => console.log("Sound blocked:", err));

    const targetUrl = event.notification.data.url || "/";
    event.waitUntil(
        clients.matchAll({ type: "window", includeUncontrolled: true }).then(clientList => {
            for (const client of clientList) {
                if (client.url === targetUrl && 'focus' in client) {
                    return client.focus();
                }
            }
            if (clients.openWindow) {
                return clients.openWindow(targetUrl);
            }
        })
    );
});
