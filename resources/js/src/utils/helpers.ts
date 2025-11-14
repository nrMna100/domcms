export const getPhoneLink = (phone?: string | null): string =>
    phone ? 'tel:' + phone.replace(/[^0-9]/g, '') : '';

export function getDataAttributes(dataAttr: object): string {
    const attributesArray: string[] = [];

    Object.entries(dataAttr).forEach(([key, value]) => {
        attributesArray.push(`data-${key}="${String(value)}"`);
    });

    return attributesArray.join(' ');
}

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
