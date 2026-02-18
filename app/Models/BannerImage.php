<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BannerImage extends Model
{
    use HasFactory;
    public function jsonData()
    {
        $json = [];
        $json['id'] = $this->id;
        $json['title']= $this->title;
        $json['description']= $this->description;
        $json['image'] = $this->image ? asset('banners') .'/'. $this->image : '';
        return $json;
    }
}
