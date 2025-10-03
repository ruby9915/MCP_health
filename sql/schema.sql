-- ============================================
-- HealthCount 데이터베이스 통합 스키마
-- MySQL 5.7+ 호환
-- dothome.co.kr 호스팅 환경 최적화
-- ============================================

-- 기존 테이블 삭제 (개발 환경에서만 사용, 주석 처리됨)
-- DROP TABLE IF EXISTS weekly_reports;
-- DROP TABLE IF EXISTS shared_workouts;
-- DROP TABLE IF EXISTS workout_stats;
-- DROP TABLE IF EXISTS user_goals;
-- DROP TABLE IF EXISTS workouts;
-- DROP TABLE IF EXISTS users;

-- ============================================
-- 테이블 생성
-- ============================================

-- 1. 사용자 테이블
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL COMMENT '사용자명',
    email VARCHAR(100) UNIQUE NOT NULL COMMENT '이메일',
    password_hash VARCHAR(255) NOT NULL COMMENT '암호화된 비밀번호',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '가입일',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '수정일',
    last_login TIMESTAMP NULL COMMENT '마지막 로그인',
    is_active BOOLEAN DEFAULT TRUE COMMENT '계정 활성화 상태',
    settings JSON COMMENT '사용자 설정 (주간리포트, 알림 등)',
    
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_created_at (created_at),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='사용자 정보';

-- 2. 운동 기록 테이블
CREATE TABLE IF NOT EXISTS workouts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL COMMENT '사용자 ID',
    workout_date DATE NOT NULL COMMENT '운동 날짜',
    exercise_type ENUM('cardio', 'strength', 'flexibility') NOT NULL COMMENT '운동 종류',
    exercise_name VARCHAR(100) NOT NULL COMMENT '운동명',
    duration_minutes INT NOT NULL COMMENT '운동 시간(분)',
    calories_burned DECIMAL(6,2) DEFAULT NULL COMMENT '소모 칼로리',
    intensity ENUM('low', 'medium', 'high') DEFAULT 'medium' COMMENT '운동 강도',
    mood ENUM('great', 'good', 'okay', 'tired') DEFAULT 'good' COMMENT '운동 후 기분',
    notes TEXT COMMENT '메모',
    is_shared BOOLEAN DEFAULT FALSE COMMENT '공유 여부',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '생성일',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '수정일',
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_date (user_id, workout_date),
    INDEX idx_exercise_type (exercise_type),
    INDEX idx_created_at (created_at),
    INDEX idx_workout_date (workout_date),
    INDEX idx_is_shared (is_shared)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='운동 기록';

-- 3. 사용자 목표 테이블
CREATE TABLE IF NOT EXISTS user_goals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL COMMENT '사용자 ID',
    goal_type ENUM('weekly_workouts', 'weekly_duration', 'monthly_workouts', 'monthly_duration') NOT NULL COMMENT '목표 유형',
    target_value INT NOT NULL COMMENT '목표값',
    current_value INT DEFAULT 0 COMMENT '현재값',
    period_start DATE NOT NULL COMMENT '기간 시작일',
    period_end DATE NOT NULL COMMENT '기간 종료일',
    is_achieved BOOLEAN DEFAULT FALSE COMMENT '달성 여부',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '생성일',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '수정일',
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_goal_period (user_id, goal_type, period_start),
    INDEX idx_period (period_start, period_end),
    INDEX idx_is_achieved (is_achieved)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='사용자 목표';

-- 4. 운동 통계 캐싱 테이블 (성능 최적화)
CREATE TABLE IF NOT EXISTS workout_stats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL COMMENT '사용자 ID',
    stat_date DATE NOT NULL COMMENT '통계 날짜',
    total_workouts INT DEFAULT 0 COMMENT '일일 운동 횟수',
    total_duration INT DEFAULT 0 COMMENT '일일 총 운동 시간(분)',
    total_calories DECIMAL(8,2) DEFAULT 0 COMMENT '일일 총 소모 칼로리',
    cardio_minutes INT DEFAULT 0 COMMENT '유산소 운동 시간',
    strength_minutes INT DEFAULT 0 COMMENT '근력 운동 시간',
    flexibility_minutes INT DEFAULT 0 COMMENT '유연성 운동 시간',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '생성일',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '수정일',
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_date (user_id, stat_date),
    INDEX idx_stat_date (stat_date),
    INDEX idx_user_stat_date (user_id, stat_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='운동 통계 캐시';

-- 5. 운동 기록 공유 테이블
CREATE TABLE IF NOT EXISTS shared_workouts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    workout_id INT NOT NULL COMMENT '운동 기록 ID',
    shared_by INT NOT NULL COMMENT '공유한 사용자 ID',
    share_token VARCHAR(32) UNIQUE NOT NULL COMMENT '공유 토큰',
    share_title VARCHAR(200) DEFAULT NULL COMMENT '공유 제목',
    is_public BOOLEAN DEFAULT FALSE COMMENT '공개 여부',
    view_count INT DEFAULT 0 COMMENT '조회수',
    expires_at TIMESTAMP NULL COMMENT '만료일 (NULL이면 무제한)',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '생성일',
    
    FOREIGN KEY (workout_id) REFERENCES workouts(id) ON DELETE CASCADE,
    FOREIGN KEY (shared_by) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_share_token (share_token),
    INDEX idx_shared_by (shared_by),
    INDEX idx_is_public (is_public),
    INDEX idx_expires_at (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='운동 기록 공유';

-- 6. 주간 리포트 테이블
CREATE TABLE IF NOT EXISTS weekly_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL COMMENT '사용자 ID',
    week_start DATE NOT NULL COMMENT '주 시작일 (월요일)',
    week_end DATE NOT NULL COMMENT '주 종료일 (일요일)',
    total_workouts INT DEFAULT 0 COMMENT '주간 총 운동 횟수',
    total_duration INT DEFAULT 0 COMMENT '주간 총 운동 시간',
    total_calories DECIMAL(8,2) DEFAULT 0 COMMENT '주간 총 소모 칼로리',
    most_frequent_exercise VARCHAR(100) DEFAULT NULL COMMENT '가장 많이 한 운동',
    achievement_rate DECIMAL(5,2) DEFAULT 0 COMMENT '목표 달성률 (%)',
    report_data JSON COMMENT '상세 리포트 데이터',
    is_sent BOOLEAN DEFAULT FALSE COMMENT '이메일 발송 여부',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '생성일',
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_week (user_id, week_start),
    INDEX idx_week_start (week_start),
    INDEX idx_is_sent (is_sent)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='주간 리포트';

-- ============================================
-- 뷰(Views) 생성
-- ============================================

-- 최근 운동 기록 뷰
CREATE OR REPLACE VIEW recent_workouts AS
SELECT 
    w.*,
    u.username,
    CASE 
        WHEN w.workout_date = CURDATE() THEN '오늘'
        WHEN w.workout_date = DATE_SUB(CURDATE(), INTERVAL 1 DAY) THEN '어제'
        WHEN w.workout_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) THEN CONCAT(DATEDIFF(CURDATE(), w.workout_date), '일 전')
        ELSE DATE_FORMAT(w.workout_date, '%m월 %d일')
    END as formatted_date,
    DATEDIFF(CURDATE(), w.workout_date) as days_ago
FROM workouts w
JOIN users u ON w.user_id = u.id
WHERE w.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
ORDER BY w.workout_date DESC, w.created_at DESC;

-- 사용자별 월간 통계 뷰
CREATE OR REPLACE VIEW monthly_user_stats AS
SELECT 
    u.id as user_id,
    u.username,
    YEAR(w.workout_date) as year,
    MONTH(w.workout_date) as month,
    COUNT(*) as total_workouts,
    SUM(w.duration_minutes) as total_duration,
    SUM(w.calories_burned) as total_calories,
    AVG(w.duration_minutes) as avg_duration,
    COUNT(CASE WHEN w.exercise_type = 'cardio' THEN 1 END) as cardio_count,
    COUNT(CASE WHEN w.exercise_type = 'strength' THEN 1 END) as strength_count,
    COUNT(CASE WHEN w.exercise_type = 'flexibility' THEN 1 END) as flexibility_count
FROM users u
LEFT JOIN workouts w ON u.id = w.user_id
WHERE u.is_active = TRUE
GROUP BY u.id, YEAR(w.workout_date), MONTH(w.workout_date)
ORDER BY u.id, year DESC, month DESC;

-- 공개된 운동 기록 뷰
CREATE OR REPLACE VIEW public_shared_workouts AS
SELECT 
    sw.id as share_id,
    sw.share_token,
    sw.share_title,
    sw.view_count,
    sw.created_at as shared_at,
    w.*,
    u.username as shared_by_username
FROM shared_workouts sw
JOIN workouts w ON sw.workout_id = w.id
JOIN users u ON sw.shared_by = u.id
WHERE sw.is_public = TRUE 
  AND (sw.expires_at IS NULL OR sw.expires_at > NOW())
ORDER BY sw.created_at DESC;

-- ============================================
-- 트리거(Triggers) 생성
-- ============================================

-- 기존 트리거 삭제 (있을 경우)
DROP TRIGGER IF EXISTS update_workout_stats_insert;
DROP TRIGGER IF EXISTS update_workout_stats_update;
DROP TRIGGER IF EXISTS update_workout_stats_delete;
DROP TRIGGER IF EXISTS increment_share_view_count;

-- 운동 기록 추가 시 통계 자동 업데이트
DELIMITER //
CREATE TRIGGER update_workout_stats_insert
AFTER INSERT ON workouts
FOR EACH ROW
BEGIN
    INSERT INTO workout_stats (
        user_id, 
        stat_date, 
        total_workouts, 
        total_duration, 
        total_calories,
        cardio_minutes,
        strength_minutes,
        flexibility_minutes
    )
    VALUES (
        NEW.user_id, 
        NEW.workout_date, 
        1, 
        NEW.duration_minutes, 
        IFNULL(NEW.calories_burned, 0),
        CASE WHEN NEW.exercise_type = 'cardio' THEN NEW.duration_minutes ELSE 0 END,
        CASE WHEN NEW.exercise_type = 'strength' THEN NEW.duration_minutes ELSE 0 END,
        CASE WHEN NEW.exercise_type = 'flexibility' THEN NEW.duration_minutes ELSE 0 END
    )
    ON DUPLICATE KEY UPDATE
        total_workouts = total_workouts + 1,
        total_duration = total_duration + NEW.duration_minutes,
        total_calories = total_calories + IFNULL(NEW.calories_burned, 0),
        cardio_minutes = cardio_minutes + CASE WHEN NEW.exercise_type = 'cardio' THEN NEW.duration_minutes ELSE 0 END,
        strength_minutes = strength_minutes + CASE WHEN NEW.exercise_type = 'strength' THEN NEW.duration_minutes ELSE 0 END,
        flexibility_minutes = flexibility_minutes + CASE WHEN NEW.exercise_type = 'flexibility' THEN NEW.duration_minutes ELSE 0 END,
        updated_at = CURRENT_TIMESTAMP;
END//
DELIMITER ;

-- 운동 기록 수정 시 통계 업데이트
DELIMITER //
CREATE TRIGGER update_workout_stats_update
AFTER UPDATE ON workouts
FOR EACH ROW
BEGIN
    -- 기존 통계에서 이전 값 제거
    UPDATE workout_stats SET
        total_workouts = total_workouts - 1,
        total_duration = total_duration - OLD.duration_minutes,
        total_calories = total_calories - IFNULL(OLD.calories_burned, 0),
        cardio_minutes = cardio_minutes - CASE WHEN OLD.exercise_type = 'cardio' THEN OLD.duration_minutes ELSE 0 END,
        strength_minutes = strength_minutes - CASE WHEN OLD.exercise_type = 'strength' THEN OLD.duration_minutes ELSE 0 END,
        flexibility_minutes = flexibility_minutes - CASE WHEN OLD.exercise_type = 'flexibility' THEN OLD.duration_minutes ELSE 0 END,
        updated_at = CURRENT_TIMESTAMP
    WHERE user_id = OLD.user_id AND stat_date = OLD.workout_date;
    
    -- 새로운 값으로 통계 업데이트
    INSERT INTO workout_stats (
        user_id, 
        stat_date, 
        total_workouts, 
        total_duration, 
        total_calories,
        cardio_minutes,
        strength_minutes,
        flexibility_minutes
    )
    VALUES (
        NEW.user_id, 
        NEW.workout_date, 
        1, 
        NEW.duration_minutes, 
        IFNULL(NEW.calories_burned, 0),
        CASE WHEN NEW.exercise_type = 'cardio' THEN NEW.duration_minutes ELSE 0 END,
        CASE WHEN NEW.exercise_type = 'strength' THEN NEW.duration_minutes ELSE 0 END,
        CASE WHEN NEW.exercise_type = 'flexibility' THEN NEW.duration_minutes ELSE 0 END
    )
    ON DUPLICATE KEY UPDATE
        total_workouts = total_workouts + 1,
        total_duration = total_duration + NEW.duration_minutes,
        total_calories = total_calories + IFNULL(NEW.calories_burned, 0),
        cardio_minutes = cardio_minutes + CASE WHEN NEW.exercise_type = 'cardio' THEN NEW.duration_minutes ELSE 0 END,
        strength_minutes = strength_minutes + CASE WHEN NEW.exercise_type = 'strength' THEN NEW.duration_minutes ELSE 0 END,
        flexibility_minutes = flexibility_minutes + CASE WHEN NEW.exercise_type = 'flexibility' THEN NEW.duration_minutes ELSE 0 END,
        updated_at = CURRENT_TIMESTAMP;
END//
DELIMITER ;

-- 운동 기록 삭제 시 통계 업데이트
DELIMITER //
CREATE TRIGGER update_workout_stats_delete
AFTER DELETE ON workouts
FOR EACH ROW
BEGIN
    UPDATE workout_stats SET
        total_workouts = GREATEST(0, total_workouts - 1),
        total_duration = GREATEST(0, total_duration - OLD.duration_minutes),
        total_calories = GREATEST(0, total_calories - IFNULL(OLD.calories_burned, 0)),
        cardio_minutes = GREATEST(0, cardio_minutes - CASE WHEN OLD.exercise_type = 'cardio' THEN OLD.duration_minutes ELSE 0 END),
        strength_minutes = GREATEST(0, strength_minutes - CASE WHEN OLD.exercise_type = 'strength' THEN OLD.duration_minutes ELSE 0 END),
        flexibility_minutes = GREATEST(0, flexibility_minutes - CASE WHEN OLD.exercise_type = 'flexibility' THEN OLD.duration_minutes ELSE 0 END),
        updated_at = CURRENT_TIMESTAMP
    WHERE user_id = OLD.user_id AND stat_date = OLD.workout_date;
    
    -- 통계가 0이 된 경우 레코드 삭제
    DELETE FROM workout_stats 
    WHERE user_id = OLD.user_id 
      AND stat_date = OLD.workout_date 
      AND total_workouts = 0;
END//
DELIMITER ;

-- ============================================
-- 인덱스 최적화
-- ============================================

-- 복합 인덱스 추가 (자주 사용되는 쿼리 패턴)
ALTER TABLE workouts ADD INDEX IF NOT EXISTS idx_user_type_date (user_id, exercise_type, workout_date);
ALTER TABLE workouts ADD INDEX IF NOT EXISTS idx_date_type (workout_date, exercise_type);
ALTER TABLE workout_stats ADD INDEX IF NOT EXISTS idx_user_date_range (user_id, stat_date);

-- 전문 검색 인덱스 (운동명 검색)
ALTER TABLE workouts ADD FULLTEXT INDEX IF NOT EXISTS ft_exercise_name (exercise_name);
ALTER TABLE workouts ADD FULLTEXT INDEX IF NOT EXISTS ft_notes (notes);

-- ============================================
-- 완료 메시지
-- ============================================

SELECT '✅ HealthCount 데이터베이스 스키마가 성공적으로 생성되었습니다!' as message;
SELECT '📊 6개의 테이블이 생성되었습니다 (users, workouts, user_goals, workout_stats, shared_workouts, weekly_reports)' as info;
SELECT '🔍 3개의 뷰가 생성되었습니다 (recent_workouts, monthly_user_stats, public_shared_workouts)' as info;
SELECT '⚡ 3개의 트리거가 생성되었습니다 (자동 통계 업데이트)' as info;

