<?php
/**
 * OtterNova's announcements to the marketplace's customers: a small line each at the very top of the mart's own pages
 * (home, search, legal; never a business's shop pages), with "Read more" at the end when it has a link, and a button
 * that closes it for good in this browser (localStorage). Filled by scripts/announcement_line from _/announcements
 * after the page loads, so it never holds the page up.
 */
?>
<div id="announcement-line" class="announcement-line" aria-live="polite"></div>
