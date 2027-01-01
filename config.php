<?php

require_once __DIR__ . '/includes/helpers.php';

class Database
{
    private $conn;

    public function __construct()
    {
        // Connection settings come from the environment; the defaults match a local XAMPP/MAMP setup.
        $servername = getenv('DB_HOST') ?: 'localhost';
        $username = getenv('DB_USER') ?: 'root';
        $password = getenv('DB_PASS') ?: '';
        $dbname = getenv('DB_NAME') ?: 'english';

        mysqli_report(MYSQLI_REPORT_OFF);
        $this->conn = @new mysqli($servername, $username, $password, $dbname);

        if ($this->conn->connect_error) {
            error_log('Database connection failed: ' . $this->conn->connect_error);
            http_response_code(500);
            exit('The service is temporarily unavailable.');
        }

        $this->conn->set_charset('utf8mb4');
    }

    public function __destruct()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    function validate($value)
    {
        $value = str_replace(['‘', '’', '“', '”', '"', '„', '‟', '‹', '›', '«', '»', '`', '´', '❛', '❜', '❝', '❞', '〝', '〞'], "'", $value);
        $value = trim($value);
        $value = stripslashes($value);
        return $value;
    }

    public function executeQuery($sql, $params = [], $types = "")
    {
        $stmt = $this->conn->prepare($sql);

        if ($stmt === false) {
            $this->fail('prepare', $this->conn->error);
        }

        if ($params) {
            $stmt->bind_param($types, ...$params);
        }

        if (!$stmt->execute()) {
            $this->fail('execute', $stmt->error);
        }

        return $stmt;
    }

    public function select($table, $columns = "*", $condition = "", $params = [], $types = "")
    {
        $sql = "SELECT $columns FROM $table $condition";
        $stmt = $this->executeQuery($sql, $params, $types);
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function insert($table, $data)
    {
        $keys = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO $table ($keys) VALUES ($placeholders)";
        $types = str_repeat('s', count($data));
        $this->executeQuery($sql, array_values($data), $types);
        return $this->conn->insert_id;
    }

    public function update($table, $data, $condition = "", $params = [], $types = "")
    {
        $set = '';
        foreach ($data as $key => $value) {
            $set .= "$key = ?, ";
        }
        $set = rtrim($set, ', ');

        if ($condition) {
            $condition = "WHERE " . $condition;
        } else {
            $condition = "";
        }

        $sql = "UPDATE $table SET $set $condition";
        $types = str_repeat('s', count($data)) . $types;
        $this->executeQuery($sql, array_merge(array_values($data), $params), $types);
    }

    public function delete($table, $condition = "", $params = [], $types = "")
    {
        if ($condition) {
            $condition = "WHERE " . $condition;
        } else {
            $condition = "";
        }

        $sql = "DELETE FROM $table $condition";
        $this->executeQuery($sql, $params, $types);
    }

    // Logs the real database error and answers with a generic message, so no SQL details reach the browser.
    private function fail($stage, $error)
    {
        error_log("Database $stage error: $error");
        http_response_code(500);
        exit('Something went wrong. Please try again later.');
    }

    public function hashPassword($password)
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    // Accepts bcrypt/argon hashes and the old unsalted HMAC-SHA256 hashes (seed data and older accounts).
    public function verifyPassword($password, $hash)
    {
        if (password_get_info($hash)['algo'] !== null) {
            return password_verify($password, $hash);
        }

        return hash_equals($hash, hash_hmac('sha256', $password, 'iqbolshoh'));
    }

    public function passwordNeedsRehash($hash)
    {
        return password_get_info($hash)['algo'] === null || password_needs_rehash($hash, PASSWORD_DEFAULT);
    }

    public function emailExists($email)
    {
        $sql = "SELECT id FROM users WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->close();
            return true;
        }

        $stmt->close();
        return false;
    }

    public function usernameExists($username)
    {
        $sql = "SELECT id FROM users WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->close();
            return true;
        }

        $stmt->close();
        return false;
    }

    public function find($table, $id)
    {
        $id = $this->validate($id);
        $condition = "WHERE id = ?";
        $params = [$id];
        return $this->select($table, "*", $condition, $params, 'i');
    }

    // True when the row with this id exists in the table and belongs to the user.
    public function owns($table, $id, $userId)
    {
        return !empty($this->select($table, 'id', 'WHERE id = ? AND user_id = ?', [(int) $id, (int) $userId], 'ii'));
    }

    public function search($table, $columns = "*", $condition = "", $params = [], $types = "")
    {
        return $this->select($table, $columns, $condition, $params, $types);
    }

    public function addText($userId, $textTitle, $textContent, $translation)
    {
        $textTitle = $this->validate($textTitle);
        $textContent = $this->validate($textContent);
        $translation = $this->validate($translation);

        $sql = "INSERT INTO texts (user_id, title, content, translation) VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        if ($stmt === false) {
            $this->fail('prepare', $this->conn->error);
        }

        $stmt->bind_param("isss", $userId, $textTitle, $textContent, $translation);

        if ($stmt->execute()) {
            $insertedId = $this->conn->insert_id;
            $stmt->close();
            return $insertedId;
        }

        $this->fail('execute', $stmt->error);
    }
}
