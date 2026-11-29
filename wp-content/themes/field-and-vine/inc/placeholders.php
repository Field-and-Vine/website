<?php
/**
 * Content not yet available: a section or line whose content doesn't exist
 * yet is hidden rather than shown as a placeholder.
 *
 * A placeholder is text in square brackets, such as "[Quote]" or "[Credit,
 * with agreement]", left in a page for the owners to fill in. It stays in the
 * editor, so they can see what is waiting, and is left out of the page:
 *
 * - Within a line, the placeholder is taken out and the rest of the line stays.
 * - A line, heading or quote that holds only placeholders is left out, and so
 *   is a field shown from an entry's details, such as a facts row's
 *   "Completed", whose value is only a placeholder.
 * - A section, card or other group whose content, besides its label and
 *   heading, is only placeholders is left out whole, so no heading stands
 *   over nothing.
 *
 * @package Field_And_Vine
 */

defined( 'ABSPATH' ) || exit;

/**
 * The pattern of a placeholder, with the space before it.
 *
 * @return string
 */
function field_and_vine_placeholder_pattern() {
	return '/\s*\[[^\[\]<>]{1,300}\]/u';
}

/**
 * Whether some HTML holds content, only placeholders, or nothing.
 *
 * @param string $html HTML.
 * @return string "content", "placeholder" or "empty".
 */
function field_and_vine_text_status( $html ) {
	if ( preg_match( '/<(img|svg|iframe|video|audio|input|select|textarea|form)\b/i', $html ) ) {
		return 'content';
	}
	$text = trim( html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES, 'UTF-8' ) );
	if ( '' === $text ) {
		return 'empty';
	}
	return '' === trim( preg_replace( field_and_vine_placeholder_pattern(), '', $text ) ) ? 'placeholder' : 'content';
}

/**
 * Whether a block is the label or heading of the group it sits in: a heading,
 * a label or number paragraph, or a section heading group.
 *
 * @param array $block Parsed block.
 * @return bool
 */
function field_and_vine_is_title_block( $block ) {
	$class = isset( $block['attrs']['className'] ) ? ' ' . $block['attrs']['className'] . ' ' : '';
	if ( 'core/heading' === $block['blockName'] ) {
		return true;
	}
	if ( 'core/paragraph' === $block['blockName'] ) {
		return false !== strpos( $class, ' is-style-fv-label ' ) || false !== strpos( $class, ' fv-number ' );
	}
	return 'core/group' === $block['blockName'] && false !== strpos( $class, ' fv-head ' );
}

/**
 * Whether a parsed block, as written, holds content, only placeholders, or
 * nothing. A group's label and heading don't count, so a group whose only
 * other content is placeholders counts as placeholders. Blocks whose content
 * comes from elsewhere, such as galleries, queries or a bound field, count as
 * content.
 *
 * @param array $block Parsed block.
 * @return string "content", "placeholder" or "empty".
 */
function field_and_vine_block_status( $block ) {
	if ( ! empty( $block['attrs']['metadata']['bindings'] ) ) {
		return 'content';
	}

	$name = $block['blockName'];
	if ( null === $name ) {
		return field_and_vine_text_status( (string) $block['innerHTML'] );
	}
	if ( in_array( $name, array( 'core/paragraph', 'core/heading', 'core/list-item' ), true ) ) {
		return field_and_vine_text_status( (string) $block['innerHTML'] );
	}
	if ( ! in_array( $name, array( 'core/group', 'core/quote', 'core/columns', 'core/column', 'core/list' ), true ) ) {
		return 'content';
	}

	$statuses = array( field_and_vine_text_status( implode( '', array_filter( (array) $block['innerContent'], 'is_string' ) ) ) );
	foreach ( (array) $block['innerBlocks'] as $inner ) {
		if ( ! field_and_vine_is_title_block( $inner ) ) {
			$statuses[] = field_and_vine_block_status( $inner );
		}
	}

	if ( in_array( 'content', $statuses, true ) ) {
		return 'content';
	}
	return in_array( 'placeholder', $statuses, true ) ? 'placeholder' : 'empty';
}

/**
 * Leaves out a group or quote whose content, besides its label and heading,
 * is only placeholders.
 *
 * @param string|null $pre_render Content from an earlier filter, or null.
 * @param array       $block      Parsed block.
 * @return string|null
 */
function field_and_vine_hide_placeholder_group( $pre_render, $block ) {
	if ( null !== $pre_render || ! in_array( $block['blockName'], array( 'core/group', 'core/quote' ), true ) ) {
		return $pre_render;
	}
	return 'placeholder' === field_and_vine_block_status( $block ) ? '' : null;
}
add_filter( 'pre_render_block', 'field_and_vine_hide_placeholder_group', 10, 2 );

/**
 * Takes placeholders out of a rendered line, heading or quote, including a
 * bound field's value, and leaves the block out if nothing else is left.
 *
 * @param string $content Rendered block.
 * @return string
 */
function field_and_vine_remove_placeholders( $content ) {
	if ( false === strpos( $content, '[' ) || ! preg_match( field_and_vine_placeholder_pattern(), wp_strip_all_tags( $content ) ) ) {
		return $content;
	}

	// Only the text between tags changes, never an attribute. A comma left before the sentence's end, as in "for its owners, [details].", goes too.
	$parts = preg_split( '/(<[^>]*>)/', $content, -1, PREG_SPLIT_DELIM_CAPTURE );
	foreach ( $parts as $index => $part ) {
		if ( '' !== $part && '<' !== $part[0] ) {
			$parts[ $index ] = preg_replace( '/,(?=[.;:!?])/u', '', preg_replace( field_and_vine_placeholder_pattern(), '', $part ) );
		}
	}
	$content = implode( '', $parts );

	return 'empty' === field_and_vine_text_status( $content ) ? '' : $content;
}
foreach ( array( 'core/paragraph', 'core/heading', 'core/list-item', 'core/quote' ) as $field_and_vine_block_name ) {
	add_filter( 'render_block_' . $field_and_vine_block_name, 'field_and_vine_remove_placeholders', 15 );
}
unset( $field_and_vine_block_name );
