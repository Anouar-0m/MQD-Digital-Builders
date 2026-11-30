<?php
/**
 * Plugin Name: MQB Features
 * Description: Fonctionnalités sur mesure du site Mon Quartier Bouge.
 * Version: 0.1.0
 * Author: Anouar Omari
 */

// Empêche d'ouvrir ce fichier directement depuis le navigateur.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Type de contenu Événement.
 * Public : il a ses pages sur le site.
 */
function mqb_register_evenement() {
	// Textes affichés dans l'admin.
	$labels = array(
		'name'               => 'Événements',
		'singular_name'      => 'Événement',
		'menu_name'          => 'Événements',
		'all_items'          => 'Tous les événements',
		'add_new'            => 'Ajouter',
		'add_new_item'       => 'Ajouter un événement',
		'edit_item'          => 'Modifier l’événement',
		'new_item'           => 'Nouvel événement',
		'view_item'          => 'Voir l’événement',
		'search_items'       => 'Rechercher un événement',
		'not_found'          => 'Aucun événement trouvé',
		'not_found_in_trash' => 'Aucun événement dans la corbeille',
	);

	register_post_type(
		'evenement', // Nom interne du type, identique à celui du modèle de contenus.
		array(
			'labels'       => $labels,
			'public'       => true, // Visible sur le site.
			'has_archive'  => true, // Page qui liste tous les événements.
			'rewrite'      => array( 'slug' => 'agenda' ), // URLs : /agenda/ et /agenda/nom-de-l-evenement/.			'menu_icon'    => 'dashicons-calendar-alt',
			'supports'     => array( 'title', 'editor', 'thumbnail' ), // Titre, texte, image.
			'show_in_rest' => true, // Éditeur de blocs et accès par l'API REST pour n8n.
		)
	);
}
// Le type est créé au hook init, quand WordPress est prêt.
add_action( 'init', 'mqb_register_evenement' );

/**
 * Type de contenu Candidature.
 * Privé : visible seulement dans l'admin, jamais sur le site.
 */
function mqb_register_candidature() {
	// Textes affichés dans l'admin.
	$labels = array(
		'name'               => 'Candidatures',
		'singular_name'      => 'Candidature',
		'menu_name'          => 'Candidatures',
		'all_items'          => 'Toutes les candidatures',
		'add_new'            => 'Ajouter',
		'add_new_item'       => 'Ajouter une candidature',
		'edit_item'          => 'Voir la candidature',
		'new_item'           => 'Nouvelle candidature',
		'view_item'          => 'Voir la candidature',
		'search_items'       => 'Rechercher une candidature',
		'not_found'          => 'Aucune candidature trouvée',
		'not_found_in_trash' => 'Aucune candidature dans la corbeille',
	);

	register_post_type(
		'candidature', // Nom interne du type, identique à celui du modèle de contenus.
		array(
			'labels'       => $labels,
			'public'       => false, // Aucune page sur le site : données personnelles.
			'show_ui'      => true, // Mais visible dans l'admin.
			'show_in_menu' => true,
			'menu_icon'    => 'dashicons-groups',
			'supports'     => array( 'title', 'editor' ),
			'show_in_rest' => false, // Pas exposé par l'API. À repasser à true si besoin.
		)
	);
}
add_action( 'init', 'mqb_register_candidature' );



/**
 * Type de contenu Vidéo ou photo.
 * Public : il a ses pages sur le site.
 */
function mqb_register_video_photo() {
	// Textes affichés dans l'admin.
	$labels = array(
		'name'               => 'Vidéos et photos',
		'singular_name'      => 'Vidéo ou photo',
		'menu_name'          => 'Vidéos et photos',
		'all_items'          => 'Toutes les vidéos et photos',
		'add_new'            => 'Ajouter',
		'add_new_item'       => 'Ajouter une vidéo ou une photo',
		'edit_item'          => 'Modifier la vidéo ou la photo',
		'new_item'           => 'Nouvelle vidéo ou photo',
		'view_item'          => 'Voir la vidéo ou la photo',
		'search_items'       => 'Rechercher une vidéo ou une photo',
		'not_found'          => 'Aucune vidéo ou photo trouvée',
		'not_found_in_trash' => 'Aucune vidéo ou photo dans la corbeille',
	);

	register_post_type(
		'video-photo', // Nom interne du type, identique à celui du modèle de contenus.
		array(
			'labels'       => $labels,
			'public'       => true, // Visible sur le site.
			'has_archive'  => true, // Page qui liste toutes les vidéos et photos.
			'rewrite'      => array( 'slug' => 'actualites/videos-et-photos' ), // URL : /actualites/videos-et-photos/.			'menu_icon'    => 'dashicons-video-alt3',
			'supports'     => array( 'title', 'editor', 'thumbnail' ), // Titre, texte, image.
			'show_in_rest' => true, // Éditeur de blocs et accès par l'API REST.
		)
	);
}
add_action( 'init', 'mqb_register_video_photo' );