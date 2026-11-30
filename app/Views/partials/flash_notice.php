<?php
    $noticeMessage = trim((string) ($message ?? ''));
    $noticeType = ($type ?? 'success') === 'error' ? 'error' : 'success';
?>
<?php if ($noticeMessage !== '') : ?>
    <style {csp-style-nonce}>
        .flash-notice-backdrop { position: fixed; inset: 0; z-index: 10000; display: grid; place-items: center; padding: 20px; background: rgba(35, 25, 28, .48); backdrop-filter: blur(3px); animation: flashNoticeFade .18s ease-out; }
        .flash-notice-card { position: relative; width: min(100%, 420px); box-sizing: border-box; padding: 30px 28px 24px; border-radius: 18px; background: #fff; box-shadow: 0 22px 70px rgba(30, 15, 20, .28); text-align: center; animation: flashNoticePop .22s ease-out; }
        .flash-notice-icon { display: grid; place-items: center; width: 58px; height: 58px; margin: 0 auto 15px; border-radius: 50%; font-size: 28px; font-weight: 700; }
        .flash-notice-card.success .flash-notice-icon { color: #18764b; background: #e3f5eb; }
        .flash-notice-card.error .flash-notice-icon { color: #a74438; background: #fff0ed; }
        .flash-notice-card h2 { margin: 0 0 10px; color: #34292c; font-size: 21px; }
        .flash-notice-card p { margin: 0; color: #6c6063; line-height: 1.55; overflow-wrap: anywhere; }
        .flash-notice-close { margin-top: 22px; min-width: 115px; padding: 10px 20px; border: 0; border-radius: 9px; background: #e8798d; color: #fff; font-size: 15px; font-weight: 700; cursor: pointer; }
        .flash-notice-close:hover { background: #d9667b; }
        .flash-notice-dismiss { position: absolute; top: 12px; right: 14px; border: 0; background: transparent; color: #8c7e82; font-size: 24px; cursor: pointer; }
        @keyframes flashNoticeFade { from { opacity: 0; } to { opacity: 1; } }
        @keyframes flashNoticePop { from { opacity: 0; transform: translateY(8px) scale(.98); } to { opacity: 1; transform: translateY(0) scale(1); } }
        @media (prefers-reduced-motion: reduce) { .flash-notice-backdrop, .flash-notice-card { animation: none; } }
    </style>
    <div class="flash-notice-backdrop" id="flashNoticeBackdrop" role="presentation">
        <section class="flash-notice-card <?= esc($noticeType, 'attr'); ?>" role="dialog" aria-modal="true" aria-labelledby="flashNoticeTitle" aria-describedby="flashNoticeMessage">
            <button class="flash-notice-dismiss" type="button" aria-label="Tutup notifikasi" data-close-flash>&times;</button>
            <div class="flash-notice-icon" aria-hidden="true"><?= $noticeType === 'error' ? '!' : '&#10003;'; ?></div>
            <h2 id="flashNoticeTitle"><?= $noticeType === 'error' ? 'Periksa kembali' : 'Berhasil'; ?></h2>
            <p id="flashNoticeMessage"><?= esc($noticeMessage); ?></p>
            <button class="flash-notice-close" type="button" data-close-flash>Mengerti</button>
        </section>
    </div>
    <script {csp-script-nonce}>
        const flashBackdrop = document.getElementById('flashNoticeBackdrop');
        flashBackdrop?.addEventListener('click', function (event) {
            if (event.target === flashBackdrop) flashBackdrop.remove();
        });
        document.querySelectorAll('[data-close-flash]').forEach(function (button) {
            button.addEventListener('click', function () { flashBackdrop?.remove(); });
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') flashBackdrop?.remove();
        });
        document.querySelector('.flash-notice-close')?.focus();
    </script>
<?php endif; ?>
