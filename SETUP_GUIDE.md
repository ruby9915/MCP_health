# 🚀 HealthCount 설치 가이드

## 📋 목차
1. [시작하기 전에](#시작하기-전에)
2. [로컬 개발 환경 설정](#로컬-개발-환경-설정)
3. [닷홈 배포](#닷홈-배포)
4. [문제 해결](#문제-해결)

---

## 🎯 시작하기 전에

### 필수 요구사항
- **로컬 개발:**
  - PHP 7.4 이상
  - MySQL 5.7 이상
  - Apache 웹 서버 (mod_rewrite 활성화)
  - XAMPP 또는 MAMP 권장

- **닷홈 배포:**
  - 닷홈 호스팅 계정
  - FileZilla 또는 FTP 클라이언트
  - MySQL 데이터베이스 접근 권한

---

## 💻 로컬 개발 환경 설정

### 1단계: 프로젝트 클론

```bash
# GitHub에서 클론
git clone https://github.com/your-username/healthcount.git

# 프로젝트 디렉토리로 이동
cd healthcount
```

### 2단계: 데이터베이스 설정 파일 생성

```bash
# Windows (PowerShell)
Copy-Item api/config/Database.example.php api/config/Database.php

# macOS/Linux
cp api/config/Database.example.php api/config/Database.php
```

### 3단계: Database.php 수정

```php
// api/config/Database.php 파일 열기

// 개발 환경 설정 (28-33번 줄) 확인
if ($this->is_development) {
    $this->host = 'localhost';
    $this->db_name = 'healthcount';  // ✅ 본인의 DB명으로 변경
    $this->username = 'root';
    $this->password = '';  // ✅ 본인의 MySQL 비밀번호로 변경
}
```

### 4단계: 프로젝트를 웹 서버에 배치

**XAMPP 사용 시:**
```bash
# 프로젝트를 htdocs로 복사 (Windows)
Copy-Item -Path . -Destination C:\xampp\htdocs\healthcount -Recurse

# 또는 심볼릭 링크 생성 (권장)
New-Item -ItemType SymbolicLink -Path C:\xampp\htdocs\healthcount -Target C:\path\to\healthcount
```

**macOS/Linux:**
```bash
# 심볼릭 링크 생성
ln -s /path/to/healthcount /Applications/XAMPP/htdocs/healthcount
```

### 5단계: 데이터베이스 생성

1. **phpMyAdmin 접속**
   ```
   http://localhost/phpmyadmin
   ```

2. **데이터베이스 생성**
   - 좌측 "새로 만들기" 클릭
   - 이름: `healthcount`
   - Collation: `utf8mb4_unicode_ci`
   - "만들기" 클릭

3. **테이블 생성**
   - "SQL" 탭 클릭
   - `sql/schema_dothome.sql` 파일 내용 복사
   - 붙여넣기 후 "실행" 클릭

### 6단계: 설치 확인

```
브라우저에서 접속:
http://localhost/healthcount/

API 테스트:
http://localhost/healthcount/api/
```

**정상 작동 시 JSON 응답:**
```json
{
  "success": true,
  "data": {
    "name": "HealthCount API",
    "version": "1.0.0",
    ...
  }
}
```

---

## 🌐 닷홈 배포

### 1단계: 배포 파일 준비

**Windows:**
```bash
# 배포 스크립트 실행
.\prepare-deployment.bat
```

**macOS/Linux:**
```bash
# 수동으로 배포 폴더 생성
mkdir healthcount_deploy
rsync -av --exclude-from='.gitignore' . healthcount_deploy/
```

### 2단계: Database.php 수정

```php
// healthcount_deploy/api/config/Database.php

// 닷홈 환경 설정 (8-12번 줄)
private $host = 'localhost';
private $db_name = 'your_dothome_id';      // ⚠️ 닷홈 아이디
private $username = 'your_dothome_id';     // ⚠️ 닷홈 아이디
private $password = 'your_db_password';    // ⚠️ 닷홈 비밀번호
```

### 3단계: 닷홈 데이터베이스 설정

1. **닷홈 관리자 페이지 접속**
   ```
   https://www.dothome.co.kr
   ```

2. **MySQL 관리 → phpMyAdmin**
   - 본인의 데이터베이스 선택 (예: your_id)
   - "SQL" 탭 클릭
   - `sql/schema_dothome.sql` 실행

### 4단계: FileZilla로 업로드

```
호스트: your_id.dothome.co.kr
사용자명: 닷홈 아이디
비밀번호: 닷홈 비밀번호
포트: 21

업로드 위치: /html/
업로드 파일: healthcount_deploy/* (전체)
```

### 5단계: 배포 확인

```
메인 페이지:
https://your_id.dothome.co.kr/

API 테스트:
https://your_id.dothome.co.kr/api/

환경 체크 (배포 후):
https://your_id.dothome.co.kr/check_environment.php
```

⚠️ **중요:** `check_environment.php` 테스트 후 삭제!

---

## 🔒 보안 주의사항

### GitHub에 올리면 안 되는 파일

✅ 이미 `.gitignore`에 설정되어 있습니다:

```
api/config/Database.php        # 실제 DB 정보 포함
check_environment.php          # 서버 정보 노출
test-*.html/php                # 테스트 파일
*_deploy/                      # 배포 폴더
```

### GitHub에 올리는 파일

✅ 안전하게 공유 가능:

```
api/config/Database.example.php   # 예시 파일
sql/schema_dothome.sql            # 스키마 파일
docs/                             # 문서
README.md                         # 프로젝트 설명
```

---

## 🛠️ 개발 워크플로우

### 1. 새로운 기능 개발

```bash
# 새 브랜치 생성
git checkout -b feature/new-feature

# 코드 작성
# ...

# 변경사항 커밋
git add .
git commit -m "feat: 새로운 기능 추가"

# GitHub에 푸시
git push origin feature/new-feature
```

### 2. 로컬 테스트

```
http://localhost/healthcount/
```

### 3. 배포 준비

```bash
# prepare-deployment.bat 실행
# Database.php 닷홈 정보 수정
# FileZilla 업로드
```

### 4. 프로덕션 테스트

```
https://your_id.dothome.co.kr/
```

---

## 📁 프로젝트 구조

```
healthcount/
├── api/                          # 백엔드 API
│   ├── config/
│   │   ├── Database.php          # ❌ Git 제외 (실제 설정)
│   │   └── Database.example.php  # ✅ Git 포함 (예시)
│   ├── controllers/              # API 컨트롤러
│   ├── models/                   # 데이터 모델
│   └── utils/                    # 유틸리티
├── assets/                       # 프론트엔드 리소스
│   ├── css/
│   ├── js/
│   └── images/
├── pages/                        # HTML 페이지
├── sql/                          # 데이터베이스 스키마
├── docs/                         # 문서
├── .gitignore                    # Git 제외 파일 목록
├── README.md                     # 프로젝트 설명
└── SETUP_GUIDE.md                # 이 파일
```

---

## 🐛 문제 해결

### Database connection failed

**원인:**
- Database.php 파일이 없음
- DB 접속 정보 오류

**해결:**
```bash
# 1. Database.example.php 복사
Copy-Item api/config/Database.example.php api/config/Database.php

# 2. Database.php 정보 확인
# - db_name: healthcount
# - username: root
# - password: (본인의 MySQL 비밀번호)
```

### 404 Not Found (API)

**원인:**
- mod_rewrite 비활성화

**해결:**
```bash
# Windows: fix-404-error.bat 실행
.\fix-404-error.bat

# 또는 수동으로 httpd.conf 수정
# AllowOverride All 설정 확인
```

### 500 Internal Server Error

**원인:**
- PHP 구문 오류
- .htaccess 설정 문제

**해결:**
1. 브라우저 Console (F12) 확인
2. Apache error.log 확인
3. `.htaccess` 임시 비활성화 테스트

---

## 📚 추가 문서

- **배포 가이드:** `DOTHOME_DEPLOY_GUIDE.md`
- **API 문서:** `docs/API_DOCUMENTATION.md` (추후 작성)
- **개발 가이드:** `docs/DEVELOPMENT_GUIDE.md` (추후 작성)

---

## 🤝 기여하기

1. Fork the Project
2. Create your Feature Branch (`git checkout -b feature/AmazingFeature`)
3. Commit your Changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the Branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 📝 라이선스

이 프로젝트는 MIT 라이선스를 따릅니다.

---

## 📞 지원

문제가 발생하면 [Issues](https://github.com/your-username/healthcount/issues)에 등록해주세요.

---

**Made with 💪 for HealthCount**

