<?php
/**
 * Response Helper
 * JSON 응답을 위한 유틸리티 클래스
 */

class Response {
    /**
     * 성공 응답
     * @param mixed $data 응답 데이터
     * @param string $message 메시지
     * @param int $statusCode HTTP 상태 코드
     */
    public static function success($data = null, $message = 'Success', $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        
        $response = [
            'success' => true,
            'message' => $message
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * 에러 응답
     * @param string $message 에러 메시지
     * @param int $statusCode HTTP 상태 코드
     * @param mixed $errors 상세 에러 정보
     */
    public static function error($message = 'Error', $statusCode = 400, $errors = null) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        
        $response = [
            'success' => false,
            'message' => $message
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * 검증 실패 응답
     * @param array $errors 검증 에러 배열
     */
    public static function validationError($errors) {
        self::error('입력값 검증에 실패했습니다.', 422, $errors);
    }

    /**
     * 인증 실패 응답
     * @param string $message 메시지
     */
    public static function unauthorized($message = '인증이 필요합니다.') {
        self::error($message, 401);
    }

    /**
     * 권한 없음 응답
     * @param string $message 메시지
     */
    public static function forbidden($message = '접근 권한이 없습니다.') {
        self::error($message, 403);
    }

    /**
     * 찾을 수 없음 응답
     * @param string $message 메시지
     */
    public static function notFound($message = '요청한 리소스를 찾을 수 없습니다.') {
        self::error($message, 404);
    }

    /**
     * 서버 에러 응답
     * @param string $message 메시지
     */
    public static function serverError($message = '서버 내부 오류가 발생했습니다.') {
        self::error($message, 500);
    }

    /**
     * 생성 성공 응답
     * @param mixed $data 생성된 데이터
     * @param string $message 메시지
     */
    public static function created($data = null, $message = '생성되었습니다.') {
        self::success($data, $message, 201);
    }

    /**
     * 업데이트 성공 응답
     * @param mixed $data 업데이트된 데이터
     * @param string $message 메시지
     */
    public static function updated($data = null, $message = '업데이트되었습니다.') {
        self::success($data, $message, 200);
    }

    /**
     * 삭제 성공 응답
     * @param string $message 메시지
     */
    public static function deleted($message = '삭제되었습니다.') {
        self::success(null, $message, 200);
    }
}

