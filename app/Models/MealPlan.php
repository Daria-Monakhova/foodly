<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MealPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'day_of_week',
        'meal_type',
        'recipe_id',
        'user_id'
    ];

    protected $casts = [
        'date' => 'date'
    ];

    
    const MEAL_TYPES = [
        'breakfast' => 'Завтрак',
        'lunch' => 'Обед',
        'dinner' => 'Ужин',
        'snack' => 'Перекус'
    ];

    
    const DAYS_OF_WEEK = [
        'monday' => 'Понедельник',
        'tuesday' => 'Вторник',
        'wednesday' => 'Среда',
        'thursday' => 'Четверг',
        'friday' => 'Пятница',
        'saturday' => 'Суббота',
        'sunday' => 'Воскресенье'
    ];

    
    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class); 
    }


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    public function getMealTypeNameAttribute(): string
    {
        return self::MEAL_TYPES[$this->meal_type] ?? $this->meal_type;
    }

    
    public function getDayOfWeekNameAttribute(): string
    {
        return self::DAYS_OF_WEEK[$this->day_of_week] ?? $this->day_of_week;
    }

    public function scopeForDate($query, $date)
    {
        return $query->where('date', $date);
    }


    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }


    public function scopeForWeek($query, $startDate, $userId = null)
    {
        $endDate = date('Y-m-d', strtotime($startDate . ' +6 days'));
        $query = $query->whereBetween('date', [$startDate, $endDate]);
        
        if ($userId) {
            $query = $query->where('user_id', $userId);
        }
        
        return $query->orderBy('date')->orderBy('meal_type');
    }
}