// alert otomatis hilang setelah 4 detik
setTimeout(function () {
    var a = document.querySelectorAll('.alert-auto');
    a.forEach(function (el) { el.style.display = 'none'; });
}, 4000);
