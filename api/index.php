<?php
/**
 * API Router
 * 모든 API 요청을 라우팅
 */

// CORS 설정
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// OPTIONS 요청 처리 (CORS preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// 에러 리포팅
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// PHP 설정 (닷홈 호환)
@ini_set('upload_max_filesize', '10M');
@ini_set('post_max_size', '10M');
@ini_set('max_execution_time', '300');
@ini_set('max_input_time', '300');

// 오토로더
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/models/' . $class . '.php',
        __DIR__ . '/controllers/' . $class . '.php',
        __DIR__ . '/utils/' . $class . '.php',
        __DIR__ . '/config/' . $class . '.php'
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// 필수 파일 require
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/utils/Response.php';
require_once __DIR__ . '/utils/Session.php';

// 데이터베이스 연결
try {
    $database = new Database();
    $db = $database->getConnection();
} catch (Exception $e) {
    Response::serverError('데이터베이스 연결에 실패했습니다.');
}

// 세션 시작
Session::start();

// URL 파싱
$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

// API 베이스 경로 동적 감지
$scriptName = dirname($_SERVER['SCRIPT_NAME']);
$basePath = $scriptName; // 자동으로 /api 또는 /healthcount/api 감지

// 경로 파싱
$parsedUrl = parse_url($requestUri, PHP_URL_PATH);
$path = str_replace($basePath, '', $parsedUrl);
$path = trim($path, '/');

// 라우트 분리
$segments = explode('/', $path);
$resource = $segments[0] ?? '';
$id = $segments[1] ?? null;
$action = $segments[2] ?? null;

// 에러 핸들링
try {
    // 라우팅
    switch ($resource) {
        case 'users':
            require_once __DIR__ . '/controllers/UserController.php';
            $controller = new UserController($db);
            
            switch ($requestMethod) {
                case 'POST':
                    if ($id === 'register') {
                        $controller->register();
                    } elseif ($id === 'login') {
                        $controller->login();
                    } elseif ($id === 'logout') {
                        $controller->logout();
                    } else {
                        Response::notFound();
                    }
                    break;

                case 'GET':
                    if ($id === 'me') {
                        $controller->getCurrentUser();
                    } else {
                        Response::notFound();
                    }
                    break;

                case 'PUT':
                    if ($id === 'profile') {
                        $controller->updateProfile();
                    } else {
                        Response::notFound();
                    }
                    break;

                case 'DELETE':
                    if ($id === 'me') {
                        $controller->deleteAccount();
                    } else {
                        Response::notFound();
                    }
                    break;

                default:
                    Response::error('지원하지 않는 HTTP 메서드입니다.', 405);
            }
            break;

        case 'workouts':
            require_once __DIR__ . '/controllers/WorkoutController.php';
            $controller = new WorkoutController($db);
            
            switch ($requestMethod) {
                case 'POST':
                    $controller->create();
                    break;

                case 'GET':
                    if ($id === 'stats') {
                        $controller->getStats();
                    } elseif ($id === 'progress') {
                        $controller->getProgress();
                    } elseif ($id === 'records') {
                        $controller->getRecords();
                    } elseif ($id && is_numeric($id)) {
                        $controller->getById($id);
                    } else {
                        $controller->getList();
                    }
                    break;

                case 'PUT':
                    if ($id && is_numeric($id)) {
                        $controller->update($id);
                    } else {
                        Response::notFound();
                    }
                    break;

                case 'DELETE':
                    if ($id && is_numeric($id)) {
                        $controller->delete($id);
                    } else {
                        Response::notFound();
                    }
                    break;

                default:
                    Response::error('지원하지 않는 HTTP 메서드입니다.', 405);
            }
            break;

        case '':
            // API 정보 반환
            Response::success([
                'name' => 'HealthCount API',
                'version' => '1.0.0',
                'endpoints' => [
                    'users' => [
                        'POST /api/users/register' => '회원가입',
                        'POST /api/users/login' => '로그인',
                        'POST /api/users/logout' => '로그아웃',
                        'GET /api/users/me' => '현재 사용자 정보',
                        'PUT /api/users/profile' => '프로필 수정',
                        'DELETE /api/users/me' => '계정 삭제'
                    ],
                    'workouts' => [
                        'POST /api/workouts' => '운동 기록 생성',
                        'GET /api/workouts' => '운동 기록 목록',
                        'GET /api/workouts/{id}' => '특정 운동 기록',
                        'PUT /api/workouts/{id}' => '운동 기록 수정',
                        'DELETE /api/workouts/{id}' => '운동 기록 삭제',
                        'GET /api/workouts/stats' => '운동 통계',
                        'GET /api/workouts/progress' => '진행상황',
                        'GET /api/workouts/records' => '개인 기록'
                    ]
                ]
            ], 'HealthCount API v1.0');
            break;

        default:
            Response::notFound('요청한 리소스를 찾을 수 없습니다.');
    }

} catch (PDOException $e) {
    error_log('Database Error: ' . $e->getMessage());
    Response::serverError('데이터베이스 오류가 발생했습니다.');
} catch (Exception $e) {
    error_log('Error: ' . $e->getMessage());
    Response::serverError('서버 오류가 발생했습니다.');
}

