
<?php

include_once __DIR__ . "/../../config/database.php";
include_once __DIR__ . "/../Functions/Users.php";


header('Content-Type: application/json; charset=utf-8');

$condition = !empty($_GET["condition"]) ? $_GET["condition"] : "";

$response = [];

if (empty($condition)) {

    $response = [
        "status" => 0,
        "message" => "Undefined condition."
    ];

} else {

    switch ($condition) {

        case 'login':

            $data = $_POST;

            if (
                empty($data["userName"]) ||
                empty($data["password"])
            ) {

                $response = [
                    "status" => 0,
                    "message" => "Please fill all the required fields."
                ];

            } else {
                include_once __DIR__ . "/../Functions/Auth.php";
                $userObj = new users();

                $userName = trim($data["userName"]);
                $password = $data["password"];

                $result = $userObj->login($userName, $password);

                if ($result !== false) {

                $auth = new Auth();

                if ($auth->createSession($result['user_id'])) {

                    $response = [
                        "status" => 1,
                        "message" => "Login successful.",
                        "redirect" => "home"
                    ];

                } else {

                    $response = [
                        "status" => 0,
                        "message" => "Unable to create login session. Please try again."
                    ];

                }

            } else {

                $response = [
                    "status" => 0,
                    "message" => "Invalid username or password."
                ];

            }
            }

            break;
        case 'userHeaderFetch':
            include_once __DIR__ . "/../Functions/Auth.php";

            $auth = new Auth();
            $userHeaderFetch = $auth->userHeaderFetch();

            if ($userHeaderFetch !== false) {

                $response = [
                    "status" => 1,
                    "userHeaderFetch" => $userHeaderFetch
                ];

            } else {

                $response = [
                    "status" => 0,
                    "message" => "Unable to fetch user information. Please login again."
                ];

            }

            break;
        default:

            $response = [
                "status" => 0,
                "message" => "Undefined condition."
            ];

            break;
    }
}

echo json_encode($response);
exit;

?>
