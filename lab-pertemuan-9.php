<?php

class Siswa
{
    private string $nis;
    private string $nama;

    public function __construct(string $nis, string $nama)
    {
        $this->nis = $nis;
        $this->nama = $nama;
    }

    public function getNama(): string
    {
        return $this->nama;
    }
}

class Kelas
{
    private array $siswa = [];

    public function tambahSiswa(Siswa $s): void
    {
        $this->siswa[] = $s;
    }

    public function jumlahSiswa(): int
    {
        return count($this->siswa);
    }

    public function daftarNama(): array
    {
        $nama = [];

        foreach ($this->siswa as $s) {
            $nama[] = $s->getNama();
        }

        return $nama;
    }
}

$kelas = new Kelas();

$siswa = new Siswa("001", "Andi");

$kelas->tambahSiswa($siswa);

echo "Jumlah siswa: " . $kelas->jumlahSiswa() . PHP_EOL;

print_r($kelas->daftarNama());

?>