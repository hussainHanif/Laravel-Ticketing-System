<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Ticketing System')</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #09090b;
            background-color: #ffffff;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border: 1px solid #e4e4e7;
            border-radius: 0.5rem;
        }
        .email-body {
            padding: 1.5rem;
        }
        @media only screen and (max-width: 600px) {
            .email-body {
                padding: 1rem;
            }
            .email-container {
                border-radius: 0;
                border-left: none;
                border-right: none;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div style="padding: 1rem 0.5rem;">
        <div class="email-container">
            @include('emails.partials.header', [
                'title' => $title ?? 'Ticketing System',
                'subtitle' => $subtitle ?? ''
            ])
            
            <div class="email-body">
                @yield('content')
            </div>
            
            @include('emails.partials.footer')
        </div>
    </div>
</body>
</html>

