// @ts-ignore
import Inputmask from '@node/inputmask';
export function usePhoneInputMask(inputElement: HTMLInputElement ) {
    const inputmask = new Inputmask({
        jitMasking: true,
        showMaskOnFocus: false,
        showMaskOnHover: false,
        mask: '(+7)|(8) (999) 999-99-99',
    });
    inputmask.mask(inputElement);
}

export function useNameInputMask(inputElement: HTMLInputElement ) {
    const inputmask = new Inputmask({
        showMaskOnFocus: false,
        showMaskOnHover: false,
        mask: 'Tb{1,50} Tb{1,50} Tb{1,50}',
        placeholder: ' ',
        definitions: {
            T: {
                validator: '[А-Яа-яЁёA-Za-z]',
                casing: 'upper',
            },
            b: {
                validator: '[А-Яа-яЁёA-Za-z]',
                casing: 'lower',
            },
        },
    });
    inputmask.mask(inputElement);
}
