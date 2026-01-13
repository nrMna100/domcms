import { Fancybox } from '@fancyapps/ui';
import '@fancyapps/ui/dist/fancybox/fancybox.css';
import { Controller } from '@hotwired/stimulus';
import QuillToggleFullscreenButton from 'quill-toggle-fullscreen-button';
import Sortable from 'sortablejs';

// Обработка событий
['turbo:load', 'DOMContentLoaded'].forEach((event) => {
    document.addEventListener(event, () => {
        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        [...tooltipTriggerList].map(
            (tooltipTriggerEl) => new window.Bootstrap.Tooltip(tooltipTriggerEl, { sanitize: false })
        );


        Fancybox.bind('[data-fancybox]', {});
        document.querySelectorAll('.sortable-gallery').forEach((gallery) => {
            new Sortable(gallery, {
                animation: 150,
                ghostClass: 'sortable-ghost',
                onUpdate: function () {
                    fetch('/api/fields/sort', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ fields: this.toArray() }),
                    })
                        .then((response) => response.json())
                        .then((data) => {
                            let toastWrapper = document.querySelector('[data-controller="toast"]');
                            let toastController =
                                window.application.getControllerForElementAndIdentifier(
                                    toastWrapper,
                                    'toast'
                                );
                            toastController.toast(data.message, 'success');
                        });
                },
            });
        });
    });
});

// Обработка копирования текста
window.copyText = function (btn) {
    navigator.clipboard.writeText(btn.dataset.text).then((r) => console.log(r));
};

// Обработка редактора Quill
document.addEventListener('orchid:quill', (event) => {
    // Object for registering plugins
    event.detail.quill.register('modules/toggleFullscreen', QuillToggleFullscreenButton);

    // Parameter object for initialization
    event.detail.options.modules = {
        toolbar: [
            [{ header: '1' }, { header: '2' }, { header: '3' }],
            ['bold', 'italic', 'underline', 'strike'],
            ['blockquote'],
            ['link', 'image'],
            [{ list: 'ordered' }, { list: 'bullet' }],
            [{ script: 'sub' }, { script: 'super' }],
            [{ color: [] }, { background: [] }],
            [{ align: [] }],
            ['clean'],
        ],
        toggleFullscreen: true,
    };
});

// Обработчик кастомного поля цвета - App\Orchid\Fields\ColorNullable
Orchid.register(
    'color-nullable',
    class extends Controller {
        static targets = [
            'colorInput',
            'hiddenInput',
            'statusIndicator',
            'statusText',
            'statusIcon',
            'clearBtn',
        ];
        static values = { name: String };

        connect() {
            this.updateDisplay();
        }

        // Обновляем отображение и скрытое поле
        updateDisplay() {
            const colorValue = this.colorInputTarget.value;
            const hasColor = colorValue && colorValue !== '#000000';

            if (hasColor) {
                // Если цвет выбран и не черный по умолчанию
                this.hiddenInputTarget.value = colorValue;
                this.element.classList.remove('color-nulled');
                this.element.classList.add('color-selected');
                this.statusTextTarget.textContent = `Выбран цвет: ${colorValue}`;

                // Устанавливаем цвет для индикатора
                if (this.hasStatusIconTarget) {
                    this.statusIconTarget.style.background = colorValue;
                    this.statusIconTarget.style.borderColor = colorValue;
                }
            } else {
                // Если цвет пустой или черный по умолчанию
                this.hiddenInputTarget.value = '';
                this.element.classList.remove('color-selected');
                this.element.classList.add('color-nulled');
                this.statusTextTarget.textContent = 'Цвет не выбран';

                // Сбрасываем индикатор
                if (this.hasStatusIconTarget) {
                    this.statusIconTarget.style.background = 'transparent';
                    this.statusIconTarget.style.borderColor = '#ccc';
                }
            }
        }

        // Очистка цвета
        clearColor() {
            this.colorInputTarget.value = '#000000';
            this.updateDisplay();
        }
    }
);
