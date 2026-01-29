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

export function setSnippets(snippets: any[] | null): void {
    snippets?.forEach((snippet) => {
        const { code, place = 'footer' } = snippet;
        if (!code?.trim()) return;

        const target = place === 'header' ? document.head : document.body;

        const parser = document.createElement('div');
        parser.innerHTML = code.trim();

        Array.from(parser.children).forEach((element) => {
            if (element.tagName.toLowerCase() === 'script') {
                const script = document.createElement('script');

                script.textContent = element.textContent;
                script.async = true;

                target.appendChild(script);
            } else {
                target.appendChild(element.cloneNode(true));
            }
        });

        parser.remove();
    });
}

export function initializeLeadgets(projectKey?: string): void {
    if (!projectKey) return;

    const script = document.createElement('script');
    script.innerHTML = `
        (function () {
            window.leadgets =
                window.leadgets ||
                function () {
                    (leadgets.q = leadgets.q || []).push(arguments);
                };
            const u = 'https://cdn.leadgets.ru/',
                v = 'v1.js',
                s = {
                    link: [
                        {
                            href: u,
                            rel: 'dns-prefetch',
                        },
                        {
                            href: u,
                            rel: 'preconnect',
                        },
                        {
                            href: u + v,
                            rel: 'preload',
                            as: 'script',
                        },
                    ],
                    script: [
                        {
                            src: u + v,
                            async: '',
                        },
                    ],
                };
            Object.keys(s).forEach(function (c) {
                s[c].forEach(function (d) {
                    let e = document.createElement(c),
                        a;
                    for (a in d) e.setAttribute(a, d[a]);
                    document.head.appendChild(e);
                });
            });
        })();
        leadgets('init', '${projectKey}');
	`;
    script.async = true;
    document.head.appendChild(script);
}

export function initializeYandexMetrica(counterId?: number): void {
    if (!counterId) return;

    const script = document.createElement('script');
    script.innerHTML = `
		(function (m, e, t, r, i, k, a) {
            m[i] =
                m[i] ||
                function () {
                    (m[i].a = m[i].a || []).push(arguments);
                };
            m[i].l = 1 * new Date();
            for (var j = 0; j < document.scripts.length; j++) {
                if (document.scripts[j].src === r) {
                    return;
                }
            }
            (k = e.createElement(t)),
                (a = e.getElementsByTagName(t)[0]),
                (k.async = 1),
                (k.src = r),
                a.parentNode.insertBefore(k, a);
        })(
            window,
            document,
            'script',
            'https://mc.yandex.ru/metrika/tag.js',
            'ym'
        );

		ym(${counterId}, "init", {
			clickmap: true,
			trackLinks: true,
			accurateTrackBounce: true,
			webvisor: true
		});
	`;
    script.async = true;
    document.head.appendChild(script);

    const noScript = document.createElement('noscript');
    noScript.innerHTML = `
        <div>
            <img
                src="https://mc.yandex.ru/watch/${counterId}"
                style="position: absolute; left: -9999px"
                alt=""
            />
        </div>
    `;
    document.head.appendChild(noScript);
}

export function get_current_location() {
    return window.location.href;
}
