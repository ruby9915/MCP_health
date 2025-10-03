// HealthCount - UI Components Module
// 재사용 가능한 UI 컴포넌트

const Components = {
    /**
     * 모달 관리
     */
    modal: {
        show(title, content, onConfirm = null) {
            const modal = document.getElementById('mainModal');
            if (!modal) {
                console.error('Modal not found');
                return;
            }

            const titleEl = document.getElementById('modalTitle');
            const bodyEl = document.getElementById('modalBody');
            const confirmBtn = document.getElementById('modalConfirm');
            
            titleEl.textContent = title;
            bodyEl.innerHTML = content;
            modal.classList.add('active');
            
            if (onConfirm) {
                confirmBtn.onclick = () => {
                    onConfirm();
                    this.hide();
                };
            }
        },

        hide() {
            const modal = document.getElementById('mainModal');
            if (modal) {
                modal.classList.remove('active');
            }
        }
    },

    /**
     * 운동 기록 카드 생성
     */
    createWorkoutCard(workout) {
        const badges = [];
        if (workout.is_pr) {
            badges.push('<span class="badge badge-gold"><i class="fas fa-trophy"></i> 신기록</span>');
        }
        if (workout.intensity === 'high') {
            badges.push('<span class="badge badge-danger">고강도</span>');
        } else if (workout.intensity === 'medium') {
            badges.push('<span class="badge badge-primary">보통 강도</span>');
        } else if (workout.intensity === 'low') {
            badges.push('<span class="badge badge-secondary">저강도</span>');
        }

        return `
            <div class="workout-card" data-id="${workout.id}">
                <div class="workout-card-header">
                    <h3 class="workout-card-title">
                        <i class="fas fa-dumbbell"></i> ${workout.exercise_name}
                    </h3>
                    <span class="workout-card-date">${Utils.formatDate(workout.workout_date)}</span>
                </div>
                <div class="workout-card-stats">
                    <div class="workout-stat">
                        <div class="workout-stat-value">${workout.max_weight}kg</div>
                        <div class="workout-stat-label">최대 중량</div>
                    </div>
                    <div class="workout-stat">
                        <div class="workout-stat-value">${workout.sets} × ${workout.reps}</div>
                        <div class="workout-stat-label">세트 × 렙</div>
                    </div>
                    <div class="workout-stat">
                        <div class="workout-stat-value">${workout.duration_minutes}분</div>
                        <div class="workout-stat-label">운동 시간</div>
                    </div>
                </div>
                ${badges.length > 0 ? `<div class="mb-md">${badges.join(' ')}</div>` : ''}
                ${workout.notes ? `<p class="text-muted text-sm mb-md">${workout.notes}</p>` : ''}
                <div class="flex gap-sm">
                    <button class="btn btn-sm btn-secondary flex-1" onclick="editWorkout(${workout.id})">
                        <i class="fas fa-edit"></i> 수정
                    </button>
                    <button class="btn btn-sm btn-ghost" onclick="deleteWorkout(${workout.id})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
    },

    /**
     * 차트 생성 (Chart.js)
     */
    createChart(canvasId, type, data, options = {}) {
        const ctx = document.getElementById(canvasId);
        if (!ctx) {
            console.error(`Canvas not found: ${canvasId}`);
            return null;
        }

        const defaultOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: { color: '#ffffff' }
                }
            },
            scales: type !== 'doughnut' && type !== 'pie' ? {
                y: {
                    beginAtZero: true,
                    grid: { color: '#27272a' },
                    ticks: { color: '#9ca3af' }
                },
                x: {
                    grid: { color: '#27272a' },
                    ticks: { color: '#9ca3af' }
                }
            } : undefined
        };

        return new Chart(ctx, {
            type: type,
            data: data,
            options: { ...defaultOptions, ...options }
        });
    },

    /**
     * 빈 상태 표시
     */
    createEmptyState(icon = 'fa-dumbbell', title = '데이터가 없습니다', message = '', actionText = '', actionHref = '#') {
        return `
            <div class="empty-state">
                <i class="fas ${icon}"></i>
                <h3>${title}</h3>
                ${message ? `<p>${message}</p>` : ''}
                ${actionText ? `<a href="${actionHref}" class="btn btn-primary">${actionText}</a>` : ''}
            </div>
        `;
    },

    /**
     * 통계 카드 생성
     */
    createStatCard(value, label, trend = null) {
        const trendHtml = trend ? `
            <div class="stat-trend ${trend > 0 ? 'text-success' : 'text-danger'}">
                <i class="fas fa-arrow-${trend > 0 ? 'up' : 'down'}"></i>
                ${Math.abs(trend)}%
            </div>
        ` : '';

        return `
            <div class="stat-card">
                <div class="stat-value">${value}</div>
                <div class="stat-label">${label}</div>
                ${trendHtml}
            </div>
        `;
    }
};

console.log('✅ HealthCount Components Module loaded');

