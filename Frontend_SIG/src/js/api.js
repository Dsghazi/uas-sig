import { getApiBaseUrl, getApiKey } from './config.js';

export class ApiError extends Error {
  constructor(message, status = 0, payload = null) {
    super(message);
    this.name = 'ApiError';
    this.status = status;
    this.payload = payload;
  }
}

async function apiRequest(path, options = {}, explicitBaseUrl = null) {
  const headers = new Headers(options.headers || {});

  if (!headers.has('Accept')) {
    headers.set('Accept', 'application/json');
  }

  if (options.body !== undefined && options.body !== null && !headers.has('Content-Type')) {
    headers.set('Content-Type', 'application/json');
  }

  const apiKey = getApiKey();
  if (apiKey && !headers.has('X-SIG-API-Key')) {
    headers.set('X-SIG-API-Key', apiKey);
  }

  const baseUrl = (explicitBaseUrl || getApiBaseUrl()).replace(/\/$/, '');

  let response;
  try {
    response = await fetch(`${baseUrl}${path}`, {
      ...options,
      headers,
    });
  } catch (error) {
    throw new ApiError(
      'Server tidak dapat dihubungi. Periksa koneksi internet dan alamat API publik.',
      0,
      { cause: error?.message || String(error) },
    );
  }

  const payload = await response.json().catch(() => null);

  if (!response.ok) {
    const validationMessage = payload?.errors
      ? Object.values(payload.errors).flat()[0]
      : null;
    throw new ApiError(
      validationMessage || payload?.message || `Permintaan ke server gagal (HTTP ${response.status}).`,
      response.status,
      payload,
    );
  }

  return payload;
}

export const locationApi = {
  list: () => apiRequest('/locations'),
  create: (data) => apiRequest('/locations', {
    method: 'POST',
    body: JSON.stringify(data),
  }),
  update: (id, data) => apiRequest(`/locations/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data),
  }),
  remove: (id) => apiRequest(`/locations/${id}`, {
    method: 'DELETE',
  }),
};

export const routingApi = {
  calculate: (originId, destinationId) => apiRequest('/routing/route', {
    method: 'POST',
    body: JSON.stringify({
      origin_id: Number(originId),
      destination_id: Number(destinationId),
    }),
  }),
};

export const systemApi = {
  health: (baseUrl = null) => apiRequest('/health', {}, baseUrl),
};
