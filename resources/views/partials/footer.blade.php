<section class="contact-section" id="hubungi">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-title section-title-center">HUBUNGI KAMI</h2>
            <p class="section-subtitle mb-4">Kami siap membantu kebutuhan informasi kesehatan Anda.</p>

            <div class="d-flex justify-content-center flex-wrap gap-3 mb-3">
                <a class="social-btn" href="{{ config('clinic.instagram') }}" target="_blank" rel="noopener noreferrer"
                    aria-label="Instagram Klinik Cahaya Kemang" title="Instagram">
                    <i class="bi bi-instagram"></i>
                </a>

                @if (config('clinic.tiktok'))
                    <a class="social-btn" href="{{ config('clinic.tiktok') }}" target="_blank" rel="noopener noreferrer"
                        aria-label="TikTok Klinik Cahaya Kemang" title="TikTok">
                        <i class="bi bi-tiktok"></i>
                    </a>
                @else
                    <span class="social-btn social-btn-disabled" aria-label="TikTok Klinik Cahaya Kemang - Segera Hadir"
                        title="Segera Hadir">
                        <i class="bi bi-tiktok"></i>
                    </span>
                @endif

                @if (config('clinic.facebook'))
                    <a class="social-btn" href="{{ config('clinic.facebook') }}" target="_blank" rel="noopener noreferrer"
                        aria-label="Facebook Klinik Cahaya Kemang" title="Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>
                @else
                    <span class="social-btn social-btn-disabled" aria-label="Facebook Klinik Cahaya Kemang - Segera Hadir"
                        title="Segera Hadir">
                        <i class="bi bi-facebook"></i>
                    </span>
                @endif

                <a class="social-btn" style="background-color: #25d366;" href="{{ config('clinic.whatsapp_link') }}"
                    target="_blank" rel="noopener noreferrer" aria-label="WhatsApp Klinik Cahaya Kemang" title="WhatsApp">
                    <i class="bi bi-whatsapp"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="contact-card">
                    <div class="d-flex align-items-start gap-3">
                        <div class="contact-icon">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div>
                            <p class="contact-label mb-1">Alamat</p>
                            <p class="mb-0 small">{{ config('clinic.address') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="contact-card">
                    <div class="d-flex align-items-start gap-3">
                        <div class="contact-icon">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <div>
                            <p class="contact-label mb-1">Telepon</p>
                            <p class="mb-0">
                                <a href="tel:{{ config('clinic.phone_tel') }}">{{ config('clinic.phone_display') }}</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="contact-card">
                    <div class="d-flex align-items-start gap-3">
                        <div class="contact-icon">
                            <i class="bi bi-whatsapp"></i>
                        </div>
                        <div>
                            <p class="contact-label mb-1">WhatsApp</p>
                            <p class="mb-0">
                                <a href="{{ config('clinic.whatsapp_link') }}" target="_blank"
                                    rel="noopener noreferrer">{{ config('clinic.whatsapp_display') }}</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="contact-card">
                    <div class="d-flex align-items-start gap-3">
                        <div class="contact-icon">
                            <i class="bi bi-clock-fill"></i>
                        </div>
                        <div>
                            <p class="contact-label mb-1">Jam Pelayanan</p>
                            <p class="mb-0">Senin - Sabtu<br>08.00 - 21.00</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <img src="@img('images/logo/logo-kck.png')" alt="Logo Klinik Cahaya Kemang"
                        style="height: 42px; width: auto;">
                </div>
                <p class="footer-tagline">"{{ config('clinic.tagline') }}"</p>
                <p class="small mb-0">
                    Klinik Cahaya Kemang merupakan fasilitas pelayanan kesehatan tingkat pertama (FKTP)
                    yang melayani masyarakat umum dan peserta BPJS Kesehatan.
                </p>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6>Alamat</h6>
                <p class="small mb-2">
                    <i class="bi bi-geo-alt-fill me-2"></i>{{ config('clinic.address') }}
                </p>
                <p class="small mb-0">
                    <i class="bi bi-clock-fill me-2"></i>Senin - Sabtu<br>
                    <span class="ms-4">08.00 - 21.00</span>
                </p>
            </div>

            <div class="col-lg-2 col-md-6">
                <h6>Kontak</h6>
                <p class="small mb-2">
                    <a href="tel:{{ config('clinic.phone_tel') }}">
                        <i class="bi bi-telephone-fill me-2"></i>{{ config('clinic.phone_display') }}
                    </a>
                </p>
                <p class="small mb-0">
                    <a href="{{ config('clinic.whatsapp_link') }}" target="_blank" rel="noopener noreferrer">
                        <i class="bi bi-whatsapp me-2"></i>{{ config('clinic.whatsapp_display') }}
                    </a>
                </p>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6>Media Sosial</h6>
                <div class="d-flex flex-wrap gap-2">
                    <a class="social-btn social-btn-light" href="{{ config('clinic.instagram') }}" target="_blank"
                        rel="noopener noreferrer" aria-label="Instagram Klinik Cahaya Kemang" title="Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>

                    @if (config('clinic.tiktok'))
                        <a class="social-btn social-btn-light" href="{{ config('clinic.tiktok') }}" target="_blank"
                            rel="noopener noreferrer" aria-label="TikTok Klinik Cahaya Kemang" title="TikTok">
                            <i class="bi bi-tiktok"></i>
                        </a>
                    @else
                        <span class="social-btn social-btn-light social-btn-disabled"
                            aria-label="TikTok Klinik Cahaya Kemang - Segera Hadir" title="Segera Hadir">
                            <i class="bi bi-tiktok"></i>
                        </span>
                    @endif

                    @if (config('clinic.facebook'))
                        <a class="social-btn social-btn-light" href="{{ config('clinic.facebook') }}" target="_blank"
                            rel="noopener noreferrer" aria-label="Facebook Klinik Cahaya Kemang" title="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                    @else
                        <span class="social-btn social-btn-light social-btn-disabled"
                            aria-label="Facebook Klinik Cahaya Kemang - Segera Hadir" title="Segera Hadir">
                            <i class="bi bi-facebook"></i>
                        </span>
                    @endif

                    <a class="social-btn social-btn-light" href="{{ config('clinic.whatsapp_link') }}" target="_blank"
                        rel="noopener noreferrer" aria-label="WhatsApp Klinik Cahaya Kemang" title="WhatsApp">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            &copy; 2026 Klinik Cahaya Kemang. All Rights Reserved.
        </div>
    </div>
</footer>
