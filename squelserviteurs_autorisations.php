<?php

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

// Fonction appelée par le pipeline (obligatoire, mais reste vide)
function squelserviteurs_autoriser() {}

if (!function_exists('autoriser_article_modifier')) {
	function autoriser_article_modifier($faire, $type, $id, $qui, $opt) {

		$r = sql_fetsel('id_rubrique,id_secteur,statut', 'spip_articles', 'id_article=' . intval($id));
		if (!$r) {
			return false;
		}
		include_spip('inc/auth');

		return
			/* Autorisations par défaut */
			autoriser_article_modifier_dist($faire, $type, $id, $qui, $opt)
			|| (
				// Auteur autorisé a modifier ses articles
				// (sauf si l'article est refuse ou l'auteur mis a la poubelle)
				in_array($qui['statut'],
					['0minirezo', '1comite', '6forum'])
				&& in_array($r['statut'],
					['publie', 'prop', 'prepa', 'poubelle'])
				&& sql_countsel('spip_auteurs_liens', "objet='article' AND id_objet=" . intval($id) . " AND id_auteur=" . intval($qui['id_auteur']))
				&& sql_countsel('spip_auteurs', 'id_auteur=' . intval($qui['id_auteur']) . " AND auteurmodifiearticles='on'")
			);
	}
}

