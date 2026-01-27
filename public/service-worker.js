const CACHE_NAME = 'game-coins-pwa-v1';
const urlsToCache = [
    '/',
    '/build/assets/app.css',
    '/build/assets/app.js',
];

// Install event - cache assets
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => {
                return cache.addAll(urlsToCache);
            })
    );
});

// Fetch event - serve from cache, fallback to network
self.addEventListener('fetch', (event) => {
    event.respondWith(
        caches.match(event.request)
            .then((response) => {
                // Cache hit - return response
                if (response) {
                    return response;
                }
                return fetch(event.request).then(
                    (response) => {
                        // Check if valid response
                        if (!response || response.status !== 200 || response.type !== 'basic') {
                            return response;
                        }

                        // Clone the response
                        const responseToCache = response.clone();

                        caches.open(CACHE_NAME)
                            .then((cache) => {
                                cache.put(event.request, responseToCache);
                            });

                        return response;
                    }
                );
            })
    );
});

// Activate event - clean up old caches
self.addEventListener('activate', (event) => {
    const cacheWhitelist = [CACHE_NAME];
    event.waitUntil(
        caches.keys().then((cacheNames) => {
            return Promise.all(
                cacheNames.map((cacheName) => {
                    if (cacheWhitelist.indexOf(cacheName) === -1) {
                        return caches.delete(cacheName);
                    }
                })
            );
        })
    );
});

// Background sync for token operations
self.addEventListener('sync', (event) => {
    if (event.tag === 'sync-tokens') {
        event.waitUntil(syncTokens());
    }
});

async function syncTokens() {
    try {
        // Implement background sync logic for token operations
        console.log('Background sync: tokens');
    } catch (error) {
        console.error('Background sync failed:', error);
    }
}

// Payment Request API handler
self.addEventListener('paymentrequest', (event) => {
    event.respondWith(handlePaymentRequest(event));
});

async function handlePaymentRequest(event) {
    try {
        const paymentRequestEvent = event;
        const paymentRequestId = paymentRequestEvent.paymentRequestId;
        const methodData = paymentRequestEvent.methodData;
        const details = paymentRequestEvent.total;
        const paymentRequestOrigin = paymentRequestEvent.paymentRequestOrigin;
        
        // Extract payment amount and convert to tokens (cents)
        const amount = Math.round(details.amount.value * 100);
        const description = details.label || 'Payment';
        
        // Build payment URL with parameters
        const paymentUrl = new URL('/payment', self.location.origin);
        paymentUrl.searchParams.set('payment_request', paymentRequestId);
        paymentUrl.searchParams.set('amount', amount.toString());
        paymentUrl.searchParams.set('description', description);
        paymentUrl.searchParams.set('origin', paymentRequestOrigin);
        
        // Open payment handler window
        const windowClient = await self.clients.openWindow(paymentUrl.toString());
        
        // Wait for payment to be processed
        return new Promise((resolve, reject) => {
            // Listen for payment result from the payment page
            const channel = new BroadcastChannel('payment_channel');
            
            channel.onmessage = (e) => {
                if (e.data.type === 'PAYMENT_RESPONSE' && e.data.requestId === paymentRequestId) {
                    resolve({
                        methodName: methodData[0].supportedMethods,
                        details: e.data.details,
                    });
                    channel.close();
                } else if (e.data.type === 'PAYMENT_ERROR' && e.data.requestId === paymentRequestId) {
                    reject(new Error(e.data.error));
                    channel.close();
                }
            };
            
            // Timeout after 5 minutes
            setTimeout(() => {
                reject(new Error('Payment request timeout'));
                channel.close();
            }, 300000);
        });
    } catch (error) {
        console.error('Payment request handling failed:', error);
        throw error;
    }
}

// Push notification handler for payment updates
self.addEventListener('push', (event) => {
    if (event.data) {
        const data = event.data.json();
        
        if (data.type === 'token_update') {
            const options = {
                body: data.message || 'Your token balance has been updated',
                icon: '/icons/icon-192x192.png',
                badge: '/icons/icon-96x96.png',
                data: {
                    url: '/tokens',
                },
            };
            
            event.waitUntil(
                self.registration.showNotification('Token Update', options)
            );
        }
    }
});

// Handle notification clicks
self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    
    event.waitUntil(
        self.clients.openWindow(event.notification.data.url || '/')
    );
});
