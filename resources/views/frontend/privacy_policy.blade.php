@extends('frontend.layout.master')
@section('title') Politique de Confidentialité @endsection
@section('content')
	<!-- Start Page Title Section -->
	<div class="page-title-area item-bg1">
		<div class="d-table">
			<div class="d-table-cell">
				<div class="container">
					<div class="page-title-content">
						<h2>Politique de Confidentialité - First TIA</h2>
						<ul>
							<li><a href="{{ route('home') }}">Accueil</a></li>
							<li>Politique de Confidentialité</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End Page Title Section -->

	<!-- Start Privacy Policy Section -->
	<section class="privacy-section pt-50 pb-50">
		<div class="container">
			<div class="privacy-policy-info">
                <h3>1. Introduction</h3>
                <p>Bienvenue sur <strong>First TIA</strong>, une plateforme professionnelle sécurisée mettant en relation des porteurs de projets et des experts qualifiés. La protection de vos données personnelles est une priorité pour nous. Cette politique de confidentialité explique comment nous collectons, utilisons, stockons et protégeons vos informations.</p>

                <h3>2. Données Collectées</h3>
                <p>Nous collectons les données suivantes lorsque vous utilisez notre plateforme :</p>
                <ul>
                    <li><strong>Informations d'inscription</strong> : Nom, prénom, adresse e-mail, mot de passe, informations de facturation.</li>
                    <li><strong>Données de transaction</strong> : Informations de paiement et historique des transactions.</li>
                    <li><strong>Données d’utilisation</strong> : Adresse IP, type d'appareil, pages consultées, temps de navigation.</li>
                    <li><strong>Contenu fourni</strong> : Messages, fichiers, commentaires et toute information partagée sur la plateforme.</li>
                </ul>

                <h3>3. Utilisation des Données</h3>
                <p>Nous utilisons vos données pour :</p>
                <ul>
                    <li>Gérer votre compte et vos transactions.</li>
                    <li>Améliorer nos services et votre expérience utilisateur.</li>
                    <li>Assurer la sécurité et prévenir la fraude.</li>
                    <li>Vous envoyer des notifications et communications liées à nos services.</li>
                    <li>Répondre à vos demandes d'assistance.</li>
                </ul>

                <h3>4. Partage des Données</h3>
                <p>Nous ne partageons pas vos informations personnelles avec des tiers, sauf dans les cas suivants :</p>
                <ul>
                    <li>Avec nos partenaires de paiement pour traiter les transactions.</li>
                    <li>Avec les autorités légales en cas d’obligation légale.</li>
                    <li>Avec des prestataires de services tiers pour améliorer notre plateforme (ex : hébergement, analyse).</li>
                </ul>

                <h3>5. Protection des Données</h3>
                <p>Nous mettons en place des mesures de sécurité pour protéger vos informations :</p>
                <ul>
                    <li>Chiffrement des données sensibles.</li>
                    <li>Accès restreint aux informations personnelles.</li>
                    <li>Surveillance et protection contre les cyberattaques.</li>
                </ul>

                <h3>6. Vos Droits</h3>
                <p>Vous avez le droit de :</p>
                <ul>
                    <li>Accéder à vos données personnelles.</li>
                    <li>Demander la modification ou la suppression de vos informations.</li>
                    <li>Vous opposer à certains traitements de vos données.</li>
                    <li>Demander l'exportation de vos données.</li>
                </ul>
                <p>Pour exercer ces droits, contactez-nous à <strong>support@first-tia.com</strong>.</p>

                <h3>7. Cookies et Technologies de Suivi</h3>
                <p>Nous utilisons des cookies pour améliorer votre expérience sur First TIA. Vous pouvez configurer vos préférences de cookies dans les paramètres de votre navigateur.</p>

                <h3>8. Modifications de la Politique de Confidentialité</h3>
                <p>Nous nous réservons le droit de modifier cette politique. Toute mise à jour sera publiée sur cette page avec la date de mise à jour.</p>

                <h3>9. Contact</h3>
                <p>Pour toute question concernant cette politique, vous pouvez nous contacter à <strong>support@first-tia.com</strong>.</p>
                <p><strong>Dernière mise à jour :</strong> 01.03.2025</p>

			</div>
		</div>
	</section>
	<!-- End Privacy Policy Section -->
@endsection
