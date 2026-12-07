<?php

/**
 * Custom Post Type: Community, rsspostitem, rsseventitem
 * Custom Taxonomies: Communitytype, Communitygrootte
 *
 * @see https://developer.wordpress.org/reference/functions/register_taxonomy/
 * @see https://developer.wordpress.org/reference/functions/get_taxonomy_labels/
 *
 * ----------------------------------------------------- */

//========================================================================================================

//$page_initatieven = get_theme_mod( 'customizer_community_pageid_overview' );
// if ( $page_initatieven ) {
// TODO zorg ervoor dat de slug van de pagina gebruikt wordt in de slug van de commmunity CPT
//	$slug_of_posttype = get_permalink( $page_initatieven );
//	$crumb            = str_replace( get_bloginfo( 'url' ) . '/', '', $slug_of_posttype );
//	$slug_of_posttype = $crumb;
// } else {
$slug_of_posttype = DO_COMMUNITY_CPT;
// }

$args = array(
	'label'               => esc_html__( DO_COMMUNITY_CPT, 'wp-rijkshuisstijl' ),
	'description'         => '',
	'labels'              => array(
		'name'                  => esc_html_x( 'Community\'s', 'post type', 'wp-rijkshuisstijl' ),
		'singular_name'         => esc_html_x( 'Community', 'post type', 'wp-rijkshuisstijl' ),
		'menu_name'             => esc_html_x( 'Community\'s', 'post type', 'wp-rijkshuisstijl' ),
		'name_admin_bar'        => esc_html_x( 'Community', 'post type', 'wp-rijkshuisstijl' ),
		'archives'              => esc_html_x( 'Overzicht community\'s', 'post type', 'wp-rijkshuisstijl' ),
		'attributes'            => esc_html_x( 'Eigenschappen community', 'post type', 'wp-rijkshuisstijl' ),
		'parent_item_colon'     => esc_html_x( 'Parent Map:', 'post type', 'wp-rijkshuisstijl' ),
		'all_items'             => esc_html_x( 'Alle community\'s', 'post type', 'wp-rijkshuisstijl' ),
		'add_new_item'          => esc_html_x( 'Community toevoegen', 'post type', 'wp-rijkshuisstijl' ),
		'add_new'               => esc_html_x( 'Toevoegen', 'post type', 'wp-rijkshuisstijl' ),
		'new_item'              => esc_html_x( 'Nieuw community', 'post type', 'wp-rijkshuisstijl' ),
		'edit_item'             => esc_html_x( 'Bewerk community', 'post type', 'wp-rijkshuisstijl' ),
		'update_item'           => esc_html_x( 'Update community', 'post type', 'wp-rijkshuisstijl' ),
		'view_item'             => esc_html_x( 'Bekijk community', 'post type', 'wp-rijkshuisstijl' ),
		'view_items'            => esc_html_x( 'Bekijk community\'s', 'post type', 'wp-rijkshuisstijl' ),
		'search_items'          => esc_html_x( 'Zoek community', 'post type', 'wp-rijkshuisstijl' ),
		'not_found'             => esc_html_x( 'Not found', 'post type', 'wp-rijkshuisstijl' ),
		'not_found_in_trash'    => esc_html_x( 'Not found in Trash', 'post type', 'wp-rijkshuisstijl' ),
		'featured_image'        => esc_html_x( 'Featured Image', 'post type', 'wp-rijkshuisstijl' ),
		'set_featured_image'    => esc_html_x( 'Set featured image', 'post type', 'wp-rijkshuisstijl' ),
		'remove_featured_image' => esc_html_x( 'Remove featured image', 'post type', 'wp-rijkshuisstijl' ),
		'use_featured_image'    => esc_html_x( 'Use as featured image', 'post type', 'wp-rijkshuisstijl' ),
		'insert_into_item'      => esc_html_x( 'Insert into Map', 'post type', 'wp-rijkshuisstijl' ),
		'uploaded_to_this_item' => esc_html_x( 'Uploaded to this community', 'post type', 'wp-rijkshuisstijl' ),
		'items_list'            => esc_html_x( 'Map list', 'post type', 'wp-rijkshuisstijl' ),
		'items_list_navigation' => esc_html_x( 'Maps list navigation', 'post type', 'wp-rijkshuisstijl' ),
		'filter_items_list'     => esc_html_x( 'Filter community list', 'post type', 'wp-rijkshuisstijl' ),
	),
	'supports'            => array( 'title', 'author', 'excerpt', 'editor', 'thumbnail' ),
	'hierarchical'        => false,
	'public'              => true,
	'show_ui'             => true,
	'show_in_menu'        => true,
	'show_in_admin_bar'   => true,
	'show_in_nav_menus'   => true,
	'can_export'          => true,
	'has_archive'         => false,
	'exclude_from_search' => false,
	'publicly_queryable'  => true,
	"show_in_rest"        => true,
	'rewrite'             => array( 'slug' => $slug_of_posttype ),
	'capability_type'     => 'post'
);

register_post_type( DO_COMMUNITY_CPT, $args );

// add tags to this CPT
register_taxonomy_for_object_type( 'post_tag', DO_COMMUNITY_CPT );

//========================================================================================================
// arguments for DO_COMMUNITY_RSS_FEED_POSTS
// These are shared for both CPTs:

$args = array(
    'label'               => esc_html__( DO_COMMUNITY_RSS_FEED_POSTS, 'wp-rijkshuisstijl' ),
    'description'         => '',
    'labels'              => array(
        'name'                  => esc_html_x( 'DO_COMMUNITY_RSS_FEED_POSTS', 'post type', 'wp-rijkshuisstijl' ),
        'singular_name'         => esc_html_x( 'DO_COMMUNITY_RSS_FEED_POSTS', 'post type', 'wp-rijkshuisstijl' ),
        'menu_name'             => esc_html_x( 'DO_COMMUNITY_RSS_FEED_POSTS', 'post type', 'wp-rijkshuisstijl' ),
        'name_admin_bar'        => esc_html_x( 'DO_COMMUNITY_RSS_FEED_POSTS', 'post type', 'wp-rijkshuisstijl' ),
        'archives'              => esc_html_x( 'DO_COMMUNITY_RSS_FEED_POSTS', 'post type', 'wp-rijkshuisstijl' ),
        'attributes'            => esc_html_x( 'DO_COMMUNITY_RSS_FEED_POSTS', 'post type', 'wp-rijkshuisstijl' ),
        'parent_item_colon'     => esc_html_x( 'DO_COMMUNITY_RSS_FEED_POSTS', 'post type', 'wp-rijkshuisstijl' ),
        'all_items'             => esc_html_x( 'DO_COMMUNITY_RSS_FEED_POSTS', 'post type', 'wp-rijkshuisstijl' ),
        'add_new_item'          => esc_html_x( 'DO_COMMUNITY_RSS_FEED_POSTS', 'post type', 'wp-rijkshuisstijl' ),
        'add_new'               => esc_html_x( 'Toevoegen', 'post type', 'wp-rijkshuisstijl' ),
        'new_item'              => esc_html_x( 'Nieuw community', 'post type', 'wp-rijkshuisstijl' ),
        'edit_item'             => esc_html_x( 'Bewerk community', 'post type', 'wp-rijkshuisstijl' ),
        'update_item'           => esc_html_x( 'Update community', 'post type', 'wp-rijkshuisstijl' ),
        'view_item'             => esc_html_x( 'Bekijk community', 'post type', 'wp-rijkshuisstijl' ),
        'view_items'            => esc_html_x( 'Bekijk community\'s', 'post type', 'wp-rijkshuisstijl' ),
        'search_items'          => esc_html_x( 'Zoek community', 'post type', 'wp-rijkshuisstijl' ),
        'not_found'             => esc_html_x( 'Not found', 'post type', 'wp-rijkshuisstijl' ),
        'not_found_in_trash'    => esc_html_x( 'Not found in Trash', 'post type', 'wp-rijkshuisstijl' ),
        'featured_image'        => esc_html_x( 'Featured Image', 'post type', 'wp-rijkshuisstijl' ),
        'set_featured_image'    => esc_html_x( 'Set featured image', 'post type', 'wp-rijkshuisstijl' ),
        'remove_featured_image' => esc_html_x( 'Remove featured image', 'post type', 'wp-rijkshuisstijl' ),
        'use_featured_image'    => esc_html_x( 'Use as featured image', 'post type', 'wp-rijkshuisstijl' ),
        'insert_into_item'      => esc_html_x( 'Insert into Map', 'post type', 'wp-rijkshuisstijl' ),
        'uploaded_to_this_item' => esc_html_x( 'Uploaded to this community', 'post type', 'wp-rijkshuisstijl' ),
        'items_list'            => esc_html_x( 'Map list', 'post type', 'wp-rijkshuisstijl' ),
        'items_list_navigation' => esc_html_x( 'Maps list navigation', 'post type', 'wp-rijkshuisstijl' ),
        'filter_items_list'     => esc_html_x( 'Filter community list', 'post type', 'wp-rijkshuisstijl' ),
    ),
    'hierarchical'        => false,
    'show_ui'             => true,
    'show_in_admin_bar'   => true,
    'show_in_nav_menus'   => true,
    'can_export'          => true,
    'has_archive'         => false,
    'exclude_from_search' => false,
    'publicly_queryable'  => true,
    'rewrite'             => array( 'slug' => $slug_of_posttype ),
    'capability_type'     => 'post'
);
$args['public']   = false;
$args['supports'] = array( 'title', 'author' );


$args['show_in_menu'] = 'edit.php?post_type=' . DO_COMMUNITY_RSS_FEED_POSTS;
register_post_type( DO_COMMUNITY_RSS_FEED_POSTS, $args );

//========================================================================================================
// arguments for COMMUNITY_RSS_ITEM
// These are shared for both CPTs:
$args['public']   = false;
$args['supports'] = array( 'title', 'author' );
$args['show_in_menu'] = 'edit.php?post_type=' . DO_COMMUNITY_CPT;

// -----------------------------------
// this is specific for COMMUNITY_RSS_ITEM
$args['label']   = esc_html__( COMMUNITY_RSS_ITEM, 'wp-rijkshuisstijl' );
$args['rewrite'] = array( 'slug' => COMMUNITY_RSS_ITEM );

$args['labels'] = array(
	'name'                  => esc_html_x( 'RSS berichten', 'post type', 'wp-rijkshuisstijl' ),
	'singular_name'         => esc_html_x( 'RSS bericht', 'post type', 'wp-rijkshuisstijl' ),
	'menu_name'             => esc_html_x( 'RSS berichten', 'post type', 'wp-rijkshuisstijl' ),
	'name_admin_bar'        => esc_html_x( 'RSS bericht', 'post type', 'wp-rijkshuisstijl' ),
	'archives'              => esc_html_x( 'Overzicht RSS berichten', 'post type', 'wp-rijkshuisstijl' ),
	'attributes'            => esc_html_x( 'Eigenschappen RSS bericht', 'post type', 'wp-rijkshuisstijl' ),
	'parent_item_colon'     => esc_html_x( 'Parent Map:', 'post type', 'wp-rijkshuisstijl' ),
	'all_items'             => esc_html_x( 'Geimporteerde items', 'post type', 'wp-rijkshuisstijl' ),
	'add_new_item'          => esc_html_x( 'RSS bericht toevoegen', 'post type', 'wp-rijkshuisstijl' ),
	'add_new'               => esc_html_x( 'Toevoegen', 'post type', 'wp-rijkshuisstijl' ),
	'new_item'              => esc_html_x( 'Nieuw RSS bericht', 'post type', 'wp-rijkshuisstijl' ),
	'edit_item'             => esc_html_x( 'Bewerk RSS bericht', 'post type', 'wp-rijkshuisstijl' ),
	'update_item'           => esc_html_x( 'Update RSS bericht', 'post type', 'wp-rijkshuisstijl' ),
	'view_item'             => esc_html_x( 'Bekijk RSS bericht', 'post type', 'wp-rijkshuisstijl' ),
	'view_items'            => esc_html_x( 'Bekijk RSS berichten', 'post type', 'wp-rijkshuisstijl' ),
	'search_items'          => esc_html_x( 'Zoek RSS bericht', 'post type', 'wp-rijkshuisstijl' ),
	'not_found'             => esc_html_x( 'Not found', 'post type', 'wp-rijkshuisstijl' ),
	'not_found_in_trash'    => esc_html_x( 'Not found in Trash', 'post type', 'wp-rijkshuisstijl' ),
	'featured_image'        => esc_html_x( 'Featured Image', 'post type', 'wp-rijkshuisstijl' ),
	'set_featured_image'    => esc_html_x( 'Set featured image', 'post type', 'wp-rijkshuisstijl' ),
	'remove_featured_image' => esc_html_x( 'Remove featured image', 'post type', 'wp-rijkshuisstijl' ),
	'use_featured_image'    => esc_html_x( 'Use as featured image', 'post type', 'wp-rijkshuisstijl' ),
	'insert_into_item'      => esc_html_x( 'Insert into Map', 'post type', 'wp-rijkshuisstijl' ),
	'uploaded_to_this_item' => esc_html_x( 'Uploaded to this RSS bericht', 'post type', 'wp-rijkshuisstijl' ),
	'items_list'            => esc_html_x( 'Map list', 'post type', 'wp-rijkshuisstijl' ),
	'items_list_navigation' => esc_html_x( 'Maps list navigation', 'post type', 'wp-rijkshuisstijl' ),
	'filter_items_list'     => esc_html_x( 'Filter RSS bericht list', 'post type', 'wp-rijkshuisstijl' ),
);
register_post_type( COMMUNITY_RSS_ITEM, $args );
/*
// -----------------------------------
// this is specific for DO_COMMUNITY_RSS_EVENT_ITEM
$args['label']   = esc_html__( DO_COMMUNITY_RSS_EVENT_ITEM, 'wp-rijkshuisstijl' );
$args['rewrite'] = array( 'slug' => DO_COMMUNITY_RSS_EVENT_ITEM );
$args['labels'] = array(
	'name'                  => esc_html_x( 'RSS evenementen', 'post type', 'wp-rijkshuisstijl' ),
	'singular_name'         => esc_html_x( 'RSS evenement', 'post type', 'wp-rijkshuisstijl' ),
	'menu_name'             => esc_html_x( 'RSS evenementen', 'post type', 'wp-rijkshuisstijl' ),
	'name_admin_bar'        => esc_html_x( 'RSS evenement', 'post type', 'wp-rijkshuisstijl' ),
	'archives'              => esc_html_x( 'Overzicht RSS evenementen', 'post type', 'wp-rijkshuisstijl' ),
	'attributes'            => esc_html_x( 'Eigenschappen RSS evenement', 'post type', 'wp-rijkshuisstijl' ),
	'parent_item_colon'     => esc_html_x( 'Parent Map:', 'post type', 'wp-rijkshuisstijl' ),
	'all_items'             => esc_html_x( 'Alle RSS evenementen', 'post type', 'wp-rijkshuisstijl' ),
	'add_new_item'          => esc_html_x( 'RSS evenement toevoegen', 'post type', 'wp-rijkshuisstijl' ),
	'add_new'               => esc_html_x( 'Toevoegen', 'post type', 'wp-rijkshuisstijl' ),
	'new_item'              => esc_html_x( 'Nieuw RSS evenement', 'post type', 'wp-rijkshuisstijl' ),
	'edit_item'             => esc_html_x( 'Bewerk RSS evenement', 'post type', 'wp-rijkshuisstijl' ),
	'update_item'           => esc_html_x( 'Update RSS evenement', 'post type', 'wp-rijkshuisstijl' ),
	'view_item'             => esc_html_x( 'Bekijk RSS evenement', 'post type', 'wp-rijkshuisstijl' ),
	'view_items'            => esc_html_x( 'Bekijk RSS evenementen', 'post type', 'wp-rijkshuisstijl' ),
	'search_items'          => esc_html_x( 'Zoek RSS evenement', 'post type', 'wp-rijkshuisstijl' ),
	'not_found'             => esc_html_x( 'Not found', 'post type', 'wp-rijkshuisstijl' ),
	'not_found_in_trash'    => esc_html_x( 'Not found in Trash', 'post type', 'wp-rijkshuisstijl' ),
	'featured_image'        => esc_html_x( 'Featured Image', 'post type', 'wp-rijkshuisstijl' ),
	'set_featured_image'    => esc_html_x( 'Set featured image', 'post type', 'wp-rijkshuisstijl' ),
	'remove_featured_image' => esc_html_x( 'Remove featured image', 'post type', 'wp-rijkshuisstijl' ),
	'use_featured_image'    => esc_html_x( 'Use as featured image', 'post type', 'wp-rijkshuisstijl' ),
	'insert_into_item'      => esc_html_x( 'Insert into Map', 'post type', 'wp-rijkshuisstijl' ),
	'uploaded_to_this_item' => esc_html_x( 'Uploaded to this RSS evenement', 'post type', 'wp-rijkshuisstijl' ),
	'items_list'            => esc_html_x( 'Map list', 'post type', 'wp-rijkshuisstijl' ),
	'items_list_navigation' => esc_html_x( 'Maps list navigation', 'post type', 'wp-rijkshuisstijl' ),
	'filter_items_list'     => esc_html_x( 'Filter RSS evenement list', 'post type', 'wp-rijkshuisstijl' ),
);
register_post_type( DO_COMMUNITY_RSS_EVENT_ITEM, $args );
*/
//========================================================================================================

// Communitytype
$labels = array(
	'name'              => esc_html_x( 'Type community', 'taxonomy', 'wp-rijkshuisstijl' ),
	'singular_name'     => esc_html_x( 'Communitytype', 'taxonomy singular name', 'wp-rijkshuisstijl' ),
	'search_items'      => esc_html_x( 'Search communitytype', 'taxonomy', 'wp-rijkshuisstijl' ),
	'all_items'         => esc_html_x( 'All communitytypes', 'taxonomy', 'wp-rijkshuisstijl' ),
	'parent_item'       => esc_html_x( 'Parent communitytype', 'taxonomy', 'wp-rijkshuisstijl' ),
	'parent_item_colon' => esc_html_x( 'Parent communitytype:', 'taxonomy', 'wp-rijkshuisstijl' ),
	'edit_item'         => esc_html_x( 'Edit communitytype', 'taxonomy', 'wp-rijkshuisstijl' ),
	'view_item'         => esc_html_x( 'Bekijk communitytype', 'taxonomy', 'wp-rijkshuisstijl' ),
	'update_item'       => esc_html_x( 'Update communitytype', 'taxonomy', 'wp-rijkshuisstijl' ),
	'add_new_item'      => esc_html_x( 'Add new communitytype', 'taxonomy', 'wp-rijkshuisstijl' ),
	'new_item_name'     => esc_html_x( 'New communitytype name', 'taxonomy', 'wp-rijkshuisstijl' ),
	'menu_name'         => esc_html_x( 'tax: Types', 'taxonomy', 'wp-rijkshuisstijl' ),
);

$args = array(
	'hierarchical'      => true,
	'labels'            => $labels,
	'show_ui'           => true,
	'show_admin_column' => true,
	'query_var'         => true,
	"show_in_rest"      => true,
	'rewrite'           => array( 'slug' => DO_COMMUNITYTYPE_CT ),
);

register_taxonomy( DO_COMMUNITYTYPE_CT, array( DO_COMMUNITY_CPT ), $args );

//========================================================================================================

// Community-onderwerpen
$labels = array(
	'name'              => esc_html_x( "Thema`s", 'taxonomy', 'wp-rijkshuisstijl' ),
	'singular_name'     => esc_html_x( 'Thema', 'taxonomy singular name', 'wp-rijkshuisstijl' ),
	'search_items'      => esc_html_x( "Search thema's", 'taxonomy', 'wp-rijkshuisstijl' ),
	'all_items'         => esc_html_x( "Alle thema's", 'taxonomy', 'wp-rijkshuisstijl' ),
	'parent_item'       => esc_html_x( 'Parent thema', 'taxonomy', 'wp-rijkshuisstijl' ),
	'parent_item_colon' => esc_html_x( 'Parent thema:', 'taxonomy', 'wp-rijkshuisstijl' ),
	'view_item'         => esc_html_x( 'Bekijk thema', 'taxonomy', 'wp-rijkshuisstijl' ),
	'edit_item'         => esc_html_x( 'Edit thema', 'taxonomy', 'wp-rijkshuisstijl' ),
	'update_item'       => esc_html_x( 'Update thema', 'taxonomy', 'wp-rijkshuisstijl' ),
	'add_new_item'      => esc_html_x( 'Add new thema', 'taxonomy', 'wp-rijkshuisstijl' ),
	'new_item_name'     => esc_html_x( 'New thema name', 'taxonomy', 'wp-rijkshuisstijl' ),
	'menu_name'         => esc_html_x( "Thema`s", 'taxonomy', 'wp-rijkshuisstijl' ),
	'menu_name'         => esc_html_x( 'tax: Thema\'s', 'taxonomy', 'wp-rijkshuisstijl' ),
);

$args = array(
	'hierarchical'      => true,
	'labels'            => $labels,
	'show_ui'           => true,
	'show_admin_column' => true,
	'query_var'         => true,
	'sort'              => false,
	"show_in_rest"      => true,
	'rewrite'           => array( 'slug' => DO_COMMUNITYTOPICS_CT ),
);

register_taxonomy( DO_COMMUNITYTOPICS_CT, array( DO_COMMUNITY_CPT ), $args );

//========================================================================================================

// Community-onderwerpen
$labels = array(
	'name'              => esc_html_x( 'Types organisatie', 'taxonomy', 'wp-rijkshuisstijl' ),
	'singular_name'     => esc_html_x( 'Type organisatie', 'taxonomy singular name', 'wp-rijkshuisstijl' ),
	'search_items'      => esc_html_x( 'Search organisatie-types', 'taxonomy', 'wp-rijkshuisstijl' ),
	'all_items'         => esc_html_x( 'Alle organisatie-types', 'taxonomy', 'wp-rijkshuisstijl' ),
	'parent_item'       => esc_html_x( 'Parent organisatie-type', 'taxonomy', 'wp-rijkshuisstijl' ),
	'parent_item_colon' => esc_html_x( 'Parent organisatie-type:', 'taxonomy', 'wp-rijkshuisstijl' ),
	'view_item'         => esc_html_x( 'Bekijk organisatie-type', 'taxonomy', 'wp-rijkshuisstijl' ),
	'edit_item'         => esc_html_x( 'Edit organisatie-type', 'taxonomy', 'wp-rijkshuisstijl' ),
	'update_item'       => esc_html_x( 'Update organisatie-type', 'taxonomy', 'wp-rijkshuisstijl' ),
	'add_new_item'      => esc_html_x( 'Add new organisatie-type', 'taxonomy', 'wp-rijkshuisstijl' ),
	'new_item_name'     => esc_html_x( 'New organisatie-type name', 'taxonomy', 'wp-rijkshuisstijl' ),
	'menu_name'         => esc_html_x( 'tax: Type organisatie', 'taxonomy', 'wp-rijkshuisstijl' ),
);

$args = array(
	'hierarchical'      => true,
	'labels'            => $labels,
	'show_ui'           => true,
	'show_admin_column' => true,
	'query_var'         => true,
	'sort'              => false,
	"show_in_rest"      => true,
	'rewrite'           => array( 'slug' => DO_COMMUNITYBESTUURSLAAG_CT ),
);

// TODO: change slug and replace values in database
register_taxonomy( DO_COMMUNITYBESTUURSLAAG_CT, array( DO_COMMUNITY_CPT ), $args );

//========================================================================================================

// Community-doelgroepen
$labels = array(
	'name'              => esc_html_x( 'Community-doelgroepen', 'taxonomy', 'wp-rijkshuisstijl' ),
	'singular_name'     => esc_html_x( 'Doelgroep', 'taxonomy singular name', 'wp-rijkshuisstijl' ),
	'search_items'      => esc_html_x( 'Search doelgroepen', 'taxonomy', 'wp-rijkshuisstijl' ),
	'all_items'         => esc_html_x( 'Alle doelgroepen', 'taxonomy', 'wp-rijkshuisstijl' ),
	'parent_item'       => esc_html_x( 'Parent doelgroep', 'taxonomy', 'wp-rijkshuisstijl' ),
	'parent_item_colon' => esc_html_x( 'Parent doelgroep:', 'taxonomy', 'wp-rijkshuisstijl' ),
	'edit_item'         => esc_html_x( 'Edit doelgroep', 'taxonomy', 'wp-rijkshuisstijl' ),
	'view_item'         => esc_html_x( 'Bekijk doelgroep', 'taxonomy', 'wp-rijkshuisstijl' ),
	'update_item'       => esc_html_x( 'Update doelgroep', 'taxonomy', 'wp-rijkshuisstijl' ),
	'add_new_item'      => esc_html_x( 'Add new doelgroep', 'taxonomy', 'wp-rijkshuisstijl' ),
	'new_item_name'     => esc_html_x( 'New doelgroep name', 'taxonomy', 'wp-rijkshuisstijl' ),
	'menu_name'         => esc_html_x( 'tax: Doelgroepen', 'taxonomy', 'wp-rijkshuisstijl' ),
);

$args = array(
	'hierarchical'      => true,
	'labels'            => $labels,
	'show_ui'           => true,
	'show_admin_column' => true,
	'query_var'         => true,
	'sort'              => false,
	"show_in_rest"      => true,
	'rewrite'           => array( 'slug' => DO_COMMUNITYAUDIENCE_CT ),
);

register_taxonomy( DO_COMMUNITYAUDIENCE_CT, array( DO_COMMUNITY_CPT ), $args );

//========================================================================================================

// If the dossier taxonomy exists, make it available to DO_COMMUNITY_CPT as well
if ( defined( 'RHSWP_CT_DOSSIER' ) && taxonomy_exists( RHSWP_CT_DOSSIER ) ) {

	register_taxonomy_for_object_type( RHSWP_CT_DOSSIER, DO_COMMUNITY_CPT );

}
