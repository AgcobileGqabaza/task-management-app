<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-pVnWlIy+cX+z2tpo4YW6VwXoI1g4xN1YV3tPOUlF1D3RzZDz0I3tb7wA+x6fqa9X0UoI7dX5KkLZx6OJ6NqS3g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-xgB7Ej4d2deCeFTaIxjT5tgBwQqo4cOQYwwjQE8H0M3gQZ4P6Zc9lS3/UYqYKGfQ" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="app-bg text-dark" data-page="<?= htmlspecialchars($page ?? '') ?>">
