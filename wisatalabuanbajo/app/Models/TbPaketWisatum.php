<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class TbPaketWisatum
 * 
 * @property int $id
 * @property string $nama_wisata
 * @property string $destinasi
 * @property int $harga
 * @property string $fasilitas
 *
 * @package App\Models
 */
class TbPaketWisatum extends Model
{
	protected $table = 'tb_paket_wisata';
	public $timestamps = false;

	protected $casts = [
		'harga' => 'int'
	];

	protected $fillable = [
		'nama_wisata',
		'destinasi',
		'harga',
		'fasilitas'
	];
}
