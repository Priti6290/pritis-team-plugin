<?php
/**
 * Plugin Name: Priti's Team Plugin
 * Description: Reusable Elementor team showcase plugin by Priti Ghosh with filters, popups, AJAX pagination, and flexible post type support.
 * Version: 1.0.0
 * Author: Priti Ghosh
 * Text Domain: pp-team-plugin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PP_TSW_VERSION', '1.0.0' );
define( 'PP_TSW_FILE', __FILE__ );
define( 'PP_TSW_PATH', plugin_dir_path( __FILE__ ) );
define( 'PP_TSW_URL', plugin_dir_url( __FILE__ ) );

final class PP_Team_Showcase_Widget_Plugin {
	private static $instance = null;
	private $widget_registered = false;
	private $acf_fields_registered = false;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	private function __construct() {
		add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );
		add_action( 'init', array( $this, 'register_team_member_post_type' ) );
		add_action( 'init', array( $this, 'migrate_legacy_ws_team_members' ), 20 );
		add_action( 'add_meta_boxes', array( $this, 'add_team_member_meta_boxes' ) );
		add_action( 'save_post_pp_team_member', array( $this, 'save_team_member_meta' ) );
		add_action( 'acf/init', array( $this, 'register_acf_fields' ) );
		add_action( 'acf/include_fields', array( $this, 'register_acf_fields' ) );
		add_filter( 'acf/settings/load_json', array( $this, 'add_acf_json_load_path' ) );
		add_filter( 'acf/settings/save_json/key=group_pp_team_member_details', array( $this, 'set_acf_json_save_path' ) );
		add_action( 'elementor/init', array( $this, 'init_elementor_widget' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );

		require_once PP_TSW_PATH . 'includes/ajax/class-pp-team-showcase-ajax.php';
		PP_Team_Showcase_Ajax::init();
	}

	public function load_textdomain() {
		load_plugin_textdomain( 'pp-team-plugin', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	}

	public function register_team_member_post_type() {
		$labels = array(
			'name'          => __( 'Team Members', 'pp-team-plugin' ),
			'singular_name' => __( 'Team Member', 'pp-team-plugin' ),
			'add_new_item'  => __( 'Add New Team Member', 'pp-team-plugin' ),
			'edit_item'     => __( 'Edit Team Member', 'pp-team-plugin' ),
		);

		register_post_type(
			'pp_team_member',
			array(
				'labels'       => $labels,
				'public'       => true,
				'show_in_rest' => true,
				'menu_icon'    => 'dashicons-groups',
				'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
				'rewrite'      => array( 'slug' => 'team-member' ),
			)
		);

		register_taxonomy(
			'pp_team_department',
			'pp_team_member',
			array(
				'label'             => __( 'Departments', 'pp-team-plugin' ),
				'hierarchical'      => true,
				'public'            => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array( 'slug' => 'team-department' ),
			)
		);
	}

	public function migrate_legacy_ws_team_members() {
		if ( get_option( 'pp_tsw_legacy_ws_team_members_migrated' ) ) {
			return;
		}

		if ( ! post_type_exists( 'ws_team_member' ) ) {
			register_post_type(
				'ws_team_member',
				array(
					'public'  => false,
					'show_ui' => false,
					'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
				)
			);
		}

		if ( ! taxonomy_exists( 'ws_team_department' ) ) {
			register_taxonomy(
				'ws_team_department',
				'ws_team_member',
				array(
					'public'       => false,
					'show_ui'      => false,
					'hierarchical' => true,
				)
			);
		}

		$legacy_posts = get_posts(
			array(
				'post_type'      => 'ws_team_member',
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'fields'         => 'ids',
			)
		);

		if ( empty( $legacy_posts ) ) {
			update_option( 'pp_tsw_legacy_ws_team_members_migrated', 1 );
			return;
		}

		foreach ( $legacy_posts as $post_id ) {
			$this->migrate_legacy_team_member_terms( (int) $post_id );
			$this->migrate_legacy_team_member_meta( (int) $post_id );

			wp_update_post(
				array(
					'ID'        => (int) $post_id,
					'post_type' => 'pp_team_member',
				)
			);
		}

		update_option( 'pp_tsw_legacy_ws_team_members_migrated', 1 );
		flush_rewrite_rules( false );
	}

	private function migrate_legacy_team_member_terms( int $post_id ): void {
		$terms = wp_get_object_terms( $post_id, 'ws_team_department' );
		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			return;
		}

		$new_term_ids = array();
		foreach ( $terms as $term ) {
			$existing = get_term_by( 'slug', $term->slug, 'pp_team_department' );
			if ( $existing ) {
				$new_term_ids[] = (int) $existing->term_id;
				continue;
			}

			$created = wp_insert_term(
				$term->name,
				'pp_team_department',
				array(
					'slug'        => $term->slug,
					'description' => $term->description,
				)
			);

			if ( ! is_wp_error( $created ) && ! empty( $created['term_id'] ) ) {
				$new_term_ids[] = (int) $created['term_id'];
			}
		}

		if ( $new_term_ids ) {
			wp_set_object_terms( $post_id, $new_term_ids, 'pp_team_department' );
		}
	}

	private function migrate_legacy_team_member_meta( int $post_id ): void {
		$meta_map = array(
			'ws_designation'   => 'pp_designation',
			'_ws_designation'  => '_pp_designation',
			'ws_experience'    => 'pp_experience',
			'_ws_experience'   => '_pp_experience',
			'ws_short_bio'     => 'pp_short_bio',
			'_ws_short_bio'    => '_pp_short_bio',
			'ws_social_links'  => 'pp_social_links',
			'_ws_social_links' => '_pp_social_links',
			'ws_button_text'   => 'pp_button_text',
			'_ws_button_text'  => '_pp_button_text',
			'ws_button_url'    => 'pp_button_url',
			'_ws_button_url'   => '_pp_button_url',
		);

		foreach ( $meta_map as $old_key => $new_key ) {
			if ( metadata_exists( 'post', $post_id, $new_key ) || ! metadata_exists( 'post', $post_id, $old_key ) ) {
				continue;
			}

			$values = get_post_meta( $post_id, $old_key, false );
			foreach ( $values as $value ) {
				add_post_meta( $post_id, $new_key, maybe_unserialize( $value ) );
			}
		}

		foreach ( get_post_custom_keys( $post_id ) ?: array() as $old_key ) {
			if ( 0 === strpos( $old_key, 'ws_social_links_' ) ) {
				$this->copy_legacy_meta_key( $post_id, $old_key, preg_replace( '/^ws_social_links_/', 'pp_social_links_', $old_key ) );
			}

			if ( 0 === strpos( $old_key, '_ws_social_links_' ) ) {
				$this->copy_legacy_meta_key( $post_id, $old_key, preg_replace( '/^_ws_social_links_/', '_pp_social_links_', $old_key ) );
			}
		}
	}

	private function copy_legacy_meta_key( int $post_id, string $old_key, string $new_key ): void {
		if ( metadata_exists( 'post', $post_id, $new_key ) || ! metadata_exists( 'post', $post_id, $old_key ) ) {
			return;
		}

		foreach ( get_post_meta( $post_id, $old_key, false ) as $value ) {
			add_post_meta( $post_id, $new_key, maybe_unserialize( $value ) );
		}
	}

	public function init_elementor_widget() {
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', array( $this, 'elementor_missing_notice' ) );
			return;
		}

		require_once PP_TSW_PATH . 'includes/widgets/class-pp-team-showcase-widget.php';

		add_action( 'elementor/elements/categories_registered', array( $this, 'register_elementor_category' ) );
		add_action( 'elementor/widgets/register', array( $this, 'register_elementor_widget' ) );
		add_action( 'elementor/widgets/widgets_registered', array( $this, 'register_elementor_widget' ) );
	}

	public function register_elementor_category( $elements_manager ) {
		$elements_manager->add_category(
			'priti-ghosh-widgets',
			array(
				'title' => __( 'Priti Ghosh Widgets', 'pp-team-plugin' ),
				'icon'  => 'fa fa-plug',
			)
		);
	}

	public function register_elementor_widget( $widgets_manager ) {
		if ( $this->widget_registered ) {
			return;
		}

		$widget = new PP_Team_Showcase_Widget();

		if ( method_exists( $widgets_manager, 'register' ) ) {
			$widgets_manager->register( $widget );
		} elseif ( method_exists( $widgets_manager, 'register_widget_type' ) ) {
			$widgets_manager->register_widget_type( $widget );
		}

		$this->widget_registered = true;
	}

	public function add_team_member_meta_boxes() {
		if ( function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		add_meta_box(
			'pp_team_member_details',
			__( 'Team Member Details', 'pp-team-plugin' ),
			array( $this, 'render_team_member_meta_box' ),
			'pp_team_member',
			'normal',
			'default'
		);
	}

	public function render_team_member_meta_box( WP_Post $post ) {
		wp_nonce_field( 'pp_team_member_meta', 'pp_team_member_meta_nonce' );

		$designation  = get_post_meta( $post->ID, '_pp_designation', true );
		$experience   = get_post_meta( $post->ID, '_pp_experience', true );
		$social_links = get_post_meta( $post->ID, '_pp_social_links', true );
		?>
		<p>
			<label for="pp_designation"><strong><?php esc_html_e( 'Designation', 'pp-team-plugin' ); ?></strong></label><br />
			<input type="text" id="pp_designation" name="pp_designation" value="<?php echo esc_attr( $designation ); ?>" class="widefat" />
		</p>
		<p>
			<label for="pp_experience"><strong><?php esc_html_e( 'Experience', 'pp-team-plugin' ); ?></strong></label><br />
			<input type="text" id="pp_experience" name="pp_experience" value="<?php echo esc_attr( $experience ); ?>" class="widefat" placeholder="<?php esc_attr_e( '8+ years', 'pp-team-plugin' ); ?>" />
		</p>
		<p>
			<label for="pp_social_links"><strong><?php esc_html_e( 'Social Links', 'pp-team-plugin' ); ?></strong></label><br />
			<textarea id="pp_social_links" name="pp_social_links" rows="4" class="widefat" placeholder="<?php esc_attr_e( 'One URL per line', 'pp-team-plugin' ); ?>"><?php echo esc_textarea( $social_links ); ?></textarea>
		</p>
		<?php
	}

	public function save_team_member_meta( $post_id ) {
		if ( ! isset( $_POST['pp_team_member_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pp_team_member_meta_nonce'] ) ), 'pp_team_member_meta' ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		update_post_meta( $post_id, '_pp_designation', sanitize_text_field( wp_unslash( $_POST['pp_designation'] ?? '' ) ) );
		update_post_meta( $post_id, '_pp_experience', sanitize_text_field( wp_unslash( $_POST['pp_experience'] ?? '' ) ) );
		update_post_meta( $post_id, '_pp_social_links', sanitize_textarea_field( wp_unslash( $_POST['pp_social_links'] ?? '' ) ) );
	}

	public function register_acf_fields() {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		if ( $this->acf_fields_registered ) {
			return;
		}

		acf_add_local_field_group( $this->get_acf_field_group() );
		$this->acf_fields_registered = true;
	}

	public function add_acf_json_load_path( $paths ) {
		$paths[] = PP_TSW_PATH . 'acf-json';

		return $paths;
	}

	public function set_acf_json_save_path() {
		return PP_TSW_PATH . 'acf-json';
	}

	private function get_acf_field_group() {
		return array(
				'key'                   => 'group_pp_team_member_details',
				'title'                 => __( 'Team Member Details', 'pp-team-plugin' ),
				'fields'                => array(
					array(
						'key'           => 'field_pp_team_designation',
						'label'         => __( 'Designation', 'pp-team-plugin' ),
						'name'          => 'pp_designation',
						'type'          => 'text',
						'instructions'  => __( 'Example: Frontend Lead', 'pp-team-plugin' ),
						'wrapper'       => array( 'width' => '50' ),
					),
					array(
						'key'           => 'field_pp_team_experience',
						'label'         => __( 'Experience', 'pp-team-plugin' ),
						'name'          => 'pp_experience',
						'type'          => 'text',
						'instructions'  => __( 'Example: 7+ years', 'pp-team-plugin' ),
						'wrapper'       => array( 'width' => '50' ),
					),
					array(
						'key'          => 'field_pp_team_short_bio',
						'label'        => __( 'Short Bio', 'pp-team-plugin' ),
						'name'         => 'pp_short_bio',
						'type'         => 'textarea',
						'rows'         => 4,
						'new_lines'    => 'br',
					),
					array(
						'key'          => 'field_pp_team_social_links',
						'label'        => __( 'Social Links', 'pp-team-plugin' ),
						'name'         => 'pp_social_links',
						'type'         => 'repeater',
						'instructions' => __( 'Choose a platform and add the profile URL.', 'pp-team-plugin' ),
						'layout'       => 'table',
						'button_label' => __( 'Add Social Link', 'pp-team-plugin' ),
						'min'          => 0,
						'max'          => 8,
						'sub_fields'   => array(
							array(
								'key'           => 'field_pp_team_social_platform',
								'label'         => __( 'Platform', 'pp-team-plugin' ),
								'name'          => 'platform',
								'type'          => 'select',
								'choices'       => array(
									'linkedin'  => 'LinkedIn',
									'twitter'   => 'X / Twitter',
									'facebook'  => 'Facebook',
									'instagram' => 'Instagram',
									'github'    => 'GitHub',
									'dribbble'  => 'Dribbble',
									'behance'   => 'Behance',
									'youtube'   => 'YouTube',
									'website'   => 'Website',
								),
								'default_value' => 'linkedin',
								'return_format' => 'value',
								'wrapper'       => array( 'width' => '35' ),
							),
							array(
								'key'         => 'field_pp_team_social_url',
								'label'       => __( 'Profile URL', 'pp-team-plugin' ),
								'name'        => 'url',
								'type'        => 'url',
								'placeholder' => 'https://example.com/profile',
								'wrapper'     => array( 'width' => '40' ),
							),
							array(
								'key'           => 'field_pp_team_social_custom_icon',
								'label'         => __( 'Custom Icon', 'pp-team-plugin' ),
								'name'          => 'custom_icon',
								'type'          => 'image',
								'instructions'  => __( 'Optional. Uploading an icon overrides the Font Awesome platform icon.', 'pp-team-plugin' ),
								'return_format' => 'url',
								'preview_size'  => 'thumbnail',
								'library'       => 'all',
								'wrapper'       => array( 'width' => '25' ),
							),
						),
					),
					array(
						'key'          => 'field_pp_team_button_text',
						'label'        => __( 'Button Text', 'pp-team-plugin' ),
						'name'         => 'pp_button_text',
						'type'         => 'text',
						'default_value'=> __( 'View Profile', 'pp-team-plugin' ),
						'wrapper'      => array( 'width' => '50' ),
					),
					array(
						'key'          => 'field_pp_team_button_url',
						'label'        => __( 'Button URL', 'pp-team-plugin' ),
						'name'         => 'pp_button_url',
						'type'         => 'url',
						'wrapper'      => array( 'width' => '50' ),
					),
				),
				'location'              => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => 'pp_team_member',
						),
					),
				),
				'menu_order'            => 0,
				'position'              => 'normal',
				'style'                 => 'default',
				'label_placement'       => 'top',
				'instruction_placement' => 'label',
				'hide_on_screen'        => '',
				'show_in_rest'          => 0,
				'active'                => true,
		);
	}

	public function seed_dummy_team_members() {
		if ( get_option( 'pp_tsw_dummy_members_seeded' ) ) {
			return;
		}

		$members = array(
			array(
				'name'        => 'Aarav Mehta',
				'designation' => 'Project Manager',
				'department'  => 'Management',
				'experience'  => '9+ years',
				'bio'         => 'Coordinates delivery plans, client communication, and cross-functional project execution.',
				'socials'     => "https://www.linkedin.com/\nhttps://twitter.com/",
			),
			array(
				'name'        => 'Priya Shah',
				'designation' => 'Frontend Lead',
				'department'  => 'Development',
				'experience'  => '7+ years',
				'bio'         => 'Builds accessible, responsive interfaces with a focus on Elementor and WordPress experiences.',
				'socials'     => "https://www.linkedin.com/\nhttps://github.com/",
			),
			array(
				'name'        => 'Rohan Das',
				'designation' => 'Backend Developer',
				'department'  => 'Development',
				'experience'  => '6+ years',
				'bio'         => 'Develops secure WordPress plugins, REST APIs, AJAX flows, and reusable backend systems.',
				'socials'     => "https://www.linkedin.com/\nhttps://github.com/",
			),
			array(
				'name'        => 'Neha Kapoor',
				'designation' => 'UI/UX Designer',
				'department'  => 'Design',
				'experience'  => '5+ years',
				'bio'         => 'Designs clean website sections, design systems, wireframes, and conversion-focused layouts.',
				'socials'     => "https://www.linkedin.com/\nhttps://dribbble.com/",
			),
			array(
				'name'        => 'Imran Khan',
				'designation' => 'QA Engineer',
				'department'  => 'Quality Assurance',
				'experience'  => '4+ years',
				'bio'         => 'Tests responsive behavior, browser compatibility, Elementor widgets, and release workflows.',
				'socials'     => "https://www.linkedin.com/",
			),
			array(
				'name'        => 'Ananya Roy',
				'designation' => 'Digital Marketing Strategist',
				'department'  => 'Marketing',
				'experience'  => '6+ years',
				'bio'         => 'Plans SEO, paid media, content strategy, and analytics-backed campaign improvements.',
				'socials'     => "https://www.linkedin.com/\nhttps://twitter.com/",
			),
			array(
				'name'        => 'Vikram Sinha',
				'designation' => 'WordPress Developer',
				'department'  => 'Development',
				'experience'  => '8+ years',
				'bio'         => 'Creates custom themes, Elementor widgets, WooCommerce customizations, and plugin integrations.',
				'socials'     => "https://www.linkedin.com/\nhttps://github.com/",
			),
			array(
				'name'        => 'Sara Fernandes',
				'designation' => 'Brand Designer',
				'department'  => 'Design',
				'experience'  => '5+ years',
				'bio'         => 'Shapes visual identities, campaign assets, presentation systems, and polished brand touchpoints.',
				'socials'     => "https://www.linkedin.com/\nhttps://dribbble.com/",
			),
			array(
				'name'        => 'Kabir Malhotra',
				'designation' => 'DevOps Engineer',
				'department'  => 'Infrastructure',
				'experience'  => '7+ years',
				'bio'         => 'Maintains deployments, backups, performance monitoring, and stable hosting environments.',
				'socials'     => "https://www.linkedin.com/\nhttps://github.com/",
			),
			array(
				'name'        => 'Meera Iyer',
				'designation' => 'Content Lead',
				'department'  => 'Marketing',
				'experience'  => '6+ years',
				'bio'         => 'Leads website copy, editorial calendars, case studies, and conversion-focused messaging.',
				'socials'     => "https://www.linkedin.com/",
			),
		);

		foreach ( $members as $member ) {
			$existing = get_page_by_title( $member['name'], OBJECT, 'pp_team_member' );
			if ( $existing ) {
				continue;
			}

			$post_id = wp_insert_post(
				array(
					'post_type'    => 'pp_team_member',
					'post_status'  => 'publish',
					'post_title'   => $member['name'],
					'post_excerpt' => $member['bio'],
					'post_content' => $member['bio'],
				)
			);

			if ( is_wp_error( $post_id ) || ! $post_id ) {
				continue;
			}

			wp_set_object_terms( $post_id, $member['department'], 'pp_team_department' );
			update_post_meta( $post_id, '_pp_designation', $member['designation'] );
			update_post_meta( $post_id, '_pp_experience', $member['experience'] );
			update_post_meta( $post_id, '_pp_social_links', $member['socials'] );
			update_post_meta( $post_id, 'pp_designation', $member['designation'] );
			update_post_meta( $post_id, 'pp_experience', $member['experience'] );
			update_post_meta( $post_id, 'pp_short_bio', $member['bio'] );
			update_post_meta( $post_id, 'pp_social_links', $this->format_dummy_social_links_for_acf( $member['socials'] ) );
			update_post_meta( $post_id, 'pp_button_text', 'View Profile' );
		}

		update_option( 'pp_tsw_dummy_members_seeded', 1 );
	}

	private function format_dummy_social_links_for_acf( $links ) {
		$rows = array();
		$urls = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $links ) ) );

		foreach ( $urls as $url ) {
			$platform = 'website';

			if ( false !== strpos( $url, 'linkedin.com' ) ) {
				$platform = 'linkedin';
			} elseif ( false !== strpos( $url, 'twitter.com' ) || false !== strpos( $url, 'x.com' ) ) {
				$platform = 'twitter';
			} elseif ( false !== strpos( $url, 'github.com' ) ) {
				$platform = 'github';
			} elseif ( false !== strpos( $url, 'dribbble.com' ) ) {
				$platform = 'dribbble';
			}

			$rows[] = array(
				'platform' => $platform,
				'url'      => esc_url_raw( $url ),
			);
		}

		return $rows;
	}

	public function register_assets() {
		if ( defined( 'ELEMENTOR_ASSETS_URL' ) ) {
			wp_register_style(
				'pp-team-font-awesome',
				ELEMENTOR_ASSETS_URL . 'lib/font-awesome/css/all.min.css',
				array(),
				PP_TSW_VERSION
			);
		}

		wp_register_style(
			'pp-team-showcase',
			PP_TSW_URL . 'assets/css/pp-team-showcase.css',
			defined( 'ELEMENTOR_ASSETS_URL' ) ? array( 'pp-team-font-awesome' ) : array(),
			PP_TSW_VERSION
		);

		wp_register_script(
			'pp-team-showcase',
			PP_TSW_URL . 'assets/js/pp-team-showcase.js',
			array(),
			PP_TSW_VERSION,
			true
		);

		wp_localize_script(
			'pp-team-showcase',
			'PPTeamShowcase',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'pp_team_showcase_nonce' ),
				'i18n'    => array(
					'loading' => __( 'Loading team members...', 'pp-team-plugin' ),
					'empty'   => __( 'No team members found.', 'pp-team-plugin' ),
				),
			)
		);
	}

	public function elementor_missing_notice() {
		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			esc_html__( "Priti's Team Plugin requires Elementor to be installed and active.", 'pp-team-plugin' )
		);
	}
}

register_activation_hook(
	__FILE__,
	static function () {
		$plugin = PP_Team_Showcase_Widget_Plugin::instance();
		$plugin->register_team_member_post_type();
		$plugin->migrate_legacy_ws_team_members();
		$plugin->seed_dummy_team_members();
		flush_rewrite_rules();
	}
);

register_deactivation_hook(
	__FILE__,
	static function () {
		flush_rewrite_rules();
	}
);

PP_Team_Showcase_Widget_Plugin::instance();
