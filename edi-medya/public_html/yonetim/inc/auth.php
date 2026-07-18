<?php
/** Panel oturum koruması — her panel sayfasının başında require edilir. */

require_once __DIR__ . '/../../inc/functions.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function girisYapildi(): bool
{
    return !empty($_SESSION['kullanici_id']);
}

function girisZorunlu(): void
{
    if (!girisYapildi()) {
        header('Location: /yonetim/login.php');
        exit;
    }
}

function aktifKullanici(): ?array
{
    if (!girisYapildi()) {
        return null;
    }
    $st = db()->prepare('SELECT id, kullanici_adi, ad FROM kullanicilar WHERE id = ? AND aktif = 1');
    $st->execute([$_SESSION['kullanici_id']]);
    return $st->fetch() ?: null;
}
