<?php
function tema_sekarang(): string {
    // nilai cookie dikontrol pengguna: hanya terima nilai yang dikenal
    return (($_COOKIE['tema'] ?? '') === 'gelap') ? 'gelap' : 'terang';
}
function tema_style(): string {
    return tema_sekarang() === 'gelap'
        ? 'background:#1e1e2e;color:#eee'
        : 'background:#f3f5f9;color:#222';
}
