<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Projects extends Model
{

    use HasFactory;
    // protected $default_image = "https://www.transparenttextures.com/patterns/strange-bullseyes.png";
    protected $default_image = "default.png";

    protected $fillable = [
        'title',
        'description',
        'technology',
        'image',
        'status',
    ];

    public function statusBadge(): string
    {
        return match ($this->status) {
            "active" => "bg-primary",
            "in_progress" => "bg-warning",
            "complete" => "bg-success",
            default => "bg-secondary",
        };
    }

    public function statusText(): string
    {
        return Str::title($this->status);
    }

    public function imageOrDefault(): string
    {
        return $this->hasCustomImage() ? $this->getCustomImageUrl() : $this->getDefaultImageUrl();
    }

    protected function hasCustomImage(): bool
    {
        return $this->image !== "";
    }

    protected function getCustomImageUrl($fn = 'asset'): string
    {
        return (Str::startsWith($this->image, 'img/') ? $fn($this->image) : $fn("img/{$this->image}"));
    }

    public function base64Image(): string
    {
        return $this->getCustomBase64Image();
    }

    protected function getCustomBase64Image(): string
    {
        return "data:image/{$this->getTypeImage()};base-64," . base64_encode(file_get_contents($this->getCustomImageUrl('public_path')));
    }

    protected function getTypeImage(): string
    {
        return Str::afterLast($this->image, '.');
    }

    protected function getDefaultImageUrl(): string
    {
        return asset("img/{$this->default_image}");
    }
}
