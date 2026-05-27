<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

class PP_Team_Showcase_Widget extends Widget_Base {
	public function get_name(): string {
		return 'pp_team_showcase';
	}

	public function get_title(): string {
		return __( "Priti's Team Showcase", 'pp-team-plugin' );
	}

	public function get_icon(): string {
		return 'eicon-person';
	}

	public function get_categories(): array {
		return array( 'priti-ghosh-widgets', 'general' );
	}

	public function get_style_depends(): array {
		return array( 'pp-team-showcase' );
	}

	public function get_script_depends(): array {
		return array( 'pp-team-showcase' );
	}

	protected function register_controls(): void {
		$this->register_content_controls();
		$this->register_layout_controls();
		$this->register_style_controls();
	}

	private function register_content_controls(): void {
		$this->start_controls_section(
			'section_content',
			array( 'label' => __( 'Content Source', 'pp-team-plugin' ) )
		);

		$this->add_control(
			'data_source',
			array(
				'label'   => __( 'Data Source', 'pp-team-plugin' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'repeater',
				'options' => array(
					'repeater' => __( 'Widget Repeater', 'pp-team-plugin' ),
					'cpt'      => __( 'Any Post Type', 'pp-team-plugin' ),
				),
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'name',
			array(
				'label'       => __( 'Name', 'pp-team-plugin' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Alex Morgan', 'pp-team-plugin' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'designation',
			array(
				'label'   => __( 'Designation', 'pp-team-plugin' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Creative Director', 'pp-team-plugin' ),
			)
		);

		$repeater->add_control(
			'department',
			array(
				'label'   => __( 'Department', 'pp-team-plugin' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Design', 'pp-team-plugin' ),
			)
		);

		$repeater->add_control(
			'short_bio',
			array(
				'label'   => __( 'Short Bio', 'pp-team-plugin' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => __( 'Leads brand systems and digital product experiences.', 'pp-team-plugin' ),
			)
		);

		$repeater->add_control(
			'profile_image',
			array(
				'label' => __( 'Profile Image', 'pp-team-plugin' ),
				'type'  => Controls_Manager::MEDIA,
			)
		);

		$repeater->add_control(
			'experience',
			array(
				'label'   => __( 'Experience', 'pp-team-plugin' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( '8+ years', 'pp-team-plugin' ),
			)
		);

		$repeater->add_control(
			'social_links',
			array(
				'label'       => __( 'Social Links', 'pp-team-plugin' ),
				'type'        => Controls_Manager::TEXTAREA,
				'description' => __( 'Add one URL per line.', 'pp-team-plugin' ),
			)
		);

		$repeater->add_control(
			'button_text',
			array(
				'label'   => __( 'Button Text', 'pp-team-plugin' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'View Profile', 'pp-team-plugin' ),
			)
		);

		$repeater->add_control(
			'button_url',
			array(
				'label'       => __( 'Button URL', 'pp-team-plugin' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => 'https://example.com',
			)
		);

		$this->add_control(
			'members',
			array(
				'label'       => __( 'Members', 'pp-team-plugin' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ name }}}',
				'condition'   => array( 'data_source' => 'repeater' ),
				'default'     => array(
					array(
						'name'        => __( 'Alex Morgan', 'pp-team-plugin' ),
						'designation' => __( 'Creative Director', 'pp-team-plugin' ),
						'department'  => __( 'Design', 'pp-team-plugin' ),
					),
					array(
						'name'        => __( 'Priya Shah', 'pp-team-plugin' ),
						'designation' => __( 'Frontend Lead', 'pp-team-plugin' ),
						'department'  => __( 'Development', 'pp-team-plugin' ),
					),
				),
			)
		);

		$this->add_control(
			'post_type',
			array(
				'label'       => __( 'Post Type', 'pp-team-plugin' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'pp_team_member',
				'options'     => $this->get_post_type_options(),
				'condition'   => array( 'data_source' => 'cpt' ),
			)
		);

		$this->add_control(
			'taxonomy_slug',
			array(
				'label'       => __( 'Filter Taxonomy', 'pp-team-plugin' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'pp_team_department',
				'description' => __( 'Taxonomy slug used for department/category filters. Example: category, product_cat, pp_team_department.', 'pp-team-plugin' ),
				'condition'   => array( 'data_source' => 'cpt' ),
			)
		);

		$this->add_control(
			'department_terms',
			array(
				'label'       => __( 'Filter Terms', 'pp-team-plugin' ),
				'type'        => Controls_Manager::TEXT,
				'description' => __( 'Optional comma-separated term slugs. Leave blank to show all terms from the selected taxonomy.', 'pp-team-plugin' ),
				'condition'   => array( 'data_source' => 'cpt' ),
			)
		);

		$this->add_control(
			'sorting_heading',
			array(
				'label'     => __( 'Sorting', 'pp-team-plugin' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'order_by',
			array(
				'label'   => __( 'Order By', 'pp-team-plugin' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'date',
				'options' => array(
					'date'       => __( 'Date', 'pp-team-plugin' ),
					'title'      => __( 'Title / Name', 'pp-team-plugin' ),
					'menu_order' => __( 'Menu Order', 'pp-team-plugin' ),
					'modified'   => __( 'Modified Date', 'pp-team-plugin' ),
				),
			)
		);

		$this->add_control(
			'order',
			array(
				'label'   => __( 'Order', 'pp-team-plugin' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'DESC',
				'options' => array(
					'ASC'  => __( 'Ascending', 'pp-team-plugin' ),
					'DESC' => __( 'Descending', 'pp-team-plugin' ),
				),
			)
		);

		$this->add_control(
			'field_mapping_heading',
			array(
				'label'     => __( 'Post Type Field Mapping', 'pp-team-plugin' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition'   => array( 'data_source' => 'cpt' ),
			)
		);

		$this->add_control(
			'designation_field',
			array(
				'label'       => __( 'Designation/Subtitle Field', 'pp-team-plugin' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'pp_designation',
				'description' => __( 'ACF/meta field name. Leave blank to hide designation/subtitle.', 'pp-team-plugin' ),
				'condition'   => array( 'data_source' => 'cpt' ),
			)
		);

		$this->add_control(
			'experience_field',
			array(
				'label'       => __( 'Experience Field', 'pp-team-plugin' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'pp_experience',
				'description' => __( 'ACF/meta field name used in the popup.', 'pp-team-plugin' ),
				'condition'   => array( 'data_source' => 'cpt' ),
			)
		);

		$this->add_control(
			'short_bio_field',
			array(
				'label'       => __( 'Short Bio Field', 'pp-team-plugin' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'pp_short_bio',
				'description' => __( 'ACF/meta field name. If empty or missing, excerpt/content will be used.', 'pp-team-plugin' ),
				'condition'   => array( 'data_source' => 'cpt' ),
			)
		);

		$this->add_control(
			'social_links_field',
			array(
				'label'       => __( 'Social Links Field', 'pp-team-plugin' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'pp_social_links',
				'description' => __( 'ACF/meta field name. Supports the plugin repeater format or newline/comma separated URLs.', 'pp-team-plugin' ),
				'condition'   => array( 'data_source' => 'cpt' ),
			)
		);

		$this->add_control(
			'button_text_field',
			array(
				'label'       => __( 'Button Text Field', 'pp-team-plugin' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'pp_button_text',
				'description' => __( 'ACF/meta field name. Defaults to View Profile.', 'pp-team-plugin' ),
				'condition'   => array( 'data_source' => 'cpt' ),
			)
		);

		$this->add_control(
			'button_url_field',
			array(
				'label'       => __( 'Button URL Field', 'pp-team-plugin' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'pp_button_url',
				'description' => __( 'ACF/meta field name. If empty or missing, permalink will be used.', 'pp-team-plugin' ),
				'condition'   => array( 'data_source' => 'cpt' ),
			)
		);

		$this->end_controls_section();
	}

	private function register_layout_controls(): void {
		$this->start_controls_section(
			'section_layout',
			array( 'label' => __( 'Layout', 'pp-team-plugin' ) )
		);

		$this->add_responsive_control(
			'grid_columns',
			array(
				'label'          => __( 'Grid Columns', 'pp-team-plugin' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '4',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options'        => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
				),
				'selectors'      => array(
					'{{WRAPPER}} .pp-team-grid' => '--pp-team-columns: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'grid_gap',
			array(
				'label'      => __( 'Grid Gap', 'pp-team-plugin' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 120 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-grid' => '--pp-team-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'card_template',
			array(
				'label'   => __( 'Card Template', 'pp-team-plugin' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'classic',
				'options' => array(
					'classic' => __( 'Template 1 - Current', 'pp-team-plugin' ),
					'flip'    => __( 'Template 2 - Flip Card', 'pp-team-plugin' ),
					'circle'  => __( 'Template 3 - Circle Reveal', 'pp-team-plugin' ),
					'list'    => __( 'Template 4 - List Layout', 'pp-team-plugin' ),
					'alternate_list' => __( 'Template 5 - Alternate List', 'pp-team-plugin' ),
					'slider'  => __( 'Template 6 - Slider Cards', 'pp-team-plugin' ),
					'smooth_slider' => __( 'Template 7 - Smooth Auto Slider', 'pp-team-plugin' ),
					'elementor_loop' => __( 'Elementor Loop Template', 'pp-team-plugin' ),
				),
			)
		);

		$this->add_control(
			'elementor_loop_template_id',
			array(
				'label'       => __( 'Choose Elementor Template', 'pp-team-plugin' ),
				'type'        => Controls_Manager::SELECT2,
				'label_block' => true,
				'options'     => $this->get_elementor_template_options(),
				'description' => __( 'Select a saved Elementor Loop Item or template. This option works with Any Post Type source.', 'pp-team-plugin' ),
				'condition'   => array(
					'data_source'   => 'cpt',
					'card_template' => 'elementor_loop',
				),
			)
		);

		$this->add_control(
			'slider_controls_heading',
			array(
				'label'     => __( 'Template 6 Slider Controls', 'pp-team-plugin' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => array( 'card_template' => 'slider' ),
			)
		);

		$this->add_control(
			'slider_navigation',
			array(
				'label'        => __( 'Navigation Arrows', 'pp-team-plugin' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'pp-team-plugin' ),
				'label_off'    => __( 'Hide', 'pp-team-plugin' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'card_template' => 'slider' ),
			)
		);

		$this->add_control(
			'slider_prev_icon',
			array(
				'label'       => __( 'Custom Previous SVG/Icon', 'pp-team-plugin' ),
				'type'        => Controls_Manager::MEDIA,
				'description' => __( 'Upload an SVG or image to replace the default previous arrow.', 'pp-team-plugin' ),
				'condition'   => array(
					'card_template'     => 'slider',
					'slider_navigation' => 'yes',
				),
			)
		);

		$this->add_control(
			'slider_next_icon',
			array(
				'label'       => __( 'Custom Next SVG/Icon', 'pp-team-plugin' ),
				'type'        => Controls_Manager::MEDIA,
				'description' => __( 'Upload an SVG or image to replace the default next arrow.', 'pp-team-plugin' ),
				'condition'   => array(
					'card_template'     => 'slider',
					'slider_navigation' => 'yes',
				),
			)
		);

		$this->add_control(
			'slider_pagination',
			array(
				'label'        => __( 'Pagination Dots', 'pp-team-plugin' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'pp-team-plugin' ),
				'label_off'    => __( 'Hide', 'pp-team-plugin' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'card_template' => 'slider' ),
			)
		);

		$this->add_control(
			'slider_progressbar',
			array(
				'label'        => __( 'Progress Bar', 'pp-team-plugin' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'pp-team-plugin' ),
				'label_off'    => __( 'Hide', 'pp-team-plugin' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => array( 'card_template' => 'slider' ),
			)
		);

		$this->add_control(
			'slider_autoplay',
			array(
				'label'        => __( 'Autoplay', 'pp-team-plugin' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'On', 'pp-team-plugin' ),
				'label_off'    => __( 'Off', 'pp-team-plugin' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => array( 'card_template' => 'slider' ),
			)
		);

		$this->add_control(
			'slider_autoplay_delay',
			array(
				'label'     => __( 'Autoplay Delay (ms)', 'pp-team-plugin' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 1000,
				'max'       => 12000,
				'step'      => 250,
				'default'   => 3000,
				'condition' => array(
					'card_template'    => 'slider',
					'slider_autoplay' => 'yes',
				),
			)
		);

		$this->add_control(
			'slider_pause_on_hover',
			array(
				'label'        => __( 'Pause On Hover', 'pp-team-plugin' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'pp-team-plugin' ),
				'label_off'    => __( 'No', 'pp-team-plugin' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array(
					'card_template'    => 'slider',
					'slider_autoplay' => 'yes',
				),
			)
		);

		$this->add_control(
			'smooth_slider_heading',
			array(
				'label'     => __( 'Template 7 Smooth Slider', 'pp-team-plugin' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => array( 'card_template' => 'smooth_slider' ),
			)
		);

		$this->add_control(
			'smooth_slider_speed',
			array(
				'label'       => __( 'Auto Slide Speed', 'pp-team-plugin' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => array( 'px' ),
				'range'       => array(
					'px' => array(
						'min'  => 10,
						'max'  => 120,
						'step' => 5,
					),
				),
				'default'     => array(
					'size' => 35,
					'unit' => 'px',
				),
				'description' => __( 'Pixels per second. Lower values move more slowly.', 'pp-team-plugin' ),
				'condition'   => array( 'card_template' => 'smooth_slider' ),
			)
		);

		$this->add_responsive_control(
			'smooth_slider_slides_to_show',
			array(
				'label'          => __( 'Slides To Show', 'pp-team-plugin' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '5',
				'tablet_default' => '3',
				'mobile_default' => '1',
				'options'        => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
					'5' => '5',
					'6' => '6',
				),
				'selectors'      => array(
					'{{WRAPPER}} .pp-team-template-smooth_slider .pp-team-grid' => '--pp-team-smooth-slides: {{VALUE}};',
				),
				'condition'      => array( 'card_template' => 'smooth_slider' ),
			)
		);

		$this->add_control(
			'smooth_slider_pause_on_hover',
			array(
				'label'        => __( 'Pause On Hover', 'pp-team-plugin' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'pp-team-plugin' ),
				'label_off'    => __( 'No', 'pp-team-plugin' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'card_template' => 'smooth_slider' ),
			)
		);

		$this->add_responsive_control(
			'card_alignment',
			array(
				'label'     => __( 'Card Alignment', 'pp-team-plugin' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array( 'title' => __( 'Left', 'pp-team-plugin' ), 'icon' => 'eicon-text-align-left' ),
					'center' => array( 'title' => __( 'Center', 'pp-team-plugin' ), 'icon' => 'eicon-text-align-center' ),
					'right'  => array( 'title' => __( 'Right', 'pp-team-plugin' ), 'icon' => 'eicon-text-align-right' ),
				),
				'default'   => 'center',
				'selectors' => array(
					'{{WRAPPER}} .pp-team-card' => 'text-align: {{VALUE}}; --pp-team-align: {{VALUE}};',
					'{{WRAPPER}} .pp-team-card__footer' => 'justify-content: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_height',
			array(
				'label'      => __( 'Card Min Height', 'pp-team-plugin' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array( 'px' => array( 'min' => 180, 'max' => 700 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-card' => 'min-height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'list_layout_heading',
			array(
				'label'     => __( 'Template 4 List Layout', 'pp-team-plugin' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => array( 'card_template' => array( 'list', 'alternate_list' ) ),
			)
		);

		$this->add_responsive_control(
			'list_vertical_alignment',
			array(
				'label'     => __( 'Image / Content Vertical Align', 'pp-team-plugin' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array( 'title' => __( 'Top', 'pp-team-plugin' ), 'icon' => 'eicon-v-align-top' ),
					'center'     => array( 'title' => __( 'Middle', 'pp-team-plugin' ), 'icon' => 'eicon-v-align-middle' ),
					'flex-end'   => array( 'title' => __( 'Bottom', 'pp-team-plugin' ), 'icon' => 'eicon-v-align-bottom' ),
				),
				'default'   => 'flex-start',
				'condition' => array( 'card_template' => array( 'list', 'alternate_list' ) ),
				'selectors' => array(
					'{{WRAPPER}} .pp-team-card--list, {{WRAPPER}} .pp-team-card--alternate-list' => 'align-items: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'list_content_alignment',
			array(
				'label'     => __( 'List Content Text Align', 'pp-team-plugin' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array( 'title' => __( 'Left', 'pp-team-plugin' ), 'icon' => 'eicon-text-align-left' ),
					'center' => array( 'title' => __( 'Center', 'pp-team-plugin' ), 'icon' => 'eicon-text-align-center' ),
					'right'  => array( 'title' => __( 'Right', 'pp-team-plugin' ), 'icon' => 'eicon-text-align-right' ),
				),
				'default'   => 'left',
				'condition' => array( 'card_template' => array( 'list', 'alternate_list' ) ),
				'selectors' => array(
					'{{WRAPPER}} .pp-team-card--list, {{WRAPPER}} .pp-team-card--alternate-list' => 'text-align: {{VALUE}}; --pp-team-align: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'list_gap',
			array(
				'label'      => __( 'Image / Content Gap', 'pp-team-plugin' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 120 ) ),
				'condition'  => array( 'card_template' => array( 'list', 'alternate_list' ) ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-card--list, {{WRAPPER}} .pp-team-card--alternate-list' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'image_position',
			array(
				'label'   => __( 'Image Position', 'pp-team-plugin' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'top',
				'options' => array(
					'top'  => __( 'Top', 'pp-team-plugin' ),
					'left' => __( 'Left', 'pp-team-plugin' ),
				),
			)
		);

		$this->add_control(
			'image_grayscale',
			array(
				'label'        => __( 'Image Grayscale', 'pp-team-plugin' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'On', 'pp-team-plugin' ),
				'label_off'    => __( 'Off', 'pp-team-plugin' ),
				'return_value' => 'yes',
				'default'      => '',
				'selectors'    => array(
					'{{WRAPPER}} .pp-team-image img' => 'filter: grayscale(1);',
				),
			)
		);

		$this->add_control(
			'image_grayscale_hover_color',
			array(
				'label'        => __( 'Restore Color On Hover', 'pp-team-plugin' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'On', 'pp-team-plugin' ),
				'label_off'    => __( 'Off', 'pp-team-plugin' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => array( 'image_grayscale' => 'yes' ),
				'selectors'    => array(
					'{{WRAPPER}} .pp-team-card:hover .pp-team-image img' => 'filter: grayscale(0);',
				),
			)
		);

		$this->add_control(
			'enable_popup',
			array(
				'label'        => __( 'Popup Details', 'pp-team-plugin' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'On', 'pp-team-plugin' ),
				'label_off'    => __( 'Off', 'pp-team-plugin' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'enable_ajax',
			array(
				'label'        => __( 'AJAX Filtering / Pagination', 'pp-team-plugin' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'On', 'pp-team-plugin' ),
				'label_off'    => __( 'Off', 'pp-team-plugin' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => __( 'Turn this off to render the full list without AJAX filters, search, load more, or pagination.', 'pp-team-plugin' ),
			)
		);

		$this->add_control(
			'items_per_page',
			array(
				'label'     => __( 'Items Per Page', 'pp-team-plugin' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 1,
				'max'       => 24,
				'step'      => 1,
				'default'   => 8,
				'condition' => array( 'enable_ajax' => 'yes' ),
			)
		);

		$this->add_control(
			'pagination_type',
			array(
				'label'       => __( 'Grid Pagination', 'pp-team-plugin' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'load_more',
				'options'     => array(
					'none'      => __( 'None', 'pp-team-plugin' ),
					'load_more' => __( 'Load More Button', 'pp-team-plugin' ),
					'numbers'   => __( 'Numbered Pagination', 'pp-team-plugin' ),
				),
				'description' => __( 'Applies to grid/list templates when AJAX is enabled.', 'pp-team-plugin' ),
				'condition'   => array( 'enable_ajax' => 'yes' ),
			)
		);

		$this->add_control(
			'load_more_text',
			array(
				'label'     => __( 'Load More Text', 'pp-team-plugin' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Load More', 'pp-team-plugin' ),
				'condition' => array(
					'enable_ajax'     => 'yes',
					'pagination_type' => 'load_more',
				),
			)
		);

		$this->add_control(
			'enable_search',
			array(
				'label'        => __( 'Show Search Field', 'pp-team-plugin' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'pp-team-plugin' ),
				'label_off'    => __( 'Hide', 'pp-team-plugin' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'enable_ajax' => 'yes' ),
			)
		);

		$this->add_control(
			'enable_theme_toggle',
			array(
				'label'        => __( 'Show Mode Toggle', 'pp-team-plugin' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'pp-team-plugin' ),
				'label_off'    => __( 'Hide', 'pp-team-plugin' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => __( 'Show or hide the light/dark mode switch on the frontend toolbar.', 'pp-team-plugin' ),
			)
		);

		$this->add_control(
			'default_theme_mode',
			array(
				'label'     => __( 'Default Theme', 'pp-team-plugin' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'light',
				'options'   => array(
					'light' => __( 'Light', 'pp-team-plugin' ),
					'dark'  => __( 'Dark', 'pp-team-plugin' ),
				),
				'condition' => array( 'enable_theme_toggle' => 'yes' ),
			)
		);

		$this->add_control(
			'enable_department_filter',
			array(
				'label'        => __( 'Show Department Filter', 'pp-team-plugin' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'pp-team-plugin' ),
				'label_off'    => __( 'Hide', 'pp-team-plugin' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'enable_ajax' => 'yes' ),
			)
		);

		$this->add_control(
			'department_filter_view',
			array(
				'label'   => __( 'Department Filter View', 'pp-team-plugin' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'buttons',
				'options' => array(
					'buttons'  => __( 'Buttons', 'pp-team-plugin' ),
					'dropdown' => __( 'Dropdown', 'pp-team-plugin' ),
				),
				'condition' => array(
					'enable_ajax'             => 'yes',
					'enable_department_filter' => 'yes',
				),
			)
		);

		$this->end_controls_section();
	}

	private function get_post_type_options(): array {
		$options    = array();
		$post_types = get_post_types(
			array(
				'public'  => true,
				'show_ui' => true,
			),
			'objects'
		);

		foreach ( $post_types as $post_type ) {
			$options[ $post_type->name ] = $post_type->labels->singular_name ?: $post_type->label;
		}

		if ( ! isset( $options['pp_team_member'] ) ) {
			$options['pp_team_member'] = __( 'Team Member', 'pp-team-plugin' );
		}

		return $options;
	}

	private function get_elementor_template_options(): array {
		$options = array(
			'' => __( 'Select a template', 'pp-team-plugin' ),
		);

		$templates = get_posts(
			array(
				'post_type'      => 'elementor_library',
				'post_status'    => 'publish',
				'posts_per_page' => 200,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		);

		foreach ( $templates as $template ) {
			$type = get_post_meta( $template->ID, '_elementor_template_type', true );
			$label = $type ? sprintf( '%s (%s)', $template->post_title, $type ) : $template->post_title;
			$options[ $template->ID ] = $label;
		}

		return $options;
	}

	private function register_style_controls(): void {
		$this->start_controls_section(
			'section_card_style',
			array(
				'label' => __( 'Card', 'pp-team-plugin' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'card_background',
			array(
				'label'     => __( 'Card Background', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .pp-team-card' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'border_radius',
			array(
				'label'      => __( 'Border Radius', 'pp-team-plugin' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'default'    => array( 'size' => 14, 'unit' => 'px' ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-card, {{WRAPPER}} .pp-team-image img' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_padding',
			array(
				'label'      => __( 'Card Padding', 'pp-team-plugin' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_margin',
			array(
				'label'      => __( 'Card Margin', 'pp-team-plugin' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-card' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'card_border',
				'selector' => '{{WRAPPER}} .pp-team-card',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'card_box_shadow',
				'label'    => __( 'Box Shadow', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-card',
			)
		);

		$this->add_control(
			'list_card_style_heading',
			array(
				'label'     => __( 'List Template Card', 'pp-team-plugin' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => array( 'card_template' => array( 'list', 'alternate_list' ) ),
			)
		);

		$this->add_responsive_control(
			'list_item_gap',
			array(
				'label'      => __( 'Gap Between List Items', 'pp-team-plugin' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 140 ) ),
				'default'    => array( 'size' => 32, 'unit' => 'px' ),
				'condition'  => array( 'card_template' => array( 'list', 'alternate_list' ) ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-grid' => '--pp-team-list-item-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'list_image_full_height',
			array(
				'label'        => __( 'Image Full Card Height', 'pp-team-plugin' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'pp-team-plugin' ),
				'label_off'    => __( 'No', 'pp-team-plugin' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'card_template' => array( 'list', 'alternate_list' ) ),
				'selectors'    => array(
					'{{WRAPPER}} .pp-team-card--list .pp-team-image, {{WRAPPER}} .pp-team-card--alternate-list .pp-team-image' => 'height: 100%; min-height: 100%; aspect-ratio: auto; align-self: stretch;',
					'{{WRAPPER}} .pp-team-card--list .pp-team-image img, {{WRAPPER}} .pp-team-card--alternate-list .pp-team-image img' => 'height: 100%;',
				),
			)
		);

		$this->add_control(
			'list_divider',
			array(
				'label'        => __( 'Show Divider', 'pp-team-plugin' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'pp-team-plugin' ),
				'label_off'    => __( 'Hide', 'pp-team-plugin' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => array( 'card_template' => array( 'list', 'alternate_list' ) ),
				'selectors'    => array(
					'{{WRAPPER}} .pp-team-card--list, {{WRAPPER}} .pp-team-card--alternate-list' => 'border-bottom-style: solid;',
				),
			)
		);

		$this->add_control(
			'list_divider_color',
			array(
				'label'     => __( 'Divider Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'condition' => array(
					'card_template' => array( 'list', 'alternate_list' ),
					'list_divider'  => 'yes',
				),
				'selectors' => array(
					'{{WRAPPER}} .pp-team-card--list, {{WRAPPER}} .pp-team-card--alternate-list' => 'border-bottom-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'list_divider_width',
			array(
				'label'      => __( 'Divider Width', 'pp-team-plugin' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 1, 'max' => 12 ) ),
				'default'    => array( 'size' => 1, 'unit' => 'px' ),
				'condition'  => array(
					'card_template' => array( 'list', 'alternate_list' ),
					'list_divider'  => 'yes',
				),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-card--list, {{WRAPPER}} .pp-team-card--alternate-list' => 'border-bottom-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_image_style',
			array(
				'label' => __( 'Image', 'pp-team-plugin' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'image_width',
			array(
				'label'      => __( 'Width', 'pp-team-plugin' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array( 'min' => 80, 'max' => 700 ),
					'%'  => array( 'min' => 10, 'max' => 100 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-image' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'image_height',
			array(
				'label'      => __( 'Height', 'pp-team-plugin' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'range'      => array(
					'px' => array( 'min' => 80, 'max' => 800 ),
					'vh' => array( 'min' => 10, 'max' => 100 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-image' => 'height: {{SIZE}}{{UNIT}}; aspect-ratio: auto;',
				),
			)
		);

		$this->add_responsive_control(
			'image_spacing',
			array(
				'label'      => __( 'Spacing', 'pp-team-plugin' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-image' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'image_object_position',
			array(
				'label'   => __( 'Object Position', 'pp-team-plugin' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'center center',
				'options' => array(
					'center center' => __( 'Center Center', 'pp-team-plugin' ),
					'center top'    => __( 'Center Top', 'pp-team-plugin' ),
					'center bottom' => __( 'Center Bottom', 'pp-team-plugin' ),
					'left center'   => __( 'Left Center', 'pp-team-plugin' ),
					'right center'  => __( 'Right Center', 'pp-team-plugin' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .pp-team-image img' => 'object-position: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'image_border_radius',
			array(
				'label'      => __( 'Border Radius', 'pp-team-plugin' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-image, {{WRAPPER}} .pp-team-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'image_border',
				'label'    => __( 'Border', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-image',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'image_box_shadow',
				'label'    => __( 'Box Shadow', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-image',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_card_content_style',
			array(
				'label' => __( 'Card Content', 'pp-team-plugin' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'name_typography',
				'label'    => __( 'Name Typography', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-name',
			)
		);

		$this->add_control(
			'name_color',
			array(
				'label'     => __( 'Name Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .pp-team-name' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'department_heading',
			array(
				'label'     => __( 'Department', 'pp-team-plugin' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'department_typography',
				'label'    => __( 'Department Typography', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-department',
			)
		);

		$this->add_control(
			'department_color',
			array(
				'label'     => __( 'Department Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1f6feb',
				'selectors' => array( '{{WRAPPER}} .pp-team-department' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'designation_heading',
			array(
				'label'     => __( 'Designation', 'pp-team-plugin' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'designation_typography',
				'label'    => __( 'Designation Typography', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-designation',
			)
		);

		$this->add_control(
			'designation_color',
			array(
				'label'     => __( 'Designation Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .pp-team-designation' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'bio_heading',
			array(
				'label'     => __( 'Short Bio', 'pp-team-plugin' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'bio_typography',
				'label'    => __( 'Bio Typography', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-bio',
			)
		);

		$this->add_control(
			'bio_color',
			array(
				'label'     => __( 'Bio Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .pp-team-bio' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'social_heading',
			array(
				'label'     => __( 'Social Icons', 'pp-team-plugin' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'social_icon_typography',
				'label'    => __( 'Icon Typography', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-social-link',
			)
		);

		$this->add_control(
			'social_icon_brand_colors',
			array(
				'label'        => __( 'Use Brand Colors', 'pp-team-plugin' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'On', 'pp-team-plugin' ),
				'label_off'    => __( 'Off', 'pp-team-plugin' ),
				'return_value' => 'yes',
				'default'      => '',
				'prefix_class' => 'pp-team-social-brand-colors-',
			)
		);

		$this->add_control(
			'social_icon_color',
			array(
				'label'     => __( 'Icon Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'condition' => array( 'social_icon_brand_colors!' => 'yes' ),
				'selectors' => array( '{{WRAPPER}} .pp-team-social-link' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'social_icon_background',
			array(
				'label'     => __( 'Icon Background', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'condition' => array( 'social_icon_brand_colors!' => 'yes' ),
				'selectors' => array( '{{WRAPPER}} .pp-team-social-link' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'social_icon_hover_color',
			array(
				'label'     => __( 'Icon Hover Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .pp-team-social-link:hover' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'social_icon_hover_background',
			array(
				'label'     => __( 'Icon Hover Background', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .pp-team-social-link:hover' => 'background-color: {{VALUE}}; border-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'hover_effect',
			array(
				'label'   => __( 'Hover Effect', 'pp-team-plugin' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'lift',
				'options' => array(
					'none' => __( 'None', 'pp-team-plugin' ),
					'lift' => __( 'Lift', 'pp-team-plugin' ),
					'zoom' => __( 'Image Zoom', 'pp-team-plugin' ),
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_department_filter_style',
			array(
				'label' => __( 'Department Filter', 'pp-team-plugin' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'department_filter_typography',
				'label'    => __( 'Typography', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-filter, {{WRAPPER}} .pp-team-filter-select select',
			)
		);

		$this->add_responsive_control(
			'department_filter_padding',
			array(
				'label'      => __( 'Padding', 'pp-team-plugin' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-filter, {{WRAPPER}} .pp-team-filter-select select' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'department_filter_margin',
			array(
				'label'      => __( 'Margin', 'pp-team-plugin' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-filters, {{WRAPPER}} .pp-team-filter-select' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'department_filter_text_color',
			array(
				'label'     => __( 'Text Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .pp-team-filter, {{WRAPPER}} .pp-team-filter-select select' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'department_filter_background',
			array(
				'label'     => __( 'Background Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .pp-team-filter, {{WRAPPER}} .pp-team-filter-select select' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'department_filter_border',
				'label'    => __( 'Border', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-filter, {{WRAPPER}} .pp-team-filter-select select',
			)
		);

		$this->add_responsive_control(
			'department_filter_border_radius',
			array(
				'label'      => __( 'Border Radius', 'pp-team-plugin' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-filter, {{WRAPPER}} .pp-team-filter-select select' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'department_filter_box_shadow',
				'label'    => __( 'Box Shadow', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-filter, {{WRAPPER}} .pp-team-filter-select select',
			)
		);

		$this->add_control(
			'department_filter_hover_heading',
			array(
				'label'     => __( 'Hover / Active', 'pp-team-plugin' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'department_filter_hover_text_color',
			array(
				'label'     => __( 'Text Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .pp-team-filter:hover, {{WRAPPER}} .pp-team-filter.is-active' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'department_filter_hover_background',
			array(
				'label'     => __( 'Background Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .pp-team-filter:hover, {{WRAPPER}} .pp-team-filter.is-active' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'department_filter_hover_border_color',
			array(
				'label'     => __( 'Border Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .pp-team-filter:hover, {{WRAPPER}} .pp-team-filter.is-active' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_search_style',
			array(
				'label' => __( 'Search Field', 'pp-team-plugin' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'search_typography',
				'label'    => __( 'Typography', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-search input',
			)
		);

		$this->add_responsive_control(
			'search_width',
			array(
				'label'      => __( 'Width', 'pp-team-plugin' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array( 'min' => 120, 'max' => 700 ),
					'%'  => array( 'min' => 10, 'max' => 100 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-search input' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'search_padding',
			array(
				'label'      => __( 'Padding', 'pp-team-plugin' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-search input' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'search_margin',
			array(
				'label'      => __( 'Margin', 'pp-team-plugin' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-search' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'search_text_color',
			array(
				'label'     => __( 'Text Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .pp-team-search input' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'search_placeholder_color',
			array(
				'label'     => __( 'Placeholder Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .pp-team-search input::placeholder' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'search_background',
			array(
				'label'     => __( 'Background Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .pp-team-search input' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'search_border',
				'label'    => __( 'Border', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-search input',
			)
		);

		$this->add_responsive_control(
			'search_border_radius',
			array(
				'label'      => __( 'Border Radius', 'pp-team-plugin' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-search input' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'search_box_shadow',
				'label'    => __( 'Box Shadow', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-search input',
			)
		);

		$this->add_control(
			'search_focus_heading',
			array(
				'label'     => __( 'Focus', 'pp-team-plugin' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'search_focus_border_color',
			array(
				'label'     => __( 'Focus Border Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .pp-team-search input:focus' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'search_focus_background',
			array(
				'label'     => __( 'Focus Background', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .pp-team-search input:focus' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_theme_toggle_style',
			array(
				'label' => __( 'Light / Dark Toggle', 'pp-team-plugin' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'theme_toggle_background',
			array(
				'label'     => __( 'Toggle Background', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .pp-team-theme-toggle' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'theme_toggle_active_background',
			array(
				'label'     => __( 'Active Background', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .pp-team-theme-option.is-active' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'theme_toggle_color',
			array(
				'label'     => __( 'Icon Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .pp-team-theme-option' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'theme_toggle_active_color',
			array(
				'label'     => __( 'Active Icon Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .pp-team-theme-option.is-active' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'theme_toggle_border',
				'label'    => __( 'Border', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-theme-toggle',
			)
		);

		$this->add_responsive_control(
			'theme_toggle_border_radius',
			array(
				'label'      => __( 'Border Radius', 'pp-team-plugin' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-theme-toggle' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'theme_toggle_padding',
			array(
				'label'      => __( 'Padding', 'pp-team-plugin' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-theme-toggle' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'theme_toggle_box_shadow',
				'label'    => __( 'Box Shadow', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-theme-toggle',
			)
		);

		$this->add_control(
			'dark_mode_heading',
			array(
				'label'     => __( 'Dark Mode Colors', 'pp-team-plugin' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'dark_mode_background',
			array(
				'label'     => __( 'Section Background', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .pp-team-showcase.pp-team-theme-dark' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'dark_mode_card_background',
			array(
				'label'     => __( 'Card Background', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .pp-team-showcase.pp-team-theme-dark .pp-team-card' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .pp-team-showcase.pp-team-theme-dark .pp-team-card--list' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'dark_mode_text_color',
			array(
				'label'     => __( 'Text Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .pp-team-showcase.pp-team-theme-dark' => '--pp-team-text: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'dark_mode_muted_color',
			array(
				'label'     => __( 'Muted Text Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .pp-team-showcase.pp-team-theme-dark' => '--pp-team-muted: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'dark_mode_border_color',
			array(
				'label'     => __( 'Border Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .pp-team-showcase.pp-team-theme-dark' => '--pp-team-line: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_button_style',
			array(
				'label' => __( 'Button', 'pp-team-plugin' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'button_color',
			array(
				'label'     => __( 'Text Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array( '{{WRAPPER}} .pp-team-action' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'button_alignment',
			array(
				'label'     => __( 'Alignment', 'pp-team-plugin' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					''           => array( 'title' => __( 'Card Default', 'pp-team-plugin' ), 'icon' => 'eicon-sync' ),
					'flex-start' => array( 'title' => __( 'Left', 'pp-team-plugin' ), 'icon' => 'eicon-text-align-left' ),
					'center'     => array( 'title' => __( 'Center', 'pp-team-plugin' ), 'icon' => 'eicon-text-align-center' ),
					'flex-end'   => array( 'title' => __( 'Right', 'pp-team-plugin' ), 'icon' => 'eicon-text-align-right' ),
					'stretch'    => array( 'title' => __( 'Stretch', 'pp-team-plugin' ), 'icon' => 'eicon-h-align-stretch' ),
				),
				'default' => '',
				'selectors_dictionary' => array(
					''           => '',
					'flex-start' => 'align-items: flex-start;',
					'center'     => 'align-items: center;',
					'flex-end'   => 'align-items: flex-end;',
					'stretch'    => 'align-items: stretch;',
				),
				'selectors' => array(
					'{{WRAPPER}} .pp-team-card__footer' => '{{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'button_typography',
				'label'    => __( 'Button Typography', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-action',
			)
		);

		$this->add_responsive_control(
			'button_padding',
			array(
				'label'      => __( 'Padding', 'pp-team-plugin' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-action' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'button_margin',
			array(
				'label'      => __( 'Margin', 'pp-team-plugin' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-action' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'button_width',
			array(
				'label'      => __( 'Width', 'pp-team-plugin' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array( 'min' => 60, 'max' => 500 ),
					'%'  => array( 'min' => 10, 'max' => 100 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-action' => 'width: {{SIZE}}{{UNIT}}; justify-content: center;',
				),
			)
		);

		$this->add_control(
			'button_background',
			array(
				'label'     => __( 'Background', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1f6feb',
				'selectors' => array( '{{WRAPPER}} .pp-team-action' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'button_border',
				'label'    => __( 'Border', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-action',
			)
		);

		$this->add_responsive_control(
			'button_border_radius',
			array(
				'label'      => __( 'Border Radius', 'pp-team-plugin' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-action' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'button_box_shadow',
				'label'    => __( 'Box Shadow', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-action',
			)
		);

		$this->add_control(
			'button_hover_heading',
			array(
				'label'     => __( 'Hover', 'pp-team-plugin' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'button_hover_color',
			array(
				'label'     => __( 'Hover Text Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .pp-team-action:hover' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'button_hover_border_color',
			array(
				'label'     => __( 'Hover Border Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .pp-team-action:hover' => 'border-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'button_hover_background',
			array(
				'label'     => __( 'Hover Background', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .pp-team-action:hover' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_load_more_style',
			array(
				'label' => __( 'Load More Button', 'pp-team-plugin' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'load_more_alignment',
			array(
				'label'     => __( 'Alignment', 'pp-team-plugin' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array( 'title' => __( 'Left', 'pp-team-plugin' ), 'icon' => 'eicon-text-align-left' ),
					'center'     => array( 'title' => __( 'Center', 'pp-team-plugin' ), 'icon' => 'eicon-text-align-center' ),
					'flex-end'   => array( 'title' => __( 'Right', 'pp-team-plugin' ), 'icon' => 'eicon-text-align-right' ),
				),
				'default'   => 'center',
				'selectors' => array(
					'{{WRAPPER}} .pp-team-load-more-wrap' => 'justify-content: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'load_more_typography',
				'label'    => __( 'Typography', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-load-more',
			)
		);

		$this->add_responsive_control(
			'load_more_padding',
			array(
				'label'      => __( 'Padding', 'pp-team-plugin' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-load-more' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'load_more_margin',
			array(
				'label'      => __( 'Margin', 'pp-team-plugin' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-load-more-wrap' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'load_more_width',
			array(
				'label'      => __( 'Width', 'pp-team-plugin' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array( 'min' => 80, 'max' => 500 ),
					'%'  => array( 'min' => 10, 'max' => 100 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-load-more' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'load_more_text_color',
			array(
				'label'     => __( 'Text Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .pp-team-load-more' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'load_more_background',
			array(
				'label'     => __( 'Background', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .pp-team-load-more' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'load_more_border',
				'label'    => __( 'Border', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-load-more',
			)
		);

		$this->add_responsive_control(
			'load_more_border_radius',
			array(
				'label'      => __( 'Border Radius', 'pp-team-plugin' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-load-more' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'load_more_box_shadow',
				'label'    => __( 'Box Shadow', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-load-more',
			)
		);

		$this->add_control(
			'load_more_hover_heading',
			array(
				'label'     => __( 'Hover', 'pp-team-plugin' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'load_more_hover_text_color',
			array(
				'label'     => __( 'Hover Text Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .pp-team-load-more:hover' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'load_more_hover_background',
			array(
				'label'     => __( 'Hover Background', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .pp-team-load-more:hover' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'load_more_hover_border_color',
			array(
				'label'     => __( 'Hover Border Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .pp-team-load-more:hover' => 'border-color: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_popup_style',
			array(
				'label' => __( 'Popup', 'pp-team-plugin' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'popup_overlay_color',
			array(
				'label'     => __( 'Overlay Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .pp-team-modal__overlay' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'popup_dialog_background',
			array(
				'label'     => __( 'Popup Background', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .pp-team-modal__dialog' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'popup_width',
			array(
				'label'      => __( 'Popup Width', 'pp-team-plugin' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array( 'min' => 280, 'max' => 1200 ),
					'%'  => array( 'min' => 40, 'max' => 100 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-modal__dialog' => 'max-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'popup_border_radius',
			array(
				'label'      => __( 'Popup Border Radius', 'pp-team-plugin' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-modal__dialog' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'popup_box_shadow',
				'label'    => __( 'Popup Box Shadow', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-modal__dialog',
			)
		);

		$this->add_control(
			'popup_image_heading',
			array(
				'label'     => __( 'Image', 'pp-team-plugin' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			'popup_image_height',
			array(
				'label'      => __( 'Image Height', 'pp-team-plugin' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'range'      => array(
					'px' => array( 'min' => 120, 'max' => 800 ),
					'vh' => array( 'min' => 20, 'max' => 100 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-modal__image' => 'height: {{SIZE}}{{UNIT}} !important; min-height: {{SIZE}}{{UNIT}}; max-height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .pp-team-modal__body' => 'min-height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'popup_image_object_position',
			array(
				'label'   => __( 'Image Position', 'pp-team-plugin' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'center center',
				'options' => array(
					'center center' => __( 'Center Center', 'pp-team-plugin' ),
					'center top'    => __( 'Center Top', 'pp-team-plugin' ),
					'center bottom' => __( 'Center Bottom', 'pp-team-plugin' ),
					'left center'   => __( 'Left Center', 'pp-team-plugin' ),
					'right center'  => __( 'Right Center', 'pp-team-plugin' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .pp-team-modal__image' => 'object-position: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'popup_image_border_radius',
			array(
				'label'      => __( 'Image Border Radius', 'pp-team-plugin' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-modal__image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'popup_content_heading',
			array(
				'label'     => __( 'Content', 'pp-team-plugin' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'popup_content_background',
			array(
				'label'     => __( 'Content Background', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .pp-team-modal__content' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'popup_content_padding',
			array(
				'label'      => __( 'Content Padding', 'pp-team-plugin' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-modal__content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'popup_text_align',
			array(
				'label'     => __( 'Text Align', 'pp-team-plugin' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array( 'title' => __( 'Left', 'pp-team-plugin' ), 'icon' => 'eicon-text-align-left' ),
					'center' => array( 'title' => __( 'Center', 'pp-team-plugin' ), 'icon' => 'eicon-text-align-center' ),
					'right'  => array( 'title' => __( 'Right', 'pp-team-plugin' ), 'icon' => 'eicon-text-align-right' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .pp-team-modal__content' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'popup_name_typography',
				'label'    => __( 'Name Typography', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-modal__content h3',
			)
		);

		$this->add_control(
			'popup_name_color',
			array(
				'label'     => __( 'Name Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .pp-team-modal__content h3' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'popup_meta_typography',
				'label'    => __( 'Meta Typography', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-modal__content .pp-team-department, {{WRAPPER}} .pp-team-modal__content .pp-team-designation, {{WRAPPER}} .pp-team-modal__content .pp-team-experience',
			)
		);

		$this->add_control(
			'popup_meta_color',
			array(
				'label'     => __( 'Meta Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .pp-team-modal__content .pp-team-department, {{WRAPPER}} .pp-team-modal__content .pp-team-designation, {{WRAPPER}} .pp-team-modal__content .pp-team-experience' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'popup_body_typography',
				'label'    => __( 'Body Typography', 'pp-team-plugin' ),
				'selector' => '{{WRAPPER}} .pp-team-modal__content p',
			)
		);

		$this->add_control(
			'popup_body_color',
			array(
				'label'     => __( 'Body Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .pp-team-modal__content p' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'popup_close_heading',
			array(
				'label'     => __( 'Close Button', 'pp-team-plugin' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'popup_close_color',
			array(
				'label'     => __( 'Icon Color', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .pp-team-modal__close' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'popup_close_background',
			array(
				'label'     => __( 'Background', 'pp-team-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .pp-team-modal__close' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_responsive_control(
			'popup_close_size',
			array(
				'label'      => __( 'Size', 'pp-team-plugin' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 24, 'max' => 72 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .pp-team-modal__close' => 'height: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings    = $this->get_settings_for_display();
		$instance_id = 'pp-team-showcase-' . esc_attr( $this->get_id() );
		$members     = $this->get_members_from_settings( $settings );
		$departments = PP_Team_Showcase_Ajax::get_departments( $members, $settings );
		$ajax_enabled = 'yes' === ( $settings['enable_ajax'] ?? 'yes' );
		$pagination_type = $ajax_enabled ? sanitize_key( $settings['pagination_type'] ?? 'load_more' ) : 'none';
		$filter_view = $settings['department_filter_view'] ?? 'buttons';
		$show_department_filter = $ajax_enabled && 'yes' === ( $settings['enable_department_filter'] ?? 'yes' );
		$show_search = $ajax_enabled && 'yes' === ( $settings['enable_search'] ?? '' );
		$show_theme_toggle = 'yes' === ( $settings['enable_theme_toggle'] ?? 'yes' );
		$default_theme = $show_theme_toggle ? sanitize_key( $settings['default_theme_mode'] ?? 'light' ) : 'light';
		$card_template = $settings['card_template'] ?? 'classic';
		if ( 'cpt' !== ( $settings['data_source'] ?? 'repeater' ) && 'elementor_loop' === $card_template ) {
			$card_template = 'classic';
		}
		if ( in_array( $card_template, array( 'slider', 'smooth_slider' ), true ) ) {
			$pagination_type = 'none';
		}
		$per_page = 'none' === $pagination_type ? max( 1, count( $members ) ) : max( 1, min( 24, absint( $settings['items_per_page'] ?? 8 ) ) );
		$initial  = PP_Team_Showcase_Ajax::filter_members( $members, 'all', '', 1, $per_page, $settings['order_by'] ?? 'date', $settings['order'] ?? 'DESC' );

		$config      = array(
			'source'      => $settings['data_source'] ?? 'repeater',
			'members'     => 'cpt' === ( $settings['data_source'] ?? 'repeater' ) ? array() : $members,
			'postType'    => $settings['post_type'] ?? 'pp_team_member',
			'taxonomy'    => $settings['taxonomy_slug'] ?? 'pp_team_department',
			'departmentTerms' => $settings['department_terms'] ?? '',
			'designationField' => $settings['designation_field'] ?? 'pp_designation',
			'experienceField'  => $settings['experience_field'] ?? 'pp_experience',
			'shortBioField'    => $settings['short_bio_field'] ?? 'pp_short_bio',
			'socialLinksField' => $settings['social_links_field'] ?? 'pp_social_links',
			'buttonTextField'  => $settings['button_text_field'] ?? 'pp_button_text',
			'buttonUrlField'   => $settings['button_url_field'] ?? 'pp_button_url',
			'orderBy'     => $settings['order_by'] ?? 'date',
			'order'       => $settings['order'] ?? 'DESC',
			'perPage'     => $per_page,
			'initialNextPage' => 2,
			'ajaxEnabled' => $ajax_enabled,
			'paginationType' => $pagination_type,
			'themeToggle' => $show_theme_toggle,
			'defaultTheme' => $default_theme,
			'popup'       => 'yes' === ( $settings['enable_popup'] ?? '' ),
			'imagePosition' => $settings['image_position'] ?? 'top',
			'hover'       => $settings['hover_effect'] ?? 'lift',
			'template'    => $card_template,
			'loopTemplateId' => absint( $settings['elementor_loop_template_id'] ?? 0 ),
			'sliderNavigation' => 'yes' === ( $settings['slider_navigation'] ?? 'yes' ),
			'sliderPagination' => 'yes' === ( $settings['slider_pagination'] ?? 'yes' ),
			'sliderProgressbar' => 'yes' === ( $settings['slider_progressbar'] ?? '' ),
			'sliderAutoplay' => 'yes' === ( $settings['slider_autoplay'] ?? '' ),
			'sliderAutoplayDelay' => max( 1000, absint( $settings['slider_autoplay_delay'] ?? 3000 ) ),
			'sliderPauseOnHover' => 'yes' === ( $settings['slider_pause_on_hover'] ?? 'yes' ),
			'sliderPrevIcon' => esc_url_raw( $settings['slider_prev_icon']['url'] ?? '' ),
			'sliderNextIcon' => esc_url_raw( $settings['slider_next_icon']['url'] ?? '' ),
			'smoothSliderSpeed' => (float) ( $settings['smooth_slider_speed']['size'] ?? 35 ),
			'smoothSliderPauseOnHover' => 'yes' === ( $settings['smooth_slider_pause_on_hover'] ?? 'yes' ),
		);
		?>
		<div id="<?php echo esc_attr( $instance_id ); ?>" class="pp-team-showcase pp-team-template-<?php echo esc_attr( $config['template'] ); ?> pp-team-image-<?php echo esc_attr( $config['imagePosition'] ); ?> pp-team-hover-<?php echo esc_attr( $config['hover'] ); ?> <?php echo 'dark' === $config['defaultTheme'] ? 'pp-team-theme-dark' : 'pp-team-theme-light'; ?>" data-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>">
			<?php if ( $show_department_filter || $show_search || $show_theme_toggle ) : ?>
				<div class="pp-team-toolbar">
					<?php if ( $show_department_filter ) : ?>
						<?php if ( 'dropdown' === $filter_view ) : ?>
							<label class="pp-team-filter-select">
								<span class="screen-reader-text"><?php esc_html_e( 'Filter by department', 'pp-team-plugin' ); ?></span>
								<select>
									<option value="all"><?php esc_html_e( 'All Departments', 'pp-team-plugin' ); ?></option>
									<?php foreach ( $departments as $department ) : ?>
										<option value="<?php echo esc_attr( $department ); ?>"><?php echo esc_html( $department ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
						<?php else : ?>
							<div class="pp-team-filters" role="tablist" aria-label="<?php esc_attr_e( 'Filter by department', 'pp-team-plugin' ); ?>">
								<button type="button" class="pp-team-filter is-active" data-department="all"><?php esc_html_e( 'All', 'pp-team-plugin' ); ?></button>
								<?php foreach ( $departments as $department ) : ?>
									<button type="button" class="pp-team-filter" data-department="<?php echo esc_attr( $department ); ?>"><?php echo esc_html( $department ); ?></button>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					<?php endif; ?>

					<div class="pp-team-toolbar-actions">
						<?php if ( $show_search ) : ?>
							<label class="pp-team-search">
								<span class="screen-reader-text"><?php esc_html_e( 'Search team members', 'pp-team-plugin' ); ?></span>
								<input type="search" placeholder="<?php esc_attr_e( 'Search', 'pp-team-plugin' ); ?>" />
							</label>
						<?php endif; ?>

						<?php if ( $show_theme_toggle ) : ?>
							<button type="button" class="pp-team-theme-toggle" data-theme-toggle aria-label="<?php esc_attr_e( 'Toggle light and dark mode', 'pp-team-plugin' ); ?>" aria-pressed="<?php echo 'dark' === $config['defaultTheme'] ? 'true' : 'false'; ?>">
								<span class="pp-team-theme-option pp-team-theme-option--light" data-theme-option="light" aria-hidden="true">L</span>
								<span class="pp-team-theme-option pp-team-theme-option--dark" data-theme-option="dark" aria-hidden="true">D</span>
							</button>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>

			<div class="pp-team-grid" aria-live="polite">
				<?php echo PP_Team_Showcase_Ajax::render_cards( $initial['items'], $config ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>

			<?php if ( 'slider' === $config['template'] && ( $config['sliderNavigation'] || $config['sliderPagination'] || $config['sliderProgressbar'] ) ) : ?>
				<div class="pp-team-slider-ui" aria-label="<?php esc_attr_e( 'Slider controls', 'pp-team-plugin' ); ?>">
					<?php if ( $config['sliderProgressbar'] ) : ?>
						<div class="pp-team-slider-progress" aria-hidden="true"><span data-slider-progress></span></div>
					<?php endif; ?>

					<?php if ( $config['sliderNavigation'] || $config['sliderPagination'] ) : ?>
						<div class="pp-team-slider-controls">
							<?php if ( $config['sliderNavigation'] ) : ?>
								<button type="button" class="pp-team-slider-button" data-slider-prev aria-label="<?php esc_attr_e( 'Previous', 'pp-team-plugin' ); ?>">
									<?php if ( $config['sliderPrevIcon'] ) : ?>
										<img src="<?php echo esc_url( $config['sliderPrevIcon'] ); ?>" alt="" aria-hidden="true" loading="lazy">
									<?php else : ?>
										<span aria-hidden="true">&larr;</span>
									<?php endif; ?>
								</button>
							<?php endif; ?>

							<?php if ( $config['sliderPagination'] ) : ?>
								<div class="pp-team-slider-pagination" data-slider-pagination aria-label="<?php esc_attr_e( 'Slider pagination', 'pp-team-plugin' ); ?>"></div>
							<?php endif; ?>

							<?php if ( $config['sliderNavigation'] ) : ?>
								<button type="button" class="pp-team-slider-button" data-slider-next aria-label="<?php esc_attr_e( 'Next', 'pp-team-plugin' ); ?>">
									<?php if ( $config['sliderNextIcon'] ) : ?>
										<img src="<?php echo esc_url( $config['sliderNextIcon'] ); ?>" alt="" aria-hidden="true" loading="lazy">
									<?php else : ?>
										<span aria-hidden="true">&rarr;</span>
									<?php endif; ?>
								</button>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="pp-team-empty" <?php echo empty( $initial['items'] ) ? '' : 'hidden'; ?>><?php esc_html_e( 'No team members found.', 'pp-team-plugin' ); ?></div>
			<div class="pp-team-skeleton" hidden></div>
			<?php if ( $ajax_enabled && 'load_more' === $pagination_type ) : ?>
				<div class="pp-team-load-more-wrap" <?php echo $initial['has_more'] ? '' : 'hidden'; ?>>
					<button type="button" class="pp-team-load-more"><?php echo esc_html( $settings['load_more_text'] ?? __( 'Load More', 'pp-team-plugin' ) ); ?></button>
				</div>
			<?php elseif ( $ajax_enabled && 'numbers' === $pagination_type ) : ?>
				<?php $this->render_numbered_pagination( (int) $initial['current_page'], (int) $initial['total_pages'] ); ?>
			<?php endif; ?>
			<div class="pp-team-modal" hidden aria-hidden="true">
				<div class="pp-team-modal__overlay" data-close-modal></div>
				<div class="pp-team-modal__dialog" role="dialog" aria-modal="true">
					<button type="button" class="pp-team-modal__close" data-close-modal aria-label="<?php esc_attr_e( 'Close profile', 'pp-team-plugin' ); ?>">&times;</button>
					<div class="pp-team-modal__body"></div>
				</div>
			</div>
		</div>
		<?php
	}

	private function render_numbered_pagination( int $current_page, int $total_pages ): void {
		if ( 2 > $total_pages ) {
			?>
			<nav class="pp-team-pagination" data-pagination hidden aria-label="<?php esc_attr_e( 'Team pagination', 'pp-team-plugin' ); ?>"></nav>
			<?php
			return;
		}
		?>
		<nav class="pp-team-pagination" data-pagination aria-label="<?php esc_attr_e( 'Team pagination', 'pp-team-plugin' ); ?>">
			<?php for ( $page = 1; $page <= $total_pages; $page++ ) : ?>
				<button type="button" class="pp-team-page-link <?php echo $page === $current_page ? 'is-active' : ''; ?>" data-page="<?php echo esc_attr( $page ); ?>" aria-current="<?php echo $page === $current_page ? 'page' : 'false'; ?>">
					<?php echo esc_html( $page ); ?>
				</button>
			<?php endfor; ?>
		</nav>
		<?php
	}

	private function get_members_from_settings( array $settings ): array {
		if ( 'cpt' === ( $settings['data_source'] ?? 'repeater' ) ) {
			return PP_Team_Showcase_Ajax::get_cpt_members( $settings, 1, 200 );
		}

		$members = array();
		foreach ( $settings['members'] ?? array() as $index => $member ) {
			$social_links = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $member['social_links'] ?? '' ) ) );
			$members[]    = array(
				'name'        => sanitize_text_field( $member['name'] ?? '' ),
				'designation' => sanitize_text_field( $member['designation'] ?? '' ),
				'department'  => sanitize_text_field( $member['department'] ?? '' ),
				'short_bio'   => sanitize_textarea_field( $member['short_bio'] ?? '' ),
				'image'       => esc_url_raw( $member['profile_image']['url'] ?? '' ),
				'experience'  => sanitize_text_field( $member['experience'] ?? '' ),
				'sort_index'  => (int) $index,
				'socials'     => array_map( 'esc_url_raw', $social_links ),
				'button_text' => sanitize_text_field( $member['button_text'] ?? __( 'View Profile', 'pp-team-plugin' ) ),
				'button_url'  => esc_url_raw( $member['button_url']['url'] ?? '' ),
			);
		}

		return $members;
	}
}
