// HealthCount - Form Validation Module
// 폼 검증 관련 함수

const Validation = {
    /**
     * 검증 규칙
     */
    rules: {
        required: (value) => value && value.toString().trim() !== '',
        email: (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value),
        minLength: (min) => (value) => value.length >= min,
        maxLength: (max) => (value) => value.length <= max,
        number: (value) => !isNaN(value) && value !== '',
        positiveNumber: (value) => !isNaN(value) && parseFloat(value) > 0,
        min: (min) => (value) => !isNaN(value) && parseFloat(value) >= min,
        max: (max) => (value) => !isNaN(value) && parseFloat(value) <= max,
        password: (value) => {
            // 최소 8자, 영문+숫자 포함
            return value.length >= 8 && /[a-zA-Z]/.test(value) && /[0-9]/.test(value);
        }
    },

    /**
     * 에러 메시지
     */
    messages: {
        required: '필수 입력 항목입니다.',
        email: '올바른 이메일 형식이 아닙니다.',
        minLength: (min) => `최소 ${min}자 이상 입력해주세요.`,
        maxLength: (max) => `최대 ${max}자까지 입력 가능합니다.`,
        number: '숫자만 입력 가능합니다.',
        positiveNumber: '양수만 입력 가능합니다.',
        min: (min) => `최소값은 ${min}입니다.`,
        max: (max) => `최대값은 ${max}입니다.`,
        password: '비밀번호는 최소 8자 이상, 영문과 숫자를 포함해야 합니다.'
    },

    /**
     * 필드 검증
     */
    validateField(field, rules) {
        const value = field.value;
        const errors = [];

        for (const [ruleName, ruleValue] of Object.entries(rules)) {
            let rule = this.rules[ruleName];
            
            // 규칙이 파라미터를 받는 경우
            if (typeof rule === 'function' && typeof ruleValue !== 'boolean') {
                rule = rule(ruleValue);
            }
            
            if (rule && !rule(value)) {
                const message = typeof this.messages[ruleName] === 'function'
                    ? this.messages[ruleName](ruleValue)
                    : this.messages[ruleName];
                errors.push(message);
                break; // 첫 번째 에러만 표시
            }
        }

        return errors;
    },

    /**
     * 폼 전체 검증
     */
    validateForm(formId, validationRules) {
        const form = document.getElementById(formId);
        if (!form) {
            console.error(`Form not found: ${formId}`);
            return { isValid: false, errors: {}, data: {} };
        }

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
                    errorDiv.className = 'error-message text-danger text-sm mt-xs';
                    errorDiv.textContent = fieldErrors[0];
                    field.parentNode.appendChild(errorDiv);
                }
            }
        }

        return { 
            isValid, 
            errors, 
            data: Object.fromEntries(formData) 
        };
    },

    /**
     * 실시간 검증 설정
     */
    setupRealtimeValidation(formId, validationRules) {
        const form = document.getElementById(formId);
        if (!form) return;

        for (const fieldName of Object.keys(validationRules)) {
            const field = form.querySelector(`[name="${fieldName}"]`);
            if (field) {
                field.addEventListener('blur', () => {
                    const errors = this.validateField(field, validationRules[fieldName]);
                    
                    // 기존 에러 제거
                    const existingError = field.parentNode.querySelector('.error-message');
                    if (existingError) existingError.remove();
                    field.classList.remove('error');

                    // 새 에러 표시
                    if (errors.length > 0) {
                        field.classList.add('error');
                        const errorDiv = document.createElement('div');
                        errorDiv.className = 'error-message text-danger text-sm mt-xs';
                        errorDiv.textContent = errors[0];
                        field.parentNode.appendChild(errorDiv);
                    }
                });
            }
        }
    }
};

console.log('✅ HealthCount Validation Module loaded');

