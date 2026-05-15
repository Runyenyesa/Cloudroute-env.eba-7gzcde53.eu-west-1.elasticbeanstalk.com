<?php
/**
 * Authentication Endpoint
 * Handles login, signup, and logout actions
 */

require_once 'classes/User.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';
$user = new User();

// Set JSON response header
header('Content-Type: application/json');

switch ($action) {

    // LOGIN
    case 'login':

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if (empty($username) || empty($password)) {

                echo json_encode([
                    'success' => false,
                    'message' => 'Username and password are required'
                ]);

                exit;
            }

            $result = $user->login($username, $password);

            echo json_encode($result);

        } else {

            echo json_encode([
                'success' => false,
                'message' => 'Invalid request method'
            ]);
        }

        break;

    // SIGNUP
    case 'signup':

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'username' => trim($_POST['username'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'password' => trim($_POST['password'] ?? '')
            ];

            // FIXED: register() instead of signup()
            $result = $user->register($data);

            echo json_encode($result);

        } else {

            echo json_encode([
                'success' => false,
                'message' => 'Invalid request method'
            ]);
        }

        break;

    // LOGOUT
    case 'logout':

        $result = $user->logout();

        echo json_encode($result);

        break;

    // CHECK SESSION
    case 'check':

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION['user_id'])) {

            echo json_encode([
                'success' => true,
                'authenticated' => true,
                'user' => [
                    'id' => $_SESSION['user_id'],
                    'username' => $_SESSION['username'],
                    'name' => $_SESSION['name'],
                    'user_type' => $_SESSION['user_type']
                ]
            ]);

        } else {

            echo json_encode([
                'success' => true,
                'authenticated' => false
            ]);
        }

        break;

    default:

        echo json_encode([
            'success' => false,
            'message' => 'Undefined action'
        ]);

        break;
}
?>