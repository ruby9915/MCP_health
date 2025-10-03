# 📊 phpMyAdmin 데이터베이스 생성 완벽 가이드

**HealthCount 데이터베이스 설정 단계별 가이드**

---

## 📋 목차

1. [phpMyAdmin이란?](#1-phpmyadmin이란)
2. [phpMyAdmin 접속](#2-phpmyadmin-접속)
3. [데이터베이스 생성 (상세)](#3-데이터베이스-생성-상세)
4. [SQL 파일 가져오기 (상세)](#4-sql-파일-가져오기-상세)
5. [생성 결과 확인](#5-생성-결과-확인)
6. [문제 해결](#6-문제-해결)
7. [직접 SQL 실행 방법](#7-직접-sql-실행-방법)

---

## 1. phpMyAdmin이란?

### 1.1 정의

```
phpMyAdmin = MySQL을 웹 브라우저에서 관리할 수 있는 도구

명령줄 (어려움):
mysql -u root -p
CREATE DATABASE healthcount;
USE healthcount;
...

phpMyAdmin (쉬움):
클릭 몇 번으로 동일한 작업!
```

### 1.2 주요 기능

```
✅ 데이터베이스 생성/삭제
✅ 테이블 생성/수정/삭제
✅ 데이터 입력/수정/삭제/조회
✅ SQL 쿼리 실행
✅ 데이터 가져오기/내보내기
✅ 사용자 권한 관리
✅ 백업/복원
```

---

## 2. phpMyAdmin 접속

### 2.1 사전 준비 확인

**XAMPP Control Panel에서 확인:**
```
Apache: [████████] 초록색 Running ✅
MySQL:  [████████] 초록색 Running ✅

둘 다 초록색이어야 합니다!
```

**만약 빨간색이거나 회색이면:**
```
1. [Start] 버튼 클릭
2. 초록색으로 바뀔 때까지 대기 (5-10초)
3. 에러 나오면 XAMPP 가이드 참고
```

### 2.2 접속 방법

**방법 1: 브라우저에서 직접**
```
주소창에 입력:
http://localhost/phpmyadmin

또는 (Apache 포트 변경한 경우):
http://localhost:8080/phpmyadmin
```

**방법 2: XAMPP Control Panel에서**
```
MySQL 옆 [Admin] 버튼 클릭
→ 자동으로 phpMyAdmin 열림
```

### 2.3 로그인

**XAMPP 기본 설정 (비밀번호 없음):**
```
사용자명: root
비밀번호: (비어있음 - 입력하지 않음)

→ 자동 로그인됨! ✅
```

**만약 비밀번호를 설정한 경우:**
```
사용자명: root
비밀번호: [설정한 비밀번호 입력]
→ [실행] 클릭
```

### 2.4 phpMyAdmin 화면 구조

```
┌─────────────────────────────────────────────────────────┐
│ phpMyAdmin                           [root@localhost] ▼ │ ← 상단 메뉴
├─────────────────────────────────────────────────────────┤
│ 왼쪽 사이드바      │  오른쪽 메인 영역                      │
│                   │                                      │
│ 🏠 localhost      │  환영합니다 phpMyAdmin에!             │
│                   │                                      │
│ 📁 information... │  [데이터베이스] [SQL] [상태] [변수]...│
│ 📁 mysql          │                                      │
│ 📁 performance... │  MySQL 연결: OK                      │
│ 📁 phpmyadmin     │  버전: 8.2.12                        │
│                   │  서버: localhost:3306                │
│ 🆕 New            │                                      │ ← 새 DB 만들기
│                   │                                      │
│ [새로 만들기]      │  웹 서버: Apache                      │
│                   │  PHP: 8.2.12                         │
└───────────────────┴──────────────────────────────────────┘
```

---

## 3. 데이터베이스 생성 (상세)

### 3.1 "New" 클릭

**위치:**
```
왼쪽 사이드바 맨 아래
🆕 New (또는 "새로 만들기")
```

**클릭하면:**
```
오른쪽 메인 영역이 "데이터베이스 만들기" 화면으로 변경됨
```

### 3.2 화면 설명

```
┌─────────────────────────────────────────────────────────┐
│ 데이터베이스 만들기                                        │
├─────────────────────────────────────────────────────────┤
│                                                          │
│ 데이터베이스 이름:                                         │
│ ┌─────────────────────────────────┐                     │
│ │ healthcount                     │ ← 여기에 입력!       │
│ └─────────────────────────────────┘                     │
│                                                          │
│ 정렬:                                                     │
│ ┌─────────────────────────────────┐                     │
│ │ utf8mb4_general_ci          ▼  │ ← 선택               │
│ └─────────────────────────────────┘                     │
│                                                          │
│ [ 만들기 ]  ← 클릭!                                       │
│                                                          │
└─────────────────────────────────────────────────────────┘
```

### 3.3 데이터베이스 이름 입력

**Step 1: 입력 필드 클릭**
```
"데이터베이스 이름" 아래 빈 입력창 클릭
커서가 깜빡이면 준비 완료
```

**Step 2: 이름 입력**
```
healthcount

⚠️ 주의사항:
- 소문자로 입력 (대문자 X)
- 띄어쓰기 없이 (health count X)
- 특수문자 사용 금지 (health-count X)
- 영문자와 숫자만 (한글 X)
```

**올바른 예시:**
```
✅ healthcount
✅ health_count
✅ healthcount2024

❌ HealthCount (대문자)
❌ health count (공백)
❌ health-count (하이픈)
❌ 헬스카운트 (한글)
```

### 3.4 정렬 (Collation) 선택

**정렬이란?**
```
데이터 정렬 및 비교 방식 설정

예시:
- 검색할 때 대소문자 구분할지?
- 한글/영문 정렬 순서는?
- 특수문자 처리는?
```

**드롭다운 클릭:**
```
┌─────────────────────────────────┐
│ utf8mb4_general_ci          ▼  │ ← 클릭
└─────────────────────────────────┘

목록이 펼쳐짐:
┌─────────────────────────────────┐
│ armscii8_bin                    │
│ armscii8_general_ci             │
│ ...                             │
│ utf8mb4_general_ci          ✓  │ ← 이것 선택!
│ utf8mb4_unicode_ci              │
│ ...                             │
└─────────────────────────────────┘
```

**추천 정렬:**
```
utf8mb4_general_ci ✅ (권장)

이유:
- utf8mb4: 한글, 영문, 이모지 모두 지원
- general: 빠른 검색/정렬
- ci: Case Insensitive (대소문자 구분 안함)

다른 옵션:
utf8mb4_unicode_ci (더 정확한 정렬, 조금 느림)
utf8mb4_bin (대소문자 구분, 바이너리 비교)
```

**비교:**
```
utf8mb4_general_ci:
SELECT * FROM users WHERE email = 'Test@Example.com'
→ 'test@example.com' 찾음 (대소문자 무시)

utf8mb4_bin:
SELECT * FROM users WHERE email = 'Test@Example.com'
→ 정확히 일치하는 것만 찾음 (대소문자 구분)
```

### 3.5 "만들기" 버튼 클릭

**위치:**
```
정렬 선택 아래, 화면 중간쯤
[ 만들기 ] ← 이 버튼 클릭!
```

**클릭 후:**
```
1-2초 후 화면 변경됨
```

### 3.6 성공 확인

**성공 메시지:**
```
┌─────────────────────────────────────────────┐
│ ✓ 데이터베이스 healthcount 이(가) 만들어졌습니다. │
└─────────────────────────────────────────────┘

초록색 체크 표시 보이면 성공! ✅
```

**왼쪽 사이드바 변경:**
```
이전:
📁 information_schema
📁 mysql
📁 performance_schema
📁 phpmyadmin
🆕 New

이후:
📁 information_schema
📁 healthcount           ← 새로 생김! ✅
📁 mysql
📁 performance_schema
📁 phpmyadmin
🆕 New
```

**오른쪽 화면:**
```
┌─────────────────────────────────────────────┐
│ healthcount 데이터베이스                      │
├─────────────────────────────────────────────┤
│ [구조] [SQL] [검색] [쿼리] [내보내기] ...    │
│                                              │
│ 데이터베이스에 테이블이 없습니다.              │
│                                              │
│ 새 테이블 만들기                              │
│ 이름: [          ] 컬럼 수: [4] [실행]       │
└─────────────────────────────────────────────┘

"테이블이 없습니다" → 정상! (아직 테이블을 안 만들었으니까)
```

---

## 4. SQL 파일 가져오기 (상세)

### 4.1 healthcount 데이터베이스 선택

**왼쪽 사이드바에서:**
```
📁 healthcount ← 클릭!

클릭하면 진하게 표시됨 (선택된 상태)
```

**확인 방법:**
```
오른쪽 상단에 "healthcount" 표시되면 OK
```

### 4.2 "SQL" 탭 클릭

**위치:**
```
오른쪽 화면 상단 메뉴

[구조] [SQL] [검색] [쿼리] [내보내기] [가져오기] ...
       ↑
     여기 클릭!
```

**클릭하면:**
```
SQL 쿼리 입력 화면으로 변경됨
```

### 4.3 SQL 화면 설명

```
┌─────────────────────────────────────────────────────────┐
│ healthcount 데이터베이스에서 SQL 쿼리 실행                 │
├─────────────────────────────────────────────────────────┤
│                                                          │
│ ┌────────────────────────────────────────────────────┐ │
│ │ -- SQL 쿼리를 여기에 입력하세요                       │ │
│ │                                                      │ │
│ │                                                      │ │
│ │                                                      │ │
│ │                                                      │ │
│ └────────────────────────────────────────────────────┘ │
│                                                          │
│ 또는 파일에서 가져오기: ↓                                 │
│                                                          │
│ ┌────────────────────────────────────────────────────┐ │
│ │ 위치:                                               │ │
│ │ [ 파일 선택 ] 아직 선택된 파일 없음                   │ │ ← 여기!
│ │                                                      │ │
│ │ 형식: SQL ▼                                          │ │
│ │                                                      │ │
│ │ [ 실행 ] ← 나중에 클릭                                │ │
│ └────────────────────────────────────────────────────┘ │
│                                                          │
└─────────────────────────────────────────────────────────┘
```

### 4.4 "파일 선택" 버튼 클릭

**화면 중간쯤 스크롤:**
```
"또는 파일에서 가져오기:" 섹션 찾기
```

**"파일 선택" 버튼 클릭:**
```
[ 파일 선택 ] 아직 선택된 파일 없음
    ↑
  여기 클릭!
```

**Windows 파일 탐색기 열림:**
```
┌─────────────────────────────────────────────┐
│ 파일 열기                              [_][□][X]│
├─────────────────────────────────────────────┤
│ 파일 이름: [                        ] [열기] │
│ 파일 형식: 모든 파일 (*.*)              ▼   │
│                                              │
│ [빠른 실행]                                   │
│   바탕 화면                                   │
│   다운로드                                    │
│   문서                                       │
│   내 PC                                      │
│                                              │
└─────────────────────────────────────────────┘
```

### 4.5 schema.sql 파일 찾기

**Step 1: C 드라이브로 이동**
```
왼쪽 "내 PC" 클릭
→ "로컬 디스크 (C:)" 더블클릭
```

**Step 2: MCP_health 폴더 찾기**
```
C 드라이브 폴더 목록에서:
- Program Files
- Windows
- Users
- MCP_health  ← 이것 더블클릭!
```

**전체 경로:**
```
C:\MCP_health\
```

**Step 3: sql 폴더 열기**
```
MCP_health 폴더 안에서:
- api
- assets
- docs
- pages
- sql  ← 이것 더블클릭!
```

**Step 4: schema.sql 선택**
```
sql 폴더 안에서:
- schema.sql  ← 이것 클릭!

⚠️ 파일이 없다면?
→ 방금 생성한 schema.sql 파일을 찾으세요!
→ 위치: C:\MCP_health\sql\schema.sql

파일 선택되면 파란색으로 강조됨
```

**Step 5: "열기" 버튼 클릭**
```
오른쪽 하단 [열기] 버튼 클릭
```

### 4.6 파일 선택 확인

**phpMyAdmin으로 돌아옴:**
```
┌────────────────────────────────────────────────────┐
│ 위치:                                               │
│ [ 파일 선택 ] C:\MCP_health\sql\schema.sql         │ ← 경로 표시됨!
│                                                     │
│ 형식: SQL ▼                                         │
└────────────────────────────────────────────────────┘

경로가 보이면 성공! ✅
```

### 4.7 형식 확인

**"형식" 드롭다운:**
```
형식: SQL ▼

SQL로 되어있으면 OK! (기본값)
```

**다른 형식들:**
```
- SQL      ← 이것 사용! ✅
- CSV
- Excel
- JSON
- XML
...
```

### 4.8 "실행" 버튼 클릭

**위치:**
```
파일 선택 아래
[ 실행 ] ← 클릭!
```

**클릭하면:**
```
1. 화면이 잠깐 로딩됨 (1-3초)
2. SQL 파일 내용이 실행됨
3. 6개 테이블 생성됨
```

### 4.9 실행 중...

**로딩 표시:**
```
┌─────────────────────────────┐
│  처리 중...                  │
│  ●●●●●○○○○○                │
└─────────────────────────────┘

2-5초 정도 소요 (파일 크기에 따라 다름)
```

**실행되는 내용 (schema.sql):**
```sql
-- 1. users 테이블 생성
CREATE TABLE users (...);

-- 2. workouts 테이블 생성
CREATE TABLE workouts (...);

-- 3. user_goals 테이블 생성
CREATE TABLE user_goals (...);

-- 4. workout_stats 테이블 생성
CREATE TABLE workout_stats (...);

-- 5. shared_workouts 테이블 생성
CREATE TABLE shared_workouts (...);

-- 6. weekly_reports 테이블 생성
CREATE TABLE weekly_reports (...);

-- 인덱스, 트리거, 뷰 등도 함께 생성됨
```

---

## 5. 생성 결과 확인

### 5.1 성공 메시지

```
┌─────────────────────────────────────────────┐
│ ✓ 가져오기가 성공적으로 끝났습니다.            │
│   6개의 쿼리가 실행되었습니다.                │
└─────────────────────────────────────────────┘

초록색 체크와 함께 이 메시지 나오면 성공! 🎉
```

### 5.2 테이블 목록 확인

**왼쪽 사이드바:**
```
📁 healthcount
  ├─ 📋 users                    ← 생성됨!
  ├─ 📋 workouts                 ← 생성됨!
  ├─ 📋 user_goals               ← 생성됨!
  ├─ 📋 workout_stats            ← 생성됨!
  ├─ 📋 shared_workouts          ← 생성됨!
  └─ 📋 weekly_reports           ← 생성됨!

6개 테이블 모두 보이면 성공! ✅
```

**오른쪽 화면:**
```
┌─────────────────────────────────────────────┐
│ healthcount (6)                 ← 6개 표시   │
├─────────────────────────────────────────────┤
│ [구조] [SQL] [검색] ...                      │
│                                              │
│ 테이블               행수    종류    정렬      │
│ ─────────────────────────────────────────── │
│ users                0     InnoDB   utf8... │
│ workouts             0     InnoDB   utf8... │
│ user_goals           0     InnoDB   utf8... │
│ workout_stats        0     InnoDB   utf8... │
│ shared_workouts      0     InnoDB   utf8... │
│ weekly_reports       0     InnoDB   utf8... │
│                                              │
│ 총 6개 테이블                                 │
└─────────────────────────────────────────────┘

"행수"가 모두 0 → 정상! (아직 데이터가 없으니까)
```

### 5.3 테이블 구조 확인

**users 테이블 클릭:**
```
왼쪽 사이드바에서 "users" 클릭
```

**구조 탭:**
```
┌─────────────────────────────────────────────┐
│ users 테이블                                  │
├─────────────────────────────────────────────┤
│ [구조] [찾아보기] [SQL] [검색] ...            │
│                                              │
│ 필드명          타입         Null   기본값    │
│ ───────────────────────────────────────────│
│ id            INT(11)      아니오  AUTO...  │
│ username      VARCHAR(50)  아니오           │
│ email         VARCHAR(100) 아니오           │
│ password_hash VARCHAR(255) 아니오           │
│ created_at    TIMESTAMP    아니오  CURREN..│
│ updated_at    TIMESTAMP    아니오  CURREN..│
│                                              │
│ 인덱스:                                       │
│ PRIMARY KEY (id)                             │
│ UNIQUE KEY (email)                           │
│ UNIQUE KEY (username)                        │
└─────────────────────────────────────────────┘

필드가 제대로 보이면 성공! ✅
```

### 5.4 SQL 쿼리로 확인

**SQL 탭 클릭:**
```
상단 메뉴에서 [SQL] 클릭
```

**쿼리 입력:**
```sql
SHOW TABLES;
```

**실행 결과:**
```
┌────────────────────────┐
│ Tables_in_healthcount  │
├────────────────────────┤
│ shared_workouts        │
│ user_goals             │
│ users                  │
│ weekly_reports         │
│ workout_stats          │
│ workouts               │
└────────────────────────┘

6개 행 반환됨 ✅
```

---

## 6. 문제 해결

### 6.1 "파일이 너무 큽니다" 에러

```
에러: 업로드한 파일이 php.ini의 upload_max_filesize 지시어를 초과합니다.

원인:
schema.sql 파일이 기본 업로드 제한(2MB)을 초과

해결:
방법 1: php.ini 수정
1. XAMPP Control Panel → Apache → Config → PHP (php.ini)
2. 찾기: upload_max_filesize = 2M
3. 변경: upload_max_filesize = 10M
4. 찾기: post_max_size = 8M
5. 변경: post_max_size = 10M
6. 저장 후 Apache 재시작

방법 2: 명령줄 사용 (아래 섹션 7 참고)
```

### 6.2 "SQL 구문 에러" 발생

```
에러: #1064 - You have an error in your SQL syntax...

원인:
- 잘못된 SQL 파일
- MySQL 버전 불일치
- 파일 인코딩 문제

해결:
1. schema.sql 파일 다시 다운로드
2. UTF-8 인코딩 확인
3. 메모장에서 열어서 내용 확인
4. 파일이 깨지지 않았는지 확인
```

### 6.3 "테이블이 이미 존재합니다"

```
에러: Table 'users' already exists

원인:
이미 테이블이 생성되어 있음

해결:
1. 왼쪽에서 healthcount 클릭
2. 각 테이블 선택 → 삭제
3. 또는 데이터베이스 전체 삭제 후 재생성
```

### 6.4 phpMyAdmin 접속 안됨

```
에러: 이 사이트에 연결할 수 없습니다

원인:
- Apache 실행 안됨
- MySQL 실행 안됨
- 포트 충돌

해결:
1. XAMPP Control Panel 확인
2. Apache/MySQL 초록색인지 확인
3. 아니면 Start 클릭
4. 에러 나오면 포트 충돌 해결 (XAMPP 가이드 참고)
```

---

## 7. 직접 SQL 실행 방법

### 7.1 SQL 쿼리 입력창 사용

**파일 없이 직접 실행:**

```
1. healthcount 데이터베이스 선택
2. [SQL] 탭 클릭
3. 큰 입력창에 SQL 코드 붙여넣기
```

**schema.sql 파일 열기:**
```
1. 메모장에서 C:\MCP_health\sql\schema.sql 열기
2. 전체 선택 (Ctrl+A)
3. 복사 (Ctrl+C)
```

**phpMyAdmin에 붙여넣기:**
```
1. SQL 입력창 클릭
2. 붙여넣기 (Ctrl+V)
3. [실행] 버튼 클릭
```

### 7.2 명령줄에서 실행 (고급)

**Windows CMD:**
```cmd
cd C:\xampp\mysql\bin
mysql -u root healthcount < C:\MCP_health\sql\schema.sql
```

**PowerShell:**
```powershell
cd C:\xampp\mysql\bin
.\mysql -u root healthcount < C:\MCP_health\sql\schema.sql
```

**XAMPP Shell:**
```bash
mysql -u root healthcount < /c/MCP_health/sql/schema.sql
```

---

## 8. 추가 팁

### 8.1 데이터 백업

**내보내기:**
```
1. healthcount 선택
2. [내보내기] 탭
3. 형식: SQL
4. [실행]
5. healthcount.sql 다운로드 ✅
```

### 8.2 데이터 초기화

**모든 테이블 비우기:**
```sql
TRUNCATE TABLE users;
TRUNCATE TABLE workouts;
TRUNCATE TABLE user_goals;
TRUNCATE TABLE workout_stats;
TRUNCATE TABLE shared_workouts;
TRUNCATE TABLE weekly_reports;
```

**데이터베이스 삭제 후 재생성:**
```
1. 왼쪽에서 healthcount 우클릭
2. "데이터베이스 삭제" 선택
3. 확인
4. 처음부터 다시 생성
```

### 8.3 샘플 데이터 입력

**테스트용 사용자 추가:**
```sql
INSERT INTO users (username, email, password_hash) 
VALUES ('testuser', 'test@example.com', 'test1234');
```

**실행 방법:**
```
1. [SQL] 탭
2. 위 쿼리 입력
3. [실행]
```

---

## 9. 체크리스트

### 완료 확인

```
✅ Apache/MySQL 실행 (초록색)
✅ http://localhost/phpmyadmin 접속
✅ "New" 클릭
✅ 데이터베이스 이름: healthcount 입력
✅ 정렬: utf8mb4_general_ci 선택
✅ "만들기" 클릭
✅ 성공 메시지 확인
✅ healthcount 선택
✅ [SQL] 탭 클릭
✅ "파일 선택" 클릭
✅ schema.sql 찾아서 선택
✅ "실행" 클릭
✅ 성공 메시지 확인
✅ 6개 테이블 생성 확인

모두 체크되면 완료! 🎉
```

---

## 10. 다음 단계

### 데이터베이스 생성 완료 후:

```
1. Database.php 설정 확인
   - $db_name = "healthcount" ✅
   - $username = "root" ✅
   - $password = "" ✅

2. API 테스트
   http://localhost/healthcount/test-api.html

3. 회원가입 테스트
   http://localhost/healthcount/pages/register.html

4. 실제 데이터 입력 및 확인
   phpMyAdmin에서 users 테이블 확인
```

---

**🎉 축하합니다! 데이터베이스 설정 완료!**

**이제 HealthCount API가 데이터를 저장할 준비가 되었습니다!** 💪

