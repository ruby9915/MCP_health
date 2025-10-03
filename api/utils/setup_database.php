<?php
/**
 * HealthCount Database Setup Script
 * 데이터베이스 초기 설정 및 테이블 생성 스크립트
 */

// CLI에서만 실행 가능
if (php_sapi_name() !== 'cli') {
    die("이 스크립트는 명령줄에서만 실행할 수 있습니다.\n");
}

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/config/constants.php';

class DatabaseSetup {
    private $db;
    private $sql_path;
    
    public function __construct() {
        $this->sql_path = dirname(dirname(__DIR__)) . '/sql';
        
        try {
            $this->db = getDatabase();
        } catch (Exception $e) {
            $this->error("데이터베이스 연결 실패: " . $e->getMessage());
            exit(1);
        }
    }
    
    /**
     * 메인 실행 함수
     */
    public function run($argv) {
        $command = $argv[1] ?? 'setup';
        
        $this->info("HealthCount 데이터베이스 설정 도구");
        $this->info("=================================");
        
        switch ($command) {
            case 'setup':
                $this->setupDatabase();
                break;
                
            case 'check':
                $this->checkDatabase();
                break;
                
            case 'drop':
                $this->dropTables();
                break;
                
            case 'help':
            default:
                $this->showHelp();
                break;
        }
    }
    
    /**
     * 데이터베이스 설정
     */
    public function setupDatabase() {
        try {
            $this->info("데이터베이스 연결 확인 중...");
            
            if (!$this->db->isConnected()) {
                throw new Exception("데이터베이스에 연결할 수 없습니다.");
            }
            
            $this->success("데이터베이스 연결 성공!");
            
            // 연결 정보 표시 (개발 환경에서만)
            if (DEBUG_MODE) {
                $info = $this->db->getConnectionInfo();
                $this->info("연결 정보:");
                $this->info("- 호스트: " . $info['host']);
                $this->info("- 데이터베이스: " . $info['database']);
                $this->info("- PHP 버전: " . $info['php_version']);
                $this->info("- PDO MySQL: " . ($info['pdo_mysql'] ? '사용 가능' : '사용 불가'));
            }
            
            // 테이블 생성
            $this->createTables();
            
            // 샘플 데이터 삽입 여부 확인
            if (SAMPLE_DATA_ENABLED && $this->confirm("샘플 데이터를 삽입하시겠습니까?")) {
                $this->insertSampleData();
            }
            
            $this->success("데이터베이스 설정이 완료되었습니다!");
            
        } catch (Exception $e) {
            $this->error("데이터베이스 설정 실패: " . $e->getMessage());
        }
    }
    
    /**
     * 테이블 생성
     */
    private function createTables() {
        $this->info("테이블 생성 중...");
        
        $sql_file = $this->sql_path . '/create_tables.sql';
        
        if (!file_exists($sql_file)) {
            throw new Exception("SQL 파일을 찾을 수 없습니다: " . $sql_file);
        }
        
        $sql_content = file_get_contents($sql_file);
        
        // SQL 문을 세미콜론으로 분리
        $statements = array_filter(
            array_map('trim', explode(';', $sql_content)),
            function($stmt) {
                return !empty($stmt) && !preg_match('/^--/', $stmt);
            }
        );
        
        $created_count = 0;
        $skipped_count = 0;
        
        foreach ($statements as $statement) {
            try {
                // CREATE TABLE 문인지 확인
                if (preg_match('/CREATE TABLE\s+`?(\w+)`?/i', $statement, $matches)) {
                    $table_name = $matches[1];
                    
                    if ($this->db->tableExists($table_name)) {
                        $this->warning("테이블 '{$table_name}'이 이미 존재합니다. 건너뜀.");
                        $skipped_count++;
                        continue;
                    }
                }
                
                $this->db->execute($statement);
                $created_count++;
                
                // 테이블 생성 로그
                if (preg_match('/CREATE TABLE\s+`?(\w+)`?/i', $statement, $matches)) {
                    $this->info("테이블 '{$matches[1]}' 생성 완료");
                }
                
            } catch (Exception $e) {
                $this->warning("SQL 실행 실패: " . substr($statement, 0, 50) . "...");
                $this->warning("오류: " . $e->getMessage());
            }
        }
        
        $this->success("테이블 생성 완료! (생성: {$created_count}, 건너뜀: {$skipped_count})");
    }
    
    /**
     * 샘플 데이터 삽입
     */
    private function insertSampleData() {
        $this->info("샘플 데이터 삽입 중...");
        
        $sql_file = $this->sql_path . '/sample_data.sql';
        
        if (!file_exists($sql_file)) {
            $this->warning("샘플 데이터 파일을 찾을 수 없습니다: " . $sql_file);
            return;
        }
        
        try {
            $sql_content = file_get_contents($sql_file);
            
            // SQL 문을 세미콜론으로 분리
            $statements = array_filter(
                array_map('trim', explode(';', $sql_content)),
                function($stmt) {
                    return !empty($stmt) && !preg_match('/^--/', $stmt);
                }
            );
            
            $inserted_count = 0;
            
            foreach ($statements as $statement) {
                try {
                    $this->db->execute($statement);
                    $inserted_count++;
                } catch (Exception $e) {
                    $this->warning("샘플 데이터 삽입 실패: " . $e->getMessage());
                }
            }
            
            $this->success("샘플 데이터 삽입 완료! ({$inserted_count}개 문장 실행)");
            
        } catch (Exception $e) {
            $this->error("샘플 데이터 삽입 실패: " . $e->getMessage());
        }
    }
    
    /**
     * 데이터베이스 상태 확인
     */
    public function checkDatabase() {
        try {
            $this->info("데이터베이스 상태 확인 중...");
            
            // 연결 확인
            if (!$this->db->isConnected()) {
                $this->error("데이터베이스에 연결할 수 없습니다.");
                return;
            }
            
            $this->success("데이터베이스 연결: OK");
            
            // 필수 테이블 확인
            $required_tables = ['users', 'workouts', 'user_goals', 'workout_stats', 'shared_workouts', 'weekly_reports'];
            $missing_tables = [];
            $existing_tables = [];
            
            foreach ($required_tables as $table) {
                if ($this->db->tableExists($table)) {
                    $existing_tables[] = $table;
                } else {
                    $missing_tables[] = $table;
                }
            }
            
            $this->info("기존 테이블 (" . count($existing_tables) . "/" . count($required_tables) . "):");
            foreach ($existing_tables as $table) {
                $count = $this->db->selectOne("SELECT COUNT(*) as count FROM {$table}")['count'];
                $this->info("- {$table}: " . number_format($count) . "개 레코드");
            }
            
            if (!empty($missing_tables)) {
                $this->warning("누락된 테이블:");
                foreach ($missing_tables as $table) {
                    $this->warning("- {$table}");
                }
            } else {
                $this->success("모든 필수 테이블이 존재합니다!");
            }
            
            // 스키마 버전 확인
            $schema_version = $this->db->getSchemaVersion();
            if ($schema_version) {
                $this->info("스키마 버전: " . $schema_version);
            } else {
                $this->warning("스키마 버전을 확인할 수 없습니다.");
            }
            
        } catch (Exception $e) {
            $this->error("데이터베이스 확인 실패: " . $e->getMessage());
        }
    }
    
    /**
     * 테이블 삭제
     */
    public function dropTables() {
        if (!$this->confirm("정말로 모든 테이블을 삭제하시겠습니까? (모든 데이터가 손실됩니다)")) {
            $this->info("작업이 취소되었습니다.");
            return;
        }
        
        try {
            $this->info("테이블 삭제 중...");
            
            // 외래 키 제약 조건 순서에 따라 삭제
            $tables = [
                'weekly_reports',
                'shared_workouts',
                'workout_stats', 
                'workouts',
                'user_goals',
                'users'
            ];
            
            $dropped_count = 0;
            
            foreach ($tables as $table) {
                if ($this->db->tableExists($table)) {
                    $this->db->execute("DROP TABLE {$table}");
                    $this->info("테이블 '{$table}' 삭제 완료");
                    $dropped_count++;
                } else {
                    $this->warning("테이블 '{$table}'이 존재하지 않습니다.");
                }
            }
            
            $this->success("테이블 삭제 완료! ({$dropped_count}개 테이블 삭제)");
            
        } catch (Exception $e) {
            $this->error("테이블 삭제 실패: " . $e->getMessage());
        }
    }
    
    /**
     * 도움말 표시
     */
    private function showHelp() {
        $this->info("사용법: php setup_database.php [command]");
        $this->info("");
        $this->info("Commands:");
        $this->info("  setup    데이터베이스 초기 설정 (테이블 생성 + 샘플 데이터)");
        $this->info("  check    데이터베이스 상태 확인");
        $this->info("  drop     모든 테이블 삭제");
        $this->info("  help     도움말 표시");
        $this->info("");
        $this->info("Examples:");
        $this->info("  php setup_database.php setup");
        $this->info("  php setup_database.php check");
    }
    
    /**
     * 사용자 확인 입력
     */
    private function confirm($message) {
        echo $message . " (y/N): ";
        $handle = fopen("php://stdin", "r");
        $line = fgets($handle);
        fclose($handle);
        
        return strtolower(trim($line)) === 'y';
    }
    
    /**
     * 정보 메시지 출력
     */
    private function info($message) {
        echo "[INFO] " . $message . "\n";
    }
    
    /**
     * 성공 메시지 출력
     */
    private function success($message) {
        echo "\033[32m[SUCCESS]\033[0m " . $message . "\n";
    }
    
    /**
     * 경고 메시지 출력
     */
    private function warning($message) {
        echo "\033[33m[WARNING]\033[0m " . $message . "\n";
    }
    
    /**
     * 에러 메시지 출력
     */
    private function error($message) {
        echo "\033[31m[ERROR]\033[0m " . $message . "\n";
    }
}

// 스크립트 실행
$setup = new DatabaseSetup();
$setup->run($argv);
?>
