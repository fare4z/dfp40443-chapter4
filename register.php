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

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        // encrypt password
        $pass = password_hash($password, PASSWORD_DEFAULT);

        // echo "Plain Password : $password <br>";
        // echo "Ecnrypted password : $pass"; 

        //Server-side validation

        if (!empty($username) && !empty($email) && !empty($password)) {

            // check data dah wujud atau belum
            $check_user = $conn->prepare("SELECT * from users where  username = ?");
            $check_user->bind_param("s",$username);
            $check_user->execute();
            $result = $check_user->get_result();
            
            $userData = $result->fetch_assoc();
            $check_user->close();

            if ($userData) {
                  $msg = "<div class='alert alert-danger' role='alert'>Username dah wujud</div>";
            } else {

            // insert data using prepared statement
            $stmt = $conn->prepare("INSERT INTO users (username , email , password) values (?,?,?)");

            $stmt->bind_param("sss", $username, $email, $pass);

            if ($stmt->execute()) {
                $msg = "<div class='alert alert-primary' role='alert'>Berjaya</div>";
            } else {
                $msg = "<div class='alert alert-danger' role='alert'>Tidak Berjaya</div>";
            }
            $stmt->close();
            }

        }
    }

    ?>

    <div class="row-md-6">
        <form method="POST" action="register.php" class="form-control">
            <?php
            if (isset($msg)) {
                echo $msg;
            }
            ?>

            <div class="col-md-5">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="text" name="email" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">Register</button>
            </div>


        </form>
    </div>

</body>

</html>