# 🚨 "Failed to fetch" 에러 완벽 해결 가이드

## 📋 에러 증상

```json
{
  "status": 0,
  "data": {
    "success": false,
    "message": "Failed to fetch"
  }
}
```

**의미:** JavaScript가 PHP API 서버에 연결할 수 없음

---

## 🔍 원인 분석

### 1️⃣ **데이터베이스 이름 불일치**
```
Database.php: healthcount_dev
phpMyAdmin:   healthcount

→ 이름이 달라서 연결 실패!
```

### 2️⃣ **프로젝트가 XAMPP htdocs에 없음**
```
현재 위치: C:\MCP_health\
필요 위치: C:\xampp\htdocs\MCP_health\

→ Apache가 파일을 찾을 수 없음!
```

### 3️⃣ **API 경로 문제**
```javascript
const API_BASE = 'api';  // ← 상대 경로

http://localhost/test-api.html에서 실행하면:
http://localhost/api/users/register ← 404!
```

---

## ✅ 해결 방법 (3단계)

### **Step 1: 데이터베이스 이름 수정**

**방법 A: Database.php 수정 (빠름! ⚡)**

`api/config/Database.php` 파일 열기:

**변경 전:**
```php
if ($this->is_development) {
    $this->host = 'localhost';
    $this->db_name = 'healthcount_dev';  // ← 이거
    $this->username = 'root';
    $this->password = '';
}
```

**변경 후:**
```php
if ($this->is_development) {
    $this->host = 'localhost';
    $this->db_name = 'healthcount';  // ← healthcount로 변경!
    $this->username = 'root';
    $this->password = '';
}
```

**저장!** ✅

---

**방법 B: phpMyAdmin에서 DB 이름 변경 (정석)**

1. phpMyAdmin 접속: `http://localhost/phpmyadmin`
2. 왼쪽에서 `healthcount` 선택
3. 상단 `작업(Operations)` 탭 클릭
4. "데이터베이스 이름 변경" 섹션
5. 새 이름: `healthcount_dev`
6. 실행

---

### **Step 2: 프로젝트를 XAMPP htdocs로 이동**

**현재 상황:**
```
C:\MCP_health\        ← 현재 위치
C:\xampp\htdocs\      ← Apache가 보는 위치
```

**방법 A: 전체 폴더 이동 (권장! ✅)**

```powershell
# PowerShell에서 실행:

# 1. 관리자 권한으로 PowerShell 실행
# (Windows키 + X → "Windows PowerShell(관리자)")

# 2. 폴더 복사
Copy-Item -Path "C:\MCP_health" -Destination "C:\xampp\htdocs\healthcount" -Recurse

# 3. 확인
dir C:\xampp\htdocs\healthcount
```

**결과:**
```
C:\xampp\htdocs\healthcount\
  ├─ api\
  ├─ assets\
  ├─ pages\
  ├─ sql\
  ├─ index.html
  └─ test-api.html
```

---

**방법 B: 심볼릭 링크 생성 (고급)**

```powershell
# 관리자 권한 PowerShell:
New-Item -ItemType SymbolicLink -Path "C:\xampp\htdocs\healthcount" -Target "C:\MCP_health"
```

이렇게 하면 원본 폴더는 그대로 두고 링크만 생성됨!

---

**방법 C: XAMPP Virtual Host 설정 (전문가)**

이 방법은 복잡하므로 나중에 필요하면 물어보세요!

---

### **Step 3: 접속 URL 변경**

**이동 후 새로운 URL:**

```
메인 페이지:
http://localhost/healthcount/

API 테스트:
http://localhost/healthcount/test-api.html

회원가입:
http://localhost/healthcount/pages/register.html

운동 입력:
http://localhost/healthcount/pages/workout-input.html
```

---

## 🧪 **테스트 순서**

### **1단계: XAMPP 확인**

```
XAMPP Control Panel 열기:
- Apache: 초록색 Running ✅
- MySQL:  초록색 Running ✅

둘 다 초록색이어야 함!
```

### **2단계: 파일 위치 확인**

```
Windows 탐색기에서:
C:\xampp\htdocs\healthcount\

폴더와 파일들 보이는지 확인
```

### **3단계: phpMyAdmin 확인**

```
http://localhost/phpmyadmin

왼쪽에서 healthcount (또는 healthcount_dev) 확인
users, workouts 등 6개 테이블 있는지 확인
```

### **4단계: API 정보 확인**

```
브라우저 주소창:
http://localhost/healthcount/api/

결과:
{
  "success": true,
  "message": "HealthCount API v1.0",
  "endpoints": { ... }
}

이렇게 나오면 성공! ✅
```

### **5단계: test-api.html 실행**

```
브라우저 주소창:
http://localhost/healthcount/test-api.html

1. "API 정보 확인" 버튼 클릭
   → 성공 메시지 보여야 함

2. "회원가입 테스트" 버튼 클릭
   → "회원가입 성공" 메시지

3. "로그인 테스트" 버튼 클릭
   → "로그인 성공" 메시지
```

---

## 🔧 **추가 수정 (선택사항)**

### **test-api.html 경로 절대 경로로 변경**

`test-api.html` 파일 열기:

**변경 전 (184줄):**
```javascript
const API_BASE = 'api';
```

**변경 후:**
```javascript
const API_BASE = '/healthcount/api';  // ← 절대 경로로 변경
```

**이유:**
- 어느 페이지에서든 같은 경로 사용 가능
- 상대 경로 문제 해결

---

## ❌ **여전히 에러가 나면?**

### **에러 1: "Access Denied"**

```json
{
  "success": false,
  "message": "Access denied for user 'root'@'localhost'"
}
```

**해결:**
```php
// Database.php에서:
$this->password = '';  // 비어있어야 함 (XAMPP 기본)
```

---

### **에러 2: "Unknown database"**

```json
{
  "success": false,
  "message": "Unknown database 'healthcount'"
}
```

**해결:**
```
1. phpMyAdmin 접속
2. healthcount 데이터베이스가 있는지 확인
3. 없으면 다시 생성:
   - "New" 클릭
   - 이름: healthcount
   - "만들기"
   - schema.sql 실행
```

---

### **에러 3: "404 Not Found"**

```
The requested URL /healthcount/api/users/register was not found
```

**해결:**
```
1. .htaccess 파일 확인:
   C:\xampp\htdocs\healthcount\.htaccess
   C:\xampp\htdocs\healthcount\api\.htaccess

2. Apache mod_rewrite 활성화:
   C:\xampp\apache\conf\httpd.conf 열기
   찾기: LoadModule rewrite_module
   주석 제거 (앞에 # 삭제)
   Apache 재시작
```

---

### **에러 4: "CORS Error"**

```
Access to fetch at 'http://localhost/api/users/register' from origin 'http://localhost' has been blocked by CORS policy
```

**해결:**
```php
// api/index.php 맨 위에 추가:
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
```

---

### **에러 5: "Cannot read properties of null"**

```javascript
TypeError: Cannot read properties of null
```

**해결:**
```
브라우저 개발자 도구 열기 (F12)
→ Console 탭
→ 정확한 에러 메시지 확인
→ 해당 줄 번호에서 문제 파악
```

---

## 🐛 **디버깅 팁**

### **1. 브라우저 개발자 도구 사용**

```
F12 누르기
→ Network 탭
→ "API 정보 확인" 버튼 클릭
→ 실패한 요청 클릭
→ Headers, Response 확인

확인할 것:
- Request URL: 올바른 경로인가?
- Status Code: 200(성공), 404(없음), 500(서버 에러)
- Response: 에러 메시지 확인
```

### **2. PHP 에러 확인**

```
C:\xampp\apache\logs\error.log

메모장으로 열기
맨 아래로 스크롤
최근 에러 메시지 확인
```

### **3. Apache 에러 확인**

```
C:\xampp\apache\logs\access.log

API 요청이 기록되는지 확인
404, 500 에러 있는지 확인
```

### **4. MySQL 연결 테스트**

새 파일 생성: `C:\xampp\htdocs\healthcount\test-db.php`

```php
<?php
$host = 'localhost';
$dbname = 'healthcount';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    echo "✅ 데이터베이스 연결 성공!<br>";
    echo "데이터베이스: $dbname<br>";
    
    // 테이블 목록 확인
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "테이블 수: " . count($tables) . "<br>";
    echo "테이블 목록: " . implode(', ', $tables);
    
} catch(PDOException $e) {
    echo "❌ 연결 실패: " . $e->getMessage();
}
?>
```

브라우저에서 접속:
```
http://localhost/healthcount/test-db.php
```

성공하면:
```
✅ 데이터베이스 연결 성공!
데이터베이스: healthcount
테이블 수: 6
테이블 목록: users, workouts, user_goals, workout_stats, shared_workouts, weekly_reports
```

---

## 📝 **체크리스트**

### **모두 체크하세요:**

```
환경 설정:
□ XAMPP Apache 실행 중 (초록색)
□ XAMPP MySQL 실행 중 (초록색)
□ phpMyAdmin 접속 가능 (http://localhost/phpmyadmin)

데이터베이스:
□ healthcount 데이터베이스 존재
□ 6개 테이블 모두 생성됨 (users, workouts, ...)
□ Database.php의 $db_name과 일치

파일 위치:
□ C:\xampp\htdocs\healthcount\ 폴더 존재
□ api\ 폴더 안에 PHP 파일들 있음
□ .htaccess 파일 2개 있음 (루트, api 폴더)

API 테스트:
□ http://localhost/healthcount/api/ 접속 가능
□ JSON 응답 받음 (HTML 아님!)
□ test-api.html에서 "API 정보" 버튼 작동

최종 테스트:
□ 회원가입 성공
□ 로그인 성공
□ 내 정보 조회 성공
□ 운동 기록 생성 성공
```

---

## 🎯 **빠른 해결 (TL;DR)**

```powershell
# 1. Database.php 수정
# $this->db_name = 'healthcount'; 로 변경

# 2. 폴더 복사 (관리자 PowerShell)
Copy-Item -Path "C:\MCP_health" -Destination "C:\xampp\htdocs\healthcount" -Recurse

# 3. 브라우저 접속
http://localhost/healthcount/test-api.html

# 4. 테스트!
```

---

**이제 "Failed to fetch" 에러가 해결되어야 합니다!** 🎉

**문제가 계속되면 구체적인 에러 메시지를 알려주세요!** 💪

