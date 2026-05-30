<script>
    (function() {
        'use strict';

        const USERNAME = @js(auth()->user()?->name ?? null);

        if (!USERNAME) {
            return;
        }

        function injectUsername() {
            const selectors = [
                'button[x-data][x-on\\:click*="userMenu"]',
                'button[aria-label*="menu"]',
                'nav button img[alt]',
                'header button img[alt]',
                '.fi-topbar button img',
                '[data-slot="topbar.end"] button',
                'button > img[alt][class*="avatar"]',
                'button > img[alt][class*="rounded"]'
            ];

            let userMenuButton = null;

            for (const selector of selectors) {
                const elements = document.querySelectorAll(selector);
                for (const el of elements) {
                    const button = el.tagName === 'BUTTON' ? el : el.closest('button');
                    if (button && button.querySelector('img')) {
                        userMenuButton = button;
                        break;
                    }
                }
                if (userMenuButton) break;
            }

            if (!userMenuButton) {
                return false;
            }

            if (userMenuButton.dataset.usernameInjected) {
                return true;
            }

            userMenuButton.dataset.usernameInjected = 'true';

            const wrapper = document.createElement('div');
            wrapper.className = 'fi-username-wrapper';
            wrapper.style.cssText = 'display: flex; align-items: center; gap: 0.75rem;';

            const usernameSpan = document.createElement('span');
            usernameSpan.className = 'fi-username-display';
            usernameSpan.textContent = USERNAME;

            Object.assign(usernameSpan.style, {
                fontSize: '0.875rem',
                fontWeight: '500',
                whiteSpace: 'nowrap',
                display: 'inline-block',
                cursor: 'default',
                pointerEvents: 'auto'
            });

            usernameSpan.addEventListener('click', (e) => {
                e.stopPropagation();
                e.stopImmediatePropagation();
                e.preventDefault();
                return false;
            }, true);

            ['mousedown', 'mouseup', 'dblclick'].forEach(eventType => {
                usernameSpan.addEventListener(eventType, (e) => {
                    e.stopPropagation();
                    e.stopImmediatePropagation();
                    e.preventDefault();
                    return false;
                }, true);
            });

            const updateColor = () => {
                if (document.documentElement.classList.contains('dark')) {
                    usernameSpan.style.color = '#e5e7eb';
                } else {
                    usernameSpan.style.color = '#374151';
                }
            };
            updateColor();

            const parent = userMenuButton.parentNode;
            parent.insertBefore(wrapper, userMenuButton);

            wrapper.appendChild(usernameSpan);
            wrapper.appendChild(userMenuButton);

            wrapper.addEventListener('click', (e) => {
                if (e.target === usernameSpan || e.target.classList.contains('fi-username-display')) {
                    e.stopPropagation();
                    e.stopImmediatePropagation();
                    e.preventDefault();
                    return false;
                }
            }, true);

            const observer = new MutationObserver(updateColor);
            observer.observe(document.documentElement, {
                attributes: true,
                attributeFilter: ['class']
            });

            return true;
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', attemptInject);
        } else {
            attemptInject();
        }

        function attemptInject() {
            if (injectUsername()) {
                return;
            }

            let attempts = 0;
            const maxAttempts = 20;
            const retryInterval = setInterval(() => {
                attempts++;

                if (injectUsername() || attempts >= maxAttempts) {
                    clearInterval(retryInterval);
                }
            }, 500);

            document.addEventListener('livewire:init', () => {
                setTimeout(injectUsername, 100);
            });
            
            document.addEventListener('livewire:navigated', () => {
                setTimeout(injectUsername, 100);
            });
        }
    })();
</script>

<style>
    nav button[data-username-injected="true"],
    header button[data-username-injected="true"] {
        display: flex !important;
        align-items: center !important;
    }
    
    .fi-username-wrapper {
        background-color: rgba(255, 255, 255, 0.08); /* Soft translucent white */
        padding: 0.25rem 0.25rem 0.25rem 0.875rem; /* Tight padding to hug avatar */
        border-radius: 9999px; /* Perfect pill shape */
        margin: 0;
        box-shadow: none; /* Clean flat look */
        border: none; /* No border */
        transition: background-color 0.2s ease-in-out;
        gap: 0.5rem !important; /* Close gap */
    }

    @media (min-width: 768px) {
        .fi-username-wrapper {
            padding: 0.375rem 0.375rem 0.375rem 1rem;
            gap: 0.625rem !important;
        }
    }

    .fi-username-wrapper:hover {
        background-color: rgba(255, 255, 255, 0.15); /* Slightly brighter on hover */
    }

    html:not(.dark) .fi-username-wrapper {
        background-color: rgba(0, 0, 0, 0.05); /* Soft translucent gray */
        box-shadow: none;
        border: none;
    }

    html:not(.dark) .fi-username-wrapper:hover {
        background-color: rgba(0, 0, 0, 0.08);
    }
</style>