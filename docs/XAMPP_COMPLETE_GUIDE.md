# 🔧 XAMPP 완벽 가이드

**XAMPP란 무엇인가? 왜 필요한가? 어떻게 사용하는가?**

---

## 📖 목차

1. [XAMPP란 무엇인가?](#1-xampp란-무엇인가)
2. [왜 XAMPP를 사용하는가?](#2-왜-xampp를-사용하는가)
3. [XAMPP의 구성 요소](#3-xampp의-구성-요소)
4. [상세 설치 가이드](#4-상세-설치-가이드)
5. [XAMPP Control Panel 사용법](#5-xampp-control-panel-사용법)
6. [각 서비스 상세 설명](#6-각-서비스-상세-설명)
7. [설정 파일 위치 및 수정](#7-설정-파일-위치-및-수정)
8. [phpMyAdmin 사용법](#8-phpmyadmin-사용법)
9. [문제 해결 완벽 가이드](#9-문제-해결-완벽-가이드)
10. [보안 설정](#10-보안-설정)

---

## 1. XAMPP란 무엇인가?

### 1.1 정의

**XAMPP = X + Apache + MySQL/MariaDB + PHP + Perl**

```
X        = Cross-platform (크로스 플랫폼: Windows, Linux, Mac)
Apache   = 웹 서버 (HTML, PHP 파일을 실행)
MySQL    = 데이터베이스 (데이터 저장)
PHP      = 서버 사이드 프로그래밍 언어
Perl     = 서버 사이드 프로그래밍 언어 (선택적)
```

### 1.2 쉽게 설명하면?

**XAMPP는 "내 컴퓨터를 웹 서버로 만들어주는 프로그램 패키지"입니다.**

**예시:**
```
일반 상황:
- 웹사이트를 만들면 → 호스팅 업체에 올려야 함 → 돈 지불
- 테스트하려면 → 매번 업로드 → 느리고 번거로움

XAMPP 사용 시:
- 내 컴퓨터 = 웹 서버
- 즉시 테스트 가능 (업로드 불필요)
- 무료!
- 인터넷 연결 불필요 (로컬에서 작동)
```

### 1.3 누가 사용하나?

```
✅ 웹 개발자 - 로컬에서 웹사이트 개발/테스트
✅ 학생 - PHP, MySQL 학습
✅ 프리랜서 - 프로젝트 시연
✅ 회사 - 개발 환경 구축
```

---

## 2. 왜 XAMPP를 사용하는가?

### 2.1 장점

#### ✅ **올인원 패키지**
```
XAMPP 없이:
1. Apache 설치 (웹 서버)
2. MySQL 설치 (데이터베이스)
3. PHP 설치 (프로그래밍 언어)
4. 각각 설정 및 연동
5. phpMyAdmin 별도 설치
→ 복잡하고 시간 소요 (초보자는 거의 불가능)

XAMPP 사용:
1. XAMPP 설치 (1번에 모두 포함)
→ 클릭 몇 번으로 완료!
```

#### ✅ **무료**
```
비용: $0
라이선스: 오픈소스 (Apache Friends)
```

#### ✅ **쉬운 설정**
```
- GUI 제공 (클릭으로 서버 시작/중지)
- 자동 설정 (복잡한 설정 불필요)
- 즉시 사용 가능
```

#### ✅ **크로스 플랫폼**
```
Windows  → ✅ 지원
Mac      → ✅ 지원
Linux    → ✅ 지원
```

#### ✅ **실제 서버 환경과 동일**
```
로컬에서 개발 → 실제 서버와 99% 동일
배포 시 문제 최소화
```

### 2.2 단점

```
❌ 개발 전용 (실제 운영 서버로는 비추천)
❌ 보안 설정이 약함 (기본값)
❌ 성능 최적화 안됨
```

**결론: 개발/테스트용으로는 완벽, 실제 서비스 운영은 전문 호스팅 추천**

---

## 3. XAMPP의 구성 요소

### 3.1 핵심 구성 요소

#### **1. Apache (아파치)**
```
역할: 웹 서버
기능:
- HTML, CSS, JavaScript 파일 제공
- PHP 파일 실행
- HTTP 요청 처리

예시:
브라우저에서 http://localhost/index.html 입력
→ Apache가 index.html 파일을 찾아서 전송
→ 브라우저에 표시
```

**포트:**
```
기본 포트: 80
HTTPS 포트: 443
```

**설정 파일:**
```
C:\xampp\apache\conf\httpd.conf        (메인 설정)
C:\xampp\apache\conf\extra\httpd-ssl.conf  (SSL 설정)
```

#### **2. MySQL/MariaDB (데이터베이스)**
```
역할: 데이터베이스 관리 시스템
기능:
- 데이터 저장 (사용자, 게시글, 운동 기록 등)
- SQL 쿼리 실행
- 데이터 검색/수정/삭제

예시:
회원가입 → 사용자 정보를 MySQL에 저장
로그인 → MySQL에서 사용자 정보 조회
```

**포트:**
```
기본 포트: 3306
```

**설정 파일:**
```
C:\xampp\mysql\bin\my.ini
```

**버전:**
```
XAMPP 7.x 이하: MySQL
XAMPP 8.x 이상: MariaDB (MySQL의 오픈소스 버전)
→ 사용법은 거의 동일
```

#### **3. PHP (프로그래밍 언어)**
```
역할: 서버 사이드 스크립트 언어
기능:
- 동적 웹 페이지 생성
- 데이터베이스 연동
- 파일 처리
- API 개발

예시:
register.php → 회원가입 처리
login.php → 로그인 검증
api/workouts.php → 운동 기록 조회
```

**버전 확인:**
```php
<?php
phpinfo();
?>
```

**설정 파일:**
```
C:\xampp\php\php.ini
```

#### **4. phpMyAdmin (데이터베이스 관리 도구)**
```
역할: MySQL을 GUI로 관리
기능:
- 데이터베이스 생성/삭제
- 테이블 생성/수정
- SQL 쿼리 실행
- 데이터 입력/조회

접속:
http://localhost/phpmyadmin
```

### 3.2 선택적 구성 요소

#### **5. FileZilla FTP Server**
```
역할: FTP 서버
용도: 파일 업로드/다운로드 서버
필요성: HealthCount 프로젝트에는 불필요
```

#### **6. Mercury Mail Server**
```
역할: 메일 서버
용도: 이메일 전송 테스트
필요성: 이메일 기능이 있다면 사용
```

#### **7. Tomcat**
```
역할: Java 서블릿 컨테이너
용도: Java 웹 애플리케이션 실행
필요성: PHP 프로젝트에는 불필요
```

### 3.3 HealthCount에 필요한 것

```
✅ Apache  → 필수 (웹 서버)
✅ MySQL   → 필수 (데이터베이스)
✅ PHP     → 필수 (백엔드 API)
✅ phpMyAdmin → 권장 (DB 관리 편의)

❌ FileZilla → 불필요
❌ Mercury  → 불필요
❌ Tomcat   → 불필요
```

---

## 4. 상세 설치 가이드

### 4.1 다운로드

**공식 사이트:**
```
https://www.apachefriends.org
```

**버전 선택:**
```
Windows:
- XAMPP for Windows 8.2.12 (PHP 8.2.12) ✅ 권장
- 크기: ~150MB
- 파일: xampp-windows-x64-8.2.12-0-VS16-installer.exe

Mac:
- XAMPP for OS X 8.2.12 (PHP 8.2.12)
- 크기: ~200MB
- 파일: xampp-osx-8.2.12-0-installer.dmg

Linux:
- XAMPP for Linux 8.2.12 (PHP 8.2.12)
- 크기: ~160MB
- 파일: xampp-linux-x64-8.2.12-0-installer.run
```

### 4.2 설치 과정 (Windows 상세)

#### **Step 1: 설치 파일 실행**
```
xampp-windows-x64-8.2.12-0-VS16-installer.exe 더블클릭
```

**보안 경고 나오면:**
```
"이 앱이 디바이스를 변경할 수 있도록 허용하시겠습니까?"
→ [예] 클릭
```

#### **Step 2: UAC 경고**
```
메시지: "UAC가 활성화되어 있습니다..."
설명: C:\Program Files에 설치하지 말라는 경고
→ [OK] 클릭
```

#### **Step 3: 설치 언어 선택**
```
Language: English (한국어 없음)
→ [OK] 클릭
```

#### **Step 4: Setup Wizard**
```
"Welcome to XAMPP Setup Wizard"
→ [Next] 클릭
```

#### **Step 5: 구성 요소 선택**
```
체크 박스:
[✓] Apache          ← 필수! ✅
[✓] MySQL           ← 필수! ✅
[✓] PHP             ← 필수! ✅
[✓] phpMyAdmin      ← 권장! ✅
[ ] FileZilla       ← 선택 (HealthCount에는 불필요)
[ ] Mercury         ← 선택 (HealthCount에는 불필요)
[ ] Tomcat          ← 선택 (HealthCount에는 불필요)
[ ] Perl            ← 선택 (HealthCount에는 불필요)
[ ] Webalizer       ← 선택 (통계 도구)
[ ] Fake Sendmail   ← 선택 (메일 테스트)

→ [Next] 클릭
```

#### **Step 6: 설치 경로 선택**
```
기본 경로: C:\xampp  ✅ 권장!

변경하려면:
- [폴더 아이콘] 클릭 → 원하는 경로 선택
- 예: D:\xampp

⚠️ 주의:
- C:\Program Files 경로는 피할 것 (권한 문제)
- 한글 경로는 피할 것 (인코딩 문제)
- 공백 없는 경로 추천

→ [Next] 클릭
```

#### **Step 7: Bitnami 광고**
```
"Learn more about Bitnami for XAMPP"
체크박스: [ ] Learn more about... (체크 해제 권장)
→ [Next] 클릭
```

#### **Step 8: 설치 시작**
```
"Ready to Install"
→ [Next] 클릭

설치 진행:
[████████████████████░░░] 80%
시간: 약 2-3분
```

#### **Step 9: 방화벽 허용**
```
Windows 보안 경고:
"Windows Defender 방화벽이 일부 기능을 차단했습니다"

앱: Apache HTTP Server
→ [액세스 허용] 클릭 ✅
```

#### **Step 10: 설치 완료**
```
"Completing the XAMPP Setup Wizard"
[✓] Do you want to start the Control Panel now?
→ [Finish] 클릭
```

### 4.3 첫 실행

**XAMPP Control Panel이 자동으로 실행됨:**
```
┌─────────────────────────────────────────┐
│ XAMPP Control Panel v3.3.0              │
├─────────────────────────────────────────┤
│ Module    │ PID(s) │ Port(s) │ Actions │
├───────────┼────────┼─────────┼─────────┤
│ Apache    │        │ 80,443  │ [Start] │
│ MySQL     │        │ 3306    │ [Start] │
│ FileZilla │        │ 21,14147│ [Start] │
│ Mercury   │        │ 25,110..│ [Start] │
│ Tomcat    │        │ 8080    │ [Start] │
└─────────────────────────────────────────┘
```

---

## 5. XAMPP Control Panel 사용법

### 5.1 인터페이스 설명

```
┌──────────────────────────────────────────────┐
│  XAMPP Control Panel v3.3.0          [_][□][X]│
├──────────────────────────────────────────────┤
│                                              │
│  Module      PID(s)    Port(s)    Actions   │
│  ────────────────────────────────────────── │
│  Apache      4532      80,443     [Stop]    │ ← 초록색 = 실행 중
│  MySQL       5621      3306       [Stop]    │ ← 초록색 = 실행 중
│  FileZilla              21,14147  [Start]   │ ← 회색 = 중지 상태
│  Mercury                25,110... [Start]   │
│  Tomcat                 8080      [Start]   │
│                                              │
│  [Config] [Netstat] [Shell] [Explorer]...  │
│                                              │
│  [로그 메시지 영역]                           │
│  [Apache] Status change detected: running   │
│  [MySQL] Status change detected: running    │
└──────────────────────────────────────────────┘
```

### 5.2 버튼 설명

#### **Actions 버튼**

**Start (시작):**
```
회색 상태에서 클릭
→ 서비스 시작
→ 초록색으로 변경
→ "Stop" 버튼으로 변경
```

**Stop (중지):**
```
초록색 상태에서 클릭
→ 서비스 중지
→ 회색으로 변경
→ "Start" 버튼으로 변경
```

**Admin:**
```
Apache Admin → http://localhost 열림
MySQL Admin → phpMyAdmin 열림
```

**Config:**
```
설정 파일 편집
Apache → httpd.conf, php.ini 등
MySQL → my.ini
```

**Logs:**
```
로그 파일 보기
에러 발생 시 확인
```

#### **상단 버튼**

**Config:**
```
XAMPP 전체 설정
- 자동 시작 설정
- 언어 변경
- 에디터 선택
```

**Netstat:**
```
포트 사용 현황 확인
포트 충돌 문제 해결 시 유용
```

**Shell:**
```
명령줄 터미널 열기
MySQL 명령어 실행 등
```

**Explorer:**
```
XAMPP 폴더 열기
C:\xampp 바로 열림
```

**Services:**
```
Windows 서비스 등록/해제
시스템 시작 시 자동 실행 설정
```

### 5.3 서비스 시작/중지

#### **수동 시작 (매번 클릭)**
```
1. XAMPP Control Panel 실행
2. Apache 옆 [Start] 클릭
3. MySQL 옆 [Start] 클릭
4. 초록색으로 변하면 성공!
```

#### **자동 시작 설정**
```
방법 1: 서비스 등록
1. [Services] 버튼 클릭
2. Apache 체크 → [OK]
3. MySQL 체크 → [OK]
→ Windows 시작 시 자동 실행

방법 2: 시작프로그램 등록
1. Win+R → "shell:startup" 입력
2. XAMPP Control Panel 바로가기 복사
→ 로그인 시 자동 실행
```

### 5.4 상태 확인

**정상 상태:**
```
Apache  [█████████] 초록색  PID: 4532  Port: 80,443
MySQL   [█████████] 초록색  PID: 5621  Port: 3306

로그:
[Apache] Status change detected: running
[MySQL] Status change detected: running
```

**문제 상태:**
```
Apache  [         ] 빨간색  Port 80 already in use!
MySQL   [         ] 빨간색  Port 3306 already in use!

로그:
[Apache] Error: Port 80 in use by...
[MySQL] Error: Port 3306 in use by...
```

---

## 6. 각 서비스 상세 설명

### 6.1 Apache 웹 서버

#### **역할**
```
1. HTTP 요청 처리
   브라우저 → http://localhost/index.html 요청
   Apache → index.html 파일 읽어서 전송
   브라우저 → 화면에 표시

2. PHP 파일 실행
   브라우저 → http://localhost/test.php 요청
   Apache → PHP 엔진에 파일 전달
   PHP → 코드 실행 후 결과 반환
   Apache → 결과를 브라우저에 전송

3. URL 리라이팅
   http://localhost/api/users/register
   → api/index.php로 라우팅 (.htaccess 사용)
```

#### **폴더 구조**
```
C:\xampp\htdocs\         ← 웹사이트 루트 (Document Root)
├── index.html           → http://localhost/index.html
├── test.php             → http://localhost/test.php
├── healthcount\         → http://localhost/healthcount/
│   ├── index.html
│   └── api\
└── dashboard\           → http://localhost/dashboard/
```

#### **설정 파일**
```
httpd.conf (메인 설정):
C:\xampp\apache\conf\httpd.conf

중요 설정:
- DocumentRoot "C:/xampp/htdocs"  ← 웹사이트 루트
- Listen 80                        ← 포트 번호
- ServerName localhost:80          ← 서버 이름
- LoadModule rewrite_module...     ← URL 리라이팅
```

#### **로그 파일**
```
에러 로그:
C:\xampp\apache\logs\error.log

액세스 로그:
C:\xampp\apache\logs\access.log
```

#### **테스트**
```
브라우저에서:
http://localhost

결과:
XAMPP 기본 페이지 표시됨 ✅
```

### 6.2 MySQL/MariaDB

#### **역할**
```
1. 데이터 저장
   - 사용자 정보 (users 테이블)
   - 운동 기록 (workouts 테이블)
   - 목표 (user_goals 테이블)

2. SQL 쿼리 실행
   SELECT * FROM users WHERE email = 'test@example.com';
   INSERT INTO workouts VALUES (...);
   UPDATE users SET username = 'newname' WHERE id = 1;

3. 데이터 관계 관리
   - 외래 키 (Foreign Key)
   - 인덱스 (Index)
   - 트리거 (Trigger)
```

#### **폴더 구조**
```
C:\xampp\mysql\
├── bin\
│   ├── mysql.exe        ← MySQL 클라이언트
│   ├── mysqld.exe       ← MySQL 서버
│   └── mysqldump.exe    ← 백업 도구
├── data\
│   ├── healthcount\     ← healthcount 데이터베이스
│   │   ├── users.frm    ← users 테이블 구조
│   │   ├── users.ibd    ← users 테이블 데이터
│   │   └── ...
│   └── mysql\           ← 시스템 데이터베이스
└── my.ini               ← 설정 파일
```

#### **설정 파일**
```
my.ini:
C:\xampp\mysql\bin\my.ini

중요 설정:
port=3306                    ← 포트 번호
max_connections=151          ← 최대 연결 수
innodb_buffer_pool_size=16M  ← 버퍼 크기
```

#### **명령줄 사용**
```
# MySQL 접속
C:\xampp\mysql\bin\mysql -u root -p

# 데이터베이스 목록
SHOW DATABASES;

# 데이터베이스 선택
USE healthcount;

# 테이블 목록
SHOW TABLES;

# 쿼리 실행
SELECT * FROM users;

# 종료
EXIT;
```

#### **테스트**
```
phpMyAdmin으로:
http://localhost/phpmyadmin

또는 명령줄로:
C:\xampp\mysql\bin\mysql -u root
→ MySQL 프롬프트 나오면 성공 ✅
```

### 6.3 PHP

#### **역할**
```
1. 서버 사이드 스크립트 실행
   <?php
   echo "Hello, World!";
   ?>

2. 데이터베이스 연동
   $conn = new PDO("mysql:host=localhost;dbname=healthcount", ...);
   $result = $conn->query("SELECT * FROM users");

3. API 개발
   header('Content-Type: application/json');
   echo json_encode(['success' => true]);

4. 세션 관리
   session_start();
   $_SESSION['user_id'] = 1;
```

#### **버전 확인**
```
명령줄:
C:\xampp\php\php -v

결과:
PHP 8.2.12 (cli) (built: Oct 25 2023 13:55:30) (ZTS Visual C++ 2019 x64)
```

#### **설정 파일**
```
php.ini:
C:\xampp\php\php.ini

중요 설정:
upload_max_filesize = 40M     ← 업로드 파일 크기
post_max_size = 40M           ← POST 데이터 크기
max_execution_time = 120      ← 최대 실행 시간
memory_limit = 512M           ← 메모리 제한
extension=pdo_mysql           ← MySQL 확장 활성화
```

#### **확장 모듈 확인**
```
phpinfo.php 생성:
<?php
phpinfo();
?>

브라우저에서:
http://localhost/healthcount/phpinfo.php

확인 항목:
- PDO ✅
- pdo_mysql ✅
- mbstring ✅
- openssl ✅
```

### 6.4 phpMyAdmin

#### **역할**
```
MySQL을 웹 브라우저에서 GUI로 관리

기능:
- 데이터베이스 생성/삭제
- 테이블 생성/수정/삭제
- 데이터 입력/수정/삭제
- SQL 쿼리 실행
- 데이터 가져오기/내보내기
- 사용자 권한 관리
```

#### **접속**
```
URL: http://localhost/phpmyadmin

로그인:
사용자명: root
비밀번호: (비어있음)
```

#### **주요 메뉴**
```
왼쪽 사이드바:
- New (데이터베이스 생성)
- healthcount (데이터베이스 선택)
  ├── users
  ├── workouts
  └── ...

상단 탭:
- 데이터베이스 (Database)
- SQL (쿼리 실행)
- 상태 (Status)
- 사용자 계정 (User accounts)
- 내보내기 (Export)
- 가져오기 (Import)
- 설정 (Settings)
```

---

## 7. 설정 파일 위치 및 수정

### 7.1 Apache 설정

#### **httpd.conf (메인 설정)**
```
경로: C:\xampp\apache\conf\httpd.conf

열기:
XAMPP Control Panel → Apache → Config → Apache (httpd.conf)

또는:
메모장으로 직접 열기
```

**주요 설정 항목:**

**1. 포트 변경**
```apache
# 찾기 (Ctrl+F)
Listen 80

# 변경
Listen 8080

# 저장 후 Apache 재시작
```

**2. DocumentRoot 변경**
```apache
# 찾기
DocumentRoot "C:/xampp/htdocs"
<Directory "C:/xampp/htdocs">

# 변경 (예시)
DocumentRoot "D:/myprojects"
<Directory "D:/myprojects">

# 주의: 경로는 / 사용 (\ 아님!)
```

**3. URL 리라이팅 활성화**
```apache
# 찾기
#LoadModule rewrite_module modules/mod_rewrite.so

# 변경 (주석 제거)
LoadModule rewrite_module modules/mod_rewrite.so
```

**4. .htaccess 허용**
```apache
# 찾기
<Directory "C:/xampp/htdocs">
    ...
    AllowOverride None
    ...
</Directory>

# 변경
<Directory "C:/xampp/htdocs">
    ...
    AllowOverride All
    ...
</Directory>
```

### 7.2 MySQL 설정

#### **my.ini**
```
경로: C:\xampp\mysql\bin\my.ini

열기:
XAMPP Control Panel → MySQL → Config → my.ini
```

**주요 설정 항목:**

**1. 포트 변경**
```ini
[client]
port=3306

[mysqld]
port=3306

# 변경 (예시)
port=3307
```

**2. 최대 연결 수**
```ini
max_connections=151

# 변경 (더 많은 연결 허용)
max_connections=500
```

**3. 버퍼 크기 (성능 향상)**
```ini
innodb_buffer_pool_size=16M

# 변경 (RAM 여유 있으면)
innodb_buffer_pool_size=128M
```

### 7.3 PHP 설정

#### **php.ini**
```
경로: C:\xampp\php\php.ini

열기:
XAMPP Control Panel → Apache → Config → PHP (php.ini)
```

**주요 설정 항목:**

**1. 업로드 파일 크기**
```ini
upload_max_filesize = 2M
post_max_size = 8M

# 변경 (프로필 이미지 업로드용)
upload_max_filesize = 10M
post_max_size = 10M
```

**2. 실행 시간**
```ini
max_execution_time = 30

# 변경 (긴 처리 시간 필요 시)
max_execution_time = 300
```

**3. 에러 표시 (개발용)**
```ini
display_errors = Off

# 변경 (개발 중에만!)
display_errors = On
error_reporting = E_ALL
```

**4. 확장 모듈 활성화**
```ini
;extension=pdo_mysql
;extension=mbstring
;extension=openssl

# 변경 (주석 제거)
extension=pdo_mysql
extension=mbstring
extension=openssl
```

**⚠️ 주의: 설정 변경 후 반드시 Apache 재시작!**

---

## 8. phpMyAdmin 사용법

### 8.1 기본 사용

#### **접속**
```
1. Apache와 MySQL 실행 확인
2. 브라우저에서 http://localhost/phpmyadmin
3. 자동 로그인 (root, 비밀번호 없음)
```

#### **데이터베이스 생성**
```
1. 왼쪽 "New" 클릭
2. "데이터베이스명" 입력: healthcount
3. "정렬": utf8mb4_general_ci 선택
4. "만들기" 클릭
```

#### **테이블 생성 (GUI)**
```
1. 왼쪽에서 healthcount 선택
2. 상단 "SQL" 탭 클릭
3. SQL 입력창에 CREATE TABLE 쿼리 입력
4. "실행" 클릭
```

#### **SQL 파일 가져오기**
```
1. healthcount 데이터베이스 선택
2. 상단 "가져오기" 탭 클릭
3. "파일 선택" → sql/schema.sql 선택
4. 형식: SQL
5. "실행" 버튼 클릭
6. 성공 메시지 확인
```

### 8.2 데이터 조작

#### **데이터 입력**
```
1. users 테이블 클릭
2. 상단 "삽입" 탭
3. 필드 값 입력
4. "실행" 버튼
```

#### **데이터 조회**
```
1. users 테이블 클릭
2. 상단 "찾아보기" 탭
→ 모든 데이터 표시
```

#### **데이터 수정**
```
1. "찾아보기" 탭에서 데이터 찾기
2. 행 왼쪽 "편집" 아이콘 클릭
3. 값 수정
4. "실행" 버튼
```

#### **데이터 삭제**
```
1. "찾아보기" 탭에서 데이터 찾기
2. 행 왼쪽 "삭제" 아이콘 클릭
3. 확인
```

### 8.3 SQL 쿼리 실행

```
1. healthcount 데이터베이스 선택
2. 상단 "SQL" 탭 클릭
3. 쿼리 입력:

-- 사용자 목록 조회
SELECT * FROM users;

-- 운동 기록 조회
SELECT * FROM workouts WHERE user_id = 1;

-- 통계
SELECT COUNT(*) as total FROM workouts;

4. "실행" 버튼
5. 결과 확인
```

### 8.4 백업 & 복원

#### **백업 (Export)**
```
1. healthcount 데이터베이스 선택
2. 상단 "내보내기" 탭
3. 내보내기 방법:
   - 빠른 선택 (전체)
   - 사용자 정의 (선택적)
4. 형식: SQL
5. "실행" 클릭
6. healthcount.sql 파일 다운로드
```

#### **복원 (Import)**
```
1. 새로운 healthcount 데이터베이스 생성
2. "가져오기" 탭
3. healthcount.sql 파일 선택
4. "실행" 클릭
```

---

## 9. 문제 해결 완벽 가이드

### 9.1 Apache 시작 안됨

#### **문제 1: Port 80 충돌**
```
에러:
[Apache] Port 80 in use by "Unable to open process" with PID 4!

원인:
- IIS (Microsoft 웹 서버)
- Skype
- 다른 웹 서버

해결:
방법 1: 충돌 프로그램 찾기
1. XAMPP Control Panel → [Netstat] 클릭
2. "Port 80" 검색
3. PID 확인
4. 작업 관리자에서 해당 프로세스 종료

방법 2: Apache 포트 변경
1. Config → httpd.conf
2. Listen 80 → Listen 8080
3. ServerName localhost:80 → localhost:8080
4. Apache 재시작
5. http://localhost:8080으로 접속
```

#### **문제 2: 방화벽 차단**
```
에러:
방화벽이 Apache를 차단

해결:
1. Windows 보안
2. 방화벽 및 네트워크 보호
3. 앱이 방화벽을 통과하도록 허용
4. Apache HTTP Server 찾기
5. "개인" 및 "공용" 모두 체크
6. 확인
```

### 9.2 MySQL 시작 안됨

#### **문제 1: Port 3306 충돌**
```
에러:
[MySQL] Port 3306 in use!

원인:
- 다른 MySQL 설치
- MariaDB 설치

해결:
방법 1: 충돌 프로그램 종료
1. 작업 관리자 (Ctrl+Shift+Esc)
2. "MySQL" 또는 "mysqld" 검색
3. "작업 끝내기"

방법 2: MySQL 포트 변경
1. Config → my.ini
2. port=3306 → port=3307 (2곳 모두 변경!)
3. MySQL 재시작
4. Database.php에서도 포트 수정:
   private $port = "3307";
```

#### **문제 2: 데이터 손상**
```
에러:
MySQL shutdown unexpectedly

해결:
방법 1: 백업으로 복구
1. C:\xampp\mysql\backup 폴더 확인
2. 백업 있으면 복원

방법 2: 데이터 폴더 교체
1. MySQL 중지
2. C:\xampp\mysql\data 이름 변경 → data_old
3. C:\xampp\mysql\backup 복사 → data
4. MySQL 시작
```

### 9.3 PHP 에러

#### **문제 1: PDO 확장 없음**
```
에러:
Fatal error: Class 'PDO' not found

해결:
1. XAMPP Control Panel → Apache → Config → PHP (php.ini)
2. 찾기: ;extension=pdo_mysql
3. 주석 제거: extension=pdo_mysql
4. 저장
5. Apache 재시작
```

#### **문제 2: 파일 업로드 실패**
```
에러:
File size exceeds upload_max_filesize

해결:
1. php.ini 열기
2. 수정:
   upload_max_filesize = 10M
   post_max_size = 10M
3. Apache 재시작
```

### 9.4 .htaccess 작동 안함

```
증상:
http://localhost/healthcount/api/users/register → 404

해결:
1. httpd.conf 열기
2. 확인:
   LoadModule rewrite_module modules/mod_rewrite.so
   (주석 없어야 함)
3. 확인:
   <Directory "C:/xampp/htdocs">
       AllowOverride All  ← All이어야 함!
   </Directory>
4. Apache 재시작
```

### 9.5 데이터베이스 연결 실패

```
증상:
SQLSTATE[HY000] [1045] Access denied for user 'root'@'localhost'

해결:
1. MySQL 실행 중인지 확인
2. Database.php 확인:
   $username = "root"
   $password = ""  ← XAMPP는 기본적으로 비어있음!
3. phpMyAdmin에서 사용자 확인:
   - 사용자 계정 탭
   - root@localhost 존재하는지 확인
```

---

## 10. 보안 설정

### 10.1 기본 보안 취약점

**XAMPP 기본 설정의 문제:**
```
❌ MySQL root 계정 비밀번호 없음
❌ phpMyAdmin 누구나 접속 가능
❌ FTP 익명 로그인 허용
❌ Mercury 기본 설정 취약
```

### 10.2 보안 강화

#### **1. MySQL root 비밀번호 설정**
```
phpMyAdmin에서:
1. 사용자 계정 탭
2. root@localhost 편집
3. "비밀번호 변경" 클릭
4. 새 비밀번호 입력 (2번)
5. "실행"

명령줄에서:
C:\xampp\mysql\bin\mysql -u root
SET PASSWORD FOR 'root'@'localhost' = PASSWORD('새비밀번호');
FLUSH PRIVILEGES;

이후 Database.php에 비밀번호 추가:
private $password = "새비밀번호";
```

#### **2. phpMyAdmin 접근 제한**
```
파일: C:\xampp\phpMyAdmin\config.inc.php

추가:
$cfg['Servers'][$i]['AllowNoPassword'] = false;

htaccess 추가 (C:\xampp\phpMyAdmin\.htaccess):
AuthType Basic
AuthName "phpMyAdmin"
AuthUserFile "C:/xampp/security/passwd"
Require valid-user
```

#### **3. 불필요한 서비스 비활성화**
```
XAMPP Control Panel에서:
- FileZilla 사용 안하면 중지
- Mercury 사용 안하면 중지
- Tomcat 사용 안하면 중지
```

#### **4. 외부 접근 차단**
```
httpd.conf:
<Directory "C:/xampp/htdocs">
    Require local  ← localhost만 허용
</Directory>
```

### 10.3 개발 환경 vs 운영 환경

```
개발 환경 (XAMPP):
✅ 로컬에서만 사용
✅ 빠른 개발/테스트
❌ 보안 취약
❌ 성능 최적화 안됨

운영 환경 (실제 서버):
✅ 보안 강화
✅ 성능 최적화
✅ 백업/모니터링
✅ SSL 인증서
→ dothome, AWS, Cafe24 등 사용
```

---

## 11. 마무리

### 11.1 XAMPP 체크리스트

```
✅ XAMPP 설치 완료
✅ Apache 정상 실행 (초록색)
✅ MySQL 정상 실행 (초록색)
✅ http://localhost → XAMPP 페이지
✅ http://localhost/phpmyadmin → phpMyAdmin
✅ healthcount 데이터베이스 생성
✅ 6개 테이블 생성
✅ http://localhost/healthcount/index.html → 메인 페이지
✅ http://localhost/healthcount/api/ → JSON 응답
```

### 11.2 다음 단계

```
1. HealthCount 프로젝트 복사
   C:\MCP_health → C:\xampp\htdocs\healthcount

2. 데이터베이스 설정
   phpMyAdmin → healthcount DB 생성
   SQL 파일 가져오기

3. API 테스트
   http://localhost/healthcount/test-api.html

4. 프론트엔드 테스트
   회원가입 → 로그인 → 운동 기록

5. 문제 발생 시
   → 이 가이드의 "9. 문제 해결" 참고
```

---

**🎉 XAMPP 완벽 마스터 완료!**

**이제 로컬에서 HealthCount를 완벽하게 테스트할 수 있습니다!** 💪

