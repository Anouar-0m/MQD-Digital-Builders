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
			'rewrite'      => array( 'slug' => 'agenda' ), // URLs : /agenda/ et /agenda/nom-de-l-evenement/.
			'menu_icon'    => 'dashicons-calendar-alt',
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
			'rewrite'      => array( 'slug' => 'actualites/videos-et-photos' ), // URL : /actualites/videos-et-photos/.
			'menu_icon'    => 'dashicons-video-alt3',
			'supports'     => array( 'title', 'editor', 'thumbnail' ), // Titre, texte, image.
			'show_in_rest' => true, // Éditeur de blocs et accès par l'API REST.
		)
	);
}
add_action( 'init', 'mqb_register_video_photo' );

/** Liste des champs de chaque type de contenu : clé, libellé et type. */
function mqb_champs( $type_contenu ) {
	$champs = array(
		'evenement'   => array(
			'mqb_date_debut'  => array( 'label' => 'Date de début',  'type' => 'date' ),
			'mqb_heure_debut' => array( 'label' => 'Heure de début', 'type' => 'time' ),
			'mqb_heure_fin'   => array( 'label' => 'Heure de fin',   'type' => 'time' ),
			'mqb_lieu'        => array( 'label' => 'Lieu',           'type' => 'text' ),
			'mqb_acces'       => array( 'label' => 'Accès',          'type' => 'text' ),
			'mqb_prix'        => array( 'label' => 'Prix',           'type' => 'text' ),
			'mqb_aides'       => array( 'label' => 'Aides',          'type' => 'text' ),
			'mqb_age'         => array( 'label' => 'Âge conseillé',  'type' => 'text' ),
			'mqb_inscription' => array( 'label' => 'Adresse d’inscription', 'type' => 'url' ),
			'mqb_statut'      => array(
				'label'   => 'Statut',
				'type'    => 'select',
				'options' => array(
					'ouvert'  => 'Ouvert',
					'complet' => 'Complet',
					'annule'  => 'Annulé',
				),
			),
		),
		'candidature' => array(
			'mqb_email'         => array( 'label' => 'E-mail',               'type' => 'email' ),
			'mqb_lien_media'    => array( 'label' => 'Lien média',           'type' => 'url' ),
			'mqb_mineur'        => array( 'label' => 'J’ai moins de 18 ans', 'type' => 'checkbox' ),
			'mqb_statut'        => array(
				'label'   => 'Statut',
				'type'    => 'select',
				'options' => array(
					'recue' => 'Reçue',
				),
			),
			'mqb_accuse_envoye' => array( 'label' => 'Accusé envoyé',        'type' => 'checkbox' ),
		),
	);

	return isset( $champs[ $type_contenu ] ) ? $champs[ $type_contenu ] : array();
}

/** Boîtes de champs : un titre par type de contenu. */
function mqb_add_meta_boxes() {
	$titres = array(
		'evenement'   => 'Informations pratiques',
		'candidature' => 'Informations de la candidature',
	);
	foreach ( $titres as $type_contenu => $titre ) {
		add_meta_box(
			'mqb_infos',           // Identifiant.
			$titre,                // Titre.
			'mqb_render_meta_box', // Fonction d'affichage.
			$type_contenu,         // Type de contenu.
			'normal',              // Zone : sous l'éditeur.
			'high'                 // Position : en haut de la zone.
		);
	}
}
add_action( 'add_meta_boxes', 'mqb_add_meta_boxes' );

/** Affichage des champs de la boîte. */
function mqb_render_meta_box( $post ) {
	// Jeton de sécurité du formulaire.
	wp_nonce_field( 'mqb_save', 'mqb_nonce' );

	foreach ( mqb_champs( $post->post_type ) as $cle => $champ ) {
		// Valeur déjà enregistrée.
		$valeur = get_post_meta( $post->ID, $cle, true );
		// Pleine largeur pour les champs texte, lien et e-mail.
		$classe = in_array( $champ['type'], array( 'text', 'url', 'email' ), true ) ? 'widefat' : '';
		?>
		<p>
			<?php if ( 'select' === $champ['type'] ) : ?>
				<label for="<?php echo esc_attr( $cle ); ?>"><?php echo esc_html( $champ['label'] ); ?></label><br>
				<select id="<?php echo esc_attr( $cle ); ?>" name="<?php echo esc_attr( $cle ); ?>">
					<?php foreach ( $champ['options'] as $option => $libelle ) : ?>
						<option value="<?php echo esc_attr( $option ); ?>" <?php selected( $valeur, $option ); ?>><?php echo esc_html( $libelle ); ?></option>
					<?php endforeach; ?>
				</select>
			<?php elseif ( 'checkbox' === $champ['type'] ) : ?>
				<label>
					<input type="checkbox" id="<?php echo esc_attr( $cle ); ?>" name="<?php echo esc_attr( $cle ); ?>" value="1" <?php checked( $valeur, '1' ); ?>>
					<?php echo esc_html( $champ['label'] ); ?>
				</label>
			<?php else : ?>
				<label for="<?php echo esc_attr( $cle ); ?>"><?php echo esc_html( $champ['label'] ); ?></label><br>
				<input type="<?php echo esc_attr( $champ['type'] ); ?>" id="<?php echo esc_attr( $cle ); ?>" name="<?php echo esc_attr( $cle ); ?>" class="<?php echo esc_attr( $classe ); ?>" value="<?php echo esc_attr( $valeur ); ?>">
			<?php endif; ?>
		</p>
		<?php
	}
}

/** Enregistrement des champs à la mise à jour d'un contenu. */
function mqb_save_meta_box( $post_id ) {
	// Jeton absent ou invalide : arrêt.
	if ( ! isset( $_POST['mqb_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mqb_nonce'] ) ), 'mqb_save' ) ) {
		return;
	}
	// Enregistrement automatique : aucun champ envoyé, arrêt.
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	// Droit de modification manquant : arrêt.
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( mqb_champs( get_post_type( $post_id ) ) as $cle => $champ ) {
		if ( 'checkbox' === $champ['type'] ) {
			// Case décochée : aucun envoi, valeur 0.
			update_post_meta( $post_id, $cle, isset( $_POST[ $cle ] ) ? '1' : '0' );
			continue;
		}
		if ( ! isset( $_POST[ $cle ] ) ) {
			continue;
		}
		// Texte nettoyé avant stockage.
		$valeur = sanitize_text_field( wp_unslash( $_POST[ $cle ] ) );

		if ( 'url' === $champ['type'] ) {
			// Adresse web valide, sinon vide.
			$valeur = esc_url_raw( $valeur );
		} elseif ( 'email' === $champ['type'] ) {
			// Adresse e-mail valide, sinon vide.
			$valeur = sanitize_email( $valeur );
		} elseif ( 'select' === $champ['type'] && ! isset( $champ['options'][ $valeur ] ) ) {
			// Valeur hors liste : première option.
			$valeur = array_key_first( $champ['options'] );
		}

		update_post_meta( $post_id, $cle, $valeur );
	}
}
add_action( 'save_post', 'mqb_save_meta_box' );