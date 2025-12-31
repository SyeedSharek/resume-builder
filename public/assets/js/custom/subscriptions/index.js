/*
============================================================
Subscriptions Page Script
File: index.js
Location: public/assets/js/custom/subscriptions/index.js
============================================================

TABLE OF CONTENTS
------------------------------------------------------------
1. Cancel Subscription Confirmation
2. Usage Bar Animation (if needed)
------------------------------------------------------------
*/

// 1. Cancel Subscription Confirmation
// (Handled inline in Blade with confirm(), but you can enhance here if needed)

// 2. Usage Bar Animation (Optional: Animate usage bars on load)
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.usage-progress').forEach(function(bar) {
        const width = bar.style.width;
        bar.style.width = '0';
        setTimeout(() => {
            bar.style.transition = 'width 0.7s cubic-bezier(0.4,0,0.2,1)';
            bar.style.width = width;
        }, 100);
    });
});
