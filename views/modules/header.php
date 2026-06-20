<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMART WASH - Sistema de Lavandería</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-custom mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="dashboard.php">SMART WASH</a>
        <div class="navbar-text fw-semibold">
            Usuario: <span class="text-dark me-2"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
            Rol: <span class="badge bg-info text-dark"><?php echo $_SESSION['user_role']; ?></span>
            <a href="logout.php" class="btn btn-sm btn-outline-danger ms-3">Salir</a>
        </div>
    </div>
</nav>
<div class="container">