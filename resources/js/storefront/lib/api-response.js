export class ApiContractError extends Error {
    constructor(message, response = null) {
        super(message);
        this.name = 'ApiContractError';
        this.response = response;
    }
}

function isRecord(value) {
    return value !== null && typeof value === 'object' && !Array.isArray(value);
}

function parseBody(body) {
    if (isRecord(body)) {
        return body;
    }

    if (typeof body === 'string' && body.trim() !== '') {
        try {
            const parsed = JSON.parse(body);
            return isRecord(parsed) ? parsed : null;
        } catch {
            return null;
        }
    }

    return null;
}

export function unwrapApiData(body) {
    const parsed = parseBody(body);

    if (!parsed) {
        throw new ApiContractError('সার্ভার valid JSON response দেয়নি।', body);
    }

    return isRecord(parsed.data) ? parsed.data : parsed;
}

export function requireFields(payload, fields, context = 'API response') {
    const missing = fields.filter(
        field => payload[field] === undefined || payload[field] === null,
    );

    if (missing.length > 0) {
        throw new ApiContractError(
            `${context}-এ প্রয়োজনীয় field নেই: ${missing.join(', ')}।`,
            payload,
        );
    }

    return payload;
}

export function redirectUrlFrom(body) {
    const payload = unwrapApiData(body);
    const url = payload.tracking_url || payload.redirect_url || payload.invoice_url;

    if (typeof url !== 'string' || url.trim() === '') {
        throw new ApiContractError(
            'অর্ডার তৈরি হয়েছে, কিন্তু redirect URL পাওয়া যায়নি।',
            body,
        );
    }

    return url;
}
