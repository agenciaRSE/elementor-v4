// Read-only. Paste the body into novamira/execute-php (code parameter) or run it with `wp eval-file`.
// Returns the Elementor versions, every registered atomic element (e-*) with its default children
// and Elementor's own structure notes, the atomic widgets, the atomic experiments and why the
// Pro carousel is missing when it is.
$el    = \Elementor\Plugin::$instance;
$out   = [
	'elementor' => defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : null,
	'pro'       => defined( 'ELEMENTOR_PRO_VERSION' ) ? ELEMENTOR_PRO_VERSION : null,
];
$describe = function ( $obj ) {
	$cls = get_class( $obj );
	return property_exists( $cls, 'widget_description' ) ? $cls::$widget_description : '';
};
$children = function ( $config ) {
	$list = [];
	foreach ( $config['default_children'] ?? [] as $ch ) {
		$list[] = ( 'widget' === ( $ch['elType'] ?? '' ) ) ? ( $ch['widgetType'] ?? '?' ) : ( $ch['elType'] ?? '?' );
	}
	return $list;
};
foreach ( $el->elements_manager->get_element_types() as $type => $obj ) {
	if ( 0 !== strpos( $type, 'e-' ) ) {
		continue;
	}
	$config = method_exists( $obj, 'get_initial_config' ) ? $obj->get_initial_config() : [];
	$out['elements'][ $type ] = array_filter( [
		'children' => $children( $config ),
		'about'    => $describe( $obj ),
	] );
}
foreach ( $el->widgets_manager->get_widget_types() as $type => $obj ) {
	if ( 0 === strpos( $type, 'e-' ) ) {
		$out['widgets'][ $type ] = $describe( $obj );
	}
}
foreach ( $el->experiments->get_features() as $key => $f ) {
	if ( preg_match( '/atomic|opt_in_v4|collection_loop|e_pro_/', $key ) ) {
		$out['experiments'][ $key ] = $el->experiments->is_feature_active( $key ) ? 'on' : 'off';
	}
}
if ( defined( 'ELEMENTOR_PRO_VERSION' ) && ! isset( $out['elements']['e-carousel'] ) ) {
	$has = class_exists( '\ElementorPro\License\API' ) && \ElementorPro\License\API::is_licence_has_feature( 'atomic-carousel' );
	$out['carousel'] = version_compare( ELEMENTOR_PRO_VERSION, '4.4', '<' )
		? 'Pro < 4.4: no atomic carousel yet'
		: ( $has ? 'licence has atomic-carousel but e-carousel is not registered: check the atomic experiment' : 'licence lacks the atomic-carousel feature: activate a valid Pro licence' );
}
return $out;
