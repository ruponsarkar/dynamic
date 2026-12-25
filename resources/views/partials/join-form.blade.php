{{-- $heading, $lead, $formAction --}}
@php
    $countries = [
        'Afganistan' => 'Afghanistan',
        'Albania' => 'Albania',
        'Algeria' => 'Algeria',
        'American Samoa' => 'American Samoa',
        'Andorra' => 'Andorra',
        'Angola' => 'Angola',
        'Anguilla' => 'Anguilla',
        'Antigua & Barbuda' => 'Antigua & Barbuda',
        'Argentina' => 'Argentina',
        'Armenia' => 'Armenia',
        'Aruba' => 'Aruba',
        'Australia' => 'Australia',
        'Austria' => 'Austria',
        'Azerbaijan' => 'Azerbaijan',
        'Bahamas' => 'Bahamas',
        'Bahrain' => 'Bahrain',
        'Bangladesh' => 'Bangladesh',
        'Barbados' => 'Barbados',
        'Belarus' => 'Belarus',
        'Belgium' => 'Belgium',
        'Belize' => 'Belize',
        'Benin' => 'Benin',
        'Bermuda' => 'Bermuda',
        'Bhutan' => 'Bhutan',
        'Bolivia' => 'Bolivia',
        'Bonaire' => 'Bonaire',
        'Bosnia & Herzegovina' => 'Bosnia & Herzegovina',
        'Botswana' => 'Botswana',
        'Brazil' => 'Brazil',
        'British Indian Ocean Ter' => 'British Indian Ocean Ter',
        'Brunei' => 'Brunei',
        'Bulgaria' => 'Bulgaria',
        'Burkina Faso' => 'Burkina Faso',
        'Burundi' => 'Burundi',
        'Cambodia' => 'Cambodia',
        'Cameroon' => 'Cameroon',
        'Canada' => 'Canada',
        'Canary Islands' => 'Canary Islands',
        'Cape Verde' => 'Cape Verde',
        'Cayman Islands' => 'Cayman Islands',
        'Central African Republic' => 'Central African Republic',
        'Chad' => 'Chad',
        'Channel Islands' => 'Channel Islands',
        'Chile' => 'Chile',
        'China' => 'China',
        'Christmas Island' => 'Christmas Island',
        'Cocos Island' => 'Cocos Island',
        'Colombia' => 'Colombia',
        'Comoros' => 'Comoros',
        'Congo' => 'Congo',
        'Cook Islands' => 'Cook Islands',
        'Costa Rica' => 'Costa Rica',
        'Cote DIvoire' => 'Cote D\'Ivoire',
        'Croatia' => 'Croatia',
        'Cuba' => 'Cuba',
        'Curaco' => 'Curacao',
        'Cyprus' => 'Cyprus',
        'Czech Republic' => 'Czech Republic',
        'Denmark' => 'Denmark',
        'Djibouti' => 'Djibouti',
        'Dominica' => 'Dominica',
        'Dominican Republic' => 'Dominican Republic',
        'East Timor' => 'East Timor',
        'Ecuador' => 'Ecuador',
        'Egypt' => 'Egypt',
        'El Salvador' => 'El Salvador',
        'Equatorial Guinea' => 'Equatorial Guinea',
        'Eritrea' => 'Eritrea',
        'Estonia' => 'Estonia',
        'Ethiopia' => 'Ethiopia',
        'Falkland Islands' => 'Falkland Islands',
        'Faroe Islands' => 'Faroe Islands',
        'Fiji' => 'Fiji',
        'Finland' => 'Finland',
        'France' => 'France',
        'French Guiana' => 'French Guiana',
        'French Polynesia' => 'French Polynesia',
        'French Southern Ter' => 'French Southern Ter',
        'Gabon' => 'Gabon',
        'Gambia' => 'Gambia',
        'Georgia' => 'Georgia',
        'Germany' => 'Germany',
        'Ghana' => 'Ghana',
        'Gibraltar' => 'Gibraltar',
        'Great Britain' => 'Great Britain',
        'Greece' => 'Greece',
        'Greenland' => 'Greenland',
        'Grenada' => 'Grenada',
        'Guadeloupe' => 'Guadeloupe',
        'Guam' => 'Guam',
        'Guatemala' => 'Guatemala',
        'Guinea' => 'Guinea',
        'Guyana' => 'Guyana',
        'Haiti' => 'Haiti',
        'Hawaii' => 'Hawaii',
        'Honduras' => 'Honduras',
        'Hong Kong' => 'Hong Kong',
        'Hungary' => 'Hungary',
        'Iceland' => 'Iceland',
        'India' => 'India',
        'Indonesia' => 'Indonesia',
        'Iran' => 'Iran',
        'Iraq' => 'Iraq',
        'Ireland' => 'Ireland',
        'Isle of Man' => 'Isle of Man',
        'Israel' => 'Israel',
        'Italy' => 'Italy',
        'Jamaica' => 'Jamaica',
        'Japan' => 'Japan',
        'Jordan' => 'Jordan',
        'Kazakhstan' => 'Kazakhstan',
        'Kenya' => 'Kenya',
        'Kiribati' => 'Kiribati',
        'Korea North' => 'Korea North',
        'Korea Sout' => 'Korea South',
        'Kuwait' => 'Kuwait',
        'Kyrgyzstan' => 'Kyrgyzstan',
        'Laos' => 'Laos',
        'Latvia' => 'Latvia',
        'Lebanon' => 'Lebanon',
        'Lesotho' => 'Lesotho',
        'Liberia' => 'Liberia',
        'Libya' => 'Libya',
        'Liechtenstein' => 'Liechtenstein',
        'Lithuania' => 'Lithuania',
        'Luxembourg' => 'Luxembourg',
        'Macau' => 'Macau',
        'Macedonia' => 'Macedonia',
        'Madagascar' => 'Madagascar',
        'Malaysia' => 'Malaysia',
        'Malawi' => 'Malawi',
        'Maldives' => 'Maldives',
        'Mali' => 'Mali',
        'Malta' => 'Malta',
        'Marshall Islands' => 'Marshall Islands',
        'Martinique' => 'Martinique',
        'Mauritania' => 'Mauritania',
        'Mauritius' => 'Mauritius',
        'Mayotte' => 'Mayotte',
        'Mexico' => 'Mexico',
        'Midway Islands' => 'Midway Islands',
        'Moldova' => 'Moldova',
        'Monaco' => 'Monaco',
        'Mongolia' => 'Mongolia',
        'Montserrat' => 'Montserrat',
        'Morocco' => 'Morocco',
        'Mozambique' => 'Mozambique',
        'Myanmar' => 'Myanmar',
        'Nambia' => 'Nambia',
        'Nauru' => 'Nauru',
        'Nepal' => 'Nepal',
        'Netherland Antilles' => 'Netherland Antilles',
        'Netherlands' => 'Netherlands (Holland, Europe)',
        'Nevis' => 'Nevis',
        'New Caledonia' => 'New Caledonia',
        'New Zealand' => 'New Zealand',
        'Nicaragua' => 'Nicaragua',
        'Niger' => 'Niger',
        'Nigeria' => 'Nigeria',
        'Niue' => 'Niue',
        'Norfolk Island' => 'Norfolk Island',
        'Norway' => 'Norway',
        'Oman' => 'Oman',
        'Pakistan' => 'Pakistan',
        'Palau Island' => 'Palau Island',
        'Palestine' => 'Palestine',
        'Panama' => 'Panama',
        'Papua New Guinea' => 'Papua New Guinea',
        'Paraguay' => 'Paraguay',
        'Peru' => 'Peru',
        'Phillipines' => 'Philippines',
        'Pitcairn Island' => 'Pitcairn Island',
        'Poland' => 'Poland',
        'Portugal' => 'Portugal',
        'Puerto Rico' => 'Puerto Rico',
        'Qatar' => 'Qatar',
        'Republic of Montenegro' => 'Republic of Montenegro',
        'Republic of Serbia' => 'Republic of Serbia',
        'Reunion' => 'Reunion',
        'Romania' => 'Romania',
        'Russia' => 'Russia',
        'Rwanda' => 'Rwanda',
        'St Barthelemy' => 'St Barthelemy',
        'St Eustatius' => 'St Eustatius',
        'St Helena' => 'St Helena',
        'St Kitts Nevis' => 'St Kitts-Nevis',
        'St Lucia' => 'St Lucia',
        'St Maarten' => 'St Maarten',
        'St Pierre Miquelon' => 'St Pierre & Miquelon',
        'St Vincent Grenadines' => 'St Vincent & Grenadines',
        'Saipan' => 'Saipan',
        'Samoa' => 'Samoa',
        'Samoa American' => 'Samoa American',
        'San Marino' => 'San Marino',
        'Sao Tome Principe' => 'Sao Tome & Principe',
        'Saudi Arabia' => 'Saudi Arabia',
        'Senegal' => 'Senegal',
        'Serbia' => 'Serbia',
        'Seychelles' => 'Seychelles',
        'Sierra Leone' => 'Sierra Leone',
        'Singapore' => 'Singapore',
        'Slovakia' => 'Slovakia',
        'Slovenia' => 'Slovenia',
        'Solomon Islands' => 'Solomon Islands',
        'Somalia' => 'Somalia',
        'South Africa' => 'South Africa',
        'Spain' => 'Spain',
        'Sri Lanka' => 'Sri Lanka',
        'Sudan' => 'Sudan',
        'Suriname' => 'Suriname',
        'Swaziland' => 'Swaziland',
        'Sweden' => 'Sweden',
        'Switzerland' => 'Switzerland',
        'Syria' => 'Syria',
        'Tahiti' => 'Tahiti',
        'Taiwan' => 'Taiwan',
        'Tajikistan' => 'Tajikistan',
        'Tanzania' => 'Tanzania',
        'Thailand' => 'Thailand',
        'Togo' => 'Togo',
        'Tokelau' => 'Tokelau',
        'Tonga' => 'Tonga',
        'Trinidad Tobago' => 'Trinidad & Tobago',
        'Tunisia' => 'Tunisia',
        'Turkey' => 'Turkey',
        'Turkmenistan' => 'Turkmenistan',
        'Turks Caicos Is' => 'Turks & Caicos Is',
        'Tuvalu' => 'Tuvalu',
        'Uganda' => 'Uganda',
        'Ukraine' => 'Ukraine',
        'United Arab Erimates' => 'United Arab Emirates',
        'United Kingdom' => 'United Kingdom',
        'United States of America' => 'United States of America',
        'Uraguay' => 'Uruguay',
        'Uzbekistan' => 'Uzbekistan',
        'Vanuatu' => 'Vanuatu',
        'Vatican City State' => 'Vatican City State',
        'Venezuela' => 'Venezuela',
        'Vietnam' => 'Vietnam',
        'Virgin Islands Brit' => 'Virgin Islands (Brit)',
        'Virgin Islands USA' => 'Virgin Islands (USA)',
        'Wake Island' => 'Wake Island',
        'Wallis Futana Is' => 'Wallis & Futana Is',
        'Yemen' => 'Yemen',
        'Zaire' => 'Zaire',
        'Zambia' => 'Zambia',
        'Zimbabwe' => 'Zimbabwe',
    ];
@endphp
@include('partials.page-head', ['heading' => $heading, 'lead' => $lead])
<div class="container dam-section dam-split">
    <div>
        @include('partials.form-feedback')
        <form class="dam-form" method="POST" action="{{ url($formAction) }}" enctype="multipart/form-data">
            @csrf
            <p class="dam-form-note">All fields are required.</p>
            <div class="dam-form-grid">
                <div>
                    <label for="join-name">Full name</label>
                    <input class="form-control" id="join-name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required>
                </div>
                <div>
                    <label for="join-mail">Institutional email</label>
                    <input class="form-control" id="join-mail" type="email" name="mail" value="{{ old('mail') }}" autocomplete="email" required>
                </div>
                <div>
                    <label for="join-mobile">Mobile</label>
                    <input class="form-control" id="join-mobile" type="number" name="mobile" value="{{ old('mobile') }}" aria-describedby="join-mobile-help" required>
                    <small id="join-mobile-help">Include your country code, digits only.</small>
                </div>
                <div>
                    <label for="join-country">Country</label>
                    <select class="form-select" id="join-country" name="country" required>
                        <option value="">Select your country</option>
                        @foreach ($countries as $countryValue => $countryName)
                            <option value="{{ $countryValue }}" {{ old('country') === $countryValue ? 'selected' : '' }}>{{ $countryName }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="is-wide">
                    <label for="join-specialization">Area of specialization or department</label>
                    <input class="form-control" id="join-specialization" type="text" name="specialization" value="{{ old('specialization') }}" required>
                </div>
                <div class="is-wide">
                    <label for="join-affiliation">Full affiliation</label>
                    <textarea class="form-control" id="join-affiliation" name="affiliation" rows="3" required>{{ old('affiliation') }}</textarea>
                </div>
                <div class="is-wide">
                    <label for="join-publication">List of publications</label>
                    <textarea class="form-control" id="join-publication" name="publication" rows="4" required>{{ old('publication') }}</textarea>
                </div>
                <div>
                    <label for="join-photo">Passport size photo</label>
                    <input class="form-control" id="join-photo" type="file" name="photo" accept=".jpg,.jpeg,.png" required>
                    <small>JPG or PNG.</small>
                </div>
                <div>
                    <label for="join-cv">CV or resume</label>
                    <input class="form-control" id="join-cv" type="file" name="cv" accept=".pdf,.docx" required>
                    <small>PDF or DOCX.</small>
                </div>
            </div>
            <button class="dam-button" type="submit"><i class="bi bi-send" aria-hidden="true"></i> Submit application</button>
        </form>
    </div>
    <aside>@include('partials.quicklinks1')</aside>
</div>
