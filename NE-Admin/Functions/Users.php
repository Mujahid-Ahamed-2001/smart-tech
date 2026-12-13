
<?php

class users extends Dbh
{
    public function login($userName, $password)
    {
        try {

            $pdo = $this->createConnection();

            // Fetch user by email
            $sql = "SELECT id, email, password_hash 
                    FROM users 
                    WHERE email = ? 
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
}

?>
