<?php
/**
 * Batch-convert existing WordPress post_content into native-ish Elementor
 * widgets (Text Editor per top-level block) stored in _elementor_data.
 *
 * Run with: wp eval-file /var/www/html/wp-content/apply_elementor_all.php
 */

if ( ! defined( 'ABSPATH' ) ) {
    require_once __DIR__ . '/wp-load.php';
}

function mbfs_strip_outer_wrappers( $content ) {
    $content = preg_replace( '/^\s*<article[^>]*>\s*/i', '', $content );
    $content = preg_replace( '/\s*<\/article>\s*$/i', '', $content );
    $content = preg_replace( '/^\s*<div class="my-best-feng-shui-postcontent clearfix"\s*>\s*/i', '', $content );
    $content = preg_replace( '/\s*<\/div>\s*$/i', '', $content );
    return trim( $content );
}

function mbfs_elementor_widget_text_editor( $html ) {
    return array(
        'id'         => mbfs_new_elementor_id(),
        'elType'     => 'widget',
        'widgetType' => 'text-editor',
        'isInner'    => false,
        'settings'   => array(
            'editor' => $html,
            'align'  => 'left',
        ),
        'elements'   => array(),
    );
}

function mbfs_elementor_widget_image( $url, $alt = '', $link = '' ) {
    $image = array( 'url' => $url, 'id' => '' );
    if ( $alt ) {
        $image['alt'] = $alt;
    }
    $settings = array(
        'image'      => $image,
        'image_size' => 'full',
        'align'      => 'center',
    );
    if ( $alt ) {
        $settings['alt'] = $alt;
    }
    if ( $link ) {
        $settings['link_to'] = 'custom';
        $settings['link']    = array( 'url' => $link, 'is_external' => '', 'nofollow' => '' );
    }
    return array(
        'id'         => mbfs_new_elementor_id(),
        'elType'     => 'widget',
        'widgetType' => 'image',
        'isInner'    => false,
        'settings'   => $settings,
        'elements'   => array(),
    );
}

function mbfs_elementor_widget_video( $url ) {
    return array(
        'id'         => mbfs_new_elementor_id(),
        'elType'     => 'widget',
        'widgetType' => 'video',
        'isInner'    => false,
        'settings'   => array(
            'video_type' => 'youtube',
            'youtube_url' => $url,
            'autoplay'   => '',
            'controls'   => 'yes',
            'rel'        => 'no',
        ),
        'elements'   => array(),
    );
}

function mbfs_new_elementor_id() {
    return strtolower( wp_generate_password( 8, false, false ) );
}

function mbfs_node_to_html( DOMNode $node ) {
    $doc = new DOMDocument();
    $doc->encoding = 'UTF-8';
    $imported = $doc->importNode( $node, true );
    $doc->appendChild( $imported );
    $html = $doc->saveHTML( $imported );
    return preg_replace( '/^<!DOCTYPE[^>]*>\n?/', '', $html );
}

function mbfs_convert_to_elementor( $post_id, $content ) {
    $content = mbfs_strip_outer_wrappers( $content );
    if ( empty( $content ) ) {
        return false;
    }

    $dom = new DOMDocument();
    $dom->encoding = 'UTF-8';
    libxml_use_internal_errors( true );
    $dom->loadHTML( '<?xml encoding="UTF-8" ?><body>' . $content . '</body>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD );
    libxml_clear_errors();

    $body  = $dom->getElementsByTagName( 'body' )->item( 0 );
    $widgets = array();

    if ( $body ) {
        foreach ( $body->childNodes as $child ) {
            if ( $child->nodeType === XML_TEXT_NODE && trim( $child->nodeValue ) === '' ) {
                continue;
            }
            if ( $child->nodeType === XML_COMMENT_NODE ) {
                continue;
            }

            if ( $child->nodeType === XML_ELEMENT_NODE ) {
                $tag = strtolower( $child->nodeName );
                $html = mbfs_node_to_html( $child );

                // Plain <img> at top level.
                if ( $tag === 'img' ) {
                    $src = $child->getAttribute( 'src' );
                    $alt = $child->getAttribute( 'alt' );
                    $widgets[] = mbfs_elementor_widget_image( $src, $alt );
                    continue;
                }

                // Plain <iframe> at top level.
                if ( $tag === 'iframe' ) {
                    $src = $child->getAttribute( 'src' );
                    $widgets[] = mbfs_elementor_widget_video( $src );
                    continue;
                }

                // <p> containing only an <img> or <iframe>: extract as image/video.
                if ( $tag === 'p' ) {
                    $children = array();
                    foreach ( $child->childNodes as $c ) {
                        if ( $c->nodeType === XML_ELEMENT_NODE ) {
                            $children[] = $c;
                        } elseif ( $c->nodeType === XML_TEXT_NODE && trim( $c->nodeValue ) !== '' ) {
                            $children[] = 'text';
                        }
                    }
                    if ( count( $children ) === 1 && $children[0] instanceof DOMElement ) {
                        $inner = $children[0];
                        if ( strtolower( $inner->nodeName ) === 'img' ) {
                            $src = $inner->getAttribute( 'src' );
                            $alt = $inner->getAttribute( 'alt' );
                            $link = '';
                            $widgets[] = mbfs_elementor_widget_image( $src, $alt, $link );
                            continue;
                        }
                        if ( strtolower( $inner->nodeName ) === 'iframe' ) {
                            $src = $inner->getAttribute( 'src' );
                            $widgets[] = mbfs_elementor_widget_video( $src );
                            continue;
                        }
                    }
                }
            }

            $html = mbfs_node_to_html( $child );
            if ( trim( strip_tags( $html ) ) === '' && strpos( $html, '<img' ) === false && strpos( $html, '<iframe' ) === false ) {
                continue;
            }
            $widgets[] = mbfs_elementor_widget_text_editor( $html );
        }
    }

    if ( empty( $widgets ) ) {
        return false;
    }

    $data = array(
        array(
            'id'       => mbfs_new_elementor_id(),
            'elType'   => 'container',
            'isInner'  => false,
            'settings' => array(
                'content_width'    => 'full',
                'flex_direction'   => 'column',
                'flex_align_items' => 'stretch',
                'padding'          => array(
                    'unit'     => 'px',
                    'top'      => '0',
                    'right'    => '0',
                    'bottom'   => '0',
                    'left'     => '0',
                    'isLinked' => true,
                ),
            ),
            'elements' => $widgets,
        ),
    );

    $json = wp_json_encode( $data );
    update_post_meta( $post_id, '_elementor_data', wp_slash( $json ) );
    update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
    update_post_meta( $post_id, '_elementor_template_type', 'wp-' . get_post_type( $post_id ) );

    return true;
}

// Exclude WooCommerce functional pages, the homepage, and product-category pages.
$exclude_slugs = array(
    'cart', 'checkout', 'my-account', 'wishlist', 'home-2',
);
$exclude_ids   = array(
    get_option( 'page_on_front' ),
    13344,
);

$posts = get_posts(
    array(
        'post_type'   => array( 'post', 'page' ),
        'post_status' => 'publish',
        'numberposts' => -1,
        'fields'      => 'ids',
    )
);

$converted = 0;
$skipped   = 0;

foreach ( $posts as $post_id ) {
    if ( in_array( $post_id, $exclude_ids, true ) ) {
        $skipped++;
        continue;
    }

    $post = get_post( $post_id );
    if ( ! $post ) {
        continue;
    }

    if ( in_array( $post->post_name, $exclude_slugs, true ) ) {
        $skipped++;
        continue;
    }

    // Skip product-category placeholder pages.
    if ( strpos( $post->post_name, 'product-category' ) !== false ) {
        $skipped++;
        continue;
    }

    $content = $post->post_content;
    if ( empty( trim( $content ) ) ) {
        $skipped++;
        continue;
    }

    if ( mbfs_convert_to_elementor( $post_id, $content ) ) {
        $converted++;
    } else {
        $skipped++;
    }
}

echo "Converted: $converted\nSkipped:   $skipped\n";

if ( function_exists( 'elementor' ) ) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}
