<?php
/**
 * Fills partials/promotion from _/promotion/{business}: the line (its text as text, its link when https) with a close
 * button, and the popup image a second after the page loads. Both are remembered in this browser's localStorage, the
 * line once closed and the image once shown, by the promotion's public_id with the line's text or the image's file,
 * so a changed line or a new image shows again; without localStorage they show again on the next page. Both go by
 * themselves at ends_at, for a page left open.
 *
 * @var string $url _/promotion/{business}
 */
$config = [
    'url'    => $url,
    'labels' => ['close' => lang('Promotion.close'), 'image' => lang('Promotion.image')],
    'delay'  => 1000,
];
?>
(function (cfg) {
  'use strict';
  var box = document.getElementById('promotion-line');
  if (!box || !window.fetch) { return; }
  var KEY = 'otternova.seenPromotions';

  function seen() {
    try {
      var list = JSON.parse(window.localStorage.getItem(KEY) || '[]');
      return Array.isArray(list) ? list : [];
    } catch (e) { return []; }
  }

  function remember(id) {
    try {
      var list = seen().filter(function (x) { return x !== id; });
      list.push(id);
      window.localStorage.setItem(KEY, JSON.stringify(list.slice(-50)));
    } catch (e) { /* not remembered: it shows again on the next page */ }
  }

  function line(item, key) {
    var row = document.createElement('div');
    row.className = 'promotion-row';
    row.setAttribute('role', 'status');
    if (/^https:\/\//i.test(item.link_url || '')) {
      var link = document.createElement('a');
      link.href = item.link_url;
      link.rel = 'noopener';
      link.textContent = item.line;
      row.appendChild(link);
    } else {
      row.appendChild(document.createTextNode(item.line));
    }
    var close = document.createElement('button');
    close.type = 'button';
    close.className = 'promotion-close';
    close.setAttribute('aria-label', cfg.labels.close);
    close.innerHTML = '&times;';
    close.addEventListener('click', function () {
      remember(key);
      row.remove();
    });
    row.appendChild(close);
    return row;
  }

  function popup(item, key) {
    var layer = document.createElement('div');
    layer.className = 'promotion-popup';
    layer.setAttribute('role', 'dialog');
    layer.setAttribute('aria-modal', 'true');
    layer.setAttribute('aria-label', cfg.labels.image);
    layer.tabIndex = -1;
    var image = document.createElement('img');
    image.src = item.image_url;
    image.alt = cfg.labels.image;
    image.width = 700;
    image.height = 500;
    layer.appendChild(image);

    function close() {
      document.removeEventListener('keydown', onKey);
      layer.remove();
    }
    function onKey(event) { if (event.key === 'Escape') { close(); } }
    layer.addEventListener('click', close);
    // shown only once the image has loaded, and remembered only then
    image.addEventListener('load', function () {
      document.body.appendChild(layer);
      document.addEventListener('keydown', onKey);
      remember(key);
      layer.focus();
      window.requestAnimationFrame(function () { layer.classList.add('is-shown'); });
    });
    return close;
  }

  fetch(cfg.url, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
    .then(function (response) { return response.ok ? response.json() : null; })
    .then(function (json) {
      var item = json && json.promotion;
      if (!item || !item.public_id) { return; }
      var gone = seen();
      var ends = Date.parse(String(item.ends_at || '').replace(' ', 'T') + 'Z');
      var left = isNaN(ends) ? null : ends - Date.now();
      if (left !== null && left <= 0) { return; }
      var row = null;
      var closePopup = null;
      var timer = null;

      var lineKey = item.public_id + '|line|' + item.line;
      if (item.line && gone.indexOf(lineKey) === -1) {
        row = line(item, lineKey);
        box.appendChild(row);
      }
      var imageKey = item.public_id + '|image|' + String(item.image_url || '').split('/').pop();
      if (item.image_url && gone.indexOf(imageKey) === -1) {
        timer = window.setTimeout(function () { closePopup = popup(item, imageKey); }, cfg.delay);
      }
      // gone by itself when it ends, for a page left open (setTimeout holds at most about 24 days)
      if (left !== null && left < 2147483647) {
        window.setTimeout(function () {
          if (row) { row.remove(); }
          if (timer) { window.clearTimeout(timer); }
          if (closePopup) { closePopup(); }
        }, left);
      }
    })
    .catch(function () { /* no promotion this time */ });
})(<?= json_encode($config, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>);
