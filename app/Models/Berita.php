<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $table = 'berita';

    protected $fillable = [
        'judul', 'kategori', 'slug', 'ringkasan', 'isi',
        'gambar', 'url_sumber', 'tipe', 'tanggal',
    ];

    /**
     * Ambil ID video YouTube dari URL sumber.
     * Mendukung: youtube.com/watch?v=..., youtu.be/..., /embed/, /shorts/, /live/,
     * m.youtube.com, dan URL dengan query parameter lain.
     */
    public function youtubeVideoId(): ?string
    {
        $url = trim((string) $this->url_sumber);

        if ($url === '') {
            return null;
        }

        $patterns = [
            '#(?:https?://)?(?:www\.)?youtube\.com/watch\?[^\s]*?(?:\?|&)v=([\w-]{11})#i',
            '#(?:https?://)?(?:www\.)?youtube\.com/watch\?v=([\w-]{11})#i',
            '#(?:https?://)?(?:m\.)?youtube\.com/watch\?[^\s]*?v=([\w-]{11})#i',
            '#(?:https?://)?(?:www\.)?youtu\.be/([\w-]{11})#i',
            '#(?:https?://)?(?:www\.)?youtube\.com/(?:embed|shorts|live)/([\w-]{11})#i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return $matches[1];
            }
        }

        return null;
    }

    /** Berita bertipe Link yang sumbernya adalah video YouTube. */
    public function isYoutube(): bool
    {
        return strtolower((string) $this->tipe) === 'link'
            && $this->youtubeVideoId() !== null;
    }

    /** URL thumbnail YouTube (dipakai otomatis bila gambar kosong). */
    public function youtubeThumbnail(): ?string
    {
        $id = $this->youtubeVideoId();

        return $id ? "https://i.ytimg.com/vi/{$id}/hqdefault.jpg" : null;
    }

    /** URL iframe embed dengan autoplay agar langsung diputar di halaman. */
    public function youtubeEmbedUrl(): ?string
    {
        $id = $this->youtubeVideoId();

        if (! $id) {
            return null;
        }

        return 'https://www.youtube.com/embed/' . $id
            . '?autoplay=1&mute=1&rel=0&modestbranding=1&playsinline=1';
    }

    /**
     * Gambar sampar berita: upload admin -> thumbnail YouTube -> placeholder.
     */
    public function coverUrl(): string
    {
        if (! empty($this->gambar)) {
            return asset('storage/' . $this->gambar);
        }

        if ($thumbnail = $this->youtubeThumbnail()) {
            return $thumbnail;
        }

        return asset('img/default/placeholder.png');
    }
}
