<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Projects extends Model
{

    use HasFactory;
    protected $default_image = "https://www.transparenttextures.com/patterns/strange-bullseyes.png";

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

    protected function getCustomImageUrl(): string
    {
        return (Str::startsWith($this->image, 'img/') ? asset($this->image) : asset("img/{$this->image}"));
    }

    protected function getDefaultImageUrl(): string
    {
        return $this->default_image;
    }
}
