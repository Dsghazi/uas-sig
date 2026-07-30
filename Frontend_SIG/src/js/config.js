const API_STORAGE_KEY = 'sig_api_base_url_v3';
const API_KEY_STORAGE_KEY = 'sig_api_key_v1';

function isCordovaRuntime() {
  return typeof window !== 'undefined' && Boolean(window.cordova);
}

function normalizeApiUrl(value, { allowEmpty = false } = {}) {
  const normalized = String(value || '').trim().replace(/\/$/, '');

  if (allowEmpty && normalized === '') return '';
  if (normalized === '/api' || /^https:\/\//i.test(normalized)) return normalized;

  // HTTP lokal hanya diperbolehkan untuk proses development di browser/emulator.
  if (import.meta.env.DEV && /^http:\/\/(localhost|127\.0\.0\.1|10\.0\.2\.2)(:\d+)?(\/.*)?$/i.test(normalized)) {
    return normalized;
  }

  throw new Error('Gunakan /api saat development atau URL API HTTPS saat aplikasi dipakai secara online.');
}

function getEnvironmentApiUrl() {
  return normalizeApiUrl(import.meta.env.VITE_API_BASE_URL, { allowEmpty: true });
}

function getDefaultApiBaseUrl() {
  const environmentUrl = getEnvironmentApiUrl();
  if (environmentUrl) return environmentUrl;

  // Browser development tetap memakai proxy Vite ke Laravel lokal.
  if (!isCordovaRuntime() && import.meta.env.DEV) return '/api';

  return '';
}

export function getApiBaseUrl() {
  const fromStorage = localStorage.getItem(API_STORAGE_KEY);
  const resolved = normalizeApiUrl(fromStorage || getDefaultApiBaseUrl(), { allowEmpty: true });

  if (!resolved) {
    throw new Error('Alamat API publik belum dikonfigurasi. Isi VITE_API_BASE_URL sebelum build APK atau atur melalui menu koneksi.');
  }

  return resolved;
}

export function setApiBaseUrl(url) {
  const normalized = normalizeApiUrl(url);
  localStorage.setItem(API_STORAGE_KEY, normalized);
  return normalized;
}

export function clearApiBaseUrlOverride() {
  localStorage.removeItem(API_STORAGE_KEY);
}

export function getApiKey() {
  return String(localStorage.getItem(API_KEY_STORAGE_KEY) || import.meta.env.VITE_SIG_API_KEY || '').trim();
}

export function setApiKey(value) {
  const normalized = String(value || '').trim();
  if (normalized) {
    localStorage.setItem(API_KEY_STORAGE_KEY, normalized);
  } else {
    localStorage.removeItem(API_KEY_STORAGE_KEY);
  }
  return normalized;
}
