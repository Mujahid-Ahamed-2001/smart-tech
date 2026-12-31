
<?php

class Auth extends Dbh
{
    private $cookieName = 'smart_tech_auth';

    // Create a new authentication session
    public function createSession($userId)
    {
        try {

            $pdo = $this->createConnection();

            // Generate a secure random token
            $token = bin2hex(random_bytes(32));

            // Store only the token hash in database
            $tokenHash = hash('sha256', $token);

            // Session expires after 30 days
            $expiresAt = date('Y-m-d H:i:s', time() + (86400 * 30));

            $sql = "INSERT INTO user_sessions
                    (user_id, token_hash, expires_at)
                    VALUES (?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $userId,
                $tokenHash,
                $expiresAt
            ]);

            // Set authentication cookie
            setcookie($this->cookieName, $token, [
                'expires' => time() + (86400 * 30),
                'path' => '/',
                'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                'httponly' => true,
                'samesite' => 'Lax'
            ]);

            return true;

        } catch (Throwable $e) {

            if (class_exists('ErrorHandler')) {
                ErrorHandler::log('Session creation failed.', $e);
            } else {
                error_log('Session creation failed.');
            }

            return false;
        }
    }

    function userHeaderFetch()
    {
        try {
            $loginResult = $this->checkLogin();

            if ($loginResult === false) {
                return false;
            }

            // Get authenticated user ID
            $user_id = $loginResult['user_id'];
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


    // Check whether the user is authenticated
    public function checkLogin()
    {
        try {

            if (empty($_COOKIE[$this->cookieName])) {
                return false;
            }

            $token = $_COOKIE[$this->cookieName];

            // Validate token format
            if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
                return false;
            }

            $tokenHash = hash('sha256', $token);

            // Allowed user types
            $userType = ["admin", "staff", "super admin"];

            $placeholders = implode(',', array_fill(0, count($userType), '?'));

            $pdo = $this->createConnection();

            $sql = "SELECT us.user_id
                    FROM user_sessions us
                    INNER JOIN users u ON us.user_id= u.id
                    WHERE us.token_hash = ?
                    AND us.expires_at > NOW()
                    AND us.revoked_at IS NULL
                    AND u.is_active = 1
                    AND u.user_type IN ($placeholders)
                    LIMIT 1";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $tokenHash,
                ...$userType
            ]);

            $session = $stmt->fetch();

            return $session ?: false;

        } catch (Throwable $e) {

            if (class_exists('ErrorHandler')) {
                ErrorHandler::log('Authentication check failed.', $e);
            } else {
                error_log('Authentication check failed.');
            }

            return false;
        }
    }


    // Destroy current authentication session
    public function logout()
    {
        try {

            if (!empty($_COOKIE[$this->cookieName])) {

                $token = $_COOKIE[$this->cookieName];

                if (preg_match('/^[a-f0-9]{64}$/', $token)) {

                    $tokenHash = hash('sha256', $token);

                    $pdo = $this->createConnection();

                    $sql = "UPDATE user_sessions
                            SET revoked_at = NOW()
                            WHERE token_hash = ?
                            AND revoked_at IS NULL";

                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$tokenHash]);
                }
            }

        } catch (Throwable $e) {

            error_log('Logout failed: ' . $e->getMessage());

        }

        // Remove authentication cookie
        setcookie($this->cookieName, '', [
            'expires' => time() - 3600,
            'path' => '/',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);

        unset($_COOKIE[$this->cookieName]);

        return true;
    }
}

?>
