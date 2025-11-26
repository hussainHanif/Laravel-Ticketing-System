<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Support Ticket - Ticketing System</title>
    <meta name="description" content="Submit a support ticket for your project or donation. We're here to help!">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div id="ticket-form">
        <ticket-form></ticket-form>
    </div>
</body>
</html>

