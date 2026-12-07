import { config } from '@/lib/config';

const parts = (seconds: number, options: Intl.DateTimeFormatOptions): Record<string, string> =>
  Object.fromEntries(new Intl.DateTimeFormat('en-GB', { timeZone: config.timezone, ...options }).formatToParts(new Date(seconds * 1000)).map((part) => [part.type, part.value]));

// 12072026 dd/mm/yyyy and dd/mm/yyyy HH:mm in the site zone, the formats the PHP frontend prints.
export function formatDate(seconds: number): string {
  const p = parts(seconds, { day: '2-digit', month: '2-digit', year: 'numeric' });
  return `${p.day}/${p.month}/${p.year}`;
}

export function formatDateTime(seconds: number): string {
  const p = parts(seconds, { hour: '2-digit', minute: '2-digit', hourCycle: 'h23' });
  return `${formatDate(seconds)} ${p.hour}:${p.minute}`;
}

export const formatNumber = (value: number): string => new Intl.NumberFormat('vi-VN').format(value);
