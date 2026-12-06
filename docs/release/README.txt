AWIVEST release 2026-12 (rebuilt 6 December 2026 from branch prototype-rebuild)
Tested on staging.awivest.com. NOT deployed to live. Follow the "AWIVEST go-live plan" Town document.

awivest-child-1.5.1.zip          -> extract in public_html/wp-content/themes/ (creates awivest-child/)
awivest-speed.php (1.1.0)        -> public_html/wp-content/mu-plugins/
awivest-legacy-pages.php (1.6.1) -> public_html/wp-content/mu-plugins/
awivest-opt-images.zip           -> extract in public_html/wp-content/uploads/ (creates awivest-opt/, 6 WebP files;
                                    1.6.1 uses only footer_bg_6.webp, the speaker thumbnails stay unused)
awivest-opt-fa.zip               -> extract in public_html/wp-content/uploads/ (creates awivest-opt/fa/:
                                    fontawesome.min.css + 3 Font Awesome subset fonts, about 6 KB)
htaccess-performance.conf        -> paste above "# BEGIN WordPress" in public_html/.htaccess
Live Elementor setting elementor_experiment-e_font_icon_svg is already 'inactive': no change needed.
Never copy awivest-staging-guard.php to live.
Check the files against SHA256SUMS.txt before uploading.
