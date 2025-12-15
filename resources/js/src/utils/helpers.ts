export const getPhoneLink = (phone?: string | null): string =>
    phone ? 'tel:' + phone.replace(/[^0-9]/g, '') : '';

export function getModalData(prefix: string, fields?: Record<string, any>): Object {
    return {
        title: fields?.[`${prefix}_title`],
        subtitle: fields?.[`${prefix}_subtitle`],
        submit_label: fields?.[`${prefix}_submit_label`],
        submit_yandex_goal: fields?.[`${prefix}_submit_yandex_goal`],
    };
}

export function setButtonColors(prefix: string, fields?: Record<string, any>): Object {
    return {
        labelColor: fields?.[`${prefix}_label_color`],
        backgroundColor: fields?.[`${prefix}_background_color`],
        borderColor: fields?.[`${prefix}_border_color`],
        iconFillColor: fields?.[`${prefix}_icon_fill_color`],
        iconBorderColor: fields?.[`${prefix}_icon_border_color`],
        labelHoverColor: fields?.[`${prefix}_label_hover_color`],
        backgroundHoverColor: fields?.[`${prefix}_background_hover_color`],
        borderHoverColor: fields?.[`${prefix}_border_hover_color`],
        iconFillHoverColor: fields?.[`${prefix}_icon_fill_hover_color`],
        iconBorderHoverColor: fields?.[`${prefix}_icon_border_hover_color`],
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
