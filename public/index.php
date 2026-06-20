<?php
session_start();
require_once '../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT u.*, r.nombre as rol_nombre 
              FROM usuarios u 
              JOIN roles r ON u.role_id = r.id 
              WHERE u.email = :email LIMIT 0,1";
              
    $stmt = $db->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    $authenticated = false;
    if ($user) {
        if (password_verify($password, $user['password'])) {
            $authenticated = true;
        } elseif ($password === $user['password']) {
            $authenticated = true;
            $newPasswordHash = password_hash($password, PASSWORD_DEFAULT);
            $updateStmt = $db->prepare("UPDATE usuarios SET password = :password WHERE id = :id");
            $updateStmt->bindParam(':password', $newPasswordHash);
            $updateStmt->bindParam(':id', $user['id']);
            $updateStmt->execute();
        }
    }

    if ($authenticated) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['nombre'];
        $_SESSION['user_role'] = $user['rol_nombre'];
        
        header("Location: ../views/dashboard.php");
        exit();
    } else {
        $error = "El correo o la contraseña son incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMART WASH - Iniciar Sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="d-flex align-items-center justify-content-center vh-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="text-center mb-4">
                <h1 class="fw-bold text-primary">SMART WASH</h1>
                <p class="text-muted">Sistema de Gestión de Lavandería</p>
            </div>
            
            <div class="card border-0 shadow-sm" style="border-radius: 16px; background: white;">
                <div class="card-body p-4">
                    <h4 class="text-center fw-bold mb-4" style="color: #0a4b96;">Ingreso al Sistema</h4>
                    
                    <?php if(!empty($error)): ?>
                        <div class="alert alert-danger small py-2" role="alert">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form action="index.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Correo Electrónico</label>
                            <input type="email" name="email" class="form-control py-2" placeholder="ejemplo@smartwash.com" required value="admin@smartwash.com">
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-secondary">Contraseña</label>
                            <input type="password" name="password" class="form-control py-2" placeholder="123456789" required value="ely.1960">
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary fw-bold py-2" style="background-color: #0d6efd; border: none; border-radius: 8px;">
                                Entrar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>