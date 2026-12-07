<?php
# 12072026 Dialog hosting the resource library. Plain markup + picker.js; no Bootstrap JS involved.
?>
<div id="rs-picker" class="rs-picker" hidden role="dialog" aria-modal="true" aria-label="Thư viện tài nguyên">
    <div class="rs-picker-box">
        <button type="button" class="rs-picker-close btn-close" aria-label="Đóng"></button>
        <iframe id="rs-picker-frame" title="Thư viện tài nguyên" loading="lazy"></iframe>
    </div>
</div>
<style>
    .rs-picker { position: fixed; inset: 0; z-index: 1090; background: rgba(0, 0, 0, .55); display: flex; align-items: center; justify-content: center; padding: 1.5rem; }
    .rs-picker[hidden] { display: none; }
    .rs-picker-box { position: relative; width: min(1200px, 100%); height: min(860px, 100%); background: #fff; border-radius: .6rem; overflow: hidden; }
    .rs-picker-box iframe { width: 100%; height: 100%; border: 0; }
    .rs-picker-close { position: absolute; top: .6rem; right: .6rem; z-index: 2; background-color: #fff; border-radius: 50%; padding: .5rem; }
</style>
