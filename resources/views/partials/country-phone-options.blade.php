@php
    $selectedCode = isset($selected) && !empty($selected) ? ('+' . ltrim(trim($selected), '+')) : '+44';
    $matched = false;

    $popularCountries = [
        ['code' => '+44', 'name' => 'UK (+44)', 'country' => 'United Kingdom'],
        ['code' => '+1', 'name' => 'US (+1)', 'country' => 'United States'],
        ['code' => '+1', 'name' => 'CA (+1)', 'country' => 'Canada'],
        ['code' => '+61', 'name' => 'AU (+61)', 'country' => 'Australia'],
        ['code' => '+353', 'name' => 'IE (+353)', 'country' => 'Ireland'],
        ['code' => '+49', 'name' => 'DE (+49)', 'country' => 'Germany'],
        ['code' => '+33', 'name' => 'FR (+33)', 'country' => 'France'],
        ['code' => '+34', 'name' => 'ES (+34)', 'country' => 'Spain'],
        ['code' => '+39', 'name' => 'IT (+39)', 'country' => 'Italy'],
        ['code' => '+31', 'name' => 'NL (+31)', 'country' => 'Netherlands'],
        ['code' => '+32', 'name' => 'BE (+32)', 'country' => 'Belgium'],
        ['code' => '+41', 'name' => 'CH (+41)', 'country' => 'Switzerland'],
        ['code' => '+43', 'name' => 'AT (+43)', 'country' => 'Austria'],
        ['code' => '+46', 'name' => 'SE (+46)', 'country' => 'Sweden'],
        ['code' => '+47', 'name' => 'NO (+47)', 'country' => 'Norway'],
        ['code' => '+45', 'name' => 'DK (+45)', 'country' => 'Denmark'],
        ['code' => '+358', 'name' => 'FI (+358)', 'country' => 'Finland'],
        ['code' => '+48', 'name' => 'PL (+48)', 'country' => 'Poland'],
        ['code' => '+351', 'name' => 'PT (+351)', 'country' => 'Portugal'],
        ['code' => '+30', 'name' => 'GR (+30)', 'country' => 'Greece'],
        ['code' => '+971', 'name' => 'AE (+971)', 'country' => 'UAE'],
        ['code' => '+966', 'name' => 'SA (+966)', 'country' => 'Saudi Arabia'],
        ['code' => '+974', 'name' => 'QA (+974)', 'country' => 'Qatar'],
        ['code' => '+965', 'name' => 'KW (+965)', 'country' => 'Kuwait'],
        ['code' => '+973', 'name' => 'BH (+973)', 'country' => 'Bahrain'],
        ['code' => '+968', 'name' => 'OM (+968)', 'country' => 'Oman'],
        ['code' => '+91', 'name' => 'IN (+91)', 'country' => 'India'],
        ['code' => '+92', 'name' => 'PK (+92)', 'country' => 'Pakistan'],
        ['code' => '+880', 'name' => 'BD (+880)', 'country' => 'Bangladesh'],
        ['code' => '+234', 'name' => 'NG (+234)', 'country' => 'Nigeria'],
        ['code' => '+27', 'name' => 'ZA (+27)', 'country' => 'South Africa'],
        ['code' => '+254', 'name' => 'KE (+254)', 'country' => 'Kenya'],
        ['code' => '+233', 'name' => 'GH (+233)', 'country' => 'Ghana'],
        ['code' => '+20', 'name' => 'EG (+20)', 'country' => 'Egypt'],
        ['code' => '+86', 'name' => 'CN (+86)', 'country' => 'China'],
        ['code' => '+852', 'name' => 'HK (+852)', 'country' => 'Hong Kong'],
        ['code' => '+65', 'name' => 'SG (+65)', 'country' => 'Singapore'],
        ['code' => '+60', 'name' => 'MY (+60)', 'country' => 'Malaysia'],
        ['code' => '+63', 'name' => 'PH (+63)', 'country' => 'Philippines'],
        ['code' => '+62', 'name' => 'ID (+62)', 'country' => 'Indonesia'],
        ['code' => '+66', 'name' => 'TH (+66)', 'country' => 'Thailand'],
        ['code' => '+84', 'name' => 'VN (+84)', 'country' => 'Vietnam'],
        ['code' => '+81', 'name' => 'JP (+81)', 'country' => 'Japan'],
        ['code' => '+82', 'name' => 'KR (+82)', 'country' => 'South Korea'],
        ['code' => '+64', 'name' => 'NZ (+64)', 'country' => 'New Zealand'],
        ['code' => '+55', 'name' => 'BR (+55)', 'country' => 'Brazil'],
        ['code' => '+52', 'name' => 'MX (+52)', 'country' => 'Mexico'],
        ['code' => '+54', 'name' => 'AR (+54)', 'country' => 'Argentina'],
        ['code' => '+57', 'name' => 'CO (+57)', 'country' => 'Colombia'],
        ['code' => '+56', 'name' => 'CL (+56)', 'country' => 'Chile'],
        ['code' => '+90', 'name' => 'TR (+90)', 'country' => 'Turkey'],
        ['code' => '+972', 'name' => 'IL (+972)', 'country' => 'Israel'],
    ];

    $allOtherCountries = [
        ['code' => '+93', 'name' => 'AF (+93)', 'country' => 'Afghanistan'],
        ['code' => '+355', 'name' => 'AL (+355)', 'country' => 'Albania'],
        ['code' => '+213', 'name' => 'DZ (+213)', 'country' => 'Algeria'],
        ['code' => '+376', 'name' => 'AD (+376)', 'country' => 'Andorra'],
        ['code' => '+244', 'name' => 'AO (+244)', 'country' => 'Angola'],
        ['code' => '+374', 'name' => 'AM (+374)', 'country' => 'Armenia'],
        ['code' => '+994', 'name' => 'AZ (+994)', 'country' => 'Azerbaijan'],
        ['code' => '+1242', 'name' => 'BS (+1242)', 'country' => 'Bahamas'],
        ['code' => '+1246', 'name' => 'BB (+1246)', 'country' => 'Barbados'],
        ['code' => '+375', 'name' => 'BY (+375)', 'country' => 'Belarus'],
        ['code' => '+501', 'name' => 'BZ (+501)', 'country' => 'Belize'],
        ['code' => '+229', 'name' => 'BJ (+229)', 'country' => 'Benin'],
        ['code' => '+1441', 'name' => 'BM (+1441)', 'country' => 'Bermuda'],
        ['code' => '+975', 'name' => 'BT (+975)', 'country' => 'Bhutan'],
        ['code' => '+591', 'name' => 'BO (+591)', 'country' => 'Bolivia'],
        ['code' => '+387', 'name' => 'BA (+387)', 'country' => 'Bosnia and Herzegovina'],
        ['code' => '+267', 'name' => 'BW (+267)', 'country' => 'Botswana'],
        ['code' => '+673', 'name' => 'BN (+673)', 'country' => 'Brunei'],
        ['code' => '+359', 'name' => 'BG (+359)', 'country' => 'Bulgaria'],
        ['code' => '+855', 'name' => 'KH (+855)', 'country' => 'Cambodia'],
        ['code' => '+237', 'name' => 'CM (+237)', 'country' => 'Cameroon'],
        ['code' => '+506', 'name' => 'CR (+506)', 'country' => 'Costa Rica'],
        ['code' => '+385', 'name' => 'HR (+385)', 'country' => 'Croatia'],
        ['code' => '+357', 'name' => 'CY (+357)', 'country' => 'Cyprus'],
        ['code' => '+420', 'name' => 'CZ (+420)', 'country' => 'Czech Republic'],
        ['code' => '+1809', 'name' => 'DO (+1809)', 'country' => 'Dominican Republic'],
        ['code' => '+593', 'name' => 'EC (+593)', 'country' => 'Ecuador'],
        ['code' => '+372', 'name' => 'EE (+372)', 'country' => 'Estonia'],
        ['code' => '+251', 'name' => 'ET (+251)', 'country' => 'Ethiopia'],
        ['code' => '+679', 'name' => 'FJ (+679)', 'country' => 'Fiji'],
        ['code' => '+995', 'name' => 'GE (+995)', 'country' => 'Georgia'],
        ['code' => '+502', 'name' => 'GT (+502)', 'country' => 'Guatemala'],
        ['code' => '+36', 'name' => 'HU (+36)', 'country' => 'Hungary'],
        ['code' => '+354', 'name' => 'IS (+354)', 'country' => 'Iceland'],
        ['code' => '+964', 'name' => 'IQ (+964)', 'country' => 'Iraq'],
        ['code' => '+1876', 'name' => 'JM (+1876)', 'country' => 'Jamaica'],
        ['code' => '+962', 'name' => 'JO (+962)', 'country' => 'Jordan'],
        ['code' => '+7', 'name' => 'KZ (+7)', 'country' => 'Kazakhstan'],
        ['code' => '+371', 'name' => 'LV (+371)', 'country' => 'Latvia'],
        ['code' => '+961', 'name' => 'LB (+961)', 'country' => 'Lebanon'],
        ['code' => '+370', 'name' => 'LT (+370)', 'country' => 'Lithuania'],
        ['code' => '+352', 'name' => 'LU (+352)', 'country' => 'Luxembourg'],
        ['code' => '+356', 'name' => 'MT (+356)', 'country' => 'Malta'],
        ['code' => '+230', 'name' => 'MU (+230)', 'country' => 'Mauritius'],
        ['code' => '+377', 'name' => 'MC (+377)', 'country' => 'Monaco'],
        ['code' => '+212', 'name' => 'MA (+212)', 'country' => 'Morocco'],
        ['code' => '+977', 'name' => 'NP (+977)', 'country' => 'Nepal'],
        ['code' => '+507', 'name' => 'PA (+507)', 'country' => 'Panama'],
        ['code' => '+51', 'name' => 'PE (+51)', 'country' => 'Peru'],
        ['code' => '+40', 'name' => 'RO (+40)', 'country' => 'Romania'],
        ['code' => '+381', 'name' => 'RS (+381)', 'country' => 'Serbia'],
        ['code' => '+421', 'name' => 'SK (+421)', 'country' => 'Slovakia'],
        ['code' => '+386', 'name' => 'SI (+386)', 'country' => 'Slovenia'],
        ['code' => '+94', 'name' => 'LK (+94)', 'country' => 'Sri Lanka'],
        ['code' => '+886', 'name' => 'TW (+886)', 'country' => 'Taiwan'],
        ['code' => '+255', 'name' => 'TZ (+255)', 'country' => 'Tanzania'],
        ['code' => '+1868', 'name' => 'TT (+1868)', 'country' => 'Trinidad & Tobago'],
        ['code' => '+216', 'name' => 'TN (+216)', 'country' => 'Tunisia'],
        ['code' => '+256', 'name' => 'UG (+256)', 'country' => 'Uganda'],
        ['code' => '+380', 'name' => 'UA (+380)', 'country' => 'Ukraine'],
        ['code' => '+598', 'name' => 'UY (+598)', 'country' => 'Uruguay'],
        ['code' => '+998', 'name' => 'UZ (+998)', 'country' => 'Uzbekistan'],
        ['code' => '+260', 'name' => 'ZM (+260)', 'country' => 'Zambia'],
        ['code' => '+263', 'name' => 'ZW (+263)', 'country' => 'Zimbabwe'],
    ];
@endphp

<optgroup label="Popular">
@foreach($popularCountries as $c)
    @php
        $isSel = false;
        if (!$matched && $selectedCode === $c['code']) {
            $isSel = true;
            $matched = true;
        }
    @endphp
    <option value="{{ $c['code'] }}" {{ $isSel ? 'selected' : '' }}>{{ $c['name'] }}</option>
@endforeach
</optgroup>

<optgroup label="All Countries">
@foreach($allOtherCountries as $c)
    @php
        $isSel = false;
        if (!$matched && $selectedCode === $c['code']) {
            $isSel = true;
            $matched = true;
        }
    @endphp
    <option value="{{ $c['code'] }}" {{ $isSel ? 'selected' : '' }}>{{ $c['name'] }}</option>
@endforeach
</optgroup>
