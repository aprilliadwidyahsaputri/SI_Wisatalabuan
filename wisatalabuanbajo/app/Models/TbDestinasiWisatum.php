<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class TbDestinasiWisatum
 * 
 * @property int $id
 * @property string $gambar
 * @property string $nama_destinasi
 * @property string $lokasi
 * @property int $harga_tiket
 *
 * @package App\Models
 */
class TbDestinasiWisatum extends Model
{
	protected $table = 'tb_destinasi_wisata';
	public $timestamps = false;

	protected $casts = [
		'harga_tiket' => 'int'
	];

	protected $fillable = [
		'gambar',
		'nama_destinasi',
		'lokasi',
		'harga_tiket'
	];
}
