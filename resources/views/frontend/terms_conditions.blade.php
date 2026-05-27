@extends('frontend.layout.master')
@section('title') Terms & Conditions @endsection
@section('content')

	<!-- Start Page Title Section -->
	<div class="page-title-area item-bg1">
		<div class="d-table">
			<div class="d-table-cell">
				<div class="container">
					<div class="page-title-content">
						<h2>Termes & Conditions - First TIA</h2>
						<ul>
							<li><a href="{{ route('home') }}">Accueil</a>
							</li>
							<li>Termes & Conditions</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End Page Title Section -->

	<!-- Start Terms & Conditions Section -->
	<section class="terms-section pt-50 pb-50">
		<div class="container">
			<div class="terms-conditions-info">
                <h3>1. Introduction</h3>
                <p>Bienvenue sur <strong>First TIA</strong>. En utilisant notre plateforme, vous acceptez pleinement et sans réserve les présentes conditions générales d’utilisation. Veuillez les lire attentivement avant d’accéder à nos services.</p>

                <h3>2. Définition des Parties</h3>
                <ul>
                    <li><strong>First TIA</strong> : La plateforme agissant comme intermédiaire entre les porteurs de projets et les experts.</li>
                    <li><strong>Porteurs de projets</strong> : Les utilisateurs qui publient des projets en attente de réalisation.</li>
                    <li><strong>Experts</strong> : Les prestataires réalisant des prestations sous la supervision de First TIA.</li>
                </ul>

                <h3>3. Inscription et Accès</h3>
                <p>L’accès à certains services de la plateforme nécessite la création d’un compte. Vous devez fournir des informations exactes et complètes et assurer la confidentialité de vos identifiants.</p>

                <h3>4. Fonctionnement de la Plateforme</h3>
                <ul>
                    <li>Les porteurs de projets soumettent leurs besoins via la plateforme.</li>
                    <li>First TIA sélectionne et attribue les missions aux experts qualifiés.</li>
                    <li>Les paiements sont gérés par First TIA et libérés une fois la prestation validée.</li>
                </ul>

                <h3>5. Engagements des Utilisateurs</h3>
                <p>En utilisant First TIA, vous vous engagez à :</p>
                <ul>
                    <li>Fournir des informations exactes lors de l’inscription.</li>
                    <li>Respecter les lois en vigueur et ne pas publier de contenu illégal.</li>
                    <li>Ne pas contourner la plateforme pour établir un contact direct entre porteurs de projets et experts.</li>
                </ul>

                <h3>6. Paiements et Commissions</h3>
                <p>Les paiements sont effectués via des moyens sécurisés. First TIA perçoit une commission sur chaque transaction. Aucune transaction en dehors de la plateforme n'est autorisée.</p>

                <h3>7. Confidentialité et Sécurité</h3>
                <p>First TIA s'engage à protéger vos données personnelles conformément à notre <a href="politique-de-confidentialite.html">Politique de Confidentialité</a>.</p>

                <h3>8. Limitation de Responsabilité</h3>
                <p>First TIA ne peut être tenu responsable des dommages indirects liés à l'utilisation de la plateforme. En cas de litige, une médiation sera privilégiée avant toute action judiciaire.</p>

                <h3>9. Suspension et Résiliation</h3>
                <p>First TIA se réserve le droit de suspendre ou supprimer tout compte ne respectant pas les présentes conditions sans préavis.</p>

                <h3>10. Modification des Conditions</h3>
                <p>Nous nous réservons le droit de modifier ces termes à tout moment. Les utilisateurs seront informés des changements via la plateforme.</p>

                <h3>11. Droit Applicable et Juridiction</h3>
                <p>Les présentes conditions sont régies par les lois en vigueur dans [juridiction]. En cas de litige, les tribunaux compétents seront saisis.</p>

                <h3>12. Contact</h3>
                <p>Pour toute question relative à ces conditions, vous pouvez nous contacter à <strong>support@first-tia.com</strong>.</p>

                <p><strong>Dernière mise à jour :</strong> 01.03.2025</p>

			</div>
		</div>
	</section>
	<!-- End Terms & Conditions Section -->
@endsection
