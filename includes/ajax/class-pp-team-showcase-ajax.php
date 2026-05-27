<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PP_Team_Showcase_Ajax {
	public static function init(): void {
		add_action( 'wp_ajax_pp_team_showcase_filter', array( __CLASS__, 'filter' ) );
		add_action( 'wp_ajax_nopriv_pp_team_showcase_filter', array( __CLASS__, 'filter' ) );
	}

	public static function filter(): void {
		check_ajax_referer( 'pp_team_showcase_nonce', 'nonce' );

		$source     = sanitize_key( $_POST['source'] ?? 'repeater' );
		$department = sanitize_text_field( wp_unslash( $_POST['department'] ?? 'all' ) );
		$search     = sanitize_text_field( wp_unslash( $_POST['search'] ?? '' ) );
		$page       = max( 1, absint( $_POST['page'] ?? 1 ) );
		$per_page   = max( 1, min( 24, absint( $_POST['per_page'] ?? 8 ) ) );
		$order_by   = self::sanitize_orderby( $_POST['order_by'] ?? 'date' );
		$order      = self::sanitize_order( $_POST['order'] ?? 'DESC' );
		$config     = array(
			'popup'         => ! empty( $_POST['popup'] ) && 'true' === sanitize_text_field( wp_unslash( $_POST['popup'] ) ),
			'imagePosition' => sanitize_key( $_POST['image_position'] ?? 'top' ),
			'template'      => sanitize_key( $_POST['template'] ?? 'classic' ),
			'loopTemplateId' => absint( $_POST['loop_template_id'] ?? 0 ),
		);

		if ( 'cpt' !== $source && 'elementor_loop' === $config['template'] ) {
			$config['template'] = 'classic';
		}

		if ( 'cpt' === $source ) {
			$settings = array(
				'post_type'        => sanitize_key( $_POST['post_type'] ?? 'pp_team_member' ),
				'taxonomy_slug'    => sanitize_key( $_POST['taxonomy'] ?? 'pp_team_department' ),
				'department_terms' => sanitize_text_field( wp_unslash( $_POST['department_terms'] ?? '' ) ),
				'designation_field' => sanitize_key( $_POST['designation_field'] ?? 'pp_designation' ),
				'experience_field'  => sanitize_key( $_POST['experience_field'] ?? 'pp_experience' ),
				'short_bio_field'   => sanitize_key( $_POST['short_bio_field'] ?? 'pp_short_bio' ),
				'social_links_field' => sanitize_key( $_POST['social_links_field'] ?? 'pp_social_links' ),
				'button_text_field' => sanitize_key( $_POST['button_text_field'] ?? 'pp_button_text' ),
				'button_url_field'  => sanitize_key( $_POST['button_url_field'] ?? 'pp_button_url' ),
				'order_by'          => $order_by,
				'order'             => $order,
			);
			$members = self::get_cpt_members( $settings, 1, 200 );
		} else {
			$raw_members = wp_unslash( $_POST['members'] ?? '[]' );
			$decoded     = json_decode( $raw_members, true );
			$members     = self::sanitize_members( is_array( $decoded ) ? $decoded : array() );
		}

		$result = self::filter_members( $members, $department, $search, $page, $per_page, $order_by, $order );

		wp_send_json_success(
			array(
				'html'     => self::render_cards( $result['items'], $config ),
				'hasMore'  => $result['has_more'],
				'isEmpty'  => empty( $result['items'] ) && 1 === $page,
				'nextPage' => $page + 1,
				'currentPage' => $result['current_page'],
				'totalPages' => $result['total_pages'],
			)
		);
	}

	public static function sanitize_members( array $members ): array {
		$clean = array();

		foreach ( $members as $member ) {
			$clean[] = array(
				'post_id'     => absint( $member['post_id'] ?? 0 ),
				'name'        => sanitize_text_field( $member['name'] ?? '' ),
				'designation' => sanitize_text_field( $member['designation'] ?? '' ),
				'department'  => sanitize_text_field( $member['department'] ?? '' ),
				'short_bio'   => sanitize_textarea_field( $member['short_bio'] ?? '' ),
				'image'       => esc_url_raw( $member['image'] ?? '' ),
				'experience'  => sanitize_text_field( $member['experience'] ?? '' ),
				'date'        => sanitize_text_field( $member['date'] ?? '' ),
				'modified'    => sanitize_text_field( $member['modified'] ?? '' ),
				'menu_order'  => (int) ( $member['menu_order'] ?? 0 ),
				'sort_index'  => (int) ( $member['sort_index'] ?? 0 ),
				'socials'     => self::normalize_social_links( $member['socials'] ?? array() ),
				'button_text' => sanitize_text_field( $member['button_text'] ?? __( 'View Profile', 'pp-team-plugin' ) ),
				'button_url'  => esc_url_raw( $member['button_url'] ?? '' ),
			);
		}

		return $clean;
	}

	public static function filter_members( array $members, string $department, string $search, int $page, int $per_page, string $order_by = 'date', string $order = 'DESC' ): array {
		$filtered = array_values(
			array_filter(
				self::sanitize_members( $members ),
				static function ( array $member ) use ( $department, $search ): bool {
					$matches_department = 'all' === $department || '' === $department || 0 === strcasecmp( $member['department'], $department );
					$haystack           = strtolower( implode( ' ', array( $member['name'], $member['designation'], $member['department'], $member['short_bio'] ) ) );
					$matches_search     = '' === $search || false !== strpos( $haystack, strtolower( $search ) );

					return $matches_department && $matches_search;
				}
			)
		);

		$filtered = self::sort_members( $filtered, $order_by, $order );

		$offset = ( $page - 1 ) * $per_page;
		$items  = array_slice( $filtered, $offset, $per_page );
		$total  = count( $filtered );

		return array(
			'items'        => $items,
			'has_more'     => $total > ( $offset + $per_page ),
			'current_page' => $page,
			'total_pages'  => max( 1, (int) ceil( $total / $per_page ) ),
		);
	}

	private static function sort_members( array $members, string $order_by = 'date', string $order = 'DESC' ): array {
		$order_by = self::sanitize_orderby( $order_by );
		$order    = self::sanitize_order( $order );

		usort(
			$members,
			static function ( array $a, array $b ) use ( $order_by, $order ): int {
				switch ( $order_by ) {
					case 'title':
						$a_value = $a['name'] ?? '';
						$b_value = $b['name'] ?? '';
						$compare = strcasecmp( (string) $a_value, (string) $b_value );
						break;
					case 'menu_order':
						$compare = (int) ( $a['menu_order'] ?? 0 ) <=> (int) ( $b['menu_order'] ?? 0 );
						break;
					case 'modified':
						$compare = strtotime( (string) ( $a['modified'] ?? '' ) ) <=> strtotime( (string) ( $b['modified'] ?? '' ) );
						break;
					case 'date':
					default:
						$compare = strtotime( (string) ( $a['date'] ?? '' ) ) <=> strtotime( (string) ( $b['date'] ?? '' ) );
						break;
				}

				if ( 0 === $compare ) {
					return (int) ( $a['sort_index'] ?? 0 ) <=> (int) ( $b['sort_index'] ?? 0 );
				}

				return 'DESC' === $order ? -$compare : $compare;
			}
		);

		return $members;
	}

	private static function sanitize_orderby( $order_by ): string {
		$order_by = sanitize_key( $order_by );
		$allowed  = array( 'date', 'title', 'menu_order', 'modified' );

		return in_array( $order_by, $allowed, true ) ? $order_by : 'date';
	}

	private static function sanitize_order( $order ): string {
		$order = strtoupper( sanitize_text_field( wp_unslash( $order ) ) );

		return 'ASC' === $order ? 'ASC' : 'DESC';
	}

	public static function get_departments( array $members, array $settings = array() ): array {
		if ( 'cpt' === ( $settings['data_source'] ?? '' ) ) {
			$taxonomy = sanitize_key( $settings['taxonomy_slug'] ?? 'pp_team_department' );
			if ( ! $taxonomy || ! taxonomy_exists( $taxonomy ) ) {
				return array();
			}

			$terms = get_terms(
				array(
					'taxonomy'   => $taxonomy,
					'hide_empty' => true,
					'slug'       => self::csv_to_array( $settings['department_terms'] ?? '' ),
				)
			);

			if ( ! is_wp_error( $terms ) ) {
				return array_values( wp_list_pluck( $terms, 'name' ) );
			}
		}

		$departments = array();
		foreach ( $members as $member ) {
			if ( ! empty( $member['department'] ) ) {
				$departments[] = sanitize_text_field( $member['department'] );
			}
		}

		return array_values( array_unique( $departments ) );
	}

	public static function get_cpt_members( array $settings, int $page = 1, int $limit = 200 ): array {
		$post_type = sanitize_key( $settings['post_type'] ?? 'pp_team_member' );
		if ( ! post_type_exists( $post_type ) ) {
			$post_type = 'pp_team_member';
		}

		$taxonomy = sanitize_key( $settings['taxonomy_slug'] ?? 'pp_team_department' );
		if ( ! taxonomy_exists( $taxonomy ) ) {
			$taxonomy = '';
		}

		$args = array(
			'post_type'      => $post_type,
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'paged'          => $page,
			'orderby'        => self::sanitize_orderby( $settings['order_by'] ?? 'date' ),
			'order'          => self::sanitize_order( $settings['order'] ?? 'DESC' ),
		);

		$term_slugs = self::csv_to_array( $settings['department_terms'] ?? '' );
		if ( $taxonomy && $term_slugs ) {
			$args['tax_query'] = array(
				array(
					'taxonomy' => $taxonomy,
					'field'    => 'slug',
					'terms'    => $term_slugs,
				),
			);
		}

		$query   = new WP_Query( $args );
		$members = array();

		foreach ( $query->posts as $post ) {
			$terms       = $taxonomy ? get_the_terms( $post, $taxonomy ) : array();
			$department  = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : '';
			$short_bio   = self::get_member_field( $post->ID, sanitize_key( $settings['short_bio_field'] ?? 'pp_short_bio' ) );
			$button_text = self::get_member_field( $post->ID, sanitize_key( $settings['button_text_field'] ?? 'pp_button_text' ) );
			$button_url  = self::get_member_field( $post->ID, sanitize_key( $settings['button_url_field'] ?? 'pp_button_url' ) );
			$members[]   = array(
				'post_id'     => $post->ID,
				'name'        => get_the_title( $post ),
				'designation' => sanitize_text_field( self::get_member_field( $post->ID, sanitize_key( $settings['designation_field'] ?? 'pp_designation' ), '_pp_designation' ) ),
				'department'  => $department,
				'short_bio'   => $short_bio ? wp_strip_all_tags( $short_bio ) : ( has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( $post->post_content ), 24 ) ),
				'image'       => esc_url_raw( get_the_post_thumbnail_url( $post, 'medium_large' ) ),
				'experience'  => sanitize_text_field( self::get_member_field( $post->ID, sanitize_key( $settings['experience_field'] ?? 'pp_experience' ), '_pp_experience' ) ),
				'date'        => $post->post_date,
				'modified'    => $post->post_modified,
				'menu_order'  => (int) $post->menu_order,
				'sort_index'  => (int) $post->menu_order,
				'socials'     => self::get_member_social_links( $post->ID, sanitize_key( $settings['social_links_field'] ?? 'pp_social_links' ) ),
				'button_text' => sanitize_text_field( $button_text ?: __( 'View Profile', 'pp-team-plugin' ) ),
				'button_url'  => esc_url_raw( $button_url ?: get_permalink( $post ) ),
			);
		}

		wp_reset_postdata();

		return $members;
	}

	private static function get_member_field( int $post_id, string $acf_name, string $legacy_meta_key = '' ) {
		$value = '';
		if ( '' === $acf_name ) {
			return '';
		}

		if ( function_exists( 'get_field' ) ) {
			$value = get_field( $acf_name, $post_id );
		}

		if ( '' === $value || null === $value || false === $value ) {
			$value = get_post_meta( $post_id, $acf_name, true );
		}

		if ( ( '' === $value || null === $value || false === $value ) && $legacy_meta_key ) {
			$value = get_post_meta( $post_id, $legacy_meta_key, true );
		}

		return is_array( $value ) ? '' : $value;
	}

	private static function get_member_social_links( int $post_id, string $field_name = 'pp_social_links' ): array {
		$value = '';
		$field_name = $field_name ?: 'pp_social_links';

		if ( function_exists( 'get_field' ) ) {
			$value = get_field( $field_name, $post_id );
		}

		if ( empty( $value ) ) {
			$value = get_post_meta( $post_id, $field_name, true );
		}

		if ( empty( $value ) && 'pp_social_links' === $field_name ) {
			$value = get_post_meta( $post_id, '_pp_social_links', true );
		}

		if ( self::is_repeater_row_count( $value ) ) {
			$value = self::get_social_links_from_repeater_meta( $post_id, $field_name, absint( $value ) );
		}

		return self::normalize_social_links( $value );
	}

	private static function normalize_social_links( $links ): array {
		$normalized = array();

		if ( is_string( $links ) ) {
			foreach ( self::csv_to_array( $links, true ) as $url ) {
				$platform = self::get_social_platform_from_url( $url );
				$normalized[] = array(
					'platform' => $platform,
					'label'    => self::get_social_platform_label( $platform ),
					'icon'     => self::get_social_platform_icon_class( $platform ),
					'custom_icon' => '',
					'url'      => esc_url_raw( $url ),
				);
			}

			return $normalized;
		}

		if ( ! is_array( $links ) ) {
			return $normalized;
		}

		foreach ( $links as $link ) {
			if ( is_string( $link ) ) {
				$url      = $link;
				$platform = self::get_social_platform_from_url( $url );
			} else {
				$platform = sanitize_key( $link['platform'] ?? 'website' );
				$url      = $link['url'] ?? '';
				$custom_icon = $link['custom_icon'] ?? '';
			}

			if ( ! $url ) {
				continue;
			}

			if ( 'website' === $platform ) {
				$platform = self::get_social_platform_from_url( $url );
			}

			$normalized[] = array(
				'platform' => $platform,
				'label'    => self::get_social_platform_label( $platform ),
				'icon'     => self::get_social_platform_icon_class( $platform ),
				'custom_icon' => self::normalize_custom_icon_url( $custom_icon ?? '' ),
				'url'      => esc_url_raw( $url ),
			);
		}

		return $normalized;
	}

	private static function is_repeater_row_count( $value ): bool {
		return is_numeric( $value ) && 0 < absint( $value ) && (string) absint( $value ) === (string) $value;
	}

	private static function get_social_links_from_repeater_meta( int $post_id, string $field_name, int $row_count ): array {
		$rows = array();

		for ( $index = 0; $index < $row_count; $index++ ) {
			$url = get_post_meta( $post_id, "{$field_name}_{$index}_url", true );
			if ( ! $url ) {
				continue;
			}

			$platform = get_post_meta( $post_id, "{$field_name}_{$index}_platform", true );
			$rows[] = array(
				'platform'    => $platform ?: self::get_social_platform_from_url( $url ),
				'url'         => $url,
				'custom_icon' => get_post_meta( $post_id, "{$field_name}_{$index}_custom_icon", true ),
			);
		}

		return $rows;
	}

	private static function get_social_platform_from_url( string $url ): string {
		$host = wp_parse_url( $url, PHP_URL_HOST );
		$host = is_string( $host ) ? strtolower( preg_replace( '/^www\./', '', $host ) ) : '';

		$matches = array(
			'linkedin.com'  => 'linkedin',
			'twitter.com'   => 'twitter',
			'x.com'         => 'twitter',
			'facebook.com'  => 'facebook',
			'fb.com'        => 'facebook',
			'instagram.com' => 'instagram',
			'github.com'    => 'github',
			'dribbble.com'  => 'dribbble',
			'behance.net'   => 'behance',
			'youtube.com'   => 'youtube',
			'youtu.be'      => 'youtube',
		);

		foreach ( $matches as $domain => $platform ) {
			if ( $host === $domain || substr( $host, -1 * ( strlen( $domain ) + 1 ) ) === '.' . $domain ) {
				return $platform;
			}
		}

		return 'website';
	}

	private static function normalize_custom_icon_url( $icon ): string {
		if ( is_array( $icon ) ) {
			$icon = $icon['url'] ?? '';
		}

		return esc_url_raw( is_string( $icon ) ? $icon : '' );
	}

	private static function get_social_platform_label( string $platform ): string {
		$labels = array(
			'linkedin'  => 'LinkedIn',
			'twitter'   => 'X / Twitter',
			'facebook'  => 'Facebook',
			'instagram' => 'Instagram',
			'github'    => 'GitHub',
			'dribbble'  => 'Dribbble',
			'behance'   => 'Behance',
			'youtube'   => 'YouTube',
			'website'   => 'Website',
		);

		return $labels[ $platform ] ?? $labels['website'];
	}

	private static function get_social_platform_icon_class( string $platform ): string {
		$icons = array(
			'linkedin'  => 'fab fa-linkedin-in',
			'twitter'   => 'fab fa-twitter',
			'facebook'  => 'fab fa-facebook-f',
			'instagram' => 'fab fa-instagram',
			'github'    => 'fab fa-github',
			'dribbble'  => 'fab fa-dribbble',
			'behance'   => 'fab fa-behance',
			'youtube'   => 'fab fa-youtube',
			'website'   => 'fas fa-globe',
		);

		return $icons[ $platform ] ?? $icons['website'];
	}

	private static function render_social_icon( array $social ): string {
		if ( ! empty( $social['custom_icon'] ) ) {
			return sprintf(
				'<img src="%s" alt="" aria-hidden="true" loading="lazy" />',
				esc_url( $social['custom_icon'] )
			);
		}

		return sprintf(
			'<i class="%s" aria-hidden="true"></i>',
			esc_attr( $social['icon'] ?? self::get_social_platform_icon_class( 'website' ) )
		);
	}

	public static function render_cards( array $members, array $config = array() ): string {
		ob_start();

		$template = sanitize_key( $config['template'] ?? 'classic' );
		if ( ! in_array( $template, array( 'classic', 'flip', 'circle', 'list', 'alternate_list', 'slider', 'smooth_slider', 'elementor_loop' ), true ) ) {
			$template = 'classic';
		}

		if ( in_array( $template, array( 'list', 'alternate_list' ), true ) ) {
			$config['popup'] = false;
		}

		foreach ( self::sanitize_members( $members ) as $index => $member ) {
			$details = wp_json_encode( $member );
			?>
			<?php if ( 'elementor_loop' === $template ) : ?>
				<?php echo self::render_elementor_loop_template( $member, absint( $config['loopTemplateId'] ?? 0 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php elseif ( 'flip' === $template ) : ?>
				<article class="pp-team-card pp-team-card--flip" data-member="<?php echo esc_attr( $details ); ?>" <?php echo ! empty( $config['popup'] ) ? 'data-open-profile' : ''; ?>>
					<div class="pp-team-flip-inner">
						<div class="pp-team-flip-face pp-team-flip-front">
							<?php self::render_member_image( $member ); ?>
							<div class="pp-team-flip-front-title">
								<h3 class="pp-team-name"><?php echo esc_html( $member['name'] ); ?></h3>
							</div>
						</div>
						<div class="pp-team-flip-face pp-team-flip-back">
							<?php self::render_member_content( $member, $config ); ?>
						</div>
					</div>
				</article>
			<?php elseif ( 'circle' === $template ) : ?>
				<article class="pp-team-card pp-team-card--circle" data-member="<?php echo esc_attr( $details ); ?>" <?php echo ! empty( $config['popup'] ) ? 'data-open-profile' : ''; ?>>
					<div class="pp-team-circle-media">
						<?php self::render_member_image( $member ); ?>
					</div>
					<div class="pp-team-content">
						<div class="pp-team-circle-main">
							<h3 class="pp-team-name"><?php echo esc_html( $member['name'] ); ?></h3>
							<?php if ( $member['designation'] ) : ?>
								<p class="pp-team-designation"><?php echo esc_html( $member['designation'] ); ?></p>
							<?php endif; ?>
							<?php self::render_member_socials( $member ); ?>
						</div>
						<div class="pp-team-circle-details">
							<?php if ( $member['department'] ) : ?>
								<span class="pp-team-department"><?php echo esc_html( $member['department'] ); ?></span>
							<?php endif; ?>
							<?php if ( $member['short_bio'] ) : ?>
								<p class="pp-team-bio"><?php echo esc_html( $member['short_bio'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $config['popup'] ) ) : ?>
								<span class="pp-team-circle-more"><?php echo esc_html( $member['button_text'] ?: __( 'View Profile', 'pp-team-plugin' ) ); ?></span>
							<?php endif; ?>
						</div>
					</div>
				</article>
			<?php elseif ( in_array( $template, array( 'list', 'alternate_list' ), true ) ) : ?>
				<article class="pp-team-card pp-team-card--list <?php echo 'alternate_list' === $template ? 'pp-team-card--alternate-list' : ''; ?> <?php echo ( 'alternate_list' === $template && 1 === $index % 2 ) ? 'is-reversed' : ''; ?>" data-member="<?php echo esc_attr( $details ); ?>">
					<?php self::render_list_member_content( $member ); ?>
				</article>
			<?php elseif ( 'smooth_slider' === $template ) : ?>
				<article class="pp-team-card pp-team-card--smooth-slider" data-member="<?php echo esc_attr( $details ); ?>" <?php echo ! empty( $config['popup'] ) ? 'data-open-profile' : ''; ?>>
					<?php self::render_smooth_slider_member_content( $member ); ?>
				</article>
			<?php else : ?>
				<article class="pp-team-card pp-team-card--<?php echo esc_attr( $template ); ?>" data-member="<?php echo esc_attr( $details ); ?>">
					<?php self::render_member_image( $member ); ?>
					<?php self::render_member_content( $member, $config ); ?>
				</article>
			<?php endif; ?>
			<?php
		}

		return ob_get_clean();
	}

	private static function render_member_image( array $member ): void {
		if ( empty( $member['image'] ) ) {
			return;
		}
		?>
		<div class="pp-team-image">
			<img src="<?php echo esc_url( $member['image'] ); ?>" alt="<?php echo esc_attr( $member['name'] ); ?>" loading="lazy" />
		</div>
		<?php
	}

	private static function render_elementor_loop_template( array $member, int $template_id ): string {
		if ( ! $template_id || empty( $member['post_id'] ) || ! class_exists( '\Elementor\Plugin' ) ) {
			return '';
		}

		$post = get_post( absint( $member['post_id'] ) );
		if ( ! $post ) {
			return '';
		}

		$previous_post = $GLOBALS['post'] ?? null;
		$GLOBALS['post'] = $post;
		setup_postdata( $post );

		$content = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $template_id );

		wp_reset_postdata();
		if ( $previous_post instanceof WP_Post ) {
			$GLOBALS['post'] = $previous_post;
			setup_postdata( $previous_post );
		}

		if ( '' === trim( $content ) ) {
			return '';
		}

		return sprintf(
			'<article class="pp-team-card pp-team-card--elementor-loop" data-post-id="%d">%s</article>',
			absint( $member['post_id'] ),
			$content
		);
	}

	private static function render_list_member_content( array $member ): void {
		self::render_member_image( $member );
		?>
		<div class="pp-team-content">
			<h3 class="pp-team-name"><?php echo esc_html( $member['name'] ); ?></h3>
			<?php if ( $member['designation'] ) : ?>
				<p class="pp-team-designation"><?php echo esc_html( $member['designation'] ); ?></p>
			<?php endif; ?>
			<?php if ( $member['short_bio'] ) : ?>
				<p class="pp-team-bio"><?php echo esc_html( $member['short_bio'] ); ?></p>
			<?php endif; ?>
			<?php self::render_member_socials( $member ); ?>
		</div>
		<?php
	}

	private static function render_smooth_slider_member_content( array $member ): void {
		self::render_member_image( $member );
		?>
		<div class="pp-team-content">
			<h3 class="pp-team-name"><?php echo esc_html( $member['name'] ); ?></h3>
		</div>
		<?php
	}

	private static function render_member_content( array $member, array $config ): void {
		?>
		<div class="pp-team-content">
			<?php if ( $member['department'] ) : ?>
				<span class="pp-team-department"><?php echo esc_html( $member['department'] ); ?></span>
			<?php endif; ?>
			<h3 class="pp-team-name"><?php echo esc_html( $member['name'] ); ?></h3>
			<?php if ( $member['designation'] ) : ?>
				<p class="pp-team-designation"><?php echo esc_html( $member['designation'] ); ?></p>
			<?php endif; ?>
			<?php if ( $member['short_bio'] ) : ?>
				<p class="pp-team-bio"><?php echo esc_html( $member['short_bio'] ); ?></p>
			<?php endif; ?>
			<?php self::render_member_socials( $member ); ?>
			<div class="pp-team-card__footer">
				<?php if ( ! empty( $config['popup'] ) ) : ?>
					<button type="button" class="pp-team-action" data-open-profile><?php echo esc_html( $member['button_text'] ?: __( 'View Profile', 'pp-team-plugin' ) ); ?></button>
				<?php elseif ( $member['button_url'] ) : ?>
					<a class="pp-team-action" href="<?php echo esc_url( $member['button_url'] ); ?>"><?php echo esc_html( $member['button_text'] ?: __( 'View Profile', 'pp-team-plugin' ) ); ?></a>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}

	private static function render_member_socials( array $member ): void {
		if ( empty( $member['socials'] ) ) {
			return;
		}
		?>
		<div class="pp-team-socials" aria-label="<?php esc_attr_e( 'Social profile links', 'pp-team-plugin' ); ?>">
			<?php foreach ( $member['socials'] as $social ) : ?>
				<a class="pp-team-social-link pp-team-social-link--<?php echo esc_attr( $social['platform'] ); ?>" href="<?php echo esc_url( $social['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $social['label'] ); ?>">
					<?php echo self::render_social_icon( $social ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			<?php endforeach; ?>
		</div>
		<?php
	}

	private static function csv_to_array( string $value, bool $urls = false ): array {
		$items = array_filter( array_map( 'trim', explode( ',', str_replace( array( "\r\n", "\n", "\r" ), ',', $value ) ) ) );

		return $urls ? array_map( 'esc_url_raw', $items ) : array_map( 'sanitize_title', $items );
	}
}
