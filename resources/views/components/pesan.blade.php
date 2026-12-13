{{-- SUCCESS --}}
@if (session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: @json(session('success')),
                timer: 2500,
                showConfirmButton: false
            });
        }
    });
</script>
@endif

{{-- ERROR --}}
@if (Session::has('error'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: @json(Session::get('error'))
            });
        }
    });
</script>
@endif

{{-- VALIDATION ERROR --}}
@if ($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                html: @json(implode('<br>', $errors->all()))
            });
        }
    });
</script>
@endif

{{-- GLOBAL CLIENT-SIDE VALIDATION MENGGUNAKAN SWEETALERT2 (MENGGANTIKAN TOOLTIP BROWSER) --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('form').forEach(function (form) {
            form.setAttribute('novalidate', 'novalidate');

            form.addEventListener('submit', function (e) {
                if (!form.checkValidity()) {
                    e.preventDefault();
                    e.stopImmediatePropagation();

                    const pesan = [];
                    const elements = form.querySelectorAll('input, select, textarea');
                    let firstInvalid = null;

                    elements.forEach(function (el) {
                        if (!el.willValidate || el.checkValidity()) {
                            el.classList.remove('is-invalid');
                            return;
                        }

                        if (!firstInvalid) firstInvalid = el;
                        el.classList.add('is-invalid');

                        const clearInvalid = function () {
                            if (el.checkValidity()) {
                                el.classList.remove('is-invalid');
                            }
                        };
                        el.addEventListener('input', clearInvalid, { once: true });
                        el.addEventListener('change', clearInvalid, { once: true });

                        let label = '';
                        if (el.id) {
                            const lbl = form.querySelector('label[for="' + el.id + '"]');
                            if (lbl) label = lbl.textContent.replace('*', '').trim();
                        }
                        if (!label) {
                            label = el.getAttribute('placeholder') || el.getAttribute('aria-label') || el.name || 'Kolom';
                        }

                        if (el.validity.valueMissing) {
                            pesan.push(label + (el.tagName === 'SELECT' ? ' wajib dipilih.' : ' wajib diisi.'));
                        } else if (el.validity.typeMismatch) {
                            pesan.push('Format ' + label + ' tidak sesuai.');
                        } else if (el.validity.rangeUnderflow || el.validity.rangeOverflow) {
                            pesan.push(label + ' berada di luar batas yang diizinkan.');
                        } else {
                            pesan.push(label + ' belum valid.');
                        }
                    });

                    const unik = [...new Set(pesan)];

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Periksa Kembali Isian Anda',
                            html: unik.join('<br>'),
                            confirmButtonColor: '#64172D',
                            confirmButtonText: 'OK'
                        }).then(function () {
                            if (firstInvalid && typeof firstInvalid.focus === 'function') {
                                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                firstInvalid.focus();
                            }
                        });
                    } else {
                        alert(unik.join('\n'));
                        if (firstInvalid && typeof firstInvalid.focus === 'function') firstInvalid.focus();
                    }
                }
            }, true);
        });
    });
</script>
