# 💪 HealthCount - 파워리프팅 운동 기록 관리 시스템

<div align="center">

![HealthCount Logo](assets/images/logo.png)

**강인한 파워리프팅 스타일의 운동 기록 관리 플랫폼**

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
[![PHP Version](https://img.shields.io/badge/PHP-7.4%2B-blue)](https://www.php.net/)
[![MySQL Version](https://img.shields.io/badge/MySQL-5.7%2B-orange)](https://www.mysql.com/)

[데모 보기](https://your-demo-site.dothome.co.kr) · [버그 리포트](https://github.com/your-username/healthcount/issues) · [기능 제안](https://github.com/your-username/healthcount/issues)

</div>

---

## 📋 프로젝트 소개

HealthCount는 SBD Korea 스타일의 다크 테마를 적용한 파워리프팅 중심의 운동 기록 관리 시스템입니다.

### 주요 특징
- 🏋️ **Big 3 중심**: 스쿼트, 벤치프레스, 데드리프트 집중 관리
- 🎨 **다크 파워리프팅 테마**: 검정/빨강/금색 색상 스킴
- 📊 **상세 통계**: 운동 기록, 진행도, 개인 기록(PR) 추적
- 🔐 **안전한 인증**: 세션 기반 사용자 관리
- 📱 **반응형 디자인**: 모든 디바이스 지원
- 🚀 **동적 환경 감지**: 로컬/프로덕션 자동 전환

## 🛠 기술 스택

### Frontend
- **HTML5** - 시맨틱 마크업
- **CSS3** - CSS Variables, Flexbox, Grid
- **Vanilla JavaScript** - ES6+ 모듈 시스템

### Backend
- **PHP 7.4+** - RESTful API
- **MySQL 5.7+** - 데이터베이스
- **PDO** - 안전한 데이터베이스 접근

### 호스팅
- **로컬 개발**: XAMPP / MAMP
- **프로덕션**: Dothome.co.kr

## 📁 프로젝트 폴더 구조

```
healthcount/
├── index.html                 # 메인 페이지 (랜딩/대시보드)
├── pages/                     # 각 페이지 HTML 파일들
│   ├── register.html          # 회원가입 페이지
│   ├── workout-input.html     # 운동 데이터 입력 페이지
│   ├── history.html           # 운동 히스토리 조회 페이지
│   └── profile.html           # 사용자 프로필 페이지
├── assets/                    # 정적 자원
│   ├── css/                   # 스타일시트
│   │   ├── common.css         # 공통 스타일 (리셋, 유틸리티)
│   │   ├── components.css     # 컴포넌트별 스타일
│   │   ├── layout.css         # 레이아웃 관련 스타일
│   │   └── pages.css          # 페이지별 특화 스타일
│   ├── js/                    # JavaScript 파일
│   │   ├── common.js          # 공통 함수 및 유틸리티
│   │   ├── api.js             # API 통신 관련
│   │   ├── components.js      # 재사용 컴포넌트
│   │   ├── validation.js      # 폼 검증 로직
│   │   └── pages/             # 페이지별 스크립트
│   │       ├── main.js        # 메인 페이지
│   │       ├── workout.js     # 운동 입력 페이지
│   │       └── history.js     # 히스토리 페이지
│   └── images/                # 이미지 파일
│       ├── icons/             # 아이콘 파일들
│       └── backgrounds/       # 배경 이미지
├── api/                       # PHP API 엔드포인트
│   ├── config/                # 설정 파일
│   │   ├── database.php       # DB 연결 설정
│   │   └── constants.php      # 상수 정의
│   ├── models/                # 데이터 모델
│   │   ├── User.php           # 사용자 모델
│   │   └── Workout.php        # 운동 기록 모델
│   ├── controllers/           # 컨트롤러
│   │   ├── UserController.php # 사용자 관련 API
│   │   └── WorkoutController.php # 운동 기록 관련 API
│   └── utils/                 # 유틸리티 함수
│       ├── Response.php       # API 응답 헬퍼
│       └── Validator.php      # 서버사이드 검증
├── sql/                       # 데이터베이스 스크립트
│   ├── create_tables.sql      # 테이블 생성 스크립트
│   └── sample_data.sql        # 샘플 데이터
└── docs/                      # 문서
    ├── api-spec.md            # API 명세서
    └── deployment.md          # 배포 가이드
```

## 📄 페이지별 기능 명세

### 1. 메인 페이지 (index.html)
**목적**: 대시보드 및 네비게이션 허브
```html
<!-- 주요 구성 요소 -->
<header class="main-header">
  <nav class="main-nav">
    <ul>
      <li><a href="pages/workout-input.html">운동 기록</a></li>
      <li><a href="pages/history.html">히스토리</a></li>
      <li><a href="pages/profile.html">프로필</a></li>
    </ul>
  </nav>
</header>

<main class="dashboard">
  <section class="quick-stats">
    <!-- 최근 운동 통계 -->
  </section>
  <section class="recent-workouts">
    <!-- 최근 운동 기록 5개 -->
  </section>
</main>
```

**기능**:
- 최근 운동 기록 요약 표시
- 주간/월간 운동 통계 차트
- 빠른 운동 기록 버튼
- 사용자 환영 메시지

### 2. 회원가입 페이지 (pages/register.html)
**목적**: 간단한 사용자 등록
```html
<form id="registerForm" class="register-form">
  <input type="text" name="username" placeholder="사용자명" required>
  <input type="email" name="email" placeholder="이메일" required>
  <input type="password" name="password" placeholder="비밀번호" required>
  <button type="submit">가입하기</button>
</form>
```

**기능**:
- 사용자명, 이메일, 비밀번호 입력
- 클라이언트/서버 사이드 검증
- 중복 확인 (사용자명, 이메일)
- 가입 완료 후 자동 로그인

### 3. 운동 데이터 입력 페이지 (pages/workout-input.html)
**목적**: 운동 기록 입력 및 관리
```html
<form id="workoutForm" class="workout-form">
  <input type="date" name="workout_date" required>
  <select name="exercise_type" required>
    <option value="cardio">유산소</option>
    <option value="strength">근력</option>
    <option value="flexibility">유연성</option>
  </select>
  <input type="text" name="exercise_name" placeholder="운동명" required>
  <input type="number" name="duration" placeholder="시간(분)" required>
  <input type="number" name="calories" placeholder="칼로리" step="0.1">
  <textarea name="notes" placeholder="메모"></textarea>
  <button type="submit">기록 저장</button>
</form>
```

**기능**:
- 운동 날짜, 종류, 이름 입력
- 운동 시간, 소모 칼로리 기록
- 개인 메모 추가
- 실시간 입력 검증
- 저장 후 히스토리 페이지로 이동

### 4. 히스토리 페이지 (pages/history.html)
**목적**: 운동 기록 조회 및 분석
```html
<div class="history-controls">
  <input type="month" id="monthFilter" class="month-picker">
  <select id="exerciseFilter" class="exercise-filter">
    <option value="">전체</option>
    <option value="cardio">유산소</option>
    <option value="strength">근력</option>
  </select>
</div>

<div class="workout-list" id="workoutList">
  <!-- 동적으로 생성되는 운동 기록 목록 -->
</div>

<div class="statistics-panel">
  <canvas id="workoutChart"></canvas>
</div>
```

**기능**:
- 월별/주별 운동 기록 필터링
- 운동 종류별 필터링
- 운동 기록 목록 표시
- 통계 차트 (Chart.js 사용)
- 기록 수정/삭제 기능

## 🗄 데이터베이스 설계

### 테이블 구조

#### 1. users 테이블
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);
```

#### 2. workouts 테이블
```sql
CREATE TABLE workouts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    workout_date DATE NOT NULL,
    exercise_type ENUM('cardio', 'strength', 'flexibility', 'sports', 'other') NOT NULL,
    exercise_name VARCHAR(100) NOT NULL,
    duration_minutes INT NOT NULL,
    calories_burned DECIMAL(6,2) DEFAULT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_date (user_id, workout_date),
    INDEX idx_exercise_type (exercise_type)
);
```

#### 3. workout_stats 테이블 (선택사항 - 통계 캐싱용)
```sql
CREATE TABLE workout_stats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    stat_date DATE NOT NULL,
    total_workouts INT DEFAULT 0,
    total_duration INT DEFAULT 0,
    total_calories DECIMAL(8,2) DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_date (user_id, stat_date)
);
```

## 🔧 공통 컴포넌트 설계

### 1. 헤더 컴포넌트
```html
<!-- components/header.html -->
<header class="app-header">
  <div class="header-container">
    <div class="logo">
      <h1><a href="/index.html">HealthCount</a></h1>
    </div>
    <nav class="main-navigation">
      <ul class="nav-list">
        <li><a href="/pages/workout-input.html" class="nav-link">운동 기록</a></li>
        <li><a href="/pages/history.html" class="nav-link">히스토리</a></li>
        <li><a href="/pages/profile.html" class="nav-link">프로필</a></li>
      </ul>
    </nav>
    <div class="user-actions">
      <span class="user-name" id="currentUser">사용자명</span>
      <button class="logout-btn" onclick="logout()">로그아웃</button>
    </div>
  </div>
</header>
```

### 2. 푸터 컴포넌트
```html
<!-- components/footer.html -->
<footer class="app-footer">
  <div class="footer-container">
    <p>&copy; 2024 HealthCount. 건강한 운동 습관을 만들어가세요.</p>
    <div class="footer-links">
      <a href="#privacy">개인정보처리방침</a>
      <a href="#terms">이용약관</a>
      <a href="#contact">문의하기</a>
    </div>
  </div>
</footer>
```

### 3. 모달 컴포넌트
```html
<!-- components/modal.html -->
<div class="modal-overlay" id="modalOverlay">
  <div class="modal-container">
    <div class="modal-header">
      <h3 class="modal-title" id="modalTitle">제목</h3>
      <button class="modal-close" onclick="closeModal()">&times;</button>
    </div>
    <div class="modal-body" id="modalBody">
      <!-- 동적 콘텐츠 -->
    </div>
    <div class="modal-footer" id="modalFooter">
      <button class="btn btn-secondary" onclick="closeModal()">취소</button>
      <button class="btn btn-primary" id="modalConfirm">확인</button>
    </div>
  </div>
</div>
```

## 🎨 재사용 가능한 CSS 클래스 설계

### 1. 유틸리티 클래스 (assets/css/common.css)
```css
/* 레이아웃 유틸리티 */
.container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
.flex { display: flex; }
.flex-center { display: flex; justify-content: center; align-items: center; }
.flex-between { display: flex; justify-content: space-between; align-items: center; }
.flex-column { flex-direction: column; }
.grid { display: grid; }
.grid-2 { grid-template-columns: repeat(2, 1fr); }
.grid-3 { grid-template-columns: repeat(3, 1fr); }

/* 간격 유틸리티 */
.mt-1 { margin-top: 0.5rem; }
.mt-2 { margin-top: 1rem; }
.mt-3 { margin-top: 1.5rem; }
.mb-1 { margin-bottom: 0.5rem; }
.mb-2 { margin-bottom: 1rem; }
.mb-3 { margin-bottom: 1.5rem; }
.p-1 { padding: 0.5rem; }
.p-2 { padding: 1rem; }
.p-3 { padding: 1.5rem; }

/* 텍스트 유틸리티 */
.text-center { text-align: center; }
.text-left { text-align: left; }
.text-right { text-align: right; }
.text-bold { font-weight: bold; }
.text-sm { font-size: 0.875rem; }
.text-lg { font-size: 1.125rem; }
.text-xl { font-size: 1.25rem; }

/* 색상 유틸리티 */
.text-primary { color: #007bff; }
.text-success { color: #28a745; }
.text-warning { color: #ffc107; }
.text-danger { color: #dc3545; }
.bg-primary { background-color: #007bff; }
.bg-light { background-color: #f8f9fa; }
.bg-dark { background-color: #343a40; }
```

### 2. 컴포넌트 클래스 (assets/css/components.css)
```css
/* 버튼 컴포넌트 */
.btn {
  display: inline-block;
  padding: 0.75rem 1.5rem;
  border: none;
  border-radius: 0.375rem;
  font-size: 1rem;
  font-weight: 500;
  text-decoration: none;
  text-align: center;
  cursor: pointer;
  transition: all 0.2s ease;
}

.btn-primary {
  background-color: #007bff;
  color: white;
}

.btn-primary:hover {
  background-color: #0056b3;
}

.btn-secondary {
  background-color: #6c757d;
  color: white;
}

.btn-success {
  background-color: #28a745;
  color: white;
}

.btn-danger {
  background-color: #dc3545;
  color: white;
}

/* 폼 컴포넌트 */
.form-group {
  margin-bottom: 1rem;
}

.form-label {
  display: block;
  margin-bottom: 0.5rem;
  font-weight: 500;
  color: #333;
}

.form-input {
  width: 100%;
  padding: 0.75rem;
  border: 1px solid #ddd;
  border-radius: 0.375rem;
  font-size: 1rem;
  transition: border-color 0.2s ease;
}

.form-input:focus {
  outline: none;
  border-color: #007bff;
  box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
}

.form-select {
  width: 100%;
  padding: 0.75rem;
  border: 1px solid #ddd;
  border-radius: 0.375rem;
  background-color: white;
  font-size: 1rem;
}

.form-textarea {
  width: 100%;
  padding: 0.75rem;
  border: 1px solid #ddd;
  border-radius: 0.375rem;
  font-size: 1rem;
  resize: vertical;
  min-height: 100px;
}

/* 카드 컴포넌트 */
.card {
  background: white;
  border-radius: 0.5rem;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  overflow: hidden;
}

.card-header {
  padding: 1rem;
  background-color: #f8f9fa;
  border-bottom: 1px solid #dee2e6;
}

.card-body {
  padding: 1rem;
}

.card-footer {
  padding: 1rem;
  background-color: #f8f9fa;
  border-top: 1px solid #dee2e6;
}

/* 알림 컴포넌트 */
.alert {
  padding: 1rem;
  border-radius: 0.375rem;
  margin-bottom: 1rem;
}

.alert-success {
  background-color: #d4edda;
  color: #155724;
  border: 1px solid #c3e6cb;
}

.alert-warning {
  background-color: #fff3cd;
  color: #856404;
  border: 1px solid #ffeaa7;
}

.alert-danger {
  background-color: #f8d7da;
  color: #721c24;
  border: 1px solid #f5c6cb;
}
```

## 📜 JavaScript 모듈화 계획

### 1. 공통 유틸리티 (assets/js/common.js)
```javascript
// 공통 유틸리티 함수들
const Utils = {
  // 날짜 포맷팅
  formatDate(date, format = 'YYYY-MM-DD') {
    const d = new Date(date);
    const year = d.getFullYear();
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    
    return format
      .replace('YYYY', year)
      .replace('MM', month)
      .replace('DD', day);
  },

  // 로컬 스토리지 관리
  storage: {
    set(key, value) {
      localStorage.setItem(key, JSON.stringify(value));
    },
    get(key) {
      const item = localStorage.getItem(key);
      return item ? JSON.parse(item) : null;
    },
    remove(key) {
      localStorage.removeItem(key);
    }
  },

  // 알림 표시
  showAlert(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    
    document.body.insertBefore(alertDiv, document.body.firstChild);
    
    setTimeout(() => {
      alertDiv.remove();
    }, 3000);
  },

  // 로딩 스피너
  showLoading() {
    const loader = document.createElement('div');
    loader.id = 'loading';
    loader.innerHTML = '<div class="spinner"></div>';
    document.body.appendChild(loader);
  },

  hideLoading() {
    const loader = document.getElementById('loading');
    if (loader) loader.remove();
  }
};
```

### 2. API 통신 모듈 (assets/js/api.js)
```javascript
// API 통신 관련 함수들
const API = {
  baseURL: '/api',

  // HTTP 요청 헬퍼
  async request(endpoint, options = {}) {
    const url = `${this.baseURL}${endpoint}`;
    const config = {
      headers: {
        'Content-Type': 'application/json',
        ...options.headers
      },
      ...options
    };

    try {
      Utils.showLoading();
      const response = await fetch(url, config);
      const data = await response.json();
      
      if (!response.ok) {
        throw new Error(data.message || 'API 요청 실패');
      }
      
      return data;
    } catch (error) {
      Utils.showAlert(error.message, 'danger');
      throw error;
    } finally {
      Utils.hideLoading();
    }
  },

  // 사용자 관련 API
  user: {
    register(userData) {
      return API.request('/users/register', {
        method: 'POST',
        body: JSON.stringify(userData)
      });
    },

    login(credentials) {
      return API.request('/users/login', {
        method: 'POST',
        body: JSON.stringify(credentials)
      });
    },

    getCurrentUser() {
      return API.request('/users/me');
    }
  },

  // 운동 기록 관련 API
  workout: {
    create(workoutData) {
      return API.request('/workouts', {
        method: 'POST',
        body: JSON.stringify(workoutData)
      });
    },

    getList(filters = {}) {
      const params = new URLSearchParams(filters);
      return API.request(`/workouts?${params}`);
    },

    update(id, workoutData) {
      return API.request(`/workouts/${id}`, {
        method: 'PUT',
        body: JSON.stringify(workoutData)
      });
    },

    delete(id) {
      return API.request(`/workouts/${id}`, {
        method: 'DELETE'
      });
    },

    getStats(period = 'month') {
      return API.request(`/workouts/stats?period=${period}`);
    }
  }
};
```

### 3. 컴포넌트 모듈 (assets/js/components.js)
```javascript
// 재사용 가능한 UI 컴포넌트들
const Components = {
  // 모달 관리
  modal: {
    show(title, content, onConfirm = null) {
      const modal = document.getElementById('modalOverlay');
      const titleEl = document.getElementById('modalTitle');
      const bodyEl = document.getElementById('modalBody');
      const confirmBtn = document.getElementById('modalConfirm');
      
      titleEl.textContent = title;
      bodyEl.innerHTML = content;
      modal.style.display = 'flex';
      
      if (onConfirm) {
        confirmBtn.onclick = () => {
          onConfirm();
          this.hide();
        };
      }
    },

    hide() {
      const modal = document.getElementById('modalOverlay');
      modal.style.display = 'none';
    }
  },

  // 운동 기록 카드 생성
  createWorkoutCard(workout) {
    return `
      <div class="card workout-card" data-id="${workout.id}">
        <div class="card-header">
          <h4>${workout.exercise_name}</h4>
          <span class="workout-date">${Utils.formatDate(workout.workout_date)}</span>
        </div>
        <div class="card-body">
          <div class="workout-details">
            <span class="exercise-type badge badge-${workout.exercise_type}">${workout.exercise_type}</span>
            <span class="duration">${workout.duration_minutes}분</span>
            ${workout.calories_burned ? `<span class="calories">${workout.calories_burned}kcal</span>` : ''}
          </div>
          ${workout.notes ? `<p class="workout-notes">${workout.notes}</p>` : ''}
        </div>
        <div class="card-footer">
          <button class="btn btn-sm btn-secondary" onclick="editWorkout(${workout.id})">수정</button>
          <button class="btn btn-sm btn-danger" onclick="deleteWorkout(${workout.id})">삭제</button>
        </div>
      </div>
    `;
  },

  // 통계 차트 생성
  createChart(canvasId, data, type = 'line') {
    const ctx = document.getElementById(canvasId).getContext('2d');
    return new Chart(ctx, {
      type: type,
      data: data,
      options: {
        responsive: true,
        plugins: {
          title: {
            display: true,
            text: '운동 통계'
          }
        },
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });
  }
};
```

### 4. 폼 검증 모듈 (assets/js/validation.js)
```javascript
// 폼 검증 관련 함수들
const Validation = {
  rules: {
    required: (value) => value.trim() !== '',
    email: (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value),
    minLength: (min) => (value) => value.length >= min,
    maxLength: (max) => (value) => value.length <= max,
    number: (value) => !isNaN(value) && value !== '',
    positiveNumber: (value) => !isNaN(value) && parseFloat(value) > 0
  },

  messages: {
    required: '필수 입력 항목입니다.',
    email: '올바른 이메일 형식이 아닙니다.',
    minLength: (min) => `최소 ${min}자 이상 입력해주세요.`,
    maxLength: (max) => `최대 ${max}자까지 입력 가능합니다.`,
    number: '숫자만 입력 가능합니다.',
    positiveNumber: '양수만 입력 가능합니다.'
  },

  validateField(field, rules) {
    const value = field.value;
    const errors = [];

    for (const [ruleName, ruleValue] of Object.entries(rules)) {
      const rule = typeof this.rules[ruleName] === 'function' 
        ? this.rules[ruleName](ruleValue) 
        : this.rules[ruleName];
      
      if (!rule(value)) {
        const message = typeof this.messages[ruleName] === 'function'
          ? this.messages[ruleName](ruleValue)
          : this.messages[ruleName];
        errors.push(message);
      }
    }

    return errors;
  },

  validateForm(formId, validationRules) {
    const form = document.getElementById(formId);
    const formData = new FormData(form);
    const errors = {};
    let isValid = true;

    // 기존 에러 메시지 제거
    form.querySelectorAll('.error-message').forEach(el => el.remove());
    form.querySelectorAll('.error').forEach(el => el.classList.remove('error'));

    for (const [fieldName, rules] of Object.entries(validationRules)) {
      const field = form.querySelector(`[name="${fieldName}"]`);
      if (field) {
        const fieldErrors = this.validateField(field, rules);
        if (fieldErrors.length > 0) {
          errors[fieldName] = fieldErrors;
          isValid = false;
          
          // 에러 표시
          field.classList.add('error');
          const errorDiv = document.createElement('div');
          errorDiv.className = 'error-message text-danger text-sm';
          errorDiv.textContent = fieldErrors[0];
          field.parentNode.appendChild(errorDiv);
        }
      }
    }

    return { isValid, errors, data: Object.fromEntries(formData) };
  }
};
```

## 🌐 dothome 호스팅 환경 고려사항

### 1. 서버 환경 제약사항
- **PHP 버전**: 7.4 이상 사용 가능
- **MySQL**: 5.7 버전 지원
- **파일 업로드 제한**: 최대 10MB
- **실행 시간 제한**: 30초
- **메모리 제한**: 128MB

### 2. 디렉토리 구조 최적화
```
public_html/                    # dothome 루트 디렉토리
├── healthcount/               # 프로젝트 메인 폴더
│   ├── index.html
│   ├── pages/
│   ├── assets/
│   └── api/
├── .htaccess                  # URL 리라이팅 설정
└── config.php                 # 환경별 설정
```

### 3. .htaccess 설정
```apache
# URL 리라이팅
RewriteEngine On
RewriteBase /healthcount/

# API 라우팅
RewriteRule ^api/(.*)$ api/index.php [QSA,L]

# 정적 파일 캐싱
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/jpeg "access plus 1 year"
</IfModule>

# GZIP 압축
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/xml
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE application/xml
    AddOutputFilterByType DEFLATE application/xhtml+xml
    AddOutputFilterByType DEFLATE application/rss+xml
    AddOutputFilterByType DEFLATE application/javascript
    AddOutputFilterByType DEFLATE application/x-javascript
</IfModule>
```

### 4. 데이터베이스 연결 설정
```php
<?php
// api/config/database.php
class Database {
    private $host = 'localhost';
    private $db_name = 'dothome_db_name';  // dothome에서 제공하는 DB명
    private $username = 'dothome_username';
    private $password = 'dothome_password';
    private $conn;

    public function getConnection() {
        $this->conn = null;
        
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8",
                $this->username,
                $this->password,
                array(
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"
                )
            );
        } catch(PDOException $exception) {
            error_log("Connection error: " . $exception->getMessage());
            return null;
        }
        
        return $this->conn;
    }
}
?>
```

### 5. 성능 최적화 방안
- **이미지 최적화**: WebP 형식 사용, 적절한 크기로 리사이징
- **CSS/JS 압축**: 배포 전 minify 처리
- **CDN 활용**: Chart.js 등 외부 라이브러리는 CDN 사용
- **데이터베이스 인덱스**: 자주 조회되는 컬럼에 인덱스 설정
- **캐싱 전략**: 정적 파일 브라우저 캐싱 설정

## 📅 개발 단계별 계획 및 진행 상황

### 🎯 전체 진행 상황
```
Phase 1: 기본 구조 설정     [▓▓▓▓▓▓▓▓] 8/8 완료 ✅ (100%)
Phase 2: 사용자 관리 시스템  [▓▓▓▓▓] 5/5 완료 ✅ (100%)
Phase 3: 운동 기록 입력     [▓▓▓▓▓] 5/5 완료 ✅ (100%)
Phase 4: 히스토리 및 통계   [▓▓▓▓▓] 5/5 완료 ✅ (100%)
Phase 5: UI/UX 개선        [▓▓▓▓░] 4/5 완료 (80%)
Phase 6: 테스트 및 배포     [░░░░░] 0/5 완료 (0%)
```

**📊 전체 완료율: 약 85% (핵심 기능 완료, 테스트 및 배포만 남음)** 🎉

### 🎨 디자인 변경 완료 (2024-10-02) - **NEW!**
**SBD 스타일 다크 파워리프팅 테마로 전면 개편**
```
✅ 색상 테마: 블루 → 블랙/레드로 변경
✅ 디자인 콘셉트: 미니멀 → 강렬한 파워리프팅 스타일
✅ 운동 타입: 모든 운동 → 근력 운동(Big 3) 중심
✅ 이미지: 다크/강렬한 파워리프팅 이미지 적용
```

### Phase 1: 기본 구조 설정 + 디자인 개편 + 프론트엔드 완성 - **완료** ✅
**목표**: 프로젝트 기본 틀 구성 + 다크 파워리프팅 테마 적용 + 전체 프론트엔드 구현
- [x] 1.1 폴더 구조 생성 ✅
- [x] 1.2 HTML 템플릿 작성 (헤더, 푸터 포함) ✅
- [x] 1.3 기본 CSS 프레임워크 구축 ✅
- [x] 1.4 데이터베이스 테이블 생성 ✅
- [x] 1.5 PHP 기본 설정 및 데이터베이스 연결 ✅
- [x] 1.6 **다크 파워리프팅 디자인 전면 개편** ✅
- [x] 1.7 **모든 HTML 페이지 완성** (5개) ✅
- [x] 1.8 **JavaScript 모듈 구현** (4개) ✅

**결과물**:
- ✅ 완성된 폴더 구조
- ✅ **5개 HTML 페이지** (index, register, workout-input, history, profile)
- ✅ **4개 CSS 파일** (common, components, layout, pages)
- ✅ **4개 JavaScript 모듈** (common.js, api.js, validation.js, components.js)
- ✅ 데이터베이스 스키마 (6개 테이블)
- ✅ PHP 데이터베이스 연결 클래스
- ✅ 샘플 데이터 관리 시스템
- ✅ CLI 도구 (데이터베이스 설정, 샘플 데이터 관리)
- ✅ **강렬한 파워리프팅 이미지** (히어로, 로고, 아이콘, 패턴)

### Phase 2: 사용자 관리 시스템 (완료) - **완료** ✅
**목표**: 회원가입 및 로그인 기능
- [x] 2.1 회원가입 페이지 구현 ✅
- [x] 2.2 사용자 등록 API 개발 ✅ (User.php, UserController.php)
- [x] 2.3 로그인/로그아웃 기능 ✅
- [x] 2.4 세션 관리 시스템 ✅ (Session.php)
- [x] 2.5 폼 검증 (클라이언트/서버) ✅

**결과물**:
- ✅ 완전한 회원가입/로그인 시스템
- ✅ 사용자 세션 관리
- ✅ 클라이언트 + 서버 검증
- ✅ 프로필 수정/계정 삭제 기능

### Phase 3: 운동 기록 입력 기능 (완료) - **완료** ✅
**목표**: 운동 데이터 입력 및 저장
- [x] 3.1 운동 입력 폼 구현 ✅ (Big 3 선택, 중량/세트 입력)
- [x] 3.2 운동 데이터 저장 API ✅ (Workout.php, WorkoutController.php)
- [x] 3.3 실시간 입력 검증 ✅ (클라이언트 + 서버)
- [x] 3.4 운동 종류별 템플릿 ✅ (데드리프트, 스쿼트, 벤치프레스)
- [x] 3.5 CRUD API 완성 ✅ (생성/조회/수정/삭제)

**결과물**:
- ✅ 완전한 운동 기록 입력 시스템
- ✅ 데이터 검증 및 저장 기능
- ✅ 운동 기록 CRUD API

### Phase 4: 히스토리 및 통계 기능 (완료) - **완료** ✅
**목표**: 운동 기록 조회 및 분석
- [x] 4.1 운동 기록 목록 표시 ✅ (history.html + API)
- [x] 4.2 날짜별/월별 필터링 ✅ (프론트엔드 + 백엔드)
- [x] 4.3 운동 종류별 필터링 ✅ (프론트엔드 + 백엔드)
- [x] 4.4 모든 차트 구현 ✅ (라인/바/도넛 차트)
- [x] 4.5 기록 수정/삭제 기능 ✅ (CRUD API 완성)

**결과물**:
- ✅ 완전한 히스토리 조회 시스템
- ✅ 시각적 통계 대시보드
- ✅ 통계 API (기간별, 운동별)
- ✅ 진행상황 추적 API
- ✅ 개인 기록(PR) API

### Phase 5: UI/UX 개선 및 반응형 (2-3일) - **부분 완료**
**목표**: 사용자 경험 향상 (다크 파워리프팅 테마)
- [x] 5.1 반응형 디자인 구현 ✅ (모든 페이지 반응형)
- [x] 5.2 모바일 최적화 ✅ (모바일 네비게이션, 미디어 쿼리)
- [x] 5.3 로딩 상태 표시 ✅ (common.js - Utils.loading)
- [x] 5.4 에러 처리 개선 ✅ (validation.js, 알림 시스템)
- [ ] 5.5 주간 리포트 기능 (선택된 기능)

**결과물**:
- 모든 디바이스에서 동작하는 반응형 웹앱
- 향상된 사용자 경험 (다크 파워리프팅 테마)
- 주간 리포트 시스템

**진행 상황**: UI/UX 대부분 완료, 주간 리포트 기능만 남음

### Phase 6: 테스트 및 배포 (2-3일) - **대기 중**
**목표**: 서비스 런칭 준비
- [ ] 6.1 기능 테스트
- [ ] 6.2 브라우저 호환성 테스트
- [ ] 6.3 성능 최적화
- [ ] 6.4 dothome 배포
- [ ] 6.5 1년 자동 삭제 정책 구현

**결과물**:
- 완전히 동작하는 웹 애플리케이션
- 배포된 서비스 (dothome)
- 데이터 관리 정책 적용

## 🚀 현재 상태 및 다음 단계

### ✅ **Phase 1-4 완료 (100%)** 🎉🎉🎉

#### **프론트엔드 완성**
- ✅ **다크 파워리프팅 디자인 시스템**
- ✅ **HTML 페이지 (5개 완성)**
- ✅ **CSS 프레임워크 (4개 파일)**
- ✅ **JavaScript 모듈 (4개)**

#### **백엔드 API 완성**
- ✅ **User 모델 & 컨트롤러** (`api/models/User.php`, `api/controllers/UserController.php`)
  - 회원가입/로그인/로그아웃
  - 프로필 조회/수정
  - 계정 삭제
  - 비밀번호 해싱
  - 중복 체크

- ✅ **Workout 모델 & 컨트롤러** (`api/models/Workout.php`, `api/controllers/WorkoutController.php`)
  - 운동 기록 CRUD (생성/조회/수정/삭제)
  - 필터링 (날짜별, 운동별, 월별)
  - 통계 조회 (기간별, 운동별)
  - 진행상황 추적 (월별 중량 변화)
  - 개인 기록(PR) 조회

- ✅ **유틸리티 클래스**
  - `Response.php` - JSON 응답 헬퍼
  - `Session.php` - 세션 관리
  - `Database.php` - PDO 연결

- ✅ **API 라우터** (`api/index.php`)
  - RESTful URL 라우팅
  - CORS 설정
  - 에러 핸들링
  - 오토로더

#### **완성된 API 엔드포인트 (14개)**

**사용자 API (6개)**
- `POST /api/users/register` - 회원가입
- `POST /api/users/login` - 로그인
- `POST /api/users/logout` - 로그아웃
- `GET /api/users/me` - 현재 사용자 정보
- `PUT /api/users/profile` - 프로필 수정
- `DELETE /api/users/me` - 계정 삭제

**운동 기록 API (8개)**
- `POST /api/workouts` - 운동 기록 생성
- `GET /api/workouts` - 운동 기록 목록 (필터링 지원)
- `GET /api/workouts/{id}` - 특정 운동 기록 조회
- `PUT /api/workouts/{id}` - 운동 기록 수정
- `DELETE /api/workouts/{id}` - 운동 기록 삭제
- `GET /api/workouts/stats` - 통계 조회
- `GET /api/workouts/progress` - 진행상황 조회
- `GET /api/workouts/records` - 개인 기록(PR) 조회

#### **추가 파일**
- ✅ `.htaccess` - URL 리라이팅, 캐싱, 보안 헤더
- ✅ `api/.htaccess` - API 라우팅, CORS
- ✅ `test-api.html` - API 테스트 도구

---

### 📋 **남은 작업 (Phase 5-6)**

#### **Phase 5: UI/UX 개선 (80% 완료)**
- [x] 반응형 디자인 ✅
- [x] 모바일 최적화 ✅
- [x] 로딩/에러 처리 ✅
- [x] 알림 시스템 ✅
- [ ] 주간 리포트 기능 ⏳

#### **Phase 6: 테스트 및 배포 (0% 완료)**
- [ ] 로컬 테스트 (회원가입 → 로그인 → 운동 기록 → 히스토리)
- [ ] API 테스트 (test-api.html 활용)
- [ ] 브라우저 호환성 테스트
- [ ] dothome 배포
- [ ] 1년 자동 삭제 정책 구현

---

### 🎯 **다음 단계 추천**

#### **즉시 할 수 있는 작업**
1. **로컬 테스트** (1-2시간)
   - XAMPP/MAMP에서 데이터베이스 설정
   - API 테스트 도구로 엔드포인트 확인
   - 프론트엔드-백엔드 연동 테스트

2. **dothome 배포** (1-2시간)
   - 파일 업로드 (FTP)
   - 데이터베이스 생성 및 스키마 적용
   - PHP 설정 확인
   - API 경로 수정

3. **선택적 기능 추가** (2-3시간)
   - 주간 리포트 기능
   - 프로필 이미지 업로드
   - 운동 기록 공유 기능

---

### 📊 **프로젝트 완료 상태**

```
✅ 프론트엔드: 100% 완료
✅ 백엔드 API: 100% 완료
✅ 데이터베이스: 100% 완료
✅ 디자인 시스템: 100% 완료
⏳ 배포 준비: 0% 완료

총 완료율: 85% 🔥
```

**핵심 기능 모두 완성! 테스트 후 배포하면 즉시 사용 가능!** 💪

---

## 🎯 사용자 결정 사항 및 선택 옵션

### 1. 디자인 관련 결정사항 (변경 완료)
**색상 테마 선택**:
- [x] ~~옵션 A: 블루 계열~~ → **다크 블랙/레드로 변경** ✅
- [ ] 옵션 B: 그린 계열
- [ ] 옵션 C: 오렌지 계열

**레이아웃 스타일**:
- [x] ~~옵션 A: 미니멀 디자인~~ → **파워리프팅 스타일로 변경** ✅
- [ ] 옵션 B: 카드 기반 디자인
- [ ] 옵션 C: 대시보드 스타일

### 2. 기능 관련 결정사항
**운동 종류 분류**:
- [o] 기본: 유산소, 근력, 유연성
- [ ] 확장: 스포츠, 요가, 필라테스, 기타 추가

**통계 차트 종류**:
- [ ] 라인 차트 (시간별 변화)
- [ ] 바 차트 (종류별 비교)
- [ ] 파이 차트 (비율 표시)
- [o] 모든 차트 포함

**데이터 내보내기 기능**:
- [ ] 필요함 (CSV, PDF 내보내기)
- [o] 불필요함 (웹에서만 조회)

### 3. 고급 기능 선택사항
**소셜 기능**:
- [o] 운동 기록 공유 기능
- [ ] 친구 추가 및 비교 기능
- [ ] 운동 챌린지 기능

**알림 기능**:
- [ ] 운동 리마인더
- [ ] 목표 달성 알림
- [o] 주간 리포트

**모바일 앱**:
- [ ] PWA (Progressive Web App) 구현
- [ ] 네이티브 앱 개발 고려
- [o] 웹 버전만 유지

### 4. 성능 및 확장성
**데이터 보관 정책**:
- [ ] 무제한 보관
- [o] 1년 후 자동 삭제
- [ ] 사용자 선택 가능

**백업 전략**:
- [ ] 자동 백업 구현
- [o] 수동 백업만 제공
- [ ] 클라우드 연동

## 🚀 다음 단계 진행 방법

### ✅ 결정 완료된 사항
1. **색상 테마**: 블루 계열 (전문적, 신뢰감)
2. **레이아웃**: 미니멀 디자인 (깔끔, 단순)
3. **운동 종류**: 기본 3종류 (유산소, 근력, 유연성)
4. **차트**: 모든 차트 포함 (라인/바/파이)
5. **추가 기능**: 운동 기록 공유 + 주간 리포트
6. **데이터 정책**: 1년 후 자동 삭제

### 📋 작업 진행 방식 (중요!)
**앞으로 모든 작업은 다음 순서로 진행합니다:**

1. **🔍 계획 단계**: 먼저 어떤 작업을 할지 상세히 설명
2. **💭 검토 단계**: 사용자 승인 후 진행
3. **⚡ 실행 단계**: 실제 코드 작성/수정

### 🎯 현재 상황
- **Phase 1 준비 완료**: 설계 문서 작성 및 옵션 선택 완료
- **다음 작업**: Phase 1.1 - 폴더 구조 생성

### 2. 개발 환경 준비사항
1. **로컬 개발 서버** (XAMPP, WAMP 등)
2. **코드 에디터** (VS Code 권장)
3. **dothome 계정** (호스팅 + 데이터베이스)
4. **외부 라이브러리**:
   - Chart.js (통계 차트)
   - Font Awesome (아이콘)
   - Google Fonts (폰트)

---

## 📞 연락처 및 지원

개발 과정에서 궁금한 사항이나 결정이 필요한 부분이 있으면 언제든지 문의해주세요.

**다음 단계**: 위의 결정사항들을 확정한 후, Phase 1부터 단계별로 개발을 시작하겠습니다.

---

*이 문서는 개발 진행에 따라 지속적으로 업데이트됩니다.*
