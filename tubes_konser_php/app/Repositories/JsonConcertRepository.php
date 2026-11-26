<?php

namespace App\Repositories;

use App\Contracts\ConcertRepositoryInterface;
use App\Domain\Concert;
use App\Support\DummyData;

class JsonConcertRepository implements ConcertRepositoryInterface
{
    public function __construct(private readonly string $path) {}

    public function all(): array
    {
        return array_map(fn (array $d) => Concert::fromStorage($d), $this->read());
    }

    public function find(int $id): ?Concert
    {
        foreach ($this->read() as $d) {
            if ($d['id'] === $id) {
                return Concert::fromStorage($d);
            }
        }
        return null;
    }

    public function save(Concert $concert): void
    {
        $rows = $this->read();
        $found = false;
        foreach ($rows as $i => $d) {
            if ($d['id'] === $concert->id) {
                $rows[$i] = $concert->toStorage();
                $found = true;
            }
        }
        if (!$found) {
            $rows[] = $concert->toStorage();
        }
        $this->write($rows);
    }

    private function read(): array
    {
        if (!is_file($this->path)) {
            $this->write(DummyData::concerts());
        }
        return json_decode((string) file_get_contents($this->path), true) ?? [];
    }

    private function write(array $rows): void
    {
        @mkdir(dirname($this->path), 0777, true);
        file_put_contents($this->path, json_encode($rows, JSON_PRETTY_PRINT), LOCK_EX);
    }
}
