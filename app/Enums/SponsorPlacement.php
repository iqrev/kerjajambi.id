<?php

namespace App\Enums;

enum SponsorPlacement: string
{
    case Homepage = 'homepage';
    case JobListingTop = 'job_listing_top';
    case JobListingInFeed = 'job_listing_in_feed';
    case JobListing = 'job_listing';
    case JobDetail = 'job_detail';
    case ArticleDetail = 'article_detail';
    case CareerInfo = 'career_info';

    public function label(): string
    {
        return match ($this) {
            self::Homepage => 'Beranda',
            self::JobListingTop => 'Daftar Loker (Banner Atas)',
            self::JobListingInFeed => 'Tengah Daftar Loker (In-Feed)',
            self::JobListing => 'Sidebar Daftar Loker',
            self::JobDetail => 'Sidebar Detail Loker',
            self::ArticleDetail => 'Halaman Blog & Artikel',
            self::CareerInfo => 'Panduan Melamar',
        };
    }

    public function recommendedSize(): string
    {
        return match ($this) {
            self::Homepage, self::JobListingTop, self::ArticleDetail => '728 x 90 px',
            self::JobListingInFeed => '728 x 120 px',
            self::JobListing, self::JobDetail => '300 x 250 px',
            self::CareerInfo => '728 x 120 px',
        };
    }

    public function settingKey(): string
    {
        return "ad_slot_{$this->value}_enabled";
    }

    public function color(): string
    {
        return 'info';
    }
}
