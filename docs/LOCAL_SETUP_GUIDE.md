# 🛠️ HealthCount 로컬 개발 환경 구축 가이드

**최종 업데이트**: 2024년 10월 2일

---

## 📋 목차

1. [필요한 소프트웨어](#1-필요한-소프트웨어)
2. [XAMPP 설치 및 설정](#2-xampp-설치-및-설정)
3. [데이터베이스 생성](#3-데이터베이스-생성)
4. [프로젝트 파일 설정](#4-프로젝트-파일-설정)
5. [PHP 설정 확인](#5-php-설정-확인)
6. [서버 실행](#6-서버-실행)
7. [테스트 순서](#7-테스트-순서)
8. [문제 해결](#8-문제-해결)

---

## 1. 필요한 소프트웨어

### Windows 사용자

#### **Option A: XAMPP (추천)**
- 다운로드: https://www.apachefriends.org/download.html
- 포함: Apache, MySQL, PHP
- 크기: ~150MB
- 난이도: ⭐ (매우 쉬움)

#### **Option B: Laragon (가벼움)**
- 다운로드: https://laragon.org/download/
- 포함: Apache, MySQL, PHP
- 크기: ~50MB
- 난이도: ⭐⭐ (쉬움)

### Mac 사용자

#### **MAMP**
- 다운로드: https://www.mamp.info/en/downloads/
- 포함: Apache, MySQL, PHP
- 난이도: ⭐ (매우 쉬움)

---

## 2. XAMPP 설치 및 설정

### 2.1 XAMPP 설치

1. **설치 파일 실행**
   ```
   xampp-windows-x64-8.2.12-0-VS16-installer.exe
   ```

2. **설치할 구성 요소 선택**
   - [x] Apache ✅
   - [x] MySQL ✅
   - [x] PHP ✅
   - [x] phpMyAdmin ✅
   - [ ] FileZilla (선택)
   - [ ] Mercury (선택)
   - [ ] Tomcat (선택)

3. **설치 경로**
   ```
   기본 경로: C:\xampp
   또는 원하는 경로 선택
   ```

4. **설치 완료**
   - "XAMPP Control Panel" 자동 실행 체크
   - Finish 클릭

### 2.2 XAMPP 컨트롤 패널 실행

1. **서비스 시작**
   ```
   Apache  → [Start] 버튼 클릭 (초록색으로 변경)
   MySQL   → [Start] 버튼 클릭 (초록색으로 변경)
   ```

2. **포트 충돌 확인**
   - Apache 포트: 80 (또는 8080)
   - MySQL 포트: 3306
   
   **포트 충돌 시:**
   ```
   Apache → Config → httpd.conf
   찾기: Listen 80
   변경: Listen 8080
   저장 후 Apache 재시작
   ```

---

## 3. 데이터베이스 생성

### 3.1 phpMyAdmin 접속

1. **브라우저에서 열기**
   ```
   http://localhost/phpmyadmin
   또는
   http://localhost:8080/phpmyadmin (포트 변경시)
   ```

2. **로그인**
   - 사용자명: `root`
   - 비밀번호: (비어있음 - 엔터만 누름)

### 3.2 데이터베이스 생성 (GUI 방식)

1. **"데이터베이스" 탭 클릭**

2. **새 데이터베이스 생성**
   ```
   데이터베이스명: healthcount
   정렬: utf8mb4_general_ci
   ```

3. **"만들기" 버튼 클릭**

### 3.3 스키마 적용 (SQL 방식)

#### **방법 1: phpMyAdmin에서 직접**

1. **healthcount 데이터베이스 선택**

2. **"SQL" 탭 클릭**

3. **파일에서 가져오기**
   - "파일 선택" 클릭
   - `sql/schema.sql` 선택
   - "실행" 버튼 클릭

#### **방법 2: 명령줄 (CMD/PowerShell)**

```bash
# XAMPP의 MySQL 경로로 이동
cd C:\xampp\mysql\bin

# MySQL 접속
mysql -u root -p

# 비밀번호 입력 (비어있으면 엔터)

# 데이터베이스 선택
USE healthcount;

# 스키마 파일 실행
SOURCE C:/MCP_health/sql/schema.sql;

# 테이블 확인
SHOW TABLES;

# 종료
EXIT;
```

### 3.4 테이블 확인

**생성된 테이블 (6개):**
- ✅ users
- ✅ workouts
- ✅ user_goals
- ✅ workout_stats
- ✅ shared_workouts
- ✅ weekly_reports

**확인 쿼리:**
```sql
SELECT COUNT(*) FROM information_schema.tables 
WHERE table_schema = 'healthcount';
-- 결과: 6
```

---

## 4. 프로젝트 파일 설정

### 4.1 프로젝트 복사

**XAMPP 기준:**
```
C:\MCP_health 전체 폴더를
↓
C:\xampp\htdocs\healthcount 로 복사
```

**또는 심볼릭 링크 생성 (관리자 권한 CMD):**
```cmd
mklink /D C:\xampp\htdocs\healthcount C:\MCP_health
```

### 4.2 데이터베이스 연결 설정

**파일 경로:** `api/config/Database.php`

```php
<?php
class Database {
    private $host = "localhost";      // ✅ 그대로
    private $port = "3306";           // ✅ 그대로 (MySQL 기본 포트)
    private $db_name = "healthcount"; // ✅ 그대로
    private $username = "root";       // ✅ XAMPP 기본값
    private $password = "";           // ✅ 비어있음 (XAMPP 기본값)
    // ... 나머지 코드
}
```

**⚠️ 변경 필요한 경우:**
- MySQL 포트 변경했다면 → `$port` 수정
- MySQL 비밀번호 설정했다면 → `$password` 입력

### 4.3 파일 권한 확인 (Windows는 대부분 문제 없음)

```bash
# Linux/Mac의 경우만
chmod -R 755 /path/to/healthcount
chmod -R 777 /path/to/healthcount/uploads  # 업로드 폴더가 있다면
```

---

## 5. PHP 설정 확인

### 5.1 PHP 버전 확인

**브라우저에서:**
```
http://localhost/healthcount/phpinfo.php
```

**phpinfo.php 파일 생성:**
```php
<?php
phpinfo();
?>
```

**필요한 PHP 버전:**
- ✅ PHP 7.4 이상
- ✅ PDO 확장 활성화
- ✅ PDO_MySQL 확장 활성화

### 5.2 필요한 PHP 확장 확인

**`php.ini` 파일 열기:**
```
XAMPP Control Panel → Apache → Config → PHP (php.ini)
```

**다음 항목들이 활성화되어 있는지 확인 (주석 제거):**
```ini
extension=pdo_mysql
extension=mbstring
extension=openssl
```

**주석 제거 예시:**
```ini
# 변경 전
;extension=pdo_mysql

# 변경 후
extension=pdo_mysql
```

**저장 후 Apache 재시작 필수!**

---

## 6. 서버 실행

### 6.1 Apache/MySQL 실행 확인

**XAMPP Control Panel에서:**
```
Apache  → 초록색 "Running" 상태 ✅
MySQL   → 초록색 "Running" 상태 ✅
```

### 6.2 프로젝트 접속

**브라우저에서 열기:**
```
메인 페이지:
http://localhost/healthcount/index.html

API 정보:
http://localhost/healthcount/api/

API 테스트 도구:
http://localhost/healthcount/test-api.html

프론트엔드 데모:
http://localhost/healthcount/test-frontend.html
```

---

## 7. 테스트 순서

### 7.1 API 연결 테스트

**1단계: API 기본 정보 확인**
```
URL: http://localhost/healthcount/api/
예상 결과: JSON 응답 (API 정보)
```

**성공 예시:**
```json
{
  "success": true,
  "message": "HealthCount API v1.0",
  "data": {
    "name": "HealthCount API",
    "version": "1.0.0",
    "endpoints": {...}
  }
}
```

**2단계: API 테스트 도구 열기**
```
http://localhost/healthcount/test-api.html
```

### 7.2 회원가입 테스트

**test-api.html에서:**

1. **회원가입 정보 입력**
   ```
   사용자명: testuser
   이메일:   test@example.com
   비밀번호: test1234
   ```

2. **"회원가입 테스트" 버튼 클릭**

3. **응답 확인**
   ```json
   {
     "success": true,
     "message": "회원가입이 완료되었습니다.",
     "data": {
       "user": {
         "id": 1,
         "username": "testuser",
         "email": "test@example.com",
         "created_at": "2024-10-02 10:30:45"
       }
     }
   }
   ```

4. **데이터베이스에서 확인**
   ```sql
   -- phpMyAdmin에서 실행
   SELECT * FROM users;
   ```

### 7.3 로그인 테스트

1. **로그인 정보 입력**
   ```
   이메일:   test@example.com
   비밀번호: test1234
   ```

2. **"로그인 테스트" 버튼 클릭**

3. **응답 확인**
   ```json
   {
     "success": true,
     "message": "로그인되었습니다.",
     "data": {
       "user": {
         "id": 1,
         "username": "testuser",
         "email": "test@example.com"
       }
     }
   }
   ```

### 7.4 운동 기록 생성 테스트

1. **운동 정보 입력**
   ```
   운동 종류: deadlift
   중량: 180
   세트: 5
   렙: 5
   ```

2. **"운동 기록 생성" 버튼 클릭**

3. **데이터베이스 확인**
   ```sql
   SELECT * FROM workouts WHERE user_id = 1;
   ```

### 7.5 프론트엔드 연동 테스트

**1단계: 메인 페이지 접속**
```
http://localhost/healthcount/index.html
```

**2단계: 회원가입 페이지**
```
http://localhost/healthcount/pages/register.html
```

**3단계: 실제 회원가입 진행**
- 폼 작성 → 제출
- 개발자 도구 (F12) → Console 탭에서 API 요청 확인

**4단계: 로그인 후 운동 기록**
```
http://localhost/healthcount/pages/workout-input.html
```

**5단계: 히스토리 확인**
```
http://localhost/healthcount/pages/history.html
```

---

## 8. 문제 해결

### 8.1 Apache가 시작되지 않는 경우

**증상:**
```
Port 80 in use by "Unable to open process" with PID xxxx!
```

**해결 방법 1: 포트 변경**
```
XAMPP Control Panel → Apache → Config → httpd.conf
찾기: Listen 80
변경: Listen 8080
저장 후 Apache 재시작
```

**해결 방법 2: 충돌 프로그램 종료**
```
작업 관리자 (Ctrl+Shift+Esc)
→ "Skype", "IIS", "World Wide Web Publishing Service" 종료
```

### 8.2 MySQL이 시작되지 않는 경우

**증상:**
```
Port 3306 in use by another application!
```

**해결 방법:**
```
XAMPP Control Panel → MySQL → Config → my.ini
찾기: port=3306
변경: port=3307
저장 후 MySQL 재시작

+ Database.php에서도 포트 번호 수정 필요!
```

### 8.3 API 호출 시 404 에러

**증상:**
```
http://localhost/healthcount/api/ → 404 Not Found
```

**해결 방법:**

**1. .htaccess 작동 확인**
```
XAMPP Control Panel → Apache → Config → httpd.conf

찾기: LoadModule rewrite_module modules/mod_rewrite.so
확인: 앞에 # 없는지 확인 (주석 제거)

찾기: AllowOverride None
변경: AllowOverride All

Apache 재시작
```

**2. api/index.php 직접 접근 테스트**
```
http://localhost/healthcount/api/index.php
→ JSON 응답이 나오면 .htaccess 문제
→ 에러가 나면 PHP 코드 문제
```

### 8.4 데이터베이스 연결 실패

**증상:**
```json
{
  "success": false,
  "message": "데이터베이스 연결에 실패했습니다."
}
```

**해결 방법:**

**1. MySQL 실행 확인**
```
XAMPP Control Panel → MySQL이 "Running" 상태인지 확인
```

**2. 연결 정보 확인**
```php
// api/config/Database.php
private $host = "localhost";      // ✅
private $port = "3306";           // ✅ MySQL 포트 확인
private $db_name = "healthcount"; // ✅ DB 이름 확인
private $username = "root";       // ✅
private $password = "";           // ✅ XAMPP는 기본적으로 비어있음
```

**3. 데이터베이스 존재 확인**
```sql
-- phpMyAdmin에서 실행
SHOW DATABASES LIKE 'healthcount';
-- 결과가 없으면 데이터베이스 생성 필요
```

### 8.5 CORS 에러 (프론트엔드-백엔드 연동 시)

**증상:**
```
Access to XMLHttpRequest at 'http://localhost/healthcount/api/...' 
from origin 'http://localhost' has been blocked by CORS policy
```

**해결 방법:**

**api/index.php 상단에 추가 확인:**
```php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
```

### 8.6 세션이 작동하지 않는 경우

**증상:**
```
로그인 후 "인증이 필요합니다" 에러
```

**해결 방법:**

**1. 세션 저장 경로 확인**
```
XAMPP Control Panel → Apache → Config → PHP (php.ini)

찾기: session.save_path
확인: session.save_path = "C:\xampp\tmp"
폴더가 존재하는지 확인
```

**2. 쿠키 설정 확인**
```
브라우저 개발자 도구 (F12) → Application 탭 → Cookies
→ PHPSESSID 쿠키가 있는지 확인
```

---

## 9. 성공 체크리스트

### ✅ 환경 구축 완료 체크

- [ ] XAMPP 설치 완료
- [ ] Apache 정상 실행 (초록색)
- [ ] MySQL 정상 실행 (초록색)
- [ ] phpMyAdmin 접속 가능
- [ ] healthcount 데이터베이스 생성
- [ ] 6개 테이블 생성 완료
- [ ] 프로젝트 파일 복사 완료
- [ ] Database.php 설정 완료
- [ ] http://localhost/healthcount/index.html 접속 가능
- [ ] http://localhost/healthcount/api/ JSON 응답 확인

### ✅ API 테스트 완료 체크

- [ ] 회원가입 API 성공
- [ ] 로그인 API 성공
- [ ] 사용자 정보 조회 성공
- [ ] 운동 기록 생성 성공
- [ ] 운동 기록 목록 조회 성공
- [ ] 통계 API 성공

### ✅ 프론트엔드 테스트 완료 체크

- [ ] 메인 페이지 정상 표시
- [ ] 회원가입 폼 제출 성공
- [ ] 로그인 성공
- [ ] 운동 기록 입력 성공
- [ ] 히스토리 페이지에서 기록 확인
- [ ] 프로필 페이지 정상 표시

---

## 10. 다음 단계

### 로컬 테스트 완료 후:

**1. 성능 테스트**
- 여러 사용자 생성
- 많은 운동 기록 입력
- 통계/차트 성능 확인

**2. 버그 수정**
- 발견된 문제 해결
- 검증 규칙 개선

**3. 배포 준비**
- dothome 배포 계획
- Database.php 배포용 설정 준비
- .htaccess 설정 확인

---

## 📞 추가 도움말

### 유용한 명령어

**MySQL 사용자 생성 (보안 강화):**
```sql
CREATE USER 'healthcount_user'@'localhost' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON healthcount.* TO 'healthcount_user'@'localhost';
FLUSH PRIVILEGES;
```

**데이터베이스 백업:**
```bash
# XAMPP MySQL bin 폴더에서
mysqldump -u root healthcount > backup.sql
```

**데이터베이스 복원:**
```bash
mysql -u root healthcount < backup.sql
```

---

**🎉 로컬 환경 구축 완료하면 완벽한 테스트 환경이 갖춰집니다!**

**문제가 생기면 위의 "문제 해결" 섹션을 참고하세요!** 💪

