<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('l5-swagger.documentations.default.api.title', 'SIRBKIS API Documentation') }}</title>
</head>
<body>
    <script
        id="api-reference"
        data-url="{{ url(config('l5-swagger.defaults.routes.docs', 'docs')) }}">
    </script>

    <script src="https://cdn.jsdelivr.net/npm/@scalar/api-reference"></script>
</body>
</html>
