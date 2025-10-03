<?php
/**
 * HealthCount Sample Data Manager
 * 샘플 데이터 생성, 삽입, 삭제 관리 클래스
 */

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/config/constants.php';

class SampleDataManager {
    private $db;
    private $faker_data;
    
    public function __construct() {
        $this->db = getDatabase();
        $this->initFakerData();
    }
    
    /**
     * 가짜 데이터 생성을 위한 기본 데이터 초기화
     */
    private function initFakerData() {
        $this->faker_data = [
            'first_names' => ['김', '이', '박', '최', '정', '강', '조', '윤', '장', '임', '한', '오', '서', '신', '권'],
            'last_names' => ['민수', '영희', '철수', '영수', '미영', '성호', '지혜', '준호', '수진', '현우', '소영', '태현', '예린', '도현', '서연'],
            'exercise_names' => [
                'cardio' => ['런닝', '조깅', '사이클링', '수영', '걷기', '계단 오르기', '줄넘기', '댄스', '에어로빅', '킥복싱'],
                'strength' => ['벤치프레스', '스쿼트', '데드리프트', '풀업', '푸시업', '딥스', '숄더프레스', '바벨컬', '레그프레스', '플랭크'],
                'flexibility' => ['요가', '스트레칭', '필라테스', '태극권', '발레', '체조', '폼롤링', '마사지', '명상', '호흡운동']
            ],
            'workout_notes' => [
                '오늘 컨디션이 좋았어요!',
                '조금 힘들었지만 완주했습니다.',
                '새로운 기록 달성!',
                '날씨가 좋아서 기분 좋게 운동했어요.',
                '근육통이 있었지만 가볍게 했습니다.',
                '친구와 함께 운동해서 재미있었어요.',
                '목표 달성을 위해 열심히!',
                '스트레스 해소용 운동',
                '체중 감량을 위한 운동',
                '근력 향상을 위한 훈련'
            ]
        ];
    }
    
    /**
     * 랜덤 사용자명 생성
     */
    private function generateRandomUsername() {
        $first = $this->faker_data['first_names'][array_rand($this->faker_data['first_names'])];
        $last = $this->faker_data['last_names'][array_rand($this->faker_data['last_names'])];
        $number = rand(100, 999);
        return $first . $last . $number;
    }
    
    /**
     * 랜덤 이메일 생성
     */
    private function generateRandomEmail($username) {
        $domains = ['gmail.com', 'naver.com', 'daum.net', 'kakao.com', 'yahoo.com'];
        return strtolower($username) . '@' . $domains[array_rand($domains)];
    }
    
    /**
     * 랜덤 운동 이름 생성
     */
    private function generateRandomExerciseName($type) {
        return $this->faker_data['exercise_names'][$type][array_rand($this->faker_data['exercise_names'][$type])];
    }
    
    /**
     * 랜덤 날짜 생성 (최근 N일 내)
     */
    private function generateRandomDate($days_back = 90) {
        $start_date = strtotime("-{$days_back} days");
        $end_date = time();
        $random_timestamp = rand($start_date, $end_date);
        return date('Y-m-d H:i:s', $random_timestamp);
    }
    
    /**
     * 운동 유형별 현실적인 데이터 생성
     */
    private function generateRealisticWorkoutData($type) {
        $data = [];
        
        switch ($type) {
            case 'cardio':
                $data['duration'] = rand(15, 120); // 15분~2시간
                $data['calories'] = $data['duration'] * rand(8, 15); // 분당 8-15kcal
                $data['intensity'] = ['low', 'medium', 'high'][rand(0, 2)];
                break;
                
            case 'strength':
                $data['duration'] = rand(30, 90); // 30분~1.5시간
                $data['calories'] = $data['duration'] * rand(5, 10); // 분당 5-10kcal
                $data['intensity'] = ['medium', 'high'][rand(0, 1)];
                break;
                
            case 'flexibility':
                $data['duration'] = rand(10, 60); // 10분~1시간
                $data['calories'] = $data['duration'] * rand(2, 5); // 분당 2-5kcal
                $data['intensity'] = ['low', 'medium'][rand(0, 1)];
                break;
        }
        
        return $data;
    }
    
    /**
     * 샘플 사용자 생성
     */
    public function createSampleUsers($count = null) {
        $count = $count ?? SAMPLE_USERS_COUNT;
        $created_users = [];
        
        try {
            $this->db->beginTransaction();
            
            for ($i = 0; $i < $count; $i++) {
                $username = $this->generateRandomUsername();
                $email = $this->generateRandomEmail($username);
                $password = password_hash('password123', PASSWORD_DEFAULT);
                
                // 중복 체크
                $existing = $this->db->selectOne(
                    "SELECT id FROM users WHERE username = ? OR email = ?",
                    [$username, $email]
                );
                
                if ($existing) {
                    continue; // 중복이면 스킵
                }
                
                $user_id = $this->db->execute(
                    "INSERT INTO users (username, email, password, created_at) VALUES (?, ?, ?, NOW())",
                    [$username, $email, $password]
                );
                
                if ($user_id) {
                    $created_users[] = [
                        'id' => $user_id,
                        'username' => $username,
                        'email' => $email
                    ];
                    
                    // 사용자별 목표 생성
                    $this->createUserGoals($user_id);
                }
            }
            
            $this->db->commit();
            return $created_users;
            
        } catch (Exception $e) {
            $this->db->rollback();
            throw new Exception("샘플 사용자 생성 실패: " . $e->getMessage());
        }
    }
    
    /**
     * 사용자별 목표 생성
     */
    private function createUserGoals($user_id) {
        $goals = [
            ['type' => 'weekly_workouts', 'target' => rand(3, 7)],
            ['type' => 'weekly_duration', 'target' => rand(150, 300)],
            ['type' => 'monthly_workouts', 'target' => rand(12, 25)]
        ];
        
        foreach ($goals as $goal) {
            $this->db->execute(
                "INSERT INTO user_goals (user_id, goal_type, target_value, created_at) VALUES (?, ?, ?, NOW())",
                [$user_id, $goal['type'], $goal['target']]
            );
        }
    }
    
    /**
     * 샘플 운동 기록 생성
     */
    public function createSampleWorkouts($user_id = null, $count = null) {
        $count = $count ?? SAMPLE_WORKOUTS_PER_USER;
        
        // 사용자 ID가 없으면 모든 사용자에 대해 생성
        if ($user_id === null) {
            $users = $this->db->select("SELECT id FROM users ORDER BY id");
            $created_workouts = [];
            
            foreach ($users as $user) {
                $workouts = $this->createSampleWorkouts($user['id'], $count);
                $created_workouts = array_merge($created_workouts, $workouts);
            }
            
            return $created_workouts;
        }
        
        $created_workouts = [];
        $exercise_types = array_keys(EXERCISE_TYPES);
        
        try {
            $this->db->beginTransaction();
            
            for ($i = 0; $i < $count; $i++) {
                $type = $exercise_types[array_rand($exercise_types)];
                $exercise_name = $this->generateRandomExerciseName($type);
                $workout_data = $this->generateRealisticWorkoutData($type);
                $workout_date = $this->generateRandomDate(SAMPLE_DATA_DATE_RANGE_DAYS);
                $notes = $this->faker_data['workout_notes'][array_rand($this->faker_data['workout_notes'])];
                $mood = array_keys(MOOD_TYPES)[array_rand(array_keys(MOOD_TYPES))];
                
                $workout_id = $this->db->execute(
                    "INSERT INTO workouts (user_id, exercise_type, exercise_name, duration_minutes, calories_burned, intensity, mood, notes, workout_date, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())",
                    [
                        $user_id,
                        $type,
                        $exercise_name,
                        $workout_data['duration'],
                        $workout_data['calories'],
                        $workout_data['intensity'],
                        $mood,
                        $notes,
                        $workout_date
                    ]
                );
                
                if ($workout_id) {
                    $created_workouts[] = [
                        'id' => $workout_id,
                        'user_id' => $user_id,
                        'exercise_type' => $type,
                        'exercise_name' => $exercise_name,
                        'duration' => $workout_data['duration'],
                        'calories' => $workout_data['calories'],
                        'workout_date' => $workout_date
                    ];
                }
            }
            
            $this->db->commit();
            
            // 통계 업데이트
            $this->updateWorkoutStats($user_id);
            
            return $created_workouts;
            
        } catch (Exception $e) {
            $this->db->rollback();
            throw new Exception("샘플 운동 기록 생성 실패: " . $e->getMessage());
        }
    }
    
    /**
     * 운동 통계 업데이트
     */
    private function updateWorkoutStats($user_id) {
        // 주간 통계 계산
        $weekly_stats = $this->db->selectOne(
            "SELECT 
                COUNT(*) as workout_count,
                SUM(duration_minutes) as total_duration,
                SUM(calories_burned) as total_calories,
                AVG(duration_minutes) as avg_duration
            FROM workouts 
            WHERE user_id = ? AND workout_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)",
            [$user_id]
        );
        
        // 월간 통계 계산
        $monthly_stats = $this->db->selectOne(
            "SELECT 
                COUNT(*) as workout_count,
                SUM(duration_minutes) as total_duration,
                SUM(calories_burned) as total_calories,
                AVG(duration_minutes) as avg_duration
            FROM workouts 
            WHERE user_id = ? AND workout_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)",
            [$user_id]
        );
        
        // 통계 테이블에 삽입/업데이트
        $this->db->execute(
            "INSERT INTO workout_stats (user_id, period_type, workout_count, total_duration, total_calories, avg_duration, period_start, period_end, created_at) 
            VALUES (?, 'weekly', ?, ?, ?, ?, DATE_SUB(NOW(), INTERVAL 7 DAY), NOW(), NOW())
            ON DUPLICATE KEY UPDATE 
                workout_count = VALUES(workout_count),
                total_duration = VALUES(total_duration),
                total_calories = VALUES(total_calories),
                avg_duration = VALUES(avg_duration),
                updated_at = NOW()",
            [
                $user_id,
                $weekly_stats['workout_count'],
                $weekly_stats['total_duration'],
                $weekly_stats['total_calories'],
                $weekly_stats['avg_duration']
            ]
        );
        
        $this->db->execute(
            "INSERT INTO workout_stats (user_id, period_type, workout_count, total_duration, total_calories, avg_duration, period_start, period_end, created_at) 
            VALUES (?, 'monthly', ?, ?, ?, ?, DATE_SUB(NOW(), INTERVAL 30 DAY), NOW(), NOW())
            ON DUPLICATE KEY UPDATE 
                workout_count = VALUES(workout_count),
                total_duration = VALUES(total_duration),
                total_calories = VALUES(total_calories),
                avg_duration = VALUES(avg_duration),
                updated_at = NOW()",
            [
                $user_id,
                $monthly_stats['workout_count'],
                $monthly_stats['total_duration'],
                $monthly_stats['total_calories'],
                $monthly_stats['avg_duration']
            ]
        );
    }
    
    /**
     * 모든 샘플 데이터 생성
     */
    public function createAllSampleData($user_count = null, $workouts_per_user = null) {
        $result = [
            'users' => [],
            'workouts' => [],
            'stats' => []
        ];
        
        try {
            // 1. 사용자 생성
            $users = $this->createSampleUsers($user_count);
            $result['users'] = $users;
            
            // 2. 각 사용자별 운동 기록 생성
            foreach ($users as $user) {
                $workouts = $this->createSampleWorkouts($user['id'], $workouts_per_user);
                $result['workouts'] = array_merge($result['workouts'], $workouts);
            }
            
            // 3. 공유 운동 기록 생성 (일부만)
            $this->createSampleSharedWorkouts();
            
            // 4. 주간 리포트 생성
            $this->createSampleWeeklyReports();
            
            $result['stats'] = [
                'total_users' => count($result['users']),
                'total_workouts' => count($result['workouts']),
                'date_range' => SAMPLE_DATA_DATE_RANGE_DAYS . ' days'
            ];
            
            return $result;
            
        } catch (Exception $e) {
            throw new Exception("전체 샘플 데이터 생성 실패: " . $e->getMessage());
        }
    }
    
    /**
     * 샘플 공유 운동 기록 생성
     */
    private function createSampleSharedWorkouts() {
        $workouts = $this->db->select(
            "SELECT id, user_id FROM workouts ORDER BY RAND() LIMIT 10"
        );
        
        foreach ($workouts as $workout) {
            $share_token = bin2hex(random_bytes(16));
            $expires_at = date('Y-m-d H:i:s', strtotime('+30 days'));
            
            $this->db->execute(
                "INSERT INTO shared_workouts (workout_id, user_id, share_token, expires_at, created_at) VALUES (?, ?, ?, ?, NOW())",
                [$workout['id'], $workout['user_id'], $share_token, $expires_at]
            );
        }
    }
    
    /**
     * 샘플 주간 리포트 생성
     */
    private function createSampleWeeklyReports() {
        $users = $this->db->select("SELECT id FROM users");
        
        foreach ($users as $user) {
            // 최근 4주간의 리포트 생성
            for ($week = 0; $week < 4; $week++) {
                $week_start = date('Y-m-d', strtotime("-{$week} weeks monday"));
                $week_end = date('Y-m-d', strtotime("-{$week} weeks sunday"));
                
                $stats = $this->db->selectOne(
                    "SELECT 
                        COUNT(*) as workout_count,
                        SUM(duration_minutes) as total_duration,
                        SUM(calories_burned) as total_calories
                    FROM workouts 
                    WHERE user_id = ? AND DATE(workout_date) BETWEEN ? AND ?",
                    [$user['id'], $week_start, $week_end]
                );
                
                if ($stats['workout_count'] > 0) {
                    $this->db->execute(
                        "INSERT INTO weekly_reports (user_id, week_start, week_end, workout_count, total_duration, total_calories, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())",
                        [
                            $user['id'],
                            $week_start,
                            $week_end,
                            $stats['workout_count'],
                            $stats['total_duration'],
                            $stats['total_calories']
                        ]
                    );
                }
            }
        }
    }
    
    /**
     * 모든 샘플 데이터 삭제
     */
    public function clearAllSampleData() {
        try {
            $this->db->beginTransaction();
            
            // 외래 키 제약 조건 순서에 따라 삭제
            $tables = [
                'weekly_reports',
                'shared_workouts', 
                'workout_stats',
                'workouts',
                'user_goals',
                'users'
            ];
            
            $deleted_counts = [];
            
            foreach ($tables as $table) {
                $count = $this->db->execute("DELETE FROM {$table}");
                $deleted_counts[$table] = $count;
            }
            
            // AUTO_INCREMENT 리셋
            foreach ($tables as $table) {
                $this->db->execute("ALTER TABLE {$table} AUTO_INCREMENT = 1");
            }
            
            $this->db->commit();
            
            return $deleted_counts;
            
        } catch (Exception $e) {
            $this->db->rollback();
            throw new Exception("샘플 데이터 삭제 실패: " . $e->getMessage());
        }
    }
    
    /**
     * 특정 사용자의 데이터만 삭제
     */
    public function clearUserData($user_id) {
        try {
            $this->db->beginTransaction();
            
            // 사용자 관련 데이터 삭제
            $this->db->execute("DELETE FROM weekly_reports WHERE user_id = ?", [$user_id]);
            $this->db->execute("DELETE FROM shared_workouts WHERE user_id = ?", [$user_id]);
            $this->db->execute("DELETE FROM workout_stats WHERE user_id = ?", [$user_id]);
            $this->db->execute("DELETE FROM workouts WHERE user_id = ?", [$user_id]);
            $this->db->execute("DELETE FROM user_goals WHERE user_id = ?", [$user_id]);
            $count = $this->db->execute("DELETE FROM users WHERE id = ?", [$user_id]);
            
            $this->db->commit();
            
            return $count > 0;
            
        } catch (Exception $e) {
            $this->db->rollback();
            throw new Exception("사용자 데이터 삭제 실패: " . $e->getMessage());
        }
    }
    
    /**
     * 데이터 통계 조회
     */
    public function getDataStats() {
        try {
            $stats = [
                'users' => $this->db->selectOne("SELECT COUNT(*) as count FROM users")['count'],
                'workouts' => $this->db->selectOne("SELECT COUNT(*) as count FROM workouts")['count'],
                'shared_workouts' => $this->db->selectOne("SELECT COUNT(*) as count FROM shared_workouts")['count'],
                'weekly_reports' => $this->db->selectOne("SELECT COUNT(*) as count FROM weekly_reports")['count']
            ];
            
            // 날짜 범위
            $date_range = $this->db->selectOne(
                "SELECT MIN(workout_date) as min_date, MAX(workout_date) as max_date FROM workouts"
            );
            
            $stats['date_range'] = [
                'start' => $date_range['min_date'],
                'end' => $date_range['max_date']
            ];
            
            // 운동 유형별 통계
            $exercise_stats = $this->db->select(
                "SELECT exercise_type, COUNT(*) as count FROM workouts GROUP BY exercise_type"
            );
            
            $stats['exercise_types'] = [];
            foreach ($exercise_stats as $stat) {
                $stats['exercise_types'][$stat['exercise_type']] = $stat['count'];
            }
            
            return $stats;
            
        } catch (Exception $e) {
            throw new Exception("데이터 통계 조회 실패: " . $e->getMessage());
        }
    }
    
    /**
     * 샘플 데이터 유효성 검사
     */
    public function validateSampleData() {
        $issues = [];
        
        try {
            // 1. 고아 레코드 체크
            $orphan_workouts = $this->db->select(
                "SELECT w.id FROM workouts w LEFT JOIN users u ON w.user_id = u.id WHERE u.id IS NULL"
            );
            if (!empty($orphan_workouts)) {
                $issues[] = "고아 운동 기록 발견: " . count($orphan_workouts) . "개";
            }
            
            // 2. 비현실적인 데이터 체크
            $unrealistic_workouts = $this->db->select(
                "SELECT id FROM workouts WHERE duration_minutes > ? OR calories_burned > ?",
                [MAX_WORKOUT_DURATION, MAX_CALORIES_BURNED]
            );
            if (!empty($unrealistic_workouts)) {
                $issues[] = "비현실적인 운동 데이터 발견: " . count($unrealistic_workouts) . "개";
            }
            
            // 3. 중복 사용자 체크
            $duplicate_users = $this->db->select(
                "SELECT username, COUNT(*) as count FROM users GROUP BY username HAVING count > 1"
            );
            if (!empty($duplicate_users)) {
                $issues[] = "중복 사용자명 발견: " . count($duplicate_users) . "개";
            }
            
            // 4. 미래 날짜 체크
            $future_workouts = $this->db->select(
                "SELECT id FROM workouts WHERE workout_date > NOW()"
            );
            if (!empty($future_workouts)) {
                $issues[] = "미래 날짜 운동 기록 발견: " . count($future_workouts) . "개";
            }
            
            return [
                'valid' => empty($issues),
                'issues' => $issues
            ];
            
        } catch (Exception $e) {
            return [
                'valid' => false,
                'issues' => ["검증 중 오류 발생: " . $e->getMessage()]
            ];
        }
    }
}
?>
