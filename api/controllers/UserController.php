<?php
/**
 * User Controller
 * 사용자 관련 API 엔드포인트
 */

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../utils/Response.php';
require_once __DIR__ . '/../utils/Session.php';

class UserController {
    private $db;
    private $user;

    public function __construct($db) {
        $this->db = $db;
        $this->user = new User($db);
    }

    /**
     * 회원가입
     * POST /api/users/register
     */
    public function register() {
        $data = json_decode(file_get_contents("php://input"), true);

        // 입력값 검증
        $errors = $this->validateRegisterData($data);
        if (!empty($errors)) {
            Response::validationError($errors);
        }

        // 사용자 생성
        $userId = $this->user->create([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => $data['password']
        ]);

        if (!$userId) {
            Response::error('이미 사용 중인 이메일 또는 사용자명입니다.', 409);
        }

        // 생성된 사용자 조회
        $newUser = $this->user->findById($userId);

        Response::created([
            'user' => $newUser
        ], '회원가입이 완료되었습니다.');
    }

    /**
     * 로그인
     * POST /api/users/login
     */
    public function login() {
        $data = json_decode(file_get_contents("php://input"), true);

        // 입력값 검증
        if (empty($data['email']) || empty($data['password'])) {
            Response::validationError([
                'email' => '이메일을 입력해주세요.',
                'password' => '비밀번호를 입력해주세요.'
            ]);
        }

        // 로그인 시도
        $user = $this->user->login($data['email'], $data['password']);

        if (!$user) {
            Response::error('이메일 또는 비밀번호가 올바르지 않습니다.', 401);
        }

        // 세션 생성
        Session::login($user);

        Response::success([
            'user' => $user
        ], '로그인되었습니다.');
    }

    /**
     * 로그아웃
     * POST /api/users/logout
     */
    public function logout() {
        Session::requireAuth();
        Session::logout();
        Response::success(null, '로그아웃되었습니다.');
    }

    /**
     * 현재 사용자 정보 조회
     * GET /api/users/me
     */
    public function getCurrentUser() {
        Session::requireAuth();
        
        $userId = Session::getUserId();
        $user = $this->user->findById($userId);

        if (!$user) {
            Response::notFound('사용자를 찾을 수 없습니다.');
        }

        // 통계 정보 추가
        $stats = $this->user->getStats($userId);

        Response::success([
            'user' => $user,
            'stats' => $stats
        ]);
    }

    /**
     * 프로필 업데이트
     * PUT /api/users/profile
     */
    public function updateProfile() {
        Session::requireAuth();
        
        $userId = Session::getUserId();
        $data = json_decode(file_get_contents("php://input"), true);

        // 입력값 검증
        $errors = $this->validateUpdateData($data);
        if (!empty($errors)) {
            Response::validationError($errors);
        }

        // 업데이트할 데이터 준비
        $updateData = [];
        if (isset($data['username'])) {
            $updateData['username'] = $data['username'];
        }
        if (isset($data['email'])) {
            $updateData['email'] = $data['email'];
        }
        if (isset($data['password']) && !empty($data['password'])) {
            $updateData['password'] = $data['password'];
        }

        // 업데이트 실행
        $result = $this->user->update($userId, $updateData);

        if (!$result) {
            Response::error('프로필 업데이트에 실패했습니다. 이미 사용 중인 정보일 수 있습니다.', 409);
        }

        // 세션 정보 업데이트
        if (isset($updateData['username'])) {
            Session::set('username', $updateData['username']);
        }
        if (isset($updateData['email'])) {
            Session::set('email', $updateData['email']);
        }

        // 업데이트된 사용자 정보 조회
        $updatedUser = $this->user->findById($userId);

        Response::updated([
            'user' => $updatedUser
        ], '프로필이 업데이트되었습니다.');
    }

    /**
     * 사용자 삭제 (계정 탈퇴)
     * DELETE /api/users/me
     */
    public function deleteAccount() {
        Session::requireAuth();
        
        $userId = Session::getUserId();
        $result = $this->user->delete($userId);

        if (!$result) {
            Response::serverError('계정 삭제에 실패했습니다.');
        }

        Session::logout();
        Response::deleted('계정이 삭제되었습니다.');
    }

    /**
     * 회원가입 데이터 검증
     * @param array $data 검증할 데이터
     * @return array 에러 배열
     */
    private function validateRegisterData($data) {
        $errors = [];

        // 사용자명 검증
        if (empty($data['username'])) {
            $errors['username'] = '사용자명을 입력해주세요.';
        } elseif (strlen($data['username']) < 2) {
            $errors['username'] = '사용자명은 최소 2자 이상이어야 합니다.';
        } elseif (strlen($data['username']) > 50) {
            $errors['username'] = '사용자명은 최대 50자까지 가능합니다.';
        }

        // 이메일 검증
        if (empty($data['email'])) {
            $errors['email'] = '이메일을 입력해주세요.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = '올바른 이메일 형식이 아닙니다.';
        }

        // 비밀번호 검증
        if (empty($data['password'])) {
            $errors['password'] = '비밀번호를 입력해주세요.';
        } elseif (strlen($data['password']) < 8) {
            $errors['password'] = '비밀번호는 최소 8자 이상이어야 합니다.';
        } elseif (!preg_match('/[a-zA-Z]/', $data['password']) || !preg_match('/[0-9]/', $data['password'])) {
            $errors['password'] = '비밀번호는 영문과 숫자를 포함해야 합니다.';
        }

        // 비밀번호 확인 검증
        if (isset($data['password_confirm']) && $data['password'] !== $data['password_confirm']) {
            $errors['password_confirm'] = '비밀번호가 일치하지 않습니다.';
        }

        return $errors;
    }

    /**
     * 업데이트 데이터 검증
     * @param array $data 검증할 데이터
     * @return array 에러 배열
     */
    private function validateUpdateData($data) {
        $errors = [];

        // 사용자명 검증 (있는 경우만)
        if (isset($data['username'])) {
            if (strlen($data['username']) < 2) {
                $errors['username'] = '사용자명은 최소 2자 이상이어야 합니다.';
            } elseif (strlen($data['username']) > 50) {
                $errors['username'] = '사용자명은 최대 50자까지 가능합니다.';
            }
        }

        // 이메일 검증 (있는 경우만)
        if (isset($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = '올바른 이메일 형식이 아닙니다.';
        }

        // 새 비밀번호 검증 (있는 경우만)
        if (isset($data['password']) && !empty($data['password'])) {
            if (strlen($data['password']) < 8) {
                $errors['password'] = '비밀번호는 최소 8자 이상이어야 합니다.';
            } elseif (!preg_match('/[a-zA-Z]/', $data['password']) || !preg_match('/[0-9]/', $data['password'])) {
                $errors['password'] = '비밀번호는 영문과 숫자를 포함해야 합니다.';
            }
        }

        return $errors;
    }
}

