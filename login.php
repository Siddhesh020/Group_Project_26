<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];


    if (empty($username) || empty($password)) {
        echo "<script>alert('All fields are required!')</script>";
    } else {
        $sql = $conn->prepare("select id, password from user_details where username = ?");
        $sql->bind_param("s", $username);
        $sql->execute();
        $sql->store_result();
        $sql->bind_result($id, $hash_password);
        if ($sql->fetch() && password_verify($password, $hash_password)) {
            $_SESSION["id"] = $id;
            $_SESSION["username"] = $username;
            header("Location: dashboard.php");
        } else {
            echo "<script>alert('Error: Invalid Data.')</script>";
        }
    }
}
?>


<!doctype html>
<html lang="en">

<head>
    <title>Blog | Login</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Bootstrap CSS v5.2.1 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
        crossorigin="anonymous" />
</head>

<body>
    <header>
    </header>
    <main>

        <div
            class="container col-4 border rounded shadow p-5 mt-4 ">
            <h1 class="text-primary text-center fw-bold">Login</h1>
            <form action="" method="POST">
                <div class="mb-3">
                    <label for="" class="form-label">Username</label>
                    <input
                        type="text"
                        class="form-control"
                        name="username"
                        id=""
                        aria-describedby="helpId"
                        placeholder="" />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Password</label>
                    <input
                        type="password"
                        class="form-control"
                        name="password"
                        id=""
                        aria-describedby="helpId"
                        placeholder="" />
                </div>
                <h5 class="text-center mb-3">Don't have an account? <a style="text-decoration: none;" href="register.php">Register here.</a></h5>
                <div class="text-center">
                    <button type="submit" class="btn btn-primary w-100 fw-bold fs-5">Login</button>
                </div>

            </form>
        </div>
    </main>
    <footer>
        <!-- place footer here -->
    </footer>
    <!-- Bootstrap JavaScript Libraries -->
    <script
        src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>
</body>

</html>