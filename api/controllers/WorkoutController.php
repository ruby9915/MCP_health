<?php
/**
 * Workout Controller
 * 운동 기록 관련 API 엔드포인트
 */

require_once __DIR__ . '/../models/Workout.php';
require_once __DIR__ . '/../utils/Response.php';
require_once __DIR__ . '/../utils/Session.php';

class WorkoutController {
    private $db;
    private $workout;

    public function __construct($db) {
        $this->db = $db;
        $this->workout = new Workout($db);
    }

    /**
     * 운동 기록 생성
     * POST /api/workouts
     */
    public function create() {
        Session::requireAuth();
        
        $userId = Session::getUserId();
        $data = json_decode(file_get_contents("php://input"), true);

        // 입력값 검증
        $errors = $this->validateWorkoutData($data);
        if (!empty($errors)) {
            Response::validationError($errors);
        }

        // 운동 기록 생성
        $workoutId = $this->workout->create($userId, $data);

        if (!$workoutId) {
            Response::serverError('운동 기록 생성에 실패했습니다.');
        }

        // 생성된 운동 조회
        $newWorkout = $this->workout->findById($workoutId, $userId);

        Response::created([
            'workout' => $newWorkout
        ], '운동 기록이 저장되었습니다.');
    }

    /**
     * 운동 기록 목록 조회
     * GET /api/workouts
     */
    public function getList() {
        Session::requireAuth();
        
        $userId = Session::getUserId();
        
        // 쿼리 파라미터로 필터 설정
        $filters = [
            'exercise_type' => $_GET['exercise_type'] ?? null,
            'month' => $_GET['month'] ?? null,
            'start_date' => $_GET['start_date'] ?? null,
            'end_date' => $_GET['end_date'] ?? null,
            'sort_by' => $_GET['sort_by'] ?? 'workout_date',
            'sort_order' => $_GET['sort_order'] ?? 'DESC',
            'limit' => isset($_GET['limit']) ? (int)$_GET['limit'] : null,
            'offset' => isset($_GET['offset']) ? (int)$_GET['offset'] : 0
        ];

        // null 값 제거
        $filters = array_filter($filters, function($value) {
            return $value !== null;
        });

        $workouts = $this->workout->getAll($userId, $filters);

        Response::success([
            'workouts' => $workouts,
            'count' => count($workouts)
        ]);
    }

    /**
     * 특정 운동 기록 조회
     * GET /api/workouts/{id}
     */
    public function getById($id) {
        Session::requireAuth();
        
        $userId = Session::getUserId();
        $workout = $this->workout->findById($id, $userId);

        if (!$workout) {
            Response::notFound('운동 기록을 찾을 수 없습니다.');
        }

        Response::success([
            'workout' => $workout
        ]);
    }

    /**
     * 운동 기록 수정
     * PUT /api/workouts/{id}
     */
    public function update($id) {
        Session::requireAuth();
        
        $userId = Session::getUserId();
        $data = json_decode(file_get_contents("php://input"), true);

        // 운동 기록 존재 확인
        $existingWorkout = $this->workout->findById($id, $userId);
        if (!$existingWorkout) {
            Response::notFound('운동 기록을 찾을 수 없습니다.');
        }

        // 입력값 검증 (업데이트는 부분 수정 가능)
        $errors = $this->validateWorkoutData($data, false);
        if (!empty($errors)) {
            Response::validationError($errors);
        }

        // 업데이트 실행
        $result = $this->workout->update($id, $userId, $data);

        if (!$result) {
            Response::serverError('운동 기록 수정에 실패했습니다.');
        }

        // 수정된 운동 조회
        $updatedWorkout = $this->workout->findById($id, $userId);

        Response::updated([
            'workout' => $updatedWorkout
        ], '운동 기록이 수정되었습니다.');
    }

    /**
     * 운동 기록 삭제
     * DELETE /api/workouts/{id}
     */
    public function delete($id) {
        Session::requireAuth();
        
        $userId = Session::getUserId();

        // 운동 기록 존재 확인
        $workout = $this->workout->findById($id, $userId);
        if (!$workout) {
            Response::notFound('운동 기록을 찾을 수 없습니다.');
        }

        // 삭제 실행
        $result = $this->workout->delete($id, $userId);

        if (!$result) {
            Response::serverError('운동 기록 삭제에 실패했습니다.');
        }

        Response::deleted('운동 기록이 삭제되었습니다.');
    }

    /**
     * 운동 통계 조회
     * GET /api/workouts/stats
     */
    public function getStats() {
        Session::requireAuth();
        
        $userId = Session::getUserId();
        $period = $_GET['period'] ?? 'month'; // week, month, year, all

        $stats = $this->workout->getStats($userId, $period);

        Response::success([
            'stats' => $stats,
            'period' => $period
        ]);
    }

    /**
     * 진행상황 조회
     * GET /api/workouts/progress
     */
    public function getProgress() {
        Session::requireAuth();
        
        $userId = Session::getUserId();
        $exerciseType = $_GET['type'] ?? null;
        $months = isset($_GET['months']) ? (int)$_GET['months'] : 12;

        $progress = $this->workout->getProgress($userId, $exerciseType, $months);

        Response::success([
            'progress' => $progress,
            'exercise_type' => $exerciseType,
            'months' => $months
        ]);
    }

    /**
     * 개인 기록 (PR) 조회
     * GET /api/workouts/records
     */
    public function getRecords() {
        Session::requireAuth();
        
        $userId = Session::getUserId();
        $records = $this->workout->getPersonalRecords($userId);

        Response::success([
            'records' => $records
        ]);
    }

    /**
     * 운동 데이터 검증
     * @param array $data 검증할 데이터
     * @param bool $required 필수 입력 여부
     * @return array 에러 배열
     */
    private function validateWorkoutData($data, $required = true) {
        $errors = [];

        // 필수 필드 검증 (생성 시)
        if ($required) {
            if (empty($data['exercise_type'])) {
                $errors['exercise_type'] = '운동 종류를 선택해주세요.';
            }

            if (empty($data['exercise_name'])) {
                $errors['exercise_name'] = '운동명을 입력해주세요.';
            }

            if (empty($data['workout_date'])) {
                $errors['workout_date'] = '운동 날짜를 입력해주세요.';
            }

            if (empty($data['max_weight']) || $data['max_weight'] <= 0) {
                $errors['max_weight'] = '올바른 중량을 입력해주세요.';
            }

            if (empty($data['sets']) || $data['sets'] <= 0) {
                $errors['sets'] = '세트 수를 입력해주세요.';
            }

            if (empty($data['reps']) || $data['reps'] <= 0) {
                $errors['reps'] = '반복 횟수를 입력해주세요.';
            }

            if (empty($data['duration_minutes']) || $data['duration_minutes'] <= 0) {
                $errors['duration_minutes'] = '운동 시간을 입력해주세요.';
            }

            if (empty($data['intensity'])) {
                $errors['intensity'] = '강도를 선택해주세요.';
            }
        }

        // 선택적 필드 검증
        if (isset($data['exercise_type']) && !in_array($data['exercise_type'], ['deadlift', 'squat', 'benchpress'])) {
            $errors['exercise_type'] = '유효하지 않은 운동 종류입니다.';
        }

        if (isset($data['intensity']) && !in_array($data['intensity'], ['low', 'medium', 'high'])) {
            $errors['intensity'] = '유효하지 않은 강도입니다.';
        }

        if (isset($data['mood']) && !in_array($data['mood'], ['great', 'good', 'okay', 'tired'])) {
            $errors['mood'] = '유효하지 않은 기분입니다.';
        }

        if (isset($data['max_weight']) && (!is_numeric($data['max_weight']) || $data['max_weight'] <= 0)) {
            $errors['max_weight'] = '올바른 중량을 입력해주세요.';
        }

        if (isset($data['sets']) && (!is_numeric($data['sets']) || $data['sets'] <= 0)) {
            $errors['sets'] = '올바른 세트 수를 입력해주세요.';
        }

        if (isset($data['reps']) && (!is_numeric($data['reps']) || $data['reps'] <= 0)) {
            $errors['reps'] = '올바른 반복 횟수를 입력해주세요.';
        }

        if (isset($data['duration_minutes']) && (!is_numeric($data['duration_minutes']) || $data['duration_minutes'] <= 0)) {
            $errors['duration_minutes'] = '올바른 운동 시간을 입력해주세요.';
        }

        if (isset($data['calories_burned']) && $data['calories_burned'] !== null) {
            if (!is_numeric($data['calories_burned']) || $data['calories_burned'] < 0) {
                $errors['calories_burned'] = '올바른 칼로리를 입력해주세요.';
            }
        }

        return $errors;
    }
}

