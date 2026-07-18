<?php
/**
 * Template Name: EZWest Booking
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;
get_header();
$status   = isset( $_GET['booking_request'] ) ? sanitize_key( wp_unslash( $_GET['booking_request'] ) ) : '';
$packages = ezwest_get_booking_packages();
?>
<main id="primary" class="site-main ez-booking-page">
	<?php while ( have_posts() ) : the_post(); ?>
	<section class="ez-booking-hero">
		<div class="ez-container ez-booking-hero__grid">
			<div><p class="ez-eyebrow"><?php esc_html_e( 'Reserve a Session', 'ezwest-photography' ); ?></p><h1><?php esc_html_e( 'Let’s plan photographs that feel like you.', 'ezwest-photography' ); ?></h1></div>
			<p><?php esc_html_e( 'Choose a starting package, share your preferred date, and tell me what matters most. Your appointment is confirmed only after availability and payment terms are reviewed personally.', 'ezwest-photography' ); ?></p>
		</div>
	</section>

	<section class="ez-section ez-booking-packages" aria-labelledby="booking-packages-title">
		<div class="ez-container">
			<div class="ez-section-heading"><p class="ez-eyebrow"><?php esc_html_e( 'Choose Your Starting Point', 'ezwest-photography' ); ?></p><h2 id="booking-packages-title"><?php esc_html_e( 'Photography packages', 'ezwest-photography' ); ?></h2><p><?php esc_html_e( 'Every project is finalized with a personal proposal. These options make it easier to begin the conversation.', 'ezwest-photography' ); ?></p></div>
			<div class="ez-package-grid">
				<?php foreach ( $packages as $key => $package ) : ?>
				<article class="ez-package-card" data-package-card="<?php echo esc_attr( $key ); ?>">
					<p class="ez-package-card__price"><?php echo esc_html( $package['price'] ); ?></p><h3><?php echo esc_html( $package['name'] ); ?></h3><p><?php echo esc_html( $package['description'] ); ?></p>
					<ul><?php foreach ( $package['features'] as $feature ) : ?><li><?php echo esc_html( $feature ); ?></li><?php endforeach; ?></ul>
					<button class="ez-button ez-button--secondary" type="button" data-package-select="<?php echo esc_attr( $key ); ?>"><?php esc_html_e( 'Select Package', 'ezwest-photography' ); ?></button>
				</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section id="booking-form" class="ez-section ez-booking-main">
		<div class="ez-container ez-booking-layout">
			<div class="ez-booking-form-card">
				<p class="ez-eyebrow"><?php esc_html_e( 'Session Request', 'ezwest-photography' ); ?></p>
				<h2><?php esc_html_e( 'Tell me what you’re planning', 'ezwest-photography' ); ?></h2>
				<?php if ( 'success' === $status || 'saved' === $status ) : ?><div class="ez-form-notice ez-form-notice--success" role="status"><?php esc_html_e( 'Your request was received. I’ll contact you after reviewing availability.', 'ezwest-photography' ); ?></div>
				<?php elseif ( 'rate_limited' === $status ) : ?><div class="ez-form-notice ez-form-notice--error" role="alert"><?php esc_html_e( 'Please wait a minute before submitting another request.', 'ezwest-photography' ); ?></div>
				<?php elseif ( $status ) : ?><div class="ez-form-notice ez-form-notice--error" role="alert"><?php esc_html_e( 'Please review the required fields and submit the request again.', 'ezwest-photography' ); ?></div><?php endif; ?>

				<form class="ez-booking-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="ezwest_submit_booking"><?php wp_nonce_field( 'ezwest_submit_booking', 'ezwest_booking_nonce' ); ?>
					<div class="ez-honeypot" aria-hidden="true"><label>Company site<input type="text" name="company_site" tabindex="-1" autocomplete="off"></label></div>
					<fieldset class="ez-form-fieldset"><legend><?php esc_html_e( 'Contact information', 'ezwest-photography' ); ?></legend><div class="ez-form-grid">
						<p><label for="client_name"><?php esc_html_e( 'Name *', 'ezwest-photography' ); ?></label><input id="client_name" name="client_name" type="text" required autocomplete="name"></p>
						<p><label for="client_email"><?php esc_html_e( 'Email *', 'ezwest-photography' ); ?></label><input id="client_email" name="client_email" type="email" required autocomplete="email"></p>
						<p><label for="client_phone"><?php esc_html_e( 'Phone', 'ezwest-photography' ); ?></label><input id="client_phone" name="client_phone" type="tel" autocomplete="tel"></p>
						<p><label for="contact_method"><?php esc_html_e( 'Preferred contact *', 'ezwest-photography' ); ?></label><select id="contact_method" name="contact_method" required><option value="email"><?php esc_html_e( 'Email', 'ezwest-photography' ); ?></option><option value="phone"><?php esc_html_e( 'Phone call', 'ezwest-photography' ); ?></option><option value="text"><?php esc_html_e( 'Text message', 'ezwest-photography' ); ?></option></select></p>
					</div></fieldset>
					<fieldset class="ez-form-fieldset"><legend><?php esc_html_e( 'Session preferences', 'ezwest-photography' ); ?></legend><div class="ez-form-grid">
						<p><label for="package"><?php esc_html_e( 'Package *', 'ezwest-photography' ); ?></label><select id="package" name="package" required><option value=""><?php esc_html_e( 'Choose a package', 'ezwest-photography' ); ?></option><?php foreach ( $packages as $key => $package ) : ?><option value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $package['name'] ); ?></option><?php endforeach; ?></select></p>
						<p><label for="session_type"><?php esc_html_e( 'Session type *', 'ezwest-photography' ); ?></label><select id="session_type" name="session_type" required><option value=""><?php esc_html_e( 'Choose a session', 'ezwest-photography' ); ?></option><?php foreach ( array( 'Graduation','Portrait','Couples / Engagement','Family','Event','Commercial / Branding','Other' ) as $type ) : ?><option><?php echo esc_html( $type ); ?></option><?php endforeach; ?></select></p>
						<p><label for="preferred_date"><?php esc_html_e( 'Preferred date *', 'ezwest-photography' ); ?></label><input id="preferred_date" name="preferred_date" type="date" required min="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>"></p>
						<p><label for="alternate_date"><?php esc_html_e( 'Alternate date', 'ezwest-photography' ); ?></label><input id="alternate_date" name="alternate_date" type="date" min="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>"></p>
						<p><label for="time_window"><?php esc_html_e( 'Preferred time *', 'ezwest-photography' ); ?></label><select id="time_window" name="time_window" required><option value="flexible"><?php esc_html_e( 'Flexible', 'ezwest-photography' ); ?></option><option value="morning"><?php esc_html_e( 'Morning', 'ezwest-photography' ); ?></option><option value="afternoon"><?php esc_html_e( 'Afternoon', 'ezwest-photography' ); ?></option><option value="evening"><?php esc_html_e( 'Evening / golden hour', 'ezwest-photography' ); ?></option></select></p>
						<p><label for="session_location"><?php esc_html_e( 'Location or area', 'ezwest-photography' ); ?></label><input id="session_location" name="session_location" type="text"></p>
						<p><label for="party_size"><?php esc_html_e( 'Number of people', 'ezwest-photography' ); ?></label><input id="party_size" name="party_size" type="number" min="1" max="500"></p>
						<p><label for="budget_range"><?php esc_html_e( 'Budget range', 'ezwest-photography' ); ?></label><select id="budget_range" name="budget_range"><option value=""><?php esc_html_e( 'Prefer not to say', 'ezwest-photography' ); ?></option><option><?php esc_html_e( 'Under $300', 'ezwest-photography' ); ?></option><option><?php esc_html_e( '$300–$500', 'ezwest-photography' ); ?></option><option><?php esc_html_e( '$500–$1,000', 'ezwest-photography' ); ?></option><option><?php esc_html_e( '$1,000+', 'ezwest-photography' ); ?></option></select></p>
					</div></fieldset>
					<p><label for="referral_source"><?php esc_html_e( 'How did you hear about EZWest?', 'ezwest-photography' ); ?></label><input id="referral_source" name="referral_source" type="text"></p>
					<p><label for="session_details"><?php esc_html_e( 'What should I know? *', 'ezwest-photography' ); ?></label><textarea id="session_details" name="session_details" rows="7" required placeholder="<?php esc_attr_e( 'Share the occasion, desired look, timing, location ideas, and anything important to you.', 'ezwest-photography' ); ?>"></textarea></p>
					<p class="ez-form-consent"><label><input type="checkbox" name="booking_consent" value="1" required><span><?php esc_html_e( 'I understand this is a request, not a confirmed appointment.', 'ezwest-photography' ); ?></span></label></p>
					<button class="ez-button ez-button--primary" type="submit"><?php esc_html_e( 'Request This Session', 'ezwest-photography' ); ?></button>
				</form>
			</div>

			<aside class="ez-booking-sidebar"><div class="ez-booking-panel"><p class="ez-eyebrow"><?php esc_html_e( 'What Happens Next', 'ezwest-photography' ); ?></p><ol class="ez-process-list"><li><strong><?php esc_html_e( 'Availability review', 'ezwest-photography' ); ?></strong><span><?php esc_html_e( 'I check the date, location, travel, and session requirements.', 'ezwest-photography' ); ?></span></li><li><strong><?php esc_html_e( 'Personal follow-up', 'ezwest-photography' ); ?></strong><span><?php esc_html_e( 'You receive pricing, timing, and recommendations.', 'ezwest-photography' ); ?></span></li><li><strong><?php esc_html_e( 'Confirmation', 'ezwest-photography' ); ?></strong><span><?php esc_html_e( 'Your date is reserved after the agreement and required payment are completed.', 'ezwest-photography' ); ?></span></li></ol></div><div class="ez-booking-panel"><h2><?php esc_html_e( 'Need a general answer first?', 'ezwest-photography' ); ?></h2><p><?php esc_html_e( 'Use the contact page for questions not tied to a date.', 'ezwest-photography' ); ?></p><a href="<?php echo esc_url( ezwest_get_page_url( array( 'contact', 'contacts' ), '/contact/' ) ); ?>"><?php esc_html_e( 'Contact EZWest Photography', 'ezwest-photography' ); ?></a></div></aside>
		</div>
	</section>
	<?php if ( shortcode_exists( 'booked-calendar' ) ) : ?><section class="ez-section ez-booking-calendar"><div class="ez-container"><p class="ez-eyebrow"><?php esc_html_e( 'Calendar', 'ezwest-photography' ); ?></p><h2><?php esc_html_e( 'Check available appointment times', 'ezwest-photography' ); ?></h2><div class="ez-booking-calendar__embed"><?php echo do_shortcode( '[booked-calendar]' ); ?></div></div></section><?php endif; ?>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
