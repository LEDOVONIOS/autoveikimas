<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'name',
        'ga4_property_id',
        'gsc_site_url',
        'google_ads_customer_id',
        'keyword_com_report_url',
        'show_sales_section',
        'enable_google_ads',
        'enable_keyword_com',
    ];

    protected $casts = [
        'show_sales_section' => 'bool',
        'enable_google_ads' => 'bool',
        'enable_keyword_com' => 'bool',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_project')->withTimestamps();
    }

    public function monthlyReports(): HasMany
    {
        return $this->hasMany(MonthlyReport::class);
    }

    public function monthlyNotes(): HasMany
    {
        return $this->hasMany(MonthlyNote::class);
    }
}
