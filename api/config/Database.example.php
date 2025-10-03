<?php
/**
 * HealthCount Database Connection Class
 * dothome.co.kr 호스팅 환경 최적화
 * 
 * ⚠️ 이것은 예시 파일입니다!
 * 실제 사용 시: Database.example.php → Database.php로 복사 후 설정 수정
 */

class Database {
    // dothome 환경 설정
    private $host = 'localhost';
    private $db_name = 'your_database_name';  // 닷홈 DB명으로 변경
    private $username = 'your_database_user';  // 닷홈 사용자명으로 변경
    private $password = 'your_database_password';  // 닷홈 비밀번호로 변경
    private $conn;
    
    // 개발 환경 감지
    private $is_development;
    
    public function __construct() {
        // 개발 환경 감지 (localhost 또는 개발 도메인)
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $this->is_development = in_array($host, [
            'localhost',
            '127.0.0.1',
            'localhost:8080',
            'healthcount.local'
        ]) || strpos($host, 'localhost') !== false;
        
        // 개발 환경에서는 다른 설정 사용 가능
        if ($this->is_development) {
            $this->host = 'localhost';
            $this->db_name = 'healthcount';  // phpMyAdmin에서 생성한 DB명
            $this->username = 'root';
            $this->password = '';  // XAMPP 기본 설정
        }
        
        // 닷홈 환경 (.dothome.co.kr 도메인 감지)
        if (strpos($host, '.dothome.co.kr') !== false) {
            $this->is_development = false;
            // 닷홈 설정은 위의 기본값 사용
        }
    }
    
    /**
     * 데이터베이스 연결 생성
     * @return PDO|null
     */
    public function getConnection() {
        $this->conn = null;
        
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
                PDO::ATTR_PERSISTENT => false,  // dothome에서는 persistent 연결 비추천
                PDO::ATTR_TIMEOUT => 30,  // 30초 타임아웃
            ];
            
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            
            // 개발 환경에서만 디버그 정보 출력
            if ($this->is_development && isset($_GET['debug_db'])) {
                error_log("Database connected successfully to: " . $this->db_name);
            }
            
        } catch(PDOException $exception) {
            $error_message = "Database connection error: " . $exception->getMessage();
            
            // 프로덕션에서는 상세 에러 숨김
            if (!$this->is_development) {
                error_log($error_message);
                throw new Exception("Database connection failed");
            } else {
                error_log($error_message);
                throw new Exception($error_message);
            }
        }
        
        return $this->conn;
    }
    
    /**
     * 연결 상태 확인
     * @return bool
     */
    public function isConnected() {
        try {
            $conn = $this->getConnection();
            return $conn !== null;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * 데이터베이스 정보 반환 (개발 환경에서만)
     * @return array
     */
    public function getConnectionInfo() {
        if (!$this->is_development) {
            return ['error' => 'Not available in production'];
        }
        
        return [
            'host' => $this->host,
            'database' => $this->db_name,
            'username' => $this->username,
            'is_development' => $this->is_development,
            'php_version' => PHP_VERSION,
            'pdo_mysql' => extension_loaded('pdo_mysql')
        ];
    }
    
    /**
     * 트랜잭션 시작
     * @return bool
     */
    public function beginTransaction() {
        try {
            $conn = $this->getConnection();
            return $conn->beginTransaction();
        } catch (Exception $e) {
            error_log("Transaction begin failed: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * 트랜잭션 커밋
     * @return bool
     */
    public function commit() {
        try {
            $conn = $this->getConnection();
            return $conn->commit();
        } catch (Exception $e) {
            error_log("Transaction commit failed: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * 트랜잭션 롤백
     * @return bool
     */
    public function rollback() {
        try {
            $conn = $this->getConnection();
            return $conn->rollback();
        } catch (Exception $e) {
            error_log("Transaction rollback failed: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * 쿼리 실행 (SELECT)
     * @param string $query
     * @param array $params
     * @return array|false
     */
    public function select($query, $params = []) {
        try {
            $conn = $this->getConnection();
            $stmt = $conn->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Select query failed: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * 쿼리 실행 (INSERT, UPDATE, DELETE)
     * @param string $query
     * @param array $params
     * @return bool|int
     */
    public function execute($query, $params = []) {
        try {
            $conn = $this->getConnection();
            $stmt = $conn->prepare($query);
            $result = $stmt->execute($params);
            
            // INSERT의 경우 마지막 삽입 ID 반환
            if (stripos($query, 'INSERT') === 0) {
                return $conn->lastInsertId();
            }
            
            // UPDATE, DELETE의 경우 영향받은 행 수 반환
            return $stmt->rowCount();
        } catch (Exception $e) {
            error_log("Execute query failed: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * 단일 행 조회
     * @param string $query
     * @param array $params
     * @return array|false
     */
    public function selectOne($query, $params = []) {
        try {
            $conn = $this->getConnection();
            $stmt = $conn->prepare($query);
            $stmt->execute($params);
            return $stmt->fetch();
        } catch (Exception $e) {
            error_log("SelectOne query failed: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * 테이블 존재 여부 확인
     * @param string $table_name
     * @return bool
     */
    public function tableExists($table_name) {
        try {
            $query = "SHOW TABLES LIKE ?";
            $result = $this->selectOne($query, [$table_name]);
            return $result !== false;
        } catch (Exception $e) {
            error_log("Table exists check failed: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * 데이터베이스 스키마 버전 확인
     * @return string|false
     */
    public function getSchemaVersion() {
        try {
            // schema_version 테이블이 있다면 버전 확인
            if ($this->tableExists('schema_version')) {
                $result = $this->selectOne("SELECT version FROM schema_version ORDER BY created_at DESC LIMIT 1");
                return $result ? $result['version'] : '1.0.0';
            }
            
            // 기본 테이블들이 있는지 확인
            $required_tables = ['users', 'workouts', 'workout_stats'];
            foreach ($required_tables as $table) {
                if (!$this->tableExists($table)) {
                    return false;
                }
            }
            
            return '1.0.0';  // 기본 버전
        } catch (Exception $e) {
            error_log("Schema version check failed: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * 연결 종료
     */
    public function closeConnection() {
        $this->conn = null;
    }
    
    /**
     * 소멸자
     */
    public function __destruct() {
        $this->closeConnection();
    }
}

/**
 * 전역 데이터베이스 인스턴스 생성 함수
 * @return Database
 */
function getDatabase() {
    static $database = null;
    if ($database === null) {
        $database = new Database();
    }
    return $database;
}

/**
 * 빠른 DB 연결 함수
 * @return PDO|null
 */
function getDBConnection() {
    return getDatabase()->getConnection();
}
?>

