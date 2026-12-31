
<?php

class users extends Dbh
{
    public function login($userName, $password)
    {
        try {

            $pdo = $this->createConnection();

            // Fetch user by email
            $sql = "SELECT id, email, password_hash, user_type 
                    FROM users 
                    WHERE email = ? AND is_active!='0'
                    LIMIT 1";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([$userName]);

            $user = $stmt->fetch();

            // Check whether user exists
            if (!$user) {
                return false;
            }

            // Verify password
            if (!password_verify($password, $user['password_hash'])) {
                return false;
            }
            $userType = ["admin", "staff", "super admin"];
            if (!in_array($user['user_type'], $userType, true)) {
                return false;
            }

            // Login successful
            return [
                'success' => true,
                'user_id' => $user['id'],
                'email' => $user['email']
            ];

        } catch (PDOException $e) {

            if (class_exists('ErrorHandler')) {
                ErrorHandler::log('Login failed.', $e);
            } else {
                error_log('Login failed.');
            }

            return false;
        }
    }
    function userHeaderFetch($user_id)
    {
        try {
            $pdo = $this->createConnection();
            $sql = "SELECT first_name, last_name, email, user_type 
                    FROM users WHERE id = ?  LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
            if($user)
            {
                return $user;
            }
            else
            {
                return false;
            }
            
        } catch (PDOException $e) {

            if (class_exists('ErrorHandler')) {
                ErrorHandler::log('Unable to fetch User Data for Header.', $e);
            } else {
                error_log('Unable to fetch User Data for Header');
            }

            return false;
        }
    }
}

?>
