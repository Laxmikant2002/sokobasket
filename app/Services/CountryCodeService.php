<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Log;

class CountryCodeService
{
    /**
     * Static country data to avoid PragmaRX Countries package compatibility issues with PHP 8.1+
     */
    private static $countries = [
        'AFG' => ['name' => 'Afghanistan', 'calling_code' => '+93', 'flag' => '🇦🇫'],
        'ALB' => ['name' => 'Albania', 'calling_code' => '+355', 'flag' => '🇦🇱'],
        'DZA' => ['name' => 'Algeria', 'calling_code' => '+213', 'flag' => '🇩🇿'],
        'AND' => ['name' => 'Andorra', 'calling_code' => '+376', 'flag' => '🇦🇩'],
        'AGO' => ['name' => 'Angola', 'calling_code' => '+244', 'flag' => '🇦🇴'],
        'ARG' => ['name' => 'Argentina', 'calling_code' => '+54', 'flag' => '🇦🇷'],
        'ARM' => ['name' => 'Armenia', 'calling_code' => '+374', 'flag' => '🇦🇲'],
        'AUS' => ['name' => 'Australia', 'calling_code' => '+61', 'flag' => '🇦🇺'],
        'AUT' => ['name' => 'Austria', 'calling_code' => '+43', 'flag' => '🇦🇹'],
        'AZE' => ['name' => 'Azerbaijan', 'calling_code' => '+994', 'flag' => '🇦🇿'],
        'BHR' => ['name' => 'Bahrain', 'calling_code' => '+973', 'flag' => '🇧🇭'],
        'BGD' => ['name' => 'Bangladesh', 'calling_code' => '+880', 'flag' => '🇧🇩'],
        'BLR' => ['name' => 'Belarus', 'calling_code' => '+375', 'flag' => '🇧🇾'],
        'BEL' => ['name' => 'Belgium', 'calling_code' => '+32', 'flag' => '🇧🇪'],
        'BLZ' => ['name' => 'Belize', 'calling_code' => '+501', 'flag' => '🇧🇿'],
        'BEN' => ['name' => 'Benin', 'calling_code' => '+229', 'flag' => '🇧🇯'],
        'BTN' => ['name' => 'Bhutan', 'calling_code' => '+975', 'flag' => '🇧🇹'],
        'BOL' => ['name' => 'Bolivia', 'calling_code' => '+591', 'flag' => '🇧🇴'],
        'BIH' => ['name' => 'Bosnia and Herzegovina', 'calling_code' => '+387', 'flag' => '🇧🇦'],
        'BWA' => ['name' => 'Botswana', 'calling_code' => '+267', 'flag' => '🇧🇼'],
        'BRA' => ['name' => 'Brazil', 'calling_code' => '+55', 'flag' => '🇧🇷'],
        'BRN' => ['name' => 'Brunei', 'calling_code' => '+673', 'flag' => '🇧🇳'],
        'BGR' => ['name' => 'Bulgaria', 'calling_code' => '+359', 'flag' => '🇧🇬'],
        'BFA' => ['name' => 'Burkina Faso', 'calling_code' => '+226', 'flag' => '🇧🇫'],
        'BDI' => ['name' => 'Burundi', 'calling_code' => '+257', 'flag' => '🇧🇮'],
        'KHM' => ['name' => 'Cambodia', 'calling_code' => '+855', 'flag' => '🇰🇭'],
        'CMR' => ['name' => 'Cameroon', 'calling_code' => '+237', 'flag' => '🇨🇲'],
        'CAN' => ['name' => 'Canada', 'calling_code' => '+1', 'flag' => '🇨🇦'],
        'CPV' => ['name' => 'Cape Verde', 'calling_code' => '+238', 'flag' => '🇨🇻'],
        'CAF' => ['name' => 'Central African Republic', 'calling_code' => '+236', 'flag' => '🇨🇫'],
        'TCD' => ['name' => 'Chad', 'calling_code' => '+235', 'flag' => '🇹🇩'],
        'CHL' => ['name' => 'Chile', 'calling_code' => '+56', 'flag' => '🇨🇱'],
        'CHN' => ['name' => 'China', 'calling_code' => '+86', 'flag' => '🇨🇳'],
        'COL' => ['name' => 'Colombia', 'calling_code' => '+57', 'flag' => '🇨🇴'],
        'COM' => ['name' => 'Comoros', 'calling_code' => '+269', 'flag' => '🇰🇲'],
        'COG' => ['name' => 'Congo', 'calling_code' => '+242', 'flag' => '🇨🇬'],
        'COD' => ['name' => 'Congo (DRC)', 'calling_code' => '+243', 'flag' => '🇨🇩'],
        'CRI' => ['name' => 'Costa Rica', 'calling_code' => '+506', 'flag' => '🇨🇷'],
        'HRV' => ['name' => 'Croatia', 'calling_code' => '+385', 'flag' => '🇭🇷'],
        'CUB' => ['name' => 'Cuba', 'calling_code' => '+53', 'flag' => '🇨🇺'],
        'CYP' => ['name' => 'Cyprus', 'calling_code' => '+357', 'flag' => '🇨🇾'],
        'CZE' => ['name' => 'Czech Republic', 'calling_code' => '+420', 'flag' => '🇨🇿'],
        'DNK' => ['name' => 'Denmark', 'calling_code' => '+45', 'flag' => '🇩🇰'],
        'DJI' => ['name' => 'Djibouti', 'calling_code' => '+253', 'flag' => '🇩🇯'],
        'DOM' => ['name' => 'Dominican Republic', 'calling_code' => '+1', 'flag' => '🇩🇴'],
        'ECU' => ['name' => 'Ecuador', 'calling_code' => '+593', 'flag' => '🇪🇨'],
        'EGY' => ['name' => 'Egypt', 'calling_code' => '+20', 'flag' => '🇪🇬'],
        'SLV' => ['name' => 'El Salvador', 'calling_code' => '+503', 'flag' => '🇸🇻'],
        'GNQ' => ['name' => 'Equatorial Guinea', 'calling_code' => '+240', 'flag' => '🇬🇶'],
        'ERI' => ['name' => 'Eritrea', 'calling_code' => '+291', 'flag' => '🇪🇷'],
        'EST' => ['name' => 'Estonia', 'calling_code' => '+372', 'flag' => '🇪🇪'],
        'ETH' => ['name' => 'Ethiopia', 'calling_code' => '+251', 'flag' => '🇪🇹'],
        'FJI' => ['name' => 'Fiji', 'calling_code' => '+679', 'flag' => '🇫🇯'],
        'FIN' => ['name' => 'Finland', 'calling_code' => '+358', 'flag' => '🇫🇮'],
        'FRA' => ['name' => 'France', 'calling_code' => '+33', 'flag' => '🇫🇷'],
        'GAB' => ['name' => 'Gabon', 'calling_code' => '+241', 'flag' => '🇬🇦'],
        'GMB' => ['name' => 'Gambia', 'calling_code' => '+220', 'flag' => '🇬🇲'],
        'GEO' => ['name' => 'Georgia', 'calling_code' => '+995', 'flag' => '🇬🇪'],
        'DEU' => ['name' => 'Germany', 'calling_code' => '+49', 'flag' => '🇩🇪'],
        'GHA' => ['name' => 'Ghana', 'calling_code' => '+233', 'flag' => '🇬🇭'],
        'GRC' => ['name' => 'Greece', 'calling_code' => '+30', 'flag' => '🇬🇷'],
        'GTM' => ['name' => 'Guatemala', 'calling_code' => '+502', 'flag' => '🇬🇹'],
        'GIN' => ['name' => 'Guinea', 'calling_code' => '+224', 'flag' => '🇬🇳'],
        'GNB' => ['name' => 'Guinea-Bissau', 'calling_code' => '+245', 'flag' => '🇬🇼'],
        'GUY' => ['name' => 'Guyana', 'calling_code' => '+592', 'flag' => '🇬🇾'],
        'HTI' => ['name' => 'Haiti', 'calling_code' => '+509', 'flag' => '🇭🇹'],
        'HND' => ['name' => 'Honduras', 'calling_code' => '+504', 'flag' => '🇭🇳'],
        'HKG' => ['name' => 'Hong Kong', 'calling_code' => '+852', 'flag' => '🇭🇰'],
        'HUN' => ['name' => 'Hungary', 'calling_code' => '+36', 'flag' => '🇭🇺'],
        'ISL' => ['name' => 'Iceland', 'calling_code' => '+354', 'flag' => '🇮🇸'],
        'IND' => ['name' => 'India', 'calling_code' => '+91', 'flag' => '🇮🇳'],
        'IDN' => ['name' => 'Indonesia', 'calling_code' => '+62', 'flag' => '🇮🇩'],
        'IRN' => ['name' => 'Iran', 'calling_code' => '+98', 'flag' => '🇮🇷'],
        'IRQ' => ['name' => 'Iraq', 'calling_code' => '+964', 'flag' => '🇮🇶'],
        'IRL' => ['name' => 'Ireland', 'calling_code' => '+353', 'flag' => '🇮🇪'],
        'ISR' => ['name' => 'Israel', 'calling_code' => '+972', 'flag' => '🇮🇱'],
        'ITA' => ['name' => 'Italy', 'calling_code' => '+39', 'flag' => '🇮🇹'],
        'CIV' => ['name' => 'Ivory Coast', 'calling_code' => '+225', 'flag' => '🇨🇮'],
        'JAM' => ['name' => 'Jamaica', 'calling_code' => '+1', 'flag' => '🇯🇲'],
        'JPN' => ['name' => 'Japan', 'calling_code' => '+81', 'flag' => '🇯🇵'],
        'JOR' => ['name' => 'Jordan', 'calling_code' => '+962', 'flag' => '🇯🇴'],
        'KAZ' => ['name' => 'Kazakhstan', 'calling_code' => '+7', 'flag' => '🇰🇿'],
        'KEN' => ['name' => 'Kenya', 'calling_code' => '+254', 'flag' => '🇰🇪'],
        'KWT' => ['name' => 'Kuwait', 'calling_code' => '+965', 'flag' => '🇰🇼'],
        'KGZ' => ['name' => 'Kyrgyzstan', 'calling_code' => '+996', 'flag' => '🇰🇬'],
        'LAO' => ['name' => 'Laos', 'calling_code' => '+856', 'flag' => '🇱🇦'],
        'LVA' => ['name' => 'Latvia', 'calling_code' => '+371', 'flag' => '🇱🇻'],
        'LBN' => ['name' => 'Lebanon', 'calling_code' => '+961', 'flag' => '🇱🇧'],
        'LSO' => ['name' => 'Lesotho', 'calling_code' => '+266', 'flag' => '🇱🇸'],
        'LBR' => ['name' => 'Liberia', 'calling_code' => '+231', 'flag' => '🇱🇷'],
        'LBY' => ['name' => 'Libya', 'calling_code' => '+218', 'flag' => '🇱🇾'],
        'LIE' => ['name' => 'Liechtenstein', 'calling_code' => '+423', 'flag' => '🇱🇮'],
        'LTU' => ['name' => 'Lithuania', 'calling_code' => '+370', 'flag' => '🇱🇹'],
        'LUX' => ['name' => 'Luxembourg', 'calling_code' => '+352', 'flag' => '🇱🇺'],
        'MAC' => ['name' => 'Macau', 'calling_code' => '+853', 'flag' => '🇲🇴'],
        'MKD' => ['name' => 'North Macedonia', 'calling_code' => '+389', 'flag' => '🇲🇰'],
        'MDG' => ['name' => 'Madagascar', 'calling_code' => '+261', 'flag' => '🇲🇬'],
        'MWI' => ['name' => 'Malawi', 'calling_code' => '+265', 'flag' => '🇲🇼'],
        'MYS' => ['name' => 'Malaysia', 'calling_code' => '+60', 'flag' => '🇲🇾'],
        'MDV' => ['name' => 'Maldives', 'calling_code' => '+960', 'flag' => '🇲🇻'],
        'MLI' => ['name' => 'Mali', 'calling_code' => '+223', 'flag' => '🇲🇱'],
        'MLT' => ['name' => 'Malta', 'calling_code' => '+356', 'flag' => '🇲🇹'],
        'MRT' => ['name' => 'Mauritania', 'calling_code' => '+222', 'flag' => '🇲🇷'],
        'MUS' => ['name' => 'Mauritius', 'calling_code' => '+230', 'flag' => '🇲🇺'],
        'MEX' => ['name' => 'Mexico', 'calling_code' => '+52', 'flag' => '🇲🇽'],
        'MDA' => ['name' => 'Moldova', 'calling_code' => '+373', 'flag' => '🇲🇩'],
        'MCO' => ['name' => 'Monaco', 'calling_code' => '+377', 'flag' => '🇲🇨'],
        'MNG' => ['name' => 'Mongolia', 'calling_code' => '+976', 'flag' => '🇲🇳'],
        'MNE' => ['name' => 'Montenegro', 'calling_code' => '+382', 'flag' => '🇲🇪'],
        'MAR' => ['name' => 'Morocco', 'calling_code' => '+212', 'flag' => '🇲🇦'],
        'MOZ' => ['name' => 'Mozambique', 'calling_code' => '+258', 'flag' => '🇲🇿'],
        'MMR' => ['name' => 'Myanmar', 'calling_code' => '+95', 'flag' => '🇲🇲'],
        'NAM' => ['name' => 'Namibia', 'calling_code' => '+264', 'flag' => '🇳🇦'],
        'NPL' => ['name' => 'Nepal', 'calling_code' => '+977', 'flag' => '🇳🇵'],
        'NLD' => ['name' => 'Netherlands', 'calling_code' => '+31', 'flag' => '🇳🇱'],
        'NZL' => ['name' => 'New Zealand', 'calling_code' => '+64', 'flag' => '🇳🇿'],
        'NIC' => ['name' => 'Nicaragua', 'calling_code' => '+505', 'flag' => '🇳🇮'],
        'NER' => ['name' => 'Niger', 'calling_code' => '+227', 'flag' => '🇳🇪'],
        'NGA' => ['name' => 'Nigeria', 'calling_code' => '+234', 'flag' => '🇳🇬'],
        'PRK' => ['name' => 'North Korea', 'calling_code' => '+850', 'flag' => '🇰🇵'],
        'NOR' => ['name' => 'Norway', 'calling_code' => '+47', 'flag' => '🇳🇴'],
        'OMN' => ['name' => 'Oman', 'calling_code' => '+968', 'flag' => '🇴🇲'],
        'PAK' => ['name' => 'Pakistan', 'calling_code' => '+92', 'flag' => '🇵🇰'],
        'PSE' => ['name' => 'Palestine', 'calling_code' => '+970', 'flag' => '🇵🇸'],
        'PAN' => ['name' => 'Panama', 'calling_code' => '+507', 'flag' => '🇵🇦'],
        'PNG' => ['name' => 'Papua New Guinea', 'calling_code' => '+675', 'flag' => '🇵🇬'],
        'PRY' => ['name' => 'Paraguay', 'calling_code' => '+595', 'flag' => '🇵🇾'],
        'PER' => ['name' => 'Peru', 'calling_code' => '+51', 'flag' => '🇵🇪'],
        'PHL' => ['name' => 'Philippines', 'calling_code' => '+63', 'flag' => '🇵🇭'],
        'POL' => ['name' => 'Poland', 'calling_code' => '+48', 'flag' => '🇵🇱'],
        'PRT' => ['name' => 'Portugal', 'calling_code' => '+351', 'flag' => '🇵🇹'],
        'PRI' => ['name' => 'Puerto Rico', 'calling_code' => '+1', 'flag' => '🇵🇷'],
        'QAT' => ['name' => 'Qatar', 'calling_code' => '+974', 'flag' => '🇶🇦'],
        'ROU' => ['name' => 'Romania', 'calling_code' => '+40', 'flag' => '🇷🇴'],
        'RUS' => ['name' => 'Russia', 'calling_code' => '+7', 'flag' => '🇷🇺'],
        'RWA' => ['name' => 'Rwanda', 'calling_code' => '+250', 'flag' => '🇷🇼'],
        'SAU' => ['name' => 'Saudi Arabia', 'calling_code' => '+966', 'flag' => '🇸🇦'],
        'SEN' => ['name' => 'Senegal', 'calling_code' => '+221', 'flag' => '🇸🇳'],
        'SRB' => ['name' => 'Serbia', 'calling_code' => '+381', 'flag' => '🇷🇸'],
        'SGP' => ['name' => 'Singapore', 'calling_code' => '+65', 'flag' => '🇸🇬'],
        'SVK' => ['name' => 'Slovakia', 'calling_code' => '+421', 'flag' => '🇸🇰'],
        'SVN' => ['name' => 'Slovenia', 'calling_code' => '+386', 'flag' => '🇸🇮'],
        'SOM' => ['name' => 'Somalia', 'calling_code' => '+252', 'flag' => '🇸🇴'],
        'ZAF' => ['name' => 'South Africa', 'calling_code' => '+27', 'flag' => '🇿🇦'],
        'KOR' => ['name' => 'South Korea', 'calling_code' => '+82', 'flag' => '🇰🇷'],
        'SSD' => ['name' => 'South Sudan', 'calling_code' => '+211', 'flag' => '🇸🇸'],
        'ESP' => ['name' => 'Spain', 'calling_code' => '+34', 'flag' => '🇪🇸'],
        'LKA' => ['name' => 'Sri Lanka', 'calling_code' => '+94', 'flag' => '🇱🇰'],
        'SDN' => ['name' => 'Sudan', 'calling_code' => '+249', 'flag' => '🇸🇩'],
        'SUR' => ['name' => 'Suriname', 'calling_code' => '+597', 'flag' => '🇸🇷'],
        'SWZ' => ['name' => 'Eswatini', 'calling_code' => '+268', 'flag' => '🇸🇿'],
        'SWE' => ['name' => 'Sweden', 'calling_code' => '+46', 'flag' => '🇸🇪'],
        'CHE' => ['name' => 'Switzerland', 'calling_code' => '+41', 'flag' => '🇨🇭'],
        'SYR' => ['name' => 'Syria', 'calling_code' => '+963', 'flag' => '🇸🇾'],
        'TWN' => ['name' => 'Taiwan', 'calling_code' => '+886', 'flag' => '🇹🇼'],
        'TJK' => ['name' => 'Tajikistan', 'calling_code' => '+992', 'flag' => '🇹🇯'],
        'TZA' => ['name' => 'Tanzania', 'calling_code' => '+255', 'flag' => '🇹🇿'],
        'THA' => ['name' => 'Thailand', 'calling_code' => '+66', 'flag' => '🇹🇭'],
        'TGO' => ['name' => 'Togo', 'calling_code' => '+228', 'flag' => '🇹🇬'],
        'TTO' => ['name' => 'Trinidad and Tobago', 'calling_code' => '+1', 'flag' => '🇹🇹'],
        'TUN' => ['name' => 'Tunisia', 'calling_code' => '+216', 'flag' => '🇹🇳'],
        'TUR' => ['name' => 'Turkey', 'calling_code' => '+90', 'flag' => '🇹🇷'],
        'TKM' => ['name' => 'Turkmenistan', 'calling_code' => '+993', 'flag' => '🇹🇲'],
        'UGA' => ['name' => 'Uganda', 'calling_code' => '+256', 'flag' => '🇺🇬'],
        'UKR' => ['name' => 'Ukraine', 'calling_code' => '+380', 'flag' => '🇺🇦'],
        'ARE' => ['name' => 'United Arab Emirates', 'calling_code' => '+971', 'flag' => '🇦🇪'],
        'GBR' => ['name' => 'United Kingdom', 'calling_code' => '+44', 'flag' => '🇬🇧'],
        'USA' => ['name' => 'United States', 'calling_code' => '+1', 'flag' => '🇺🇸'],
        'URY' => ['name' => 'Uruguay', 'calling_code' => '+598', 'flag' => '🇺🇾'],
        'UZB' => ['name' => 'Uzbekistan', 'calling_code' => '+998', 'flag' => '🇺🇿'],
        'VEN' => ['name' => 'Venezuela', 'calling_code' => '+58', 'flag' => '🇻🇪'],
        'VNM' => ['name' => 'Vietnam', 'calling_code' => '+84', 'flag' => '🇻🇳'],
        'YEM' => ['name' => 'Yemen', 'calling_code' => '+967', 'flag' => '🇾🇪'],
        'ZMB' => ['name' => 'Zambia', 'calling_code' => '+260', 'flag' => '🇿🇲'],
        'ZWE' => ['name' => 'Zimbabwe', 'calling_code' => '+263', 'flag' => '🇿🇼'],
    ];

    /**
     * @throws Exception
     */
    public function list()
    {
        try {
            $countryArray = [];
            foreach (self::$countries as $code => $country) {
                $countryArray[] = (object)[
                    'country_code' => $code,
                    'country_name' => $country['name'] . ' (' . $code . ')',
                    'calling_code' => $country['calling_code'],
                    'flag_emoji'   => $country['flag'],
                ];
            }
            return ['data' => $countryArray];
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function show($country)
    {
        try {
            if (isset(self::$countries[$country])) {
                $data = self::$countries[$country];
                // Create proper object structure matching what CountryCodeResource expects
                $result = new \stdClass();
                $result->cca3 = $country;
                $result->name = (object)['common' => $data['name']];
                $result->calling_codes = [$data['calling_code']];
                $result->flag = (object)[
                    'emoji' => $data['flag'],
                    'svg' => '',
                    'svg_path' => ''
                ];
                $result->capital_rinvex = '';
                $result->demonym = '';
                return $result;
            }
            return null;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    public function callingCode($callingCode)
    {
        try {
            foreach (self::$countries as $code => $country) {
                if ($country['calling_code'] === $callingCode) {
                    return ['data' => (object)[
                        'country_code' => $code,
                        'calling_code' => $country['calling_code'],
                        'flag_emoji'   => $country['flag'],
                    ]];
                }
            }
            return ['data' => null];
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }
}
