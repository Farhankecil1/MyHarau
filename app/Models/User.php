<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email', 
        'password',
        'phone_number',     // Nomor telepon
        'address',          // Alamat lengkap
        'ktp_number',       // Nomor KTP (field baru)
        'about',            // Tentang pengguna
        'profile_picture',  // Foto profil
        'role_id',          // ID peran
        'role',             // Nama peran
        'latitude',         // Koordinat lintang
        'longitude',        // Koordinat bujur
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    /**
     * Check if user is admin
     *
     * @return bool
     */
    public function isAdmin()
    {
        return $this->role_id == 1;
    }

    /**
     * Check if user is a specific role
     *
     * @param string $roleName
     * @return bool
     */
    public function hasRole($roleName)
    {
        $roleMap = [
            'admin' => 1,
            'pengelola' => 2,
            'polsek' => 3,
            'puskesmas' => 4,
            'pemadam' => 5,
        ];

        return $this->role_id == $roleMap[$roleName] ?? false;
    }

    /**
     * Get role name from role_id
     *
     * @return string
     */
    public function getRoleName()
    {
        $roles = [
            1 => 'Admin',
            2 => 'Pengelola',
            3 => 'Polsek',
            4 => 'Puskesmas', 
            5 => 'Pemadam Kebakaran',
        ];

        return $roles[$this->role_id] ?? 'Pengguna';
    }

    /**
     * Get tujuan value based on role
     *
     * @return string|null
     */
    public function getTujuanFilter()
    {
        $tujuanMap = [
            2 => 'pengelola',
            3 => 'polsek',
            4 => 'puskesmas',
            5 => 'pemadam',
        ];

        return $tujuanMap[$this->role_id] ?? null;
    }

    /**
     * Get formatted KTP number (with asterisk masking for security)
     *
     * @return string
     */
    public function getFormattedKtpNumber()
    {
        if (!$this->ktp_number) {
            return 'Belum Diatur';
        }

        // Mask middle digits for security: 1234****5678
        return substr($this->ktp_number, 0, 4) . str_repeat('*', 8) . substr($this->ktp_number, -4);
    }

    /**
     * Get formatted phone number
     *
     * @return string
     */
    public function getFormattedPhoneNumber()
    {
        if (!$this->phone_number) {
            return 'Belum Diatur';
        }

        // Format: +62 812-3456-7890
        $phone = preg_replace('/[^0-9]/', '', $this->phone_number);
        
        if (substr($phone, 0, 1) == '0') {
            $phone = '62' . substr($phone, 1);
        }

        return '+' . substr($phone, 0, 2) . ' ' . substr($phone, 2, 3) . '-' . substr($phone, 5, 4) . '-' . substr($phone, 9);
    }

    /**
     * Check if user has complete profile
     *
     * @return bool
     */
    public function hasCompleteProfile()
    {
        return !empty($this->name) &&
               !empty($this->email) &&
               !empty($this->phone_number) &&
               !empty($this->address) &&
               !empty($this->ktp_number);
    }

    /**
     * Get profile completion percentage
     *
     * @return int
     */
    public function getProfileCompletionPercentage()
    {
        $fields = ['name', 'email', 'phone_number', 'address', 'ktp_number', 'latitude', 'longitude'];
        $completed = 0;

        foreach ($fields as $field) {
            if (!empty($this->$field)) {
                $completed++;
            }
        }

        return round(($completed / count($fields)) * 100);
    }

    /**
     * Check if user has location set
     *
     * @return bool
     */
    public function hasLocation()
    {
        return !empty($this->latitude) && !empty($this->longitude);
    }

    /**
     * Get distance from given coordinates (in kilometers)
     *
     * @param float $latitude
     * @param float $longitude
     * @return float|null
     */
    public function getDistanceFrom($latitude, $longitude)
    {
        if (!$this->hasLocation()) {
            return null;
        }

        $earthRadius = 6371; // Radius bumi dalam kilometer

        $latFrom = deg2rad($this->latitude);
        $lonFrom = deg2rad($this->longitude);
        $latTo = deg2rad($latitude);
        $lonTo = deg2rad($longitude);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));

        return $angle * $earthRadius;
    }

    /**
     * Scope untuk mencari user berdasarkan peran
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $role
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByRole($query, $role)
    {
        $roleMap = [
            'admin' => 1,
            'pengelola' => 2,
            'polsek' => 3,
            'puskesmas' => 4,
            'pemadam' => 5,
        ];

        return $query->where('role_id', $roleMap[$role] ?? 0);
    }

    /**
     * Scope untuk mencari user dalam radius tertentu
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param float $latitude
     * @param float $longitude
     * @param int $radius (dalam kilometer)
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithinRadius($query, $latitude, $longitude, $radius = 10)
    {
        return $query->whereNotNull('latitude')
                    ->whereNotNull('longitude')
                    ->selectRaw("*, (
                        6371 * acos(
                            cos(radians(?)) * 
                            cos(radians(latitude)) * 
                            cos(radians(longitude) - radians(?)) + 
                            sin(radians(?)) * 
                            sin(radians(latitude))
                        )
                    ) AS distance", [$latitude, $longitude, $latitude])
                    ->having('distance', '<', $radius)
                    ->orderBy('distance');
    }
}