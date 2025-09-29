const getPhoneLink = (phone: string): string => "tel:" + phone.replace(/[^0-9]/g, "");

export default getPhoneLink;
