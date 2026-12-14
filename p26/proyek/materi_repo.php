<?php

declare(strict_types=1);

function materi_semua(PDO $pdo): array
{
    return $pdo->query(
        "SELECT id_materi, judul, kategori, urutan FROM materi ORDER BY urutan, id_materi"
    )->fetchAll();
}

function materi_cari(PDO $pdo, int $id): ?array
{
    $st = $pdo->prepare(
        "SELECT id_materi, judul, kategori, isi, gambar, urutan FROM materi WHERE id_materi = :id"
    );
    $st->execute([":id" => $id]);
    return $st->fetch() ?: null;
}

function materi_tambah(PDO $pdo, string $judul, string $kategori, string $isi, ?string $gambar, int $urutan): int
{
    $st = $pdo->prepare(
        "INSERT INTO materi (judul, kategori, isi, gambar, urutan)
         VALUES (:judul, :kategori, :isi, :gambar, :urutan)"
    );
    $st->execute([
        ":judul" => $judul,
        ":kategori" => $kategori,
        ":isi" => $isi,
        ":gambar" => $gambar,
        ":urutan" => $urutan
    ]);
    return (int) $pdo->lastInsertId();
}

function materi_ubah(PDO $pdo, int $id, string $judul, string $kategori, string $isi, ?string $gambar, int $urutan): void
{
    $st = $pdo->prepare(
        "UPDATE materi
            SET judul = :judul, kategori = :kategori, isi = :isi, gambar = :gambar, urutan = :urutan
          WHERE id_materi = :id"
    );
    $st->execute([
        ":judul" => $judul,
        ":kategori" => $kategori,
        ":isi" => $isi,
        ":gambar" => $gambar,
        ":urutan" => $urutan,
        ":id" => $id
    ]);
}

function materi_hapus(PDO $pdo, int $id): int
{
    $st = $pdo->prepare("DELETE FROM materi WHERE id_materi = :id");
    $st->execute([":id" => $id]);
    return $st->rowCount();
}
