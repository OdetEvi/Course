<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
class Job extends Model
{
    /** @use HasFactory<\Database\Factories\JobFactory> */
    use HasFactory;
     
    public static array $experience = [
        'Entry',
        'Mid',
        'Senior'];
    public static array $category = [
        'IT', 
        'Finance', 
        'Healthcare', 
        'Education', 
        'Engineering'];

        public function scopeSearch(Builder $query, array $search): Builder
        {
            // Text & salary filters
            $query->when($search['search'] ?? false, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%' . $search['search'] . '%')
                        ->orWhere('description', 'like', '%' . $search['search'] . '%')
                        ->orWhereHas('employer', function ($query) use ($search) {
                            $query->where('company_name', 'like', '%' . $search['search'] . '%');
                        });
                    });
            
            })->when($search['minimum_salary'] ?? false, function ($query) use ($search) {
                $query->where('salary', '>=', $search['minimum_salary']);
            })->when($search['maximum_salary'] ?? false, function ($query) use ($search) {
                $query->where('salary', '<=', $search['maximum_salary']);
            });

            // Experience filter: skip when "all" or empty
            $experience = $search['experience'] ?? null;
            $query->when(
                $experience && $experience !== 'all',
                function ($query) use ($experience) {
                    $query->where('experience', $experience);
                }
            );

            // Category filter: skip when "all" or empty
            $category = $search['category'] ?? null;
            $query->when(
                $category && $category !== 'all',
                function ($query) use ($category) {
                    $query->where('category', $category);
                }
            );

            $query->orderBy('created_at', 'desc');

            return $query;
        }
        public function hasUserApplied(Authenticatable|User|int $user): bool
        {
  
            return $this->where('id', $this->id)
            ->whereHas('jobApplications', function ($query) use ($user) {
                $query->where('user_id', $user->id ?? $user);
            })->exists();
        }

        public function employer()
        {
            return $this->belongsTo(Employer::class);
        }

        public function jobApplications()
        {
            return $this->hasMany(JobApplication::class);
        }

}
