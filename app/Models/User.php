<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use DB;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    protected $fillable = [
        // Default Laravel user fields
        'name', 'email', 'password',
        // Project-specific fields (kept for compatibility)
        'user_name', 'user_fname', 'user_lname', 'user_photo', 'department_id', 'position_id', 'user_email', 'is_deleted', 'user_pword', 'role_id', 'is_employee', 'is_department', 'is_dark_mode', 'duty_in', 'duty_out'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Roles::class, 'role_id');
    }










    public function get_users($user_id = null){

         $results = DB::select("SELECT a.id, a.role_id, a.user_fname, a.user_lname, a.user_email, a.user_name, a.password, a.department_id, a.position_id, a.user_photo, b.department_name, c.position_name, d.name as role_name, d.organization
                            FROM users as a
                            LEFT JOIN departments as b
                            ON a.department_id = b.id
                            LEFT JOIN positions as c
                            ON a.position_id = c.id
                            INNER JOIN roles as d
                            ON a.role_id = d.id
                            WHERE a.is_active = true AND a.is_deleted = false
                            ".($user_id == null ? "" : " AND a.id = '$user_id'")."
                            ORDER BY a.id ASC
                        ");

        DB::disconnect();

        return $results;

    }

    public function get_partner_user($user_id = null){

        $results = DB::select("SELECT a.id, a.role_id, a.user_fname, a.user_lname, a.user_email, a.user_name, a.password, a.department_id, a.position_id, a.user_photo, b.name as role_name, d.organization
                            FROM users as a
                            INNER JOIN roles as b
                            ON a.role_id = b.id
                            WHERE a.is_active = true AND a.is_deleted = false
                            ".($user_id == null ? "" : " AND a.id = '$user_id'")."
                            ORDER BY a.id ASC
                        ");
        DB::disconnect();

        return $results;

    }

    public function validate_user($user_name,$pword){

        $results = DB::select("SELECT a.*
                            FROM users as a
                            WHERE a.is_active = true AND a.is_deleted = false
                            AND a.user_name = '$user_name' AND a.user_pword = '$pword'
                        ");
        DB::disconnect();

        return $results;
    }

    public function check_username_if_exist($user_name){

        $results = DB::select("SELECT count(a.id) as count_user
                            FROM users as a
                            WHERE a.is_active = true AND a.is_deleted = false
                            AND a.user_name = '$user_name'
                        ");
        DB::disconnect();

        return $results;
    }
}
