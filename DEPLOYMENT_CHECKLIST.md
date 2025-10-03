# ✅ 닷홈 배포 체크리스트

## 🚀 빠른 배포 가이드 (30분 완성!)

---

## 📝 **사전 준비 (5분)**

```
□ 닷홈 계정 생성
  → https://www.dothome.co.kr
  
□ 무료 호스팅 신청
  → 도메인: yourid.dothome.co.kr
  
□ FileZilla 다운로드
  → https://filezilla-project.org/

□ FTP 정보 메모
  - FTP 주소: ftp.yourid.dothome.co.kr
  - 아이디: yourid
  - 비밀번호: ******
  - DB 이름: yourid
```

---

## 🛠️ **배포 준비 (5분)**

### **Step 1: 배포 준비 스크립트 실행**

```batch
# 더블클릭 실행:
prepare-deployment.bat

→ 자동으로 배포용 폴더 생성됨
→ C:\xampp\htdocs\healthcount_deploy\
```

### **Step 2: Database.php 수정**

```
파일: healthcount_deploy/api/config/Database.php

수정:
private $db_name = 'yourid';       ← 닷홈 아이디
private $username = 'yourid';      ← 닷홈 아이디
private $password = 'your_pass';   ← 닷홈 비밀번호

주석 처리:
// if ($this->is_development) {
//     ...개발 환경 설정...
// }
```

### **Step 3: index.php 수정**

```
파일: healthcount_deploy/api/index.php
줄: 61

수정:
$basePath = '/api';  ← /healthcount/api에서 변경!
```

---

## 📤 **FTP 업로드 (10분)**

### **Step 1: FileZilla 연결**

```
파일 → 사이트 관리자 (Ctrl+S)

호스트: ftp.yourid.dothome.co.kr
포트: 21
프로토콜: FTP
암호화: 일반 FTP
로그온 유형: 일반
사용자: yourid
비밀번호: ******

→ 연결 클릭
```

### **Step 2: 파일 업로드**

```
왼쪽 (로컬):
C:\xampp\htdocs\healthcount_deploy\

오른쪽 (서버):
/html/

업로드:
□ api/ (전체)
□ assets/ (전체)
□ pages/ (전체)
□ index.html
□ .htaccess
□ favicon.ico (있다면)

⏱️ 5-10분 소요
```

---

## 🗄️ **데이터베이스 설정 (5분)**

### **Step 1: phpMyAdmin 접속**

```
URL:
https://www.dothome.co.kr/web/free/phpmyadmin.php

로그인:
사용자명: yourid
비밀번호: ******
```

### **Step 2: SQL 실행**

```
1. 왼쪽 사이드바에서 "yourid" 클릭
2. 상단 "SQL" 탭 클릭
3. 방법 선택:

옵션 A: 파일 업로드
- "파일 선택" 클릭
- healthcount_deploy/sql/schema.sql 선택
- "실행" 클릭

옵션 B: 직접 붙여넣기
- schema.sql을 메모장으로 열기
- 전체 복사 (Ctrl+A → Ctrl+C)
- SQL 입력창에 붙여넣기
- "실행" 클릭
```

### **Step 3: 테이블 확인**

```
왼쪽에서 yourid 클릭

테이블 6개 확인:
□ users
□ workouts
□ user_goals
□ workout_stats
□ shared_workouts
□ weekly_reports

✅ 모두 있으면 성공!
```

---

## 🧪 **최종 테스트 (5분)**

### **1. API 테스트**

```
URL:
http://yourid.dothome.co.kr/api/

예상:
{
  "success": true,
  "message": "HealthCount API v1.0",
  ...
}

✅ JSON 응답 확인!
```

### **2. 메인 페이지**

```
URL:
http://yourid.dothome.co.kr/

확인:
□ 페이지 정상 표시
□ CSS 로딩 확인
□ 이미지 표시 확인
```

### **3. 회원가입**

```
URL:
http://yourid.dothome.co.kr/pages/register.html

테스트:
□ 폼 작성
□ 제출
□ 성공 메시지 확인
```

### **4. 로그인**

```
□ 방금 가입한 계정으로 로그인
□ 메인 페이지로 이동 확인
□ 로그인 상태 유지 확인
```

### **5. 운동 기록**

```
URL:
http://yourid.dothome.co.kr/pages/workout-input.html

테스트:
□ 운동 정보 입력
□ 제출
□ 성공 메시지 확인
```

### **6. 기록 조회**

```
URL:
http://yourid.dothome.co.kr/pages/history.html

확인:
□ 입력한 운동 기록 표시
□ 통계 표시
□ 차트 표시
```

---

## 🎉 **완료!**

```
모든 체크박스가 체크되면:

✅ 배포 완료!
✅ 사이트 정상 작동!
✅ 인터넷에 공개됨!

공유하세요:
http://yourid.dothome.co.kr/
```

---

## ❌ **문제 해결**

### **500 에러**

```
원인: Database.php 설정 오류

해결:
1. FileZilla에서 api/config/Database.php 열기
2. DB 정보 재확인
3. 저장 후 재업로드
```

### **404 에러**

```
원인: api/index.php basePath 오류

해결:
1. api/index.php 61번 줄 확인
2. $basePath = '/api'; (맞음!)
3. 저장 후 재업로드
```

### **DB 연결 실패**

```
해결:
1. phpMyAdmin 접속 확인
2. 테이블 6개 존재 확인
3. Database.php 정보와 일치 확인
```

### **CSS 안 보임**

```
해결:
1. FileZilla에서 assets/ 폴더 확인
2. 전체 재업로드
3. 브라우저 새로고침 (Ctrl+F5)
```

---

## 📚 **자세한 가이드**

```
전체 가이드:
docs/DOTHOME_DEPLOYMENT_GUIDE.md

문제 해결:
docs/FIX_404_ERROR.md
docs/TROUBLESHOOTING_FAILED_TO_FETCH.md
```

---

## 📞 **도움말**

### **닷홈 고객센터**

```
홈페이지: https://www.dothome.co.kr
Q&A 게시판: 무료 호스팅도 문의 가능
FAQ: 자주 묻는 질문 참고
```

### **FileZilla 도움말**

```
공식 문서: https://filezilla-project.org/
위키: https://wiki.filezilla-project.org/
```

---

## 🎯 **시간별 체크포인트**

```
00:00 - 시작!
00:05 - 닷홈 계정 생성 완료
00:10 - FileZilla 설치 완료
00:15 - 배포 파일 준비 완료
00:20 - FTP 업로드 완료
00:25 - 데이터베이스 설정 완료
00:30 - 테스트 완료! 🎉

총 소요 시간: 30분
```

---

**🚀 지금 바로 시작하세요!**

**배포는 생각보다 쉽습니다!** 💪

