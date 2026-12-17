<?php
/**
 * A business's promotion on its own shop pages (both layouts, never a preview): the line at the very top of the page,
 * in the business's colours, with a button that closes it for good in this browser, and the popup image (700x500,
 * smaller on a phone) a second after the page loads, once per browser, gone at a click or Esc. Filled by
 * scripts/promotion from _/promotion/{business} after the page loads, so it never holds the page up.
 */
?>
<div id="promotion-line" class="promotion-line" aria-live="polite"></div>
