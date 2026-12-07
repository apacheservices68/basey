// 12072026 Thumbnails are absolute URLs on the storage host; plain <img> (no next/image) so no remote-image allow-list is needed.
export default function Thumb({ src, alt }: { src: string; alt: string }) {
  // eslint-disable-next-line @next/next/no-img-element
  return src === '' ? null : <img src={src} alt={alt} loading="lazy" />;
}
