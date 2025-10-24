<?php

namespace App\Models;

/**
 * Alias for App\Http\Support\Collection to maintain compatibility with Eloquent relationships
 */
class Collection extends \App\Http\Support\Collection
{
    // This class extends the main Collection class to provide namespace compatibility
    // for the relationship system that expects App\Models\Collection
}
