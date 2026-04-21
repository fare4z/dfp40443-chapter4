<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body>

    <?php
    include_once "config.php";
    session_start();

    if (!isset($_SESSION['username'])) {
        header("Location: login.php");
        exit();
    } else {

    ?>
        <div class="row justify-content-center">
            <div class="col-md-10">
                <h3>Welcome </h3>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $id = 1;
                            $result = $conn->query("SELECT * from users");
                            $row = $result->fetch_all(MYSQLI_ASSOC);
                            foreach ($row as $data) {
                                $username = $data['username'];
                                $email = $data['email'];
                                $role = $data['isAdmin'];

                                if ($role) {
                                    $peranan = "Admin";
                                } else {
                                    $peranan = "User";
                                }
                            ?>
                                <tr>
                                    <td><?php echo $id; ?></td>
                                    <td><?php echo $username; ?></td>
                                    <td><?php echo $email; ?></td>
                                    <td><?php echo $peranan; ?></td>
                                </tr>
                            <?php
                                $id++;
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <?php } ?>