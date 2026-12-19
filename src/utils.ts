export function slugify(input: string | null | undefined, separator = '-'): string {
  if (!input) return '';
  return String(input)
    .normalize('NFKD')
    .replace(/[\u0300-\u036f]/g, '')
    .toLowerCase()
    .replace(/[^a-z0-9]+/g, separator)
    .replace(new RegExp(`^${separator}+|${separator}+$`, 'g'), '')
    .replace(new RegExp(`${separator}{2,}`, 'g'), separator);
}

export function strLimit(input: string | null | undefined, limit = 100, end = '...'): string {
  const s = String(input ?? '');
  if (s.length <= limit) return s;
  return s.slice(0, limit).trimEnd() + end;
}

export function escapeHtml(input: unknown): string {
  return String(input ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

export function nl2br(input: string | null | undefined): string {
  return escapeHtml(input ?? '').replace(/\r\n|\r|\n/g, '<br>\n');
}

export function formatTeamDisplayName(name: string): string {
  return String(name ?? '').replace(/[\p{L}\p{N}]+/gu, (word) => {
    if (word.length <= 4 && word.length > 1 && word.toUpperCase() === word) {
      return word;
    }
    return word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
  });
}

export function sanitizeRichText(html: string | null | undefined): string {
  let clean = String(html ?? '').trim();
  if (!clean) return '';

  if (!/<[a-z][^>]*>/i.test(clean)) {
    return nl2br(clean);
  }

  clean = clean
    .replace(/<(script|style)\b[^>]*>[\s\S]*?<\/\1>/gi, '')
    .replace(/\s+on[a-z]+\s*=\s*("[^"]*"|'[^']*'|[^\s>]+)/gi, '')
    .replace(/\s+(class|id|style|target|rel)\s*=\s*("[^"]*"|'[^']*'|[^\s>]+)/gi, '');

  clean = clean.replace(/<a\b([^>]*)>/gi, (_match, attrs: string) => {
    const m = /\bhref\s*=\s*(?:"([^"]*)"|'([^']*)')/i.exec(attrs);
    if (!m) return '<a>';
    const url = m[1] || m[2] || '';
    if (!/^(https?:\/\/|mailto:|\/|#)/i.test(url)) {
      return '<a>';
    }
    return `<a href="${escapeHtml(url)}" target="_blank" rel="noopener noreferrer">`;
  });

  // Strip tags except safe subset
  const allowed = new Set(['p', 'br', 'strong', 'b', 'em', 'i', 'ul', 'ol', 'li', 'h3', 'h4', 'h5', 'a', 'hr']);
  clean = clean.replace(/<\/?([a-z0-9]+)\b[^>]*>/gi, (full, tag: string) => {
    const lower = tag.toLowerCase();
    if (!allowed.has(lower)) return '';
    return full;
  });

  return clean.trim();
}

export function sanitizeMatchInfo(html: string | null | undefined): string {
  const raw = String(html ?? '').trim();
  if (!raw) return '';

  const dropTags = ['button', 'embed', 'form', 'iframe', 'input', 'math', 'object', 'script', 'select', 'style', 'svg', 'template', 'textarea'];
  let clean = raw;
  for (const tag of dropTags) {
    clean = clean.replace(new RegExp(`<${tag}\\b[^>]*>[\\s\\S]*?<\\/${tag}>`, 'gi'), '');
    clean = clean.replace(new RegExp(`<${tag}\\b[^>]*\\/?>`, 'gi'), '');
  }

  clean = clean
    .replace(/<!--[\s\S]*?-->/g, '')
    .replace(/\s+on[a-z]+\s*=\s*("[^"]*"|'[^']*'|[^\s>]+)/gi, '')
    .replace(/(href|src)\s*=\s*(["'])\s*(javascript|vbscript|data):[^"']*\2/gi, '$1="#"');

  const allowedTags = new Set([
    'a', 'b', 'blockquote', 'br', 'caption', 'code', 'col', 'colgroup', 'del', 'div',
    'em', 'font', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'hr', 'i', 'img', 'li', 'ol',
    'p', 'pre', 's', 'span', 'strong', 'sub', 'sup', 'table', 'tbody', 'td', 'tfoot',
    'th', 'thead', 'tr', 'u', 'ul',
  ]);

  clean = clean.replace(/<\/?([a-z0-9]+)\b([^>]*)>/gi, (full, tag: string) => {
    const lower = tag.toLowerCase();
    if (!allowedTags.has(lower)) return '';
    return full;
  });

  return clean.trim();
}

export function oversToBalls(overs: string | null | undefined): number {
  if (!overs) return 0;
  const [whole, part = '0'] = String(overs).split('.', 2);
  return (parseInt(whole || '0', 10) || 0) * 6 + (parseInt(part || '0', 10) || 0);
}

export function parseOversFloat(overs: string | null | undefined): number {
  if (!overs || overs === '-') return 0;
  const [whole, part = '0'] = String(overs).split('.', 2);
  return (parseFloat(whole || '0') || 0) + (parseInt(part || '0', 10) || 0) / 6;
}

export function ballsToOversText(legalBalls: number): string {
  return `${Math.floor(legalBalls / 6)}.${legalBalls % 6}`;
}
