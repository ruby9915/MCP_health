<?php
/**
 * Session Manager
 * 세션 관리를 위한 유틸리티 클래스
 */

class Session {
    /**
     * 세션 시작
     */
    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * 세션에 값 저장
     * @param string $key 키
     * @param mixed $value 값
     */
    public static function set($key, $value) {
        self::start();
        $_SESSION[$key] = $value;
    }

    /**
     * 세션에서 값 가져오기
     * @param string $key 키
     * @param mixed $default 기본값
     * @return mixed 값
     */
    public static function get($key, $default = null) {
        self::start();
        return $_SESSION[$key] ?? $default;
    }

    /**
     * 세션 값 존재 여부 확인
     * @param string $key 키
     * @return bool 존재 여부
     */
    public static function has($key) {
        self::start();
        return isset($_SESSION[$key]);
    }

    /**
     * 세션에서 값 제거
     * @param string $key 키
     */
    public static function remove($key) {
        self::start();
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }

    /**
     * 세션 전체 삭제
     */
    public static function destroy() {
        self::start();
        session_unset();
        session_destroy();
    }

    /**
     * 로그인 처리
     * @param object $user 사용자 객체
     */
    public static function login($user) {
        self::set('user_id', $user->id);
        self::set('username', $user->username);
        self::set('email', $user->email);
        self::set('logged_in', true);
        
        // 세션 하이재킹 방지를 위한 세션 ID 재생성
        session_regenerate_id(true);
    }

    /**
     * 로그아웃 처리
     */
    public static function logout() {
        self::destroy();
    }

    /**
     * 로그인 상태 확인
     * @return bool 로그인 여부
     */
    public static function isLoggedIn() {
        return self::get('logged_in', false) === true;
    }

    /**
     * 현재 사용자 ID 가져오기
     * @return int|null 사용자 ID
     */
    public static function getUserId() {
        return self::get('user_id');
    }

    /**
     * 현재 사용자 정보 가져오기
     * @return array|null 사용자 정보
     */
    public static function getUser() {
        if (!self::isLoggedIn()) {
            return null;
        }

        return [
            'id' => self::get('user_id'),
            'username' => self::get('username'),
            'email' => self::get('email')
        ];
    }

    /**
     * 인증 필수 체크 (미들웨어)
     * 로그인하지 않은 경우 401 응답
     */
    public static function requireAuth() {
        if (!self::isLoggedIn()) {
            Response::unauthorized('로그인이 필요합니다.');
        }
    }
}

