AWIVEST release 2026-12 r4 (built 6 December 2026 from branch prototype-rebuild)
Tested on staging.awivest.com (child 1.6.0 + legacy-pages 1.7.0 deployed 6 Dec 2026). NOT deployed to live.
Follow the "AWIVEST 1.6.0 go-live checklist" Town document.

awivest-child-1.6.0.zip          -> extract in public_html/wp-content/themes/ (creates awivest-child/)
                                    1.6.0 adds page-conferences.php, page-wealth-summit-25.php, assets/css/events.css
awivest-speed.php (1.1.0)        -> public_html/wp-content/mu-plugins/
awivest-legacy-pages.php (1.7.0) -> public_html/wp-content/mu-plugins/
                                    1.7.0 switches no pages to Konsal by default; /conferences/ and
                                    /wealth-summit-25/ use the child templates. Roll back with
                                    define( 'AWIVEST_LEGACY_PAGE_SLUGS', 'conferences,wealth-summit-25' );
awivest-opt-images.zip           -> extract in public_html/wp-content/uploads/ (creates awivest-opt/, 6 WebP files)
awivest-opt-fa.zip               -> extract in public_html/wp-content/uploads/ (creates awivest-opt/fa/)
htaccess-performance.conf        -> paste above "# BEGIN WordPress" in public_html/.htaccess
Upload order: uploads (awivest-opt/) and mu-plugins before activating AWIVEST Child.
Never copy awivest-staging-guard.php to live. Never leave zips or .bak files in public_html.
Check the files against SHA256SUMS.txt before uploading.
Supersedes awivest-release-2026-12-r3.zip (child 1.5.1, legacy-pages 1.6.2).
