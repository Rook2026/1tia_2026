@extends('backend.expert.auth.layout.master')
@section('title') Inscription @endsection

@section('content')
<!-- Main Wrapper -->
<div class="main-wrapper">
    <div class="container-fluid">
        <div class="row justify-content-center align-items-center min-vh-100 px-2">
            <div class="col-xl-7 col-lg-8 col-md-10">
                <div class="card shadow-sm border-0 p-2">
                    <h2 class="text-center mb-4">Inscription</h2>

                    <form action="{{ route('expert.register.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="lastname" class="form-label">Nom</label>
                                <div class="input-group">
                                    <input type="text" name="lastname" id="lastname" class="form-control" placeholder="Entrez votre nom" required>
                                    <span class="input-group-text"><i class="ti ti-user"></i></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="firstname" class="form-label">Prénom</label>
                                <div class="input-group">
                                    <input type="text" name="firstname" id="firstname" class="form-control" placeholder="Entrez votre prénom" required>
                                    <span class="input-group-text"><i class="ti ti-user"></i></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Adresse Email</label>
                                <div class="input-group">
                                    <input type="email" name="email" id="email" class="form-control" placeholder="Votre adresse mail" autocomplete="email" required>
                                    <span class="input-group-text"><i class="ti ti-mail"></i></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="profession" class="form-label">Profession</label>
                                <div class="input-group">
                                    <input type="text" name="profession" id="profession" class="form-control" placeholder="Entrez votre profession">
                                    <span class="input-group-text"><i class="ti ti-briefcase"></i></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="country" class="form-label">Pays de résidence</label>
                                <select class="form-select" name="country" id="country">
                                    <option disabled selected value="">Sélectionnez votre pays</option>
                                        <option value="Afghanistan (+93)" data-tel="+93" data-code="AF">🇦🇫 Afghanistan (+93)</option>
                                        <option value="Afrique du Sud (+27)" data-tel="+27" data-code="ZA">🇿🇦 Afrique du Sud (+27)
                                        </option>
                                        <option value="Albanie (+355)" data-tel="+355" data-code="AL">🇦🇱 Albanie (+355)</option>
                                        <option value="Algérie (+213)" data-tel="+213" data-code="DZ">🇩🇿 Algérie (+213)</option>
                                        <option value="Allemagne (+49)" data-tel="+49" data-code="DE">🇩🇪 Allemagne (+49)</option>
                                        <option value="Andorre (+376)" data-tel="+376" data-code="AD">🇦🇩 Andorre (+376)</option>
                                        <option value="Angola (+244)" data-tel="+244" data-code="AO">🇦🇴 Angola (+244)</option>
                                        <option value="Anguilla (+1264)" data-tel="+1264" data-code="AI">🇦🇮 Anguilla (+1264)</option>
                                        <option value="Antarctique (+672)" data-tel="+672" data-code="AQ">🇦🇶 Antarctique (+672)
                                        </option>
                                        <option value="Antigua-et-Barbuda (+1268)" data-tel="+1268" data-code="AG">🇦🇬
                                            Antigua-et-Barbuda (+1268)</option>
                                        <option value="Arabie saoudite (+966)" data-tel="+966" data-code="SA">🇸🇦 Arabie saoudite
                                            (+966)</option>
                                        <option value="Argentine (+54)" data-tel="+54" data-code="AR">🇦🇷 Argentine (+54)</option>
                                        <option value="Arménie (+374)" data-tel="+374" data-code="AM">🇦🇲 Arménie (+374)</option>
                                        <option value="Aruba (+297)" data-tel="+297" data-code="AW">🇦🇼 Aruba (+297)</option>
                                        <option value="Australie (+61)" data-tel="+61" data-code="AU">🇦🇺 Australie (+61)</option>
                                        <option value="Autriche (+43)" data-tel="+43" data-code="AT">🇦🇹 Autriche (+43)</option>
                                        <option value="Azerbaïdjan (+994)" data-tel="+994" data-code="AZ">🇦🇿 Azerbaïdjan (+994)
                                        </option>
                                        <option value="Bahamas (+1242)" data-tel="+1242" data-code="BS">🇧🇸 Bahamas (+1242)</option>
                                        <option value="Bahreïn (+973)" data-tel="+973" data-code="BH">🇧🇭 Bahreïn (+973)</option>
                                        <option value="Bangladesh (+880)" data-tel="+880" data-code="BD">🇧🇩 Bangladesh (+880)
                                        </option>
                                        <option value="Barbade (+1246)" data-tel="+1246" data-code="BB">🇧🇧 Barbade (+1246)</option>
                                        <option value="Belgique (+32)" data-tel="+32" data-code="BE">🇧🇪 Belgique (+32)</option>
                                        <option value="Belize (+501)" data-tel="+501" data-code="BZ">🇧🇿 Belize (+501)</option>
                                        <option value="Bermudes (+1441)" data-tel="+1441" data-code="BM">🇧🇲 Bermudes (+1441)
                                        </option>
                                        <option value="Bhoutan (+975)" data-tel="+975" data-code="BT">🇧🇹 Bhoutan (+975)</option>
                                        <option value="Bolivie (+591)" data-tel="+591" data-code="BO">🇧🇴 Bolivie (+591)</option>
                                        <option value="Bonaire, Saint Eustache et Saba (+599)" data-tel="+599" data-code="BQ">🇧🇶 Bonaire, Saint Eustache et Saba (+599)</option>
                                        <option value="Bosnie-Herzégovine (+387)" data-tel="+387" data-code="BA">🇧🇦
                                            Bosnie-Herzégovine (+387)</option>
                                        <option value="Botswana (+267)" data-tel="+267" data-code="BW">🇧🇼 Botswana (+267)</option>
                                        <option value="Brunéi Darussalam (+673)" data-tel="+673" data-code="BN">🇧🇳 Brunéi
                                            Darussalam (+673)</option>
                                        <option value="Brésil (+55)" data-tel="+55" data-code="BR">🇧🇷 Brésil (+55)</option>
                                        <option value="Bulgarie (+359)" data-tel="+359" data-code="BG">🇧🇬 Bulgarie (+359)</option>
                                        <option value="Burkina Faso (+226)" data-tel="+226" data-code="BF">🇧🇫 Burkina Faso (+226)
                                        </option>
                                        <option value="Burundi (+257)" data-tel="+257" data-code="BI">🇧🇮 Burundi (+257)</option>
                                        <option value="Bélarus (+375)" data-tel="+375" data-code="BY">🇧🇾 Bélarus (+375)</option>
                                        <option value="Bénin (+229)" data-tel="+229" data-code="BJ" selected>🇧🇯 Bénin (+229)
                                        </option>
                                        <option value="Cambodge (+855)" data-tel="+855" data-code="KH">🇰🇭 Cambodge (+855)</option>
                                        <option value="Cameroun (+237)" data-tel="+237" data-code="CM">🇨🇲 Cameroun (+237)</option>
                                        <option value="Canada (+1)" data-tel="+1" data-code="CA">🇨🇦 Canada (+1)</option>
                                        <option value="Cap-Vert (+238)" data-tel="+238" data-code="CV">🇨🇻 Cap-Vert (+238)</option>
                                        <option value="Chili (+56)" data-tel="+56" data-code="CL">🇨🇱 Chili (+56)</option>
                                        <option value="Chine (+86)" data-tel="+86" data-code="CN">🇨🇳 Chine (+86)</option>
                                        <option value="Chypre (+357)" data-tel="+357" data-code="CY">🇨🇾 Chypre (+357)</option>
                                        <option value="Colombie (+57)" data-tel="+57" data-code="CO">🇨🇴 Colombie (+57)</option>
                                        <option value="Comores (+269)" data-tel="+269" data-code="KM">🇰🇲 Comores (+269)</option>
                                        <option value="Congo-Brazzaville (+242)" data-tel="+242" data-code="CG">🇨🇬
                                            Congo-Brazzaville (+242)</option>
                                        <option value="Corée du Nord (+850)" data-tel="+850" data-code="KP">🇰🇵 Corée du Nord (+850)
                                        </option>
                                        <option value="Corée du Sud (+82)" data-tel="+82" data-code="KR">🇰🇷 Corée du Sud (+82)
                                        </option>
                                        <option value="Costa Rica (+506)" data-tel="+506" data-code="CR">🇨🇷 Costa Rica (+506)
                                        </option>
                                        <option value="Croatie (+385)" data-tel="+385" data-code="HR">🇭🇷 Croatie (+385)</option>
                                        <option value="Cuba (+53)" data-tel="+53" data-code="CU">🇨🇺 Cuba (+53)</option>
                                        <option value="Curacao (+599)" data-tel="+599" data-code="CW">🇨🇼 Curacao (+599)</option>
                                        <option value="Côte d’Ivoire (+225)" data-tel="+225" data-code="CI">🇨🇮 Côte d’Ivoire (+225)
                                        </option>
                                        <option value="Danemark (+45)" data-tel="+45" data-code="DK">🇩🇰 Danemark (+45)</option>
                                        <option value="Djibouti (+253)" data-tel="+253" data-code="DJ">🇩🇯 Djibouti (+253)</option>
                                        <option value="Dominique (+1767)" data-tel="+1767" data-code="DM">🇩🇲 Dominique (+1767)
                                        </option>
                                        <option value="Égypte (+20)" data-tel="+20" data-code="EG">🇪🇬 Égypte (+20)</option>
                                        <option value="El Salvador (+503)" data-tel="+503" data-code="SV">🇸🇻 El Salvador (+503)
                                        </option>
                                        <option value="Émirats arabes unis (+971)" data-tel="+971" data-code="AE">🇦🇪 Émirats arabes
                                            unis (+971)</option>
                                        <option value="Équateur (+593)" data-tel="+593" data-code="EC">🇪🇨 Équateur (+593)</option>
                                        <option value="Érythrée (+291)" data-tel="+291" data-code="ER">🇪🇷 Érythrée (+291)</option>
                                        <option value="Espagne (+34)" data-tel="+34" data-code="ES">🇪🇸 Espagne (+34)</option>
                                        <option value="Estonie (+372)" data-tel="+372" data-code="EE">🇪🇪 Estonie (+372)</option>
                                        <option value="États-Unis (+1)" data-tel="+1" data-code="US">🇺🇸 États-Unis (+1)</option>
                                        <option value="Éthiopie (+251)" data-tel="+251" data-code="ET">🇪🇹 Éthiopie (+251)</option>
                                        <option value="Fidji (+679)" data-tel="+679" data-code="FJ">🇫🇯 Fidji (+679)</option>
                                        <option value="Finlande (+358)" data-tel="+358" data-code="FI">🇫🇮 Finlande (+358)</option>
                                        <option value="France (+33)" data-tel="+33" data-code="FR">🇫🇷 France (+33)</option>
                                        <option value="Gabon (+241)" data-tel="+241" data-code="GA">🇬🇦 Gabon (+241)</option>
                                        <option value="Gambie (+220)" data-tel="+220" data-code="GM">🇬🇲 Gambie (+220)</option>
                                        <option value="Ghana (+233)" data-tel="+233" data-code="GH">🇬🇭 Ghana (+233)</option>
                                        <option value="Gibraltar (+350)" data-tel="+350" data-code="GI">🇬🇮 Gibraltar (+350)
                                        </option>
                                        <option value="Grenade (+1473)" data-tel="+1473" data-code="GD">🇬🇩 Grenade (+1473)</option>
                                        </option>
                                        <option value="Grèce (+30)" data-tel="+30" data-code="GR">🇬🇷 Grèce (+30)</option>
                                        <option value="Guadeloupe (+590)" data-tel="+590" data-code="GP">🇬🇵 Guadeloupe (+590)
                                        </option>
                                        <option value="Guam (+1671)" data-tel="+1671" data-code="GU">🇬🇺 Guam (+1671)</option>
                                        <option value="Guatemala (+502)" data-tel="+502" data-code="GT">🇬🇹 Guatemala (+502)
                                        </option>
                                        <option value="Guernesey (+44)" data-tel="+44" data-code="GG">🇬🇬 Guernesey (+44)</option>
                                        <option value="Guinée (+224)" data-tel="+224" data-code="GN">🇬🇳 Guinée (+224)</option>
                                        <option value="Guinée équatoriale (+240)" data-tel="+240" data-code="GQ">🇬🇶 Guinée
                                            équatoriale (+240)</option>
                                        <option value="Guinée-Bissau (+245)" data-tel="+245" data-code="GW">🇬🇼 Guinée-Bissau (+245)
                                        </option>
                                        <option value="Guyana (+592)" data-tel="+592" data-code="GY">🇬🇾 Guyana (+592)</option>
                                        <option value="Guyane française (+594)" data-tel="+594" data-code="GF">🇬🇫 Guyane française
                                            (+594)</option>
                                        <option value="Géorgie (+995)" data-tel="+995" data-code="GE">🇬🇪 Géorgie (+995)</option>

                                        <option value="Haïti (+509)" data-tel="+509" data-code="HT">🇭🇹 Haïti (+509)</option>
                                        <option value="Honduras (+504)" data-tel="+504" data-code="HN">🇭🇳 Honduras (+504)</option>
                                        <option value="Hongrie (+36)" data-tel="+36" data-code="HU">🇭🇺 Hongrie (+36)</option>
                                        <option value="Inde (+91)" data-tel="+91" data-code="IN">🇮🇳 Inde (+91)</option>
                                        <option value="Irak (+964)" data-tel="+964" data-code="IQ">🇮🇶 Irak (+964)</option>
                                        <option value="Iran (+98)" data-tel="+98" data-code="IR">🇮🇷 Iran (+98)</option>
                                        <option value="Irlande (+353)" data-tel="+353" data-code="IE">🇮🇪 Irlande (+353)</option>
                                        <option value="Islande (+354)" data-tel="+354" data-code="IS">🇮🇸 Islande (+354)</option>
                                        <option value="Israël (+972)" data-tel="+972" data-code="IL">🇮🇱 Israël (+972)</option>
                                        <option value="Italie (+39)" data-tel="+39" data-code="IT">🇮🇹 Italie (+39)</option>
                                        <option value="Jamaïque (+1876)" data-tel="+1876" data-code="JM">🇯🇲 Jamaïque (+1876)
                                        </option>
                                        <option value="Japon (+81)" data-tel="+81" data-code="JP">🇯🇵 Japon (+81)</option>
                                        <option value="Jersey (+44)" data-tel="+44" data-code="JE">🇯🇪 Jersey (+44)</option>
                                        <option value="Jordanie (+962)" data-tel="+962" data-code="JO">🇯🇴 Jordanie (+962)</option>
                                        <option value="Kazakhstan (+7)" data-tel="+7" data-code="KZ">🇰🇿 Kazakhstan (+7)</option>
                                        <option value="Kenya (+254)" data-tel="+254" data-code="KE">🇰🇪 Kenya (+254)</option>
                                        <option value="Kirghizistan (+996)" data-tel="+996" data-code="KG">🇰🇬 Kirghizistan (+996)
                                        </option>
                                        <option value="Kiribati (+686)" data-tel="+686" data-code="KI">🇰🇮 Kiribati (+686)</option>
                                        <option value="Kosovo (+383)" data-tel="+383" data-code="XK">🇽🇰 Kosovo (+383)</option>
                                        <option value="Koweït (+965)" data-tel="+965" data-code="KW">🇰🇼 Koweït (+965)</option>
                                        <option value="Laos (+856)" data-tel="+856" data-code="LA">🇱🇦 Laos (+856)</option>
                                        <option value="Lesotho (+266)" data-tel="+266" data-code="LS">🇱🇸 Lesotho (+266)</option>
                                        <option value="Lettonie (+371)" data-tel="+371" data-code="LV">🇱🇻 Lettonie (+371)</option>
                                        <option value="Liban (+961)" data-tel="+961" data-code="LB">🇱🇧 Liban (+961)</option>
                                        <option value="Libye (+218)" data-tel="+218" data-code="LY">🇱🇾 Libye (+218)</option>
                                        <option value="Libéria (+231)" data-tel="+231" data-code="LR">🇱🇷 Libéria (+231)</option>
                                        <option value="Liechtenstein (+423)" data-tel="+423" data-code="LI">🇱🇮 Liechtenstein (+423)
                                        </option>
                                        <option value="Lituanie (+370)" data-tel="+370" data-code="LT">🇱🇹 Lituanie (+370)</option>
                                        <option value="Luxembourg (+352)" data-tel="+352" data-code="LU">🇱🇺 Luxembourg (+352)
                                        </option>
                                        <option value="Macédoine (+389)" data-tel="+389" data-code="MK">🇲🇰 Macédoine (+389)
                                        </option>
                                        <option value="Madagascar (+261)" data-tel="+261" data-code="MG">🇲🇬 Madagascar (+261)
                                        </option>
                                        <option value="Malaisie (+60)" data-tel="+60" data-code="MY">🇲🇾 Malaisie (+60)</option>
                                        <option value="Malawi (+265)" data-tel="+265" data-code="MW">🇲🇼 Malawi (+265)</option>
                                        <option value="Maldives (+960)" data-tel="+960" data-code="MV">🇲🇻 Maldives (+960)</option>
                                        <option value="Mali (+223)" data-tel="+223" data-code="ML">🇲🇱 Mali (+223)</option>
                                        <option value="Malte (+356)" data-tel="+356" data-code="MT">🇲🇹 Malte (+356)</option>
                                        <option value="Maroc (+212)" data-tel="+212" data-code="MA">🇲🇦 Maroc (+212)</option>
                                        <option value="Martinique (+596)" data-tel="+596" data-code="MQ">🇲🇶 Martinique (+596)
                                        </option>
                                        <option value="Maurice (+230)" data-tel="+230" data-code="MU">🇲🇺 Maurice (+230)</option>
                                        <option value="Mauritanie (+222)" data-tel="+222" data-code="MR">🇲🇷 Mauritanie (+222)
                                        </option>
                                        <option value="Mayotte (+262)" data-tel="+262" data-code="YT">🇾🇹 Mayotte (+262)</option>
                                        <option value="Mexique (+52)" data-tel="+52" data-code="MX">🇲🇽 Mexique (+52)</option>
                                        <option value="Moldavie (+373)" data-tel="+373" data-code="MD">🇲🇩 Moldavie (+373)</option>
                                        <option value="Monaco (+377)" data-tel="+377" data-code="MC">🇲🇨 Monaco (+377)</option>
                                        <option value="Mongolie (+976)" data-tel="+976" data-code="MN">🇲🇳 Mongolie (+976)</option>
                                        <option value="Montserrat (+354)" data-tel="+354" data-code="MS">🇲🇸 Montserrat (+354)
                                        </option>
                                        <option value="Monténégro (+382)" data-tel="+382" data-code="ME">🇲🇪 Monténégro (+382)
                                        </option>
                                        <option value="Mozambique (+258)" data-tel="+258" data-code="MZ">🇲🇿 Mozambique (+258)
                                        </option>
                                        <option value="Myanmar (+95)" data-tel="+95" data-code="MM">🇲🇲 Myanmar (+95)</option>
                                        <option value="Namibie (+264)" data-tel="+264" data-code="NA">🇳🇦 Namibie (+264)</option>
                                        <option value="Nauru (+674)" data-tel="+674" data-code="NR">🇳🇷 Nauru (+674)</option>
                                        <option value="Nicaragua (+505)" data-tel="+505" data-code="NI">🇳🇮 Nicaragua (+505)
                                        </option>
                                        <option value="Niger (+227)" data-tel="+227" data-code="NE">🇳🇪 Niger (+227)</option>
                                        <option value="Nigéria (+234)" data-tel="+234" data-code="NG">🇳🇬 Nigéria (+234)</option>
                                        <option value="Niue (+683)" data-tel="+683" data-code="NU">🇳🇺 Niue (+683)</option>
                                        <option value="Norvège (+47)" data-tel="+47" data-code="NO">🇳🇴 Norvège (+47)</option>
                                        <option value="Nouvelle-Calédonie (+687)" data-tel="+687" data-code="NC">🇳🇨
                                            Nouvelle-Calédonie (+687)</option>
                                        <option value="Nouvelle-Zélande (+64)" data-tel="+64" data-code="NZ">🇳🇿 Nouvelle-Zélande
                                            (+64)</option>
                                        <option value="Népal (+977)" data-tel="+977" data-code="NP">🇳🇵 Népal (+977)</option>
                                        <option value="Oman (+968)" data-tel="+968" data-code="OM">🇴🇲 Oman (+968)</option>
                                        <option value="Ouganda (+256)" data-tel="+256" data-code="UG">🇺🇬 Ouganda (+256)</option>
                                        <option value="Ouzbékistan (+998)" data-tel="+998" data-code="UZ">🇺🇿 Ouzbékistan (+998)
                                        </option>
                                        <option value="Pakistan (+92)" data-tel="+92" data-code="PK">🇵🇰 Pakistan (+92)</option>
                                        <option value="Palaos (+680)" data-tel="+680" data-code="PW">🇵🇼 Palaos (+680)</option>
                                        <option value="Panama (+507)" data-tel="+507" data-code="PA">🇵🇦 Panama (+507)</option>
                                        <option value="Papouasie-Nouvelle-Guinée (+675)" data-tel="+675" data-code="PG">🇵🇬
                                            Papouasie-Nouvelle-Guinée (+675)</option>
                                        <option value="Paraguay (+595)" data-tel="+595" data-code="PY">🇵🇾 Paraguay (+595)</option>
                                        <option value="Pays-Bas (+31)" data-tel="+31" data-code="NL">🇳🇱 Pays-Bas (+31)</option>
                                        <option value="Philippines (+63)" data-tel="+63" data-code="PH">🇵🇭 Philippines (+63)
                                        </option>
                                        <option value="Pitcairn (+672)" data-tel="+672" data-code="PN">🇵🇳 Pitcairn (+672)</option>
                                        <option value="Pologne (+48)" data-tel="+48" data-code="PL">🇵🇱 Pologne (+48)</option>
                                        <option value="Polynésie française (+689)" data-tel="+689" data-code="PF">🇵🇫 Polynésie
                                            française (+689)</option>
                                        <option value="Porto Rico (+1)" data-tel="+1" data-code="PR">🇵🇷 Porto Rico (+1)</option>
                                        <option value="Portugal (+351)" data-tel="+351" data-code="PT">🇵🇹 Portugal (+351)</option>
                                        <option value="Pérou (+51)" data-tel="+51" data-code="PE">🇵🇪 Pérou (+51)</option>
                                        <option value="Qatar (+974)" data-tel="+974" data-code="QA">🇶🇦 Qatar (+974)</option>
                                        <option value="R.A.S. chinoise de Hong Kong (+852)" data-tel="+852" data-code="HK">🇭🇰
                                            R.A.S. chinoise de Hong Kong (+852)</option>
                                        <option value="R.A.S. chinoise de Macao (+853)" data-tel="+853" data-code="MO">🇲🇴 R.A.S.
                                            chinoise de Macao (+853)</option>
                                        <option value="Roumanie (+40)" data-tel="+40" data-code="RO">🇷🇴 Roumanie (+40)</option>
                                        <option value="Royaume-Uni (+44)" data-tel="+44" data-code="GB">🇬🇧 Royaume-Uni (+44)
                                        </option>
                                        <option value="Russie (+7)" data-tel="+7" data-code="RU">🇷🇺 Russie (+7)</option>
                                        <option value="Rwanda (+250)" data-tel="+250" data-code="RW">🇷🇼 Rwanda (+250)</option>
                                        <option value="République centrafricaine (+236)" data-tel="+236" data-code="CF">🇨🇫
                                            République centrafricaine (+236)</option>
                                        <option value="République dominicaine (+1)" data-tel="+1" data-code="DO">🇩🇴 République
                                            dominicaine (+1)</option>
                                        <option value="République démocratique du Congo (+243)" data-tel="+243" data-code="CD">🇨🇩
                                            République démocratique du Congo (+243)</option>
                                        <option value="République tchèque (+420)" data-tel="+420" data-code="CZ">🇨🇿 République
                                            tchèque (+420)</option>
                                        <option value="Réunion (+262)" data-tel="+262" data-code="RE">🇷🇪 Réunion (+262)</option>
                                        <option value="Sahara occidental (+212)" data-tel="+212" data-code="EH">🇪🇭 Sahara
                                            occidental (+212)</option>
                                        <option value="Saint-Barthélémy (+590)" data-tel="+590" data-code="BL">🇧🇱 Saint-Barthélémy
                                            (+590)</option>
                                        <option value="Saint-Kitts-et-Nevis (+1869)" data-tel="+1869" data-code="KN">🇰🇳
                                            Saint-Kitts-et-Nevis (+1869)</option>
                                        <option value="Saint-Marin (+378)" data-tel="+378" data-code="SM">🇸🇲 Saint-Marin (+378)
                                        </option>
                                        <option value="Saint-Martin (+590)" data-tel="+590" data-code="MF">🇲🇫 Saint-Martin (+590)
                                        </option>
                                        <option value="Saint-Martin (+1721)" data-tel="+1721" data-code="SX">🇸🇽 Saint-Martin
                                            (+1721)</option>
                                        <option value="Saint-Pierre-et-Miquelon (+508)" data-tel="+508" data-code="PM">🇵🇲
                                            Saint-Pierre-et-Miquelon (+508)</option>
                                        <option value="Saint-Vincent-et-les Grenadines (+1784)" data-tel="+1784" data-code="VC">🇻🇨
                                            Saint-Vincent-et-les Grenadines (+1784)</option>
                                        <option value="Sainte-Hélène (+290)" data-tel="+290" data-code="SH">🇸🇭 Sainte-Hélène (+290)
                                        </option>
                                        <option value="Sainte-Lucie (+358)" data-tel="+358" data-code="LC">🇱🇨 Sainte-Lucie (+358)
                                        </option>
                                        <option value="Samoa (+685)" data-tel="+685" data-code="WS">🇼🇸 Samoa (+685)</option>
                                        <option value="Samoa américaines (+1684)" data-tel="+1684" data-code="AS">🇦🇸 Samoa
                                            américaines (+1684)</option>
                                        <option value="Sao Tomé-et-Principe (+239)" data-tel="+239" data-code="ST">🇸🇹 Sao
                                            Tomé-et-Principe (+239)</option>
                                        <option value="Serbie (+381)" data-tel="+381" data-code="RS">🇷🇸 Serbie (+381)</option>
                                        <option value="Seychelles (+248)" data-tel="+248" data-code="SC">🇸🇨 Seychelles (+248)
                                        </option>
                                        <option value="Sierra Leone (+232)" data-tel="+232" data-code="SL">🇸🇱 Sierra Leone (+232)
                                        </option>
                                        <option value="Singapour (+65)" data-tel="+65" data-code="SG">🇸🇬 Singapour (+65)</option>
                                        <option value="Slovaquie (+421)" data-tel="+421" data-code="SK">🇸🇰 Slovaquie (+421)
                                        </option>
                                        <option value="Slovénie (+386)" data-tel="+386" data-code="SI">🇸🇮 Slovénie (+386)</option>
                                        <option value="Somalie (+252)" data-tel="+252" data-code="SO">🇸🇴 Somalie (+252)</option>
                                        <option value="Soudan (+249)" data-tel="+249" data-code="SD">🇸🇩 Soudan (+249)</option>
                                        <option value="Soudan du sud (+211)" data-tel="+211" data-code="SS">🇸🇸 Soudan du sud (+211)
                                        </option>
                                        <option value="Sri Lanka (+94)" data-tel="+94" data-code="LK">🇱🇰 Sri Lanka (+94)</option>
                                        <option value="Suisse (+41)" data-tel="+41" data-code="CH">🇨🇭 Suisse (+41)</option>
                                        <option value="Suriname (+597)" data-tel="+597" data-code="SR">🇸🇷 Suriname (+597)</option>
                                        <option value="Suède (+46)" data-tel="+46" data-code="SE">🇸🇪 Suède (+46)</option>
                                        <option value="Svalbard et Île Jan Mayen (+47)" data-tel="+47" data-code="SJ">🇸🇯 Svalbard
                                            et Île Jan Mayen (+47)</option>
                                        <option value="Swaziland (+268)" data-tel="+268" data-code="SZ">🇸🇿 Swaziland (+268)
                                        </option>
                                        <option value="Syrie (+963)" data-tel="+963" data-code="SY">🇸🇾 Syrie (+963)</option>
                                        <option value="Sénégal (+221)" data-tel="+221" data-code="SN">🇸🇳 Sénégal (+221)</option>
                                        <option value="Tadjikistan (+992)" data-tel="+992" data-code="TJ">🇹🇯 Tadjikistan (+992)
                                        </option>
                                        <option value="Tanzanie (+255)" data-tel="+255" data-code="TZ">🇹🇿 Tanzanie (+255)</option>
                                        <option value="Taïwan (+886)" data-tel="+886" data-code="TW">🇹🇼 Taïwan (+886)</option>
                                        <option value="Tchad (+235)" data-tel="+235" data-code="TD">🇹🇩 Tchad (+235)</option>
                                        <option value="Terres australes françaises (+262)" data-tel="+262" data-code="TF">🇹🇫 Terres
                                            australes françaises (+262)</option>
                                        <option value="Territoire britannique de l'océan Indien (+246)" data-tel="+246"
                                            data-code="IO">🇮🇴 Territoire britannique de l'océan Indien (+246)</option>
                                        <option value="Territoire palestinien (+970)" data-tel="+970" data-code="PS">🇵🇸 Territoire
                                            palestinien (+970)</option>
                                        <option value="Thaïlande (+66)" data-tel="+66" data-code="TH">🇹🇭 Thaïlande (+66)</option>
                                        <option value="Timor oriental (+670)" data-tel="+670" data-code="TL">🇹🇱 Timor oriental
                                            (+670)</option>
                                        <option value="Togo (+228)" data-tel="+228" data-code="TG">🇹🇬 Togo (+228)</option>
                                        <option value="Tokelau (+690)" data-tel="+690" data-code="TK">🇹🇰 Tokelau (+690)</option>
                                        <option value="Tonga (+676)" data-tel="+676" data-code="TO">🇹🇴 Tonga (+676)</option>
                                        <option value="Trinité-et-Tobago (+1868)" data-tel="+1868" data-code="TT">🇹🇹
                                            Trinité-et-Tobago (+1868)</option>
                                        <option value="Tunisie (+216)" data-tel="+216" data-code="TN">🇹🇳 Tunisie (+216)</option>
                                        <option value="Turkménistan (+993)" data-tel="+993" data-code="TM">🇹🇲 Turkménistan (+993)
                                        </option>
                                        <option value="Turquie (+90)" data-tel="+90" data-code="TR">🇹🇷 Turquie (+90)</option>
                                        <option value="Tuvalu (+688)" data-tel="+688" data-code="TV">🇹🇻 Tuvalu (+688)</option>
                                        <option value="Ukraine (+380)" data-tel="+380" data-code="UA">🇺🇦 Ukraine (+380)</option>
                                        <option value="Uruguay (+598)" data-tel="+598" data-code="UY">🇺🇾 Uruguay (+598)</option>
                                        <option value="Vanuatu (+678)" data-tel="+678" data-code="VU">🇻🇺 Vanuatu (+678)</option>
                                        <option value="Venezuela (+58)" data-tel="+58" data-code="VE">🇻🇪 Venezuela (+58)</option>
                                        <option value="Viêt Nam (+84)" data-tel="+84" data-code="VN">🇻🇳 Viêt Nam (+84)</option>
                                        <option value="Wallis-et-Futuna (+681)" data-tel="+681" data-code="WF">🇼🇫 Wallis-et-Futuna
                                            (+681)</option>
                                        <option value="Yémen (+967)" data-tel="+967" data-code="YE">🇾🇪 Yémen (+967)</option>
                                        <option value="Zambie (+260)" data-tel="+260" data-code="ZM">🇿🇲 Zambie (+260)</option>
                                        <option value="Zimbabwe (+263)" data-tel="+263" data-code="ZW">🇿🇼 Zimbabwe (+263)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Téléphone</label>
                                <div class="input-group">
                                    <input type="tel" id="phone" name="phone" class="form-control" placeholder="Numéro de téléphone"
                                        value="+229" pattern="\+[0-9]{8,}" title="Numéro au format international requis.">
                                    <span class="input-group-text"><i class="ti ti-phone"></i></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="password" class="form-label">Mot de passe</label>
                                <div class="pass-group">
                                    <input type="password" name="password" id="password" class="form-control" placeholder="Votre mot de passe" autocomplete="new-password" minlength="8" required>
                                    <span class="ti toggle-password ti-eye-off"></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                                <div class="pass-group">
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Confirmer le mot de passe" autocomplete="new-password" required>
                                    <span class="ti toggle-passwords ti-eye-off"></span>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary w-100">S'inscrire</button>
                        </div>

                        <div class="text-center mt-3">
                            <small class="text-muted">Vous avez déjà un compte ? <a href="{{ route('expert.login') }}">Se connecter</a></small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
