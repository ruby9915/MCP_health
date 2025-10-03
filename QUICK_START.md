# 🚀 HealthCount 빠른 시작 가이드

## ⚡ 3분 안에 실행하기!

---

## 📝 **체크리스트**

실행 전 확인:

```
□ XAMPP 설치됨 (C:\xampp\)
□ Apache 실행 중 (초록색)
□ MySQL 실행 중 (초록색)
□ 프로젝트 파일 있음 (C:\MCP_health\)
```

---

## 🎯 **Step 1: 프로젝트를 XAMPP로 복사 (1분)**

### **방법 A: PowerShell 사용 (빠름! ⚡)**

1. **Windows 키 + X** 누르기
2. **"Windows PowerShell (관리자)"** 선택
3. 아래 명령어 **복사해서 붙여넣기**:

```powershell
Copy-Item -Path "C:\MCP_health" -Destination "C:\xampp\htdocs\healthcount" -Recurse
```

4. **Enter** 누르기
5. 완료! ✅

### **방법 B: 수동 복사 (쉬움!)**

1. **C:\MCP_health** 폴더 열기
2. 폴더 전체 **복사** (Ctrl+C)
3. **C:\xampp\htdocs\** 폴더 열기
4. **붙여넣기** (Ctrl+V)
5. 폴더 이름을 **healthcount**로 변경
6. 완료! ✅

### **결과 확인:**

```
C:\xampp\htdocs\healthcount\
  ├─ api\
  ├─ assets\
  ├─ pages\
  ├─ sql\
  ├─ docs\
  ├─ index.html
  ├─ test-api.html
  └─ test-db.php
```

---

## 🗄️ **Step 2: 데이터베이스 생성 (1분)**

### **2-1. phpMyAdmin 접속**

브라우저 주소창에 입력:
```
http://localhost/phpmyadmin
```

### **2-2. 데이터베이스 만들기**

1. 왼쪽 메뉴에서 **"New"** (또는 "새로 만들기") 클릭
2. **데이터베이스 이름:** `healthcount` 입력
3. **정렬:** `utf8mb4_general_ci` 선택
4. **"만들기"** 버튼 클릭

✅ 성공 메시지 확인!

### **2-3. 테이블 생성**

1. 왼쪽에서 **healthcount** 클릭
2. 상단 **"SQL"** 탭 클릭
3. **"파일 선택"** 버튼 클릭
4. 파일 선택: `C:\xampp\htdocs\healthcount\sql\schema.sql`
5. **"실행"** 버튼 클릭

✅ "6개의 쿼리가 실행되었습니다" 메시지 확인!

---

## 🧪 **Step 3: 연결 테스트 (30초)**

### **3-1. DB 연결 확인**

브라우저 주소창:
```
http://localhost/healthcount/test-db.php
```

**확인할 것:**
```
✅ 데이터베이스 연결 성공!
✅ 테이블 6개 모두 존재
✅ PHP 버전 표시됨
```

❌ **에러가 나면?**
- XAMPP에서 Apache/MySQL 실행 확인
- Database.php 파일 확인 (db_name = 'healthcount')

### **3-2. API 연결 확인**

브라우저 주소창:
```
http://localhost/healthcount/api/
```

**성공 화면:**
```json
{
  "success": true,
  "message": "HealthCount API v1.0",
  "endpoints": {
    "users": "/users/register, /users/login, ...",
    "workouts": "/workouts, /workouts/stats, ..."
  }
}
```

✅ JSON이 보이면 성공!
❌ HTML 에러 페이지가 나오면 `.htaccess` 문제 → 아래 확인

---

## 🎮 **Step 4: 전체 기능 테스트 (1분)**

### **API 테스트 페이지 열기**

브라우저 주소창:
```
http://localhost/healthcount/test-api.html
```

### **테스트 순서:**

**1. API 정보 확인**
```
"API 정보 확인" 버튼 클릭
→ success: true 보이면 OK!
```

**2. 회원가입**
```
사용자명: testuser
이메일: test@example.com
비밀번호: test1234
→ "회원가입 테스트" 클릭
→ "회원가입 성공" 확인!
```

**3. 로그인**
```
이메일: test@example.com
비밀번호: test1234
→ "로그인 테스트" 클릭
→ "로그인 성공" 확인!
→ 상단 "로그인됨 ✅" 표시 확인
```

**4. 운동 기록 생성**
```
운동: 데드리프트
중량: 180kg
세트: 5
렙: 5
→ "운동 기록 생성" 클릭
→ "생성 성공" 확인!
```

**5. 운동 기록 조회**
```
"전체 운동 기록" 버튼 클릭
→ 방금 만든 데드리프트 기록 보임!
```

🎉 **모두 성공하면 완료!**

---

## 🌐 **Step 5: 실제 페이지 사용 (바로 시작!)**

### **메인 페이지**
```
http://localhost/healthcount/
```

### **회원가입**
```
http://localhost/healthcount/pages/register.html
```

### **운동 기록 입력**
```
http://localhost/healthcount/pages/workout-input.html
```

### **운동 기록 조회**
```
http://localhost/healthcount/pages/history.html
```

### **프로필**
```
http://localhost/healthcount/pages/profile.html
```

---

## ❌ **문제 해결**

### **"Failed to fetch" 에러**

**원인:**
- 프로젝트가 htdocs에 없음
- DB 이름 불일치
- Apache/MySQL 실행 안됨

**해결:**
```
1. test-db.php 실행해서 에러 확인
2. docs/TROUBLESHOOTING_FAILED_TO_FETCH.md 참고
```

### **"404 Not Found" 에러**

**원인:**
- `.htaccess` 파일 없음
- Apache mod_rewrite 비활성화

**해결:**
```
1. C:\xampp\apache\conf\httpd.conf 열기
2. 찾기(Ctrl+F): LoadModule rewrite_module
3. 앞에 # 있으면 삭제
4. 저장 후 Apache 재시작
```

### **"Access Denied" 에러**

**원인:**
- MySQL 비밀번호 틀림

**해결:**
```
api/config/Database.php 열기:
$this->password = '';  // 비어있어야 함!
```

### **"Unknown database" 에러**

**원인:**
- healthcount DB 생성 안됨

**해결:**
```
1. http://localhost/phpmyadmin
2. 왼쪽에 healthcount 있는지 확인
3. 없으면 Step 2 다시 진행
```

---

## 🎯 **완료 확인**

모두 체크되면 성공! 🎉

```
□ http://localhost/healthcount/ 메인 페이지 보임
□ http://localhost/healthcount/api/ JSON 응답
□ test-db.php에서 6개 테이블 확인
□ test-api.html에서 회원가입 성공
□ test-api.html에서 로그인 성공
□ test-api.html에서 운동 기록 생성 성공
□ pages/register.html에서 회원가입 가능
□ pages/workout-input.html에서 운동 입력 가능
□ pages/history.html에서 기록 조회 가능
□ phpMyAdmin에서 users 테이블에 데이터 보임
```

---

## 📚 **다음 단계**

### **개발 계속하기:**
```
□ 디자인 커스터마이징
□ 추가 기능 구현
□ 테스트 데이터 입력
```

### **배포하기:**
```
□ dothome 계정 준비
□ FTP로 파일 업로드
□ DB 연결 정보 변경
□ 실제 도메인 테스트
```

### **더 알아보기:**
```
□ docs/LOCAL_SETUP_GUIDE.md - 로컬 환경 상세 가이드
□ docs/XAMPP_COMPLETE_GUIDE.md - XAMPP 완벽 가이드
□ docs/PHPMYADMIN_TUTORIAL.md - phpMyAdmin 사용법
□ docs/TROUBLESHOOTING_FAILED_TO_FETCH.md - 에러 해결
□ README.md - 프로젝트 전체 문서
```

---

## 🆘 **도움말**

### **문제가 해결 안되면:**

1. **브라우저 개발자 도구 (F12)** 열기
2. **Console** 탭에서 에러 메시지 확인
3. **Network** 탭에서 실패한 요청 확인
4. 에러 메시지를 정확히 기록
5. 해당 가이드 문서 참고

### **로그 파일 확인:**
```
PHP 에러:
C:\xampp\apache\logs\error.log

Apache 접근:
C:\xampp\apache\logs\access.log

MySQL 에러:
C:\xampp\mysql\data\[컴퓨터이름].err
```

---

**🎉 축하합니다! HealthCount가 실행되었습니다!**

**이제 운동 기록을 시작하세요! 💪**

