<footer class="azzahra-footer">
    <div class="footer-top-decoration"></div>

    <div class="container">
        <div class="row gy-5 footer-main">

            {{-- BRAND --}}
            <div class="col-lg-4 col-md-6">
                <a href="{{ route('home') }}" class="footer-brand">
                    <span class="footer-brand-name">AZZAHRA</span>
                </a>

                <p class="footer-description">
                    Salon dan spa bagi muslimah yang mengutamakan kehalalan produk dan kenyamanan dalam pelayanan yang merupakan privacy bagi wanita muslimah.
                </p>

                <div class="footer-brand-tagline">
                    <span></span>
                    Always Syar'i in Beauty 🌸
                    <span></span>
                </div>

                <div class="footer-socials">
                    <a href="https://www.instagram.com/azzahraspamuslimah/"
                       class="footer-social"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="Instagram Azzahra" title="Instagram @azzahraspamuslimah">
                        <i class="fab fa-instagram"></i>
                    </a>

                    <a href="{{ route('kontak') }}"
                       class="footer-social"
                       aria-label="Kontak Kami" title="Kontak Kami">
                        <i class="fas fa-headset"></i>
                    </a>

                    <a href="https://wa.me/6281246771771"
                       class="footer-social"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="WhatsApp" title="WhatsApp Admin">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>

            {{-- MENU --}}
            <div class="col-lg-2 col-md-6">
                <h5 class="footer-heading">Jelajahi</h5>
                <span class="footer-heading-line"></span>

                <ul class="footer-links">
                    <li>
                        <a href="{{ route('home') }}">
                            <i class="fas fa-angle-right"></i>
                            Beranda
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('perawatan-layanan.index') }}">
                            <i class="fas fa-angle-right"></i>
                            Layanan
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('sejarah') }}">
                            <i class="fas fa-angle-right"></i>
                            Tentang Kami
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('testimoni.index') }}">
                            <i class="fas fa-angle-right"></i>
                            Testimoni
                        </a>
                    </li>
                </ul>
            </div>

            {{-- JAM OPERASIONAL --}}
            <div class="col-lg-3 col-md-6">
                <h5 class="footer-heading">Jam Operasional</h5>
                <span class="footer-heading-line"></span>

                <ul class="footer-hours">
                    <li>
                        <div class="footer-hour-day">
                            <i class="far fa-clock"></i>
                            <span>Senin – Jumat</span>
                        </div>
                        <span class="footer-hour-time">09.00 – 20.00 WIB</span>
                    </li>

                    <li>
                        <div class="footer-hour-day">
                            <i class="far fa-clock"></i>
                            <span>Sabtu</span>
                        </div>
                        <span class="footer-hour-time">09.00 – 21.00 WIB</span>
                    </li>

                    <li>
                        <div class="footer-hour-day">
                            <i class="far fa-clock"></i>
                            <span>Minggu</span>
                        </div>
                        <span class="footer-hour-time">09.00 – 18.00 WIB</span>
                    </li>
                </ul>

                <div class="footer-open-note">
                    <span class="footer-status-dot"></span>
                    Siap menyambut Anda
                </div>
            </div>

            {{-- KONTAK --}}
            <div class="col-lg-3 col-md-6">
                <h5 class="footer-heading">Hubungi Kami</h5>
                <span class="footer-heading-line"></span>

                <ul class="footer-contact">
                    <li>
                        <span class="footer-contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </span>
                        <div>
                            <small>Lokasi Kami</small>
                            <p>Jl. Nyai Ahmad Dahlan No.63, Ngupasan, Kec. Gondomanan, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55122, Indonesia</p>
                        </div>
                    </li>

                    <li>
                        <span class="footer-contact-icon">
                            <i class="fas fa-phone-alt"></i>
                        </span>
                        <div>
                            <small>Telepon / WhatsApp</small>
                            <a href="https://wa.me/6281246771771"
                               target="_blank"
                               rel="noopener noreferrer">
                                (+62) 812-4677-1771
                            </a>
                        </div>
                    </li>

                    <li>
                        <span class="footer-contact-icon">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <div>
                            <small>Email</small>
                            <a href="mailto:azzahrasalonspa@gmail.com">
                                azzahrasalonspa@gmail.com
                            </a>
                        </div>
                    </li>
                </ul>
            </div>

        </div>

        {{-- FOOTER BOTTOM --}}
        <div class="footer-bottom" style="padding-bottom: 24px;">
            <div class="footer-bottom-inner" style="padding-right: 96px;">
                <p>
                    &copy; {{ date('Y') }}
                    <strong>Azzahra Salon & Spa Muslimah.</strong>
                    All Rights Reserved.
                </p>

                <p class="footer-bottom-note">
                    <i class="fas fa-spa"></i>
                    Kecantikan dalam kenyamanan dan privasi
                </p>
            </div>
        </div>
    </div>
</footer>

{{-- FLOATING WHATSAPP --}}
<a href="https://wa.me/6281246771771"
   class="azzahra-whatsapp"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Hubungi Azzahra melalui WhatsApp"
   title="Hubungi Kami via WhatsApp">
    <i class="fab fa-whatsapp"></i>
    <span class="whatsapp-tooltip">Konsultasi & Reservasi</span>
</a>

{{-- BACK TO TOP --}}
<button id="topBtn"
        class="azzahra-top-btn"
        type="button"
        aria-label="Kembali ke atas"
        title="Kembali ke atas">
    <i class="fas fa-arrow-up"></i>
</button>