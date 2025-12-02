export const getPhoneLink = (phone?: string | null): string =>
    phone ? 'tel:' + phone.replace(/[^0-9]/g, '') : '';

export function getModalData(fields?: Object): Object {
    return {
        title: fields?.modal_title ?? '',
        subtitle: fields?.modal_subtitle ?? '',
        submit_label: fields?.modal_submit_label ?? '',
        submit_yandex_goal: fields?.modal_submit_yandex_goal ?? '',
    };
}

export function getButtonColors(fields?: Object): Object {
    return {
        button_background_color: fields?.button_background_color ?? '',
        button_background_hover_color: fields?.button_background_hover_color ?? '',
        button_border_color: fields?.button_border_color ?? '',
        button_border_hover_color: fields?.button_border_hover_color ?? '',
        button_icon_border_color: fields?.button_icon_border_color ?? '',
        button_icon_border_hover_color: fields?.button_icon_border_hover_color ?? '',
        button_icon_fill_color: fields?.button_icon_fill_color ?? '',
        button_icon_fill_hover_color: fields?.button_icon_fill_hover_color ?? '',
        button_label_color: fields?.button_label_color ?? '',
        button_label_hover_color: fields?.button_label_hover_color ?? '',
        button_value: fields?.button_value ?? '',
    };
}

export const executeWithMinimumDelay = async (promise: Promise<any>, delayMs: number) => {
    const startTime = Date.now();
    const result = await promise;
    const elapsedTime = Date.now() - startTime;
    const remainingDelay = delayMs - elapsedTime;

    if (remainingDelay > 0) {
        await new Promise((resolve) => setTimeout(resolve, remainingDelay));
    }

    return result;
};

export function formatPrice(price: string | number): string {
    const number = Number(price);

    if (isNaN(number)) return String(price);

    return number.toLocaleString('fr-FR').replace(/,/g, ' ');
}

export function calculateDiscountedPrice(price: number, discountPercent: number): number {
    if (discountPercent < 0 || discountPercent > 100 || price < 0) {
        return 0;
    }

    const discountAmount = (price * discountPercent) / 100;
    const discountedPrice = price - discountAmount;

    return Math.max(0, Math.floor(discountedPrice));
}

export function formatNumberRanges(numbers: number[] | null): string | number {
    if (!numbers || numbers.length === 0) return '';

    if (numbers.length === 1) return numbers[0];

    const sorted = [...new Set(numbers)].sort((a, b) => a - b);
    const result: string[] = [];

    let rangeStart = sorted[0];
    let previous = sorted[0];

    for (let i = 1; i <= sorted.length; i++) {
        const current = sorted[i];

        if (current !== previous + 1 || i === sorted.length) {
            result.push(
                rangeStart === previous ? rangeStart.toString() : `${rangeStart}-${previous}`
            );

            rangeStart = current;
        }

        previous = current;
    }

    return result.join(',');
}
