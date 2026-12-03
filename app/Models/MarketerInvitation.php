<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MarketerInvitation extends Model {
 protected $guarded=['id'];
 protected $hidden=['token_hash'];
 protected $casts=['expires_at'=>'datetime','used_at'=>'datetime'];
}
