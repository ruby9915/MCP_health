<?php
/**
 * Workout Model
 * 운동 기록 관련 데이터베이스 작업
 */

class Workout {
    private $conn;
    private $table = 'workouts';

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * 운동 기록 생성
     * @param int $userId 사용자 ID
     * @param array $data 운동 데이터
     * @return int|false 생성된 운동 ID 또는 false
     */
    public function create($userId, $data) {
        $query = "INSERT INTO " . $this->table . " 
                  (user_id, exercise_type, exercise_name, workout_date, max_weight, 
                   sets, reps, duration_minutes, intensity, calories_burned, mood, is_pr, notes) 
                  VALUES 
                  (:user_id, :exercise_type, :exercise_name, :workout_date, :max_weight, 
                   :sets, :reps, :duration_minutes, :intensity, :calories_burned, :mood, :is_pr, :notes)";

        $stmt = $this->conn->prepare($query);

        // 데이터 정제 및 바인딩
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':exercise_type', $data['exercise_type']);
        $stmt->bindParam(':exercise_name', $data['exercise_name']);
        $stmt->bindParam(':workout_date', $data['workout_date']);
        $stmt->bindParam(':max_weight', $data['max_weight']);
        $stmt->bindParam(':sets', $data['sets']);
        $stmt->bindParam(':reps', $data['reps']);
        $stmt->bindParam(':duration_minutes', $data['duration_minutes']);
        $stmt->bindParam(':intensity', $data['intensity']);
        
        $calories = $data['calories_burned'] ?? null;
        $stmt->bindParam(':calories_burned', $calories);
        
        $mood = $data['mood'] ?? null;
        $stmt->bindParam(':mood', $mood);
        
        $isPr = isset($data['is_pr']) ? 1 : 0;
        $stmt->bindParam(':is_pr', $isPr);
        
        $notes = $data['notes'] ?? null;
        $stmt->bindParam(':notes', $notes);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }

        return false;
    }

    /**
     * 사용자의 모든 운동 기록 조회
     * @param int $userId 사용자 ID
     * @param array $filters 필터 조건
     * @return array 운동 기록 배열
     */
    public function getAll($userId, $filters = []) {
        $query = "SELECT * FROM " . $this->table . " WHERE user_id = :user_id";
        $params = [':user_id' => $userId];

        // 필터 적용
        if (!empty($filters['exercise_type'])) {
            $query .= " AND exercise_type = :exercise_type";
            $params[':exercise_type'] = $filters['exercise_type'];
        }

        if (!empty($filters['start_date'])) {
            $query .= " AND workout_date >= :start_date";
            $params[':start_date'] = $filters['start_date'];
        }

        if (!empty($filters['end_date'])) {
            $query .= " AND workout_date <= :end_date";
            $params[':end_date'] = $filters['end_date'];
        }

        if (!empty($filters['month'])) {
            $query .= " AND DATE_FORMAT(workout_date, '%Y-%m') = :month";
            $params[':month'] = $filters['month'];
        }

        // 정렬
        $sortBy = $filters['sort_by'] ?? 'workout_date';
        $sortOrder = $filters['sort_order'] ?? 'DESC';
        $query .= " ORDER BY $sortBy $sortOrder";

        // 페이지네이션
        if (isset($filters['limit'])) {
            $query .= " LIMIT :limit";
            $offset = $filters['offset'] ?? 0;
            if ($offset > 0) {
                $query .= " OFFSET :offset";
            }
        }

        $stmt = $this->conn->prepare($query);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        if (isset($filters['limit'])) {
            $stmt->bindValue(':limit', (int)$filters['limit'], PDO::PARAM_INT);
            if (isset($filters['offset']) && $filters['offset'] > 0) {
                $stmt->bindValue(':offset', (int)$filters['offset'], PDO::PARAM_INT);
            }
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * ID로 운동 기록 조회
     * @param int $id 운동 ID
     * @param int $userId 사용자 ID
     * @return object|false 운동 객체 또는 false
     */
    public function findById($id, $userId) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE id = :id AND user_id = :user_id 
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    /**
     * 운동 기록 수정
     * @param int $id 운동 ID
     * @param int $userId 사용자 ID
     * @param array $data 수정할 데이터
     * @return bool 성공 여부
     */
    public function update($id, $userId, $data) {
        $fields = [];
        $params = [':id' => $id, ':user_id' => $userId];

        // 수정 가능한 필드만 처리
        $allowedFields = [
            'exercise_type', 'exercise_name', 'workout_date', 'max_weight',
            'sets', 'reps', 'duration_minutes', 'intensity', 'calories_burned',
            'mood', 'is_pr', 'notes'
        ];

        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $fields[] = "$field = :$field";
                $params[":$field"] = $data[$field];
            }
        }

        if (empty($fields)) {
            return false;
        }

        $query = "UPDATE " . $this->table . " 
                  SET " . implode(', ', $fields) . ", updated_at = CURRENT_TIMESTAMP 
                  WHERE id = :id AND user_id = :user_id";

        $stmt = $this->conn->prepare($query);
        return $stmt->execute($params);
    }

    /**
     * 운동 기록 삭제
     * @param int $id 운동 ID
     * @param int $userId 사용자 ID
     * @return bool 성공 여부
     */
    public function delete($id, $userId) {
        $query = "DELETE FROM " . $this->table . " 
                  WHERE id = :id AND user_id = :user_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':user_id', $userId);
        
        return $stmt->execute();
    }

    /**
     * 운동 통계 조회
     * @param int $userId 사용자 ID
     * @param string $period 기간 (week, month, year, all)
     * @return object 통계 정보
     */
    public function getStats($userId, $period = 'month') {
        $dateCondition = $this->getDateCondition($period);
        
        $query = "SELECT 
                    COUNT(*) as total_workouts,
                    SUM(duration_minutes) as total_minutes,
                    SUM(max_weight * sets * reps) as total_volume,
                    COUNT(CASE WHEN is_pr = 1 THEN 1 END) as total_prs,
                    AVG(max_weight) as avg_weight,
                    exercise_type,
                    COUNT(*) as type_count
                  FROM " . $this->table . "
                  WHERE user_id = :user_id $dateCondition
                  GROUP BY user_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

        $mainStats = $stmt->fetch(PDO::FETCH_OBJ);

        // 운동 종류별 통계
        $query2 = "SELECT 
                    exercise_type,
                    COUNT(*) as count,
                    SUM(max_weight * sets * reps) as volume
                   FROM " . $this->table . "
                   WHERE user_id = :user_id $dateCondition
                   GROUP BY exercise_type";

        $stmt2 = $this->conn->prepare($query2);
        $stmt2->bindParam(':user_id', $userId);
        $stmt2->execute();

        $typeStats = $stmt2->fetchAll(PDO::FETCH_OBJ);

        return [
            'summary' => $mainStats ?: (object)[
                'total_workouts' => 0,
                'total_minutes' => 0,
                'total_volume' => 0,
                'total_prs' => 0
            ],
            'by_type' => $typeStats
        ];
    }

    /**
     * 진행상황 조회 (중량 변화 추이)
     * @param int $userId 사용자 ID
     * @param string $exerciseType 운동 종류
     * @param int $months 조회할 개월 수
     * @return array 진행상황 데이터
     */
    public function getProgress($userId, $exerciseType = null, $months = 12) {
        $query = "SELECT 
                    DATE_FORMAT(workout_date, '%Y-%m') as month,
                    exercise_type,
                    MAX(max_weight) as max_weight,
                    AVG(max_weight) as avg_weight,
                    COUNT(*) as workout_count
                  FROM " . $this->table . "
                  WHERE user_id = :user_id 
                    AND workout_date >= DATE_SUB(CURDATE(), INTERVAL :months MONTH)";

        if ($exerciseType) {
            $query .= " AND exercise_type = :exercise_type";
        }

        $query .= " GROUP BY month, exercise_type ORDER BY month ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':months', $months, PDO::PARAM_INT);
        
        if ($exerciseType) {
            $stmt->bindParam(':exercise_type', $exerciseType);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * 개인 기록 (PR) 조회
     * @param int $userId 사용자 ID
     * @return array PR 정보
     */
    public function getPersonalRecords($userId) {
        $query = "SELECT 
                    exercise_type,
                    MAX(max_weight) as pr_weight,
                    workout_date as pr_date
                  FROM " . $this->table . "
                  WHERE user_id = :user_id
                  GROUP BY exercise_type";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * 기간 조건 생성
     * @param string $period 기간
     * @return string SQL 조건
     */
    private function getDateCondition($period) {
        switch ($period) {
            case 'week':
                return "AND workout_date >= DATE_SUB(CURDATE(), INTERVAL 1 WEEK)";
            case 'month':
                return "AND workout_date >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)";
            case 'year':
                return "AND workout_date >= DATE_SUB(CURDATE(), INTERVAL 1 YEAR)";
            default:
                return "";
        }
    }
}

