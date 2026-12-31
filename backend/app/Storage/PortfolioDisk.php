<?php

namespace App\Storage;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use League\Flysystem\{Config, FileAttributes, FilesystemAdapter, UnableToReadFile, UnableToSetVisibility, UnableToWriteFile};

// Shared storage for small CMS files and Livewire uploads across serverless instances.
final class PortfolioDisk implements FilesystemAdapter
{
    public function __construct(private readonly string $bucket) {}

    private function files(): Builder
    {
        return DB::table('portfolio_files')->where('bucket', $this->bucket);
    }

    private function folder(string $path): Builder
    {
        $prefix = rtrim($path, '/');
        $query = $this->files();
        if ($prefix !== '') {
            $query->whereRaw("path LIKE ? ESCAPE '!'", [strtr($prefix, ['!'=>'!!','%'=>'!%','_'=>'!_']).'/%']);
        }
        return $query;
    }

    public function getUrl(string $path): string
    {
        if ($this->bucket !== 'public') {
            throw new \LogicException('Temporary uploads have no public URL.');
        }
        return rtrim(config('app.url'), '/').'/api/media/'.implode('/', array_map('rawurlencode', explode('/', $path)));
    }

    public function fileExists(string $path): bool
    {
        return $this->files()->where('path', $path)->exists();
    }

    public function directoryExists(string $path): bool
    {
        return $this->folder($path)->exists();
    }

    public function write(string $path, string $contents, Config $config): void
    {
        if (strlen($contents) > 2097152) {
            throw UnableToWriteFile::atLocation($path, 'Maximum file size is 2 MB.');
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($contents) ?: 'application/octet-stream';
        DB::table('portfolio_files')->upsert([[
            'bucket'=>$this->bucket, 'path'=>$path, 'bytes'=>strlen($contents),
            'payload'=>base64_encode($contents), 'mime'=>$mime, 'modified'=>time(),
        ]], ['bucket','path'], ['bytes','payload','mime','modified']);
    }

    public function writeStream(string $path, $contents, Config $config): void
    {
        $bytes = stream_get_contents($contents, 2097153);
        if ($bytes === false) {
            throw UnableToWriteFile::atLocation($path);
        }
        $this->write($path, $bytes, $config);
    }

    public function read(string $path): string
    {
        $payload = $this->files()->where('path', $path)->value('payload');
        if ($payload === null) {
            throw UnableToReadFile::fromLocation($path);
        }
        return base64_decode($payload, true);
    }

    public function readStream(string $path)
    {
        $stream = fopen('php://temp', 'w+b');
        fwrite($stream, $this->read($path));
        rewind($stream);
        return $stream;
    }

    public function delete(string $path): void
    {
        $this->files()->where('path', $path)->delete();
    }

    public function deleteDirectory(string $path): void
    {
        $this->folder($path)->delete();
    }

    public function createDirectory(string $path, Config $config): void
    {
        // Directories are implicit prefixes.
    }

    public function setVisibility(string $path, string $visibility): void
    {
        if ($visibility !== $this->bucket) {
            throw UnableToSetVisibility::atLocation($path);
        }
    }

    private function attributes(string $path): FileAttributes
    {
        $row = $this->files()->where('path', $path)->first(['bytes','modified','mime']);
        if (!$row) {
            throw UnableToReadFile::fromLocation($path);
        }
        return new FileAttributes($path, $row->bytes, $this->bucket, $row->modified, $row->mime);
    }

    public function visibility(string $path): FileAttributes { return $this->attributes($path); }
    public function mimeType(string $path): FileAttributes { return $this->attributes($path); }
    public function lastModified(string $path): FileAttributes { return $this->attributes($path); }
    public function fileSize(string $path): FileAttributes { return $this->attributes($path); }

    public function listContents(string $path, bool $deep): iterable
    {
        $prefix = $path === '' ? '' : rtrim($path, '/').'/';
        foreach ($this->folder($path)->get(['path','bytes','modified','mime']) as $row) {
            if ($deep || !str_contains(substr($row->path, strlen($prefix)), '/')) {
                yield new FileAttributes($row->path, $row->bytes, $this->bucket, $row->modified, $row->mime);
            }
        }
    }

    public function copy(string $source, string $destination, Config $config): void
    {
        $this->write($destination, $this->read($source), $config);
    }

    public function move(string $source, string $destination, Config $config): void
    {
        DB::transaction(function () use ($source, $destination, $config) {
            $this->copy($source, $destination, $config);
            $this->delete($source);
        });
    }
}
