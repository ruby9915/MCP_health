# HealthCount 이미지 요구사항 및 가이드

## 📋 필요한 이미지 목록

### 🏠 **메인 페이지용**
1. **히어로 섹션 배경** (`assets/images/backgrounds/hero-bg.jpg`)
   - 크기: 1920x1080px
   - 주제: 운동하는 사람들, 헬스장, 야외 운동
   - 색조: 블루 톤 또는 중성적인 색상
   - 용량: 500KB 이하 (최적화 필요)

2. **특징 섹션 아이콘들** (`assets/images/icons/`)
   - `workout-tracking.svg` - 운동 기록 추적
   - `statistics.svg` - 통계 및 차트
   - `goal-setting.svg` - 목표 설정
   - `progress.svg` - 진행 상황
   - 크기: 64x64px (SVG 권장)
   - 스타일: 미니멀, 블루 테마

### 💪 **운동 유형별 아이콘**
1. **유산소 운동** (`assets/images/icons/cardio/`)
   - `running.svg` - 런닝
   - `cycling.svg` - 사이클링
   - `swimming.svg` - 수영
   - `walking.svg` - 걷기

2. **근력 운동** (`assets/images/icons/strength/`)
   - `weightlifting.svg` - 웨이트 리프팅
   - `pushup.svg` - 푸시업
   - `squat.svg` - 스쿼트
   - `dumbbell.svg` - 덤벨

3. **유연성 운동** (`assets/images/icons/flexibility/`)
   - `yoga.svg` - 요가
   - `stretching.svg` - 스트레칭
   - `pilates.svg` - 필라테스

### 👤 **사용자 인터페이스용**
1. **기본 프로필 이미지** (`assets/images/profile/`)
   - `default-avatar.png` - 기본 아바타
   - 크기: 200x200px
   - 스타일: 심플한 실루엣

2. **로딩 및 상태 이미지**
   - `loading-spinner.svg` - 로딩 스피너
   - `empty-state.svg` - 데이터 없음 상태
   - `error-state.svg` - 에러 상태

### 📊 **차트 및 통계용**
1. **차트 배경 패턴** (`assets/images/patterns/`)
   - `grid-pattern.svg` - 격자 패턴
   - `dot-pattern.svg` - 점 패턴

## 🎯 **이미지 획득 방법**

### 1. **무료 이미지 사이트**
- **Unsplash** (https://unsplash.com/)
  - 검색어: "fitness", "workout", "gym", "exercise", "health"
  - 고품질, 상업적 이용 가능

- **Pexels** (https://pexels.com/)
  - 검색어: "운동", "헬스", "피트니스"
  - 다양한 해상도 제공

- **Pixabay** (https://pixabay.com/)
  - 검색어: "sport", "training", "healthy lifestyle"
  - 이미지, 벡터, 일러스트 모두 제공

### 2. **아이콘 사이트**
- **Heroicons** (https://heroicons.com/)
  - 미니멀한 SVG 아이콘
  - 무료, MIT 라이선스

- **Feather Icons** (https://feathericons.com/)
  - 심플한 라인 아이콘
  - 오픈소스

- **Lucide** (https://lucide.dev/)
  - 현대적인 아이콘 세트
  - React, Vue 등 지원

### 3. **AI 이미지 생성 도구**
- **DALL-E 2** (https://openai.com/dall-e-2/)
- **Midjourney** (https://midjourney.com/)
- **Stable Diffusion** (https://stability.ai/)

**추천 프롬프트:**
```
"minimalist fitness app icon, blue theme, simple line art"
"people exercising in modern gym, bright lighting, motivational"
"workout statistics dashboard, clean UI, blue and white colors"
```

## 🛠 **이미지 최적화 가이드**

### **웹 최적화 설정**
```bash
# ImageMagick 사용 예시
convert hero-bg.jpg -quality 85 -resize 1920x1080 hero-bg-optimized.jpg

# SVG 최적화 (SVGO)
svgo input.svg -o output.svg
```

### **권장 사양**
- **JPEG**: 품질 85%, 프로그레시브 인코딩
- **PNG**: 8비트 컬러 (가능한 경우)
- **SVG**: 불필요한 메타데이터 제거
- **WebP**: 차세대 포맷 (지원 브라우저용)

## 📁 **폴더 구조**
```
assets/images/
├── backgrounds/
│   ├── hero-bg.jpg
│   ├── hero-bg.webp
│   └── pattern-bg.svg
├── icons/
│   ├── cardio/
│   ├── strength/
│   ├── flexibility/
│   └── ui/
├── profile/
│   └── default-avatar.png
└── illustrations/
    ├── empty-state.svg
    └── error-state.svg
```

## 🎨 **디자인 가이드라인**

### **색상 팔레트** (블루 테마)
- Primary: #2563eb (블루)
- Secondary: #64748b (그레이)
- Success: #10b981 (그린)
- Warning: #f59e0b (오렌지)
- Danger: #ef4444 (레드)

### **스타일 원칙**
1. **미니멀리즘**: 불필요한 요소 제거
2. **일관성**: 동일한 스타일 유지
3. **접근성**: 충분한 대비율 확보
4. **반응형**: 다양한 화면 크기 지원

## 🚀 **빠른 시작 가이드**

### **1단계: 필수 이미지 다운로드**
```bash
# 메인 히어로 배경 (Unsplash에서)
# 검색: "gym workout blue lighting"
# 다운로드 후 hero-bg.jpg로 저장

# 기본 아이콘들 (Heroicons에서)
# 필요한 아이콘들을 SVG로 다운로드
```

### **2단계: 폴더에 배치**
```bash
# Windows PowerShell
mkdir assets\images\backgrounds
mkdir assets\images\icons\cardio
mkdir assets\images\icons\strength
mkdir assets\images\icons\flexibility
mkdir assets\images\profile
```

### **3단계: HTML에서 사용**
```html
<!-- 히어로 배경 -->
<div class="hero" style="background-image: url('assets/images/backgrounds/hero-bg.jpg')">

<!-- 운동 아이콘 -->
<img src="assets/images/icons/cardio/running.svg" alt="런닝" class="exercise-icon">
```

## 📝 **체크리스트**

### **Phase 2 시작 전 준비사항**
- [ ] 히어로 배경 이미지 (1920x1080)
- [ ] 기본 운동 아이콘 12개 (SVG)
- [ ] UI 아이콘 5개 (로딩, 에러 등)
- [ ] 기본 프로필 이미지
- [ ] 이미지 최적화 완료

### **선택사항 (나중에 추가 가능)**
- [ ] 고급 일러스트레이션
- [ ] 애니메이션 아이콘
- [ ] 다크모드용 이미지
- [ ] 다국어 지원 이미지

---

**💡 팁**: Phase 2 진행하면서 필요에 따라 이미지를 점진적으로 추가해도 됩니다. 우선 기본적인 아이콘들만 준비하고 시작하는 것을 추천합니다!
