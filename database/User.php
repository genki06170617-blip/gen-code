<?php
require_once "Database.php";

class User extends Database
{
    // Register
    public function store($request)
    {
        $first_name = $request['first_name'];
        $last_name  = $request['last_name'];
        $username   = $request['username'];
        $password   = password_hash($request['password'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO user (first_name, last_name, username, password)
                VALUES ('$first_name', '$last_name', '$username', '$password')";

        if ($this->conn->query($sql)) {
            header("Location: ../views/login.php");
            exit;
        } else {
            die("Error: " . $this->conn->error);
        }
    }

    // Login
    public function login($request)
    {
        $username = $request['username'];
        $password = $request['password'];

        $sql = "SELECT * FROM user WHERE username = '$username'";
        $result = $this->conn->query($sql);

        if ($result->num_rows == 1) {

            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {

                session_start();

                $_SESSION['id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['first_name'] . " " . $user['last_name'];

                header("Location: ../views/dashboard.php");
                exit;

            } else {
                die("Incorrect Password.");
            }

        } else {
            die("Username not found.");
        }
    }

    // Logout
    public function logout()
    {
        session_start();

        session_unset();
        session_destroy();

        header("Location: ../views/login.php");
        exit;
    }

    // Get one user
    public function getUser($id)
    {
        $sql = "SELECT * FROM user WHERE id = '$id'";

        $result = $this->conn->query($sql);

        return $result->fetch_assoc();
    }

    // Update user
    public function update($request)
    {
        session_start();

        $id = $_SESSION['id'];

        $first_name = $request['first_name'];
        $last_name  = $request['last_name'];
        $username   = $request['username'];

        $sql = "UPDATE user
                SET first_name = '$first_name',
                    last_name = '$last_name',
                    username = '$username'
                WHERE id = '$id'";

        if ($this->conn->query($sql)) {

            $_SESSION['username'] = $username;
            $_SESSION['full_name'] = $first_name . " " . $last_name;

            header("Location: ../views/dashboard.php");
            exit;

        } else {
            die("Error: " . $this->conn->error);
        }
    }
}
?>