AWIVEST release 2026-12 r3 (rebuilt 6 December 2026 from branch prototype-rebuild)
Tested on staging.awivest.com. NOT deployed to live. Follow the "AWIVEST go-live plan" Town document.

awivest-child-1.5.1.zip          -> extract in public_html/wp-content/themes/ (creates awivest-child/)
awivest-speed.php (1.1.0)        -> public_html/wp-content/mu-plugins/
awivest-legacy-pages.php (1.6.2) -> public_html/wp-content/mu-plugins/
                                    1.6.2 removes defer from wp-hooks/wp-i18n on /conferences/ and
                                    /wealth-summit-25/ only (fixes "wp is not defined"). Verified on staging
                                    6 Dec 2026: 0 page errors, desktop 1366 and mobile 390.
awivest-opt-images.zip           -> extract in public_html/wp-content/uploads/ (creates awivest-opt/, 6 WebP files;
                                    1.6.2 uses only footer_bg_6.webp, the speaker thumbnails stay unused)
awivest-opt-fa.zip               -> extract in public_html/wp-content/uploads/ (creates awivest-opt/fa/:
                                    fontawesome.min.css + 3 Font Awesome subset fonts, about 6 KB)
htaccess-performance.conf        -> paste above "# BEGIN WordPress" in public_html/.htaccess
Upload order: uploads (awivest-opt/) before mu-plugins.
Live Elementor setting elementor_experiment-e_font_icon_svg is already 'inactive': no change needed.
Never copy awivest-staging-guard.php to live.
Check the files against SHA256SUMS.txt before uploading.
Supersedes awivest-release-2026-12-r2.zip (which shipped legacy-pages 1.6.1).
