/* YMLK Maintenance – settings screen */
jQuery(function ($) {
	$('.ymlkm-color').wpColorPicker();
	$('[data-pick]').on('click', function (e) {
		e.preventDefault();
		var key = $(this).data('pick');
		var frame = wp.media({ title: 'Choose image', library: { type: 'image' }, button: { text: 'Use this image' }, multiple: false });
		frame.on('select', function () {
			var a = frame.state().get('selection').first().toJSON();
			$('[data-media="' + key + '"]').val(a.url);
			$('.ymlkm-thumb[data-for="' + key + '"]').css('background-image', 'url(' + a.url + ')');
		});
		frame.open();
	});
	$('[data-copy]').on('click', function () {
		var i = $(this).prev('input')[0]; i.select();
		(navigator.clipboard ? navigator.clipboard.writeText(i.value) : Promise.resolve(document.execCommand('copy'))).then(function () {});
		var b = $(this); b.text('Copied!'); setTimeout(function () { b.text('Copy'); }, 1600);
	});
	$('.ymlkm-switch input').on('change', function () { $(this).closest('.ymlkm-status').toggleClass('is-on', this.checked); });
});
