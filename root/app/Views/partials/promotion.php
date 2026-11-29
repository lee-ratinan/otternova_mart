<?php
/**
 * A business's promotion on its own shop pages (both layouts, never a preview): the line at the very top of the page,
 * in the business's colours, with a button that closes it for good in this browser, and the popup image (700x500,
 * smaller on a phone) a second after the page loads, once per browser, gone at a click or Esc. Filled by
 * scripts/promotion from _/promotion/{business} after the page loads, so it never holds the page up.
 */
?>
<style>
    .promotion-line .promotion-row {position: relative; padding: 6px 44px; text-align: center; font-size: 14px; line-height: 1.4;
        background: var(--accent-color, #ff7533); color: var(--contrast-color, #ffffff);}
    .promotion-line .promotion-row a {color: inherit; text-decoration: underline;}
    .promotion-line .promotion-row .promotion-close {position: absolute; top: 50%; right: 12px; transform: translateY(-50%); border: 0;
        background: transparent; color: inherit; font-size: 20px; line-height: 1; padding: 4px; cursor: pointer; opacity: .85;}
    .promotion-line .promotion-row .promotion-close:hover {opacity: 1;}
    .promotion-popup {position: fixed; inset: 0; z-index: 2000; display: flex; align-items: center; justify-content: center; padding: 16px;
        background: rgba(0, 0, 0, .6); cursor: pointer; opacity: 0; transition: opacity .2s ease;}
    .promotion-popup.is-shown {opacity: 1;}
    .promotion-popup img {display: block; width: min(700px, 100%); height: auto; aspect-ratio: 7 / 5; border-radius: 8px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, .35); background: #fff;}
    @media (prefers-reduced-motion: reduce) {.promotion-popup {transition: none;}}
</style>
<div id="promotion-line" class="promotion-line" aria-live="polite"></div>
