# 🔧 배포 설정 가이드

## 📝 **수정 필요한 파일 2개**

---

## 1️⃣ **api/config/Database.php**

### **로컬 환경 (현재 상태) ✅**

```php
// 8-12번 줄 (닷홈 배포용 설정 - 주석)
private $host = 'localhost';
private $db_name = 'healthcount_db';  // 배포 시 수정
private $username = 'healthcount_user';  // 배포 시 수정
private $password = 'your_password';  // 배포 시 수정

// 28-33번 줄 (로컬 개발 환경 - 실제 사용중)
if ($this->is_development) {
    $this->host = 'localhost';
    $this->db_name = 'healthcount';  ✅ 수정 완료!
    $this->username = 'root';
    $this->password = '';
}
```

### **닷홈 배포 시 수정 ⚠️**

```php
// 8-12번 줄 수정 필요!
private $host = 'localhost';
private $db_name = 'yourid';  ← 닷홈 아이디로 변경!
private $username = 'yourid';  ← 닷홈 아이디로 변경!
private $password = 'your_dothome_password';  ← 닷홈 비밀번호로 변경!

// ✅ 개선: 자동 환경 감지 기능으로 개발/프로덕션 설정 분리
// localhost에서는 자동으로 로컬 DB 사용
// .dothome.co.kr 도메인에서는 자동으로 닷홈 설정 사용
// 더 이상 주석 처리 불필요!
```

### **예시 (닷홈 아이디가 'healthgym'인 경우)**

```php
private $host = 'localhost';
private $db_name = 'healthgym';  ✅
private $username = 'healthgym';  ✅
private $password = 'mypass1234';  ✅

// 개발 환경 설정 주석 처리
// if ($this->is_development) {
//     ... 주석!
// }
```

---

## 2️⃣ **api/index.php**

### **✅ 개선: 동적 경로 감지 자동화**

```php
// 기존 (하드코딩 - 문제 있음)
$basePath = '/healthcount/api';  ❌ 환경마다 수정 필요

// 개선 (동적 감지 - 자동)
$scriptName = dirname($_SERVER['SCRIPT_NAME']);
$basePath = $scriptName;  ✅ 자동 감지!

로컬: /healthcount/api 자동 감지
닷홈: /api 자동 감지
```

### **더 이상 수정 불필요! 🎉**

어떤 환경에 배포해도 자동으로 올바른 경로를 감지합니다.

---

## 🎯 **배포 절차 (요약)**

### **Step 1: prepare-deployment.bat 실행**

```batch
더블클릭 실행
→ C:\xampp\htdocs\healthcount_deploy\ 생성됨
```

### **Step 2: Database.php 수정 (닷홈 정보만 입력)**

```
파일: healthcount_deploy/api/config/Database.php

수정 위치: 8-12번 줄
private $db_name = 'yourid';  ← 닷홈 아이디
private $username = 'yourid';  ← 닷홈 아이디
private $password = '******';  ← 닷홈 비밀번호

✅ 자동 환경 감지로 개발/프로덕션 설정 자동 전환
더 이상 주석 처리 불필요!
```

### **Step 3: ~~index.php 수정~~ (불필요! ✅)**

```
✅ 동적 경로 감지 기능 추가로 수정 불필요!
어떤 환경에서도 자동으로 경로 인식
```

### **Step 4: FileZilla 업로드**

```
healthcount_deploy/ 내용을
서버 /html/ 폴더로 업로드
```

### **Step 5: phpMyAdmin에서 schema.sql 실행**

```
https://www.dothome.co.kr/web/free/phpmyadmin.php
→ SQL 탭 → schema.sql 실행
```

### **Step 6: 테스트**

```
http://yourid.dothome.co.kr/api/
→ JSON 응답 확인
```

---

## ⚠️ **주의사항**

### **1. 로컬과 배포 환경 구분**

```
로컬 (localhost):
- Database.php의 개발 환경 설정 사용
- $db_name = 'healthcount'
- $basePath = '/healthcount/api'

닷홈 (yourid.dothome.co.kr):
- Database.php의 프로덕션 설정 사용
- $db_name = 'yourid'
- $basePath = '/api'
```

### **2. 개발 환경 감지**

```php
// Database.php 20번 줄
$this->is_development = in_array($_SERVER['HTTP_HOST'] ?? 'localhost', [
    'localhost',
    '127.0.0.1',
    'localhost:8080',
    'healthcount.local'
]);

localhost → true (개발 환경)
yourid.dothome.co.kr → false (프로덕션)
```

### **3. 배포 후 로컬 환경은?**

```
로컬은 그대로 사용 가능! ✅

C:\MCP_health\ (원본 - 로컬용)
→ 계속 개발 가능

C:\xampp\htdocs\healthcount_deploy\ (배포용)
→ 서버에만 업로드
```

---

## 📋 **체크리스트**

### **배포 전 확인**

```
로컬 환경:
□ http://localhost/healthcount/api/ 정상 작동
□ Database.php: $db_name = 'healthcount' ✅
□ index.php: $basePath = '/healthcount/api' ✅
□ 모든 기능 테스트 완료

배포 파일:
□ prepare-deployment.bat 실행 완료
□ healthcount_deploy 폴더 생성됨
□ Database.php 수정 (닷홈 정보)
□ index.php 수정 (basePath)
□ 수정된 파일 저장

FTP 업로드:
□ FileZilla 연결 성공
□ healthcount_deploy 내용 업로드
□ /html/ 폴더에 모든 파일 확인

데이터베이스:
□ phpMyAdmin 접속 성공
□ schema.sql 실행 완료
□ 6개 테이블 생성 확인

최종 테스트:
□ http://yourid.dothome.co.kr/api/ JSON 응답
□ 회원가입 성공
□ 로그인 성공
□ 운동 기록 입력 성공

🎉 모두 체크되면 배포 완료!
```

---

## 🔄 **배포 후 로컬에서 계속 개발하기**

### **방법 1: Git 사용 (추천)**

```bash
# 로컬에서 개발
git add .
git commit -m "새 기능 추가"
git push

# 배포 폴더에서
git pull
# Database.php, index.php 다시 수정
# FTP 업로드
```

### **방법 2: 스크립트 재실행**

```batch
# 로컬에서 수정 완료 후
prepare-deployment.bat 다시 실행
→ 새로운 배포 폴더 생성
→ Database.php, index.php 수정
→ FTP 재업로드
```

### **방법 3: 직접 FTP로 수정**

```
FileZilla에서:
서버 파일 우클릭 → 보기/편집
→ 수정 후 저장
→ 자동 업로드
```

---

## 💡 **팁**

### **환경별 설정 파일 분리**

```php
// 더 나은 방법 (선택사항)
// config/Database.local.php (로컬용)
// config/Database.production.php (배포용)

// Database.php에서:
if (file_exists(__DIR__ . '/Database.local.php')) {
    require_once __DIR__ . '/Database.local.php';
} else {
    require_once __DIR__ . '/Database.production.php';
}
```

### **환경 변수 사용 (고급)**

```php
// .env 파일 생성
DB_HOST=localhost
DB_NAME=yourid
DB_USER=yourid
DB_PASS=******

// Database.php에서:
$this->db_name = getenv('DB_NAME');
$this->username = getenv('DB_USER');
$this->password = getenv('DB_PASS');
```

---

**🚀 준비되셨나요? 배포를 시작해보세요!** 💪


