document.addEventListener('DOMContentLoaded', function() {
            const ticker = document.querySelector('.news-ticker');
            if (ticker) {
                const tickerWidth = ticker.offsetWidth;
                const containerWidth = document.querySelector('.breaking-news-ticker').offsetWidth;

                // إعادة حساب مدة الحركة بناءً على عرض المحتوى
                const duration = tickerWidth / 50; // 50px per second

                ticker.style.animationDuration = duration + 's';
            }
        });

