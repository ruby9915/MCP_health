# 🐙 GitHub 업로드 가이드

이 문서는 HealthCount 프로젝트를 GitHub에 업로드하는 방법을 안내합니다.

---

## 📋 준비사항

### 1. Git 설치 확인

```bash
git --version
```

**설치 안되어 있다면:**
- Windows: https://git-scm.com/download/win
- macOS: `brew install git`
- Linux: `sudo apt-get install git`

### 2. GitHub 계정
- https://github.com 에서 계정 생성

---

## 🚀 Step 1: 로컬 Git 저장소 초기화

### 프로젝트 디렉토리로 이동
```bash
cd C:\MCP_health
```

### Git 초기화
```bash
git init
```

### Git 사용자 설정 (최초 1회만)
```bash
git config --global user.name "Your Name"
git config --global user.email "your.email@example.com"
```

---

## 📁 Step 2: 중요! Database.php 안전 확인

### ⚠️ 민감 정보 보호

**반드시 확인하세요:**
```bash
# .gitignore 파일이 있는지 확인
Get-Content .gitignore | Select-String "Database.php"

# 출력 예시:
# api/config/Database.php  ✅ 이렇게 나와야 함!
```

### Database.php 제외 확인
```bash
# Git 추적 상태 확인
git status

# Database.php가 보이면 안됨!
# ❌ api/config/Database.php (보이면 위험!)
# ✅ api/config/Database.example.php (이것만 있어야 함)
```

**만약 Database.php가 보인다면:**
```bash
# .gitignore 파일 확인
notepad .gitignore

# 다음 줄이 있는지 확인:
api/config/Database.php
```

---

## 📦 Step 3: 파일 추가 및 커밋

### 모든 파일 스테이징
```bash
git add .
```

### 커밋
```bash
git commit -m "Initial commit: HealthCount v1.1.0

- 파워리프팅 스타일 다크 테마
- Big 3 운동 중심 설계
- 동적 환경 감지 기능
- RESTful API 구현
- 닷홈 배포 최적화"
```

---

## 🌐 Step 4: GitHub 저장소 생성

### 웹 브라우저에서:

1. **GitHub 접속**
   ```
   https://github.com/new
   ```

2. **저장소 설정**
   - Repository name: `healthcount`
   - Description: `💪 파워리프팅 운동 기록 관리 시스템`
   - Public 또는 Private 선택
   - ❌ **Initialize this repository with:**
     - README 체크 해제
     - .gitignore 체크 해제
     - license 체크 해제

3. **"Create repository" 클릭**

---

## 🔗 Step 5: 원격 저장소 연결

### GitHub 저장소 URL 복사
```
예시: https://github.com/your-username/healthcount.git
```

### 원격 저장소 추가
```bash
git remote add origin https://github.com/your-username/healthcount.git
```

### 확인
```bash
git remote -v

# 출력:
# origin  https://github.com/your-username/healthcount.git (fetch)
# origin  https://github.com/your-username/healthcount.git (push)
```

---

## ⬆️ Step 6: GitHub에 푸시

### 메인 브랜치로 푸시
```bash
# 최초 푸시
git push -u origin main

# 또는 브랜치명이 master인 경우
git branch -M main
git push -u origin main
```

### 인증 방법

**1. HTTPS 사용 시:**
- Username 입력
- Password 대신 **Personal Access Token** 입력
  - Token 생성: GitHub → Settings → Developer settings → Personal access tokens → Generate new token

**2. SSH 사용 시 (권장):**
```bash
# SSH 키 생성
ssh-keygen -t ed25519 -C "your.email@example.com"

# 공개 키 복사 (Windows)
Get-Content ~/.ssh/id_ed25519.pub | clip

# GitHub → Settings → SSH and GPG keys → New SSH key
# 복사한 키 붙여넣기

# 원격 저장소 URL 변경
git remote set-url origin git@github.com:your-username/healthcount.git

# 푸시
git push -u origin main
```

---

## ✅ Step 7: 업로드 확인

### 웹 브라우저에서 확인
```
https://github.com/your-username/healthcount
```

### 확인할 항목:
- ✅ README.md 표시됨
- ✅ 폴더 구조 정상
- ✅ `.gitignore` 작동 확인
  - ❌ `api/config/Database.php` 없음 (보이면 안됨!)
  - ✅ `api/config/Database.example.php` 있음

---

## 🔒 보안 체크리스트

### 절대 업로드하면 안 되는 것:

```
❌ api/config/Database.php           (실제 DB 정보)
❌ check_environment.php             (서버 정보 노출)
❌ test-db.php                       (DB 테스트 파일)
❌ test-api.html                     (API 테스트)
❌ .env                              (환경 변수)
❌ healthcount_deploy/               (배포 폴더)
```

### 업로드해야 하는 것:

```
✅ api/config/Database.example.php   (예시 파일)
✅ sql/schema_dothome.sql            (스키마)
✅ .gitignore                        (제외 목록)
✅ README.md                         (프로젝트 설명)
✅ SETUP_GUIDE.md                    (설치 가이드)
```

---

## 🔄 일상적인 Git 사용

### 변경사항 추가/커밋/푸시

```bash
# 1. 변경사항 확인
git status

# 2. 변경된 파일 추가
git add .

# 3. 커밋
git commit -m "feat: 새로운 기능 추가"

# 4. 푸시
git push
```

### 커밋 메시지 규칙

```
feat: 새로운 기능 추가
fix: 버그 수정
docs: 문서 수정
style: 코드 스타일 변경 (기능 변경 없음)
refactor: 코드 리팩토링
test: 테스트 추가/수정
chore: 빌드/설정 변경
```

**예시:**
```bash
git commit -m "feat: 운동 통계 차트 추가"
git commit -m "fix: 로그인 세션 만료 오류 수정"
git commit -m "docs: SETUP_GUIDE.md 업데이트"
```

---

## 🌿 브랜치 전략 (선택사항)

### Feature 브랜치 사용

```bash
# 새 기능 브랜치 생성
git checkout -b feature/workout-chart

# 작업...

# 커밋
git add .
git commit -m "feat: 운동 차트 추가"

# 푸시
git push origin feature/workout-chart

# GitHub에서 Pull Request 생성

# 병합 후 브랜치 삭제
git checkout main
git pull
git branch -d feature/workout-chart
```

---

## 🆘 문제 해결

### Database.php가 실수로 업로드된 경우

```bash
# ⚠️ 즉시 조치!

# 1. Git에서 제거 (파일은 로컬에 유지)
git rm --cached api/config/Database.php

# 2. .gitignore에 추가 확인
echo "api/config/Database.php" >> .gitignore

# 3. 커밋 및 푸시
git add .gitignore
git commit -m "security: Database.php 제거"
git push

# 4. GitHub에서 History 확인
# → 이전 커밋에 정보가 남아있으므로
# → 즉시 Database.php 비밀번호 변경!
```

### 푸시가 거부되는 경우

```bash
# 원격 변경사항 먼저 가져오기
git pull --rebase origin main

# 충돌 해결 후
git push
```

### 잘못된 커밋 되돌리기

```bash
# 마지막 커밋 취소 (변경사항 유지)
git reset --soft HEAD~1

# 마지막 커밋 취소 (변경사항도 삭제)
git reset --hard HEAD~1
```

---

## 📚 추가 리소스

### Git 학습
- [Pro Git Book (한글)](https://git-scm.com/book/ko/v2)
- [GitHub Docs](https://docs.github.com/ko)

### GitHub Actions (CI/CD)
- 자동 테스트
- 자동 배포
- 코드 품질 체크

---

## 🎉 완료!

```
✅ Git 저장소 초기화
✅ .gitignore 설정
✅ Database.php 안전 확인
✅ 첫 커밋
✅ GitHub 저장소 생성
✅ 원격 저장소 연결
✅ 코드 푸시
✅ 업로드 확인
```

**이제 HealthCount는 GitHub에서 안전하게 관리됩니다!** 🎊

---

## 📞 도움이 필요하신가요?

- [GitHub Issues](https://github.com/your-username/healthcount/issues)
- [GitHub Discussions](https://github.com/your-username/healthcount/discussions)

---

**Made with 💪 for HealthCount | v1.1.0**

