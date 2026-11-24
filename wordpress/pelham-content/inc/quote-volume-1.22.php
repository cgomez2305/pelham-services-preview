<?php
/**
 * Cubic feet helper in the LTL quote (1.22).
 *
 * The LTL quote asks for cubic feet, which many shippers do not know. This helper turns
 * pallet count and size (inches) into cubic feet and fills the field, so sales gets complete
 * requests without a follow-up. It shows density (lb per cubic foot) as information only:
 * no freight class or price is estimated. Inputs have no name, so they are not submitted.
 */
if(!defined('ABSPATH'))exit;

function pelham_quote_volume_helper(){
 ob_start();?>
<details class="quote-wide cuft-helper" data-cuft-helper>
 <summary><?php echo esc_html(pelham_t("Don't know the cubic feet? Calculate them from your pallet size."));?></summary>
 <div class="cuft-helper-body">
  <div class="cuft-helper-grid">
   <label class="cuft-field" data-ltl-only><span><?php echo esc_html(pelham_t('Number of pallets'));?></span><input type="text" inputmode="numeric" autocomplete="off" data-optional data-cuft="count" value="1"></label>
   <label class="cuft-field" data-ltl-only><span><?php echo esc_html(pelham_t('Length (in)'));?></span><input type="text" inputmode="decimal" autocomplete="off" data-optional data-cuft="length" value="48"></label>
   <label class="cuft-field" data-ltl-only><span><?php echo esc_html(pelham_t('Width (in)'));?></span><input type="text" inputmode="decimal" autocomplete="off" data-optional data-cuft="width" value="40"></label>
   <label class="cuft-field" data-ltl-only><span><?php echo esc_html(pelham_t('Height (in)'));?></span><input type="text" inputmode="decimal" autocomplete="off" data-optional data-cuft="height" placeholder="50"></label>
  </div>
  <p class="cuft-helper-hint"><?php echo esc_html(pelham_t('A standard pallet is 48 × 40 in. Measure the height from the floor to the top of the load, pallet included.'));?></p>
  <p class="cuft-helper-result" aria-live="polite" data-cuft-result
   data-empty="<?php echo esc_attr(pelham_t('Enter the number of pallets and the three measurements.'));?>"
   data-volume="<?php echo esc_attr(pelham_t('{cuft} cubic feet'));?>"
   data-density="<?php echo esc_attr(pelham_t('Density: {density} lb per cubic foot'));?>"><?php echo esc_html(pelham_t('Enter the number of pallets and the three measurements.'));?></p>
  <button type="button" class="cuft-apply" data-cuft-apply disabled><?php echo esc_html(pelham_t('Use this volume'));?></button>
 </div>
</details>
<?php return ob_get_clean();
}

function pelham_quote_volume_script(){
 return <<<'JS'
(function () {
	'use strict';

	var helper = document.querySelector('[data-cuft-helper]');
	var form = helper ? helper.closest('form') : null;
	if (!helper || !form) {
		return;
	}
	var cubic = form.querySelector('input[name="cubic_feet"]');
	var pieces = form.querySelector('input[name="pieces"]');
	var weight = form.querySelector('input[name="weight"]');
	var service = form.querySelector('[name="service"]');
	var result = helper.querySelector('[data-cuft-result]');
	var apply = helper.querySelector('[data-cuft-apply]');
	var lang = document.documentElement.lang || 'en-US';
	var current = 0;

	function number(key) {
		var field = helper.querySelector('[data-cuft="' + key + '"]');
		var value = parseFloat(String(field.value).replace(',', '.'));
		return isFinite(value) && value > 0 ? value : 0;
	}
	function format(value) {
		return value.toLocaleString(lang, { maximumFractionDigits: 1 });
	}

	function calculate() {
		var count = Math.round(number('count'));
		var volume = count * number('length') * number('width') * number('height') / 1728;
		current = volume > 0 ? Math.round(volume * 10) / 10 : 0;
		apply.disabled = !current;
		if (!current) {
			result.textContent = result.dataset.empty;
			return;
		}
		var text = result.dataset.volume.replace('{cuft}', format(current));
		var lb = weight ? parseFloat(weight.value) : 0;
		if (lb > 0) {
			text += ' · ' + result.dataset.density.replace('{density}', format(lb / current));
		}
		result.textContent = text;
	}

	function fill(field, value) {
		field.value = value;
		field.dispatchEvent(new Event('input', { bubbles: true }));
		field.dispatchEvent(new Event('change', { bubbles: true }));
	}

	// Follow the cubic feet field: shown only for LTL.
	function sync() {
		var label = cubic ? cubic.closest('label') : null;
		helper.hidden = !label || label.hidden;
	}

	helper.addEventListener('input', calculate);
	if (weight) {
		weight.addEventListener('input', calculate);
	}
	apply.addEventListener('click', function () {
		if (!current || !cubic) {
			return;
		}
		fill(cubic, String(current));
		var count = Math.round(number('count'));
		if (pieces && !pieces.value && count) {
			fill(pieces, String(count));
		}
		cubic.focus();
	});
	if (service) {
		service.addEventListener('change', sync);
	}
	window.addEventListener('pageshow', sync);
	sync();
	calculate();
})();
JS;
}
