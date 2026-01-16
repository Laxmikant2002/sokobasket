<!DOCTYPE html>

<html dir="ltr" lang="{{ str_replace('_', '-', app()->getLocale()) }}" >



<head>

    <!-- REQUIRED META TAGS -->

    <meta charset="UTF-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">



    <!-- Performance & SEO Meta Tags -->
    <meta name="theme-color" content="#ffffff">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">

    <!-- Preload Critical Fonts -->
    <link rel="preload" href="{{ asset('fonts/PublicSans-Regular.ttf') }}" as="font" type="font/ttf" crossorigin>
    <link rel="preload" href="{{ asset('fonts/Urbanist-Regular.ttf') }}" as="font" type="font/ttf" crossorigin>

    <!-- Preload Critical CSS -->
    <link rel="preload" href="{{ mix('css/app.css') }}" as="style">

    <!-- CUSTOM STYLE -->
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('themes/default/css/custom.css') }}">

    <!-- PAGE TITLE -->

    <title>{{ Settings::group('company')->get('company_name') }}</title>



    <!-- FAV ICON -->

    <link rel="icon" type="image" href="{{ $favicon }}">



    @if (!blank($analytics))

        @foreach ($analytics as $analytic)

            @if (!blank($analytic->analyticSections))

                @foreach ($analytic->analyticSections as $section)

                    @if ($section->section == \App\Enums\AnalyticSection::HEAD)

                        {!! $section->data !!}

                    @endif

                @endforeach

            @endif

        @endforeach

    @endif

</head>



<body>

    @if (!blank($analytics))

        @foreach ($analytics as $analytic)

            @if (!blank($analytic->analyticSections))

                @foreach ($analytic->analyticSections as $section)

                    @if ($section->section == \App\Enums\AnalyticSection::BODY)

                        {!! $section->data !!}

                    @endif

                @endforeach

            @endif

        @endforeach

    @endif



    <div id="app"></div>



    @if (!blank($analytics))

        @foreach ($analytics as $analytic)

            @if (!blank($analytic->analyticSections))

                @foreach ($analytic->analyticSections as $section)

                    @if ($section->section == \App\Enums\AnalyticSection::FOOTER)

                        {!! $section->data !!}

                    @endif

                @endforeach

            @endif

        @endforeach

    @endif



    <script>

        const APP_URL = "{{ env('MIX_HOST') }}";

        const APP_DEMO = "{{ env('MIX_DEMO') }}";

        const APP_KEY = "{{ env('MIX_API_KEY') }}";

    </script>



    <script src="{{ mix('js/app.js') }}"></script>

    <script src="{{ asset('themes/default/js/jquery-v3.7.1.min.js') }}"></script>

    <script src="{{ asset('themes/default/js/drawer.js') }}"></script>

    <script src="{{ asset('themes/default/js/modal.js') }}"></script>

    <script src="{{ asset('themes/default/js/jqueryScript.js') }}"></script>

    <script src="{{ asset('themes/default/js/tabs.js') }}"></script>

    <script src="{{ asset('themes/default/js/jqueryDropdown.js') }}"></script>

    <script src="{{ asset('themes/default/js/apexcharts/apexcharts.min.js') }}"></script>



</body>



</html>

