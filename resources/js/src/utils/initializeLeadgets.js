export default function initializeLeadgets(projectKey) {
    if (!projectKey) {
        return;
    }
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
    leadgets('init', projectKey.trim());
}
