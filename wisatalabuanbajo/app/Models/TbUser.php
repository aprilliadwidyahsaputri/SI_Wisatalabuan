<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Class TbUser
 *
 * @property int $id
 * @property string $nama
 * @property string $email
 * @property string $password
 * @property Carbon $tanggal_join
 *
 * @package App\Models
 */
class TbUser extends Authenticatable
{
	protected $table = 'tb_user';
	public $timestamps = false;

	protected $casts = [
		'tanggal_join' => 'datetime'
	];

	protected $hidden = [
		'password'
	];

	protected $fillable = [
		'nama',
		'email',
		'password',
		'tanggal_join'
	];
}
