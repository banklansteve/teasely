function readXsrfToken() {
    if (typeof document === 'undefined') {
        return '';
    }

    const match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]*)/);

    return match ? decodeURIComponent(match[1]) : '';
}

/**
 * Laravel JSON endpoints on the web stack (requires XSRF-TOKEN cookie + header).
 *
 * @param {RequestInit['method']} method
 * @param {string} url
 * @param {unknown} [body]
 * @returns {Promise<any>}
 */
export async function laravelFetchJson(method, url, body = undefined) {
    const xsrf = readXsrfToken();

    const headers = {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        ...(xsrf ? { 'X-XSRF-TOKEN': xsrf } : {}),
    };

    if (body !== undefined) {
        headers['Content-Type'] = 'application/json';
    }

    const res = await fetch(url, {
        method,
        headers,
        credentials: 'same-origin',
        body: body === undefined ? undefined : JSON.stringify(body),
    });

    const text = await res.text();
    let json = {};

    if (text && text.trim()) {
        try {
            json = JSON.parse(text);
        } catch {
            json = {};
        }
    }

    if (!res.ok) {
        let msg = json?.message ?? res.statusText ?? 'Request failed';

        if (res.status === 422 && json?.errors && typeof json.errors === 'object') {
            const keys = Object.keys(json.errors);
            const firstKey = keys[0];
            const first = firstKey ? json.errors[firstKey]?.[0] : null;

            if (first) {
                msg = first;
            }
        }

        throw new Error(typeof msg === 'string' ? msg : 'Request failed');
    }

    return json;
}
