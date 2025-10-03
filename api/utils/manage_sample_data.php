<?php
/**
 * HealthCount Sample Data Management CLI Script
 * 명령줄에서 샘플 데이터를 관리하는 스크립트
 * 
 * 사용법:
 * php manage_sample_data.php [command] [options]
 * 
 * Commands:
 * - create: 샘플 데이터 생성
 * - clear: 샘플 데이터 삭제
 * - stats: 데이터 통계 조회
 * - validate: 데이터 유효성 검사
 * - reset: 모든 데이터 삭제 후 새로 생성
 */

// CLI에서만 실행 가능
if (php_sapi_name() !== 'cli') {
    die("이 스크립트는 명령줄에서만 실행할 수 있습니다.\n");
}

require_once __DIR__ . '/SampleDataManager.php';

class SampleDataCLI {
    private $manager;
    private $commands = [
        'create' => '샘플 데이터 생성',
        'clear' => '샘플 데이터 삭제', 
        'stats' => '데이터 통계 조회',
        'validate' => '데이터 유효성 검사',
        'reset' => '데이터 리셋 (삭제 후 재생성)',
        'help' => '도움말 표시'
    ];
    
    public function __construct() {
        try {
            $this->manager = new SampleDataManager();
        } catch (Exception $e) {
            $this->error("데이터베이스 연결 실패: " . $e->getMessage());
            exit(1);
        }
    }
    
    /**
     * 메인 실행 함수
     */
    public function run($argv) {
        $command = $argv[1] ?? 'help';
        $options = $this->parseOptions(array_slice($argv, 2));
        
        $this->info("HealthCount 샘플 데이터 관리 도구");
        $this->info("=====================================");
        
        switch ($command) {
            case 'create':
                $this->createData($options);
                break;
                
            case 'clear':
                $this->clearData($options);
                break;
                
            case 'stats':
                $this->showStats();
                break;
                
            case 'validate':
                $this->validateData();
                break;
                
            case 'reset':
                $this->resetData($options);
                break;
                
            case 'help':
            default:
                $this->showHelp();
                break;
        }
    }
    
    /**
     * 옵션 파싱
     */
    private function parseOptions($args) {
        $options = [];
        
        for ($i = 0; $i < count($args); $i++) {
            $arg = $args[$i];
            
            if (strpos($arg, '--') === 0) {
                $key = substr($arg, 2);
                $value = true;
                
                // 다음 인자가 값인지 확인
                if (isset($args[$i + 1]) && strpos($args[$i + 1], '--') !== 0) {
                    $value = $args[$i + 1];
                    $i++; // 다음 인자 스킵
                }
                
                $options[$key] = $value;
            }
        }
        
        return $options;
    }
    
    /**
     * 샘플 데이터 생성
     */
    private function createData($options) {
        $user_count = isset($options['users']) ? (int)$options['users'] : null;
        $workouts_per_user = isset($options['workouts']) ? (int)$options['workouts'] : null;
        $confirm = isset($options['yes']) || $this->confirm("샘플 데이터를 생성하시겠습니까?");
        
        if (!$confirm) {
            $this->info("작업이 취소되었습니다.");
            return;
        }
        
        try {
            $this->info("샘플 데이터 생성 중...");
            $start_time = microtime(true);
            
            $result = $this->manager->createAllSampleData($user_count, $workouts_per_user);
            
            $end_time = microtime(true);
            $execution_time = round($end_time - $start_time, 2);
            
            $this->success("샘플 데이터 생성 완료!");
            $this->info("생성된 사용자: " . $result['stats']['total_users'] . "명");
            $this->info("생성된 운동 기록: " . $result['stats']['total_workouts'] . "개");
            $this->info("데이터 범위: " . $result['stats']['date_range']);
            $this->info("실행 시간: " . $execution_time . "초");
            
        } catch (Exception $e) {
            $this->error("샘플 데이터 생성 실패: " . $e->getMessage());
        }
    }
    
    /**
     * 샘플 데이터 삭제
     */
    private function clearData($options) {
        $user_id = isset($options['user']) ? (int)$options['user'] : null;
        $confirm = isset($options['yes']) || $this->confirm(
            $user_id ? "사용자 ID {$user_id}의 데이터를 삭제하시겠습니까?" : "모든 샘플 데이터를 삭제하시겠습니까?"
        );
        
        if (!$confirm) {
            $this->info("작업이 취소되었습니다.");
            return;
        }
        
        try {
            $this->info("데이터 삭제 중...");
            
            if ($user_id) {
                $result = $this->manager->clearUserData($user_id);
                if ($result) {
                    $this->success("사용자 ID {$user_id}의 데이터가 삭제되었습니다.");
                } else {
                    $this->warning("사용자 ID {$user_id}를 찾을 수 없습니다.");
                }
            } else {
                $result = $this->manager->clearAllSampleData();
                $this->success("모든 샘플 데이터가 삭제되었습니다.");
                
                foreach ($result as $table => $count) {
                    $this->info("- {$table}: {$count}개 삭제");
                }
            }
            
        } catch (Exception $e) {
            $this->error("데이터 삭제 실패: " . $e->getMessage());
        }
    }
    
    /**
     * 데이터 통계 표시
     */
    private function showStats() {
        try {
            $stats = $this->manager->getDataStats();
            
            $this->info("현재 데이터 통계");
            $this->info("===============");
            $this->info("사용자 수: " . number_format($stats['users']));
            $this->info("운동 기록 수: " . number_format($stats['workouts']));
            $this->info("공유 운동 수: " . number_format($stats['shared_workouts']));
            $this->info("주간 리포트 수: " . number_format($stats['weekly_reports']));
            
            if ($stats['date_range']['start']) {
                $this->info("데이터 기간: " . $stats['date_range']['start'] . " ~ " . $stats['date_range']['end']);
            }
            
            if (!empty($stats['exercise_types'])) {
                $this->info("\n운동 유형별 통계:");
                foreach ($stats['exercise_types'] as $type => $count) {
                    $type_name = EXERCISE_TYPES[$type] ?? $type;
                    $this->info("- {$type_name}: " . number_format($count) . "개");
                }
            }
            
        } catch (Exception $e) {
            $this->error("통계 조회 실패: " . $e->getMessage());
        }
    }
    
    /**
     * 데이터 유효성 검사
     */
    private function validateData() {
        try {
            $this->info("데이터 유효성 검사 중...");
            
            $result = $this->manager->validateSampleData();
            
            if ($result['valid']) {
                $this->success("모든 데이터가 유효합니다!");
            } else {
                $this->warning("다음 문제가 발견되었습니다:");
                foreach ($result['issues'] as $issue) {
                    $this->warning("- " . $issue);
                }
            }
            
        } catch (Exception $e) {
            $this->error("유효성 검사 실패: " . $e->getMessage());
        }
    }
    
    /**
     * 데이터 리셋 (삭제 후 재생성)
     */
    private function resetData($options) {
        $confirm = isset($options['yes']) || $this->confirm("모든 데이터를 삭제하고 새로 생성하시겠습니까?");
        
        if (!$confirm) {
            $this->info("작업이 취소되었습니다.");
            return;
        }
        
        try {
            $this->info("기존 데이터 삭제 중...");
            $this->manager->clearAllSampleData();
            
            $this->info("새 샘플 데이터 생성 중...");
            $user_count = isset($options['users']) ? (int)$options['users'] : null;
            $workouts_per_user = isset($options['workouts']) ? (int)$options['workouts'] : null;
            
            $result = $this->manager->createAllSampleData($user_count, $workouts_per_user);
            
            $this->success("데이터 리셋 완료!");
            $this->info("새로 생성된 사용자: " . $result['stats']['total_users'] . "명");
            $this->info("새로 생성된 운동 기록: " . $result['stats']['total_workouts'] . "개");
            
        } catch (Exception $e) {
            $this->error("데이터 리셋 실패: " . $e->getMessage());
        }
    }
    
    /**
     * 도움말 표시
     */
    private function showHelp() {
        $this->info("사용법: php manage_sample_data.php [command] [options]");
        $this->info("");
        $this->info("Commands:");
        foreach ($this->commands as $cmd => $desc) {
            $this->info(sprintf("  %-12s %s", $cmd, $desc));
        }
        
        $this->info("");
        $this->info("Options:");
        $this->info("  --users N        생성할 사용자 수 (기본값: " . SAMPLE_USERS_COUNT . ")");
        $this->info("  --workouts N     사용자당 운동 기록 수 (기본값: " . SAMPLE_WORKOUTS_PER_USER . ")");
        $this->info("  --user ID        특정 사용자 ID (clear 명령에서 사용)");
        $this->info("  --yes            확인 없이 실행");
        
        $this->info("");
        $this->info("Examples:");
        $this->info("  php manage_sample_data.php create --users 10 --workouts 20");
        $this->info("  php manage_sample_data.php clear --user 5");
        $this->info("  php manage_sample_data.php reset --yes");
        $this->info("  php manage_sample_data.php stats");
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
$cli = new SampleDataCLI();
$cli->run($argv);
?>
