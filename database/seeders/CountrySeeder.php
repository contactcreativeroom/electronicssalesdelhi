<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('countries')->insert([
              [
                "name" => "Afghanistan",
                "local" => "Afghanistan (l')",
                "code" => "AF"
              ],
              [
                "name" => "Åland Islands",
                "local" => "Åland(les Îles)",
                "code" => "AX"
              ],
              [
                "name" => "Albania",
                "local" => "Albanie (l')",
                "code" => "AL"
              ],
              [
                "name" => "Algeria",
                "local" => "Algérie (l')",
                "code" => "DZ"
              ],
              [
                "name" => "American Samoa",
                "local" => "Samoa américaines (les)",
                "code" => "AS"
              ],
              [
                "name" => "Andorra",
                "local" => "Andorre (l')",
                "code" => "AD"
              ],
              [
                "name" => "Angola",
                "local" => "Angola (l')",
                "code" => "AO"
              ],
              [
                "name" => "Anguilla",
                "local" => "Anguilla",
                "code" => "AI"
              ],
              [
                "name" => "Antarctica",
                "local" => "Antarctique (l')",
                "code" => "AQ"
              ],
              [
                "name" => "Antigua and Barbuda",
                "local" => "Antigua-et-Barbuda",
                "code" => "AG"
              ],
              [
                "name" => "Argentina",
                "local" => "Argentine (l')",
                "code" => "AR"
              ],
              [
                "name" => "Armenia",
                "local" => "Arménie (l')",
                "code" => "AM"
              ],
              [
                "name" => "Aruba",
                "local" => "Aruba",
                "code" => "AW"
              ],
              [
                "name" => "Australia",
                "local" => "Australie (l')",
                "code" => "AU"
              ],
              [
                "name" => "Austria",
                "local" => "Autriche (l')",
                "code" => "AT"
              ],
              [
                "name" => "Azerbaijan",
                "local" => "Azerbaïdjan (l')",
                "code" => "AZ"
              ],
              [
                "name" => "Bahamas (the)",
                "local" => "Bahamas (les)",
                "code" => "BS"
              ],
              [
                "name" => "Bahrain",
                "local" => "Bahreïn",
                "code" => "BH"
              ],
              [
                "name" => "Bangladesh",
                "local" => "Bangladesh (le)",
                "code" => "BD"
              ],
              [
                "name" => "Barbados",
                "local" => "Barbade (la)",
                "code" => "BB"
              ],
              [
                "name" => "Belarus",
                "local" => "Bélarus (le)",
                "code" => "BY"
              ],
              [
                "name" => "Belgium",
                "local" => "Belgique (la)",
                "code" => "BE"
              ],
              [
                "name" => "Belize",
                "local" => "Belize (le)",
                "code" => "BZ"
              ],
              [
                "name" => "Benin",
                "local" => "Bénin (le)",
                "code" => "BJ"
              ],
              [
                "name" => "Bermuda",
                "local" => "Bermudes (les)",
                "code" => "BM"
              ],
              [
                "name" => "Bhutan",
                "local" => "Bhoutan (le)",
                "code" => "BT"
              ],
              [
                "name" => "Bolivia (Plurinational State of)",
                "local" => "Bolivie (État plurinational de)",
                "code" => "BO"
              ],
              [
                "name" => "Bonaire, Sint Eustatius and Saba",
                "local" => "Bonaire, Saint-Eustache et Saba",
                "code" => "BQ"
              ],
              [
                "name" => "Bosnia and Herzegovina",
                "local" => "Bosnie-Herzégovine (la)",
                "code" => "BA"
              ],
              [
                "name" => "Botswana",
                "local" => "Botswana (le)",
                "code" => "BW"
              ],
              [
                "name" => "Bouvet Island",
                "local" => "Bouvet (l'Île)",
                "code" => "BV"
              ],
              [
                "name" => "Brazil",
                "local" => "Brésil (le)",
                "code" => "BR"
              ],
              [
                "name" => "British Indian Ocean Territory (the)",
                "local" => "Indien (le Territoire britannique de l'océan)",
                "code" => "IO"
              ],
              [
                "name" => "Brunei Darussalam",
                "local" => "Brunéi Darussalam (le)",
                "code" => "BN"
              ],
              [
                "name" => "Bulgaria",
                "local" => "Bulgarie (la)",
                "code" => "BG"
              ],
              [
                "name" => "Burkina Faso",
                "local" => "Burkina Faso (le)",
                "code" => "BF"
              ],
              [
                "name" => "Burundi",
                "local" => "Burundi (le)",
                "code" => "BI"
              ],
              [
                "name" => "Cabo Verde",
                "local" => "Cabo Verde",
                "code" => "CV"
              ],
              [
                "name" => "Cambodia",
                "local" => "Cambodge (le)",
                "code" => "KH"
              ],
              [
                "name" => "Cameroon",
                "local" => "Cameroun (le)",
                "code" => "CM"
              ],
              [
                "name" => "Canada",
                "local" => "Canada (le)",
                "code" => "CA"
              ],
              [
                "name" => "Cayman Islands (the)",
                "local" => "Caïmans (les Îles)",
                "code" => "KY"
              ],
              [
                "name" => "Central African Republic (the)",
                "local" => "République centrafricaine (la)",
                "code" => "CF"
              ],
              [
                "name" => "Chad",
                "local" => "Tchad (le)",
                "code" => "TD"
              ],
              [
                "name" => "Chile",
                "local" => "Chili (le)",
                "code" => "CL"
              ],
              [
                "name" => "China",
                "local" => "Chine (la)",
                "code" => "CN"
              ],
              [
                "name" => "Christmas Island",
                "local" => "Christmas (l'Île)",
                "code" => "CX"
              ],
              [
                "name" => "Cocos (Keeling) Islands (the)",
                "local" => "Cocos (les Îles)/ Keeling (les Îles)",
                "code" => "CC"
              ],
              [
                "name" => "Colombia",
                "local" => "Colombie (la)",
                "code" => "CO"
              ],
              [
                "name" => "Comoros (the)",
                "local" => "Comores (les)",
                "code" => "KM"
              ],
              [
                "name" => "Democratic Republic of the Congo",
                "local" => "Congo (la République démocratique du)",
                "code" => "CD"
              ],
              [
                "name" => "Republic of the Congo",
                "local" => "Congo (le)",
                "code" => "CG"
              ],
              [
                "name" => "Cook Islands (the)",
                "local" => "Cook (les Îles)",
                "code" => "CK"
              ],
              [
                "name" => "Costa Rica",
                "local" => "Costa Rica (le)",
                "code" => "CR"
              ],
              [
                "name" => "Côte d'Ivoire",
                "local" => "Côte d'Ivoire (la)",
                "code" => "CI"
              ],
              [
                "name" => "Croatia",
                "local" => "Croatie (la)",
                "code" => "HR"
              ],
              [
                "name" => "Cuba",
                "local" => "Cuba",
                "code" => "CU"
              ],
              [
                "name" => "Curaçao",
                "local" => "Curaçao",
                "code" => "CW"
              ],
              [
                "name" => "Cyprus",
                "local" => "Chypre",
                "code" => "CY"
              ],
              [
                "name" => "Czech Republic (the)",
                "local" => "tchèque (la République)",
                "code" => "CZ"
              ],
              [
                "name" => "Denmark",
                "local" => "Danemark (le)",
                "code" => "DK"
              ],
              [
                "name" => "Djibouti",
                "local" => "Djibouti",
                "code" => "DJ"
              ],
              [
                "name" => "Dominica",
                "local" => "Dominique (la)",
                "code" => "DM"
              ],
              [
                "name" => "Dominican Republic (the)",
                "local" => "dominicaine (la République)",
                "code" => "DO"
              ],
              [
                "name" => "East Timor",
                "local" => "East Timor",
                "code" => "TL"
              ],
              [
                "name" => "Ecuador",
                "local" => "Équateur (l')",
                "code" => "EC"
              ],
              [
                "name" => "Egypt",
                "local" => "Égypte (l')",
                "code" => "EG"
              ],
              [
                "name" => "El Salvador",
                "local" => "El Salvador",
                "code" => "SV"
              ],
              [
                "name" => "Equatorial Guinea",
                "local" => "Guinée équatoriale (la)",
                "code" => "GQ"
              ],
              [
                "name" => "Eritrea",
                "local" => "Érythrée (l')",
                "code" => "ER"
              ],
              [
                "name" => "Estonia",
                "local" => "Estonie (l')",
                "code" => "EE"
              ],
              [
                "name" => "Ethiopia",
                "local" => "Éthiopie (l')",
                "code" => "ET"
              ],
              [
                "name" => "Falkland Islands (the) [Malvinas]",
                "local" => "Falkland (les Îles)/Malouines (les Îles)",
                "code" => "FK"
              ],
              [
                "name" => "Faroe Islands (the)",
                "local" => "Féroé (les Îles)",
                "code" => "FO"
              ],
              [
                "name" => "Fiji",
                "local" => "Fidji (les)",
                "code" => "FJ"
              ],
              [
                "name" => "Finland",
                "local" => "Finlande (la)",
                "code" => "FI"
              ],
              [
                "name" => "France",
                "local" => "France (la)",
                "code" => "FR"
              ],
              [
                "name" => "French Guiana",
                "local" => "Guyane française (la )",
                "code" => "GF"
              ],
              [
                "name" => "French Polynesia",
                "local" => "Polynésie française (la)",
                "code" => "PF"
              ],
              [
                "name" => "French Southern Territories (the)",
                "local" => "Terres australes françaises (les)",
                "code" => "TF"
              ],
              [
                "name" => "Gabon",
                "local" => "Gabon (le)",
                "code" => "GA"
              ],
              [
                "name" => "Gambia (the)",
                "local" => "Gambie (la)",
                "code" => "GM"
              ],
              [
                "name" => "Georgia",
                "local" => "Géorgie (la)",
                "code" => "GE"
              ],
              [
                "name" => "Germany",
                "local" => "Allemagne (l')",
                "code" => "DE"
              ],
              [
                "name" => "Ghana",
                "local" => "Ghana (le)",
                "code" => "GH"
              ],
              [
                "name" => "Gibraltar",
                "local" => "Gibraltar",
                "code" => "GI"
              ],
              [
                "name" => "Greece",
                "local" => "Grèce (la)",
                "code" => "GR"
              ],
              [
                "name" => "Greenland",
                "local" => "Groenland (le)",
                "code" => "GL"
              ],
              [
                "name" => "Grenada",
                "local" => "Grenade (la)",
                "code" => "GD"
              ],
              [
                "name" => "Guadeloupe",
                "local" => "Guadeloupe (la)",
                "code" => "GP"
              ],
              [
                "name" => "Guam",
                "local" => "Guam",
                "code" => "GU"
              ],
              [
                "name" => "Guatemala",
                "local" => "Guatemala (le)",
                "code" => "GT"
              ],
              [
                "name" => "Guernsey",
                "local" => "Guernesey",
                "code" => "GG"
              ],
              [
                "name" => "Guinea",
                "local" => "Guinée (la)",
                "code" => "GN"
              ],
              [
                "name" => "Guinea-Bissau",
                "local" => "Guinée-Bissau (la)",
                "code" => "GW"
              ],
              [
                "name" => "Guyana",
                "local" => "Guyana (le)",
                "code" => "GY"
              ],
              [
                "name" => "Haiti",
                "local" => "Haïti",
                "code" => "HT"
              ],
              [
                "name" => "Heard Island and McDonald Islands",
                "local" => "Heard-et-Îles MacDonald (l'Île)",
                "code" => "HM"
              ],
              [
                "name" => "Holy See (the)",
                "local" => "Saint-Siège (le)",
                "code" => "VA"
              ],
              [
                "name" => "Honduras",
                "local" => "Honduras (le)",
                "code" => "HN"
              ],
              [
                "name" => "Hong Kong",
                "local" => "Hong Kong",
                "code" => "HK"
              ],
              [
                "name" => "Hungary",
                "local" => "Hongrie (la)",
                "code" => "HU"
              ],
              [
                "name" => "Iceland",
                "local" => "Islande (l')",
                "code" => "IS"
              ],
              [
                "name" => "India",
                "local" => "Inde (l')",
                "code" => "IN"
              ],
              [
                "name" => "Indonesia",
                "local" => "Indonésie (l')",
                "code" => "ID"
              ],
              [
                "name" => "Iran (Islamic Republic of)",
                "local" => "Iran (République Islamique d')",
                "code" => "IR"
              ],
              [
                "name" => "Iraq",
                "local" => "Iraq (l')",
                "code" => "IQ"
              ],
              [
                "name" => "Ireland",
                "local" => "Irlande (l')",
                "code" => "IE"
              ],
              [
                "name" => "Isle of Man",
                "local" => "Île de Man",
                "code" => "IM"
              ],
              [
                "name" => "Israel",
                "local" => "Israël",
                "code" => "IL"
              ],
              [
                "name" => "Italy",
                "local" => "Italie (l')",
                "code" => "IT"
              ],
              [
                "name" => "Jamaica",
                "local" => "Jamaïque (la)",
                "code" => "JM"
              ],
              [
                "name" => "Japan",
                "local" => "Japon (le)",
                "code" => "JP"
              ],
              [
                "name" => "Jersey",
                "local" => "Jersey",
                "code" => "JE"
              ],
              [
                "name" => "Jordan",
                "local" => "Jordanie (la)",
                "code" => "JO"
              ],
              [
                "name" => "Kazakhstan",
                "local" => "Kazakhstan (le)",
                "code" => "KZ"
              ],
              [
                "name" => "Kenya",
                "local" => "Kenya (le)",
                "code" => "KE"
              ],
              [
                "name" => "Kiribati",
                "local" => "Kiribati",
                "code" => "KI"
              ],
              [
                "name" => "Korea (the Democratic People's Republic of)",
                "local" => "Corée (la République populaire démocratique de)",
                "code" => "KP"
              ],
              [
                "name" => "Korea (the Republic of)",
                "local" => "Corée (la République de)",
                "code" => "KR"
              ],
              [
                "name" => "Kuwait",
                "local" => "Koweït (le)",
                "code" => "KW"
              ],
              [
                "name" => "Kyrgyzstan",
                "local" => "Kirghizistan (le)",
                "code" => "KG"
              ],
              [
                "name" => "Lao People's Democratic Republic (the)",
                "local" => "Lao, République démocratique populaire",
                "code" => "LA"
              ],
              [
                "name" => "Latvia",
                "local" => "Lettonie (la)",
                "code" => "LV"
              ],
              [
                "name" => "Lebanon",
                "local" => "Liban (le)",
                "code" => "LB"
              ],
              [
                "name" => "Lesotho",
                "local" => "Lesotho (le)",
                "code" => "LS"
              ],
              [
                "name" => "Liberia",
                "local" => "Libéria (le)",
                "code" => "LR"
              ],
              [
                "name" => "Libya",
                "local" => "Libye (la)",
                "code" => "LY"
              ],
              [
                "name" => "Liechtenstein",
                "local" => "Liechtenstein (le)",
                "code" => "LI"
              ],
              [
                "name" => "Lithuania",
                "local" => "Lituanie (la)",
                "code" => "LT"
              ],
              [
                "name" => "Luxembourg",
                "local" => "Luxembourg (le)",
                "code" => "LU"
              ],
              [
                "name" => "Macao",
                "local" => "Macao",
                "code" => "MO"
              ],
              [
                "name" => "North Macedonia",
                "local" => "Macédoine du Nord",
                "code" => "MK"
              ],
              [
                "name" => "Madagascar",
                "local" => "Madagascar",
                "code" => "MG"
              ],
              [
                "name" => "Malawi",
                "local" => "Malawi (le)",
                "code" => "MW"
              ],
              [
                "name" => "Malaysia",
                "local" => "Malaisie (la)",
                "code" => "MY"
              ],
              [
                "name" => "Maldives",
                "local" => "Maldives (les)",
                "code" => "MV"
              ],
              [
                "name" => "Mali",
                "local" => "Mali (le)",
                "code" => "ML"
              ],
              [
                "name" => "Malta",
                "local" => "Malte",
                "code" => "MT"
              ],
              [
                "name" => "Marshall Islands (the)",
                "local" => "Marshall (Îles)",
                "code" => "MH"
              ],
              [
                "name" => "Martinique",
                "local" => "Martinique (la)",
                "code" => "MQ"
              ],
              [
                "name" => "Mauritania",
                "local" => "Mauritanie (la)",
                "code" => "MR"
              ],
              [
                "name" => "Mauritius",
                "local" => "Maurice",
                "code" => "MU"
              ],
              [
                "name" => "Mayotte",
                "local" => "Mayotte",
                "code" => "YT"
              ],
              [
                "name" => "Mexico",
                "local" => "Mexique (le)",
                "code" => "MX"
              ],
              [
                "name" => "Micronesia (Federated States of)",
                "local" => "Micronésie (États fédérés de)",
                "code" => "FM"
              ],
              [
                "name" => "Moldova (the Republic of)",
                "local" => "Moldova , République de",
                "code" => "MD"
              ],
              [
                "name" => "Monaco",
                "local" => "Monaco",
                "code" => "MC"
              ],
              [
                "name" => "Mongolia",
                "local" => "Mongolie (la)",
                "code" => "MN"
              ],
              [
                "name" => "Montenegro",
                "local" => "Monténégro (le)",
                "code" => "ME"
              ],
              [
                "name" => "Montserrat",
                "local" => "Montserrat",
                "code" => "MS"
              ],
              [
                "name" => "Morocco",
                "local" => "Maroc (le)",
                "code" => "MA"
              ],
              [
                "name" => "Mozambique",
                "local" => "Mozambique (le)",
                "code" => "MZ"
              ],
              [
                "name" => "Myanmar",
                "local" => "Myanmar (le)",
                "code" => "MM"
              ],
              [
                "name" => "Namibia",
                "local" => "Namibie (la)",
                "code" => "NA"
              ],
              [
                "name" => "Nauru",
                "local" => "Nauru",
                "code" => "NR"
              ],
              [
                "name" => "Nepal",
                "local" => "Népal (le)",
                "code" => "NP"
              ],
              [
                "name" => "Netherlands (the)",
                "local" => "Pays-Bas (les)",
                "code" => "NL"
              ],
              [
                "name" => "New Caledonia",
                "local" => "Nouvelle-Calédonie (la)",
                "code" => "NC"
              ],
              [
                "name" => "New Zealand",
                "local" => "Nouvelle-Zélande (la)",
                "code" => "NZ"
              ],
              [
                "name" => "Nicaragua",
                "local" => "Nicaragua (le)",
                "code" => "NI"
              ],
              [
                "name" => "Niger (the)",
                "local" => "Niger (le)",
                "code" => "NE"
              ],
              [
                "name" => "Nigeria",
                "local" => "Nigéria (le)",
                "code" => "NG"
              ],
              [
                "name" => "Niue",
                "local" => "Niue",
                "code" => "NU"
              ],
              [
                "name" => "Norfolk Island",
                "local" => "Norfolk (l'Île)",
                "code" => "NF"
              ],
              [
                "name" => "Northern Mariana Islands (the)",
                "local" => "Mariannes du Nord (les Îles)",
                "code" => "MP"
              ],
              [
                "name" => "Norway",
                "local" => "Norvège (la)",
                "code" => "NO"
              ],
              [
                "name" => "Oman",
                "local" => "Oman",
                "code" => "OM"
              ],
              [
                "name" => "Pakistan",
                "local" => "Pakistan (le)",
                "code" => "PK"
              ],
              [
                "name" => "Palau",
                "local" => "Palaos (les)",
                "code" => "PW"
              ],
              [
                "name" => "Palestine, State of",
                "local" => "Palestine, État de",
                "code" => "PS"
              ],
              [
                "name" => "Panama",
                "local" => "Panama (le)",
                "code" => "PA"
              ],
              [
                "name" => "Papua New Guinea",
                "local" => "Papouasie-Nouvelle-Guinée (la)",
                "code" => "PG"
              ],
              [
                "name" => "Paraguay",
                "local" => "Paraguay (le)",
                "code" => "PY"
              ],
              [
                "name" => "Peru",
                "local" => "Pérou (le)",
                "code" => "PE"
              ],
              [
                "name" => "Philippines (the)",
                "local" => "Philippines (les)",
                "code" => "PH"
              ],
              [
                "name" => "Pitcairn",
                "local" => "Pitcairn",
                "code" => "PN"
              ],
              [
                "name" => "Poland",
                "local" => "Pologne (la)",
                "code" => "PL"
              ],
              [
                "name" => "Portugal",
                "local" => "Portugal (le)",
                "code" => "PT"
              ],
              [
                "name" => "Puerto Rico",
                "local" => "Porto Rico",
                "code" => "PR"
              ],
              [
                "name" => "Qatar",
                "local" => "Qatar (le)",
                "code" => "QA"
              ],
              [
                "name" => "Réunion",
                "local" => "Réunion (La)",
                "code" => "RE"
              ],
              [
                "name" => "Romania",
                "local" => "Roumanie (la)",
                "code" => "RO"
              ],
              [
                "name" => "Russian Federation (the)",
                "local" => "Russie (la Fédération de)",
                "code" => "RU"
              ],
              [
                "name" => "Rwanda",
                "local" => "Rwanda (le)",
                "code" => "RW"
              ],
              [
                "name" => "Saint Barthélemy",
                "local" => "Saint-Barthélemy",
                "code" => "BL"
              ],
              [
                "name" => "Saint Helena, Ascension and Tristan da Cunha",
                "local" => "Sainte-Hélène, Ascension et Tristan da Cunha",
                "code" => "SH"
              ],
              [
                "name" => "Saint Kitts and Nevis",
                "local" => "Saint-Kitts-et-Nevis",
                "code" => "KN"
              ],
              [
                "name" => "Saint Lucia",
                "local" => "Sainte-Lucie",
                "code" => "LC"
              ],
              [
                "name" => "Saint Martin (French part)",
                "local" => "Saint-Martin (partie française)",
                "code" => "MF"
              ],
              [
                "name" => "Saint Pierre and Miquelon",
                "local" => "Saint-Pierre-et-Miquelon",
                "code" => "PM"
              ],
              [
                "name" => "Saint Vincent and the Grenadines",
                "local" => "Saint-Vincent-et-les Grenadines",
                "code" => "VC"
              ],
              [
                "name" => "Samoa",
                "local" => "Samoa (le)",
                "code" => "WS"
              ],
              [
                "name" => "San Marino",
                "local" => "Saint-Marin",
                "code" => "SM"
              ],
              [
                "name" => "Sao Tome and Principe",
                "local" => "Sao Tomé-et-Principe",
                "code" => "ST"
              ],
              [
                "name" => "Saudi Arabia",
                "local" => "Arabie saoudite (l')",
                "code" => "SA"
              ],
              [
                "name" => "Senegal",
                "local" => "Sénégal (le)",
                "code" => "SN"
              ],
              [
                "name" => "Serbia",
                "local" => "Serbie (la)",
                "code" => "RS"
              ],
              [
                "name" => "Seychelles",
                "local" => "Seychelles (les)",
                "code" => "SC"
              ],
              [
                "name" => "Sierra Leone",
                "local" => "Sierra Leone (la)",
                "code" => "SL"
              ],
              [
                "name" => "Singapore",
                "local" => "Singapour",
                "code" => "SG"
              ],
              [
                "name" => "Sint Maarten (Dutch part)",
                "local" => "Saint-Martin (partie néerlandaise)",
                "code" => "SX"
              ],
              [
                "name" => "Slovakia",
                "local" => "Slovaquie (la)",
                "code" => "SK"
              ],
              [
                "name" => "Slovenia",
                "local" => "Slovénie (la)",
                "code" => "SI"
              ],
              [
                "name" => "Solomon Islands",
                "local" => "Salomon (Îles)",
                "code" => "SB"
              ],
              [
                "name" => "Somalia",
                "local" => "Somalie (la)",
                "code" => "SO"
              ],
              [
                "name" => "South Africa",
                "local" => "Afrique du Sud (l')",
                "code" => "ZA"
              ],
              [
                "name" => "South Georgia and the South Sandwich Islands",
                "local" => "Géorgie du Sud-et-les Îles Sandwich du Sud (la)",
                "code" => "GS"
              ],
              [
                "name" => "South Sudan",
                "local" => "Soudan du Sud (le)",
                "code" => "SS"
              ],
              [
                "name" => "Spain",
                "local" => "Espagne (l')",
                "code" => "ES"
              ],
              [
                "name" => "Sri Lanka",
                "local" => "Sri Lanka",
                "code" => "LK"
              ],
              [
                "name" => "Sudan (the)",
                "local" => "Soudan (le)",
                "code" => "SD"
              ],
              [
                "name" => "Suriname",
                "local" => "Suriname (le)",
                "code" => "SR"
              ],
              [
                "name" => "Svalbard and Jan Mayen",
                "local" => "Svalbard et l'Île Jan Mayen (le)",
                "code" => "SJ"
              ],
              [
                "name" => "Eswatini",
                "local" => "Eswatini",
                "code" => "SZ"
              ],
              [
                "name" => "Sweden",
                "local" => "Suède (la)",
                "code" => "SE"
              ],
              [
                "name" => "Switzerland",
                "local" => "Suisse (la)",
                "code" => "CH"
              ],
              [
                "name" => "Syrian Arab Republic",
                "local" => "République arabe syrienne (la)",
                "code" => "SY"
              ],
              [
                "name" => "Taiwan (Province of China)",
                "local" => "Taïwan (Province de Chine)",
                "code" => "TW"
              ],
              [
                "name" => "Tajikistan",
                "local" => "Tadjikistan (le)",
                "code" => "TJ"
              ],
              [
                "name" => "Tanzania, United Republic of",
                "local" => "Tanzanie, République-Unie de",
                "code" => "TZ"
              ],
              [
                "name" => "Thailand",
                "local" => "Thaïlande (la)",
                "code" => "TH"
              ],
              [
                "name" => "Timor-Leste",
                "local" => "Timor-Leste (le)",
                "code" => "TL"
              ],
              [
                "name" => "Togo",
                "local" => "Togo (le)",
                "code" => "TG"
              ],
              [
                "name" => "Tokelau",
                "local" => "Tokelau (les)",
                "code" => "TK"
              ],
              [
                "name" => "Tonga",
                "local" => "Tonga (les)",
                "code" => "TO"
              ],
              [
                "name" => "Trinidad and Tobago",
                "local" => "Trinité-et-Tobago (la)",
                "code" => "TT"
              ],
              [
                "name" => "Tunisia",
                "local" => "Tunisie (la)",
                "code" => "TN"
              ],
              [
                "name" => "Turkey",
                "local" => "Turquie (la)",
                "code" => "TR"
              ],
              [
                "name" => "Turkmenistan",
                "local" => "Turkménistan (le)",
                "code" => "TM"
              ],
              [
                "name" => "Turks and Caicos Islands (the)",
                "local" => "Turks-et-Caïcos (les Îles)",
                "code" => "TC"
              ],
              [
                "name" => "Tuvalu",
                "local" => "Tuvalu (les)",
                "code" => "TV"
              ],
              [
                "name" => "Uganda",
                "local" => "Ouganda (l')",
                "code" => "UG"
              ],
              [
                "name" => "Ukraine",
                "local" => "Ukraine (l')",
                "code" => "UA"
              ],
              [
                "name" => "United Arab Emirates (the)",
                "local" => "Émirats arabes unis (les)",
                "code" => "AE"
              ],
              [
                "name" => "United Kingdom of Great Britain and Northern Ireland (the)",
                "local" => "Royaume-Uni de Grande-Bretagne et d'Irlande du Nord (le)",
                "code" => "GB"
              ],
              [
                "name" => "United States Minor Outlying Islands (the)",
                "local" => "Îles mineures éloignées des États-Unis (les)",
                "code" => "UM"
              ],
              [
                "name" => "United States of America (the)",
                "local" => "États-Unis d'Amérique (les)",
                "code" => "US"
              ],
              [
                "name" => "Uruguay",
                "local" => "Uruguay (l')",
                "code" => "UY"
              ],
              [
                "name" => "Uzbekistan",
                "local" => "Ouzbékistan (l')",
                "code" => "UZ"
              ],
              [
                "name" => "Vanuatu",
                "local" => "Vanuatu (le)",
                "code" => "VU"
              ],
              [
                "name" => "Venezuela (Bolivarian Republic of)",
                "local" => "Venezuela (République bolivarienne du)",
                "code" => "VE"
              ],
              [
                "name" => "Viet Nam",
                "local" => "Viet Nam (le)",
                "code" => "VN"
              ],
              [
                "name" => "Virgin Islands (British)",
                "local" => "Vierges britanniques (les Îles)",
                "code" => "VG"
              ],
              [
                "name" => "Virgin Islands (U.S.)",
                "local" => "Vierges des États-Unis (les Îles)",
                "code" => "VI"
              ],
              [
                "name" => "Wallis and Futuna",
                "local" => "Wallis-et-Futuna ",
                "code" => "WF"
              ],
              [
                "name" => "Western Sahara*",
                "local" => "Sahara occidental (le)*",
                "code" => "EH"
              ],
              [
                "name" => "Yemen",
                "local" => "Yémen (le)",
                "code" => "YE"
              ],
              [
                "name" => "Zambia",
                "local" => "Zambie (la)",
                "code" => "ZM"
              ],
              [
                "name" => "Zimbabwe",
                "local" => "Zimbabwe (le)",
                "code" => "ZW"
              ]
            ]
        );
    }
}
