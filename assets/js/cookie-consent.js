function acceptCookies() {
    var d = new Date();
    d.setTime(d.getTime() + 365 * 24 * 60 * 60 * 1000);
    document.cookie = 'omah_cookie_consent=accepted; expires=' + d.toUTCString() + '; path=/; SameSite=Lax';

    var banner = document.getElementById('cookieConsentBanner');
    if (banner) {
        banner.style.display = 'none';
    }
}

function declineCookies() {
    var d = new Date();
    d.setTime(d.getTime() + 30 * 24 * 60 * 60 * 1000);
    document.cookie = 'omah_cookie_consent=declined; expires=' + d.toUTCString() + '; path=/; SameSite=Lax';

    var banner = document.getElementById('cookieConsentBanner');
    if (banner) {
        banner.style.display = 'none';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    var acceptBtn = document.getElementById('cookieBtnAccept');
    var declineBtn = document.getElementById('cookieBtnDecline');

    if (acceptBtn) {
        acceptBtn.addEventListener('click', acceptCookies);
    }

    if (declineBtn) {
        declineBtn.addEventListener('click', declineCookies);
    }
});
