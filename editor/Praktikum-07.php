<?php
declare(strict_types=1);


trait Timestampable
{
    private ?string $createdAt = null;

    public function touch(): void
    {
        $this->createdAt = date('Y-m-d H:i:s');
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }
}

class Buku
{
    use Timestampable;

    public function __construct(public string $judul) {}
}

class Anggota
{
    use Timestampable;

    public function __construct(public string $nama) {}
}
