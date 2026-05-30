<script>
(function() {
    'use strict';

    // ===== 1. Intercept window.confirm (untuk popup bawaan) =====
    const originalConfirm = window.confirm;
    window.confirm = function(message) {
        if (message && typeof message === 'string') {
            const lower = message.toLowerCase();
            if (lower.includes('expired') || lower.includes('refresh') || 
                lower.includes('csrf') || lower.includes('token') || lower.includes('419')) {
                console.log('[419 Handler] Confirm intercepted, redirecting...');
                window.location.href = '/admin/login';
                return false;
            }
        }
        return originalConfirm.apply(this, arguments);
    };

    // ===== 2. Patch fetch untuk intercept 419 response =====
    const originalFetch = window.fetch;
    window.fetch = function(...args) {
        return originalFetch.apply(this, args).then(response => {
            if (response.status === 419) {
                console.log('[419 Handler] Fetch 419 detected, redirecting...');
                window.location.href = '/admin/login';
                throw new Error('Session expired - redirecting');
            }
            return response;
        }).catch(error => {
            if (error.message && error.message.includes('Session expired')) {
                return new Promise(() => {}); // Never resolve, page is redirecting
            }
            throw error;
        });
    };

    // ===== 3. Patch XMLHttpRequest untuk intercept 419 =====
    const originalXHROpen = XMLHttpRequest.prototype.open;
    const originalXHRSend = XMLHttpRequest.prototype.send;
    
    XMLHttpRequest.prototype.open = function(...args) {
        this._url = args[1];
        return originalXHROpen.apply(this, args);
    };
    
    XMLHttpRequest.prototype.send = function(...args) {
        this.addEventListener('load', function() {
            if (this.status === 419) {
                console.log('[419 Handler] XHR 419 detected, redirecting...');
                window.location.href = '/admin/login';
            }
        });
        return originalXHRSend.apply(this, args);
    };

    // ===== 4. Livewire v3 Error Handler =====
    document.addEventListener('livewire:init', () => {
        if (window.Livewire) {
            Livewire.hook('request', ({ fail }) => {
                fail(({ status, content }) => {
                    if (status === 419) {
                        console.log('[419 Handler] Livewire request failed with 419, redirecting...');
                        window.location.href = '/admin/login';
                    }
                });
            });
        }
    });

    // ===== 5. Fallback: Monitor DOM untuk halaman 419 yang ter-render =====
    const observer = new MutationObserver((mutations) => {
        const body = document.body;
        if (body && body.innerText) {
            const text = body.innerText.toLowerCase();
            if (text.includes('sesi telah berakhir') || text.includes('419')) {
                // Cek apakah ada sidebar Filament (berarti 419 di dalam panel)
                if (document.querySelector('[x-data]') && document.querySelector('.fi-sidebar')) {
                    console.log('[419 Handler] 419 page detected inside panel, redirecting...');
                    window.location.href = '/admin/login';
                }
            }
        }
    });
    
    observer.observe(document.documentElement, { 
        childList: true, 
        subtree: true,
        characterData: true 
    });

    console.log('[419 Handler] All interception methods ACTIVE');
})();
</script>