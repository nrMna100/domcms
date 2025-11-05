export default class InputValidator {
    private _hasError = false;
    private _errorMessage = '';

    validatePhone(value: string): boolean {
        if (value.length === 0) {
            this.setError('Поле обязательно для заполнения');
            return false;
        } else if (value.replace(/\D/g, '').length !== 11) {
            this.setError('Введите корректный номер');
            return false;
        }
        this.clearError();
        return true;
    }

    validateRequired(value: string): boolean {
        if (value.length === 0) {
            this.setError('Поле обязательно для заполнения');
            return false;
        }
        this.clearError();
        return true;
    }

    private setError(message: string) {
        this._hasError = true;
        this._errorMessage = message;
    }

    private clearError() {
        this._hasError = false;
        this._errorMessage = '';
    }

    getErrorState() {
        return {
            hasError: this._hasError,
            errorMessage: this._errorMessage
        };
    }
}
