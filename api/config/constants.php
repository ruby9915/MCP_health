<?php
/**
 * HealthCount Application Constants
 * 애플리케이션 전역 상수 정의
 */

// 애플리케이션 정보
define('APP_NAME', 'HealthCount');
define('APP_VERSION', '1.0.0');
define('APP_DESCRIPTION', '개인 운동 기록 관리 시스템');

// 환경 설정
define('ENVIRONMENT', $_SERVER['HTTP_HOST'] === 'localhost' ? 'development' : 'production');
define('DEBUG_MODE', ENVIRONMENT === 'development');

// 경로 설정
define('ROOT_PATH', dirname(dirname(__DIR__)));
define('API_PATH', ROOT_PATH . '/api');
define('ASSETS_PATH', ROOT_PATH . '/assets');
define('PAGES_PATH', ROOT_PATH . '/pages');
define('SQL_PATH', ROOT_PATH . '/sql');

// URL 설정 (dothome 환경에 맞게 수정)
define('BASE_URL', ENVIRONMENT === 'development' ? 'http://localhost/healthcount' : 'https://yourdomain.dothome.co.kr/healthcount');
define('API_URL', BASE_URL . '/api');
define('ASSETS_URL', BASE_URL . '/assets');

// 데이터베이스 설정
define('DB_CHARSET', 'utf8mb4');
define('DB_COLLATE', 'utf8mb4_unicode_ci');

// API 설정
define('API_VERSION', 'v1');
define('API_RATE_LIMIT', 1000); // 시간당 요청 제한
define('API_TIMEOUT', 30); // 초

// 보안 설정
define('PASSWORD_MIN_LENGTH', 8);
define('PASSWORD_MAX_LENGTH', 255);
define('USERNAME_MIN_LENGTH', 3);
define('USERNAME_MAX_LENGTH', 50);
define('SESSION_LIFETIME', 3600 * 24 * 7); // 7일

// JWT 설정 (향후 사용)
define('JWT_SECRET', 'your-secret-key-change-in-production');
define('JWT_ALGORITHM', 'HS256');
define('JWT_EXPIRATION', 3600 * 24); // 24시간

// 파일 업로드 설정
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10MB
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
define('UPLOAD_PATH', ROOT_PATH . '/uploads');

// 운동 관련 상수
define('EXERCISE_TYPES', [
    'cardio' => '유산소',
    'strength' => '근력',
    'flexibility' => '유연성'
]);

define('INTENSITY_LEVELS', [
    'low' => '낮음',
    'medium' => '보통', 
    'high' => '높음'
]);

define('MOOD_TYPES', [
    'great' => '최고',
    'good' => '좋음',
    'okay' => '보통',
    'tired' => '피곤'
]);

// 목표 유형
define('GOAL_TYPES', [
    'weekly_workouts' => '주간 운동 횟수',
    'weekly_duration' => '주간 운동 시간',
    'monthly_workouts' => '월간 운동 횟수',
    'monthly_duration' => '월간 운동 시간'
]);

// 데이터 제한
define('MAX_WORKOUT_DURATION', 600); // 최대 10시간
define('MAX_CALORIES_BURNED', 5000); // 최대 5000kcal
define('MAX_WORKOUTS_PER_DAY', 10);
define('MAX_NOTES_LENGTH', 1000);

// 통계 관련
define('STATS_CACHE_DURATION', 3600); // 1시간
define('CHART_MAX_POINTS', 100); // 차트 최대 데이터 포인트
define('RECENT_WORKOUTS_LIMIT', 10);

// 공유 관련
define('SHARE_TOKEN_LENGTH', 32);
define('MAX_SHARE_VIEWS', 10000);
define('DEFAULT_SHARE_EXPIRY_DAYS', 30);

// 리포트 관련
define('WEEKLY_REPORT_DAY', 1); // 월요일 (1=월요일, 7=일요일)
define('REPORT_GENERATION_HOUR', 6); // 오전 6시

// 에러 코드
define('ERROR_CODES', [
    // 일반 에러
    'UNKNOWN_ERROR' => 1000,
    'INVALID_REQUEST' => 1001,
    'MISSING_PARAMETER' => 1002,
    'INVALID_PARAMETER' => 1003,
    
    // 인증 에러
    'AUTHENTICATION_REQUIRED' => 2001,
    'INVALID_CREDENTIALS' => 2002,
    'TOKEN_EXPIRED' => 2003,
    'ACCESS_DENIED' => 2004,
    
    // 사용자 에러
    'USER_NOT_FOUND' => 3001,
    'USER_ALREADY_EXISTS' => 3002,
    'INVALID_USER_DATA' => 3003,
    'USER_INACTIVE' => 3004,
    
    // 운동 기록 에러
    'WORKOUT_NOT_FOUND' => 4001,
    'INVALID_WORKOUT_DATA' => 4002,
    'WORKOUT_LIMIT_EXCEEDED' => 4003,
    'DUPLICATE_WORKOUT' => 4004,
    
    // 데이터베이스 에러
    'DATABASE_ERROR' => 5001,
    'QUERY_FAILED' => 5002,
    'TRANSACTION_FAILED' => 5003,
    
    // 파일 에러
    'FILE_UPLOAD_ERROR' => 6001,
    'FILE_TOO_LARGE' => 6002,
    'INVALID_FILE_TYPE' => 6003,
    
    // 외부 서비스 에러
    'EMAIL_SEND_FAILED' => 7001,
    'EXTERNAL_API_ERROR' => 7002
]);

// HTTP 상태 코드
define('HTTP_STATUS', [
    'OK' => 200,
    'CREATED' => 201,
    'NO_CONTENT' => 204,
    'BAD_REQUEST' => 400,
    'UNAUTHORIZED' => 401,
    'FORBIDDEN' => 403,
    'NOT_FOUND' => 404,
    'METHOD_NOT_ALLOWED' => 405,
    'CONFLICT' => 409,
    'UNPROCESSABLE_ENTITY' => 422,
    'TOO_MANY_REQUESTS' => 429,
    'INTERNAL_SERVER_ERROR' => 500,
    'SERVICE_UNAVAILABLE' => 503
]);

// 로그 레벨
define('LOG_LEVELS', [
    'DEBUG' => 0,
    'INFO' => 1,
    'WARNING' => 2,
    'ERROR' => 3,
    'CRITICAL' => 4
]);

// 현재 로그 레벨 설정
define('CURRENT_LOG_LEVEL', DEBUG_MODE ? LOG_LEVELS['DEBUG'] : LOG_LEVELS['WARNING']);

// 캐시 설정
define('CACHE_ENABLED', !DEBUG_MODE);
define('CACHE_PREFIX', 'healthcount_');
define('CACHE_DEFAULT_TTL', 3600); // 1시간

// 이메일 설정 (향후 사용)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-app-password');
define('FROM_EMAIL', 'noreply@healthcount.com');
define('FROM_NAME', 'HealthCount');

// 페이지네이션 설정
define('DEFAULT_PAGE_SIZE', 20);
define('MAX_PAGE_SIZE', 100);

// 검색 설정
define('MIN_SEARCH_LENGTH', 2);
define('MAX_SEARCH_RESULTS', 50);

// 샘플 데이터 관리 (Phase 1.5에서 추가)
define('SAMPLE_DATA_ENABLED', DEBUG_MODE);
define('SAMPLE_USERS_COUNT', 5);
define('SAMPLE_WORKOUTS_PER_USER', 10);
define('SAMPLE_DATA_DATE_RANGE_DAYS', 90); // 90일간의 데이터

// 데이터 정리 설정
define('DATA_RETENTION_DAYS', 365); // 1년
define('CLEANUP_BATCH_SIZE', 1000);
define('AUTO_CLEANUP_ENABLED', true);

// 개발 도구 설정
define('PROFILING_ENABLED', DEBUG_MODE);
define('QUERY_LOG_ENABLED', DEBUG_MODE);
define('MEMORY_LIMIT_WARNING', '128M');

// 보안 헤더
define('SECURITY_HEADERS', [
    'X-Content-Type-Options' => 'nosniff',
    'X-Frame-Options' => 'DENY',
    'X-XSS-Protection' => '1; mode=block',
    'Referrer-Policy' => 'strict-origin-when-cross-origin'
]);

// CORS 설정
define('CORS_ALLOWED_ORIGINS', DEBUG_MODE ? ['*'] : ['https://yourdomain.dothome.co.kr']);
define('CORS_ALLOWED_METHODS', ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS']);
define('CORS_ALLOWED_HEADERS', ['Content-Type', 'Authorization', 'X-Requested-With']);

// 타임존 설정
define('DEFAULT_TIMEZONE', 'Asia/Seoul');
date_default_timezone_set(DEFAULT_TIMEZONE);

// 언어 설정
define('DEFAULT_LANGUAGE', 'ko');
define('SUPPORTED_LANGUAGES', ['ko', 'en']);

// 통화 설정
define('DEFAULT_CURRENCY', 'KRW');

// 단위 설정
define('DEFAULT_UNITS', [
    'weight' => 'kg',
    'distance' => 'km',
    'temperature' => 'celsius'
]);

/**
 * 환경별 설정 로드
 */
function loadEnvironmentConfig() {
    $env_file = API_PATH . '/config/.env';
    if (file_exists($env_file)) {
        $env_vars = parse_ini_file($env_file);
        foreach ($env_vars as $key => $value) {
            if (!defined($key)) {
                define($key, $value);
            }
        }
    }
}

/**
 * 디버그 정보 출력 (개발 환경에서만)
 */
function debugInfo($data, $label = 'DEBUG') {
    if (DEBUG_MODE) {
        error_log($label . ': ' . print_r($data, true));
    }
}

/**
 * 메모리 사용량 체크
 */
function checkMemoryUsage() {
    if (DEBUG_MODE) {
        $memory_usage = memory_get_usage(true);
        $memory_limit = ini_get('memory_limit');
        
        if ($memory_usage > (128 * 1024 * 1024)) { // 128MB
            error_log("High memory usage: " . formatBytes($memory_usage) . " / " . $memory_limit);
        }
    }
}

/**
 * 바이트를 읽기 쉬운 형태로 변환
 */
function formatBytes($bytes, $precision = 2) {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    
    for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
        $bytes /= 1024;
    }
    
    return round($bytes, $precision) . ' ' . $units[$i];
}

// 환경 설정 로드
loadEnvironmentConfig();

// 개발 환경에서 추가 설정
if (DEBUG_MODE) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(E_ERROR | E_WARNING | E_PARSE);
}
?>
