AWIVEST release 2026-12 (built 2 December 2026 from branch prototype-rebuild; identical to main once the PR is merged)
Tested on staging.awivest.com. NOT deployed to live. Follow the "AWIVEST go-live plan" Town document.

awivest-child-1.5.1.zip          -> extract in public_html/wp-content/themes/ (creates awivest-child/)
awivest-speed.php (1.1.0)        -> public_html/wp-content/mu-plugins/
awivest-legacy-pages.php (1.4.0) -> public_html/wp-content/mu-plugins/
awivest-opt-images.zip           -> extract in public_html/wp-content/uploads/ (creates awivest-opt/, 6 WebP files)
htaccess-performance.conf        -> paste above "# BEGIN WordPress" in public_html/.htaccess
Never copy awivest-staging-guard.php to live.
Check the files against SHA256SUMS.txt before uploading.
