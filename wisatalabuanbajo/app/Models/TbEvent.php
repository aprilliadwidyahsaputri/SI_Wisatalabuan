<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TbEvent
 * 
 * @property int $id
 * @property string $nama_event
 * @property Carbon $tanggal_waktu
 * @property string $lokasi
 *
 * @package App\Models
 */
class TbEvent extends Model
{
	protected $table = 'tb_event';
	public $timestamps = false;

	protected $casts = [
		'tanggal_waktu' => 'datetime'
	];

	protected $fillable = [
		'nama_event',
		'tanggal_waktu',
		'lokasi'
	];
}
