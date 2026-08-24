<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Codex_Converging_Portrait_Stack_Widget extends Widget_Base {

	public function get_name() {
		return 'cpsg-converging-portrait-stack';
	}

	public function get_title() {
		return esc_html__( 'Converging Portrait Stack', 'codex-converging-portrait-stack' );
	}

	public function get_icon() {
		return 'eicon-gallery-justified';
	}

	public function get_categories() {
		return array( 'basic' );
	}

	public function get_keywords() {
		return array( 'portrait', 'stack', 'gallery', 'converge', 'scroll', 'gsap', 'flip' );
	}

	public function get_script_depends() {
		return array( 'cpsg-gsap', 'cpsg-scrolltrigger', 'cpsg-flip', 'cpsg-widget' );
	}

	public function get_style_depends() {
		return array( 'cpsg-widget' );
	}

	protected function register_controls() {
		$this->register_content_controls();
		$this->register_motion_controls();
		$this->register_gallery_controls();
		$this->register_caption_controls();
	}

	private function register_content_controls() {
		$this->start_controls_section(
			'content_section',
			array(
				'label' => esc_html__( 'Content', 'codex-converging-portrait-stack' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Image', 'codex-converging-portrait-stack' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => array( 'active' => true ),
			)
		);
		$repeater->add_control(
			'label',
			array(
				'label'       => esc_html__( 'Editor label', 'codex-converging-portrait-stack' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Portrait', 'codex-converging-portrait-stack' ),
				'label_block' => true,
			)
		);
		$repeater->add_control(
			'alt',
			array(
				'label'       => esc_html__( 'Alternative text', 'codex-converging-portrait-stack' ),
				'type'        => Controls_Manager::TEXT,
				'description' => esc_html__( 'Leave empty when the image is decorative.', 'codex-converging-portrait-stack' ),
				'label_block' => true,
			)
		);
		$repeater->add_control(
			'position',
			array(
				'label'   => esc_html__( 'Focal position', 'codex-converging-portrait-stack' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'center center',
				'options' => array(
					'center center' => esc_html__( 'Center', 'codex-converging-portrait-stack' ),
					'center top'    => esc_html__( 'Top', 'codex-converging-portrait-stack' ),
					'center bottom' => esc_html__( 'Bottom', 'codex-converging-portrait-stack' ),
					'left center'   => esc_html__( 'Left', 'codex-converging-portrait-stack' ),
					'right center'  => esc_html__( 'Right', 'codex-converging-portrait-stack' ),
				),
			)
		);

		$defaults = array();
		for ( $i = 1; $i <= 6; $i++ ) {
			$defaults[] = array(
				'label'    => sprintf( esc_html__( 'Portrait %d', 'codex-converging-portrait-stack' ), $i ),
				'alt'      => '',
				'position' => 'center center',
				'image'    => array(
					'id'  => 0,
					'url' => CPSG_URL . 'assets/demo/' . sprintf( '%02d.svg', $i ),
				),
			);
		}

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Gallery images', 'codex-converging-portrait-stack' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => $defaults,
				'title_field' => '{{{ label }}}',
				'description' => esc_html__( 'Add, remove, and reorder images freely. Six matches the reference; up to forty are supported.', 'codex-converging-portrait-stack' ),
			)
		);

		$this->add_control(
			'caption',
			array(
				'label'   => esc_html__( 'Caption', 'codex-converging-portrait-stack' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 4,
				'default' => esc_html__( 'AI-generated art captivates with varied creations, sometimes senseless, yet impressively enigmatic.', 'codex-converging-portrait-stack' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'aria_label',
			array(
				'label'       => esc_html__( 'Section accessibility label', 'codex-converging-portrait-stack' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Portraits converging into a layered stack', 'codex-converging-portrait-stack' ),
				'label_block' => true,
			)
		);

		$this->end_controls_section();
	}

	private function register_motion_controls() {
		$this->start_controls_section(
			'motion_section',
			array(
				'label' => esc_html__( 'Motion', 'codex-converging-portrait-stack' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'scroll_distance',
			array(
				'label'       => esc_html__( 'Scroll distance', 'codex-converging-portrait-stack' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => array( '%' ),
				'range'       => array( '%' => array( 'min' => 200, 'max' => 900, 'step' => 25 ) ),
				'default'     => array( 'unit' => '%', 'size' => 300 ),
				'description' => esc_html__( '300% matches the reference pacing.', 'codex-converging-portrait-stack' ),
			)
		);

		$this->add_control(
			'stagger',
			array(
				'label'       => esc_html__( 'Image stagger', 'codex-converging-portrait-stack' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 0.15,
				'step'        => 0.01,
				'default'     => 0,
				'description' => esc_html__( 'Leave at 0 for the synchronized reference motion.', 'codex-converging-portrait-stack' ),
			)
		);

		$this->add_control(
			'scroll_continuity',
			array(
				'label'       => esc_html__( 'Scroll continuity', 'codex-converging-portrait-stack' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0.05,
				'max'         => 0.5,
				'step'        => 0.01,
				'default'     => 0.18,
				'description' => esc_html__( 'A short local ease, in seconds, that lets the motion decelerate after scrolling stops.', 'codex-converging-portrait-stack' ),
			)
		);

		$this->add_control(
			'mobile_behavior',
			array(
				'label'   => esc_html__( 'Phones', 'codex-converging-portrait-stack' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'static',
				'options' => array(
					'static'  => esc_html__( 'Static final composition', 'codex-converging-portrait-stack' ),
					'animate' => esc_html__( 'Run full animation', 'codex-converging-portrait-stack' ),
				),
			)
		);

		$this->end_controls_section();
	}

	private function register_gallery_controls() {
		$this->start_controls_section(
			'gallery_style_section',
			array(
				'label' => esc_html__( 'Gallery', 'codex-converging-portrait-stack' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'background_color',
			array(
				'label'     => esc_html__( 'Background', 'codex-converging-portrait-stack' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#131417',
				'selectors' => array( '{{WRAPPER}} .cpsg-widget' => '--cpsg-background: {{VALUE}};' ),
			)
		);

		$this->add_responsive_control(
			'card_width',
			array(
				'label'      => esc_html__( 'Card width', 'codex-converging-portrait-stack' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'vw', 'px' ),
				'range'      => array(
					'vw' => array( 'min' => 16, 'max' => 45, 'step' => 0.5 ),
					'px' => array( 'min' => 220, 'max' => 760, 'step' => 5 ),
				),
				'default'        => array( 'unit' => 'vw', 'size' => 25 ),
				'mobile_default' => array( 'unit' => 'vw', 'size' => 72 ),
				'selectors'      => array( '{{WRAPPER}} .cpsg-widget' => '--cpsg-card-width: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'card_height',
			array(
				'label'      => esc_html__( 'Card height', 'codex-converging-portrait-stack' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'vw', 'vh', 'px' ),
				'range'      => array(
					'vw' => array( 'min' => 24, 'max' => 60, 'step' => 0.5 ),
					'vh' => array( 'min' => 40, 'max' => 82, 'step' => 1 ),
					'px' => array( 'min' => 320, 'max' => 900, 'step' => 5 ),
				),
				'default'        => array( 'unit' => 'vw', 'size' => 35 ),
				'mobile_default' => array( 'unit' => 'vh', 'size' => 56 ),
				'selectors'      => array( '{{WRAPPER}} .cpsg-widget' => '--cpsg-card-height: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'card_gap',
			array(
				'label'      => esc_html__( 'Initial card gap', 'codex-converging-portrait-stack' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vw' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 80, 'step' => 1 ),
					'vw' => array( 'min' => 0, 'max' => 5, 'step' => 0.1 ),
				),
				'default'   => array( 'unit' => 'px', 'size' => 32 ),
				'selectors' => array( '{{WRAPPER}} .cpsg-widget' => '--cpsg-gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'stage_padding',
			array(
				'label'      => esc_html__( 'Stage edge padding', 'codex-converging-portrait-stack' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vw' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 100, 'step' => 1 ),
					'vw' => array( 'min' => 0, 'max' => 8, 'step' => 0.1 ),
				),
				'default'   => array( 'unit' => 'px', 'size' => 32 ),
				'selectors' => array( '{{WRAPPER}} .cpsg-widget' => '--cpsg-padding: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'image_radius',
			array(
				'label'      => esc_html__( 'Image radius', 'codex-converging-portrait-stack' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vw' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 60, 'step' => 1 ),
					'vw' => array( 'min' => 0, 'max' => 4, 'step' => 0.1 ),
				),
				'default'   => array( 'unit' => 'vw', 'size' => 1.5 ),
				'selectors' => array( '{{WRAPPER}} .cpsg-widget' => '--cpsg-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'stack_offset',
			array(
				'label'      => esc_html__( 'Final stack offset', 'codex-converging-portrait-stack' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vw' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 48, 'step' => 1 ),
					'vw' => array( 'min' => 0, 'max' => 3, 'step' => 0.1 ),
				),
				'default'   => array( 'unit' => 'px', 'size' => 16 ),
				'selectors' => array( '{{WRAPPER}} .cpsg-widget' => '--cpsg-offset: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'dim_step',
			array(
				'label'   => esc_html__( 'Trailing-card dim step', 'codex-converging-portrait-stack' ),
				'type'    => Controls_Manager::NUMBER,
				'min'     => 0,
				'max'     => 0.2,
				'step'    => 0.01,
				'default' => 0.1,
			)
		);

		$this->add_control(
			'front_image',
			array(
				'label'   => esc_html__( 'Front card', 'codex-converging-portrait-stack' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'first',
				'options' => array(
					'first' => esc_html__( 'First image', 'codex-converging-portrait-stack' ),
					'last'  => esc_html__( 'Last image', 'codex-converging-portrait-stack' ),
				),
			)
		);

		$this->add_control(
			'full_bleed',
			array(
				'label'        => esc_html__( 'Break out to full viewport width', 'codex-converging-portrait-stack' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'codex-converging-portrait-stack' ),
				'label_off'    => esc_html__( 'No', 'codex-converging-portrait-stack' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();
	}

	private function register_caption_controls() {
		$this->start_controls_section(
			'caption_style_section',
			array(
				'label' => esc_html__( 'Caption', 'codex-converging-portrait-stack' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'caption_color',
			array(
				'label'     => esc_html__( 'Text color', 'codex-converging-portrait-stack' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#575757',
				'selectors' => array( '{{WRAPPER}} .cpsg-caption' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'caption_typography',
				'selector' => '{{WRAPPER}} .cpsg-caption',
			)
		);

		$this->add_responsive_control(
			'caption_alignment',
			array(
				'label'   => esc_html__( 'Alignment', 'codex-converging-portrait-stack' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => array(
					'left'   => array( 'title' => esc_html__( 'Left', 'codex-converging-portrait-stack' ), 'icon' => 'eicon-text-align-left' ),
					'center' => array( 'title' => esc_html__( 'Center', 'codex-converging-portrait-stack' ), 'icon' => 'eicon-text-align-center' ),
					'right'  => array( 'title' => esc_html__( 'Right', 'codex-converging-portrait-stack' ), 'icon' => 'eicon-text-align-right' ),
				),
				'default'   => 'left',
				'selectors' => array( '{{WRAPPER}} .cpsg-caption' => 'text-align: {{VALUE}};' ),
			)
		);

		$this->add_responsive_control(
			'caption_left',
			array(
				'label'      => esc_html__( 'Final horizontal position', 'codex-converging-portrait-stack' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'vw', '%' ),
				'range'      => array(
					'vw' => array( 'min' => 25, 'max' => 65, 'step' => 1 ),
					'%'  => array( 'min' => 25, 'max' => 65, 'step' => 1 ),
				),
				'default'   => array( 'unit' => 'vw', 'size' => 40 ),
				'selectors' => array( '{{WRAPPER}} .cpsg-widget' => '--cpsg-caption-left: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'caption_bottom',
			array(
				'label'      => esc_html__( 'Final vertical position', 'codex-converging-portrait-stack' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array( '%' => array( 'min' => 10, 'max' => 70, 'step' => 1 ) ),
				'default'   => array( 'unit' => '%', 'size' => 40 ),
				'selectors' => array( '{{WRAPPER}} .cpsg-widget' => '--cpsg-caption-bottom: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'caption_max_width',
			array(
				'label'      => esc_html__( 'Maximum width', 'codex-converging-portrait-stack' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vw' ),
				'range'      => array(
					'px' => array( 'min' => 300, 'max' => 1200, 'step' => 10 ),
					'vw' => array( 'min' => 30, 'max' => 70, 'step' => 1 ),
				),
				'default'   => array( 'unit' => 'px', 'size' => 800 ),
				'selectors' => array( '{{WRAPPER}} .cpsg-widget' => '--cpsg-caption-max: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$items    = ! empty( $settings['items'] ) && is_array( $settings['items'] ) ? array_slice( array_values( $settings['items'] ), 0, 40 ) : array();

		if ( empty( $items ) ) {
			return;
		}

		$count     = count( $items );
		$distance  = isset( $settings['scroll_distance']['size'] ) ? absint( $settings['scroll_distance']['size'] ) : 300;
		$stagger   = isset( $settings['stagger'] ) ? (float) $settings['stagger'] : 0;
		$continuity = isset( $settings['scroll_continuity'] ) ? (float) $settings['scroll_continuity'] : 0.18;
		$dim_step  = isset( $settings['dim_step'] ) ? max( 0, min( 0.2, (float) $settings['dim_step'] ) ) : 0.1;
		$last_front = isset( $settings['front_image'] ) && 'last' === $settings['front_image'];

		$data = array(
			'scrollDistance' => max( 200, min( 900, $distance ) ),
			'stagger'        => max( 0, min( 0.15, $stagger ) ),
			'continuity'     => max( 0.05, min( 0.5, $continuity ) ),
			'mobileBehavior' => 'animate' === $settings['mobile_behavior'] ? 'animate' : 'static',
		);

		$classes = array( 'cpsg-widget' );
		if ( 'yes' === $settings['full_bleed'] ) {
			$classes[] = 'cpsg-widget--fullbleed';
		}
		if ( 'animate' === $data['mobileBehavior'] ) {
			$classes[] = 'cpsg-widget--mobile-animate';
		}

		$this->add_render_attribute( 'root', 'class', $classes );
		$this->add_render_attribute( 'root', 'style', '--cpsg-count:' . (string) $count . ';--cpsg-section-vh:' . (string) ( 100 + $data['scrollDistance'] ) . ';' );
		$this->add_render_attribute( 'root', 'data-cpsg-settings', wp_json_encode( $data ) );
		$this->add_render_attribute( 'stage', 'class', 'cpsg-stage' );
		$this->add_render_attribute( 'stage', 'role', 'region' );
		$this->add_render_attribute( 'stage', 'aria-label', $settings['aria_label'] );
		?>
		<div <?php echo $this->get_render_attribute_string( 'root' ); ?>>
			<section <?php echo $this->get_render_attribute_string( 'stage' ); ?>>
				<div class="cpsg-gallery">
					<?php foreach ( $items as $index => $item ) :
						$image_url = ! empty( $item['image']['url'] ) ? $item['image']['url'] : '';
						$image_id  = ! empty( $item['image']['id'] ) ? absint( $item['image']['id'] ) : 0;
						$alt       = isset( $item['alt'] ) ? $item['alt'] : '';
						$position  = ! empty( $item['position'] ) ? $item['position'] : 'center center';
						$depth     = $last_front ? ( $count - 1 - $index ) : $index;
						$z_index   = $last_front ? ( $index + 1 ) : ( $count - $index );
						$brightness = 0 === $depth ? 1 : max( 0.25, 1 - ( $dim_step * ( $depth + 1 ) ) );
						$item_style = sprintf(
							'--cpsg-stack-index:%1$d;--cpsg-z:%2$d;--cpsg-brightness:%3$s;',
							$index,
							$z_index,
							rtrim( rtrim( number_format( $brightness, 2, '.', '' ), '0' ), '.' )
						);
						?>
						<figure class="cpsg-item" style="<?php echo esc_attr( $item_style ); ?>">
							<?php
							$image_attributes = array(
								'class'     => 'cpsg-image',
								'alt'       => $alt,
								'decoding'  => 'async',
								'draggable' => 'false',
								'loading'   => $index < 2 ? 'eager' : 'lazy',
								'style'     => 'object-position:' . esc_attr( $position ) . ';',
							);

							if ( $index < 2 ) {
								$image_attributes['fetchpriority'] = 'high';
							}

							if ( $image_id ) {
								echo wp_get_attachment_image( $image_id, 'full', false, $image_attributes );
							} elseif ( $image_url ) {
								printf(
									'<img src="%1$s" class="cpsg-image" alt="%2$s" decoding="async" draggable="false" loading="%3$s" style="object-position:%4$s;"%5$s>',
									esc_url( $image_url ),
									esc_attr( $alt ),
									$index < 2 ? 'eager' : 'lazy',
									esc_attr( $position ),
									$index < 2 ? ' fetchpriority="high"' : ''
								);
							}
							?>
						</figure>
					<?php endforeach; ?>

					<?php if ( ! empty( $settings['caption'] ) ) : ?>
						<div class="cpsg-caption"><?php echo esc_html( $settings['caption'] ); ?></div>
					<?php endif; ?>
				</div>
			</section>
		</div>
		<?php
	}
}
