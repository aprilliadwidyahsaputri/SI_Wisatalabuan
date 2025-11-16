<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class TbAkomodasi
 * 
 * @property int $id
 * @property string $nama_akomodasi
 * @property string $lokasi
 * @property int $harga_permalam
 * @property string $fasilitas
 *
 * @package App\Models
 */
class TbAkomodasi extends Model
{
	protected $table = 'tb_akomodasi';
	public $timestamps = false;

	protected $casts = [
		'harga_permalam' => 'int'
	];

	protected $fillable = [
		'nama_akomodasi',
		'lokasi',
		'harga_permalam',
		'fasilitas'
	];
}
