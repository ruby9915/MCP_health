# 🚨 404 에러 완벽 해결 가이드

## 📋 에러 증상

```json
{
  "status": 404,
  "data": {
    "success": false,
    "message": "요청한 리소스를 찾을 수 없습니다."
  }
}
```

**의미:** Apache가 요청한 API 경로를 찾을 수 없음

---

## 🔍 원인 분석 (5가지)

### **1️⃣ Apache mod_rewrite가 비활성화됨 (가장 흔함! 90%)**

```
.htaccess 파일이 있어도 작동 안함!

이유:
Apache의 URL 재작성 모듈이 꺼져있음
→ /api/users/register를 index.php로 라우팅 못함
→ 404 에러!
```

### **2️⃣ .htaccess 파일이 없거나 잘못됨**

```
필요한 파일:
- C:\xampp\htdocs\healthcount\.htaccess
- C:\xampp\htdocs\healthcount\api\.htaccess

없으면:
→ URL 재작성 규칙 없음
→ 404 에러!
```

### **3️⃣ AllowOverride가 None으로 설정됨**

```
Apache 설정에서 .htaccess 사용이 차단됨

httpd.conf에서:
<Directory "C:/xampp/htdocs">
    AllowOverride None  ← 이거!
</Directory>

None이면 .htaccess 무시됨!
```

### **4️⃣ 프로젝트 경로 문제**

```
잘못된 경로:
http://localhost/api/users/register
→ C:\xampp\htdocs\api\ 를 찾음 (없음!)

올바른 경로:
http://localhost/healthcount/api/users/register
→ C:\xampp\htdocs\healthcount\api\ 를 찾음 (있음!)
```

### **5️⃣ api/index.php 파일이 없음**

```
파일 확인:
C:\xampp\htdocs\healthcount\api\index.php

없으면:
→ 라우터가 없어서 처리 불가
→ 404 에러!
```

---

## ✅ 해결 방법 (단계별)

### **Step 1: mod_rewrite 활성화 (필수! ⚡)**

#### **방법 A: XAMPP Control Panel 사용**

1. **XAMPP Control Panel** 열기
2. **Apache** 옆 **[Config]** 버튼 클릭
3. **Apache (httpd.conf)** 선택
4. 메모장에서 파일 열림

#### **방법 B: 직접 파일 열기**

```
C:\xampp\apache\conf\httpd.conf
```

메모장 또는 VS Code로 열기

#### **수정할 내용:**

**찾기 (Ctrl+F):**
```
LoadModule rewrite_module modules/mod_rewrite.so
```

**확인:**
```apache
# 만약 이렇게 되어있으면:
#LoadModule rewrite_module modules/mod_rewrite.so
      ↑ 앞에 # 있음 (주석 처리됨)

# 이렇게 변경:
LoadModule rewrite_module modules/mod_rewrite.so
      ↑ # 삭제!
```

**저장:** `Ctrl+S`

---

### **Step 2: AllowOverride 설정 변경 (필수! ⚡)**

**같은 httpd.conf 파일에서:**

**찾기 (Ctrl+F):**
```
<Directory "C:/xampp/htdocs">
```

**확인 및 수정:**

**변경 전:**
```apache
<Directory "C:/xampp/htdocs">
    Options Indexes FollowSymLinks Includes ExecCGI
    AllowOverride None  ← 이거를
    Require all granted
</Directory>
```

**변경 후:**
```apache
<Directory "C:/xampp/htdocs">
    Options Indexes FollowSymLinks Includes ExecCGI
    AllowOverride All  ← All로 변경!
    Require all granted
</Directory>
```

**저장:** `Ctrl+S`

---

### **Step 3: Apache 재시작 (필수! ⚡)**

#### **XAMPP Control Panel에서:**

1. **Apache** 옆 **[Stop]** 버튼 클릭
2. 2초 대기
3. **Apache** 옆 **[Start]** 버튼 클릭
4. 초록색 **Running** 확인

#### **또는 명령어:**

```cmd
C:\xampp\apache\bin\httpd.exe -k restart
```

---

### **Step 4: .htaccess 파일 확인**

#### **4-1. 루트 .htaccess 확인**

**파일 위치:**
```
C:\xampp\htdocs\healthcount\.htaccess
```

**파일이 있는지 확인:**
```cmd
dir C:\xampp\htdocs\healthcount\.htaccess
```

**없으면 파일이 숨겨진 것일 수 있음!**

**숨김 파일 표시:**
```
Windows 탐색기 → 보기 → 숨김 항목 체크
```

#### **4-2. api/.htaccess 확인**

**파일 위치:**
```
C:\xampp\htdocs\healthcount\api\.htaccess
```

**내용 확인:**
```apache
RewriteEngine On

# API 요청을 index.php로 라우팅
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]

# CORS 헤더 설정
Header set Access-Control-Allow-Origin "*"
Header set Access-Control-Allow-Methods "GET, POST, PUT, DELETE, OPTIONS"
Header set Access-Control-Allow-Headers "Content-Type, Authorization"
```

**이 내용이 있어야 함!**

---

### **Step 5: 파일 존재 확인**

#### **필수 파일 체크:**

```cmd
# PowerShell에서 실행:
Test-Path C:\xampp\htdocs\healthcount\api\index.php
Test-Path C:\xampp\htdocs\healthcount\api\.htaccess
Test-Path C:\xampp\htdocs\healthcount\.htaccess
```

**결과:**
```
True  ← 모두 True여야 함!
True
True
```

**False가 나오면 파일 없음!**

---

### **Step 6: URL 경로 확인**

#### **올바른 URL:**

```
✅ http://localhost/healthcount/api/
✅ http://localhost/healthcount/api/users/register
✅ http://localhost/healthcount/test-api.html

❌ http://localhost/api/
❌ http://localhost/api/users/register
❌ http://localhost/test-api.html
```

**healthcount 경로가 반드시 포함되어야 함!**

---

## 🧪 테스트 방법

### **1단계: 기본 API 접속**

```
브라우저 주소창:
http://localhost/healthcount/api/
```

**성공:**
```json
{
  "success": true,
  "message": "HealthCount API v1.0",
  "endpoints": { ... }
}
```

**실패 (HTML 에러 페이지):**
```html
<!DOCTYPE HTML PUBLIC "-//IETF//DTD HTML 2.0//EN">
<html><head>
<title>404 Not Found</title>
...
```
→ mod_rewrite 문제!

---

### **2단계: .htaccess 작동 확인**

**테스트 파일 생성:**

`C:\xampp\htdocs\healthcount\api\test.php`

```php
<?php
echo "✅ 직접 접근 성공!";
?>
```

**테스트 1: 직접 접근**
```
http://localhost/healthcount/api/test.php
→ "✅ 직접 접근 성공!" 보여야 함
```

**테스트 2: .htaccess 라우팅**
```
http://localhost/healthcount/api/test
→ "요청한 리소스를 찾을 수 없습니다" 메시지

이것이 정상! (test.php로 라우팅 안됨)
```

---

### **3단계: mod_rewrite 작동 확인**

**Apache 모듈 확인 페이지:**

`C:\xampp\htdocs\healthcount\check-modules.php`

```php
<?php
phpinfo();
?>
```

**접속:**
```
http://localhost/healthcount/check-modules.php
```

**찾기 (Ctrl+F):**
```
mod_rewrite
```

**확인:**
```
Loaded Modules에 mod_rewrite 있어야 함!
```

---

## 🐛 추가 문제 해결

### **문제 1: "Internal Server Error" (500 에러)**

```
원인:
.htaccess 문법 오류

해결:
1. Apache error.log 확인:
   C:\xampp\apache\logs\error.log

2. 마지막 줄 에러 메시지 확인

3. .htaccess 파일 다시 생성
```

---

### **문제 2: mod_rewrite 활성화했는데도 404**

```
원인:
Apache가 재시작 안됨

해결:
1. XAMPP에서 Apache 완전 종료
2. 5초 대기
3. Apache 다시 시작
4. 또는 컴퓨터 재부팅
```

---

### **문제 3: .htaccess 파일이 사라짐**

```
원인:
Windows가 숨김 파일로 처리

해결:
1. Windows 탐색기 열기
2. 보기 → 옵션 → 폴더 및 검색 옵션 변경
3. 보기 탭
4. "숨김 파일, 폴더 및 드라이브 표시" 선택
5. "알려진 파일 형식의 파일 확장명 숨기기" 해제
6. 확인
```

---

### **문제 4: CORS 에러 (다른 포트에서 접근 시)**

```
에러:
Access to fetch at 'http://localhost/healthcount/api/users/register' 
from origin 'http://localhost:3000' has been blocked by CORS policy

해결:
api/index.php 맨 위 확인:
header('Access-Control-Allow-Origin: *');  ← 이미 있음!

그래도 안되면 api/.htaccess에 추가:
Header always set Access-Control-Allow-Origin "*"
```

---

## 📝 완벽한 해결 체크리스트

```
httpd.conf 설정:
□ LoadModule rewrite_module 활성화 (# 제거)
□ AllowOverride All 설정
□ Apache 재시작함

파일 확인:
□ C:\xampp\htdocs\healthcount\api\index.php 존재
□ C:\xampp\htdocs\healthcount\api\.htaccess 존재
□ C:\xampp\htdocs\healthcount\.htaccess 존재

테스트:
□ http://localhost/healthcount/api/ 접속 가능
□ JSON 응답 받음 (HTML 아님!)
□ phpinfo()에서 mod_rewrite 확인됨

최종 확인:
□ test-api.html에서 "API 정보 확인" 성공
□ 회원가입 API 호출 성공
□ 404 에러 사라짐 ✅
```

---

## 🎯 빠른 해결 (TL;DR)

### **5분 해결법:**

```apache
# 1. httpd.conf 열기
C:\xampp\apache\conf\httpd.conf

# 2. 찾아서 수정
찾기: #LoadModule rewrite_module
변경: LoadModule rewrite_module (# 제거)

찾기: AllowOverride None
변경: AllowOverride All

# 3. 저장 후 Apache 재시작
XAMPP Control Panel → Apache Stop → Start

# 4. 테스트
http://localhost/healthcount/api/
```

---

## 🔧 자동 수정 스크립트 (고급)

**주의: 관리자 권한 필요!**

`fix-404.bat` 파일 생성:

```batch
@echo off
echo HealthCount 404 에러 자동 수정 도구
echo.

echo [1/3] httpd.conf 백업 중...
copy "C:\xampp\apache\conf\httpd.conf" "C:\xampp\apache\conf\httpd.conf.backup"

echo [2/3] mod_rewrite 활성화 중...
powershell -Command "(gc C:\xampp\apache\conf\httpd.conf) -replace '#LoadModule rewrite_module', 'LoadModule rewrite_module' | Out-File -encoding ASCII C:\xampp\apache\conf\httpd.conf"

echo [3/3] AllowOverride 설정 중...
powershell -Command "(gc C:\xampp\apache\conf\httpd.conf) -replace 'AllowOverride None', 'AllowOverride All' | Out-File -encoding ASCII C:\xampp\apache\conf\httpd.conf"

echo.
echo ✅ 수정 완료!
echo.
echo 다음 단계:
echo 1. XAMPP Control Panel에서 Apache 재시작
echo 2. http://localhost/healthcount/api/ 접속 테스트
echo.
pause
```

**실행:**
```
마우스 우클릭 → "관리자 권한으로 실행"
```

---

## 📚 관련 문서

- `QUICK_START.md` - 전체 설치 가이드
- `docs/TROUBLESHOOTING_FAILED_TO_FETCH.md` - "Failed to fetch" 에러
- `docs/XAMPP_COMPLETE_GUIDE.md` - XAMPP 완벽 가이드

---

## 🆘 여전히 404 에러가 나면?

### **1. Apache 에러 로그 확인**

```
C:\xampp\apache\logs\error.log
```

메모장으로 열어서 **맨 아래 줄** 확인

### **2. Apache 접근 로그 확인**

```
C:\xampp\apache\logs\access.log
```

404 에러가 기록되는지 확인

### **3. 브라우저 개발자 도구 (F12)**

```
Network 탭 → 실패한 요청 클릭
→ Headers 탭 → Status Code 확인
→ Response 탭 → 에러 메시지 확인
```

### **4. 직접 PHP 파일 테스트**

```
http://localhost/healthcount/api/index.php

직접 접근해서 에러 메시지 확인
```

---

**🎉 이제 404 에러가 해결되어야 합니다!**

**핵심: mod_rewrite 활성화 + AllowOverride All + Apache 재시작!** 💪

