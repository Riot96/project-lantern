<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Resource extends Model
{
    public function safeUrl(): ?string
    {
        return $this->url && Str::startsWith(strtolower($this->url), ['https://', 'http://'])
            && filter_var($this->url, FILTER_VALIDATE_URL) ? $this->url : null;
    }

    public function phoneUri(): ?string
    {
        if (! $this->phone || ! preg_match('/^\+?[0-9 ()-]+$/', $this->phone)) {
            return null;
        }

        return 'tel:'.preg_replace('/[^0-9+]/', '', $this->phone);
    }
}
