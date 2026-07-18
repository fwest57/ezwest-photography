<?php
/**
 * Template Name: Contact & Booking
 * Template Post Type: page
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$status = isset( $_GET['inquiry'] ) ? sanitize_key( wp_unslash( $_GET['inquiry'] ) ) : '';
	?>

	<main id="primary" class="site-main ez-contact-page">
		<section class="ez-contact-hero">
			<div class="ez-container ez-contact-hero__grid">
				<div>
					<p class="ez-eyebrow"><?php esc_html_e( 'Contact & Booking', 'ezwest-photography' ); ?></p>
					<h1><?php esc_html_e( 'Tell me what you are planning.', 'ezwest-photography' ); ?></h1>
				</div>

				<div class="ez-contact-hero__copy">
					<p><?php esc_html_e( 'Share the details that matter most. You will receive a personal response with availability, next steps, and the best-fit photography options.', 'ezwest-photography' ); ?></p>
				</div>
			</div>
		</section>

		<section class="ez-section ez-section--light">
			<div class="ez-container ez-contact-layout">
				<div class="ez-contact-form-wrap">
					<?php if ( 'success' === $status ) : ?>
						<div class="ez-form-notice ez-form-notice--success" role="status">
							<?php esc_html_e( 'Thank you. Your inquiry was sent successfully. Expect a personal reply soon.', 'ezwest-photography' ); ?>
						</div>
					<?php elseif ( 'missing' === $status ) : ?>
						<div class="ez-form-notice ez-form-notice--error" role="alert">
							<?php esc_html_e( 'Please complete all required fields and try again.', 'ezwest-photography' ); ?>
						</div>
					<?php elseif ( 'failed' === $status ) : ?>
						<div class="ez-form-notice ez-form-notice--error" role="alert">
							<?php esc_html_e( 'Your message could not be sent. Please try again or contact the studio directly.', 'ezwest-photography' ); ?>
						</div>
					<?php elseif ( 'invalid' === $status ) : ?>
						<div class="ez-form-notice ez-form-notice--error" role="alert">
							<?php esc_html_e( 'The form session expired. Please refresh the page and submit again.', 'ezwest-photography' ); ?>
						</div>
					<?php endif; ?>

					<form class="ez-inquiry-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
						<input type="hidden" name="action" value="ezwest_submit_inquiry">
						<?php wp_nonce_field( 'ezwest_submit_inquiry', 'ezwest_inquiry_nonce' ); ?>

						<div class="ez-honeypot" aria-hidden="true">
							<label for="company_website"><?php esc_html_e( 'Company website', 'ezwest-photography' ); ?></label>
							<input id="company_website" name="company_website" type="text" tabindex="-1" autocomplete="off">
						</div>

						<div class="ez-form-grid">
							<p>
								<label for="ez-name"><?php esc_html_e( 'Name', 'ezwest-photography' ); ?> *</label>
								<input id="ez-name" name="name" type="text" required autocomplete="name">
							</p>

							<p>
								<label for="ez-email"><?php esc_html_e( 'Email', 'ezwest-photography' ); ?> *</label>
								<input id="ez-email" name="email" type="email" required autocomplete="email">
							</p>

							<p>
								<label for="ez-phone"><?php esc_html_e( 'Phone', 'ezwest-photography' ); ?></label>
								<input id="ez-phone" name="phone" type="tel" autocomplete="tel">
							</p>

							<p>
								<label for="ez-service"><?php esc_html_e( 'Photography service', 'ezwest-photography' ); ?> *</label>
								<select id="ez-service" name="service" required>
									<option value=""><?php esc_html_e( 'Select a service', 'ezwest-photography' ); ?></option>
									<option value="<?php esc_attr_e( 'Wedding Photography', 'ezwest-photography' ); ?>"><?php esc_html_e( 'Wedding Photography', 'ezwest-photography' ); ?></option>
									<option value="<?php esc_attr_e( 'Portrait Photography', 'ezwest-photography' ); ?>"><?php esc_html_e( 'Portrait Photography', 'ezwest-photography' ); ?></option>
									<option value="<?php esc_attr_e( 'Graduation Photography', 'ezwest-photography' ); ?>"><?php esc_html_e( 'Graduation Photography', 'ezwest-photography' ); ?></option>
									<option value="<?php esc_attr_e( 'Event Photography', 'ezwest-photography' ); ?>"><?php esc_html_e( 'Event Photography', 'ezwest-photography' ); ?></option>
									<option value="<?php esc_attr_e( 'Other', 'ezwest-photography' ); ?>"><?php esc_html_e( 'Other', 'ezwest-photography' ); ?></option>
								</select>
							</p>

							<p>
								<label for="ez-event-date"><?php esc_html_e( 'Preferred date', 'ezwest-photography' ); ?></label>
								<input id="ez-event-date" name="event_date" type="date">
							</p>

							<p>
								<label for="ez-location"><?php esc_html_e( 'Location or venue', 'ezwest-photography' ); ?></label>
								<input id="ez-location" name="location" type="text">
							</p>

							<p>
								<label for="ez-budget"><?php esc_html_e( 'Estimated budget', 'ezwest-photography' ); ?></label>
								<select id="ez-budget" name="budget">
									<option value=""><?php esc_html_e( 'Select a range', 'ezwest-photography' ); ?></option>
									<option value="Under $500"><?php esc_html_e( 'Under $500', 'ezwest-photography' ); ?></option>
									<option value="$500–$1,000"><?php esc_html_e( '$500–$1,000', 'ezwest-photography' ); ?></option>
									<option value="$1,000–$2,500"><?php esc_html_e( '$1,000–$2,500', 'ezwest-photography' ); ?></option>
									<option value="$2,500+"><?php esc_html_e( '$2,500+', 'ezwest-photography' ); ?></option>
								</select>
							</p>

							<p>
								<label for="ez-referral"><?php esc_html_e( 'How did you hear about us?', 'ezwest-photography' ); ?></label>
								<input id="ez-referral" name="referral" type="text">
							</p>
						</div>

						<p>
							<label for="ez-message"><?php esc_html_e( 'Tell me about your plans', 'ezwest-photography' ); ?> *</label>
							<textarea id="ez-message" name="message" rows="8" required></textarea>
						</p>

						<p class="ez-form-consent">
							<label>
								<input name="privacy" type="checkbox" value="1" required>
								<span><?php esc_html_e( 'I consent to being contacted about this photography inquiry.', 'ezwest-photography' ); ?></span>
							</label>
						</p>

						<button class="ez-button" type="submit">
							<?php esc_html_e( 'Send Inquiry', 'ezwest-photography' ); ?>
						</button>
					</form>
				</div>

				<aside class="ez-contact-sidebar">
					<div class="ez-contact-panel">
						<p class="ez-eyebrow"><?php esc_html_e( 'What Happens Next', 'ezwest-photography' ); ?></p>
						<ol class="ez-process-list">
							<li>
								<strong><?php esc_html_e( 'Personal reply', 'ezwest-photography' ); ?></strong>
								<span><?php esc_html_e( 'Availability and initial recommendations are shared by email.', 'ezwest-photography' ); ?></span>
							</li>
							<li>
								<strong><?php esc_html_e( 'Planning conversation', 'ezwest-photography' ); ?></strong>
								<span><?php esc_html_e( 'We discuss priorities, timing, location, and the overall experience.', 'ezwest-photography' ); ?></span>
							</li>
							<li>
								<strong><?php esc_html_e( 'Booking confirmation', 'ezwest-photography' ); ?></strong>
								<span><?php esc_html_e( 'Your date is secured after the agreement and retainer are completed.', 'ezwest-photography' ); ?></span>
							</li>
						</ol>
					</div>

					<div class="ez-contact-panel">
						<h2><?php esc_html_e( 'Availability guidance', 'ezwest-photography' ); ?></h2>
						<p><?php esc_html_e( 'Wedding and large-event dates should be requested as early as possible. Portrait and graduation sessions are often scheduled several weeks ahead.', 'ezwest-photography' ); ?></p>
					</div>

					<div class="ez-contact-panel ez-contact-details">
						<h2><?php esc_html_e( 'Studio details', 'ezwest-photography' ); ?></h2>
						<?php if ( get_theme_mod( 'ezwest_phone', '' ) ) : ?>
							<p><strong><?php esc_html_e( 'Phone:', 'ezwest-photography' ); ?></strong> <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', get_theme_mod( 'ezwest_phone', '' ) ) ); ?>"><?php echo esc_html( get_theme_mod( 'ezwest_phone', '' ) ); ?></a></p>
						<?php endif; ?>
						<p><strong><?php esc_html_e( 'Email:', 'ezwest-photography' ); ?></strong> <a href="mailto:<?php echo esc_attr( ezwest_get_public_email() ); ?>"><?php echo esc_html( ezwest_get_public_email() ); ?></a></p>
						<?php if ( get_theme_mod( 'ezwest_location', '' ) ) : ?>
							<p><strong><?php esc_html_e( 'Service area:', 'ezwest-photography' ); ?></strong> <?php echo esc_html( get_theme_mod( 'ezwest_location', '' ) ); ?></p>
						<?php endif; ?>
					</div>
				</aside>
			</div>
		</section>

		<section class="ez-section ez-testimonials" aria-labelledby="ez-testimonials-title">
			<div class="ez-container">
				<div class="ez-testimonials__header">
					<p class="ez-eyebrow"><?php esc_html_e( 'Client Experience', 'ezwest-photography' ); ?></p>
					<h2 id="ez-testimonials-title"><?php esc_html_e( 'Calm guidance. Natural photographs. A polished result.', 'ezwest-photography' ); ?></h2>
				</div>

				<?php
				$testimonials = function_exists( 'ezwest_get_testimonials' ) ? ezwest_get_testimonials( 3 ) : null;
				?>

				<div class="ez-testimonials__grid">
					<?php if ( $testimonials instanceof WP_Query && $testimonials->have_posts() ) : ?>
						<?php while ( $testimonials->have_posts() ) : $testimonials->the_post(); ?>
							<blockquote>
								<div><?php the_content(); ?></div>
								<cite><?php the_title(); ?></cite>
							</blockquote>
						<?php endwhile; ?>
						<?php wp_reset_postdata(); ?>
					<?php else : ?>
						<blockquote>
							<p><?php esc_html_e( 'Add testimonials in WordPress to replace this starter content.', 'ezwest-photography' ); ?></p>
							<cite><?php esc_html_e( 'EZWest Photography', 'ezwest-photography' ); ?></cite>
						</blockquote>
					<?php endif; ?>
				</div>
			</div>
		</section>
	</main>

	<?php
endwhile;

get_footer();
