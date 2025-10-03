// HealthCount - API Communication Module
// API 통신 관련 함수

const API = {
    baseURL: '/api',

    /**
     * HTTP 요청 헬퍼
     */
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
            Utils.loading.show();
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
            Utils.loading.hide();
        }
    },

    /**
     * 사용자 관련 API
     */
    user: {
        async register(userData) {
            return API.request('/users/register', {
                method: 'POST',
                body: JSON.stringify(userData)
            });
        },

        async login(credentials) {
            return API.request('/users/login', {
                method: 'POST',
                body: JSON.stringify(credentials)
            });
        },

        async logout() {
            return API.request('/users/logout', {
                method: 'POST'
            });
        },

        async getCurrentUser() {
            return API.request('/users/me');
        },

        async updateProfile(userData) {
            return API.request('/users/profile', {
                method: 'PUT',
                body: JSON.stringify(userData)
            });
        }
    },

    /**
     * 운동 기록 관련 API
     */
    workout: {
        async create(workoutData) {
            return API.request('/workouts', {
                method: 'POST',
                body: JSON.stringify(workoutData)
            });
        },

        async getList(filters = {}) {
            const params = new URLSearchParams(filters);
            return API.request(`/workouts?${params}`);
        },

        async getById(id) {
            return API.request(`/workouts/${id}`);
        },

        async update(id, workoutData) {
            return API.request(`/workouts/${id}`, {
                method: 'PUT',
                body: JSON.stringify(workoutData)
            });
        },

        async delete(id) {
            return API.request(`/workouts/${id}`, {
                method: 'DELETE'
            });
        },

        async getStats(period = 'month') {
            return API.request(`/workouts/stats?period=${period}`);
        },

        async getProgress(exerciseType) {
            return API.request(`/workouts/progress?type=${exerciseType}`);
        }
    },

    /**
     * 목표 관련 API
     */
    goal: {
        async getList() {
            return API.request('/goals');
        },

        async create(goalData) {
            return API.request('/goals', {
                method: 'POST',
                body: JSON.stringify(goalData)
            });
        },

        async update(id, goalData) {
            return API.request(`/goals/${id}`, {
                method: 'PUT',
                body: JSON.stringify(goalData)
            });
        },

        async delete(id) {
            return API.request(`/goals/${id}`, {
                method: 'DELETE'
            });
        }
    }
};

console.log('✅ HealthCount API Module loaded');

