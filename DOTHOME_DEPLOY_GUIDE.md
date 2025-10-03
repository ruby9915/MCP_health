# 🚀 HealthCount - 닷홈(Dothome) 배포 가이드

## 📋 목차
1. [배포 전 체크리스트](#배포-전-체크리스트)
2. [데이터베이스 설정](#데이터베이스-설정)
3. [파일 업로드](#파일-업로드)
4. [설정 파일 수정](#설정-파일-수정)
5. [환경 테스트](#환경-테스트)
6. [문제 해결](#문제-해결)

---

## 🔍 배포 전 체크리스트

### 필수 확인 사항
- [ ] 닷홈 계정 및 MySQL 데이터베이스 생성
- [ ] FileZilla 또는 FTP 클라이언트 설치
- [ ] 데이터베이스 접속 정보 확인 (호스트, DB명, 사용자명, 비밀번호)

### 닷홈 데이터베이스 정보 확인 방법
1. 닷홈 관리자 페이지 로그인
2. **호스팅 관리** → **MySQL 관리** 메뉴 접속
3. 다음 정보 확인 및 메모:
   - **DB 호스트:** `localhost` (대부분의 경우)
   - **DB 이름:** `닷홈아이디` (예: darknees9914)
   - **DB 사용자:** `닷홈아이디` (DB명과 동일)
   - **DB 비밀번호:** 설정한 비밀번호

---

## 🗄️ 데이터베이스 설정

### 1단계: phpMyAdmin 접속
```
닷홈 관리자 페이지 → MySQL 관리 → phpMyAdmin 버튼 클릭
```

### 2단계: 데이터베이스 선택
- 좌측 메뉴에서 본인의 데이터베이스 선택 (예: darknees9914)

### 3단계: SQL 파일 실행
1. 상단 **SQL** 탭 클릭
2. **파일에서 가져오기** 버튼 클릭
3. `sql/schema_dothome.sql` 파일 선택
4. **실행** 버튼 클릭

### 4단계: 테이블 생성 확인
- 좌측 메뉴에서 다음 테이블들이 생성되었는지 확인:
  - `users`
  - `workouts`
  - `user_goals`
  - `workout_stats`
  - `shared_workouts`
  - `weekly_reports`

---

## 📤 파일 업로드 (FileZilla)

### 1단계: FTP 접속 정보 입력
```
호스트: your_id.dothome.co.kr (또는 ftp.dothome.co.kr)
사용자명: 닷홈 아이디
비밀번호: 닷홈 비밀번호
포트: 21
```

### 2단계: 업로드할 디렉토리 이동
- 우측(서버): `/html` 디렉토리로 이동
- 좌측(로컬): 프로젝트 폴더 선택

### 3단계: 파일 업로드
다음 파일/폴더를 **모두 선택**하여 `/html` 디렉토리에 업로드:
```
✅ index.html
✅ .htaccess
✅ api/ (폴더 전체)
✅ assets/ (폴더 전체)
✅ pages/ (폴더 전체)
✅ check_environment.php (테스트용 - 나중에 삭제)
```

### 4단계: 파일명 대소문자 확인 (중요!)
Linux 서버는 대소문자를 구분합니다:
- ✅ `Database.php` (대문자 D) - 정확함
- ❌ `database.php` (소문자 d) - 오류 발생

확인 필요 파일:
- `/html/api/config/Database.php`

### 5단계: 파일 권한 확인
- 필요시 디렉토리 권한을 `755`로 설정
- PHP 파일 권한을 `644`로 설정

---

## ⚙️ 설정 파일 수정

### 1. Database.php 수정 (필수!)

FileZilla에서 `api/config/Database.php` 파일을 열어 다음 부분 수정:

```php
// 닷홈 환경 설정 (9-12줄)
private $host = 'localhost';
private $db_name = 'your_dothome_id';      // ⚠️ 닷홈 아이디로 변경
private $username = 'your_dothome_id';     // ⚠️ 닷홈 아이디로 변경
private $password = 'your_db_password';    // ⚠️ 실제 비밀번호로 변경
```

**예시:**
```php
private $host = 'localhost';
private $db_name = 'darknees9914';
private $username = 'darknees9914';
private $password = 'YourPassword123!';
```

> **참고:** 로컬 개발 환경(localhost)에서는 자동으로 `healthcount` DB를 사용하므로 별도 수정이 필요 없습니다.

---

## 🧪 환경 테스트

### 1단계: 환경 체크 페이지 접속
```
https://your_id.dothome.co.kr/check_environment.php
```

### 2단계: 체크 항목 확인
- ✅ PHP 버전 (7.4 이상 권장)
- ✅ 필수 PHP 확장 모듈 (PDO, pdo_mysql, json, mbstring)
- ✅ 데이터베이스 연결 성공
- ✅ 테이블 존재 확인 (users, workouts 등)

### 3단계: 메인 페이지 접속 테스트
```
https://your_id.dothome.co.kr/
```

### 4단계: API 테스트
```
https://your_id.dothome.co.kr/api/
```

정상적으로 작동하면 다음과 같은 JSON 응답을 받아야 합니다:
```json
{
  "success": true,
  "data": {
    "name": "HealthCount API",
    "version": "1.0.0",
    "endpoints": { ... }
  }
}
```

### ⚠️ 보안: 테스트 파일 삭제
테스트 완료 후 **반드시** `check_environment.php` 파일을 삭제하세요!
```
FileZilla에서 우클릭 → 삭제
```

---

## 🔧 문제 해결

### ❌ Internal Server Error (500)

#### 원인 1: .htaccess 설정 오류
**해결 방법:**
1. FileZilla로 `.htaccess` 파일 임시 삭제
2. 사이트 접속 테스트
3. 작동하면 `.htaccess` 파일 재업로드

#### 원인 2: PHP 버전 호환성
**확인 방법:**
```
check_environment.php 파일에서 PHP 버전 확인
```
**해결 방법:**
- 닷홈 관리자 페이지 → PHP 버전 변경 (7.4 이상 권장)

#### 원인 3: 파일 대소문자 문제
**확인 사항:**
- `Database.php` (대문자 D)인지 확인
- `database.php` (소문자 d)이면 파일명 변경

#### 원인 4: 파일 경로 또는 권한 문제
**해결 방법:**
```bash
디렉토리: 755
PHP 파일: 644
.htaccess: 644
```

### ❌ 데이터베이스 연결 실패

#### 체크리스트:
- [ ] Database.php의 DB명, 사용자명, 비밀번호 확인
- [ ] 닷홈 관리자 페이지에서 MySQL 서비스 활성화 확인
- [ ] phpMyAdmin 접속 가능 여부 확인

**올바른 설정 예시:**
```php
private $host = 'localhost';                  // ✅ 대부분 localhost
private $db_name = 'darknees9914';           // ✅ 닷홈 아이디
private $username = 'darknees9914';          // ✅ DB명과 동일
private $password = 'Engelss741*';           // ✅ 실제 비밀번호
```

### ❌ 404 Not Found (API 호출 시)

#### 원인: mod_rewrite 미작동
**해결 방법:**
- `api/.htaccess` 파일이 업로드되었는지 확인
- `<IfModule mod_rewrite.c>` 조건문으로 안전하게 처리됨

### ❌ CSS/JS 파일이 로드되지 않음

#### 원인: 경로 문제 또는 파일 누락
**확인 방법:**
1. 브라우저 개발자 도구(F12) → Console 탭 확인
2. 404 에러가 발생하는 파일 경로 확인

**해결 방법:**
- FileZilla에서 `assets` 폴더 전체가 업로드되었는지 확인

### ❌ 한글이 깨져 보임

**해결 방법:**
1. phpMyAdmin에서 데이터베이스 문자 집합 확인:
```sql
ALTER DATABASE your_db_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. PHP 파일 인코딩 확인: UTF-8 without BOM

---

## 📞 추가 지원

### 닷홈 고객센터
- 전화: 1661-9639
- 이메일: support@dothome.co.kr
- 평일 09:00~18:00

---

## ✅ 배포 완료 체크리스트

배포가 완료되면 다음을 확인하세요:

- [ ] 메인 페이지(`index.html`)가 정상 작동
- [ ] API 엔드포인트(`/api/`)가 JSON 응답 반환
- [ ] 데이터베이스 연결 성공
- [ ] 회원가입 페이지 작동
- [ ] 운동 기록 페이지 작동
- [ ] CSS/JS 파일 로딩 확인
- [ ] 이미지 파일 로딩 확인
- [ ] `check_environment.php` 파일 삭제 완료

---

## 🎉 축하합니다!

HealthCount가 성공적으로 배포되었습니다!

**다음 단계:**
1. 테스트 계정 생성
2. 운동 기록 테스트
3. 모바일 브라우저에서 접속 테스트
4. 친구들과 공유하기

---

## 📝 주요 개선 사항 (v1.1.0)

### 동적 경로 감지
- 하드코딩된 경로 제거
- 어떤 환경에서도 자동으로 경로 인식

### 환경별 자동 설정
- localhost: 자동으로 로컬 DB 사용
- .dothome.co.kr: 자동으로 닷홈 설정 사용

### 닷홈 호환성 강화
- `<IfModule>` 조건부 실행
- `@ini_set`으로 PHP 설정 적용
- Apache 모듈 미지원 환경 대응

---

**Made with 💪 for HealthCount**

