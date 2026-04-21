<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body>

    <?php
    include_once "config.php";
    session_start();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $check_user = $conn->prepare("SELECT * from users where  username = ?");
        $check_user->bind_param("s", $username);
        $check_user->execute();
        $result = $check_user->get_result();

        $userData = $result->fetch_assoc();

        if ($userData && password_verify($password, $userData['password'])) {
            // Kalau username dan password betul. Simpan maklumat dalam session
            session_regenerate_id();
            $_SESSION['username'] = $userData['username'];
            $_SESSION['isAdmin'] = $userData['isAdmin'];

            // Redirect ke next pages
            header("Location: dashboard.php");
            exit();
        } else {
            $msg = "<div class='alert alert-danger' role='alert'>Incorrect Username / Password</div>";
        }
    }

    ?>

    <div class="row justify-content-center">
        <div class="col-md-4">
            <h3 class="mb-4">Login</h3>
            <form method="post" action="login.php">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
        </div>
    </div>