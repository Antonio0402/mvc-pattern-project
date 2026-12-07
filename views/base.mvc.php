<!DOCTYPE html>
<html lang="en">

<head>
    <title>{% yield title %}</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
    {% yield head %}
</head>
<body>
    {% yield content %}
</body>
</html>
