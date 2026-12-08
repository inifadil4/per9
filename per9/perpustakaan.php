<?php

trait MencatatAktivitas
{
    private array $riwayatAktivitas = [];

    public function catatAktivitas(string $aktivitas): void
    {
        $this->riwayatAktivitas[] = [
            "keterangan" => $aktivitas,
            "waktu" => date("Y-m-d H:i:s")
        ];
    }

    public function tampilkanRiwayatAktivitas(): void
    {
        echo "Riwayat {$this->judul}:<br>";
        foreach ($this->riwayatAktivitas as $no => $data) {
            echo ($no + 1) . ". [{$data['waktu']}] {$data['keterangan']}<br>";
        }
        echo "<br>";
    }
}

interface DapatDipinjam
{
    public function pinjam(): void;
    public function kembalikan(): void;
    public function getStatusPeminjaman(): string;
}

abstract class KoleksiPerpustakaan
{
    protected string $judul;
    protected int $tahunTerbit;

    public function __construct(string $judul, int $tahunTerbit)
    {
        $this->judul = $judul;
        $this->tahunTerbit = $tahunTerbit;
    }

    abstract public function tampilkanInformasi(): void;
}

class Buku extends KoleksiPerpustakaan implements DapatDipinjam
{
    use MencatatAktivitas;

    private bool $sedangDipinjam = false;

    public function tampilkanInformasi(): void
    {
        echo "Buku: {$this->judul} ({$this->tahunTerbit})<br>";
        $this->catatAktivitas("Informasi buku ditampilkan");  
    }

    public function pinjam(): void
    {
        if ($this->sedangDipinjam) {
            throw new LogicException("Buku sedang dipinjam.");
        }
        $this->sedangDipinjam = true;
        $this->catatAktivitas("Buku dipinjam");  
    }

    public function kembalikan(): void
    {
        $this->sedangDipinjam = false;
        $this->catatAktivitas("Buku dikembalikan");   
    }

    public function getStatusPeminjaman(): string
    {
        return $this->sedangDipinjam ? "Dipinjam" : "Tersedia";
    }
}

class Majalah extends KoleksiPerpustakaan
{
    use MencatatAktivitas;

    public function tampilkanInformasi(): void
    {
        echo "Majalah: {$this->judul} ({$this->tahunTerbit})<br>";
        $this->catatAktivitas("Informasi majalah ditampilkan");  
    }
}

$buku1 = new Buku("Pemrograman PHP", 2022);
$buku2 = new Buku("Basis Data", 2021);
$majalah = new Majalah("Tech Monthly", 2024);

$buku1->tampilkanInformasi();
$majalah->tampilkanInformasi();
echo "<br>";

$buku1->pinjam();
echo "Status buku 1: " . $buku1->getStatusPeminjaman() . "<br>";
$buku1->kembalikan();
echo "Status buku 1: " . $buku1->getStatusPeminjaman() . "<br><br>";

$buku2->tampilkanInformasi();
echo "<br>";

$buku1->tampilkanRiwayatAktivitas();
$buku2->tampilkanRiwayatAktivitas();
$majalah->tampilkanRiwayatAktivitas();