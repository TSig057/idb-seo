/* IDB SEO — Admin JavaScript (Vanilla JS) */

document.addEventListener( 'DOMContentLoaded', function() {
	// ตัวอย่างนับจำนวนตัวอักษรของ Meta Description ใน Meta Box
	var descFields = document.querySelectorAll( '#idb_seo_meta_box textarea[name="idb_seo_description"]' );

	descFields.forEach( function( textarea ) {
		var counter = document.createElement( 'div' );
		counter.className = 'idb-seo-counter';
		counter.style.fontSize = '12px';
		counter.style.color = '#777';
		counter.style.marginTop = '4px';
		counter.style.textAlign = 'right';

		textarea.parentNode.insertBefore( counter, textarea.nextSibling );

		function updateCounter() {
			var length = textarea.value.length;
			counter.textContent = length + ' ตัวอักษร (แนะนำไม่เกิน 160 ตัวอักษร)';
			if ( length > 160 ) {
				counter.style.color = '#d63636';
				counter.style.fontWeight = '600';
			} else {
				counter.style.color = '#777';
				counter.style.fontWeight = '400';
			}
		}

		textarea.addEventListener( 'input', updateCounter );
		updateCounter();
	} );
} );
