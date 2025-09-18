<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;

    class HeroSection extends Model
    {
        use HasFactory;

        protected $fillable = [
            'tag',
            'title',
            'subtitle',
            'button_text_1',
            'button_link_1',
            'button_text_2',
            'button_link_2',
            'image_path',
            'is_active',
        ];
    }
    
