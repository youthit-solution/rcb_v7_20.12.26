import fs from 'node:fs';
import path from 'node:path';

export type Locale = 'en' | 'bn';

type Dict = Record<string, unknown>;

const localesDir = path.resolve(process.cwd(), 'locales');
const dictionaries: Record<Locale, Dict> = {
  en: JSON.parse(fs.readFileSync(path.join(localesDir, 'en.json'), 'utf8')) as Dict,
  bn: JSON.parse(fs.readFileSync(path.join(localesDir, 'bn.json'), 'utf8')) as Dict,
};

function lookup(dict: Dict, keyPath: string): string | null {
  const parts = keyPath.split('.');
  let cur: unknown = dict;
  for (const part of parts) {
    if (cur && typeof cur === 'object' && !Array.isArray(cur) && part in (cur as Dict)) {
      cur = (cur as Dict)[part];
    } else {
      return null;
    }
  }
  return typeof cur === 'string' || typeof cur === 'number' ? String(cur) : null;
}

export function t(
  locale: Locale,
  key: string,
  params: Record<string, string | number | null | undefined> = {},
  explicitLocale?: Locale,
): string {
  const activeLocale = explicitLocale ?? locale;
  const normalizedKey = key.startsWith('site.') ? key.slice(5) : key;

  let text = lookup(dictionaries[activeLocale], normalizedKey);
  if (text === null && activeLocale !== 'en') {
    text = lookup(dictionaries.en, normalizedKey);
  }
  if (text === null) {
    return key;
  }

  for (const [k, v] of Object.entries(params)) {
    const val = v == null ? '' : String(v);
    text = text.replace(new RegExp(`:${k}\\b`, 'g'), val);
  }

  return text;
}

const MONTHS_SHORT_EN = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
const MONTHS_FULL_EN = [
  'January', 'February', 'March', 'April', 'May', 'June',
  'July', 'August', 'September', 'October', 'November', 'December',
];
const MONTHS_SHORT_BN = ['জানু', 'ফেব্রু', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টে', 'অক্টো', 'নভে', 'ডিসে'];
const MONTHS_FULL_BN = [
  'জানুয়ারি', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন',
  'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর',
];

export function parseDate(input: string | Date | null | undefined): Date | null {
  if (!input) return null;
  if (input instanceof Date) return Number.isNaN(input.getTime()) ? null : input;
  const s = String(input).trim();
  if (!s) return null;
  // MySQL datetime "YYYY-MM-DD HH:MM:SS" or date "YYYY-MM-DD"
  const isoLike = s.includes(' ') && !s.includes('T') ? s.replace(' ', 'T') : s;
  const d = new Date(isoLike);
  return Number.isNaN(d.getTime()) ? null : d;
}

export function formatDate(
  input: string | Date | null | undefined,
  pattern: 'd M Y' | 'M d, Y' | 'h:i A' | 'g:i A' | 'd M Y, h:i A' | 'F j, Y' | 'F-Y' | 'Y' | 'F',
  locale: Locale = 'en',
): string {
  const d = parseDate(input);
  if (!d) return '';

  const year = d.getFullYear();
  const monthIdx = d.getMonth();
  const day = d.getDate();
  const dd = String(day).padStart(2, '0');
  const hours24 = d.getHours();
  const minutes = String(d.getMinutes()).padStart(2, '0');
  const ampm = hours24 >= 12 ? (locale === 'bn' ? 'PM' : 'PM') : (locale === 'bn' ? 'AM' : 'AM');
  const hours12 = hours24 % 12 || 12;
  const hh = String(hours12).padStart(2, '0');

  const mShort = (locale === 'bn' ? MONTHS_SHORT_BN : MONTHS_SHORT_EN)[monthIdx];
  const mFull = (locale === 'bn' ? MONTHS_FULL_BN : MONTHS_FULL_EN)[monthIdx];

  switch (pattern) {
    case 'd M Y':
      return `${dd} ${mShort} ${year}`;
    case 'M d, Y':
      return `${mShort} ${dd}, ${year}`;
    case 'h:i A':
      return `${hh}:${minutes} ${ampm}`;
    case 'g:i A':
      return `${hours12}:${minutes} ${ampm}`;
    case 'd M Y, h:i A':
      return `${dd} ${mShort} ${year}, ${hh}:${minutes} ${ampm}`;
    case 'F j, Y':
      return `${mFull} ${day}, ${year}`;
    case 'F-Y':
      return `${MONTHS_FULL_EN[monthIdx]}-${year}`;
    case 'Y':
      return String(year);
    case 'F':
      return mFull;
  }
}

export function toIsoString(input: string | Date | null | undefined): string | null {
  const d = parseDate(input);
  return d ? d.toISOString() : null;
}

export function calcAge(dob: string | Date | null | undefined): number {
  const d = parseDate(dob);
  if (!d) return 0;
  const now = new Date();
  let age = now.getFullYear() - d.getFullYear();
  const m = now.getMonth() - d.getMonth();
  if (m < 0 || (m === 0 && now.getDate() < d.getDate())) {
    age--;
  }
  return Math.max(0, age);
}
