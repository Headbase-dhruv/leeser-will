<?php

/**
 * Template Name: Service
 *
 * @package Leeser_Will
 */

wp_enqueue_style('leeser-will-swiper', get_template_directory_uri() . '/assets/css/swiper.css', array(), LEESER_WILL_VERSION);
wp_enqueue_script('leeser-will-swiper', get_template_directory_uri() . '/assets/js/swiper-bundle.min.js', array(), LEESER_WILL_VERSION, true);

$lw_inner_animations = is_page_template('page-service.php') && is_page(array(24, 'informationen', 'service'));

if ($lw_inner_animations) {
	$lw_anim_version  = defined('LEESER_WILL_VERSION') ? LEESER_WILL_VERSION . '-gsap9' : '2.0.8';
	$lw_inner_version = defined('LEESER_WILL_VERSION') ? LEESER_WILL_VERSION . '-inner4' : '1.0.3';
	wp_enqueue_style('leeser-will-home-animations', get_template_directory_uri() . '/assets/css/home-animations.css', array(), $lw_anim_version);
	wp_enqueue_style('leeser-will-inner-animations', get_template_directory_uri() . '/assets/css/inner-animations.css', array('leeser-will-home-animations'), $lw_inner_version);
	wp_enqueue_script('leeser-will-gsap', get_template_directory_uri() . '/assets/js/gsap.min.js', array(), '3.12.7', true);
	wp_enqueue_script('leeser-will-gsap-scrolltrigger', get_template_directory_uri() . '/assets/js/ScrollTrigger.min.js', array('leeser-will-gsap'), '3.12.7', true);
	wp_enqueue_script('leeser-will-home-animations', get_template_directory_uri() . '/assets/js/home-animations.js', array('leeser-will-gsap', 'leeser-will-gsap-scrolltrigger'), $lw_anim_version, true);
	wp_enqueue_script('leeser-will-inner-animations', get_template_directory_uri() . '/assets/js/inner-animations.js', array('leeser-will-gsap', 'leeser-will-gsap-scrolltrigger', 'leeser-will-home-animations'), $lw_inner_version, true);
}

$lw_anim_attrs = static function (array $attrs) use ($lw_inner_animations) {
	if (! $lw_inner_animations) {
		return '';
	}
	$out = '';
	foreach ($attrs as $key => $value) {
		$out .= ' ' . esc_attr($key) . '="' . esc_attr((string) $value) . '"';
	}
	return $out;
};

get_header();

$assets_uri = get_template_directory_uri() . '/assets';

$breadcrumb_icon = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="shrink-0">
	<path d="M10 16L14 12L10 8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
</svg>';

$star_icon = '<svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
	<path fill-rule="evenodd" clip-rule="evenodd" d="M8.35568 13.7673L12.3667 15.8752C13.1477 16.2852 14.0597 15.6223 13.9107 14.7533L13.1447 10.2873L16.3907 7.12625C17.0227 6.51025 16.6747 5.43725 15.8007 5.31025L11.3167 4.65825L9.31168 0.59325C8.92168 -0.19775 7.79268 -0.19775 7.40268 0.59325L5.39668 4.65825L0.912678 5.31025C0.0396779 5.43725 -0.309322 6.51025 0.322678 7.12625L3.56868 10.2873L2.80268 14.7533C2.65368 15.6223 3.56568 16.2862 4.34668 15.8752L8.35768 13.7673H8.35568Z" fill="#EFB100" />
</svg>';

$quote_icon = '<svg width="27" height="24" viewBox="0 0 27 24" fill="none" xmlns="http://www.w3.org/2000/svg">
	<path opacity="0.2" fill-rule="evenodd" clip-rule="evenodd" d="M12.2727 8.44264C12.2727 11.8376 11.39 14.8416 9.6244 17.4548C7.85885 20.068 5.49043 22.2457 2.51914 23.9878C2.38995 24.0325 2.18541 23.9543 1.9055 23.7533C1.6256 23.5523 1.39952 23.3401 1.22727 23.1168C1.05502 22.8934 0.904306 22.6142 0.77512 22.2792C0.645933 21.9442 0.645933 21.732 0.77512 21.6426C2.23923 20.6152 3.4988 19.5655 4.55383 18.4934C5.60885 17.4213 6.13636 15.7685 6.13636 13.535C6.13636 12.999 6.10407 12.6193 6.03947 12.3959C5.97488 12.1726 5.85646 12.0609 5.68421 12.0609C5.55502 12.0609 5.41507 12.0944 5.26435 12.1614C5.11364 12.2284 4.93062 12.2619 4.71531 12.2619C3.46651 12.2619 2.36842 11.8041 1.42105 10.8883C0.473684 9.97259 0 8.53198 0 6.5665C0 4.91371 0.549043 3.40609 1.64713 2.04365C2.74522 0.681218 4.1555 0 5.87799 0C7.81579 0 9.36603 0.804061 10.5287 2.41218C11.6914 4.0203 12.2727 6.03046 12.2727 8.44264ZM27 8.44264C27 11.8376 26.1172 14.8416 24.3517 17.4548C22.5861 20.068 20.2177 22.2457 17.2464 23.9878C17.1172 24.0325 16.9127 23.9543 16.6328 23.7533C16.3529 23.5523 16.1268 23.3401 15.9545 23.1168C15.7823 22.8934 15.6316 22.6142 15.5024 22.2792C15.3732 21.9442 15.3732 21.732 15.5024 21.6426C16.9665 20.6152 18.2261 19.5655 19.2811 18.4934C20.3361 17.4213 20.8636 15.7685 20.8636 13.535C20.8636 12.999 20.8313 12.6193 20.7667 12.3959C20.7022 12.1726 20.5837 12.0609 20.4115 12.0609C20.2823 12.0609 20.1423 12.0944 19.9916 12.1614C19.8409 12.2284 19.6579 12.2619 19.4426 12.2619C18.1938 12.2619 17.0957 11.8041 16.1483 10.8883C15.201 9.97259 14.7273 8.53198 14.7273 6.5665C14.7273 4.91371 15.2763 3.40609 16.3744 2.04365C17.4725 0.681218 18.8828 0 20.6053 0C22.5431 0 24.0933 0.804061 25.256 2.41218C26.4187 4.0203 27 6.03046 27 8.44264Z" fill="#FF6000" />
</svg>';

// Inline mask style that clips an image to the given SVG shape.
$mask_style = static function ($shape_url) {
	$shape_url = esc_url($shape_url);

	return "mask-image: url(&quot;{$shape_url}&quot;); mask-size: 100% 100%; mask-repeat: no-repeat; -webkit-mask-image: url(&quot;{$shape_url}&quot;); -webkit-mask-size: 100% 100%; -webkit-mask-repeat: no-repeat;";
};

// Renders an image (attachment ID) clipped to a shape image (attachment ID).
$shaped_image = static function ($shape_id, $image_id) {
	if (! $shape_id || ! $image_id) {
		return '';
	}

	$shape_url = esc_url(wp_get_attachment_image_url($shape_id, 'full'));
	$mask      = "mask-image: url(&quot;{$shape_url}&quot;); mask-size: 100% 100%; mask-repeat: no-repeat; -webkit-mask-image: url(&quot;{$shape_url}&quot;); -webkit-mask-size: 100% 100%; -webkit-mask-repeat: no-repeat;";

	ob_start();
	leeser_will_ai_badge($image_id);
	$badge = ob_get_clean();

	return '<div class="relative h-full">'
		. '<img src="' . $shape_url . '" alt="" class="block w-full h-auto" />'
		. wp_get_attachment_image($image_id, 'large', false, [
			'class'    => 'absolute inset-0 size-full object-cover',
			'style'    => $mask,
			'sizes'    => '(min-width: 1200px) 220px, (min-width: 768px) 25vw, 33vw',
			'loading'  => 'lazy',
			'decoding' => 'async',
		])
		. $badge
		. '</div>';
};
?>

<main>
<?php if ($lw_inner_animations) : ?>
<div class="lw-inner-animations" data-lw-inner-page="service">
<?php endif; ?>
	<?php
	if (have_posts()) :
		while (have_posts()) :
			the_post();

			if (have_rows('service_sections')) :
				while (have_rows('service_sections')) :
					the_row();
					$layout = get_row_layout();

					/* ------------------------------------------------------------------
					 * Page header
					 * ------------------------------------------------------------------ */
					if ('page_header' === $layout) :
						$bg_image           = get_sub_field('background_image');
						$heading            = get_sub_field('heading');

						
	?>
						<!-- Sec-1 -->
						<section<?= $lw_anim_attrs(array('data-lw-section' => 'page-header')) ?>>
							<div class="p-[clamp(1rem,0.6176rem+1.5686vw,2.5rem)]">
								<div
									class="relative border_rounded_lg overflow-hidden h-500 flex flex-col justify-center p-[clamp(1.5rem,0.6078rem+3.6601vw,5rem)]"<?= $lw_anim_attrs(array('data-lw-hero-frame' => '')) ?>>

									<?php if ($bg_image) : ?>
										<?= wp_get_attachment_image($bg_image['ID'], 'full', false, array_merge([
											'class'         => 'absolute inset-0 w-full h-full object-cover object-center',
											'alt'           => $bg_image['alt'],
											'sizes'         => '100vw',
											'loading'       => 'eager',
											'fetchpriority' => 'high',
											'decoding'      => 'async',
										], $lw_inner_animations ? ['data-lw-hero-img' => ''] : [])); ?>
										<?php leeser_will_ai_badge($bg_image); ?>
									<?php endif; ?>
									<div class="absolute inset-0 bg-primary/30"<?= $lw_anim_attrs(array('data-lw-hero-overlay' => '')) ?>></div>
									<div class="relative z-10 flex flex-col gap-20 text-center">
										<?php if ($heading) : ?>
											<h1 class="text-white"<?= $lw_anim_attrs(array('data-lw-hero-heading' => '')) ?>><?= wp_kses_post($heading) ?></h1>
										<?php endif; ?>

										<nav aria-label="Breadcrumb" class="mx-auto not-md:hidden"<?= $lw_anim_attrs(array('data-lw-hero-breadcrumb' => '')) ?>>
											<ol class="flex flex-wrap items-center gap-8 text-white">
												<li>
													<a href="<?= esc_url(home_url('/')) ?>" class="transition-opacity no-underline hover:underline">
														<?php esc_html_e('Home', 'leeser-will'); ?>
													</a>
												</li>

												<li aria-hidden="true">
													<?= $breadcrumb_icon ?>
												</li>

												<li class="font-medium text-white">
													<span class="transition-opacity">
														<?= esc_html(get_the_title()) ?>
													</span>
												</li>
											</ol>
										</nav>
									</div>
								</div>
							</div>
						</section>

					<?php

					/* ------------------------------------------------------------------
				 	 * Intro (Pest Control, Monitoring, and Prevention)
				 	 * ------------------------------------------------------------------ */
					elseif ('intro' === $layout) :
						$badge_text   = get_sub_field('badge_text');
						$heading      = get_sub_field('heading');
						$description  = get_sub_field('description');
						$button       = get_sub_field('button');
						$left_image   = $shaped_image(get_sub_field('left_image_shape'), get_sub_field('left_image'));
						$top_image    = $shaped_image(get_sub_field('top_image_shape'), get_sub_field('top_image'));
						$bottom_image = $shaped_image(get_sub_field('bottom_image_shape'), get_sub_field('bottom_image'));
						$right_image  = $shaped_image(get_sub_field('right_image_shape'), get_sub_field('right_image'));
						$images_order = 'left' === get_sub_field('image_position') ? 'order-first' : '';
					?>
						<!-- Intro -->
						<section class="py-sec"<?= $lw_anim_attrs(array('data-lw-section' => 'intro')) ?>>
							<div class="container">
								<div class="component">
									<div class="grid grid-cols-1 xl:grid-cols-12 row">
										<div class="xl:col-span-7 col justify-center">
											<?php if ($badge_text || $heading) : ?>
												<div class="free_text">
													<?php if ($badge_text) : ?>
														<span class="badge"<?= $lw_anim_attrs(array('data-lw-intro-badge' => '')) ?>><?= esc_html($badge_text) ?></span>
													<?php endif; ?>
													<?php if ($heading) : ?>
														<h2<?= $lw_anim_attrs(array('data-lw-heading-mask' => '')) ?>><?= wp_kses_post($heading) ?></h2>
													<?php endif; ?>
												</div>
											<?php endif; ?>

											<?php if ($description) : ?>
												<div class="paragraph ctm-list"<?= $lw_anim_attrs(array('data-lw-intro-desc' => '')) ?>>
													<?= wp_kses_post($description) ?>
												</div>
											<?php endif; ?>

											<?php if ($button) : ?>
												<div class="paragraph">
													<a href="<?= esc_url($button['url']) ?>" target="<?= esc_attr($button['target'] ?: '_self') ?>" class="btn btn-primary"<?= $lw_anim_attrs(array('data-lw-intro-cta' => '')) ?>><?= esc_html($button['title']) ?></a>
												</div>
											<?php endif; ?>
										</div>
										<div class="xl:col-span-5 flex items-center gap-8 md:gap-16 not-xl:md:w-2/3 mx-auto <?= $images_order ?>"<?= $lw_anim_attrs(array('data-lw-intro-media' => '')) ?>>
											<?php if ($left_image) : ?>
												<div class="w-1/3 h-fit border_rounded"<?= $lw_anim_attrs(array('data-lw-shaped-item' => '', 'data-lw-shaped-mask' => 'left')) ?>><?= $left_image ?></div>
											<?php endif; ?>

											<?php if ($top_image || $bottom_image) : ?>
												<div class="w-1/3 flex flex-col gap-8 md:gap-16">
													<?php if ($top_image) : ?>
														<div class="border_rounded"<?= $lw_anim_attrs(array('data-lw-shaped-item' => '', 'data-lw-shaped-mask' => 'down')) ?>><?= $top_image ?></div>
													<?php endif; ?>
													<?php if ($bottom_image) : ?>
														<div class="border_rounded"<?= $lw_anim_attrs(array('data-lw-shaped-item' => '', 'data-lw-shaped-mask' => 'up')) ?>><?= $bottom_image ?></div>
													<?php endif; ?>
												</div>
											<?php endif; ?>

											<?php if ($right_image) : ?>
												<div class="w-1/3 h-fit border_rounded"<?= $lw_anim_attrs(array('data-lw-shaped-item' => '', 'data-lw-shaped-mask' => 'right')) ?>><?= $right_image ?></div>
											<?php endif; ?>
										</div>
									</div>
								</div>
							</div>
						</section>

					<?php

					/* ------------------------------------------------------------------
					 * Content with shape image (right)
					 * ------------------------------------------------------------------ */
					elseif ('content_image_shape' === $layout) :
						$heading     = get_sub_field('heading');
						$content     = get_sub_field('content');
						$button      = get_sub_field('button');
						$shape_image = get_sub_field('shape_image');
						$image       = get_sub_field('image');
					?>
						<!-- Sec-2 -->
						<section class="py-sec ctm_sec overflow-x-hidden ctm_sec"<?= $lw_anim_attrs(array('data-lw-section' => 'shaped-split')) ?>>
							<div class="container">
								<div class="component">
									<div class="grid grid-cols-1 xl:grid-cols-2 row">
										<div class="col justify-center">
											<?php if ($heading) : ?>
												<h2<?= $lw_anim_attrs(array('data-lw-heading-mask' => '')) ?>><?= wp_kses_post($heading) ?></h2>
											<?php endif; ?>
											<?php if ($content) : ?>
												<div class="free_text"<?= $lw_anim_attrs(array('data-lw-split-copy' => '', 'data-lw-rich-copy' => '1')) ?>>
													<?= wp_kses_post($content) ?>
												</div>
											<?php endif; ?>
											<?php if ($button) : ?>
												<a href="<?= esc_url($button['url']) ?>" target="<?= esc_attr($button['target'] ?: '_self') ?>" class="btn btn-primary"<?= $lw_anim_attrs(array('data-lw-split-cta' => '')) ?>><?= esc_html($button['title']) ?></a>
											<?php endif; ?>
										</div>
										<?php if ($shape_image && $image) : ?>
											<div class="relative">
												<div class="relative xl:sticky xl:top-24 "<?= $lw_anim_attrs(array('data-lw-shaped-media' => '', 'data-lw-shaped-mask' => 'right', 'data-lw-no-parallax' => '1')) ?>>
													<img src="<?= esc_url($shape_image['url']) ?>" alt="" class="block w-full aspect-[808/523]" />

													<img
														src="<?= esc_url($image['url']) ?>"
														alt="<?= esc_attr($image['alt']) ?>"
														class="absolute inset-0 w-full aspect-[808/523] object-cover"
														style="<?= $mask_style($shape_image['url']) ?>"
														loading="lazy"
														decoding="async" />
													<?php leeser_will_ai_badge($image); ?>
												</div>
											</div>
										<?php endif; ?>
										<img src="<?= esc_url($assets_uri . '/icons/leeser-will-schaedlingsbekaempfung_icon_kaefer_02.svg') ?>" alt="Symbol für Käfer" class="absolute h-[clamp(9.625rem,8.9877rem+2.6144vw,12.125rem)] not-md:translate-y-50 top-1/2 lg:top-[5%] right-[-7%] md:right-[-5%] xl:right-[2%] -rotate-41 size-fit -z-10 "<?= $lw_anim_attrs(array('data-lw-parallax-decor' => '')) ?> />
									</div>
								</div>
							</div>
						</section>
					<?php

					/* ------------------------------------------------------------------
					 * Shape image (left) with content blocks
					 * ------------------------------------------------------------------ */
					elseif ('image_shape_content_blocks' === $layout) :
						$shape_image = get_sub_field('shape_image');
						$image       = get_sub_field('image');
						$heading     = get_sub_field('heading');
						$content_blocks = get_sub_field('content_blocks');
						$cta_button = get_sub_field('cta_button');
					?>
						<!-- Sec-3 -->
						<section class="py-sec"<?= $lw_anim_attrs(array('data-lw-section' => 'shaped-split')) ?>>
							<div class="container">
								<div class="component">
									<div class="grid grid-cols-1 xl:grid-cols-3 row">
										<div class="flex flex-col items-center justify-center gap-40">
											<?php if ($heading) : ?>
												<h2 class="xl:hidden w-full"<?= $lw_anim_attrs(array('data-lw-heading-mask' => '')) ?>><?= wp_kses_post($heading) ?></h2>
											<?php endif; ?>
											<?php if ($shape_image && $image) : ?>
												<div class="relative inline-block size-fit"<?= $lw_anim_attrs(array('data-lw-shaped-media' => '', 'data-lw-shaped-mask' => 'left')) ?>>
													<img src="<?= esc_url($shape_image['url']) ?>" alt="" class="block saspect-square" />

													<img
														src="<?= esc_url($image['url']) ?>"
														alt="<?= esc_attr($image['alt']) ?>"
														class="absolute inset-0 aspect-square object-cover"
														style="<?= $mask_style($shape_image['url']) ?>"
														loading="lazy"
														decoding="async" />
													<?php leeser_will_ai_badge($image); ?>
												</div>
											<?php endif; ?>
											<?php if ($cta_button) : ?>
												<a href="<?= esc_url($cta_button['url']) ?>"
													target="<?= esc_attr($cta_button['target'] ?: '_self') ?>"
													class="btn btn-primary"<?= $lw_anim_attrs(array('data-lw-split-cta' => '')) ?>><?= esc_html($cta_button['title']) ?>
												</a>
											<?php endif; ?>


										</div>
										<div class="xl:col-span-2 col justify-center">
											<?php if ($heading) : ?>
												<h2 class="not-xl:hidden"<?= $lw_anim_attrs(array('data-lw-heading-mask' => '')) ?>><?= wp_kses_post($heading) ?></h2>
											<?php endif; ?>

											<div class="free_text"<?= $lw_anim_attrs(array('data-lw-split-copy' => '', 'data-lw-rich-copy' => '1')) ?>>
												<?php echo $content_blocks; ?>
											</div>

										</div>
									</div>
								</div>
							</div>
						</section>
					<?php

					/* ------------------------------------------------------------------
					 * Content with list and rounded image
					 * ------------------------------------------------------------------ */
					elseif ('content_list_round_image' === $layout) :
						$heading       = get_sub_field('heading');
						$image         = get_sub_field('image');
						$content       = get_sub_field('content');
						$cta_button = get_sub_field('cta_button');
					?>
						<!-- Sec-4 -->
						<section class="py-sec bg-Backg"<?= $lw_anim_attrs(array('data-lw-section' => 'round-split')) ?>>
							<div class="container">
								<div class="component">
									<div class="grid grid-cols-1 xl:grid-cols-4 row">

										<div
											class="xl:col-span-3 col">
											<?php if ($heading) : ?>
												<h2<?= $lw_anim_attrs(array('data-lw-heading-mask' => '')) ?>><?= wp_kses_post($heading) ?></h2>
											<?php endif; ?>
											<div class="free_text"<?= $lw_anim_attrs(array('data-lw-round-copy' => '')) ?>>
												<?php echo $content; ?>
											</div>
										</div>
										<div class="col justify-center items-center ">
											<?php if ($image) : ?>
												<div class="relative aspect-[1/1.4] overflow-hidden rounded-full md:not-xl:w-1/2 wm_center"<?= $lw_anim_attrs(array('data-lw-round-media' => '', 'data-lw-mask' => 'up')) ?>>
													<img
														src="<?= esc_url($image['url']) ?>"
														alt="<?= esc_attr($image['alt']) ?>"
														class="size-full object-cover"
														loading="lazy"
														decoding="async" />
													<?php leeser_will_ai_badge($image); ?>
												</div>
											<?php endif; ?>
											<?php if ($cta_button) : ?>
												<a href="<?= esc_url($cta_button['url']) ?>"
													target="<?= esc_attr($cta_button['target'] ?: '_self') ?>"
													class="btn btn-primary"<?= $lw_anim_attrs(array('data-lw-round-cta' => '')) ?>><?= esc_html($cta_button['title']) ?>
												</a>
											<?php endif; ?>
										</div>
									</div>
								</div>
							</div>
						</section>
					<?php

					/* ------------------------------------------------------------------
					 * Half-rounded image with content
					 * ------------------------------------------------------------------ */
					elseif ('half_round_image_content' === $layout) :
						$heading = get_sub_field('heading');
						$image   = get_sub_field('image');
						$content = get_sub_field('content');
						$cta_button = get_sub_field('cta_button');
					?>
						<!-- Sec-5 -->
						<section class="py-sec overflow-x-hidden"<?= $lw_anim_attrs(array('data-lw-section' => 'round-split')) ?>>
							<div class="container">
								<div class="component">
									<div class="grid grid-cols-1 xl:grid-cols-2 row not-xl:relative">
										<?php if ($heading) : ?>
											<h2 class="xl:hidden"<?= $lw_anim_attrs(array('data-lw-heading-mask' => '')) ?>><?= wp_kses_post($heading) ?></h2>
										<?php endif; ?>
										<div
											class="col justify-center lg:relative">
											<?php if ($heading) : ?>
												<div class="free_text not-xl:hidden">
													<h2<?= $lw_anim_attrs(array('data-lw-heading-mask' => '')) ?>><?= wp_kses_post($heading) ?></h2>
												</div>
											<?php endif; ?>

											<?php if ($image) : ?>
												<div class="max-w-660 relative z-10 h-[clamp(16.875rem,13.2108rem+15.0327vw,31.25rem)] overflow-hidden rounded-r-full wm_left"<?= $lw_anim_attrs(array('data-lw-round-media' => '', 'data-lw-mask' => 'left')) ?>>
													<img
														src="<?= esc_url($image['url']) ?>"
														alt="<?= esc_attr($image['alt']) ?>"
														class="size-full object-cover"
														loading="lazy"
														decoding="async" />
													<?php leeser_will_ai_badge($image); ?>
												</div>
											<?php endif; ?>
											<img src="<?= esc_url($assets_uri . '/icons/leeser-will-schaedlingsbekaempfung_icon-libelle_01.svg') ?>" alt="Symbol für Libelle" class="h-[clamp(6.75rem,4.5833rem+8.8889vw,15.25rem)] rotate-47 absolute top-0 lg:top-[10%] right-0 -z-10"<?= $lw_anim_attrs(array('data-lw-parallax-decor' => '')) ?> />

											<?php if ($cta_button) : ?>
												<a href="<?= esc_url($cta_button['url']) ?>"
													target="<?= esc_attr($cta_button['target'] ?: '_self') ?>"
													class="btn btn-primary"<?= $lw_anim_attrs(array('data-lw-round-cta' => '')) ?>><?= esc_html($cta_button['title']) ?>
												</a>
											<?php endif; ?>

										</div>
										<?php if ($content) : ?>
											<div class="free_text justify-center"<?= $lw_anim_attrs(array('data-lw-round-copy' => '')) ?>>
												<?= wp_kses_post($content) ?>
											</div>
										<?php endif; ?>
									</div>
								</div>
							</div>
						</section>
					<?php

					/* ------------------------------------------------------------------
					 * Process steps
					 * ------------------------------------------------------------------ */
					elseif ('process_steps' === $layout) :
						$shape_image = get_sub_field('shape_image');
						$image       = get_sub_field('image');
						$badge       = get_sub_field('badge');
						$heading     = get_sub_field('heading');
						$description = get_sub_field('description');
					?>
						<!-- Sec-6 -->
						<section class="relative overflow-hidden py-sec "<?= $lw_anim_attrs(array('data-lw-section' => 'process-steps')) ?>>
							<div class="container relative z-10">
								<div class="component [--overlap:0px] xl:has-[.process-cards>*]:[--overlap:clamp(8rem,14vw,17rem)]">

									<!-- TOP GRID: image + text -->
									<div
										class="grid grid-cols-1 xl:grid-cols-2 items-stretch gap-[clamp(2.5rem,1.8627rem+2.6144vw,5rem)]">
										<div class="order-2 xl:order-1 relative border_rounded overflow-hidden min-h-[clamp(17.5rem,12.402rem+20.915vw,37.5rem)] 2xl:min-h-[clamp(26rem,31vw,37.5rem)] 2xl:mb-[calc(var(--overlap)*-1)] wm_top"<?= $lw_anim_attrs(array('data-lw-proc-media' => '', 'data-lw-mask' => 'up')) ?>>
                                        <?php if ($shape_image && $image) : ?>

                                            <?= wp_get_attachment_image($image['ID'], 'full', false, [
                                                'class' => 'absolute inset-0 size-full object-cover',
                                                'alt'   => $image['alt'],
                                                'sizes' => '(min-width: 1280px) 50vw, 100vw',
                                            ]); ?>
                                            <?php leeser_will_ai_badge($image); ?>
                                        <?php endif; ?>
                                    </div>
										<!-- TEXT: if you add more content here, the image and cards move down automatically -->
										<div class="order-1 xl:order-2 min-w-0 xl:pb-40">
											<div class="col break-words hyphens-auto"<?= $lw_anim_attrs(array('data-lw-proc-desc' => '')) ?>>
												<?php if ($badge) : ?>
													<span class="badge"<?= $lw_anim_attrs(array('data-lw-proc-badge' => '')) ?>><?= esc_html($badge) ?></span>
												<?php endif; ?>
												<?php if ($heading) : ?>
													<h2<?= $lw_anim_attrs(array('data-lw-heading-mask' => '')) ?>><?= wp_kses_post($heading) ?></h2>
												<?php endif; ?>
												<?= wp_kses_post($description) ?>
											</div>
										</div>
									</div>

									<!-- CARDS: sit above the image (z-10) -->
									<?php if (have_rows('steps')) : ?>
										<div class="process-cards relative z-10 grid grid-cols-1 sm:grid-cols-2 2xl:grid-cols-4 gap-40 mt-40 2xl:mt-0">
											<?php while (have_rows('steps')) : the_row();
												$number = get_sub_field('number');
												$title = get_sub_field('title');
											?>
												<?php if ($number || $title) : ?>
													<div
														class="flex flex-col h-full min-w-0 bg-white p-24 border_rounded border border-[#CAD5E2] space-y-40"<?= $lw_anim_attrs(array('data-lw-proc-card' => '')) ?>>
														<?php if ($number) : ?>
															<div class="free_text">
																<span class="text-orange heading_h1 font-medium!"<?= $lw_anim_attrs(array('data-lw-proc-num' => '')) ?>><?= esc_html($number) ?></span>
															</div>
														<?php endif; ?>
														<div class="free_text break-words hyphens-auto"<?= $lw_anim_attrs(array('data-lw-proc-card-body' => '')) ?>>
															<h3><?= esc_html(get_sub_field('title')) ?></h3>
															<?= wp_kses_post(get_sub_field('description')) ?>
														</div>
													</div>
												<?php endif; ?>
											<?php endwhile; ?>
										</div>
									<?php endif; ?>
								</div>
							</div>
							<img src="<?= esc_url($assets_uri . '/icons/leeser-will-schaedlingsbekaempfung_icon-kakerlake_02.svg') ?>" alt="Symbol für Kakerlake" class="pointer-events-none absolute z-0 -rotate-42 top-0 right-[4%] h-[clamp(5rem,7.4277rem+5.4248vw,13.9375rem)] max-w-[30%]"<?= $lw_anim_attrs(array('data-lw-parallax-decor' => '')) ?> />
						</section>
					<?php

					/* ------------------------------------------------------------------
					 * Content with shape image (right, 8/4 columns)
					 * ------------------------------------------------------------------ */
					elseif ('content_shape_image_right' === $layout) :
						$heading     = get_sub_field('heading');
						$content     = get_sub_field('content');
						$shape_image = get_sub_field('shape_image');
						$image       = get_sub_field('image');
						$cta_button = get_sub_field('cta_button');
					?>
						<!-- Sec-7 -->
						<section class="py-sec ctm_sec overflow-visible"<?= $lw_anim_attrs(array('data-lw-section' => 'shaped-split')) ?>>
							<div class="container">
								<div class="component">
									<div
										class="grid grid-cols-1 xl:grid-cols-3 gap-[clamp(2.5rem,1.8627rem+2.6144vw,5rem)]">
										<?php if ($heading) : ?>
											<div class="xl:hidden">
												<h2<?= $lw_anim_attrs(array('data-lw-heading-mask' => '')) ?>><?= wp_kses_post($heading) ?></h2>
											</div>
										<?php endif; ?>
										<div
											class="xl:col-span-2 col justify-center">
											<?php if ($heading) : ?>
												<h2 class="not-xl:hidden"<?= $lw_anim_attrs(array('data-lw-heading-mask' => '')) ?>><?= wp_kses_post($heading) ?></h2>
											<?php endif; ?>
											<?php if ($content) : ?>
												<div class="free_text"<?= $lw_anim_attrs(array('data-lw-split-copy' => '', 'data-lw-rich-copy' => '1')) ?>>
													<?= wp_kses_post($content) ?>
												</div>
											<?php endif; ?>
										</div>
										<div
											class=" flex flex-col items-center justify-center gap-40">
											<?php if ($shape_image && $image) : ?>
												<div class="relative inline-block"<?= $lw_anim_attrs(array('data-lw-shaped-media' => '', 'data-lw-shaped-mask' => 'right')) ?>>
													<img src="<?= esc_url($shape_image['url']) ?>" alt="" class="block w-full h-auto" />

													<img
														src="<?= esc_url($image['url']) ?>"
														alt="<?= esc_attr($image['alt']) ?>"
														class="absolute inset-0 size-full object-cover"
														style="<?= $mask_style($shape_image['url']) ?>"
														loading="lazy"
														decoding="async" />
													<?php leeser_will_ai_badge($image); ?>
												</div>
											<?php endif; ?>
											<?php if ($cta_button) : ?>
												<a href="<?= esc_url($cta_button['url']) ?>"
													target="<?= esc_attr($cta_button['target'] ?: '_self') ?>"
													class="btn btn-primary"<?= $lw_anim_attrs(array('data-lw-split-cta' => '')) ?>><?= esc_html($cta_button['title']) ?>
												</a>
											<?php endif; ?>

										</div>
									</div>
								</div>
							</div>
							<img src="<?= esc_url($assets_uri . '/icons/leeser-will-schaedlingsbekaempfung_icon-tausendfuessler_01.svg') ?>" alt="Symbol für Tausendfüßler" class="aspect-square absolute h-[clamp(7.5rem,5.19rem+9.4771vw,16.5625rem)] -z-10 top-0 sm:top-[-8%] xl:top-[-15%] not-sm:right-[10%] sm:left-[25%] xl:left-[17%]"<?= $lw_anim_attrs(array('data-lw-parallax-decor' => '')) ?> />
						</section>
					<?php

					/* ------------------------------------------------------------------
					 * Image with content and info blocks
					 * ------------------------------------------------------------------ */
					elseif ('image_content_info_blocks' === $layout) :
						$heading = get_sub_field('heading');
						$image   = get_sub_field('image');
						$content = get_sub_field('content');
						$cta_button = get_sub_field('cta_button');
					?>
						<!-- sec-8 -->
						<section class="py-sec"<?= $lw_anim_attrs(array('data-lw-section' => 'info-blocks')) ?>>
							<div class="container">
								<div class="component">
									<div class="col">
										<div class="xl:hidden mb-16">
											<?php if ($heading) : ?>
												<h2<?= $lw_anim_attrs(array('data-lw-heading-mask' => '')) ?>><?= wp_kses_post($heading) ?></h2>
											<?php endif; ?>
										</div>
										<div
											class="grid grid-cols-1 xl:grid-cols-12 gap-[clamp(2.5rem,1.8627rem+2.6144vw,5rem)]">
											<div class="xl:col-span-5 flex items-center">
												<?php if ($image) : ?>
													<div class="relative border_rounded overflow-hidden w-full xl:h-full xl:min-h-450"<?= $lw_anim_attrs(array('data-lw-info-media' => '', 'data-lw-mask' => 'left')) ?>>

														<img
															src="<?= esc_url($image['url']) ?>"
															alt="<?= esc_attr($image['alt']) ?>"
															class="xl:h-full object-cover"
															loading="lazy"
															decoding="async" />
														<?php leeser_will_ai_badge($image); ?>
													</div>
												<?php endif; ?>
											</div>
											<div class="xl:col-span-7">
												<div
													class="col justify-center h-full">
													<?php if ($heading) : ?>
														<h2 class="not-xl:hidden"<?= $lw_anim_attrs(array('data-lw-heading-mask' => '')) ?>><?= wp_kses_post($heading) ?></h2>
													<?php endif; ?>
													<?php if ($content) : ?>
														<div class="free_text"<?= $lw_anim_attrs(array('data-lw-info-copy' => '')) ?>>
															<?= wp_kses_post($content) ?>
														</div>
													<?php endif; ?>


												</div>
											</div>
										</div>
										<?php if (have_rows('info_blocks')) : ?>
											<div class="col">
												<div class="free_text gap-24">
													<?php while (have_rows('info_blocks')) : the_row();
														$title = get_sub_field('title');
													?>
														<div class="space-y-8"<?= $lw_anim_attrs(array('data-lw-info-block' => '')) ?>>
															<?php if ($title) : ?>
																<h3><?= esc_html($title) ?></h3>
															<?php endif; ?>
															<?= wp_kses_post(get_sub_field('content')) ?>
														</div>
													<?php endwhile; ?>

												</div>
												<?php if ($cta_button) : ?>
													<a href="<?= esc_url($cta_button['url']) ?>"
														target="<?= esc_attr($cta_button['target'] ?: '_self') ?>"
														class="btn btn-primary"<?= $lw_anim_attrs(array('data-lw-info-cta' => '')) ?>><?= esc_html($cta_button['title']) ?>
													</a>
												<?php endif; ?>
											</div>
										<?php endif; ?>
									</div>
								</div>
							</div>
						</section>
					<?php

					/* ------------------------------------------------------------------
					 * Two content columns
					 * ------------------------------------------------------------------ */
					elseif ('two_columns' === $layout) :
					?>
						<!-- sec-9 -->
						<section class="py-sec bg-Backg"<?= $lw_anim_attrs(array('data-lw-section' => 'dual-columns')) ?>>
							<div class="container">
								<div class="component">
									<?php if (have_rows('columns')) : ?>
										<div
											class="grid grid-cols-1 xl:grid-cols-2 gap-[clamp(2.5rem,1.8627rem+2.6144vw,5rem)]">
											<?php
											$col_idx = 0;
											while (have_rows('columns')) : the_row();
												$heading = get_sub_field('heading');
												$content = get_sub_field('content');
												$button  = get_sub_field('button');
												$copy_attr = ($col_idx % 2 === 0) ? 'data-lw-dual-left-copy' : 'data-lw-dual-right-copy';
											?>
												<div
													class="col">
													<?php if ($heading) : ?>
														<h2<?= $lw_anim_attrs(array('data-lw-heading-mask' => '')) ?>><?= wp_kses_post($heading) ?></h2>
													<?php endif; ?>
													<div class="free_text gap-24"<?= $lw_anim_attrs(array($copy_attr => '', 'data-lw-rich-copy' => '1')) ?>>
														<?= wp_kses_post($content) ?>
														<?php if ($button) : ?>
															<a href="<?= esc_url($button['url']) ?>" target="<?= esc_attr($button['target'] ?: '_self') ?>" class="btn btn-primary"<?= $lw_anim_attrs(array('data-lw-dual-cta' => '')) ?>><?= esc_html($button['title']) ?></a>
														<?php endif; ?>
													</div>
												</div>
											<?php
												$col_idx++;
											endwhile; ?>
										</div>
									<?php endif; ?>
								</div>
							</div>
						</section>
					<?php

					/* ------------------------------------------------------------------
					 * Information & downloads
					 * ------------------------------------------------------------------ */
					elseif ('downloads' === $layout) :
						$heading      = get_sub_field('heading');
						$content      = get_sub_field('content');

						// Folders -> PDFs, handed to script.js which renders the folder cards and the popup
						$download_folders = array();
						if (have_rows('folders')) :
							while (have_rows('folders')) : the_row();
								$folder_files = array();
								if (have_rows('pdf')) :
									while (have_rows('pdf')) : the_row();
										$file = get_sub_field('file');
										// ACF "Datei" can return an array, an ID or a URL depending on its return format
										if (is_numeric($file)) {
											$path = get_attached_file($file);
											$file = array(
												'url'      => wp_get_attachment_url($file),
												'title'    => get_the_title($file),
												'filesize' => ($path && file_exists($path)) ? filesize($path) : 0,
											);
										} elseif (is_string($file)) {
											$file = array('url' => $file);
										}
										if (empty($file['url'])) {
											continue;
										}
										$folder_files[] = array(
											'name' => get_sub_field('pdf_title') ?: ($file['title'] ?? ''),
											'url'  => $file['url'],
											'size' => !empty($file['filesize']) ? size_format($file['filesize']) : '',
										);
									endwhile;
								endif;
								$download_folders[] = array(
									'id'    => 'folder-' . get_row_index(),
									'title' => (string) get_sub_field('title'),
									'files' => $folder_files,
								);
							endwhile;
						endif;
					?>
						<!-- sec-10 -->
						<section class="py-sec ctm_sec"<?= $lw_anim_attrs(array('data-lw-section' => 'downloads')) ?>>
							<div class="container">
								<div class="component">
									<div class="col relative">
										<?php if ($heading) : ?>
											<h2<?= $lw_anim_attrs(array('data-lw-heading-mask' => '')) ?>><?= wp_kses_post($heading) ?></h2>
										<?php endif; ?>
										<?php if ($content) : ?>
											<div class="free_text gap-24 3xl:max-w-[90%] xl:max-w-[80%]"<?= $lw_anim_attrs(array('data-lw-downloads-copy' => '')) ?>>
												<?= wp_kses_post($content) ?>
											</div>
										<?php endif; ?>


										<!-- Folder cards (rendered by JS from #downloads-data) -->
										<?php if ($download_folders) : ?>
											<script type="application/json" id="downloads-data">
												<?= wp_json_encode($download_folders) ?>
											</script>
										<?php endif; ?>
										<div id="folders"
											class="relative mt-10 lg:mt-24 grid grid-cols-2 gap-x-16 gap-y-24 sm:grid-cols-3 xl:grid-cols-6 lg:gap-24">
										</div>

										<img src="<?= esc_url($assets_uri . '/icons/leeser-will-schaedlingsbekaempfung_icon-fliege_01.svg') ?>"
											alt="Symbol für Fliege" class="not-sm:hidden -z-10 absolute aspect-square top-0 right-0 h-60 md:h-100 xl:h-200"<?= $lw_anim_attrs(array('data-lw-parallax-decor' => '')) ?> />


									</div>
								</div>
							</div>
						</section>

						<!-- Popup -->
						<div id="modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-ink/40 p-3 backdrop-blur-xs "
							role="dialog" aria-modal="true" aria-labelledby="modal-title">
							<div id="panel"
								class="relative flex gap-24 md:gap-40 xl:gap-80 py-40 px-16 sm:p-40 xl:p-80 not-sm:h-fit not-lg:max-h-2/3 size-[90%] max-w-1920  flex-col bg-[#E4EBFFE6] border_rounded_lg border border-white">
								<div class="flex items-center justify-between">
									<h2 id="modal-title" class="text-2xl md:text-[32px] xl:text-[40px]">Dokumente</h2>
									<button id="close" type="button" aria-label="Schließen"
										class="grid  place-items-center rounded-full transition hover:bg-black/5 focus-visible:outline-2 focus-visible:outline-navy">
										<svg class="size-38 sm:size-48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M16 16L32 32" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" stroke="#323232" />
											<path d="M32 16L16 32" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" stroke="#323232" />
										</svg>
									</button>
								</div>
								<div class="overflow-y-auto overscroll-contain ">
									<ul id="files" class="grid grid-cols-1 sm:grid-cols-4 lg:grid-cols-6 2xl:grid-cols-10 gap-y-16 md:gap-40">
									</ul>
								</div>
							</div>
						</div>

					<?php

					/* ------------------------------------------------------------------
					 * Call to action
					 * ------------------------------------------------------------------ */
					elseif ('cta' === $layout) :
						$bg_image         = get_sub_field('background_image');
						$heading          = get_sub_field('heading');
						$description      = get_sub_field('description', false); // Raw value, the paragraph tag is in the markup.
						$button_secondary = get_sub_field('button_secondary');
						$button_primary   = get_sub_field('button_primary');
					?>
						<!-- sec-11 -->
						<section<?= $lw_anim_attrs(array('data-lw-section' => 'cta')) ?>>
							<div
								class="min-h-600 py-sec bg-cover bg-center relative flex flex-col items-center justify-center gap-40 xl:gap-80 text-Invert-subheading"
								<?php if ($bg_image) : ?>style="background-image: url('<?= esc_url($bg_image['url']) ?>')" <?php endif; ?><?= $lw_anim_attrs(array('data-lw-cta-bg' => '')) ?>>
								<?php leeser_will_ai_badge($bg_image); ?>
								<div class="col container">
								<div class="text-center justify-center items-center [&_ul>li]:text-left! relative z-20 ">
									<?php if ($heading) : ?>
										<h2 class="text-white!"<?= $lw_anim_attrs(array('data-lw-heading-mask' => '')) ?>><?= wp_kses_post($heading) ?></h2>
									<?php endif; ?>

									<?php if ($description) : ?>
										<div class="free_text max-w-1200 mx-auto justify-center items-center [&_ul>li]:text-left!"<?= $lw_anim_attrs(array('data-lw-cta-desc' => '')) ?>>
											<?= wp_kses_post($description) ?>
										</div>
									<?php endif; ?>
								</div>
								<?php if ($button_secondary || $button_primary) : ?>
									<div class="flex flex-col lg:flex-row gap-24 4xl:gap-40 relative z-20 items-center justify-center"<?= $lw_anim_attrs(array('data-lw-cta-buttons' => '')) ?>>
										<?php if ($button_secondary) : ?>
											<a href="<?= esc_url($button_secondary['url']) ?>" target="<?= esc_attr($button_secondary['target'] ?: '_self') ?>" class="btn btn-secondary not-lg:w-full"><?= esc_html($button_secondary['title']) ?></a>
										<?php endif; ?>
										<?php if ($button_primary) : ?>
											<a href="<?= esc_url($button_primary['url']) ?>" target="<?= esc_attr($button_primary['target'] ?: '_self') ?>" class="btn btn-primary not-sm:w-full"><?= esc_html($button_primary['title']) ?></a>
										<?php endif; ?>
									</div>
								<?php endif; ?>
								</div>
								<div class="overlay-dark"></div>
							</div>
						</section>
					<?php

					/* ------------------------------------------------------------------
					 * Image collage with content
					 * ------------------------------------------------------------------ */
					elseif ('image_collage_content' === $layout) :
						$image_top   = get_sub_field('image_top');
						$image_left  = get_sub_field('image_left');
						$image_right = get_sub_field('image_right');
						$heading     = get_sub_field('heading');
						$content     = get_sub_field('content');
						$button      = get_sub_field('button');
					?>
						<!-- sec-12 -->
						<section class="py-sec"<?= $lw_anim_attrs(array('data-lw-section' => 'image-collage')) ?>>
							<div class="container">
								<div class="component">
									<div
										class="grid grid-cols-1 xl:grid-cols-2 row">
										<div class="w-full overflow-hidden col">
											<?php if ($heading) : ?>
												<h2 class="xl:hidden"<?= $lw_anim_attrs(array('data-lw-heading-mask' => '')) ?>><?= wp_kses_post($heading) ?></h2>
											<?php endif; ?>
											<div
												class="relative mx-auto aspect-[820/735] w-full max-w-[820px] md:not-xl:max-w-2/3! not-xl:mx-auto">
												<?php if ($image_top) : ?>
													<!-- Image 1: Top -->
													<div
														class="absolute left-[18%] top-0 z-10 w-[42%] overflow-hidden border_rounded"<?= $lw_anim_attrs(array('data-lw-collage-img' => '', 'data-lw-mask' => 'down')) ?>>
														<img src="<?= esc_url($image_top['url']) ?>" alt="<?= esc_attr($image_top['alt']) ?>" class="block aspect-[394/526] w-full object-cover" />
														<?php leeser_will_ai_badge($image_top); ?>
													</div>
												<?php endif; ?>

												<?php if ($image_left) : ?>
													<!-- Image 2: Left -->
													<div
														class="absolute left-0 top-[28%] z-20 w-[30.5%] overflow-hidden border_rounded"<?= $lw_anim_attrs(array('data-lw-collage-img' => '', 'data-lw-mask' => 'right')) ?>>
														<img src="<?= esc_url($image_left['url']) ?>" alt="<?= esc_attr($image_left['alt']) ?>" class="block aspect-[302/401] w-full object-cover" />
														<?php leeser_will_ai_badge($image_left); ?>
													</div>
												<?php endif; ?>

												<?php if ($image_right) : ?>
													<!-- Image 3: Right foreground -->
													<div
														class="absolute right-0 top-[20%] z-30 w-[48%] overflow-hidden border_rounded"<?= $lw_anim_attrs(array('data-lw-collage-img' => '', 'data-lw-mask' => 'up')) ?>>
														<img src="<?= esc_url($image_right['url']) ?>" alt="<?= esc_attr($image_right['alt']) ?>" class="block aspect-[401/583] w-full object-cover" />
														<?php leeser_will_ai_badge($image_right); ?>
													</div>
												<?php endif; ?>
											</div>
										</div>
										<div
											class="col">
											<?php if ($heading) : ?>
												<h2 class="not-xl:hidden"<?= $lw_anim_attrs(array('data-lw-heading-mask' => '')) ?>><?= wp_kses_post($heading) ?></h2>
											<?php endif; ?>
											<?php if ($content) : ?>

												<div class="free_text gap-24"<?= $lw_anim_attrs(array('data-lw-collage-copy' => '')) ?>>
													<?= wp_kses_post($content) ?>
												</div>
											<?php endif; ?>
											<?php if ($button) : ?>
												<a href="<?= esc_url($button['url']) ?>" target="<?= esc_attr($button['target'] ?: '_self') ?>" class="btn btn-primary"<?= $lw_anim_attrs(array('data-lw-collage-cta' => '')) ?>><?= esc_html($button['title']) ?></a>
											<?php endif; ?>
										</div>
									</div>
								</div>
							</div>
						</section>
					<?php

					/* ------------------------------------------------------------------
					 * Content with shape image (right, 2/1 columns)
					 * ------------------------------------------------------------------ */
					elseif ('content_shape_image_alt' === $layout) :
						$heading     = get_sub_field('heading');
						$content     = get_sub_field('content');
						$shape_image = get_sub_field('shape_image');
						$image       = get_sub_field('image');
						$cta_button = get_sub_field('cta_button');
					?>
						<!-- sec-13 -->
						<section class="py-sec"<?= $lw_anim_attrs(array('data-lw-section' => 'shaped-split')) ?>>
							<div class="container">
								<div class="component">
									<div
										class="grid grid-cols-1 xl:grid-cols-3 row">
										<?php if ($heading) : ?>
											<div class="free_text xl:hidden">
												<h2<?= $lw_anim_attrs(array('data-lw-heading-mask' => '')) ?>><?= wp_kses_post($heading) ?></h2>
											</div>
										<?php endif; ?>
										<div
											class="xl:col-span-2 col justify-center">
											<?php if ($heading) : ?>
												<h2 class="not-xl:hidden"<?= $lw_anim_attrs(array('data-lw-heading-mask' => '')) ?>><?= wp_kses_post($heading) ?></h2>
											<?php endif; ?>
											<?php if ($content) : ?>
												<div class="free_text gap-24"<?= $lw_anim_attrs(array('data-lw-split-copy' => '', 'data-lw-rich-copy' => '1')) ?>>
													<?= wp_kses_post($content) ?>
												</div>
											<?php endif; ?>
										</div>
										<div
											class=" flex flex-col items-center justify-center gap-40 relative w-fit mx-auto">
											<?php if ($shape_image && $image) : ?>
												<div class="relative inline-block"<?= $lw_anim_attrs(array('data-lw-shaped-media' => '', 'data-lw-shaped-mask' => 'right')) ?>>
													<img src="<?= esc_url($shape_image['url']) ?>" alt="" class="block w-full h-full" />

													<img src="<?= esc_url($image['url']) ?>" alt="<?= esc_attr($image['alt']) ?>" class="absolute inset-0 w-full h-full object-cover object-left" style="<?= $mask_style($shape_image['url']) ?>" />
													<?php leeser_will_ai_badge($image); ?>
												</div>
											<?php endif; ?>

											<img src="<?= esc_url($assets_uri . '/icons/leeser-will-schaedlingsbekaempfung_icon-muecke_01.svg') ?>" alt="Symbol für Mücke" class="absolute -rotate-50 h-[clamp(6.1875rem,5.136rem+4.3137vw,10.3125rem)] -top-[2%] lg:-top-[15%] left-0 "<?= $lw_anim_attrs(array('data-lw-parallax-decor' => '')) ?> />
											<?php if ($cta_button) : ?>
												<a href="<?= esc_url($cta_button['url']) ?>"
													target="<?= esc_attr($cta_button['target'] ?: '_self') ?>"
													class="btn btn-primary"<?= $lw_anim_attrs(array('data-lw-split-cta' => '')) ?>><?= esc_html($cta_button['title']) ?>
												</a>
											<?php endif; ?>

										</div>
									</div>
								</div>
							</div>
						</section>
					<?php

					/* ------------------------------------------------------------------
					 * Customer reviews
					 * ------------------------------------------------------------------ */
					elseif ('reviews' === $layout) :
						$heading     = get_sub_field('heading');
						$description = get_sub_field('description');
					?>
						<!-- sec-14 -->
						<section class="py-sec"<?= $lw_anim_attrs(array('data-lw-section' => 'reviews')) ?>>
							<div class="container">
								<div class="col">
									<div class="free_text text-center ">
										<?php if ($heading) : ?>
											<h2<?= $lw_anim_attrs(array('data-lw-heading-mask' => '')) ?>><?= wp_kses_post($heading) ?></h2>
										<?php endif; ?>
										<?php if ($description) : ?>
											<div class="free_text justify-center items-center [&_ul>li]:text-left!"<?= $lw_anim_attrs(array('data-lw-reviews-desc' => '')) ?>>
												<?= wp_kses_post($description) ?>
											</div>
										<?php endif; ?>
									</div>
									<?php if (have_rows('reviews')) : ?>
										<div class="">
											<div class="swiper reviewSwiper !px-10 !-mx-10"<?= $lw_anim_attrs(array('data-lw-review-slider' => '')) ?>>
												<div class="swiper-wrapper h-auto! ">
													<?php while (have_rows('reviews')) : the_row();
														$name   = get_sub_field('name');
														$date   = get_sub_field('date');
														$text   = trim(wp_strip_all_tags((string) get_sub_field('text')));
														$rating = max(0, min(5, (int) get_sub_field('rating')));

														// Skip empty review rows.
														if (! $name && ! $text) {
															continue;
														}
													?>
														<div class="swiper-slide h-auto!">
															<div class="shadow-lg h-full shadow-o border_rounded p-24 flex flex-col gap-24 md:gap-40"<?= $lw_anim_attrs(array('data-lw-review-card' => '')) ?>>
																                                                        <div class="flex flex-col-reverse sm:flex-row gap-16 sm:gap-24 justify-between">

																	<div class="free_text gap-0!">
																		<?php if ($name) : ?>
																			<h3><?= esc_html($name) ?></h3>
																		<?php endif; ?>
																		<?php if ($date) : ?>
																			<span><?= esc_html($date) ?></span>
																		<?php endif; ?>
																	</div>
																	<?php if ($rating) : ?>
																		<div class="flex items-center gap-10 shrink-0">
																			<div class="flex gap-4 text-[#EFB100]"<?= $lw_anim_attrs(array('data-lw-review-stars' => '')) ?>>
																				<?= str_repeat($star_icon, $rating) ?>
																			</div>
																			<span><?= $rating ?>/5</span>
																		</div>
																	<?php endif; ?>
																</div>

																<?= $quote_icon ?>

																<p class="line-clamp-5 md:not-xl:line-clamp-6">
																	<?= esc_html($text) ?>
																</p>
															</div>
														</div>
													<?php endwhile; ?>
												</div>

												<!-- Pagination -->
												<div class="review-pagination mt-40 flex justify-center"></div>
											</div>
										</div>
									<?php endif; ?>
								</div>
							</div>
						</section>


					<?php
					/* ------------------------------------------------------------------
				 	 * Contact Section
				 	 * ------------------------------------------------------------------ */
					elseif ('contact_form' === $layout) :
						$contact_title = get_sub_field('bedbugs_contact_title');

						$email_label = get_sub_field('bedbugs_contact_email_label');
						$email_link = get_sub_field('bedbugs_contact_email_link');

						$phone_label = get_sub_field('bedbugs_contact_phone_label');
						$phone_link = get_sub_field('bedbugs_contact_phone_link');

						$service_label = get_sub_field('bedbugs_contact_service_label');
						$service_link = get_sub_field('bedbugs_contact_service_link');

						$address_label = get_sub_field('bedbugs_contact_address_label');
						$address = get_sub_field('bedbugs_contact_address');

						$form_shortcode = get_sub_field('bedbugs_contact_form_shortcode');
					?>

						<!-- Bedbugs Contact Section -->
						<section class="my-sec"<?= $lw_anim_attrs(array('data-lw-section' => 'contact-form')) ?>>
							<div class="container">
								<div class="component">

									<div class="grid xl:grid-cols-2 row">

										<!-- Left Contact Information -->
										<div class="col">

											<!-- Section Title -->
											<?php if ($contact_title) : ?>
												<h2<?= $lw_anim_attrs(array('data-lw-heading-mask' => '')) ?>>
													<?php echo esc_html($contact_title); ?>
												</h2>
											<?php endif; ?>


											<!-- Email -->
											<?php if (!empty($email_link['url'])) : ?>
												<div class="space-y-8"<?= $lw_anim_attrs(array('data-lw-contact-item' => '')) ?>>

													<?php if ($email_label) : ?>
														<p class="text-black">
															<?php echo esc_html($email_label); ?>
														</p>
													<?php endif; ?>

													<p>
														<a href="<?php echo esc_url($email_link['url']); ?>"
															target="<?php echo esc_attr($email_link['target'] ?: '_self'); ?>">
															<?php echo esc_html($email_link['title']); ?>
														</a>
													</p>

												</div>
											<?php endif; ?>

											<!-- Phone -->
											<?php if (!empty($phone_link['url'])) : ?>
												<div class="space-y-8"<?= $lw_anim_attrs(array('data-lw-contact-item' => '')) ?>>

													<?php if ($phone_label) : ?>
														<p class="text-black">
															<?php echo esc_html($phone_label); ?>
														</p>
													<?php endif; ?>

													<p>
														<a href="<?php echo esc_url($phone_link['url']); ?>"
															target="<?php echo esc_attr($phone_link['target'] ?: '_self'); ?>">
															<?php echo esc_html($phone_link['title']); ?>
														</a>
													</p>

												</div>
											<?php endif; ?>

											<!-- Service Number -->
											<?php if (!empty($service_link['url'])) : ?>
												<div class="space-y-8"<?= $lw_anim_attrs(array('data-lw-contact-item' => '')) ?>>

													<?php if ($service_label) : ?>
														<p class="text-black">
															<?php echo $service_label; ?>
														</p>
													<?php endif; ?>

													<p>
														<a href="<?php echo esc_url($service_link['url']); ?>"
															target="<?php echo esc_attr($service_link['target'] ?: '_self'); ?>">
															<?php echo esc_html($service_link['title']); ?>
														</a>
													</p>

												</div>
											<?php endif; ?>

											<!-- Address -->
											<?php if ($address) : ?>
												<div class="space-y-8"<?= $lw_anim_attrs(array('data-lw-contact-item' => '')) ?>>

													<?php if ($address_label) : ?>
														<p class="text-black">
															<?php echo esc_html($address_label); ?>
														</p>
													<?php endif; ?>

													<div class="free_text paragraph">
														<?php echo wp_kses_post($address); ?>
													</div>

												</div>
											<?php endif; ?>

										</div>

										<!-- Right Contact Form -->
										<div class="free_text"<?= $lw_anim_attrs(array('data-lw-contact-form' => '')) ?>>

											<?php if ($form_shortcode) : ?>
												<?php echo do_shortcode($form_shortcode); ?>
											<?php endif; ?>

										</div>

									</div>
								</div>
							</div>
						</section>
	<?php
					endif;
				endwhile;
			endif;
		endwhile;
	endif;
	?>
<?php if ($lw_inner_animations) : ?>
</div>
<?php endif; ?>
</main>

<?php
get_footer();
