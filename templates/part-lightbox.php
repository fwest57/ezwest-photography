<?php
/** Shared portfolio lightbox. @package EZWest_Photography */
defined( 'ABSPATH' ) || exit;
?>
<div class="ez-lightbox" data-ez-lightbox hidden role="dialog" aria-modal="true" aria-labelledby="ez-lightbox-title">
	<div class="ez-lightbox__backdrop" data-ez-lightbox-close></div>
	<div class="ez-lightbox__panel">
		<button class="ez-lightbox__close" type="button" data-ez-lightbox-close aria-label="<?php esc_attr_e( 'Close image viewer', 'ezwest-photography' ); ?>">×</button>
		<button class="ez-lightbox__nav ez-lightbox__nav--prev" type="button" data-ez-lightbox-prev aria-label="<?php esc_attr_e( 'Previous image', 'ezwest-photography' ); ?>">‹</button>
		<figure><img src="" alt="" data-ez-lightbox-image><figcaption><strong id="ez-lightbox-title" data-ez-lightbox-title></strong><span data-ez-lightbox-caption></span></figcaption></figure>
		<button class="ez-lightbox__nav ez-lightbox__nav--next" type="button" data-ez-lightbox-next aria-label="<?php esc_attr_e( 'Next image', 'ezwest-photography' ); ?>">›</button>
	</div>
</div>
