export const getPhoneLink = (phone: string|null): string => phone ? "tel:" + phone.replace(/[^0-9]/g, "") : "";
