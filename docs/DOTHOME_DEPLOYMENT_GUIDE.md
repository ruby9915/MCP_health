# 🚀 닷홈(dothome.co.kr) 배포 완벽 가이드

## 📋 목차

1. [사전 준비](#1-사전-준비)
2. [닷홈 계정 및 호스팅 신청](#2-닷홈-계정-및-호스팅-신청)
3. [FTP 연결 설정](#3-ftp-연결-설정)
4. [파일 업로드](#4-파일-업로드)
5. [데이터베이스 설정](#5-데이터베이스-설정)
6. [설정 파일 수정](#6-설정-파일-수정)
7. [최종 테스트](#7-최종-테스트)
8. [문제 해결](#8-문제-해결)

---

## 1. 사전 준비

### 📦 **배포 전 체크리스트**

```
로컬 환경 확인:
□ 모든 기능이 로컬에서 정상 작동
□ test-api.html에서 모든 API 테스트 완료
□ 회원가입, 로그인, 운동 기록 입력 테스트 완료
□ 데이터베이스 정상 작동 확인

필요한 정보:
□ 닷홈 계정 (없으면 가입 필요)
□ FTP 클라이언트 (FileZilla 추천)
□ 도메인 (닷홈 무료 도메인 또는 보유 도메인)
```

### 🛠️ **필요한 도구**

#### **FileZilla 다운로드 (FTP 클라이언트)**

```
공식 사이트:
https://filezilla-project.org/download.php?type=client

다운로드:
1. "Download FileZilla Client" 클릭
2. Windows (64bit) 선택
3. 설치 파일 다운로드
4. 설치 실행
```

---

## 2. 닷홈 계정 및 호스팅 신청

### 🌐 **닷홈 무료 호스팅 신청**

#### **Step 1: 닷홈 접속**

```
https://www.dothome.co.kr
```

#### **Step 2: 회원가입**

```
1. 우측 상단 "회원가입" 클릭
2. 약관 동의
3. 정보 입력:
   - 아이디 (FTP 접속 시 사용!)
   - 비밀번호
   - 이메일
   - 휴대폰 인증
4. 가입 완료
```

#### **Step 3: 무료 호스팅 신청**

```
1. 로그인
2. "호스팅 신청" 클릭
3. "무료 호스팅" 선택
4. 도메인 선택:
   
   옵션 A: 무료 서브도메인
   - yourid.dothome.co.kr
   - yourid.cafe24.com
   
   옵션 B: 보유 도메인 연결
   - 네임서버 변경 필요
   
5. 신청 완료 (보통 5-10분 소요)
```

#### **Step 4: 호스팅 정보 확인**

```
신청 완료 후 받는 정보:

✅ FTP 주소: ftp.yourid.dothome.co.kr
✅ FTP 아이디: yourid
✅ FTP 비밀번호: (가입 시 설정한 비밀번호)
✅ 웹사이트 주소: yourid.dothome.co.kr
✅ MySQL 호스트: localhost
✅ MySQL 아이디: yourid
✅ MySQL 비밀번호: (가입 시 설정한 비밀번호)
✅ 데이터베이스명: yourid

⚠️ 이 정보는 꼭 메모해두세요!
```

---

## 3. FTP 연결 설정

### 📡 **FileZilla로 FTP 연결**

#### **Step 1: FileZilla 실행**

```
설치한 FileZilla Client 실행
```

#### **Step 2: 사이트 관리자 열기**

```
메뉴: 파일 → 사이트 관리자
또는: Ctrl+S
```

#### **Step 3: 새 사이트 추가**

```
1. "새 사이트" 버튼 클릭
2. 이름: "HealthCount - 닷홈" (원하는 이름)
```

#### **Step 4: 연결 정보 입력**

```
┌─────────────────────────────────────────┐
│ 일반 탭                                  │
├─────────────────────────────────────────┤
│ 프로토콜: FTP - 파일 전송 프로토콜       │
│ 호스트: ftp.yourid.dothome.co.kr       │
│ 포트: 21 (비워두기)                      │
│ 암호화: 일반 FTP 사용                    │
│                                          │
│ 로그온 유형: 일반                        │
│ 사용자: yourid                          │
│ 비밀번호: ********                      │
└─────────────────────────────────────────┘

⚠️ yourid를 실제 닷홈 아이디로 변경!
```

#### **Step 5: 연결**

```
1. "연결" 버튼 클릭
2. "알 수 없는 인증서" 경고 → "확인" 클릭
3. 연결 성공!

화면 구성:
┌─────────────────────────────────────────┐
│ 로컬 사이트 (왼쪽)  │  리모트 사이트 (오른쪽)│
│ C:\xampp\htdocs\   │  /html/           │
│ healthcount\       │                   │
└─────────────────────────────────────────┘
```

---

## 4. 파일 업로드

### 📤 **프로젝트 파일 업로드**

#### **Step 1: 업로드할 폴더 준비**

**왼쪽 (로컬) 패널:**
```
C:\xampp\htdocs\healthcount\
```

**오른쪽 (서버) 패널:**
```
/html/
```

#### **Step 2: 업로드할 파일/폴더 선택**

**업로드할 것:**
```
✅ api/                (전체 폴더)
✅ assets/             (전체 폴더)
✅ pages/              (전체 폴더)
✅ index.html
✅ .htaccess
✅ favicon.ico         (있다면)
```

**업로드 안 할 것:**
```
❌ sql/                (스키마 파일만 따로 사용)
❌ docs/               (문서는 서버에 불필요)
❌ test-api.html       (로컬 테스트용)
❌ test-db.php         (로컬 테스트용)
❌ test-frontend.html  (로컬 테스트용)
❌ README.md
❌ QUICK_START.md
❌ *.bat               (배치 파일)
```

#### **Step 3: 업로드 실행**

```
방법 1: 드래그 앤 드롭
- 왼쪽에서 폴더/파일 선택
- 오른쪽 /html/ 폴더로 드래그

방법 2: 우클릭 메뉴
- 왼쪽에서 폴더/파일 선택
- 우클릭 → "업로드"

진행 상황:
┌─────────────────────────────────────────┐
│ 전송 대기열                              │
├─────────────────────────────────────────┤
│ ✅ api/index.php          100%          │
│ ✅ api/config/Database.php 100%         │
│ ⏳ assets/css/common.css   45%          │
│ ⏸️  assets/js/api.js       대기 중      │
└─────────────────────────────────────────┘

⏱️ 업로드 시간: 5-10분 소요
```

#### **Step 4: 업로드 완료 확인**

**오른쪽 (서버) 패널에서 확인:**
```
/html/
  ├─ api/
  │   ├─ config/
  │   ├─ controllers/
  │   ├─ models/
  │   ├─ utils/
  │   ├─ index.php
  │   └─ .htaccess
  ├─ assets/
  │   ├─ css/
  │   ├─ js/
  │   └─ images/
  ├─ pages/
  │   ├─ register.html
  │   ├─ workout-input.html
  │   ├─ history.html
  │   └─ profile.html
  ├─ index.html
  └─ .htaccess

✅ 모든 파일 업로드 확인!
```

---

## 5. 데이터베이스 설정

### 🗄️ **닷홈 phpMyAdmin 접속**

#### **Step 1: phpMyAdmin 접속**

```
URL:
https://www.dothome.co.kr/web/free/phpmyadmin.php

또는:

닷홈 관리 페이지 로그인
→ "호스팅 관리"
→ "MySQL 관리"
→ "phpMyAdmin 접속"
```

#### **Step 2: 로그인**

```
사용자명: yourid
비밀번호: (닷홈 계정 비밀번호)
```

#### **Step 3: 데이터베이스 확인**

```
왼쪽 사이드바:
📁 yourid  ← 이미 생성되어 있음!

⚠️ 닷홈은 데이터베이스 이름이 자동으로 생성됩니다.
   새로 만들 필요 없이 기존 DB 사용!
```

#### **Step 4: 테이블 생성**

**방법 1: SQL 파일 업로드**

```
1. 왼쪽에서 yourid 클릭
2. 상단 "SQL" 탭 클릭
3. "파일 선택" 클릭
4. 로컬의 sql/schema.sql 선택
5. "실행" 클릭

⚠️ 주의: 파일 크기 제한 (보통 2MB)
   schema.sql이 크면 직접 복사-붙여넣기!
```

**방법 2: SQL 직접 실행**

```
1. 왼쪽에서 yourid 클릭
2. 상단 "SQL" 탭 클릭
3. 로컬의 sql/schema.sql 파일을 메모장으로 열기
4. 전체 내용 복사 (Ctrl+A → Ctrl+C)
5. phpMyAdmin SQL 입력창에 붙여넣기 (Ctrl+V)
6. "실행" 클릭
```

#### **Step 5: 테이블 생성 확인**

```
왼쪽 사이드바에서 yourid 클릭

테이블 목록:
📋 users
📋 workouts
📋 user_goals
📋 workout_stats
📋 shared_workouts
📋 weekly_reports

✅ 6개 테이블 모두 생성 확인!
```

---

## 6. 설정 파일 수정

### ⚙️ **Database.php 수정**

#### **중요! 배포 환경 설정**

**FileZilla에서:**

```
1. 오른쪽 패널에서 찾기:
   /html/api/config/Database.php

2. 우클릭 → "보기/편집"

3. 메모장 또는 에디터에서 열림
```

**수정할 내용:**

```php
<?php
class Database {
    // 🔴 dothome 환경 설정 (수정 필요!)
    private $host = 'localhost';
    private $db_name = 'yourid';  // ← 실제 닷홈 아이디로 변경!
    private $username = 'yourid';  // ← 실제 닷홈 아이디로 변경!
    private $password = 'your_password';  // ← 실제 닷홈 비밀번호로 변경!
    private $conn;
    
    // 개발 환경 감지
    private $is_development;
    
    public function __construct() {
        // 개발 환경 감지
        $this->is_development = in_array($_SERVER['HTTP_HOST'] ?? 'localhost', [
            'localhost',
            '127.0.0.1',
            'localhost:8080',
            'healthcount.local'
        ]);
        
        // 🔴 주석 처리! (닷홈에서는 개발 환경 설정 사용 안함)
        // if ($this->is_development) {
        //     $this->host = 'localhost';
        //     $this->db_name = 'healthcount';
        //     $this->username = 'root';
        //     $this->password = '';
        // }
    }
    
    // ... 나머지 코드 동일
```

**변경 예시:**

```php
// 만약 닷홈 아이디가 "healthgym"이고 비밀번호가 "pass1234"라면:

private $host = 'localhost';
private $db_name = 'healthgym';  // ← 변경!
private $username = 'healthgym';  // ← 변경!
private $password = 'pass1234';  // ← 변경!
```

**저장 및 업로드:**

```
1. 파일 저장 (Ctrl+S)
2. 파일 닫기
3. FileZilla에서 자동으로 업로드 확인 팝업
   → "예" 클릭 (서버에 업로드)
```

---

### ⚙️ **api/index.php 수정**

**basePath 수정:**

```php
// 🔴 수정 필요!

// 로컬 환경:
$basePath = '/healthcount/api';

// 닷홈 환경:
$basePath = '/api';  // ← 루트에서 바로 시작!
```

**FileZilla에서:**

```
1. /html/api/index.php 파일 찾기
2. 우클릭 → "보기/편집"
3. 61번 줄 수정:

변경 전:
$basePath = '/healthcount/api';

변경 후:
$basePath = '/api';

4. 저장 (Ctrl+S)
5. 자동 업로드 "예" 클릭
```

---

### ⚙️ **test-api.html URL 수정 (선택)**

**테스트용으로 업로드했다면:**

```javascript
// 변경 전:
const API_BASE = 'api';

// 변경 후:
const API_BASE = '/api';  // 절대 경로
```

---

## 7. 최종 테스트

### 🧪 **배포 후 테스트**

#### **Step 1: 메인 페이지 접속**

```
URL:
http://yourid.dothome.co.kr/

예상:
✅ 메인 페이지 정상 표시
✅ CSS/JS 로딩 확인
✅ 이미지 표시 확인
```

#### **Step 2: API 테스트**

```
URL:
http://yourid.dothome.co.kr/api/

예상 결과:
{
  "success": true,
  "message": "HealthCount API v1.0",
  "endpoints": { ... }
}

✅ JSON 응답 확인!
```

#### **Step 3: 회원가입 테스트**

```
URL:
http://yourid.dothome.co.kr/pages/register.html

1. 회원가입 폼 작성
2. 제출
3. 성공 메시지 확인

✅ 회원가입 성공!
```

#### **Step 4: 로그인 테스트**

```
1. 방금 가입한 계정으로 로그인
2. 메인 페이지로 리다이렉트 확인
3. 로그인 상태 확인

✅ 로그인 성공!
```

#### **Step 5: 운동 기록 입력**

```
URL:
http://yourid.dothome.co.kr/pages/workout-input.html

1. 운동 정보 입력
2. 제출
3. 성공 메시지 확인

✅ 운동 기록 저장 성공!
```

#### **Step 6: 기록 조회**

```
URL:
http://yourid.dothome.co.kr/pages/history.html

예상:
✅ 방금 입력한 운동 기록 표시
✅ 통계 표시
✅ 차트 표시

모두 정상이면 배포 완료! 🎉
```

---

## 8. 문제 해결

### ❌ **"500 Internal Server Error"**

**원인:**
```
- Database.php 설정 오류
- .htaccess 문법 오류
- PHP 버전 불일치
```

**해결:**
```
1. Database.php 정보 재확인:
   - $db_name: 닷홈 아이디와 동일
   - $username: 닷홈 아이디와 동일
   - $password: 닷홈 비밀번호

2. .htaccess 파일 확인:
   - 문법 오류 없는지 확인
   - 필요 없으면 임시로 삭제 후 테스트

3. PHP 버전 확인:
   닷홈 관리페이지 → PHP 버전 7.4+ 확인
```

---

### ❌ **"404 Not Found"**

**원인:**
```
- 파일 업로드 누락
- 경로 설정 오류
- .htaccess 문제
```

**해결:**
```
1. FileZilla에서 파일 확인:
   /html/api/index.php 존재?
   /html/api/.htaccess 존재?

2. api/index.php basePath 확인:
   $basePath = '/api'; (맞음!)
   $basePath = '/healthcount/api'; (틀림!)

3. 파일 권한 확인:
   FileZilla에서 우클릭 → 파일 권한
   → 644 (rw-r--r--)
```

---

### ❌ **데이터베이스 연결 실패**

**원인:**
```
- Database.php 정보 오류
- 테이블 미생성
```

**해결:**
```
1. Database.php 다시 확인:
   private $host = 'localhost';  ✅
   private $db_name = 'yourid';  ← 닷홈 아이디!
   private $username = 'yourid';  ← 닷홈 아이디!
   private $password = '******';  ← 닷홈 비밀번호!

2. phpMyAdmin 접속:
   https://www.dothome.co.kr/web/free/phpmyadmin.php
   → 테이블 6개 존재 확인

3. 개발 환경 설정 주석 처리 확인:
   // if ($this->is_development) { ... }  ← 주석!
```

---

### ❌ **CSS/JS 로딩 안됨**

**원인:**
```
- 파일 경로 오류
- 파일 업로드 누락
```

**해결:**
```
1. FileZilla에서 확인:
   /html/assets/css/ 폴더 존재?
   /html/assets/js/ 폴더 존재?

2. HTML 파일에서 경로 확인:
   <link rel="stylesheet" href="/assets/css/common.css">
   ↑ 절대 경로 사용!

3. 브라우저 개발자 도구 (F12):
   Console 탭 → 404 에러 확인
   → 해당 파일 재업로드
```

---

### ❌ **CORS 에러**

**원인:**
```
- 다른 도메인에서 API 호출 시
```

**해결:**
```
api/index.php 맨 위 확인:

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

이미 있어야 함! ✅
```

---

## 9. 체크리스트

### 📋 **배포 완료 체크리스트**

```
사전 준비:
□ 로컬에서 모든 기능 테스트 완료
□ FileZilla 설치 완료
□ 닷홈 계정 생성 완료
□ 무료 호스팅 신청 완료

FTP 업로드:
□ api/ 폴더 업로드
□ assets/ 폴더 업로드
□ pages/ 폴더 업로드
□ index.html 업로드
□ .htaccess 업로드

데이터베이스:
□ phpMyAdmin 접속 확인
□ schema.sql 실행 완료
□ 6개 테이블 생성 확인

설정 파일:
□ api/config/Database.php 수정 (DB 정보)
□ api/index.php 수정 (basePath)
□ 수정된 파일 재업로드

최종 테스트:
□ 메인 페이지 정상 표시
□ API 응답 정상 (JSON)
□ 회원가입 성공
□ 로그인 성공
□ 운동 기록 입력 성공
□ 기록 조회 정상 작동

🎉 모두 체크되면 배포 완료!
```

---

## 10. 추가 팁

### 💡 **배포 후 관리**

#### **정기 백업**

```
1. phpMyAdmin에서 "내보내기"
2. 전체 데이터베이스 SQL 파일로 저장
3. 로컬에 보관

주기: 주 1회 또는 월 1회
```

#### **에러 로그 확인**

```
닷홈에서 PHP 에러 로그 확인:
1. 관리 페이지 로그인
2. 호스팅 관리
3. 에러 로그 보기
```

#### **트래픽 모니터링**

```
닷홈 관리 페이지에서:
- 일일 트래픽 확인
- 데이터베이스 용량 확인
- 디스크 사용량 확인

무료 호스팅 제한:
- 트래픽: 일 2GB
- 용량: 1GB
- MySQL: 50MB
```

---

## 11. 유료 호스팅 고려 시점

### 📈 **무료 → 유료 전환 기준**

```
무료 호스팅으로 충분:
✅ 개인 프로젝트
✅ 포트폴리오
✅ 소규모 사용자
✅ 일 방문자 100명 이하

유료 호스팅 필요:
❌ 상용 서비스
❌ 대규모 트래픽
❌ 데이터베이스 50MB 초과
❌ 높은 안정성 요구
❌ 고객 지원 필요
```

---

**🎉 축하합니다! 이제 HealthCount가 인터넷에 공개되었습니다!**

**배포 URL을 친구들에게 공유하세요!** 💪

```
내 사이트:
http://yourid.dothome.co.kr/
```


