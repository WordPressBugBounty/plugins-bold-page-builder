<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class bt_bb_section extends BT_BB_Element {

	function handle_shortcode( $atts, $content ) {
		
		// require_once( dirname(__FILE__) . '/../../content_elements_misc/misc.php' );
		
		extract( shortcode_atts( apply_filters( 'bt_bb_extract_atts_' . $this->shortcode, array(
			'layout'                		=> '',
			'full_screen'           		=> '',
			'vertical_align'        		=> '',
			'top_spacing'           		=> '',
			'bottom_spacing'        		=> '',
			'color_scheme'          		=> '',
			'background_color'      		=> '',
			'background_image'      		=> '',
			'lazy_load'  					=> 'no',
			'background_overlay'    		=> '',
			'background_video_yt'   		=> '',
			'yt_video_settings'     		=> '',
			'background_video_mp4'  		=> '',
			'background_video_ogg'  		=> '',
			'background_video_webm' 		=> '',
			'show_video_on_mobile' 			=> '',
			'parallax'              		=> '',
			'parallax_offset'       		=> '',
			'parallax_zoom_start'       	=> '1',
			'parallax_zoom_end'       		=> '1',
			'parallax_blur_start'       	=> '0',
			'parallax_blur_end'       		=> '0',
			'parallax_opacity_start'    	=> '1',
			'parallax_opacity_end'     		=> '1',
			'top_section_coverage_image'	=> '',
			'bottom_section_coverage_image'	=> '',
		) ), $atts, $this->shortcode ) );

		$class = array( $this->shortcode );
		$background_image_holder_class = array( $this->prefix . 'background_image_holder' );

		wp_enqueue_script(
			'bt_bb_elements',
			plugin_dir_url( __FILE__ ) . 'bt_bb_elements.js',
			array( 'jquery' ),
			BT_BB_VERSION,
			true
		);
		
		$show_video_on_mobile = ( $show_video_on_mobile == 'show_video_on_mobile' || $show_video_on_mobile == 'yes' ) ? 1 : 0;
		
		$color_scheme_id = NULL;
		if ( is_numeric ( $color_scheme ) ) {
			$color_scheme_id = $color_scheme;
		} else if ( $color_scheme != '' ) {
			$color_scheme_id = bt_bb_get_color_scheme_id( $color_scheme );
		}
		$color_scheme_colors = bt_bb_get_color_scheme_colors_by_id( $color_scheme_id - 1 );
		if ( $color_scheme_colors ) $el_style .= '; --section-primary-color:' . $color_scheme_colors[0] . '; --section-secondary-color:' . $color_scheme_colors[1] . ';';
		if ( $color_scheme != '' ) $class[] = $this->prefix . 'color_scheme_' .  $color_scheme_id;
		
		if ( $background_color != '' ) {
			$el_style = $el_style . ';' . 'background-color:' . $background_color . ';';
		}

		if ( $layout != '' ) {
			$class[] = $this->prefix . 'layout' . '_' . $layout;
		}

		if ( $full_screen == 'yes' ) {
			$class[] = $this->prefix . 'full_screen';
		}

		if ( $vertical_align != '' ) {
			$class[] = $this->prefix . 'vertical_align' . '_' . $vertical_align;
		}

		
		$background_image_data_attr = '';
		$background_image_url = '';
		$data_parallax_attr = '';
		
		$background_image_style = '';
		$background_image_holder_style = '';	
		
		$background_image_url = '';	

		if ( $background_image != ''){
			
			if ( is_numeric( $background_image ) ) {
				$background_image = wp_get_attachment_image_src( $background_image, 'full' );
				if ( $background_image ) {
					$background_image_url = $background_image[0]; 
				}
			} else {
				$background_image_url = $background_image;
			}	
			if ( $background_image_url != '' ) {
				if ( $lazy_load == 'yes' ) {
					$blank_image_src = BT_BB_Root::$path . 'img/blank.gif';
					$background_image_holder_style = ' background-image: url(\'' . $blank_image_src . '\');';
					$background_image_data_attr .= ' data-background_image_src="' . esc_url( $background_image_url ) . '"';
					$background_image_holder_class[] = 'btLazyLoadBackground';
				} else {
					$background_image_holder_style = ' background-image:url(\'' . $background_image_url . '\');';
					
				}
				
				$el_style = $el_style;	

				if ( $parallax != '' ) {
					$data_parallax_attr .= ' data-parallax="' . esc_attr( $parallax ) . '" data-parallax-offset="' . esc_attr( intval( $parallax_offset ) ) . '"';
					$background_image_holder_class[] = $this->prefix . 'parallax';
				}
				
				$parallax_zoom_start 	= $parallax_zoom_start != ''	? 	floatval( $parallax_zoom_start ) 	: 	1;
				$parallax_zoom_end 		= $parallax_zoom_end != ''		? 	floatval( $parallax_zoom_end ) 		: 	1;
				
				$parallax_blur_start 	= $parallax_blur_start != '' 	? 	floatval( $parallax_blur_start ) 	: 	0;
				$parallax_blur_end 		= $parallax_blur_end != '' 		? 	floatval( $parallax_blur_end ) 		: 	0;
				
				$parallax_opacity_start = $parallax_opacity_start != '' ? 	floatval( $parallax_opacity_start ) : 	1;
				$parallax_opacity_end 	= $parallax_opacity_end != '' 	? 	floatval( $parallax_opacity_end ) 	: 	1;
				
				$data_parallax_attr .= ' data-parallax-zoom-start="' . esc_attr( $parallax_zoom_start ) . '"';
				$data_parallax_attr .= ' data-parallax-zoom-end="' . esc_attr( $parallax_zoom_end ) . '"';
				
				$data_parallax_attr .= ' data-parallax-blur-start="' . esc_attr( $parallax_blur_start ) . '"';
				$data_parallax_attr .= ' data-parallax-blur-end="' . esc_attr( $parallax_blur_end ) . '"';
				
				$data_parallax_attr .= ' data-parallax-opacity-start="' . esc_attr( $parallax_opacity_start ) . '"';
				$data_parallax_attr .= ' data-parallax-opacity-end="' . esc_attr( $parallax_opacity_end ) . '"';
			}			
		} 

		if ( $background_overlay != '' ) {
			$class[] = $this->prefix . 'background_overlay' . '_' . $background_overlay;
		}
		

		$section_coverage_image_output = '';
		
		if ( $top_section_coverage_image != '' ) { 
			$alt_top_section_coverage_image = get_post_meta($top_section_coverage_image, '_wp_attachment_image_alt', true);
			$alt_top_section_coverage_image = $alt_top_section_coverage_image ? $alt_top_section_coverage_image : $this->shortcode . '_top_section_coverage_image';

			$top_section_coverage_image = wp_get_attachment_image_src( $top_section_coverage_image, 'full' );
			if ( isset($top_section_coverage_image[0]) ) {
				$top_section_coverage_image = $top_section_coverage_image[0];
				$section_coverage_image_output .= 
					'<div class="' . esc_attr( $this->shortcode ) . '_top_section_coverage_image"><img src="' . esc_url( $top_section_coverage_image ) . '" alt="' . esc_attr($alt_top_section_coverage_image) . '" /></div>';
				$class[] = $this->prefix . 'top_section_coverage_image';
				$class[] = $this->shortcode . '_with_top_coverage_image';
			}
		}
		
		if ( $bottom_section_coverage_image != '' ) {
			$alt_bottom_section_coverage_image = get_post_meta($bottom_section_coverage_image, '_wp_attachment_image_alt', true);
			$alt_bottom_section_coverage_image = $alt_bottom_section_coverage_image ? $alt_bottom_section_coverage_image : $this->shortcode . '_bottom_section_coverage_image';

			$bottom_section_coverage_image = wp_get_attachment_image_src( $bottom_section_coverage_image, 'full' );
			if ( isset($bottom_section_coverage_image[0]) ) {
				$bottom_section_coverage_image = $bottom_section_coverage_image[0];
				$section_coverage_image_output .= 
					'<div class="' . esc_attr( $this->shortcode ) . '_bottom_section_coverage_image"><img src="' . esc_url( $bottom_section_coverage_image ) . '" alt="' . esc_attr($alt_bottom_section_coverage_image) . '" /></div>';
				$class[] = $this->prefix . 'bottom_section_coverage_image';
				$class[] = $this->shortcode . '_with_bottom_coverage_image';
			}
		}

		$id_attr = '';
		if ( $el_id == '' ) {
			$el_id = uniqid( 'bt_bb_section' );
		}
		$id_attr = 'id="' . esc_attr( $el_id ) . '"';

		$background_video_attr = '';

		$video_html = '';

		if ( $background_video_yt != '' ) {
			wp_enqueue_style( 'bt_bb_style_yt', plugin_dir_url( __FILE__ ) . 'jquery.mb.YTPlayer.min.css', array(), BT_BB_VERSION );
			wp_enqueue_script( 
				'bt_bb_yt',
				plugin_dir_url( __FILE__ ) . 'jquery.mb.YTPlayer.min.js',
				array( 'jquery' ),
				BT_BB_VERSION,
				true
			);

			$class[] = $this->prefix . 'background_video_yt';

			if ( $yt_video_settings == '' ) {
				$yt_video_settings = 'showControls:false,showYTLogo:false,startAt:0,loop:true,mute:true,stopMovieOnBlur:false,opacity:1';
				// $yt_video_settings = '';
			}
			
			// Settings the element decides, not the text field, so they are applied on
			// top of whatever the author wrote rather than appended to it.
			$yt_video_overrides = array(
				'useOnMobile' => $show_video_on_mobile ? true : false,
				'useNoCookie' => false,
			);
			// 'cc_load_policy' => false, 'showAnnotations' => false, 'optimizeDisplay' => true, 'anchor' => 'center,center'

			// The player is handed an object this plugin built and encoded as JSON, not
			// a fragment of JavaScript the author wrote. Escaping the field was never
			// enough on its own: the value used to be spliced in as bare object literal
			// source and the player ran the whole attribute through eval(), and
			// esc_attr() does not encode '}', ')', '(' or ';', so "mute:true}));
			// alert(1);void({a:1" closed the object and ran. See
			// bt_bb_build_yt_player_property() in content_elements_misc/misc.php.
			$background_video_attr = ' ' . 'data-property="' . bt_bb_build_yt_player_property( $background_video_yt, '#' . $el_id, $yt_video_settings, $yt_video_overrides ) . '"';
			
			// The footer script starts the player on this one div and nothing else. It
			// used to look for the class below #el_id, but both are values an author can
			// write into the post by hand, together with a data-property of their own that
			// never went through bt_bb_build_yt_player_property(). The id is random per
			// render so post content cannot carry it; do not replace it with a class, a
			// counter or a selector relative to the section.
			$yt_player_id = 'bt_bb_yt_' . bin2hex( random_bytes( 16 ) );

			$video_html .= '<div id="' . esc_attr( $yt_player_id ) . '" class="' . esc_attr( $this->prefix . 'background_video_yt_inner' ) . '" ' . $background_video_attr . ' ></div>';
			
			$proxy = new BT_BB_YT_Video_Proxy( $yt_player_id );
			add_action( 'wp_footer', array( $proxy, 'js_init' ) );

		} else if ( ( $background_video_mp4 != '' || $background_video_ogg != '' || $background_video_webm != '' ) && ! ( wp_is_mobile() && ! $show_video_on_mobile ) ) {
			$class[] = $this->prefix . 'video';
			if ( ! $show_video_on_mobile ) $class[] = $this->prefix . 'hide_video_on_mobile';
			$video_html = '<video autoplay loop muted playsinline onplay="if ( window.bt_bb_video_callback ) { window.bt_bb_video_callback( this ); } else { let t = this; jQuery( document ).ready(function() { window.bt_bb_video_callback( t ); }); }">';
			if ( $background_video_mp4 != '' ) {
				$video_html .= '<source src="' . esc_url_raw( $background_video_mp4 ) . '" type="video/mp4">';
			}
			if ( $background_video_ogg != '' ) {
				$video_html .= '<source src="' . esc_url_raw( $background_video_ogg ) . '" type="video/ogg">';
			}
			if ( $background_video_webm != '' ) {
				$video_html .= '<source src="' . esc_url_raw( $background_video_webm ) . '" type="video/webm">';
			}
			$video_html .= '</video>';
		}

		$style_attr = '';
		$el_style = apply_filters( $this->shortcode . '_style', $el_style, $atts );
		if ( $el_style != '' ) {
			$style_attr = 'style="' . esc_attr( $el_style ) . '"';
		}

		$background_image_holder_style_attr = '';
		if ( $background_image_holder_style != '' ) {
			$background_image_holder_style_attr = 'style="' . esc_attr( $background_image_holder_style ) . '"';
		}
		
		$this->responsive_data_override_class(
			$class, $data_override_class,
			array(
				'prefix' => $this->prefix,
				'param' => 'top_spacing',
				'value' => $top_spacing
			)
		);
		
		$this->responsive_data_override_class(
			$class, $data_override_class,
			array(
				'prefix' => $this->prefix,
				'param' => 'bottom_spacing',
				'value' => $bottom_spacing
			)
		);
		
		do_action( $this->shortcode . '_before_extra_responsive_param' );
		foreach ( $this->extra_responsive_data_override_param as $p ) {
			if ( ! is_array( $atts ) || ! array_key_exists( $p, $atts ) ) continue;
			$this->responsive_data_override_class(
				$class, $data_override_class,
				apply_filters( $this->shortcode . '_responsive_data_override', array(
					'prefix' => $this->prefix,
					'param' => $p,
					'value' => $atts[ $p ],
				) )
			);
		}

		$class = apply_filters( $this->shortcode . '_class', $class, $atts );
		$class_attr = implode( ' ', $class );
		
		if ( $el_class != '' ) {
			$class_attr = $class_attr . ' ' . $el_class;
		}

		$output = '<section ' . $id_attr . ' class="' . esc_attr( $class_attr ) . '" ' . $style_attr . ' data-bt-override-class="' . htmlspecialchars( json_encode( $data_override_class, JSON_FORCE_OBJECT ), ENT_QUOTES, 'UTF-8' ) . '">';
		$output .= $video_html;
			if ( $background_image_url != '' || BT_BB_FE::$editor_active ) $output .= '<div class="bt_bb_background_image_holder_wrapper"><div class="' . esc_attr( implode( ' ', $background_image_holder_class ) ) . '" '. $background_image_data_attr . $data_parallax_attr . ' ' . $background_image_holder_style_attr . '></div></div>';
			$output .= '<div class="' . esc_attr( $this->prefix ) . 'port">';
				$output .= '<div class="' . esc_attr( $this->prefix ) . 'cell">';
					$output .= '<div class="' . esc_attr( $this->prefix ) . 'cell_inner">';
					$output .= do_shortcode( $content );
					$output .= '</div><!-- cell_inner -->';
				$output .= '</div><!-- cell -->';
			$output .= '</div><!-- port -->';
			
			$output .= $section_coverage_image_output;

		$output .= '</section>';
		
		$output = apply_filters( 'bt_bb_general_output', $output, $atts );
		$output = apply_filters( $this->shortcode . '_output', $output, $atts );

		return $output;

	}

	function map_shortcode() {
		
		// require_once( dirname(__FILE__) . '/../../content_elements_misc/misc.php' );
		$color_scheme_arr = bt_bb_get_color_scheme_param_array();

		bt_bb_map( $this->shortcode, array( 'name' => esc_html__( 'Section', 'bold-page-builder' ), 'description' => esc_html__( 'Basic root element', 'bold-page-builder' ), 'root' => true, 'container' => 'vertical', 'accept' => array( 'bt_bb_row' => true ), 'toggle' => true, 'auto_add' => 'bt_bb_row', 'show_settings_on_create' => false,
			'params' => array( 
				array( 'param_name' => 'layout', 'type' => 'dropdown', 'default' => 'boxed_1200', 'heading' => esc_html__( 'Layout', 'bold-page-builder' ), 'group' => esc_html__( 'General', 'bold-page-builder' ), 'weight' => 0, 'preview' => true,
					'value' => array(
						esc_html__( 'Boxed (800px)', 'bold-page-builder' ) => 'boxed_800',
						esc_html__( 'Boxed (900px)', 'bold-page-builder' ) => 'boxed_900',
						esc_html__( 'Boxed (1000px)', 'bold-page-builder' ) => 'boxed_1000',
						esc_html__( 'Boxed (1100px)', 'bold-page-builder' ) => 'boxed_1100',
						esc_html__( 'Boxed (1200px)', 'bold-page-builder' ) => 'boxed_1200',
						esc_html__( 'Boxed (1300px)', 'bold-page-builder' ) => 'boxed_1300',
						esc_html__( 'Boxed (1400px)', 'bold-page-builder' ) => 'boxed_1400',
						esc_html__( 'Boxed (1500px)', 'bold-page-builder' ) => 'boxed_1500',
						esc_html__( 'Boxed (1600px)', 'bold-page-builder' ) => 'boxed_1600',
						esc_html__( 'Boxed (1700px)', 'bold-page-builder' ) => 'boxed_1700',
						esc_html__( 'Boxed (1800px)', 'bold-page-builder' ) => 'boxed_1800',
						esc_html__( 'Wide', 'bold-page-builder' ) => 'wide'
					)
				),
				array( 'param_name' => 'top_spacing', 'type' => 'dropdown', 'heading' => esc_html__( 'Top spacing', 'bold-page-builder' ), 'preview' => true, 'responsive_override' => true,
					'value' => array(
						esc_html__( 'No spacing', 'bold-page-builder' ) => 'none',
						esc_html__( 'Extra small', 'bold-page-builder' ) => 'extra_small',
						esc_html__( 'Small', 'bold-page-builder' ) => 'small',		
						esc_html__( 'Normal', 'bold-page-builder' ) => 'normal',
						esc_html__( 'Medium', 'bold-page-builder' ) => 'medium',
						esc_html__( 'Large', 'bold-page-builder' ) => 'large',
						esc_html__( 'Extra large', 'bold-page-builder' ) => 'extra_large',
						esc_html__( '5px', 'bold-page-builder' ) => '5',
						esc_html__( '10px', 'bold-page-builder' ) => '10',
						esc_html__( '15px', 'bold-page-builder' ) => '15',
						esc_html__( '20px', 'bold-page-builder' ) => '20',
						esc_html__( '25px', 'bold-page-builder' ) => '25',
						esc_html__( '30px', 'bold-page-builder' ) => '30',
						esc_html__( '35px', 'bold-page-builder' ) => '35',
						esc_html__( '40px', 'bold-page-builder' ) => '40',
						esc_html__( '45px', 'bold-page-builder' ) => '45',
						esc_html__( '50px', 'bold-page-builder' ) => '50',
						esc_html__( '55px', 'bold-page-builder' ) => '55',
						esc_html__( '60px', 'bold-page-builder' ) => '60',
						esc_html__( '65px', 'bold-page-builder' ) => '65',
						esc_html__( '70px', 'bold-page-builder' ) => '70',
						esc_html__( '75px', 'bold-page-builder' ) => '75',
						esc_html__( '80px', 'bold-page-builder' ) => '80',
						esc_html__( '85px', 'bold-page-builder' ) => '85',
						esc_html__( '90px', 'bold-page-builder' ) => '90',
						esc_html__( '95px', 'bold-page-builder' ) => '95',
						esc_html__( '100px', 'bold-page-builder' ) => '100'
					)
				),
				array( 'param_name' => 'bottom_spacing', 'type' => 'dropdown', 'heading' => esc_html__( 'Bottom spacing', 'bold-page-builder' ), 'preview' => true, 'responsive_override' => true,
					'value' => array(
						esc_html__( 'No spacing', 'bold-page-builder' ) 	=> 'none',
						esc_html__( 'Extra small', 'bold-page-builder' ) => 'extra_small',
						esc_html__( 'Small', 'bold-page-builder' ) 		=> 'small',		
						esc_html__( 'Normal', 'bold-page-builder' ) 		=> 'normal',
						esc_html__( 'Medium', 'bold-page-builder' ) 		=> 'medium',
						esc_html__( 'Large', 'bold-page-builder' ) 		=> 'large',
						esc_html__( 'Extra large', 'bold-page-builder' ) => 'extra_large',
						esc_html__( '5px', 'bold-page-builder' ) => '5',
						esc_html__( '10px', 'bold-page-builder' ) => '10',
						esc_html__( '15px', 'bold-page-builder' ) => '15',
						esc_html__( '20px', 'bold-page-builder' ) => '20',
						esc_html__( '25px', 'bold-page-builder' ) => '25',
						esc_html__( '30px', 'bold-page-builder' ) => '30',
						esc_html__( '35px', 'bold-page-builder' ) => '35',
						esc_html__( '40px', 'bold-page-builder' ) => '40',
						esc_html__( '45px', 'bold-page-builder' ) => '45',
						esc_html__( '50px', 'bold-page-builder' ) => '50',
						esc_html__( '55px', 'bold-page-builder' ) => '55',
						esc_html__( '60px', 'bold-page-builder' ) => '60',
						esc_html__( '65px', 'bold-page-builder' ) => '65',
						esc_html__( '70px', 'bold-page-builder' ) => '70',
						esc_html__( '75px', 'bold-page-builder' ) => '75',
						esc_html__( '80px', 'bold-page-builder' ) => '80',
						esc_html__( '85px', 'bold-page-builder' ) => '85',
						esc_html__( '90px', 'bold-page-builder' ) => '90',
						esc_html__( '95px', 'bold-page-builder' ) => '95',
						esc_html__( '100px', 'bold-page-builder' ) => '100'
					)
				),
				array( 'param_name' => 'full_screen', 'type' => 'dropdown', 'heading' => esc_html__( 'Full screen', 'bold-page-builder' ), 
					'value' => array(
						esc_html__( 'No', 'bold-page-builder' )  => '',
						esc_html__( 'Yes', 'bold-page-builder' ) => 'yes'
					)
				),
				array( 'param_name' => 'vertical_align', 'type' => 'dropdown', 'heading' => esc_html__( 'Vertical align (for fullscreen section)', 'bold-page-builder' ), 'preview' => true,
					'value' => array(
						esc_html__( 'Top', 'bold-page-builder' )    => 'top',
						esc_html__( 'Middle', 'bold-page-builder' ) => 'middle',
						esc_html__( 'Bottom', 'bold-page-builder' ) => 'bottom'					
					)
				),
				array( 'param_name' => 'color_scheme', 'type' => 'dropdown', 'heading' => esc_html__( 'Color scheme', 'bold-page-builder' ), 'description' => esc_html__( 'Define color schemes in Bold Builder settings or define accent and alternate colors in theme customizer (if avaliable)', 'bold-page-builder' ), 'value' => $color_scheme_arr, 'preview' => true, 'group' => esc_html__( 'Design', 'bold-page-builder' )  ),
				array( 'param_name' => 'background_color', 'type' => 'colorpicker', 'heading' => esc_html__( 'Background color', 'bold-page-builder' ), 'group' => esc_html__( 'Design', 'bold-page-builder' ), 'preview' => true ),
				array( 'param_name' => 'background_image', 'type' => 'attach_image',  'preview' => true, 'heading' => esc_html__( 'Background image', 'bold-page-builder' ), 'group' => esc_html__( 'Design', 'bold-page-builder' ) ),
				array( 'param_name' => 'lazy_load', 'type' => 'dropdown', 'default' => 'yes', 'heading' => esc_html__( 'Lazy load background image', 'bold-page-builder' ),
					'value' => array(
						esc_html__( 'No', 'bold-page-builder' )  => 'no',
						esc_html__( 'Yes', 'bold-page-builder' ) => 'yes'
					)
				),
				array( 'param_name' => 'background_overlay', 'type' => 'dropdown', 'heading' => esc_html__( 'Background overlay', 'bold-page-builder' ), 'group' => esc_html__( 'Design', 'bold-page-builder' ), 
					'value' => array(
						esc_html__( 'No overlay', 'bold-page-builder' )     => '',
						esc_html__( 'Light stripes', 'bold-page-builder' )  => 'light_stripes',
						esc_html__( 'Dark stripes', 'bold-page-builder' )   => 'dark_stripes',
						esc_html__( 'Light solid', 'bold-page-builder' )    => 'light_solid',
						esc_html__( 'Dark solid', 'bold-page-builder' )     => 'dark_solid',
						esc_html__( 'Light gradient', 'bold-page-builder' ) => 'light_gradient',
						esc_html__( 'Dark gradient', 'bold-page-builder' )  => 'dark_gradient'
					)
				),
				array( 'param_name' => 'parallax', 'type' => 'textfield', 'heading' => esc_html__( 'Parallax', 'bold-page-builder' ), 'placeholder' => esc_html__( 'E.g. 0.7, 2 = fixed', 'bold-page-builder' ), 'group' => esc_html__( 'Design', 'bold-page-builder' ) ),
				array( 'param_name' => 'parallax_offset', 'type' => 'textfield', 'heading' => esc_html__( 'Parallax offset in px', 'bold-page-builder' ), 'placeholder' => esc_html__( 'E.g. -100', 'bold-page-builder' ), 'group' => esc_html__( 'Design', 'bold-page-builder' ) ),
				array( 'param_name' => 'parallax_zoom_start', 'type' => 'textfield', 'heading' => esc_html__( 'Background parallax zoom start', 'bold-page-builder' ), 'placeholder' => esc_html__( 'E.g. 1', 'bold-page-builder' ), 'group' => esc_html__( 'Design', 'bold-page-builder' ) ),
				array( 'param_name' => 'parallax_zoom_end', 'type' => 'textfield', 'heading' => esc_html__( 'Background parallax zoom end', 'bold-page-builder' ), 'placeholder' => esc_html__( 'E.g. 2', 'bold-page-builder' ), 'group' => esc_html__( 'Design', 'bold-page-builder' ) ),
				array( 'param_name' => 'parallax_blur_start', 'type' => 'textfield', 'heading' => esc_html__( 'Background parallax blur start', 'bold-page-builder' ), 'placeholder' => esc_html__( 'E.g. 0', 'bold-page-builder' ), 'group' => esc_html__( 'Design', 'bold-page-builder' ) ),
				array( 'param_name' => 'parallax_blur_end', 'type' => 'textfield', 'heading' => esc_html__( 'Background parallax blur end', 'bold-page-builder' ), 'placeholder' => esc_html__( 'E.g. 10', 'bold-page-builder' ), 'group' => esc_html__( 'Design', 'bold-page-builder' ) ),
				array( 'param_name' => 'parallax_opacity_start', 'type' => 'textfield', 'heading' => esc_html__( 'Background parallax opacity start', 'bold-page-builder' ), 'placeholder' => esc_html__( 'E.g. 1', 'bold-page-builder' ), 'group' => esc_html__( 'Design', 'bold-page-builder' ) ),
				array( 'param_name' => 'parallax_opacity_end', 'type' => 'textfield', 'heading' => esc_html__( 'Background parallax opacity end', 'bold-page-builder' ), 'placeholder' => esc_html__( 'E.g. 0', 'bold-page-builder' ), 'group' => esc_html__( 'Design', 'bold-page-builder' ) ),
				array( 'param_name' => 'top_section_coverage_image', 'type' => 'attach_image',  'preview' => true, 'heading' => esc_html__( 'Top coverage image', 'bold-page-builder' ), 'group' => esc_html__( 'Design', 'bold-page-builder' ) ),
				array( 'param_name' => 'bottom_section_coverage_image', 'type' => 'attach_image',  'preview' => true, 'heading' => esc_html__( 'Bottom coverage image', 'bold-page-builder' ), 'group' => esc_html__( 'Design', 'bold-page-builder' ) ),
				
				array( 'param_name' => 'background_video_yt', 'type' => 'textfield', 'heading' => esc_html__( 'YouTube background video', 'bold-page-builder' ), 'placeholder' => esc_html__( 'Enter video URL', 'bold-page-builder' ), 'group' => esc_html__( 'Video', 'bold-page-builder' ) ),
				array( 'param_name' => 'yt_video_settings', 'type' => 'textfield', 'heading' => esc_html__( 'YouTube video settings', 'bold-page-builder' ), 'placeholder' => esc_html__( 'E.g. startAt:20, mute:true, stopMovieOnBlur:false', 'bold-page-builder' ), 'group' => esc_html__( 'Video', 'bold-page-builder' ) ),
				array( 'param_name' => 'background_video_mp4', 'type' => 'textfield', 'heading' => esc_html__( 'MP4 background video', 'bold-page-builder' ), 'placeholder' => esc_html__( 'Enter video URL'
					, 'bold-page-builder' ), 'group' => esc_html__( 'Video', 'bold-page-builder' ) ),
				array( 'param_name' => 'background_video_ogg', 'type' => 'textfield', 'heading' => esc_html__( 'OGG background video', 'bold-page-builder' ), 'placeholder' => esc_html__( 'Enter video URL', 'bold-page-builder' ), 'group' => esc_html__( 'Video', 'bold-page-builder' ) ),
				array( 'param_name' => 'background_video_webm', 'type' => 'textfield', 'heading' => esc_html__( 'WEBM background video', 'bold-page-builder' ), 'placeholder' => esc_html__( 'Enter video URL', 'bold-page-builder' ), 'group' => esc_html__( 'Video', 'bold-page-builder' ) ),
				array( 'param_name' => 'show_video_on_mobile',  'type' => 'checkbox', 'value' => array( esc_html__( 'Yes', 'bold-page-builder' ) => 'yes' ), 'default' => '', 'heading' => esc_html__( 'Show video on mobile devices', 'bold-page-builder' ), 'group' => esc_html__( 'Video', 'bold-page-builder' ) )
			)
		) );		

	} 

}

class BT_BB_YT_Video_Proxy {
	public $player_id;
	function __construct( $player_id ) {
		$this->player_id = $player_id;
	}
	public function js_init() {
		// Only ever the id this plugin generated for the div it rendered, see
		// bt_bb_section::handle_shortcode(). Encoded for a <script> context all the
		// same: esc_html() is the wrong tool here, entities are not decoded there.
		$player_id = wp_json_encode(
			(string) $this->player_id,
			JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
		);
		if ( $player_id === false ) {
			return;
		}
		wp_add_inline_script( 'bt_bb_yt', 'jQuery(function() { jQuery( document.getElementById( ' . $player_id . ' ) ).YTPlayer();});' );
	}

}