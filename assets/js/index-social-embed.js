(function () {
    var socialGrid = document.querySelector('.home-social-grid');
    var socialCards = document.querySelectorAll('.home-social-card');
    if (!socialGrid || !socialCards.length) {
        return;
    }

    function isBrokenCard(cardEl) {
        if (!cardEl) {
            return false;
        }

        var text = (cardEl.textContent || '').toLowerCase();
        return (
            text.indexOf('tautan ke foto atau video ini mungkin sudah rusak') !== -1 ||
            text.indexOf('postingan tersebut sudah dihapus') !== -1 ||
            text.indexOf('postingan tidak tersedia') !== -1 ||
            text.indexOf('konten tidak tersedia') !== -1 ||
            text.indexOf('link you followed may be broken') !== -1 ||
            text.indexOf('page may have been removed') !== -1
        );
    }

    function cleanInvalidEmbeds() {
        var cards = socialGrid.querySelectorAll('.home-social-card');
        cards.forEach(function (card) {
            var embed = card.querySelector('.instagram-media');
            if (!embed) {
                return;
            }

            embed.classList.remove('hidden');

            var skeleton = card.querySelector('.ig-skeleton');
            if (skeleton) {
                skeleton.remove();
            }

            if (isBrokenCard(card)) {
                card.remove();
            }
        });
    }

    var script = document.createElement('script');
    script.src = '//www.instagram.com/embed.js';
    script.async = true;
    script.onload = function () {
        if (window.instgrm) {
            window.instgrm.Embeds.process();
        }

        // Mobile often renders embed content later; keep pruning for a short window.
        cleanInvalidEmbeds();

        var tries = 0;
        var maxTries = 15;
        var timer = setInterval(function () {
            tries += 1;
            cleanInvalidEmbeds();

            if (typeof window.__rebuildHomeSocialCarousel === 'function') {
                window.__rebuildHomeSocialCarousel();
            }

            if (tries >= maxTries) {
                clearInterval(timer);
            }
        }, 800);

        if ('MutationObserver' in window) {
            var observer = new MutationObserver(function () {
                cleanInvalidEmbeds();
                if (typeof window.__rebuildHomeSocialCarousel === 'function') {
                    window.__rebuildHomeSocialCarousel();
                }
            });
            observer.observe(socialGrid, { childList: true, subtree: true });
            setTimeout(function () {
                observer.disconnect();
            }, 13000);
        }
    };

    document.body.appendChild(script);
})();
