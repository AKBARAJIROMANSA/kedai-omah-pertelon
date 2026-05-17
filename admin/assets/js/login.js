document.addEventListener('DOMContentLoaded', function () {
    var btn = document.getElementById('togglePassword');
    var pwd = document.getElementById('password');
    var ico = document.getElementById('togglePasswordIcon');
    var form = document.getElementById('loginForm');
    var loginBtn = document.getElementById('loginBtn');

    if (btn && pwd && ico) {
        btn.addEventListener('click', function () {
            var show = pwd.type === 'password';
            pwd.type = show ? 'text' : 'password';
            ico.classList.toggle('fa-eye', !show);
            ico.classList.toggle('fa-eye-slash', show);
        });
    }

    if (form && loginBtn) {
        form.addEventListener('submit', function () {
            loginBtn.classList.add('loading');
        });
    }

    var sizes = [4, 6, 8, 10, 14];
    var count = 12;
    for (var i = 0; i < count; i += 1) {
        var p = document.createElement('div');
        p.className = 'particle';
        var size = sizes[Math.floor(Math.random() * sizes.length)];
        p.style.cssText = [
            'width:' + size + 'px',
            'height:' + size + 'px',
            'left:' + (Math.random() * 100) + '%',
            'animation-duration:' + (12 + Math.random() * 18) + 's',
            'animation-delay:' + (Math.random() * 15) + 's'
        ].join(';');
        document.body.appendChild(p);
    }
});
