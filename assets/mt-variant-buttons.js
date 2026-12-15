// Varianten-Knöpfe Woo: Knopf setzt die (versteckte) Woo-Liste, Woo rechnet Preis/Lager/Bild wie immer
(function ($) {
  'use strict';
  $('form.variations_form').each(function () {
    var $form = $(this);
    var data = $form.data('product_variations') || [];
    var box = document.querySelector('[data-mt-buybox]');
    var base = box ? [box.getAttribute('data-price'), box.getAttribute('data-money')] : null;

    // Lieferbarkeit je Knopf: gibt es mit den anderen gewählten Werten eine Variante, ist sie auf Lager?
    var paint = function () {
      var chosen = {};
      $form.find('.variations select').each(function () { chosen[this.name] = this.value; });
      $form.find('[data-mt-options]').each(function () {
        var name = this.getAttribute('data-mt-options');
        $(this).find('.mt-option__value').each(function () {
          var v = this.getAttribute('data-value');
          var exists = false, stock = false;
          if (data.length) {
            data.forEach(function (va) {
              var ok = Object.keys(chosen).every(function (n) {
                var want = n === name ? v : chosen[n];
                var have = va.attributes[n];
                return !want || have === '' || have === want;
              });
              if (ok) { exists = true; if (va.is_in_stock && va.is_purchasable !== false) { stock = true; } }
            });
          } else { exists = stock = true; } // zu viele Varianten > Woo laedt per Ajax, dann nicht raten
          var on = chosen[name] === v;
          this.classList.toggle('is-on', on);
          this.setAttribute('aria-pressed', on ? 'true' : 'false');
          this.classList.toggle('is-none', !exists);
          this.classList.toggle('is-off', exists && !stock);
          this.querySelector('.mt-option__off').hidden = exists && stock;
        });
      });
    };

    $form.on('click', '.mt-option__value', function () {
      var list = $(this).closest('[data-mt-options]');
      var sel = $form.find('select[name="' + list.attr('data-mt-options') + '"]');
      var v = this.getAttribute('data-value');
      sel.val(sel.val() === v ? '' : v).trigger('change');
    });
    $form.on('woocommerce_update_variation_values reset_data', paint);
    $form.on('change', '.variations select', paint);

    // Preis im Kaufkasten folgt der Variante
    if (box) {
      $form.on('found_variation', function (e, v) {
        if (typeof v.display_price === 'number') {
          box.setAttribute('data-price', String(Math.round(v.display_price * 100)));
          var each = box.querySelector('[data-mt-each]');
          var m = (base[1].match(/[0-9][0-9.,\s ]*[0-9]/) || [''])[0];
          var dec = /,[0-9]{2}$/.test(m) ? ',' : '.';
          var p = v.display_price.toFixed(2).split('.');
          var txt = m ? base[1].replace(m, p[0].replace(/\B(?=(\d{3})+(?!\d))/g, dec === ',' ? '.' : ',') + dec + p[1]) : base[1];
          box.setAttribute('data-money', txt);
          if (each) { each.textContent = txt; }
          box.dispatchEvent(new Event('mt:refresh'));
        }
      });
      $form.on('reset_data', function () {
        box.setAttribute('data-price', base[0]);
        box.setAttribute('data-money', base[1]);
        var each = box.querySelector('[data-mt-each]');
        if (each) { each.textContent = base[1]; }
        box.dispatchEvent(new Event('mt:refresh'));
      });
    }
    paint();
  });
})(jQuery);
