<?php
/**
 * User Model
 * 사용자 관련 데이터베이스 작업
 */

class User {
    private $conn;
    private $table = 'users';

    // User properties
    public $id;
    public $username;
    public $email;
    public $password_hash;
    public $created_at;
    public $updated_at;

    /**
     * Constructor
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * 사용자 생성
     * @param array $data 사용자 데이터 (username, email, password)
     * @return int|false 생성된 사용자 ID 또는 false
     */
    public function create($data) {
        // 이메일 중복 체크
        if ($this->emailExists($data['email'])) {
            return false;
        }

        // 사용자명 중복 체크
        if ($this->usernameExists($data['username'])) {
            return false;
        }

        $query = "INSERT INTO " . $this->table . " 
                  (username, email, password_hash) 
                  VALUES (:username, :email, :password_hash)";

        $stmt = $this->conn->prepare($query);

        // 데이터 정제
        $username = htmlspecialchars(strip_tags($data['username']));
        $email = htmlspecialchars(strip_tags($data['email']));
        $password_hash = password_hash($data['password'], PASSWORD_BCRYPT);

        // 바인딩
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password_hash', $password_hash);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }

        return false;
    }

    /**
     * ID로 사용자 조회
     * @param int $id 사용자 ID
     * @return object|false 사용자 객체 또는 false
     */
    public function findById($id) {
        $query = "SELECT id, username, email, created_at, updated_at 
                  FROM " . $this->table . " 
                  WHERE id = :id 
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    /**
     * 이메일로 사용자 조회
     * @param string $email 이메일
     * @return object|false 사용자 객체 또는 false
     */
    public function findByEmail($email) {
        $query = "SELECT id, username, email, password_hash, created_at, updated_at 
                  FROM " . $this->table . " 
                  WHERE email = :email 
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    /**
     * 사용자명으로 사용자 조회
     * @param string $username 사용자명
     * @return object|false 사용자 객체 또는 false
     */
    public function findByUsername($username) {
        $query = "SELECT id, username, email, created_at, updated_at 
                  FROM " . $this->table . " 
                  WHERE username = :username 
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    /**
     * 이메일 중복 확인
     * @param string $email 이메일
     * @return bool 중복 여부
     */
    public function emailExists($email) {
        $query = "SELECT id FROM " . $this->table . " 
                  WHERE email = :email 
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    /**
     * 사용자명 중복 확인
     * @param string $username 사용자명
     * @return bool 중복 여부
     */
    public function usernameExists($username) {
        $query = "SELECT id FROM " . $this->table . " 
                  WHERE username = :username 
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    /**
     * 비밀번호 검증
     * @param string $password 평문 비밀번호
     * @param string $hash 해시된 비밀번호
     * @return bool 검증 결과
     */
    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }

    /**
     * 사용자 정보 업데이트
     * @param int $id 사용자 ID
     * @param array $data 업데이트할 데이터
     * @return bool 성공 여부
     */
    public function update($id, $data) {
        $fields = [];
        $params = [':id' => $id];

        // 업데이트 가능한 필드만 처리
        if (isset($data['username'])) {
            // 다른 사용자가 이미 사용 중인지 확인
            $existingUser = $this->findByUsername($data['username']);
            if ($existingUser && $existingUser->id != $id) {
                return false;
            }
            $fields[] = "username = :username";
            $params[':username'] = htmlspecialchars(strip_tags($data['username']));
        }

        if (isset($data['email'])) {
            // 다른 사용자가 이미 사용 중인지 확인
            $existingUser = $this->findByEmail($data['email']);
            if ($existingUser && $existingUser->id != $id) {
                return false;
            }
            $fields[] = "email = :email";
            $params[':email'] = htmlspecialchars(strip_tags($data['email']));
        }

        if (isset($data['password'])) {
            $fields[] = "password_hash = :password_hash";
            $params[':password_hash'] = password_hash($data['password'], PASSWORD_BCRYPT);
        }

        if (empty($fields)) {
            return false;
        }

        $query = "UPDATE " . $this->table . " 
                  SET " . implode(', ', $fields) . ", updated_at = CURRENT_TIMESTAMP 
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        return $stmt->execute($params);
    }

    /**
     * 사용자 삭제
     * @param int $id 사용자 ID
     * @return bool 성공 여부
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    /**
     * 로그인 처리
     * @param string $email 이메일
     * @param string $password 비밀번호
     * @return object|false 사용자 객체 또는 false
     */
    public function login($email, $password) {
        $user = $this->findByEmail($email);

        if (!$user) {
            return false;
        }

        if (!$this->verifyPassword($password, $user->password_hash)) {
            return false;
        }

        // 비밀번호 해시 제거 후 반환
        unset($user->password_hash);
        return $user;
    }

    /**
     * 사용자 통계 조회
     * @param int $userId 사용자 ID
     * @return object 통계 정보
     */
    public function getStats($userId) {
        $query = "SELECT 
                    COUNT(w.id) as total_workouts,
                    SUM(w.duration_minutes) as total_minutes,
                    COUNT(CASE WHEN w.is_pr = 1 THEN 1 END) as total_prs,
                    DATEDIFF(CURDATE(), MIN(w.workout_date)) as streak_days
                  FROM workouts w
                  WHERE w.user_id = :user_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_OBJ);
    }
}

