import { describe, expect, it } from 'vitest';
import { slugFromSegments } from '@/lib/path';

describe('slugFromSegments', () => {
  it('maps the root to home', () => {
    expect(slugFromSegments(undefined)).toBe('home');
    expect(slugFromSegments([])).toBe('home');
  });

  it('drops the .htm suffix and lower-cases', () => {
    expect(slugFromSegments(['services.htm'])).toBe('services');
    expect(slugFromSegments(['Happy-Hour.htm'])).toBe('happy-hour');
    expect(slugFromSegments(['sign-up'])).toBe('sign-up');
  });

  it('refuses what is not a page slug', () => {
    expect(slugFromSegments(['favicon.ico'])).toBeNull();
    expect(slugFromSegments(['a', 'b'])).toBeNull();
    expect(slugFromSegments(['..%2Fetc'])).toBeNull();
    expect(slugFromSegments(['%E0%A4%A'])).toBeNull();
    expect(slugFromSegments(['-bad'])).toBeNull();
  });
});
