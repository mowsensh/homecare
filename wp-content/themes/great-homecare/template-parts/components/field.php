<?php
/**
 * Form field component.
 *
 * Arguments:
 *   name      string  Required. Field name attribute.
 *   label     string  Required. Visible label text.
 *   type      string  text|email|tel|textarea|select|file|checkbox. Default 'text'.
 *   required  bool    Default false.
 *   help      string  Hint text below the label. Optional.
 *   error     string  Error message. Presence switches the field to its error state.
 *   options   array   value => label pairs, for type 'select'.
 *   value     string  Current value.
 *   accept    string  accept attribute, for type 'file'.
 *   autocomplete string autocomplete token -- set this, it matters for the audience.
 *   placeholder string Optional. Never a substitute for the label.
 *   class     string  Extra classes.
 *
 * @package great-homecare
 */

defined( 'ABSPATH' ) || exit;

$ghc_args = wp_parse_args(
	$args ?? array(),
	array(
		'name'         => '',
		'label'        => '',
		'type'         => 'text',
		'required'     => false,
		'help'         => '',
		'error'        => '',
		'options'      => array(),
		'value'        => '',
		'accept'       => '',
		'autocomplete' => '',
		'placeholder'  => '',
		'class'        => '',
	)
);

if ( '' === $ghc_args['name'] || '' === $ghc_args['label'] ) {
	return;
}

$ghc_name = sanitize_key( $ghc_args['name'] );
$ghc_id   = 'ghc-field-' . $ghc_name;

$ghc_classes = array( 'ghc-field' );

if ( $ghc_args['error'] ) {
	$ghc_classes[] = 'ghc-field--error';
}

if ( '' !== $ghc_args['class'] ) {
	$ghc_classes[] = $ghc_args['class'];
}

/*
 * Both the hint and the error are wired to the control through
 * aria-describedby, so a screen reader announces them as part of the field
 * rather than as loose text somewhere nearby.
 */
$ghc_described = array();

if ( $ghc_args['help'] ) {
	$ghc_described[] = $ghc_id . '-help';
}

if ( $ghc_args['error'] ) {
	$ghc_described[] = $ghc_id . '-error';
}

$ghc_describedby = $ghc_described
	? ' aria-describedby="' . esc_attr( implode( ' ', $ghc_described ) ) . '"'
	: '';

$ghc_required_attr = $ghc_args['required'] ? ' required aria-required="true"' : '';
$ghc_invalid_attr  = $ghc_args['error'] ? ' aria-invalid="true"' : '';
$ghc_autocomplete  = $ghc_args['autocomplete']
	? ' autocomplete="' . esc_attr( $ghc_args['autocomplete'] ) . '"'
	: '';
$ghc_placeholder = $ghc_args['placeholder']
	? ' placeholder="' . esc_attr( $ghc_args['placeholder'] ) . '"'
	: '';

$ghc_shared = $ghc_required_attr . $ghc_invalid_attr . $ghc_describedby . $ghc_autocomplete;
?>

<div class="<?php echo esc_attr( implode( ' ', $ghc_classes ) ); ?>">

	<label class="ghc-field__label" for="<?php echo esc_attr( $ghc_id ); ?>">
		<?php echo esc_html( $ghc_args['label'] ); ?>
		<?php if ( $ghc_args['required'] ) : ?>
			<span class="ghc-field__required" aria-hidden="true">*</span>
			<span class="ghc-sr-only"><?php esc_html_e( '(required)', 'great-homecare' ); ?></span>
		<?php endif; ?>
	</label>

	<?php if ( $ghc_args['help'] ) : ?>
		<p class="ghc-field__help" id="<?php echo esc_attr( $ghc_id ); ?>-help">
			<?php echo esc_html( $ghc_args['help'] ); ?>
		</p>
	<?php endif; ?>

	<?php if ( 'textarea' === $ghc_args['type'] ) : ?>

		<textarea
			id="<?php echo esc_attr( $ghc_id ); ?>"
			name="<?php echo esc_attr( $ghc_name ); ?>"
			rows="6"
			<?php
			echo $ghc_shared . $ghc_placeholder; // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- Each fragment escaped above.
			?>
		><?php echo esc_textarea( $ghc_args['value'] ); ?></textarea>

	<?php elseif ( 'select' === $ghc_args['type'] ) : ?>

		<?php
		/*
		 * The wrapper exists so the custom dropdown arrow can be a masked
		 * pseudo-element that inherits the surface's heading colour. A <select>
		 * cannot carry a reliable ::after of its own.
		 */
		?>
		<span class="ghc-field__select">
			<select
				id="<?php echo esc_attr( $ghc_id ); ?>"
				name="<?php echo esc_attr( $ghc_name ); ?>"
				<?php
				echo $ghc_shared; // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- Each fragment escaped above.
				?>
			>
				<?php if ( $ghc_args['placeholder'] ) : ?>
					<option value=""><?php echo esc_html( $ghc_args['placeholder'] ); ?></option>
				<?php endif; ?>

				<?php foreach ( (array) $ghc_args['options'] as $ghc_value => $ghc_label ) : ?>
					<option
						value="<?php echo esc_attr( $ghc_value ); ?>"
						<?php selected( $ghc_args['value'], $ghc_value ); ?>
					><?php echo esc_html( $ghc_label ); ?></option>
				<?php endforeach; ?>
			</select>
		</span>

	<?php else : ?>

		<input
			id="<?php echo esc_attr( $ghc_id ); ?>"
			name="<?php echo esc_attr( $ghc_name ); ?>"
			type="<?php echo esc_attr( $ghc_args['type'] ); ?>"
			value="<?php echo esc_attr( $ghc_args['value'] ); ?>"
			<?php
			if ( 'file' === $ghc_args['type'] && $ghc_args['accept'] ) {
				echo ' accept="' . esc_attr( $ghc_args['accept'] ) . '"';
			}
			echo $ghc_shared . $ghc_placeholder; // phpcs:ignore WordPress.Security.EscapingOutput.OutputNotEscaped -- Each fragment escaped above.
			?>
		>

	<?php endif; ?>

	<?php if ( $ghc_args['error'] ) : ?>
		<p class="ghc-field__error" id="<?php echo esc_attr( $ghc_id ); ?>-error">
			<?php
			/*
			 * The icon is meaningful here: it is what tells a colourblind user
			 * this is an error and not a hint, so it is not aria-hidden.
			 */
			ghc_icon( 'close', array( 'label' => __( 'Error', 'great-homecare' ) ) );
			?>
			<span><?php echo esc_html( $ghc_args['error'] ); ?></span>
		</p>
	<?php endif; ?>

</div>
